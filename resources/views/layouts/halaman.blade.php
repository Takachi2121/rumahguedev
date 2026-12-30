<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @hasSection('deskripsi')
        <x-seo :judul="trim($__env->yieldContent('judul')) . ' | Rumahgue'" :deskripsi="trim(html_entity_decode($__env->yieldContent('deskripsi'), ENT_QUOTES))" />
    @else
        <x-seo :judul="trim($__env->yieldContent('judul')) . ' | Rumahgue'" />
    @endif
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">
</head>
<body>
    <header class="kepala">
        <div class="wadah">
            <a href="{{ route('rumahgue') }}"><img src="{{ asset('assets/images/logo.svg') }}" alt="Rumahgue, ke beranda" width="150"></a>
            <nav aria-label="Menu utama">
                <a href="{{ route('properti') }}">Properti</a>
                <a href="{{ route('berita') }}">Berita</a>
                <a href="{{ route('kontak') }}">Kontak</a>
                @auth
                    @if (Auth::user()->is_mitra)<a href="{{ route('mitra') }}">Mitra</a>@endif
                    <a href="{{ route('profil') }}">Profil</a>
                    <form action="{{ route('rumahgue-logout') }}" method="POST">@csrf<button>Logout</button></form>
                @else
                    <a href="{{ route('login') }}">Masuk/Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="wadah">
        <h1>@yield('judul')</h1>
        @if (session('sukses'))<p class="pesan pesan-sukses" role="status">{{ session('sukses') }}</p>@endif
        @if ($errors->any())
            <div class="pesan pesan-gagal" role="alert">
                @foreach (array_unique($errors->all()) as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        @yield('isi')
    </main>

    <footer class="kaki">
        <div class="wadah">
            <p>&copy;{{ date('Y') }} PT Trah Properti Indo</p>
            <nav aria-label="Menu bawah">
                <a href="{{ route('rumahgue') }}#beranda">Simulasi RAB</a>
                <a href="{{ route('cara-kerja') }}">Cara kerja</a>
                <a href="{{ route('privasi') }}">Kebijakan privasi</a>
            </nav>
        </div>
    </footer>
</body>
</html>
