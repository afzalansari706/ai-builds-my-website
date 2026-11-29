<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class LaravelWebsiteGenerator
{
    public function generate(Business $business): Website
    {
        return DB::transaction(function () use ($business) {

            $facts = $business->facts()
                ->where(function ($query) {
                    $query->where('verification_status', 'confirmed')
                        ->orWhere('is_user_confirmed', true);
                })
                ->get();

            $factData = [];

            foreach ($facts as $fact) {
                $key = Str::snake($fact->fact_key);

                $value = trim((string) $fact->fact_value);

                if ($key !== '' && $value !== '') {
                    $factData[$key][] = $value;
                }
            }

            $website = $business->websites()->first();

            $isNewWebsite = !$website;

            if (!$website) {
                $website = new Website();

                $website->business_id = $business->id;
                $website->slug = $this->generateSlug($business);
                $website->status = 'draft';
                $website->published_at = null;
                $website->design_settings = [];
                $website->seo_data = [];
            }

            $website->title = $business->name;

            $seoData = $website->seo_data ?? [];

            $seoData['description'] = $business->description
                ?: 'Welcome to ' . $business->name . '.';

            $seoData['generation_provider'] = 'laravel';

            $website->seo_data = $seoData;

            /*
             * Empty generated frontend activates the existing
             * Laravel Blade fallback design in websites.public.
             */
            $website->generated_html = null;
            $website->generated_css = null;

            $website->save();

            $this->generateSections(
                $website,
                $business,
                $factData
            );

            return $website->fresh([
                'business',
                'sections',
            ]);
        });
    }

    private function generateSections(
        Website $website,
        Business $business,
        array $facts
    ): void {
        $this->saveSection(
            $website,
            'hero',
            $business->name,
            [
                'heading' => $business->name,
                'subheading' => $business->description ?? '',
            ],
            1,
            true
        );

        $aboutDescription = $this->firstFact(
            $facts,
            [
                'about',
                'about_us',
                'description',
                'business_description',
            ]
        ) ?? $business->description ?? '';

        $this->saveSection(
            $website,
            'about',
            'About Us',
            [
                'description' => $aboutDescription,
            ],
            2,
            trim($aboutDescription) !== ''
        );

        $offerings = $this->findOfferingFacts($facts);

        $offeringKey = $this->getOfferingKey($business);

        $this->saveSection(
            $website,
            'offerings',
            $this->getOfferingsTitle($business),
            [
                'intro' => '',
                $offeringKey => $offerings,
            ],
            3,
            !empty($offerings)
        );

        $phone = $this->firstFact(
            $facts,
            ['phone', 'phone_number', 'contact_number', 'mobile']
        ) ?? '';

        $email = $this->firstFact(
            $facts,
            ['email', 'email_address', 'contact_email']
        ) ?? '';

        $address = $this->firstFact(
            $facts,
            ['address', 'business_address', 'location']
        ) ?? '';

        $this->saveSection(
            $website,
            'contact',
            'Contact Us',
            [
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
            ],
            100,
            true
        );

        $this->generateAdditionalSections(
            $website,
            $facts
        );
    }

    private function generateAdditionalSections(
        Website $website,
        array $facts
    ): void {
        $excludedKeys = [
            'hero',
            'about',
            'about_us',
            'description',
            'business_description',
            'phone',
            'phone_number',
            'contact_number',
            'mobile',
            'email',
            'email_address',
            'contact_email',
            'address',
            'business_address',
            'location',
            'courses',
            'services',
            'products',
            'offerings',
            'items',
        ];

        $sortOrder = 4;

        foreach ($facts as $key => $values) {

            if (in_array($key, $excludedKeys, true)) {
                continue;
            }

            $title = Str::headline($key);

            $this->saveSection(
                $website,
                $key,
                $title,
                [
                    'description' => '',
                    'intro' => '',
                    'items' => array_values(array_unique($values)),
                ],
                $sortOrder++,
                !empty($values)
            );
        }
    }

    private function saveSection(
        Website $website,
        string $key,
        string $title,
        array $content,
        int $sortOrder,
        bool $isVisible
    ): void {
        $existing = $website->sections()
            ->where('section_key', $key)
            ->first();

        /*
         * Preserve sections manually edited by the owner.
         */
        if (
            $existing
            && $existing->generation_status === 'edited'
        ) {
            return;
        }

        $website->sections()->updateOrCreate(
            [
                'section_key' => $key,
            ],
            [
                'title' => $title,
                'content' => $content,
                'sort_order' => $sortOrder,
                'is_visible' => $isVisible,
                'generation_status' => 'generated',
            ]
        );
    }

    private function findOfferingFacts(array $facts): array
    {
        $keys = [
            'courses',
            'services',
            'products',
            'offerings',
            'items',
        ];

        $offerings = [];

        foreach ($keys as $key) {
            if (!empty($facts[$key])) {
                $offerings = array_merge(
                    $offerings,
                    $facts[$key]
                );
            }
        }

        return array_values(array_unique($offerings));
    }

    private function firstFact(
        array $facts,
        array $possibleKeys
    ): ?string {
        foreach ($possibleKeys as $key) {
            if (!empty($facts[$key])) {
                return implode(', ', $facts[$key]);
            }
        }

        return null;
    }

    private function getOfferingKey(Business $business): string
    {
        $type = strtolower($business->business_type ?? '');

        if (str_contains($type, 'coach') || str_contains($type, 'education')) {
            return 'courses';
        }

        if (
            str_contains($type, 'restaurant')
            || str_contains($type, 'salon')
        ) {
            return 'services';
        }

        if (
            str_contains($type, 'eyewear')
            || str_contains($type, 'clothing')
            || str_contains($type, 'shop')
        ) {
            return 'products';
        }

        return 'items';
    }

    private function getOfferingsTitle(Business $business): string
    {
        return match ($this->getOfferingKey($business)) {
            'courses' => 'Our Courses',
            'services' => 'Our Services',
            'products' => 'Our Products',
            default => 'What We Offer',
        };
    }

    private function generateSlug(Business $business): string
    {
        $baseSlug = Str::slug($business->name);

        if ($baseSlug === '') {
            $baseSlug = 'business-' . $business->id;
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Website::where('slug', $slug)->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}