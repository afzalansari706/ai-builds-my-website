<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Website;
use App\Models\Enquiry;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Platform-wide statistics
        $totalUsers = User::count();

        $totalOwners = User::where('role', 'owner')->count();

        $totalBusinesses = Business::count();

        $totalWebsites = Website::count();

        $publishedWebsites = Website::where('status', 'published')->count();

        $draftWebsites = Website::where('status', 'draft')->count();

        $totalEnquiries = Enquiry::count();

        // Latest registered users
        $recentUsers = User::latest()
            ->take(5)
            ->get();

        // Latest registered businesses
        $recentBusinesses = Business::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOwners',
            'totalBusinesses',
            'totalWebsites',
            'publishedWebsites',
            'draftWebsites',
            'totalEnquiries',
            'recentUsers',
            'recentBusinesses'
        ));
    }
}