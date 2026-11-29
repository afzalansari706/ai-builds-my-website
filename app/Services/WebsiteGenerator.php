<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class WebsiteGenerator
{
    public function __construct(
        private GeminiWebsiteContentGenerator $geminiGenerator,
        private GeminiWebsiteDesignGenerator $designGenerator,
        private GeneratedFrontendSanitizer $frontendSanitizer
    ) {
    }

    public function generate(Business $business): Website
    {
        $facts = $business->facts()
            ->where('verification_status', 'confirmed')
            ->where('is_user_confirmed', true)
            ->get()
            ->groupBy('fact_key');

        $verifiedFacts = $facts
            ->map(function ($items) {
                return $items->pluck('fact_value')
                    ->filter()
                    ->values()
                    ->all();
            })
            ->toArray();

        $getFact = function (array $keys) use ($facts) {
            foreach ($keys as $key) {
                $values = $facts->get($key, collect());

                foreach ($values as $item) {
                    $value = $this->cleanValue($item->fact_value);

                    if ($value !== null) {
                        return $value;
                    }
                }
            }

            return null;
        };

        $getList = function (array $keys) use ($facts) {
            $values = [];

            foreach ($keys as $key) {
                $items = $facts->get($key, collect());

                foreach ($items as $item) {
                    $value = $this->cleanValue($item->fact_value);

                    if ($value !== null) {
                        $values[] = $value;
                    }
                }
            }

            return array_values(array_unique($values));
        };

        $category = $this->detectCategory($business);

        $description = $getFact([
            'description',
            'business_description',
        ]) ?? $this->cleanValue($business->description);

        $courses = $getList(['course', 'courses']);
        $services = $getList(['service', 'services']);
        $products = $getList(['product', 'products']);

        $offerings = array_values(array_unique(array_merge(
            $courses,
            $services,
            $products
        )));

        $phone = $getFact([
            'contact_number',
            'contact',
            'phone',
            'contact_numbers',
        ]);

        $address = $getFact(['address', 'location']);

        $email = $getFact([
            'email',
            'email_addresses',
        ]);

        $categorySections = $this->buildCategorySections(
            $category,
            $getFact,
            $getList
        );

        /*
         * GEMINI CONTENT GENERATION
         */

        $aiContent = null;
        $aiStatus = 'fallback_used';
        $aiError = null;

        try {
            $aiContent = $this->geminiGenerator->generate(
                $business,
                $verifiedFacts
            );

            $requiredFields = [
                'hero_subheading',
                'about_description',
                'offerings_intro',
            ];

            foreach ($requiredFields as $field) {
                if (
                    !isset($aiContent[$field])
                    || !is_string($aiContent[$field])
                    || trim($aiContent[$field]) === ''
                ) {
                    throw new RuntimeException(
                        "Gemini returned incomplete website content: {$field}"
                    );
                }
            }

            $aiStatus = 'success';

        } catch (Throwable $exception) {
            $aiError = $exception->getMessage();
            $aiContent = null;

            Log::warning(
                'Gemini website content generation failed. Using fallback content.',
                [
                    'business_id' => $business->id,
                    'model' => config('services.gemini.model'),
                    'error' => $aiError,
                ]
            );
        }

        $heroSubheading = $this->cleanValue(
            $aiContent['hero_subheading'] ?? null
        ) ?? $description
            ?? $this->cleanValue($business->business_type)
            ?? $business->city;

        $aboutDescription = $this->cleanValue(
            $aiContent['about_description'] ?? null
        ) ?? $description;

        $offeringsIntro = $this->cleanValue(
            $aiContent['offerings_intro'] ?? null
        );

        /*
         * BUILD NEW WEBSITE SECTIONS
         */

        $sections = [
            [
                'section_key' => 'hero',
                'title' => 'Welcome',
                'content' => [
                    'heading' => $business->name,
                    'subheading' => $heroSubheading,
                    'city' => $business->city,
                ],
                'sort_order' => 1,
                'is_visible' => true,
                'generation_status' => 'completed',
            ],

            [
                'section_key' => 'about',
                'title' => 'About Us',
                'content' => [
                    'description' => $aboutDescription,
                    'business_name' => $business->name,
                ],
                'sort_order' => 2,
                'is_visible' => !empty($aboutDescription),
                'generation_status' => 'completed',
            ],

            [
                'section_key' => 'offerings',
                'title' => $this->getOfferingsTitle($category),
                'content' => [
                    'intro' => $offeringsIntro,
                    'courses' => $courses,
                    'services' => $services,
                    'products' => $products,
                    'items' => $offerings,
                ],
                'sort_order' => 3,
                'is_visible' => !empty($offerings),
                'generation_status' => 'completed',
            ],

            [
                'section_key' => 'contact',
                'title' => 'Contact Us',
                'content' => [
                    'address' => $address,
                    'phone' => $phone,
                    'email' => $email,
                    'city' => $business->city,
                ],
                'sort_order' => 100,
                'is_visible' => !empty($address)
                    || !empty($phone)
                    || !empty($email),
                'generation_status' => 'completed',
            ],
        ];

        foreach ($categorySections as $section) {
            $sections[] = $section;
        }

        /*
         * LOAD EXISTING WEBSITE AND MANUALLY EDITED SECTIONS
         */

        $existingWebsite = $business->websites()
            ->with('sections')
            ->first();

        $designSettings = $existingWebsite?->design_settings ?? [];

        if (!is_array($designSettings)) {
            $designSettings = [];
        }

        /*
         * Start with newly generated sections.
         * Replace them with manually edited database sections
         * wherever the user has saved an edit.
         */

        $frontendSections = collect($sections)
            ->keyBy('section_key');

        if ($existingWebsite) {
            foreach ($existingWebsite->sections as $existingSection) {
                if ($existingSection->generation_status !== 'edited') {
                    continue;
                }

                $frontendSections->put(
                    $existingSection->section_key,
                    [
                        'section_key' => $existingSection->section_key,
                        'title' => $existingSection->title,
                        'content' => $existingSection->content ?? [],
                        'sort_order' => $existingSection->sort_order,
                        'is_visible' => $existingSection->is_visible,
                        'generation_status' => 'edited',
                    ]
                );
            }
        }

        $frontendSections = $frontendSections
            ->sortBy('sort_order')
            ->values()
            ->all();

        /*
         * GEMINI FRONTEND DESIGN GENERATION
         */

        $frontendStatus = 'fallback_used';
        $frontendError = null;
        $sanitizedFrontend = null;

        try {
            $generatedFrontend = $this->designGenerator->generate(
                $business,
                $verifiedFacts,
                $frontendSections,
                $designSettings
            );

            $sanitizedFrontend = $this->frontendSanitizer->sanitize(
                $generatedFrontend,
                $designSettings
            );

            if (
                !str_contains(
                    $sanitizedFrontend['html'],
                    'ai-site-root'
                )
            ) {
                throw new RuntimeException(
                    'Generated frontend is missing its required root container.'
                );
            }

            $frontendStatus = 'success';

        } catch (Throwable $exception) {
            $frontendError = $exception->getMessage();
            $sanitizedFrontend = null;

            Log::warning(
                'Gemini frontend generation failed. Preserving existing frontend or using Laravel fallback.',
                [
                    'business_id' => $business->id,
                    'model' => config('services.gemini.model'),
                    'error' => $frontendError,
                ]
            );
        }

        /*
         * SAVE WEBSITE AND SECTIONS
         */

        return DB::transaction(function () use (
            $business,
            $category,
            $aboutDescription,
            $sections,
            $aiStatus,
            $aiError,
            $frontendStatus,
            $frontendError,
            $sanitizedFrontend
        ) {
            $website = $business->websites()->first();

            $existingSeo = $website?->seo_data ?? [];

            if (!is_array($existingSeo)) {
                $existingSeo = [];
            }

            $websiteStatus = $website?->status ?? 'draft';

            $seoData = array_merge($existingSeo, [
                'title' => $business->name,

                'description' => $aboutDescription
                    ?? $business->name . ' - ' . $business->city,

                'city' => $business->city,

                'business_category' => $category,

                'ai_generation' => [
                    'provider' => $aiStatus === 'success'
                        ? 'gemini'
                        : 'rule_based_fallback',

                    'status' => $aiStatus,

                    'model' => $aiStatus === 'success'
                        ? config('services.gemini.model')
                        : null,

                    'generated_at' => now()->toDateTimeString(),

                    'error' => $aiError
                        ? mb_substr($aiError, 0, 1000)
                        : null,
                ],

                'frontend_generation' => [
                    'provider' => $frontendStatus === 'success'
                        ? 'gemini'
                        : 'laravel_fallback',

                    'status' => $frontendStatus,

                    'model' => $frontendStatus === 'success'
                        ? config('services.gemini.model')
                        : null,

                    'generated_at' => now()->toDateTimeString(),

                    'error' => $frontendError
                        ? mb_substr($frontendError, 0, 1000)
                        : null,
                ],
            ]);

            $websiteData = [
                'title' => $business->name,

                'slug' => Str::slug(
                    $business->name . '-' . $business->city
                ) . '-' . $business->id,

                'status' => $websiteStatus,

                'theme' => $website?->theme ?? 'modern',

                'seo_data' => $seoData,
            ];

            if ($frontendStatus === 'success') {
                $websiteData['generated_html'] =
                    $sanitizedFrontend['html'];

                $websiteData['generated_css'] =
                    $sanitizedFrontend['css'];
            }

            if ($website) {
                $website->update($websiteData);
            } else {
                $website = $business->websites()->create(
                    $websiteData
                );
            }

            $existingSections = $website->sections()
                ->get()
                ->keyBy('section_key');

            foreach ($sections as $section) {
                $existingSection = $existingSections->get(
                    $section['section_key']
                );

                if (
                    $existingSection
                    && $existingSection->generation_status === 'edited'
                ) {
                    continue;
                }

                $website->sections()->updateOrCreate(
                    [
                        'section_key' => $section['section_key'],
                    ],
                    $section
                );
            }

            return $website->load([
                'sections' => function ($query) {
                    $query->orderBy('sort_order');
                },
            ]);
        });
    }

    private function detectCategory(Business $business): string
    {
        $text = strtolower(
            ($business->name ?? '') . ' ' .
            ($business->business_type ?? '')
        );

        $categories = [
            'coaching' => [
                'coaching', 'tuition', 'tution', 'education',
                'educational', 'school', 'college', 'academy',
                'institute', 'classes', 'training',
            ],

            'restaurant' => [
                'restaurant', 'cafe', 'café', 'food', 'hotel',
                'bakery', 'dhaba', 'catering', 'fast food',
                'food service',
            ],

            'eyewear' => [
                'eyewear', 'optical', 'optician', 'spectacles',
                'glasses', 'sunglasses', 'vision', 'lens',
            ],

            'salon' => [
                'salon', 'beauty', 'spa', 'hair', 'makeup',
                'parlour', 'parlor',
            ],

            'clothing' => [
                'clothing', 'fashion', 'apparel', 'boutique',
                'garments', 'textile', 'dress', 'wear',
            ],
        ];

        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($text, $keyword)) {
                    return $category;
                }
            }
        }

        return 'general';
    }

    private function buildCategorySections(
        string $category,
        callable $getFact,
        callable $getList
    ): array {
        $sections = [];

        if ($category === 'coaching') {
            $batches = $getList([
                'batch', 'batches', 'batch_timing', 'timing',
                'opening_hours',
            ]);

            $faculty = $getList([
                'faculty', 'teacher', 'teachers',
                'instructor', 'instructors',
            ]);

            if (!empty($batches)) {
                $sections[] = $this->makeListSection(
                    'batches',
                    'Available Batches',
                    $batches,
                    4
                );
            }

            if (!empty($faculty)) {
                $sections[] = $this->makeListSection(
                    'faculty',
                    'Our Faculty',
                    $faculty,
                    5
                );
            }
        }

        if ($category === 'restaurant') {
            $menu = $getList([
                'menu_item', 'menu', 'food_item',
            ]);

            $hours = $getFact([
                'opening_hours', 'business_hours',
                'working_hours', 'hours',
            ]);

            if (!empty($menu)) {
                $sections[] = $this->makeListSection(
                    'menu',
                    'Our Menu',
                    $menu,
                    4
                );
            }

            if ($hours !== null) {
                $sections[] = $this->makeTextSection(
                    'hours',
                    'Opening Hours',
                    $hours,
                    5
                );
            }
        }

        if ($category === 'eyewear') {
            $collections = $getList([
                'collection', 'collections',
                'eyewear_collection',
            ]);

            $offers = $getList([
                'offer', 'offers', 'discount', 'promotion',
            ]);

            if (!empty($collections)) {
                $sections[] = $this->makeListSection(
                    'collections',
                    'Our Collections',
                    $collections,
                    4
                );
            }

            if (!empty($offers)) {
                $sections[] = $this->makeListSection(
                    'offers',
                    'Special Offers',
                    $offers,
                    5
                );
            }
        }

        if ($category === 'salon') {
            $pricing = $getList([
                'price', 'pricing', 'service_price',
            ]);

            $hours = $getFact([
                'opening_hours', 'business_hours',
                'working_hours', 'hours',
            ]);

            if (!empty($pricing)) {
                $sections[] = $this->makeListSection(
                    'pricing',
                    'Our Pricing',
                    $pricing,
                    4
                );
            }

            if ($hours !== null) {
                $sections[] = $this->makeTextSection(
                    'hours',
                    'Opening Hours',
                    $hours,
                    5
                );
            }
        }

        if ($category === 'clothing') {
            $collections = $getList([
                'collection', 'collections',
                'clothing_collection',
            ]);

            $offers = $getList([
                'offer', 'offers', 'discount', 'promotion',
            ]);

            if (!empty($collections)) {
                $sections[] = $this->makeListSection(
                    'collections',
                    'Our Collections',
                    $collections,
                    4
                );
            }

            if (!empty($offers)) {
                $sections[] = $this->makeListSection(
                    'offers',
                    'Special Offers',
                    $offers,
                    5
                );
            }
        }

        return $sections;
    }

    private function makeListSection(
        string $key,
        string $title,
        array $items,
        int $sortOrder
    ): array {
        return [
            'section_key' => $key,
            'title' => $title,
            'content' => [
                'intro' => '',
                'items' => $items,
            ],
            'sort_order' => $sortOrder,
            'is_visible' => !empty($items),
            'generation_status' => 'completed',
        ];
    }

    private function makeTextSection(
        string $key,
        string $title,
        string $text,
        int $sortOrder
    ): array {
        return [
            'section_key' => $key,
            'title' => $title,
            'content' => [
                'description' => $text,
            ],
            'sort_order' => $sortOrder,
            'is_visible' => true,
            'generation_status' => 'completed',
        ];
    }

    private function getOfferingsTitle(string $category): string
    {
        return match ($category) {
            'coaching' => 'Our Courses',
            'restaurant' => 'What We Serve',
            'eyewear' => 'Our Eyewear',
            'salon' => 'Our Services',
            'clothing' => 'Our Products',
            default => 'What We Offer',
        };
    }

    private function cleanValue(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim(strip_tags($value));

        if (
            $value === ''
            || in_array(strtolower($value), [
                'nothing',
                'none',
                'null',
                'n/a',
                'not available',
            ], true)
        ) {
            return null;
        }

        return $value;
    }
}