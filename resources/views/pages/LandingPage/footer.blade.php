<footer class="ul-footer" id="contact">
        <div class="ul-footer-top">
            <div class="ul-container">
                <div class="ul-footer-top-wrapper wow animate__fadeInUp">
                    <!-- <div class="row ul-bs-row"> -->
                    <!-- <div class="col-4"> -->
                    <div class="ul-footer-about">
                        <a href="{{ route('rumahgue') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="logo"></a>
                        <p class="ul-footer-about-txt">Lebih dari 1 juta+ rumah tersedia untuk dijual di website kami. Kami siap mencarikan rumah yang tepat untuk menjadi tempat tinggal impianmu!</p>
                        <div class="ul-footer-socials">
                            @foreach (['facebook', 'instagram', 'twitter', 'linkedin'] as $nama)
                                @if (config("rumahgue.sosial.$nama"))
                                    <a href="{{ config("rumahgue.sosial.$nama") }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($nama) }}"><i class="flaticon-{{ $nama }}"></i></a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <!-- </div> -->

                    <!-- <div class="col-7"> -->
                    <div class="single-column">
                        <div class="ul-footer-widget">
                            <h3 class="ul-footer-widget-title">BANGUN RUMAH</h3>

                            <div class="ul-footer-widget-links">
                                <a href="#beranda">Simulasi RAB</a>
                                <a href="{{ route('penawaran') }}">Minta penawaran</a>
                                <a href="{{ route('cara-kerja') }}">Cara kerja</a>
                            </div>
                        </div>
                        <div class="ul-footer-widget">
                            <h3 class="ul-footer-widget-title">MITRA</h3>

                            <div class="ul-footer-widget-links">
                                <a href="{{ route('login') }}">Daftar jadi mitra</a>
                                <a href="{{ route('mitra') }}">Dashboard mitra</a>
                            </div>
                        </div>
                    </div>
                    <div class="single-column">
                        <div class="ul-footer-widget">
                            <h3 class="ul-footer-widget-title">CARI PROPERTI</h3>

                            <div class="ul-footer-widget-links">
                                <a href="{{ route('properti') }}">Semua properti</a>
                                <a href="{{ route('properti', ['kategori' => 'Family']) }}">Rumah keluarga</a>
                                <a href="{{ route('properti', ['kategori' => 'Apartemen']) }}">Apartemen</a>
                                <a href="{{ route('properti', ['kategori' => 'Villa']) }}">Villa</a>
                                <a href="{{ route('properti', ['kategori' => 'Studio']) }}">Studio</a>
                            </div>
                        </div>
                    </div>
                    <div class="single-column">
                        <div class="ul-footer-widget">
                            <h3 class="ul-footer-widget-title">INFORMASI</h3>

                            <div class="ul-footer-widget-links">
                                <a href="{{ route('berita') }}">Berita</a>
                                <a href="{{ route('kontak') }}">Hubungi kami</a>
                                <a href="{{ route('privasi') }}">Kebijakan privasi</a>
                            </div>
                        </div>
                        <div class="ul-footer-widget">
                            <h3 class="ul-footer-widget-title">AKUN</h3>

                            <div class="ul-footer-widget-links">
                                <a href="{{ route('profil') }}">Profil</a>
                                <a href="{{ route('password.request') }}">Lupa password</a>
                            </div>
                        </div>
                    </div>
                    <!-- </div> -->
                    <!-- </div> -->
                </div>
            </div>
        </div>

        <!-- footer bottom -->
        <div class="ul-footer-bottom">
            <p class="copyright-txt">&copy;{{ date('Y') }} PT Trah Properti Indo. Hak cipta dilindungi</p>
        </div>

        <!-- vector -->
        <div class="ul-footer-vectors">
            <img src="{{ asset('assets/images/resource/footer-02.png') }}" alt="Footer Image" class="ul-footer-vector-1">
            <img src="{{ asset('assets/images/resource/footer-01.png') }}" alt="Footer Image" class="ul-footer-vector-2">
        </div>
    </footer>
