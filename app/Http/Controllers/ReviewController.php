<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        // Must be the verified buyer
        if (Auth::id() !== $product->buyer_id) {
            return back()->with('error', 'Hanya pembeli yang terverifikasi yang dapat memberikan ulasan untuk produk ini.');
        }

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if already reviewed by this user
        if (Review::where('user_id', Auth::id())->where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $product->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda.');
    }
}
