@extends('layouts.halaman')
@section('judul', $p['judul'])
@section('deskripsi', $p['deskripsi'])
@section('isi')
    <div class="dua">
        <div>
            <img class="gambar-utama" src="{{ asset($p['gambar']) }}" alt="{{ $p['judul'] }}">
            <p>{{ $p['deskripsi'] }}</p>
            <p><a href="{{ route('properti') }}">Lihat properti lain</a></p>
        </div>
        <div class="kotak">
            <p class="harga">{{ $p['harga'] }} / tahun</p>
            <dl>
                <dt>Kategori</dt><dd>{{ $p['kategori'] }}</dd>
                <dt>Kamar tidur</dt><dd>{{ $p['tidur'] }}</dd>
                <dt>Kamar mandi</dt><dd>{{ $p['mandi'] }}</dd>
                <dt>Luas</dt><dd>{{ $p['luas'] }} m²</dd>
                <dt>Parkir</dt><dd>{{ $p['mobil'] }} mobil</dd>
                <dt>Agen</dt><dd>{{ $p['agen'] }}</dd>
            </dl>
            <div class="aksi">
                <a class="tombol" href="tel:{{ config('rumahgue.kontak.telepon') }}">Telepon</a>
                <a class="tombol tombol-garis" href="mailto:{{ config('rumahgue.kontak.email') }}?subject={{ rawurlencode('Tanya properti: ' . $p['judul']) }}">Kirim email</a>
            </div>
        </div>
    </div>
@endsection
