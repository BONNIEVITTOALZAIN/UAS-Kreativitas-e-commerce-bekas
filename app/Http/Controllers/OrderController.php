<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function checkout(Product $product)
    {
        if ($product->status !== 'approved') {
            return back()->with('error', 'Produk ini tidak tersedia untuk dibeli.');
        }

        if (Auth::id() === $product->user_id) {
            return back()->with('error', 'Anda tidak dapat membeli produk Anda sendiri.');
        }

        return view('orders.checkout', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'recipient_name'  => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address'=> 'required|string',
        ]);

        if ($product->status !== 'approved') {
            return back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        $orderNumber = 'ORD-' . strtoupper(Str::random(10));
        
        // Simpan order awal
        $order = Order::create([
            'order_number'    => $orderNumber,
            'buyer_id'        => Auth::id(),
            'product_id'      => $product->id,
            'total_price'     => $product->price,
            'shipping_cost'   => 20000, // Static cost for now
            'status'          => 'pending',
            'recipient_name'  => $request->recipient_name,
            'recipient_phone' => $request->recipient_phone,
            'shipping_address'=> $request->shipping_address,
        ]);

        // Buat SNAP Token Midtrans
        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) ($order->total_price + $order->shipping_cost),
            ],
            'customer_details' => [
                'first_name' => $request->recipient_name,
                'phone'      => $request->recipient_phone,
            ],
            'item_details' => [
                [
                    'id'       => $product->id,
                    'price'    => (int) $product->price,
                    'quantity' => 1,
                    'name'     => Str::limit($product->name, 50),
                ],
                [
                    'id'       => 'SHIPPING',
                    'price'    => 20000,
                    'quantity' => 1,
                    'name'     => 'Ongkos Kirim',
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function success(Order $order)
    {
        return view('orders.success', compact('order'));
    }

    public function history()
    {
        $this->checkOrderTimeouts();

        $orders = Auth::user()->ordersAsBuyer()
            ->with(['product', 'product.user'])
            ->whereIn('status', ['pending', 'paid', 'processed', 'shipping', 'delivered', 'completed'])
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }

    public function show(Order $order)
    {
        // Pastikan hanya pembeli atau penjual produk tersebut yang bisa melihat
        if (Auth::id() !== $order->buyer_id && Auth::id() !== $order->product->user_id) {
            abort(403);
        }

        $order->load(['product.user', 'product.category', 'buyer']);

        return view('orders.show', compact('order'));
    }

    private function checkOrderTimeouts()
    {
        // 1. OTOMATIS BATAL (5 MENIT) - Jika status PENDING dan sudah lebih dari 5 menit
        Order::where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(5))
            ->update(['status' => 'cancelled']);

        // 2. OTOMATIS SELESAI (1 MENIT) - Jika status DELIVERED dan sudah lebih dari 1 menit
        $completedOrders = Order::where('status', 'delivered')
            ->where('updated_at', '<', now()->subMinutes(1))
            ->get();

        foreach ($completedOrders as $order) {
            $order->update(['status' => 'completed']);
            
            // Release dana ke penjual
            $seller = $order->product->user;
            $seller->increment('balance', $order->total_price);
        }
    }

    public function process(Order $order)
    {
        // Hanya bisa diproses oleh penjual produk tersebut
        if (Auth::id() !== $order->product->user_id) {
            abort(403);
        }

        if ($order->status === 'paid') {
            $order->update(['status' => 'processed']);
            return back()->with('success', 'Status diperbarui: Barang sedang disiapkan. Kurir akan segera mendapat notifikasi untuk pickup.');
        }

        return back();
    }

    public function complete(Order $order)
    {
        // Hanya bisa diselesaikan oleh pembeli
        if (Auth::id() !== $order->buyer_id) {
            abort(403);
        }

        if ($order->status === 'delivered') {
            $order->update(['status' => 'completed']);
            
            // RELEASE DANA KE PENJUAL (Sistem Escrow)
            $seller = $order->product->user;
            $seller->increment('balance', $order->total_price);

            return back()->with('success', 'Pesanan selesai! Dana telah diteruskan ke saldo penjual. Terima kasih telah berbelanja.');
        }

        return back();
    }

    // Callback dari Midtrans (Webhook)
    public function callback(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        
        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $order = Order::where('order_number', $request->order_id)->first();
                if ($order && $order->status == 'pending') {
                    $order->update(['status' => 'paid']);
                    // Update produk jadi sold juga agar tidak bisa dibeli lagi
                    $order->product->update(['status' => 'sold', 'buyer_id' => $order->buyer_id]);
                }
            }
        }
    }
}
