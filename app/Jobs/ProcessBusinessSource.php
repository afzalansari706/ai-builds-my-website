<?php

namespace App\Jobs;

use App\Models\BusinessSource;
use App\Services\PdfTextExtractor;
use App\Services\UrlTextExtractor;
use App\Services\SourceFactExtractor;
use App\Services\RuleBasedFactExtractor;
use App\Services\ImageFactExtractor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ProcessBusinessSource implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 180;

    public array $backoff = [120];

    public function __construct(
        public BusinessSource $source
    ) {
    }

    public function handle(
        PdfTextExtractor $pdfTextExtractor,
        UrlTextExtractor $urlTextExtractor,
        SourceFactExtractor $factExtractor,
        RuleBasedFactExtractor $fallbackExtractor,
        ImageFactExtractor $imageFactExtractor
    ): void {

        $this->source->refresh();

        $this->source->update([
            'status' => 'processing',
            'error_message' => null,
        ]);

        $business = $this->source->business;

        $facts = [];

        $extractionProvider = null;
        $extractionStatus = null;
        $geminiError = null;

        /*
         * STEP 1: Process uploaded images.
         */

        if ($this->source->source_type === 'image') {

            if (empty($this->source->storage_path)) {
                throw new RuntimeException(
                    'The uploaded image path is missing.'
                );
            }

            $absolutePath = storage_path(
                'app/private/' . $this->source->storage_path
            );

            if (!file_exists($absolutePath)) {
                throw new RuntimeException(
                    'The uploaded image file could not be found.'
                );
            }

            try {

                $facts = $imageFactExtractor->extract(
                    $absolutePath,
                    $business->name,
                    $business->city
                );

                $extractionProvider = 'gemini';
                $extractionStatus = empty($facts)
                    ? 'no_facts'
                    : 'success';

            } catch (Throwable $exception) {

                if ($this->isGeminiQuotaError($exception)) {

                    $this->saveExtractionMetadata(
                        'gemini',
                        'quota_exceeded',
                        $exception->getMessage()
                    );

                    $this->source->update([
                        'status' => 'failed',
                        'error_message' =>
                            'Gemini API quota exceeded. Please wait before trying image processing again.',
                    ]);

                    Log::warning(
                        'Image extraction stopped because Gemini quota was exceeded.',
                        [
                            'business_source_id' => $this->source->id,
                            'error' => $exception->getMessage(),
                        ]
                    );

                    return;
                }

                Log::warning(
                    'Image extraction failed. Queue retry may occur.',
                    [
                        'business_source_id' => $this->source->id,
                        'error' => $exception->getMessage(),
                    ]
                );

                throw $exception;
            }

            if (!is_array($facts)) {
                throw new RuntimeException(
                    'Image extraction returned an invalid result.'
                );
            }
        }

        /*
         * STEP 2: Process documents, websites and social sources.
         */

        else {

            $extractedText = $this->source->extracted_text;

            if (
                $this->source->source_type === 'document'
                && empty($extractedText)
            ) {

                if (empty($this->source->storage_path)) {
                    throw new RuntimeException(
                        'The uploaded document path is missing.'
                    );
                }

                $absolutePath = storage_path(
                    'app/private/' . $this->source->storage_path
                );

                $extractedText = $pdfTextExtractor->extract(
                    $absolutePath
                );
            }

            /*
             * STEP 3: Process URLs.
             */

            if (
                in_array(
                    $this->source->source_type,
                    ['website', 'social', 'google_business'],
                    true
                )
                && empty($extractedText)
            ) {

                if (empty($this->source->url)) {
                    throw new RuntimeException(
                        'No URL was provided for this source.'
                    );
                }

                $extractedText = $urlTextExtractor->extract(
                    $this->source->url
                );
            }

            /*
             * STEP 4: Validate extracted content.
             */

            if (empty(trim($extractedText ?? ''))) {
                throw new RuntimeException(
                    'No readable content could be extracted from this source.'
                );
            }

            /*
             * STEP 5: Reject generic Google Maps pages.
             */

            if ($this->isGenericGoogleMapsPage($extractedText)) {
                throw new RuntimeException(
                    'Google Maps returned a generic page instead of business listing information. Please provide another public source or enter the business details manually.'
                );
            }

            /*
             * STEP 6: Save extracted text.
             */

            $this->source->update([
                'extracted_text' => $extractedText,
            ]);

            /*
             * STEP 7: Build source context.
             */

            $sourceContext = $this->getSourceContext();

            $textForExtraction =
                "SOURCE TYPE: {$sourceContext}\n\n"
                . "BUSINESS NAME: {$business->name}\n\n"
                . "BUSINESS CITY: {$business->city}\n\n"
                . "SOURCE CONTENT:\n"
                . $extractedText;

            /*
             * STEP 8: Try Gemini first.
             */

            try {

                $facts = $factExtractor->extract(
                    $textForExtraction
                );

                if (!is_array($facts)) {
                    throw new RuntimeException(
                        'Gemini returned an invalid extraction result.'
                    );
                }

                if (!empty($facts)) {

                    $extractionProvider = 'gemini';
                    $extractionStatus = 'success';

                }

            } catch (Throwable $exception) {

                $geminiError = $exception->getMessage();

                Log::warning(
                    'Gemini extraction failed. Preparing fallback.',
                    [
                        'business_source_id' => $this->source->id,
                        'source_type' => $this->source->source_type,
                        'error' => $geminiError,
                    ]
                );

                $facts = [];
            }

            /*
             * STEP 9: Use fallback when Gemini fails
             * or returns no useful facts.
             */

            if (empty($facts)) {

                if ($geminiError === null) {
                    Log::warning(
                        'Gemini returned no facts. Using rule-based fallback.',
                        [
                            'business_source_id' => $this->source->id,
                        ]
                    );
                }

                $facts = $fallbackExtractor->extract(
                    $extractedText
                );

                $extractionProvider = 'rule_based';

                $extractionStatus = empty($facts)
                    ? 'no_facts'
                    : 'fallback_used';
            }
        }

        /*
         * STEP 10: Save facts and detect conflicts.
         */

        DB::transaction(function () use ($facts) {

            foreach ($facts as $fact) {

                $factKey = $fact['fact_key'] ?? null;

                $factValue = trim(
                    (string) ($fact['fact_value'] ?? '')
                );

                if (
                    empty($factKey)
                    || !is_string($factKey)
                    || $factValue === ''
                ) {
                    continue;
                }

                $canonicalKey = $this->canonicalFactKey(
                    $factKey
                );

                $existingFacts = $this->source->business
                    ->facts()
                    ->where(function ($query) {
                        $query->whereNull('business_source_id')
                            ->orWhere(
                                'business_source_id',
                                '!=',
                                $this->source->id
                            );
                    })
                    ->whereNotIn(
                        'verification_status',
                        ['rejected']
                    )
                    ->get()
                    ->filter(function ($existingFact) use ($canonicalKey) {
                        return $this->canonicalFactKey(
                            $existingFact->fact_key
                        ) === $canonicalKey;
                    });

                $conflictingFacts = $existingFacts->filter(
                    function ($existingFact) use (
                        $factValue,
                        $canonicalKey
                    ) {
                        return $this->normalizeFactValue(
                            $existingFact->fact_value,
                            $canonicalKey
                        ) !== $this->normalizeFactValue(
                            $factValue,
                            $canonicalKey
                        );
                    }
                );

                $hasConflict = $conflictingFacts->isNotEmpty();

                $sourceFact = $this->source->facts()->firstOrNew([
                    'fact_key' => $factKey,
                    'fact_value' => $factValue,
                ]);

                $sourceFact->business_id = $this->source->business_id;

                $sourceFact->confidence = $fact['confidence'] ?? null;

                if (!$sourceFact->exists) {

                    $sourceFact->verification_status = $hasConflict
                        ? 'conflict'
                        : 'unverified';

                    $sourceFact->is_user_confirmed = false;

                } elseif (
                    $hasConflict
                    && !$sourceFact->is_user_confirmed
                    && $sourceFact->verification_status !== 'rejected'
                ) {

                    $sourceFact->verification_status = 'conflict';
                }

                if (
                    $hasConflict
                    && !$sourceFact->is_user_confirmed
                    && $sourceFact->verification_status !== 'rejected'
                ) {

                    $sourceFact->notes =
                        'Conflicting values were found in other business sources. Please review before confirming.';
                }

                $sourceFact->save();

                foreach ($conflictingFacts as $conflictingFact) {

                    if (
                        !$conflictingFact->is_user_confirmed
                        && $conflictingFact->verification_status !== 'rejected'
                    ) {

                        $conflictingFact->update([
                            'verification_status' => 'conflict',
                            'notes' =>
                                'Conflicting values were found in another business source. Please review before confirming.',
                        ]);
                    }
                }
            }
        });

        /*
         * STEP 11: Record which extraction provider was used.
         */

        $this->saveExtractionMetadata(
            $extractionProvider ?? 'unknown',
            $extractionStatus ?? 'no_facts',
            $geminiError
        );

        /*
         * STEP 12: Mark source as successfully processed.
         */

        $this->source->update([
            'status' => 'processed',
            'processed_at' => now(),
            'error_message' => null,
        ]);
    }

    /**
     * Save AI extraction details without overwriting
     * existing source metadata.
     */
    private function saveExtractionMetadata(
        string $provider,
        string $status,
        ?string $error = null
    ): void {

        $metadata = $this->source->metadata ?? [];

        if (!is_array($metadata)) {
            $metadata = [];
        }

        $metadata['ai_extraction'] = [
            'provider' => $provider,
            'status' => $status,
            'model' => $provider === 'gemini'
                ? config('services.gemini.model')
                : null,
            'processed_at' => now()->toDateTimeString(),
            'error' => $error
                ? mb_substr($error, 0, 1000)
                : null,
        ];

        $this->source->update([
            'metadata' => $metadata,
        ]);
    }

    /**
     * Detect Gemini quota and rate-limit errors.
     */
    private function isGeminiQuotaError(Throwable $exception): bool
    {
        $message = strtolower($exception->getMessage());

        $quotaIndicators = [
            'http 429',
            'status 429',
            'quota exceeded',
            'resource_exhausted',
            'rate limit exceeded',
            'too many requests',
        ];

        foreach ($quotaIndicators as $indicator) {

            if (str_contains($message, $indicator)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Identify the source context for Gemini.
     */
    private function getSourceContext(): string
    {
        $metadata = $this->source->metadata ?? [];

        $platform = is_array($metadata)
            ? ($metadata['platform'] ?? null)
            : null;

        if (!empty($platform)) {
            return ucfirst(
                str_replace('_', ' ', $platform)
            );
        }

        return match ($this->source->source_type) {
            'document' => 'Uploaded Document',
            'website' => 'Business Website',
            'social' => 'Social Media',
            'google_business' => 'Google Business Listing',
            default => 'Business Source',
        };
    }

    /**
     * Detect generic Google Maps homepage content.
     */
    private function isGenericGoogleMapsPage(string $text): bool
    {
        $metadata = $this->source->metadata ?? [];

        $platform = is_array($metadata)
            ? strtolower((string) ($metadata['platform'] ?? ''))
            : '';

        $isGoogleMapsSource =
            $this->source->source_type === 'google_business'
            || in_array(
                $platform,
                ['google maps', 'google_business', 'google business'],
                true
            );

        if (!$isGoogleMapsSource) {
            return false;
        }

        $normalized = strtolower($text);

        $genericMessages = [
            'find local businesses, view maps and get driving directions in google maps',
        ];

        foreach ($genericMessages as $message) {

            if (str_contains($normalized, $message)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Convert equivalent fact names into canonical keys.
     */
    private function canonicalFactKey(string $key): string
    {
        $key = strtolower(trim($key));

        $aliases = [
            'contact' => 'phone',
            'contact_number' => 'phone',
            'phone_number' => 'phone',
            'mobile' => 'phone',
            'mobile_number' => 'phone',
            'business_email' => 'email',
            'business_address' => 'address',
            'location' => 'address',
        ];

        return $aliases[$key] ?? $key;
    }

    /**
     * Normalize values before comparing.
     */
    private function normalizeFactValue(
        string $value,
        string $canonicalKey
    ): string {

        $value = trim($value);

        if ($canonicalKey === 'phone') {
            return preg_replace('/\D+/', '', $value);
        }

        if ($canonicalKey === 'email') {
            return strtolower($value);
        }

        return strtolower(
            preg_replace('/\s+/', ' ', $value)
        );
    }

    /**
     * Called when all queue attempts have failed.
     */
    public function failed(?Throwable $exception): void
    {
        $this->source->update([
            'status' => 'failed',
            'error_message' => mb_substr(
                $exception?->getMessage()
                    ?? 'Unknown processing error.',
                0,
                5000
            ),
        ]);
    }
}