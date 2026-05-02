<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $withdrawals = $user->withdrawals()->latest()->get();
        return view('wallet.index', compact('user', 'withdrawals'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'amount'         => 'required|numeric|min:50000|max:' . $user->balance,
            'bank_name'      => 'required|string',
            'account_number' => 'required|string',
            'account_name'   => 'required|string',
        ]);

        Withdrawal::create([
            'user_id'        => $user->id,
            'amount'         => $request->amount,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'status'         => 'pending',
        ]);

        // Kurangi saldo sementara (atau bisa juga kurangi saat approve)
        // Kita kurangi sekarang agar user tidak bisa double withdraw
        $user->decrement('balance', $request->amount);

        return back()->with('success', 'Pengajuan tarik dana berhasil dikirim. Menunggu verifikasi admin.');
    }
}
