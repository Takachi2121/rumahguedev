@extends('layouts.halaman')
@section('judul', 'Hubungi Kami')
@section('isi')
    @php($k = config('rumahgue.kontak'))
    <div class="kotak artikel">
        <dl>
            <dt>Telepon</dt><dd><a href="tel:{{ $k['telepon'] }}">{{ $k['telepon'] }}</a></dd>
            <dt>Email</dt><dd><a href="mailto:{{ $k['email'] }}">{{ $k['email'] }}</a></dd>
            @if (config('rumahgue.sosial.instagram'))<dt>Instagram</dt><dd><a href="{{ config('rumahgue.sosial.instagram') }}" target="_blank" rel="noopener">@rumahgue.id</a></dd>@endif
            <dt>Alamat</dt><dd>{{ $k['alamat'] }}</dd>
        </dl>
    </div>
@endsection
