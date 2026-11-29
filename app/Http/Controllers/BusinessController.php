<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessBusinessSource;
use App\Models\Business;
use App\Models\BusinessSource;
use App\Models\Product;
use App\Models\SourceFact;
use App\Services\WebsiteGenerator;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BusinessController extends Controller
{
    public function create()
    {
        return view('businesses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'business_type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['city'] = trim($validated['city']);

        $duplicate = Business::whereRaw(
            'LOWER(TRIM(name)) = ?',
            [mb_strtolower($validated['name'])]
        )
            ->whereRaw(
                'LOWER(TRIM(city)) = ?',
                [mb_strtolower($validated['city'])]
            )
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'A business with this name is already registered in this city. Please check the existing business before registering again.',
                ]);
        }

        $validated['user_id'] = auth()->id();

        $business = Business::create($validated);

        return redirect()
            ->route('businesses.show', $business->id)
            ->with('success', 'Business registered successfully!');
    }

    public function show(Business $business)
    {
        $this->authorizeBusiness($business);

        return view('businesses.show', compact('business'));
    }

    public function destroy(Business $business)
    {
        $this->authorizeBusiness($business);

        // Protect the original VisionX business and its Laravel website.
        abort_if(
            (int) $business->id === 1,
            403,
            'The original VisionX business cannot be deleted.'
        );

        // Collect uploaded source files before deleting database records.
        $sourcePaths = $business->sources()
            ->whereNotNull('storage_path')
            ->pluck('storage_path')
            ->unique()
            ->values();

        // Collect product images before deleting database records.
        $productImagePaths = $business->products()
            ->whereNotNull('image_path')
            ->pluck('image_path')
            ->unique()
            ->values();

        // Database relationships handle deletion of related records.
        DB::transaction(function () use ($business) {
            $business->delete();
        });

        // Delete uploaded source files only if no other source references them.
        foreach ($sourcePaths as $path) {
            $stillUsed = BusinessSource::where('storage_path', $path)->exists();

            if (!$stillUsed) {
                Storage::disk('local')->delete($path);
            }
        }

        // Preserve product images that are still used by another business.
        foreach ($productImagePaths as $path) {
            $stillUsed = Product::where('image_path', $path)->exists();

            if (!$stillUsed) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('owner.dashboard')
            ->with('success', 'Business and its associated records were deleted successfully.');
    }

    public function storeSource(Request $request, Business $business)
    {
        $this->authorizeBusiness($business);

        $validated = $request->validate([
            'source_type' => 'required|in:social,google_business,website',
            'url' => 'required|url|max:2048',
            'platform' => 'nullable|string|max:100',
        ]);

        $existingSource = $business->sources()
            ->where('source_type', $validated['source_type'])
            ->where('url', $validated['url'])
            ->first();

        if ($existingSource) {
            if ($existingSource->status === 'failed') {
                $existingSource->update([
                    'status' => 'pending',
                    'error_message' => null,
                    'processed_at' => null,
                    'extracted_text' => null,
                ]);

                ProcessBusinessSource::dispatch($existingSource);

                return redirect()
                    ->route('businesses.show', $business->id)
                    ->with('success', 'This source previously failed. Background processing has been restarted.');
            }

            return redirect()
                ->route('businesses.show', $business->id)
                ->with('success', 'This source URL has already been added. Its existing processing status has been preserved.');
        }

        $source = $business->sources()->create([
            'source_type' => $validated['source_type'],
            'url' => $validated['url'],
            'status' => 'pending',
            'metadata' => [
                'platform' => $validated['platform'] ?? null,
            ],
        ]);

        ProcessBusinessSource::dispatch($source);

        return redirect()
            ->route('businesses.show', $business->id)
            ->with('success', 'Business source added successfully! Background processing has started.');
    }

    public function uploadFile(Request $request, Business $business)
    {
        $this->authorizeBusiness($business);

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $file = $request->file('file');

        $sourceType = $file->getMimeType() === 'application/pdf'
            ? 'document'
            : 'image';

        $fileHash = hash_file('sha256', $file->getRealPath());

        if ($fileHash === false) {
            return back()->withErrors([
                'file' => 'Unable to verify the uploaded file. Please try again.',
            ]);
        }

        $existingSource = $business->sources()
            ->where('file_hash', $fileHash)
            ->first();

        if ($existingSource) {
            if (
                $existingSource->status === 'failed'
                && in_array(
                    $existingSource->source_type,
                    ['document', 'image'],
                    true
                )
            ) {
                $existingSource->update([
                    'status' => 'pending',
                    'error_message' => null,
                    'processed_at' => null,
                ]);

                ProcessBusinessSource::dispatch($existingSource);

                $fileType = $existingSource->source_type === 'document'
                    ? 'PDF'
                    : 'Image';

                return redirect()
                    ->route('businesses.show', $business->id)
                    ->with(
                        'success',
                        "This {$fileType} previously failed. Background processing has been restarted."
                    );
            }

            return redirect()
                ->route('businesses.show', $business->id)
                ->with(
                    'success',
                    'This exact file has already been uploaded. No duplicate source or processing job was created.'
                );
        }

        $path = $file->store(
            "business-sources/{$business->id}",
            'local'
        );

        try {
            $source = $business->sources()->create([
                'source_type' => $sourceType,
                'original_filename' => $file->getClientOriginalName(),
                'storage_path' => $path,
                'file_hash' => $fileHash,
                'mime_type' => $file->getMimeType(),
                'status' => 'pending',
                'metadata' => [
                    'file_hash' => $fileHash,
                ],
            ]);
        } catch (QueryException $exception) {
            Storage::disk('local')->delete($path);

            $duplicateSource = $business->sources()
                ->where('file_hash', $fileHash)
                ->first();

            if ($duplicateSource) {
                return redirect()
                    ->route('businesses.show', $business->id)
                    ->with(
                        'success',
                        'This exact file has already been uploaded. No duplicate source or processing job was created.'
                    );
            }

            throw $exception;
        }

        ProcessBusinessSource::dispatch($source);

        $message = $sourceType === 'document'
            ? 'PDF uploaded successfully! Background processing has started.'
            : 'Image uploaded successfully! Gemini image processing has started.';

        return redirect()
            ->route('businesses.show', $business->id)
            ->with('success', $message);
    }

    public function reviewFacts(Business $business)
    {
        $this->authorizeBusiness($business);

        $facts = $business->facts()
            ->with('source')
            ->latest()
            ->get();

        return view('businesses.facts', compact('business', 'facts'));
    }

    public function confirmFact(Business $business, SourceFact $fact)
    {
        $this->authorizeBusiness($business);

        $fact = $business->facts()
            ->whereKey($fact->id)
            ->firstOrFail();

        DB::transaction(function () use ($fact) {
            $fact->update([
                'verification_status' => 'confirmed',
                'is_user_confirmed' => true,
            ]);

            if ($fact->fact_key !== 'product') {
                return;
            }

            $existingProduct = Product::where(
                'source_fact_id',
                $fact->id
            )->first();

            if ($existingProduct) {
                return;
            }

            $productDetails = $this->parseProductFact(
                $fact->fact_value
            );

            if (empty($productDetails['name'])) {
                return;
            }

            Product::create([
                'business_id' => $fact->business_id,
                'source_fact_id' => $fact->id,
                'name' => $productDetails['name'],
                'description' => $productDetails['description'],
                'price' => $productDetails['price'],
                'specifications' => $productDetails['specifications'],
                'status' => 'draft',
            ]);
        });

        return back()->with(
            'success',
            'Fact confirmed successfully! If it was a product, it has been added to your draft catalogue.'
        );
    }

    private function parseProductFact(string $value): array
    {
        $parts = array_map('trim', explode('|', $value));

        $name = array_shift($parts) ?? '';

        $description = null;
        $price = null;
        $specifications = [];

        foreach ($parts as $part) {
            if (stripos($part, 'Description:') === 0) {
                $description = trim(substr($part, strlen('Description:')));
            } elseif (stripos($part, 'Price:') === 0) {
                $priceText = trim(substr($part, strlen('Price:')));

                if (preg_match('/(\d+(?:,\d{3})*(?:\.\d{1,2})?)/', $priceText, $matches)) {
                    $price = str_replace(',', '', $matches[1]);
                }
            } elseif (stripos($part, 'Specifications:') === 0) {
                $specificationText = trim(
                    substr($part, strlen('Specifications:'))
                );

                foreach (explode(';', $specificationText) as $specification) {
                    $specification = trim($specification);

                    if ($specification !== '') {
                        $specifications[] = $specification;
                    }
                }
            }
        }

        return [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'specifications' => $specifications,
        ];
    }

    public function rejectFact(Business $business, SourceFact $fact)
    {
        $this->authorizeBusiness($business);

        $fact = $business->facts()
            ->whereKey($fact->id)
            ->firstOrFail();

        $fact->update([
            'verification_status' => 'rejected',
            'is_user_confirmed' => false,
        ]);

        return back()->with('success', 'Fact rejected successfully!');
    }

    public function generateWebsite(
        Business $business,
        WebsiteGenerator $websiteGenerator
    ) {
        $this->authorizeBusiness($business);

        $website = $websiteGenerator->generate($business);

        return redirect()
            ->route('websites.preview', $website->id)
            ->with('success', 'Website draft generated successfully!');
    }

    private function authorizeBusiness(Business $business): void
    {
        abort_unless(
            (int) $business->user_id === (int) auth()->id(),
            403,
            'You are not authorized to access this business.'
        );
    }
}