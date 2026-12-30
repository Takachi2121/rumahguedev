@extends('layouts.halaman')
@section('judul', 'Lupa Password')
@section('isi')
    <form class="kotak artikel" method="POST" action="{{ route('password.email') }}">
        @csrf
        <p>Isi email akunmu. Kami kirim link untuk membuat password baru.</p>
        <div class="isian"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="aksi"><button class="tombol">Kirim link</button><a class="tombol tombol-garis" href="{{ route('login') }}">Kembali ke login</a></div>
    </form>
@endsection
