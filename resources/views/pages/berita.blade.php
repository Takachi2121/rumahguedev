@extends('layouts.halaman')
@section('judul', 'Berita')
@section('deskripsi', 'Tips membeli, membangun, dan menghitung biaya rumah dari Rumahgue.')
@section('isi')
    <div class="kisi">
        @foreach (config('rumahgue.berita') as $slug => $b)
            <a class="kartu" href="{{ route('berita.detail', $slug) }}">
                <img src="{{ asset($b['gambar']) }}" alt="" loading="lazy">
                <div>
                    <p class="redup">{{ \Carbon\Carbon::parse($b['tanggal'])->translatedFormat('d F Y') }}</p>
                    <h3>{{ $b['judul'] }}</h3>
                    <p>{{ $b['ringkas'] }}</p>
                </div>
            </a>
        @endforeach
    </div>
@endsection
