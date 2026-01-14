<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter by gender
        if ($request->filled('gender') && in_array($request->gender, ['MAN', 'WOMAN', 'KIDS'])) {
            $query->where('gender', $request->gender);
        }

        // Filter by type
        $validTypes = ['ALL', 'TORSO', 'LEGS', 'SHOES', 'ACCESSORIES'];
        if ($request->filled('type') && in_array($request->type, $validTypes) && $request->type !== 'ALL') {
            $query->where('type', $request->type);
        }

        // Only show products where discount_end is in the future
        $query->where('discount_end', '>=', now());

        $products = $query->latest()->get();


        // new function to get banner products
        $bannerProducts = \App\Models\Product::latest()
            ->take(3)
            ->get();

        // Pass all products for the rest of the page if needed
        $products = \App\Models\Product::all();

        return view('home', compact('bannerProducts', 'products'));
        //old function
        // return view('home', compact('products'));
    }
}
