<?php

namespace App\Http\Controllers;

use App\Models\Penawaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AkunController
{
    private const PESAN = [
        'nama.*' => 'Nama wajib diisi.',
        'telepon.*' => 'Nomor telepon hanya boleh berisi angka.',
        'alamat.*' => 'Alamat terlalu panjang.',
        'email.*' => 'Isi alamat email yang benar.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
        'password.required' => 'Password baru wajib diisi.',
    ];

    public function profil(Request $request)
    {
        return view('pages.profil', [
            'user' => $request->user(),
            'penawaran' => Penawaran::where('id_member', $request->user()->id)->with('tawaran.mitra')->latest()->get(),
        ]);
    }

    public function simpanProfil(Request $request)
    {
        $request->user()->update($request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|digits_between:1,15',
            'alamat' => 'nullable|string|max:1000',
        ], self::PESAN));

        return back()->with('sukses', 'Profil disimpan.');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate(['password_lama' => 'required', 'password' => 'required|min:8|confirmed'], self::PESAN + [
            'password_lama.required' => 'Password lama wajib diisi.',
        ]);

        if (!Hash::check($request->password_lama, $request->user()->katasandi)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $request->user()->update(['katasandi' => Hash::make($request->password)]);

        return back()->with('sukses', 'Password diganti.');
    }

    // ===== Lupa password =====
    public function kirimLinkReset(Request $request)
    {
        $request->validate(['email' => 'required|email'], self::PESAN);
        Password::sendResetLink($request->only('email'));

        // Pesannya selalu sama supaya orang lain tidak bisa mengecek email siapa yang terdaftar
        return back()->with('sukses', 'Kalau email itu terdaftar, link untuk membuat password baru sudah kami kirim.');
    }

    public function formReset(Request $request, string $token)
    {
        return view('pages.Auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function simpanReset(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed'], self::PESAN);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            fn ($user, $password) => $user->update(['katasandi' => Hash::make($password)])
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password baru tersimpan. Silakan login.')
            : back()->withErrors(['email' => 'Link sudah tidak berlaku. Minta link baru lewat Lupa password.']);
    }
}
