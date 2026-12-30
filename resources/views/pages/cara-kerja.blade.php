@extends('layouts.halaman')
@section('judul', 'Cara Kerja Rumahgue')
@section('isi')
    <div class="artikel">
        <div class="kotak"><h2>1. Hitung perkiraan biaya</h2><p>Login, lalu isi panjang dan lebar tanah di beranda. Kamu akan mendapat saran pembagian ruang dan rancangan anggaran biaya (RAB).</p></div>
        <div class="kotak"><h2>2. Simpan RAB-nya</h2><p>RAB bisa dicetak atau dikirim ke emailmu dalam bentuk PDF.</p></div>
        <div class="kotak"><h2>3. Minta penawaran</h2><p>Tekan "Temukan penawaran". Permintaanmu tampil ke mitra yang melayani jenis pekerjaan dan provinsimu.</p></div>
        <div class="kotak"><h2>4. Pilih mitra</h2><p>Bandingkan tawaran di halaman profil, lalu pilih satu. Setelah dipilih, kalian bisa saling menghubungi.</p></div>
        <h2>Pertanyaan yang sering muncul</h2>
        <h3>Apakah hasil RAB sudah pasti?</h3>
        <p>Belum. Itu perkiraan awal. Biaya sebenarnya tergantung kondisi tanah, desain akhir, dan harga material saat pembangunan.</p>
        <h3>Berapa ukuran bangunan paling kecil?</h3>
        <p>36 m². Di bawah itu, simulasi belum bisa menyarankan pembagian ruang.</p>
        <h3>Bagaimana cara menjadi mitra?</h3>
        <p>Centang "Daftar sebagai mitra Rumahgue" saat mendaftar, lalu lengkapi data perusahaanmu.</p>
        <a class="tombol" href="{{ route('rumahgue') }}#beranda">Mulai simulasi</a>
    </div>
@endsection
