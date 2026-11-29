<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\LaravelWebsiteGenerator;
use Illuminate\Http\RedirectResponse;

class LaravelWebsiteGenerationController extends Controller
{
    public function __invoke(
        Business $business,
        LaravelWebsiteGenerator $generator
    ): RedirectResponse {
        abort_unless(
            (int) $business->user_id === (int) auth()->id(),
            403,
            'You are not authorized to manage this business.'
        );

        $website = $generator->generate($business);

        return redirect()
            ->route('websites.preview', $website)
            ->with(
                'success',
                'Your website has been generated successfully using Laravel!'
            );
    }
}