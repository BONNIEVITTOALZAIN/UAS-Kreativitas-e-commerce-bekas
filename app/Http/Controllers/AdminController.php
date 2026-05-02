<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /* ─────────────── DASHBOARD ─────────────── */

    public function dashboard()
    {
        $stats = [
            'total_users'     => User::count(),
            'total_penjual'   => User::where('role', 'penjual')->count(),
            'total_produk'    => Product::count(),
            'produk_pending'  => Product::where('status', 'pending')->count(),
            'produk_approved' => Product::where('status', 'approved')->count(),
            'total_laporan'   => \App\Models\Report::where('status', 'pending')->count(),
        ];

        // Chart data: Products created per day (last 7 days)
        $chartData = Product::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count', 'date')->toArray();

        $dates = [];
        $counts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dates[] = now()->subDays($i)->format('d M');
            $counts[] = $chartData[$date] ?? 0;
        }

        $pending = Product::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pending', 'dates', 'counts'));
    }

    /* ─────────────── USERS ─────────────── */

    public function users(Request $request)
    {
        $query = User::latest();

        // FIX #12: Tambah fitur pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
            'role'     => 'required|in:admin,penjual,pembeli,kurir',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,penjual,pembeli,kurir',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'confirmed|min:8']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        // FIX #3: Guard — admin tidak bisa hapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    /* ─────────────── PRODUCTS ─────────────── */

    public function products(Request $request)
    {
        $query = Product::with(['user', 'category'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FIX #12: Pencarian produk di admin
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        $products = $query->paginate(15)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function showProduct(Product $product)
    {
        $product->load(['user', 'category']);
        return view('admin.products.show', compact('product'));
    }

    public function approveProduct(Product $product)
    {
        $product->update([
            'status'           => 'approved',
            'rejection_reason' => null,
        ]);

        $product->user->notify(new \App\Notifications\ProductStatusNotification($product, 'approved'));

        return back()->with('success', 'Produk berhasil disetujui dan dipublikasikan.');
    }

    public function rejectProduct(Request $request, Product $product)
    {
        // FIX #7: Simpan alasan penolakan
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $product->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        $product->user->notify(new \App\Notifications\ProductStatusNotification($product, 'rejected', $request->rejection_reason));

        return back()->with('success', 'Produk ditolak dengan alasan yang sudah diberikan.');
    }

    /* ─────────────── CATEGORIES ─────────────── */

    public function categories()
    {
        $categories = Category::withCount('products')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:categories']);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    // FIX #15: Edit/rename kategori
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    /* ─────────────── WITHDRAWALS ─────────────── */

    public function withdrawals(Request $request)
    {
        $query = \App\Models\Withdrawal::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->paginate(15)->withQueryString();
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function approveWithdrawal(\App\Models\Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $withdrawal->update(['status' => 'completed']);
        // Tidak perlu increment/decrement lagi karena saldo user sudah dikurangi saat pengajuan (store)

        return back()->with('success', 'Penarikan dana disetujui. Pastikan Anda sudah mentransfer dana ke rekening yang tertera.');
    }

    public function rejectWithdrawal(Request $request, \App\Models\Withdrawal $withdrawal)
    {
        $request->validate(['admin_note' => 'required|string|max:500']);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $withdrawal->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note
        ]);

        // Kembalikan saldo ke user karena permintaan ditolak
        $withdrawal->user->increment('balance', $withdrawal->amount);

        return back()->with('success', 'Penarikan dana ditolak. Saldo telah dikembalikan ke pengguna.');
    }
}
