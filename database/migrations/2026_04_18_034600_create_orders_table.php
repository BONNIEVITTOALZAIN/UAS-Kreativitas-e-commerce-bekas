<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('courier_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->decimal('total_price', 15, 2);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            
            $table->enum('status', [
                'pending',    // Menunggu pembayaran
                'paid',       // Sudah bayar, menunggu diproses penjual
                'processed',  // Sedang diproses penjual
                'shipping',   // Sedang dikirim oleh kurir
                'delivered',  // Sudah sampai tujuan
                'completed',  // Selesai (dana sudah diteruskan ke penjual)
                'cancelled'   // Dibatalkan
            ])->default('pending');

            // Data pengiriman (snapshot agar jika user ubah alamat di profil, data di order lama tidak berubah)
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('shipping_address');
            $table->string('tracking_number')->nullable();
            
            // Midtrans related
            $table->string('snap_token')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
