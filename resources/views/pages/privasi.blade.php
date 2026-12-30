@extends('layouts.halaman')
@section('judul', 'Kebijakan Privasi')
@section('isi')
    <div class="artikel">
        <h2>Data yang kami simpan</h2>
        <p>Saat kamu mendaftar, kami menyimpan nama, email, nomor telepon, alamat, dan password yang sudah diacak. Mitra juga mengisi data perusahaan dan logo. Kalau kamu login dengan Google, kami menerima nama, email, dan ID akun Google-mu, bukan password-nya.</p>
        <h2>Untuk apa datanya dipakai</h2>
        <p>Data dipakai untuk login, mengirim kode OTP dan RAB, serta mempertemukan permintaanmu dengan mitra.</p>
        <h2>Siapa yang bisa melihat</h2>
        <p>Mitra yang cocok melihat nama, provinsi, dan isi permintaanmu. Nomor teleponmu hanya terlihat oleh mitra yang kamu pilih. Kontak mitra terlihat oleh pengguna yang menerima tawarannya.</p>
        <h2>Layanan luar yang dipakai</h2>
        <p>Beberapa bagian situs memuat konten dari Google, Pinterest, dan penyedia data wilayah. Layanan itu bisa menerima informasi dasar seperti alamat IP-mu.</p>
        <h2>Mengubah atau menghapus data</h2>
        <p>Kamu bisa mengubah data di halaman profil. Untuk menghapus akun, kirim email ke <a href="mailto:{{ config('rumahgue.kontak.email') }}">{{ config('rumahgue.kontak.email') }}</a>.</p>
    </div>
@endsection
