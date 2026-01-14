<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Mail\ProductCreated;
use Illuminate\Support\Facades\Mail;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('user_id', auth()->id()); // Start with user's products

        // Filter by gender if selected
        if ($request->filled('gender') && in_array($request->gender, ['MAN', 'WOMAN', 'KIDS'])) {
            $query->where('gender', $request->gender);
        }

        // Filter by type if selected
        $validTypes = ['ALL', 'TORSO', 'LEGS', 'SHOES', 'ACCESSORIES'];
        if ($request->filled('type') && in_array($request->type, $validTypes) && $request->type !== 'ALL') {
            $query->where('type', $request->type);
        }

        $products = $query->latest()->get(); // Order by newest first

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'gender' => 'required',
            'type' => 'required',
            'original_price' => 'required|numeric',
            'discount_price' => 'required|numeric',
            'discount_end' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['user_id'] = auth()->id();

        $product = Product::create($validated);

        // ✅ SEND EMAIL
        Mail::to(auth()->user()->email)->send(
            new ProductCreated($product)
        );

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully! Email sent.');
    }


    public function edit(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'gender' => 'required',
            'type' => 'required',
            'original_price' => 'required|numeric',
            'discount_price' => 'required|numeric',
            'discount_end' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        // Handle image
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Save new image
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index');
    }


    public function destroy(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);
        $product->delete();

        return redirect()->route('products.index');
    }
}
