<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourierController extends Controller
{
    public function dashboard()
    {
        // Pesanan yang siap dikirim (sudah dibayar / processed)
        $availableOrders = Order::whereIn('status', ['paid', 'processed'])
            ->whereNull('courier_id')
            ->with(['product', 'buyer'])
            ->latest()
            ->get();

        // Pesanan yang sedang dikumpulkan/dikirim oleh kurir ini
        $myOrders = Order::where('courier_id', Auth::id())
            ->whereIn('status', ['shipping', 'delivered'])
            ->with(['product', 'buyer'])
            ->latest()
            ->get();

        return view('courier.dashboard', compact('availableOrders', 'myOrders'));
    }

    public function pickup(Order $order)
    {
        if ($order->courier_id && $order->courier_id !== Auth::id()) {
            return back()->with('error', 'Pesanan ini sudah diambil kurir lain.');
        }

        $order->update([
            'courier_id' => Auth::id(),
            'status'     => 'shipping',
            'tracking_number' => 'BEKAS-' . strtoupper(Str::random(8))
        ]);

        return back()->with('success', 'Paket berhasil diambil. Silakan antar ke alamat pembeli.');
    }

    public function deliver(Order $order, Request $request)
    {
        if ($order->courier_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'pod_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $request->file('pod_photo')->store('pod_photos', 'public');

        $order->update([
            'status' => 'delivered',
            'pod_photo' => $photoPath
        ]);

        return back()->with('success', 'Status diperbarui: Barang telah sampai di tujuan dengan bukti foto.');
    }
}
