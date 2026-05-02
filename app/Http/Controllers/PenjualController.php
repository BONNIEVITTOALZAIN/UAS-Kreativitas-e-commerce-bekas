<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PenjualController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // FIX #13: Paginate — bukan get()
        $products = Product::where('user_id', $user->id)
            ->with(['category', 'conversations.buyer'])
            ->latest()
            ->paginate(10);

        $stats = [
            'total'    => Product::where('user_id', $user->id)->count(),
            'pending'  => Product::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved' => Product::where('user_id', $user->id)->where('status', 'approved')->count(),
            'rejected' => Product::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'sold'     => Product::where('user_id', $user->id)->where('status', 'sold')->count(),
        ];

        return view('penjual.dashboard', compact('products', 'stats'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('penjual.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:20',
            'price'       => 'required|numeric|min:1000', // FIX #9: min 1000
            'condition'   => 'required|in:Baru,Seperti Baru,Bagus,Cukup Bagus,Perlu Perbaikan',
            'photos'      => 'required|array|min:1|max:5',
            'photos.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('products', 'public');
            }
        }

        Product::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'condition'   => $request->condition,
            'status'      => 'pending',
            'photos'      => $photos,
        ]);

        return redirect()->route('penjual.dashboard')
            ->with('success', 'Produk berhasil diajukan dan sedang menunggu verifikasi admin.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);

        if ($product->status === 'approved') {
            return back()->with('error', 'Produk yang sudah disetujui tidak dapat diedit.');
        }

        $categories = Category::all();
        return view('penjual.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        Gate::authorize('update', $product);

        if ($product->status === 'approved') {
            return back()->with('error', 'Produk yang sudah disetujui tidak dapat diedit.');
        }

        $existingPhotos = $product->photos ?? [];
        $existingCount  = count($existingPhotos);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:20',
            'price'       => 'required|numeric|min:1000',
            'condition'   => 'required|in:Baru,Seperti Baru,Bagus,Cukup Bagus,Perlu Perbaikan',
            'photos'      => ['nullable', 'array', 'max:' . (5 - $existingCount)], // FIX #5: limit total
            'photos.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // FIX #4: Hapus foto yang dihapus user dari storage
        $deletedIndexes = $request->input('delete_photos', []);
        $updatedPhotos  = [];
        foreach ($existingPhotos as $i => $path) {
            if (in_array((string) $i, $deletedIndexes)) {
                Storage::disk('public')->delete($path); // hapus file lama
            } else {
                $updatedPhotos[] = $path;
            }
        }

        // Tambah foto baru
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $updatedPhotos[] = $photo->store('products', 'public');
            }
        }

        $product->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'condition'   => $request->condition,
            'status'      => 'pending',
            'photos'      => $updatedPhotos,
        ]);

        return redirect()->route('penjual.dashboard')
            ->with('success', 'Produk berhasil diperbarui dan kembali dalam review.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        if ($product->status === 'approved') {
            return back()->with('error', 'Produk yang sudah disetujui tidak dapat dihapus langsung. Tandai sebagai terjual terlebih dahulu.');
        }

        if ($product->photos) {
            foreach ($product->photos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $product->delete();
        return redirect()->route('penjual.dashboard')->with('success', 'Produk berhasil dihapus.');
    }

    // FIX #10: Tandai produk terjual dengan memilih pembeli asli
    public function markSold(Request $request, Product $product)
    {
        Gate::authorize('update', $product);

        if ($product->status !== 'approved') {
            return back()->with('error', 'Hanya produk yang sudah disetujui yang bisa ditandai terjual.');
        }

        $request->validate([
            'buyer_id' => 'required|exists:users,id'
        ]);

        $product->update([
            'status'   => 'sold',
            'buyer_id' => $request->buyer_id
        ]);

        return redirect()->route('penjual.dashboard')
            ->with('success', 'Produk "' . $product->name . '" berhasil ditandai terjual!');
    }

    // FIX #4: Hapus foto individual (AJAX-friendly juga)
    public function destroyPhoto(Request $request, Product $product, int $idx)
    {
        Gate::authorize('update', $product);

        $photos = $product->photos ?? [];
        if (isset($photos[$idx])) {
            Storage::disk('public')->delete($photos[$idx]);
            array_splice($photos, $idx, 1);
            $product->update(['photos' => array_values($photos)]);
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
