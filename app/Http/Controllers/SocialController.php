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
        return Socialite::driver('google')->redirect();
    }

    public function callback(){
        $socialUser = Socialite::driver('google')->user();

        $user = User::updateOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'nama' => $socialUser->getNickname() ?? $socialUser->getName() ?? 'User',
                'g_id' => $socialUser->getId(),
                'email' => $socialUser->getEmail(),
                'katasandi' => Hash::make(Str::random(8)),
                'telepon' => '0',
                'active' => 1,
                'id_verify' => 1
            ]
        );

        Auth::login($user);

        return redirect()->route('rumahgue');
    }
}
