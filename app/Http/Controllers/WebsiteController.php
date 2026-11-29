<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Services\WebsiteGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebsiteController extends Controller
{
    public function preview(Website $website)
    {
        $this->authorizeWebsite($website);

        $website->load([
            'business',
            'sections' => function ($query) {
                $query->orderBy('sort_order');
            },
        ]);

        return view('websites.preview', compact('website'));
    }

    public function edit(Website $website)
    {
        $this->authorizeWebsite($website);

        $website->load([
            'business',
            'sections' => function ($query) {
                $query->orderBy('sort_order');
            },
        ]);

        return view('websites.edit', compact('website'));
    }

    public function update(
        Request $request,
        Website $website,
        WebsiteGenerator $websiteGenerator
    ) {
        $this->authorizeWebsite($website);

        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_subheading' => ['nullable', 'string', 'max:500'],

            'about_title' => ['required', 'string', 'max:150'],
            'about_description' => ['nullable', 'string', 'max:3000'],

            'offerings_title' => ['required', 'string', 'max:150'],
            'offerings_intro' => ['nullable', 'string', 'max:1000'],
            'offerings' => ['nullable', 'array', 'max:30'],
            'offerings.*' => ['nullable', 'string', 'max:150'],

            'contact_title' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],

            'category_sections' => ['nullable', 'array'],
            'category_sections.*.title' => [
                'required',
                'string',
                'max:150',
            ],
            'category_sections.*.description' => [
                'nullable',
                'string',
                'max:3000',
            ],
            'category_sections.*.intro' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'category_sections.*.items' => [
                'nullable',
                'array',
                'max:30',
            ],
            'category_sections.*.items.*' => [
                'nullable',
                'string',
                'max:500',
            ],
            'category_sections.*.is_visible' => [
                'nullable',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($website, $validated) {

            $offerings = $this->cleanList(
                $validated['offerings'] ?? []
            );

            $existingOfferings = $website->sections()
                ->where('section_key', 'offerings')
                ->first();

            $existingOfferingContent = $existingOfferings?->content ?? [];

            $offeringKey = $this->getOfferingsKey(
                is_array($existingOfferingContent)
                    ? $existingOfferingContent
                    : []
            );

            $this->saveSection(
                $website,
                'hero',
                $validated['hero_title'],
                [
                    'heading' => $validated['hero_title'],
                    'subheading' => $validated['hero_subheading'] ?? '',
                ],
                ['heading', 'subheading'],
                1,
                true
            );

            $aboutDescription = $validated['about_description'] ?? '';

            $this->saveSection(
                $website,
                'about',
                $validated['about_title'],
                [
                    'description' => $aboutDescription,
                ],
                ['description'],
                2,
                trim($aboutDescription) !== ''
            );

            $offeringContent = [
                'intro' => $validated['offerings_intro'] ?? '',
                $offeringKey => $offerings,
            ];

            $this->saveSection(
                $website,
                'offerings',
                $validated['offerings_title'],
                $offeringContent,
                ['intro', $offeringKey],
                3,
                !empty($offerings)
            );

            $this->saveSection(
                $website,
                'contact',
                $validated['contact_title'],
                [
                    'phone' => $validated['phone'] ?? '',
                    'email' => $validated['email'] ?? '',
                    'address' => $validated['address'] ?? '',
                ],
                ['phone', 'email', 'address'],
                100,
                true
            );

            foreach ($validated['category_sections'] ?? [] as $key => $data) {

                if (!preg_match('/^[a-z0-9_-]+$/', $key)) {
                    continue;
                }

                if (in_array($key, [
                    'hero',
                    'about',
                    'offerings',
                    'contact',
                ], true)) {
                    continue;
                }

                $items = $this->cleanList(
                    $data['items'] ?? []
                );

                $description = trim($data['description'] ?? '');
                $intro = trim($data['intro'] ?? '');

                $this->saveSection(
                    $website,
                    $key,
                    $data['title'],
                    [
                        'description' => $description,
                        'intro' => $intro,
                        'items' => $items,
                    ],
                    ['description', 'intro', 'items'],
                    4,
                    (bool) ($data['is_visible'] ?? false)
                );
            }
        });

        /*
         * Refresh the Gemini-generated frontend after saving edits.
         *
         * Laravel-generated websites are deliberately skipped.
         */
        $frontendRefreshFailed = false;

        $website->refresh();

        if (
            !empty($website->generated_html)
            && !empty($website->generated_css)
        ) {
            try {
                $website->load('business');

                $websiteGenerator->generate($website->business);

            } catch (Throwable $exception) {

                $frontendRefreshFailed = true;

                Log::warning(
                    'Gemini frontend regeneration failed after website editing.',
                    [
                        'website_id' => $website->id,
                        'business_id' => $website->business_id,
                        'error' => $exception->getMessage(),
                    ]
                );
            }
        }

        if ($frontendRefreshFailed) {
            return redirect()
                ->route('websites.edit', $website)
                ->with(
                    'warning',
                    'Your edits were saved, but the AI design could not be refreshed. Please try again.'
                );
        }

        return redirect()
            ->route('websites.edit', $website)
            ->with('success', 'Website updated successfully!');
    }

    /**
     * Save only the editable fields while preserving other generated content.
     */
    private function saveSection(
        Website $website,
        string $key,
        string $title,
        array $editableContent,
        array $compareKeys,
        int $sortOrder,
        bool $isVisible
    ): void {
        $existing = $website->sections()
            ->where('section_key', $key)
            ->first();

        if (!$existing) {
            $website->sections()->create([
                'section_key' => $key,
                'title' => $title,
                'content' => $editableContent,
                'sort_order' => $sortOrder,
                'is_visible' => $isVisible,
                'generation_status' => 'edited',
            ]);

            return;
        }

        $existingContent = is_array($existing->content)
            ? $existing->content
            : [];

        $contentChanged = false;

        foreach ($compareKeys as $field) {
            $oldValue = $existingContent[$field] ?? null;
            $newValue = $editableContent[$field] ?? null;

            if (
                $this->normalizeForComparison($oldValue)
                !== $this->normalizeForComparison($newValue)
            ) {
                $contentChanged = true;
                break;
            }
        }

        $hasChanged =
            $existing->title !== $title
            || $contentChanged
            || (bool) $existing->is_visible !== $isVisible;

        $mergedContent = array_replace(
            $existingContent,
            $editableContent
        );

        $existing->update([
            'title' => $title,
            'content' => $mergedContent,
            'sort_order' => $sortOrder,
            'is_visible' => $isVisible,
            'generation_status' => $hasChanged
                ? 'edited'
                : $existing->generation_status,
        ]);
    }

    /**
     * Choose the same offerings list that the editor displays.
     */
    private function getOfferingsKey(array $content): string
    {
        foreach (['courses', 'services', 'products', 'items'] as $key) {
            if (isset($content[$key])) {
                return $key;
            }
        }

        return 'items';
    }

    /**
     * Remove blank entries from an editable list.
     */
    private function cleanList(array $items): array
    {
        return array_values(array_filter(
            array_map(
                fn ($item) => is_string($item) ? trim($item) : '',
                $items
            ),
            fn ($item) => $item !== ''
        ));
    }

    /**
     * Normalize values before comparing editable fields.
     */
    private function normalizeForComparison($value)
    {
        if (is_string($value)) {
            return trim($value);
        }

        if (is_array($value)) {
            return $this->cleanList($value);
        }

        return $value;
    }

    public function publish(Website $website)
    {
        $this->authorizeWebsite($website);

        $website->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('websites.edit', $website)
            ->with('success', 'Your website is now published!');
    }

    public function unpublish(Website $website)
    {
        $this->authorizeWebsite($website);

        $website->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()
            ->route('websites.edit', $website)
            ->with('success', 'Your website has been unpublished.');
    }

    public function publicShow(string $slug)
    {
        $website = Website::where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'business',
                'business.products' => function ($query) {
                    $query->where('status', 'active')
                        ->orderBy('name');
                },
                'sections' => function ($query) {
                    $query->orderBy('sort_order');
                },
            ])
            ->firstOrFail();

        // Count each request to the published public website.
        $website->increment('visit_count');

        return view('websites.public', compact('website'));
    }

    /**
     * Verify that the logged-in owner owns this website.
     */
    private function authorizeWebsite(Website $website): void
    {
        abort_unless(
            (int) $website->business->user_id === (int) auth()->id(),
            403,
            'You are not authorized to manage this website.'
        );
    }
}