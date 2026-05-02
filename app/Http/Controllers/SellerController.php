<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function show(User $user)
    {
        if ($user->role !== 'penjual' && $user->role !== 'admin') {
            abort(404);
        }

        $products = Product::with(['category'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        $user->load(['reviewsAsSeller.user', 'reviewsAsSeller.product']);
        $reviews = $user->reviewsAsSeller()->latest()->paginate(10);
        $averageRating = $user->reviewsAsSeller()->avg('rating') ?? 0;
        $totalReviews = $user->reviewsAsSeller()->count();

        return view('seller.show', compact('user', 'products', 'reviews', 'averageRating', 'totalReviews'));
    }
}
