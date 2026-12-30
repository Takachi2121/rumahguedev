@extends('layouts.halaman')
@section('judul', 'Profil')
@section('isi')
    <div class="dua">
        <section>
            <h2>Permintaan penawaranmu</h2>
            @forelse ($penawaran as $p)
                <div class="kotak">
                    <h3>{{ $p->layanan }} di {{ $p->namaProvinsi() }}</h3>
                    <p class="redup">{{ collect([
                        $p->created_at->translatedFormat('d F Y'),
                        $p->luas_tanah ? "tanah {$p->luas_tanah} m²" : null,
                        $p->lantai ? "{$p->lantai} lantai" : null,
                        $p->estimasi ? 'perkiraan Rp ' . number_format($p->estimasi, 0, ',', '.') : null,
                    ])->filter()->join(', ') }}</p>
                    @if ($p->catatan)<p>{{ $p->catatan }}</p>@endif
                    @forelse ($p->tawaran as $t)
                        <div class="tawaran">
                            <h3>{{ $t->mitra->nama_usaha }} @if ($t->dipilih)<span class="tanda">Dipilih</span>@endif</h3>
                            <p class="harga">Rp {{ number_format($t->harga, 0, ',', '.') }}</p>
                            <p>{{ $t->pesan }}</p>
                            <p class="redup"><a href="tel:{{ $t->mitra->telepon }}">{{ $t->mitra->telepon }}</a>, <a href="mailto:{{ $t->mitra->email }}">{{ $t->mitra->email }}</a></p>
                            @unless ($t->dipilih)
                                <form method="POST" action="{{ route('tawaran.pilih', $t) }}">@csrf<button class="tombol tombol-garis">Pilih mitra ini</button></form>
                            @endunless
                        </div>
                    @empty
                        <p class="redup">Belum ada tawaran dari mitra.</p>
                    @endforelse
                </div>
            @empty
                <div class="kotak">
                    <p>Kamu belum meminta penawaran.</p>
                    <a class="tombol" href="{{ route('penawaran') }}">Minta penawaran</a>
                </div>
            @endforelse
        </section>
        <section>
            <form class="kotak" method="POST" action="{{ route('profil.simpan') }}">
                @csrf
                <h2>Data diri</h2>
                <div class="isian"><label for="email">Email</label><input id="email" value="{{ $user->email }}" disabled></div>
                <div class="isian"><label for="nama">Nama</label><input id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required autocomplete="name"></div>
                <div class="isian"><label for="telepon">Telepon</label><input id="telepon" name="telepon" type="tel" value="{{ old('telepon', $user->telepon) }}" required autocomplete="tel"></div>
                <div class="isian"><label for="alamat">Alamat</label><textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat) }}</textarea></div>
                <button class="tombol">Simpan profil</button>
            </form>
            <form class="kotak" method="POST" action="{{ route('profil.password') }}">
                @csrf
                <h2>Ganti password</h2>
                <div class="isian"><label for="lama">Password lama</label><input id="lama" name="password_lama" type="password" required autocomplete="current-password"></div>
                <div class="isian"><label for="baru">Password baru</label><input id="baru" name="password" type="password" minlength="8" required autocomplete="new-password"><small>Minimal 8 karakter</small></div>
                <div class="isian"><label for="ulang">Ulangi password baru</label><input id="ulang" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
                <button class="tombol">Ganti password</button>
                <p class="redup" style="margin:14px 0 0">Daftar lewat Google dan belum punya password? <a href="{{ route('password.request') }}">Buat lewat email</a>.</p>
            </form>
        </section>
    </div>
@endsection
