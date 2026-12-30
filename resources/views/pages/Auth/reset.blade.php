@extends('layouts.halaman')
@section('judul', 'Buat Password Baru')
@section('isi')
    <form class="kotak artikel" method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="isian"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"></div>
        <div class="isian"><label for="baru">Password baru</label><input id="baru" name="password" type="password" minlength="8" required autocomplete="new-password"><small>Minimal 8 karakter</small></div>
        <div class="isian"><label for="ulang">Ulangi password baru</label><input id="ulang" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
        <button class="tombol">Simpan password</button>
    </form>
@endsection
