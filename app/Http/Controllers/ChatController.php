<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::with(['product', 'buyer', 'seller', 'lastMessage'])
            ->where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('chat.index', compact('conversations'));
    }

    public function start(Product $product)
    {
        $buyer = Auth::user();

        if ($buyer->id === $product->user_id) {
            return back()->with('error', 'Anda tidak dapat chat tentang produk milik Anda sendiri.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'product_id' => $product->id,
                'buyer_id'   => $buyer->id,
                'seller_id'  => $product->user_id,
            ],
            ['last_message_at' => now()]
        );

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $userId = Auth::id();

        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            abort(403);
        }

        $conversation->load(['product', 'buyer', 'seller', 'messages.sender']);

        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $partner = $userId === $conversation->buyer_id
            ? $conversation->seller
            : $conversation->buyer;

        return view('chat.show', compact('conversation', 'partner'));
    }

    public function send(Request $request, Conversation $conversation)
    {
        $userId = Auth::id();

        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            abort(403);
        }

        // FIX #2: Rate limiting — maks 30 pesan/menit per user
        $key = 'chat-send:' . $userId;
        if (RateLimiter::tooManyAttempts($key, 30)) {
            $seconds = RateLimiter::availableIn($key);
            if ($request->expectsJson()) {
                return response()->json(['error' => "Terlalu banyak pesan. Coba lagi dalam {$seconds} detik."], 429);
            }
            return back()->with('error', "Terlalu banyak pesan. Coba lagi dalam {$seconds} detik.");
        }
        RateLimiter::hit($key, 60);

        $request->validate(['body' => 'required|string|max:2000']);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $userId,
            'body'            => $request->body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'id'         => $message->id,
                'body'       => $message->body,
                'sender_id'  => $message->sender_id,
                'created_at' => $message->created_at->format('H:i'),
                'is_mine'    => true,
            ]);
        }

        return back();
    }

    public function poll(Request $request, Conversation $conversation)
    {
        $userId = Auth::id();

        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            abort(403);
        }

        $afterId = (int) $request->query('after', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'body'       => $m->body,
                'sender_id'  => $m->sender_id,
                'sender'     => $m->sender->name,
                'created_at' => $m->created_at->format('H:i'),
                'is_mine'    => $m->sender_id === $userId,
            ]);

        $conversation->messages()
            ->where('id', '>', $afterId)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public function unreadCount()
    {
        $userId = Auth::id();

        $count = Message::whereHas('conversation', function ($q) use ($userId) {
            $q->where('buyer_id', $userId)->orWhere('seller_id', $userId);
        })
        ->where('sender_id', '!=', $userId)
        ->where('is_read', false)
        ->count();

        return response()->json(['count' => $count]);
    }
}
