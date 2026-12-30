@extends('layouts.halaman')
@section('judul', $kategori ? 'Properti ' . $kategori : 'Semua Properti')
@section('deskripsi', 'Lihat pilihan rumah, apartemen, villa, dan studio di Rumahgue.')
@section('isi')
    <nav class="saring" aria-label="Kategori properti">
        <a href="{{ route('properti') }}" @if (!$kategori) aria-current="page" @endif>Semua</a>
        @foreach (config('rumahgue.kategori_properti') as $nama)
            <a href="{{ route('properti', ['kategori' => $nama]) }}" @if ($kategori === $nama) aria-current="page" @endif>{{ $nama }}</a>
        @endforeach
    </nav>
    <div class="kisi">
        @forelse ($daftar as $slug => $p)
            <a class="kartu" href="{{ route('properti.detail', $slug) }}">
                <img src="{{ asset($p['gambar']) }}" alt="{{ $p['judul'] }}" loading="lazy">
                <div>
                    <p class="harga">{{ $p['harga'] }} / tahun</p>
                    <h3>{{ $p['judul'] }}</h3>
                    <p class="redup">{{ $p['tidur'] }} kamar tidur, {{ $p['mandi'] }} kamar mandi, {{ $p['luas'] }} m²</p>
                </div>
            </a>
        @empty
            <p>Belum ada properti di kategori ini.</p>
        @endforelse
    </div>
@endsection
