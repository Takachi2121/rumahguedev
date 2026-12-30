@extends('layouts.halaman')
@section('judul', 'Minta Penawaran')
@section('isi')
    <form class="kotak artikel" method="POST" action="{{ route('penawaran.simpan') }}">
        @csrf
        <p>Permintaan ini akan dilihat mitra yang melayani jenis pekerjaan dan provinsimu.</p>
        <div class="baris">
            <div class="isian">
                <label for="layanan">Layanan</label>
                <select id="layanan" name="layanan" required>
                    @foreach (config('rumahgue.layanan') as $l)<option @selected(old('layanan') === $l)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="isian">
                <label for="provinsi">Provinsi lokasi rumah</label>
                <select id="provinsi" name="provinsi" required>
                    <option value="">Pilih provinsi</option>
                    @foreach (config('rumahgue.provinsi') as $id => $nama)<option value="{{ $id }}" @selected((string) old('provinsi') === (string) $id)>{{ $nama }}</option>@endforeach
                </select>
            </div>
            <div class="isian"><label for="luas">Luas tanah (m²)</label><input id="luas" name="luas_tanah" type="number" min="1" value="{{ old('luas_tanah', $awal['luas'] ?? '') }}"></div>
            <div class="isian"><label for="lantai">Jumlah lantai</label><input id="lantai" name="lantai" type="number" min="1" max="10" value="{{ old('lantai', $awal['lantai'] ?? '') }}"></div>
            <div class="isian">
                <label for="konsep">Konsep</label>
                <select id="konsep" name="konsep">
                    <option value="">Belum tahu</option>
                    @foreach (config('rumahgue.konsep') as $k)<option @selected(old('konsep', $awal['konsep'] ?? '') === $k)>{{ $k }}</option>@endforeach
                </select>
            </div>
            <div class="isian"><label for="estimasi">Perkiraan biaya (Rp)</label><input id="estimasi" name="estimasi" type="number" min="0" value="{{ old('estimasi', $awal['total'] ?? '') }}"></div>
        </div>
        <div class="isian"><label for="catatan">Catatan (boleh kosong)</label><textarea id="catatan" name="catatan" maxlength="2000">{{ old('catatan') }}</textarea></div>
        <button class="tombol">Kirim permintaan</button>
    </form>
@endsection
