<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Website;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if (empty($validated['email']) && empty($validated['phone'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Please provide either an email address or phone number.',
                ]);
        }

        $website = Website::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        Enquiry::create([
            'business_id' => $website->business_id,
            'website_id' => $website->id,
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('enquiry_success', 'Your enquiry has been submitted successfully!');
    }
}