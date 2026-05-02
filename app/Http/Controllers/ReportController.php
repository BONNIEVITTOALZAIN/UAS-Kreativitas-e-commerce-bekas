<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request, Product $product)
    {
        if (Auth::id() === $product->user_id) {
            return back()->with('error', 'Anda tidak dapat melaporkan produk Anda sendiri.');
        }

        $request->validate([
            'reason'      => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        Report::create([
            'user_id'     => Auth::id(),
            'product_id'  => $product->id,
            'reason'      => $request->reason,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Laporan berhasil dikirim. Admin akan segera meninjaunya.');
    }

    public function index()
    {
        $reports = Report::with(['user', 'product.user'])->latest()->paginate(15);
        return view('admin.reports.index', compact('reports'));
    }

    public function resolve(Report $report)
    {
        $report->update(['status' => 'resolved']);
        return back()->with('success', 'Laporan telah ditandai sebagai diselesaikan.');
    }
}
