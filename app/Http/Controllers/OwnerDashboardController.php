<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Product;
use App\Models\Enquiry;
use App\Models\Website;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $businesses = Business::where('user_id', auth()->id())
            ->with([
                'websites' => function ($query) {
                    $query->latest();
                },
            ])
            ->withCount('websites')
            ->latest()
            ->get();

        $businessIds = $businesses->pluck('id');

        $totalBusinesses = $businesses->count();
        $totalWebsites = $businesses->sum('websites_count');

        $publishedWebsites = $businesses->sum(function ($business) {
            return $business->websites
                ->where('status', 'published')
                ->count();
        });

        $draftWebsites = max(0, $totalWebsites - $publishedWebsites);

        $publishedPercentage = $totalWebsites > 0
            ? round(($publishedWebsites / $totalWebsites) * 100)
            : 0;

        $totalProducts = Product::whereIn('business_id', $businessIds)->count();

        $activeProducts = Product::whereIn('business_id', $businessIds)
            ->where('status', 'active')
            ->count();

        $inactiveProducts = max(0, $totalProducts - $activeProducts);

        $activeProductPercentage = $totalProducts > 0
            ? round(($activeProducts / $totalProducts) * 100)
            : 0;

        $totalEnquiries = Enquiry::whereIn('business_id', $businessIds)->count();

        $newEnquiries = Enquiry::whereIn('business_id', $businessIds)
            ->where('status', 'new')
            ->count();

        // Total public visits across the owner's websites.
        $totalWebsiteVisits = Website::whereIn('business_id', $businessIds)
            ->where('status', 'published')
            ->sum('visit_count');

        $chartStart = now()->startOfMonth()->subMonths(5);

        $enquiries = Enquiry::whereIn('business_id', $businessIds)
            ->where('created_at', '>=', $chartStart)
            ->get(['created_at']);

        $monthlyEnquiries = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);

            $monthlyEnquiries[] = [
                'label' => $month->format('M'),
                'key' => $month->format('Y-m'),
                'count' => 0,
            ];
        }

        foreach ($enquiries as $enquiry) {
            $key = $enquiry->created_at->format('Y-m');

            foreach ($monthlyEnquiries as &$monthData) {
                if ($monthData['key'] === $key) {
                    $monthData['count']++;
                    break;
                }
            }

            unset($monthData);
        }

        $maxMonthlyEnquiries = max(
            array_column($monthlyEnquiries, 'count') ?: [0]
        );

        foreach ($monthlyEnquiries as &$monthData) {
            $monthData['height'] = $maxMonthlyEnquiries > 0
                ? round(($monthData['count'] / $maxMonthlyEnquiries) * 100)
                : 0;
        }

        unset($monthData);

        return view('owner.dashboard', compact(
            'businesses',
            'totalBusinesses',
            'totalWebsites',
            'publishedWebsites',
            'draftWebsites',
            'publishedPercentage',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'activeProductPercentage',
            'totalEnquiries',
            'newEnquiries',
            'totalWebsiteVisits',
            'monthlyEnquiries'
        ));
    }
}