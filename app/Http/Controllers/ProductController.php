<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Business $business)
    {
        $this->authorizeBusiness($business);

        $products = $business->products()
            ->latest()
            ->get();

        return view('products.index', compact('business', 'products'));
    }

    public function create(Business $business)
    {
        $this->authorizeBusiness($business);

        return view('products.create', compact('business'));
    }

    public function store(Request $request, Business $business)
    {
        $this->authorizeBusiness($business);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'price' => 'nullable|numeric|min:0|max:99999999.99',
            'specifications' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:draft,active,inactive',
        ]);

        $specifications = [];

        if (!empty($validated['specifications'])) {
            $specifications = array_values(array_filter(
                array_map(
                    'trim',
                    preg_split('/\r\n|\r|\n/', $validated['specifications'])
                ),
                fn ($item) => $item !== ''
            ));
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store("products/{$business->id}", 'public');
        }

        $business->products()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? null,
            'specifications' => $specifications,
            'image_path' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Item added successfully!');
    }

    public function edit(Business $business, Product $product)
    {
        $this->authorizeBusiness($business);
        $this->authorizeProduct($business, $product);

        return view('products.edit', compact('business', 'product'));
    }

    public function update(Request $request, Business $business, Product $product)
    {
        $this->authorizeBusiness($business);
        $this->authorizeProduct($business, $product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'price' => 'nullable|numeric|min:0|max:99999999.99',
            'specifications' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:draft,active,inactive',
        ]);

        $specifications = [];

        if (!empty($validated['specifications'])) {
            $specifications = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $validated['specifications'])),
                fn ($item) => $item !== ''
            ));
        }

        $product->name = $validated['name'];
        $product->description = $validated['description'] ?? null;
        $product->price = $validated['price'] ?? null;
        $product->specifications = $specifications;
        $product->status = $validated['status'];

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store("products/{$business->id}", 'public');

            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $product->image_path = $newImagePath;
        }

        $product->save();

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Item updated successfully!');
    }

    public function destroy(Business $business, Product $product)
    {
        $this->authorizeBusiness($business);
        $this->authorizeProduct($business, $product);

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()
            ->route('businesses.products.index', $business->id)
            ->with('success', 'Item deleted successfully!');
    }

    private function authorizeBusiness(Business $business): void
    {
        abort_unless(
            (int) $business->user_id === (int) auth()->id(),
            403,
            'You are not authorized to access this business.'
        );
    }

    private function authorizeProduct(
        Business $business,
        Product $product
    ): void {
        abort_unless(
            (int) $product->business_id === (int) $business->id,
            404
        );
    }
}