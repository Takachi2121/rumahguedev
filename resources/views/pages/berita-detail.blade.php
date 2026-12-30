@extends('layouts.halaman')
@section('judul', $b['judul'])
@section('deskripsi', $b['ringkas'])
@section('isi')
    <article class="artikel">
        <p class="redup">{{ \Carbon\Carbon::parse($b['tanggal'])->translatedFormat('d F Y') }}</p>
        <img class="gambar-utama" src="{{ asset($b['gambar']) }}" alt="">
        @foreach ($b['isi'] as $paragraf)<p>{{ $paragraf }}</p>@endforeach
        <p><a href="{{ route('berita') }}">Baca berita lain</a></p>
    </article>
@endsection
