@extends('layouts.halaman')
@section('judul', 'Dashboard Mitra')
@section('isi')
    <div class="dua">
        <section>
            <h2>Permintaan yang cocok</h2>
            @forelse ($permintaan as $p)
                @php($t = $tawaranSaya->get($p->id))
                <div class="kotak">
                    <h3>{{ $p->member->nama }}, {{ $p->namaProvinsi() }}</h3>
                    <p class="redup">{{ $p->created_at->translatedFormat('d F Y') }}</p>
                    <dl>
                        @if ($p->luas_tanah)<dt>Luas tanah</dt><dd>{{ $p->luas_tanah }} m²</dd>@endif
                        @if ($p->lantai)<dt>Lantai</dt><dd>{{ $p->lantai }}</dd>@endif
                        @if ($p->konsep)<dt>Konsep</dt><dd>{{ $p->konsep }}</dd>@endif
                        @if ($p->estimasi)<dt>Perkiraan biaya</dt><dd>Rp {{ number_format($p->estimasi, 0, ',', '.') }}</dd>@endif
                    </dl>
                    @if ($p->catatan)<p>{{ $p->catatan }}</p>@endif
                    @if ($t?->dipilih)
                        <p class="pesan pesan-sukses">Tawaranmu dipilih. Hubungi {{ $p->member->nama }} di <a href="tel:{{ $p->member->telepon }}">{{ $p->member->telepon }}</a>.</p>
                    @else
                        <form method="POST" action="{{ route('mitra.tawar', $p) }}">
                            @csrf
                            <div class="isian"><label for="harga-{{ $p->id }}">Harga tawaranmu (Rp)</label><input id="harga-{{ $p->id }}" name="harga" type="number" min="1" required value="{{ $t?->harga }}"></div>
                            <div class="isian"><label for="pesan-{{ $p->id }}">Pesan</label><textarea id="pesan-{{ $p->id }}" name="pesan" maxlength="2000" required>{{ $t?->pesan }}</textarea></div>
                            <button class="tombol">{{ $t ? 'Ubah tawaran' : 'Kirim tawaran' }}</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="kotak"><p>Belum ada permintaan {{ $mitra->desk_layanan }} di {{ config('rumahgue.provinsi')[$mitra->jangkauan_provinsi] ?? 'provinsimu' }}. Permintaan baru akan muncul di sini.</p></div>
            @endforelse
            <div class="aksi">
                @if ($permintaan->previousPageUrl())<a class="tombol tombol-garis" href="{{ $permintaan->previousPageUrl() }}">Sebelumnya</a>@endif
                @if ($permintaan->nextPageUrl())<a class="tombol tombol-garis" href="{{ $permintaan->nextPageUrl() }}">Berikutnya</a>@endif
            </div>
        </section>
        <aside class="kotak">
            @if ($mitra->logo())<img class="logo-mitra" src="{{ $mitra->logo() }}" alt="Logo {{ $mitra->nama_usaha }}">@endif
            <h2>{{ $mitra->nama_usaha }}</h2>
            <p>{{ html_entity_decode(strip_tags($mitra->desk_usaha), ENT_QUOTES) }}</p>
            <dl>
                <dt>Layanan</dt><dd>{{ $mitra->desk_layanan }}</dd>
                <dt>Melayani</dt><dd>{{ config('rumahgue.provinsi')[$mitra->jangkauan_provinsi] ?? '-' }}</dd>
                <dt>Email</dt><dd>{{ $mitra->email }}</dd>
            </dl>
        </aside>
    </div>
@endsection
