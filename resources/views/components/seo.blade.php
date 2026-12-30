@props(['judul', 'deskripsi' => 'Simulasikan biaya bangun rumah (RAB) sesuai ukuran tanahmu, lalu minta penawaran ke mitra pembangunan, arsitek, dan interior di Rumahgue.', 'gambar' => 'assets/images/news/ads-02.png'])
<title>{{ $judul }}</title>
<meta name="description" content="{{ $deskripsi }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Rumahgue">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="{{ $judul }}">
<meta property="og:description" content="{{ $deskripsi }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset($gambar) }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ asset('assets/images/icons/map-marker-2.svg') }}" type="image/svg+xml">
