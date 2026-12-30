<section class="banner__one p_relative" id="beranda">
    {{-- <div class="image-layer-01" style="background-image:url({{ asset('assets/images/shape/shape-01.png') }})"></div> --}}
    <div class="image-layer-02" style="background-image:url({{ asset('assets/images/shape/shape-02.webp') }})"></div>
    <div class="anim-icon">
        @for($i = 1; $i < 4; $i++)
            <div class="icon icon-0{{ $i }} float-bob-y" style="background-image:url({{ asset('assets/images/icons/icon-0' . $i . '.svg') }})"></div>
        @endfor
    </div>
    <div class="banner__one__content">
        <div class="banner__one__left">
            <div class="main__title">
                <h1><span>Bangun Rumah Loe Sekarang!</span></h1>
            </div>
            <div class="banner__tab__section wow animate__fadeInUp">
                <form id="simulasi-form">
                    <div class="category-swiper swiper">
                        <div class="swiper-wrapper">
                            @php
                                $dataKategori = [
                                    1 => 'Minimalis',
                                    2 => 'Kontemporer',
                                    3 => 'Modern',
                                    4 => 'Tradisional',
                                    5 => 'Asian Style',
                                    6 => 'Craft Style',
                                    7 => 'Futuristik',
                                    8 => 'Rustic'
                                ];
                            @endphp
                            @foreach($dataKategori as $key => $kategori)
                                <div class="swiper-slide">
                                    <button class="category__btn {{ $loop->first ? 'category__active' : '' }}" type="button" id="konsep-{{ $key }}" onclick="choose(this, {{ json_encode($key) }})" ind="{{ $key }}" caps="{{ $kategori }}">{{ $kategori }}</button>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-prev">
                        </div>
                        <div class="swiper-button-next">
                        </div>
                    </div>
                    <div class="container-form">
                        <div onclick="hook(this, true)" class="hook-01" id="hook-1">
                            <button type="button">
                                <img src="{{ asset('assets/images/resource/hook-01.png') }}" alt="Hook Jalan Utama">
                                <p>Hook Jalan Utama</p>
                            </button>
                        </div>
                        <div onclick="hook(this, false)" class="hook-02" id="hook-2">
                            <button type="button">
                                <img src="{{ asset('assets/images/resource/hook-02.png') }}" alt="Pinggir Jalan Utama">
                                <p>Pinggir Jalan Utama</p>
                            </button>
                        </div>
                        <div class="input-tanah">
                            <div class="input-group">
                                <input type="text" id="panjang-tanah" oninput="fillData(this, 'panjang')" placeholder="panjang tanah" oninput="onInputChange();" maxlength="2">
                                <p class="m">m</p>
                            </div>
                            <div class="input-group">
                                <input type="text" id="inputLebar" oninput="fillData(this, 'lebar')" placeholder="lebar tanah" oninput="onInputChange();" maxlength="2">
                                <p class="m">m</p>
                            </div>
                            <div class="input-group">
                                <input type="text" id="gsb" placeholder="GSB" value="2" readonly oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" maxlength="2">
                                <p class="m">m</p>
                            </div>
                        </div>
                        <div class="luas-tanah">
                            <div class="input-group">
                                <label for="luas-tanah">Luas Tanah</label>
                                <div class="input-wrapper">
                                    <input type="text" id="l-tanah" class="input-field"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="7" readonly>
                                    <p>m<sup>2</sup></p>
                                </div>
                            </div>

                            <div class="input-group">
                                <label for="luas-bangunan">Luas Rekomendasi Bangunan</label>
                                <div class="input-wrapper">
                                    <input type="text" id="l-bangunan" class="input-field"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="7" readonly>
                                    <p>m<sup>2</sup></p>
                                </div>
                            </div>

                            <div class="input-group">
                                <label for="luas-carport">Luas Carport</label>
                                <div class="input-wrapper">
                                    <input type="text" id="l-carpot" class="input-field"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="7" readonly>
                                    <p>m<sup>2</sup></p>
                                </div>
                            </div>

                            <div class="input-group">
                                <label for="luas-rth">Luas Ruang Terbuka Hijau</label>
                                <div class="input-wrapper">
                                    <input type="text" id="l-rth" class="input-field"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="7" readonly>
                                    <p>m<sup>2</sup></p>
                                </div>
                            </div>
                        </div>
                        <div class="lantai" id="res-wrapper">
                            <img id="lantai" src="{{ asset('assets/images/resource/Lantai-01.svg') }}" alt="Lantai Rumah">
                            <div class="lantai-menu">
                                <button type="button" onclick="lantaiChange(this, 1)" id="lantai-turun"><i class="fa fa-regular fa-angle-left"></i></button>
                                <span id="lantai-rumah">Lantai 1 <label id="label-luas"></label></span>
                                <button type="button" onclick="lantaiChange(this, 2)" id="lantai-naik"><i class="fa fa-regular fa-angle-right"></i></button>
                            </div>
                        </div>
                        <button type="button" onclick="{{ Auth::check() ? 'getRecomend()' : 'IsLoggedIn()' }}" class="simulasi"><img src="{{ asset('assets/images/shape/Simulasi.png') }}" alt="Simulasi Rumah"><span>Simulasikan RAB Anda</span></button>
                    </div>
                </form>

                    {{-- Pop Up Recommend --}}
                    <div id="popup-recommend">
                        <div id="popup-content">
                            <div class="popup-header">
                                <span>Hasil Rekomendasi Pembangunan</span>
                                <button onclick="closeRecommend()">×</button>
                            </div>

                            <div class="table-wrapper">
                                <table id="table-rab">
                                    <thead>
                                        <tr>
                                            <td style="width:5%;">No</td>
                                            <td style="width:10%;">Image</td>
                                            <td style="width:45%;">Label</td>
                                            <td style="width:15%;">QTY</td>
                                            <td style="width:15%">Luas</td>
                                        </tr>
                                    </thead>
                                    <tbody id="table-content"></tbody>
                                </table>
                            </div>
                            <div id="btm-form" class="d-flex justify-content-center">
                                <button onclick="showPopup()"><i class="fas fa-file-invoice-dollar" style="color: #ffffff; margin-right: 8px;"></i>
                                    Lanjut ke Rancangan Anggaran Biaya</button>
                            </div>
                        </div>
                    </div>

                    {{-- Pop Up --}}
                    <div id="popup-rab">
                        <div id="popup-content">
                            <div class="popup-header">
                                <span>RAB Pembangunan Rumah</span>
                                <button onclick="closePopup()">×</button>
                            </div>

                            <div class="table-wrapper">
                                <table id="table-rab">
                                    <thead>
                                        <tr>
                                            <td style="width:5%;">No</td>
                                            <td style="width:45%;">Macam Pekerjaan</td>
                                            <td style="width:15%;">Volume / QTY</td>
                                            <td>Jumlah Harga (Rp)</td>
                                        </tr>
                                    </thead>
                                    <tbody id="table-content"></tbody>
                                </table>
                            </div>

                            <div class="summary-row">
                                <div>Biaya Konsep</div>
                                <div id="konsep-biaya">Rp. 0</div>
                            </div>
                            <div class="summary-row">
                                <div>Total Biaya</div>
                                <div id="tot-biaya">Rp. 0</div>
                            </div>

                            <div id="btm-form">
                                <a onclick="printRAB()">
                                    <button><i class="far fa-solid fa-print" style="color: #ffffff; margin-right: 8px;"></i>Print</button>
                                </a>
                                <button onclick="order()"><i class="fas fa-search-dollar" style="color: #ffffff; margin-right: 8px;"></i>Temukan penawaran</button>
                                <div class="email-wrapper">
                                    <form id="send-rab-form">
                                        <input id="inputEmail" type="email" class="d-none" placeholder="Masukan email anda disini" value="{{ Auth::check() ? Auth::user()->email : '' }}" readonly/>
                                        <button type="submit"><i class="far fa-envelope" style="margin-right: 8px;"></i>Kirim ke Email</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="loading-screen" id="loading-screen">
                        <div class="loading-content">
                            <div class="spinner"></div>
                            <p>Sending...</p>
                        </div>
                    </div>

            </div>
            <div class="banner__botom__section">
                <div class="bottom__content">
                    <div class="content__block">
                        @for($i = 1; $i < 4; $i++)
                            <img src="assets/images/banner/author-0{{ $i }}.png" alt="">
                        @endfor
                    </div>
                    <div class="content__block">
                        <p>1.000+ Orang</p>
                        <p>Berhasil membangun rumah <br> impian mereka</p>
                    </div>
                    <div class="content__block">
                        <div class="logo__image">
                            <img src="assets/images/banner/banner-one-logo.png" alt="">
                            <h5 style="color: white">2.500+ orang</h5>
                        </div>
                        <p>Memberikan ulasan sangat baik</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner__one__right">
            <div class="image__two">
                <figure class="image-box wow slideInUp animated animated animated" data-wow-delay="00ms" data-wow-duration="1500ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: slideInUp;"><img src="assets/images/banner/banner-02.webp" alt=""></figure>
            </div>
            <div class="image__one">
                <figure class="image-box wow slideInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="image-wrapper">
                        <svg class="banner-01" xmlns="http://www.w3.org/2000/svg" width="595" height="794" viewBox="0 0 595 794" fill="none">
                            <path d="M594 176.583V797H1V189.705C1 172.691 10.3446 156.9 25.3766 148.508L171.118 67.0287L277.828 7.29397C292.315 -0.880189 310.076 -1.09781 324.8 6.67309L438.915 66.6383L568.451 134.765C584.181 143.009 594 159.102 594 176.577V176.583Z" stroke="white" stroke-width="4" stroke-miterlimit="10"/>
                        </svg>
                        <img src="assets/images/banner/banner-01.webp" alt="">
                    </div>
                </figure>
            </div>
        </div>
    </div>
</section>
