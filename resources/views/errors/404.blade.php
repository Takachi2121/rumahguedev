@extends('layouts.halaman')
@section('judul', 'Halaman Tidak Ditemukan')
@section('isi')
    <p>Alamatnya mungkin salah atau halamannya sudah dipindah.</p>
    <a class="tombol" href="{{ route('rumahgue') }}">Ke beranda</a>
@endsection
