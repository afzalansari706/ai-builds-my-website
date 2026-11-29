<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Services\WebsiteGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebsiteDesignController extends Controller
{
    public function update(
        Request $request,
        Website $website,
        WebsiteGenerator $websiteGenerator
    ) {
        // Only the owner of this website can change its design.
        abort_unless(
            $website->business()->where('user_id', auth()->id())->exists(),
            403
        );

        $validated = $request->validate([
            'primary_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'secondary_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'gradient_style' => [
                'required',
                'in:linear,diagonal,radial',
            ],

            'theme_mode' => [
                'required',
                'in:light,dark',
            ],

            'animations_enabled' => [
                'required',
                'boolean',
            ],

            'animation_style' => [
                'required',
                'in:fade,slide',
            ],

            'font_family' => [
                'required',
                'in:modern,elegant,classic',
            ],
        ]);

        // Save the selected design settings first.
        $website->design_settings = [
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'gradient_style' => $validated['gradient_style'],
            'theme_mode' => $validated['theme_mode'],
            'animations_enabled' => (bool) $validated['animations_enabled'],
            'animation_style' => $validated['animation_style'],
            'font_family' => $validated['font_family'],
        ];

        $website->save();

        // Original Laravel-generated websites remain unchanged.
        $isGeminiWebsite = !empty($website->generated_html)
            && !empty($website->generated_css);

        if (!$isGeminiWebsite) {
            return redirect()
                ->route('websites.edit', $website)
                ->with(
                    'success',
                    'Website design settings saved successfully!'
                );
        }

        // Regenerate the Gemini frontend using the saved design settings.
        try {
            $website->load('business');

            $websiteGenerator->generate($website->business);

            $website->refresh();

            $frontendGeneration = $website->seo_data['frontend_generation'] ?? [];

            if (
                ($frontendGeneration['status'] ?? null) !== 'success'
                || empty($website->generated_html)
                || empty($website->generated_css)
            ) {
                throw new \RuntimeException(
                    $frontendGeneration['error']
                        ?? 'Gemini could not regenerate the website frontend.'
                );
            }

            return redirect()
                ->route('websites.edit', $website)
                ->with(
                    'success',
                    'Website design updated and Gemini frontend regenerated successfully!'
                );

        } catch (Throwable $exception) {
            Log::warning(
                'Gemini frontend regeneration failed after design update.',
                [
                    'website_id' => $website->id,
                    'business_id' => $website->business_id,
                    'error' => $exception->getMessage(),
                ]
            );

            return redirect()
                ->route('websites.edit', $website)
                ->with(
                    'warning',
                    'Your design settings were saved, but Gemini could not regenerate the frontend. Please try again.'
                );
        }
    }
}