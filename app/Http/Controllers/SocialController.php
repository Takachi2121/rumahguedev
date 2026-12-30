<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Str;

class SocialController
{
    public function redirect(){
        if (!config('services.google.client_id')) {
            return redirect()->route('login')->withErrors(['email' => 'Login Google belum diatur. Silakan login dengan email.']);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(){
        try {
            $socialUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            // Misalnya pengguna menekan Batal di halaman Google
            report($e);
            return redirect()->route('login')->withErrors(['email' => 'Login Google dibatalkan atau gagal. Silakan coba lagi.']);
        }

        $user = User::where('g_id', $socialUser->getId())->first()
            ?? User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Akun lama: cukup sambungkan Google, data lainnya jangan ditimpa
            $user->update(['g_id' => $socialUser->getId()]);
        } else {
            $user = User::create([
                'nama' => $socialUser->getNickname() ?? $socialUser->getName() ?? 'User',
                'g_id' => $socialUser->getId(),
                'email' => $socialUser->getEmail(),
                'katasandi' => Hash::make(Str::random(32)),
                'telepon' => '0',
                'active' => 1,
                'id_verify' => 1
            ]);
        }

        Auth::login($user);

        return redirect()->intended(route('rumahgue'));
    }
}
