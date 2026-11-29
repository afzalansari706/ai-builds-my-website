<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryDashboardController extends Controller
{
    public function index(Business $business)
    {
        $this->authorizeBusiness($business);

        $enquiries = Enquiry::where('business_id', $business->id)
            ->latest()
            ->get();

        return view('enquiries.index', compact('business', 'enquiries'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry)
    {
        abort_unless(
            (int) $enquiry->business->user_id === (int) auth()->id(),
            403,
            'You are not authorized to update this enquiry.'
        );

        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,resolved'],
        ]);

        $enquiry->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status_success', 'Enquiry status updated successfully!');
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