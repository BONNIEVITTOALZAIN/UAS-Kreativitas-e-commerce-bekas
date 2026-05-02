<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductStatusNotification extends Notification
{
    use Queueable;

    public $product;
    public $status;
    public $reason;

    public function __construct(Product $product, $status, $reason = null)
    {
        $this->product = $product;
        $this->status = $status;
        $this->reason = $reason;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // Can add 'mail' later if needed
    }

    public function toDatabase(object $notifiable): array
    {
        $title = $this->status === 'approved' 
            ? 'Produk Disetujui' 
            : 'Produk Ditolak';

        $message = "Produk Anda '{$this->product->name}' telah " . 
                  ($this->status === 'approved' ? 'disetujui' : 'ditolak');

        return [
            'product_id' => $this->product->id,
            'title' => $title,
            'message' => $message,
            'status' => $this->status,
            'reason' => $this->reason,
            'icon' => $this->status === 'approved' ? 'circle-check' : 'circle-x',
        ];
    }
}
