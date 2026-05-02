<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'penjual') {
                return redirect()->route('penjual.dashboard');
            } elseif ($user->role === 'kurir') {
                return redirect()->route('kurir.dashboard');
            } else {
                return redirect()->route('home');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
            'role'     => 'required|in:penjual,pembeli',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        Auth::login($user);

        if ($user->role === 'penjual') {
            return redirect()->route('penjual.dashboard');
        }

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showCourierRegister()
    {
        return view('auth.register-kurir');
    }

    public function registerCourier(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|confirmed|min:8',
            'phone'         => 'required|string',
            'address'       => 'required|string',
            'ktp_number'    => 'required|string|unique:users',
            'vehicle_plate' => 'required|string',
        ]);

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'kurir',
            'phone'         => $request->phone,
            'address'       => $request->address,
            'ktp_number'    => $request->ktp_number,
            'vehicle_plate' => $request->vehicle_plate,
        ]);

        Auth::login($user);

        return redirect()->route('kurir.dashboard')->with('success', 'Selamat! Anda telah bergabung sebagai Mitra Kurir BekasMarket.');
    }
}
