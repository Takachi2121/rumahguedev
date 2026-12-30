<section class="propertiest__section p_relative" id="properti">
    <div class="anim-icon">
        <div class="icon icon-01 float-bob-y" style="background-image:url(assets/images/icons/icon-12.svg)"></div>
    </div>
    <div class="propertiest__content">
        <div class="sec-title text-center">
            <div class="sub__title">
                <span>Pilihan Terbaik</span>
            </div>
            <h2>Rumah Kece Buat Loe</h2>
        </div>

        <div class="propertiest__tab__section">
            <div class="tabs-box">
                <div class="tab-btn-box p_relative">
                    @php
                        // Datanya ada di config/rumahgue.php
                        $categories = array_combine(range(3, 7), config('rumahgue.kategori_properti'));
                    @endphp

                    <ul class="tab-btns tab-buttons clearfix">
                        @foreach ($categories as $tabId => $cat)
                            <li class="tab-btn @if ($tabId == 4) active-btn @endif" data-tab="#tab-{{ $tabId }}" data-category="{{ $cat }}">
                                <span class="tab___all">{{ $cat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="tabs-content wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                    @foreach ($categories as $tabId => $cat)
                        <div class="tab @if ($tabId == 4) active-tab @endif" id="tab-{{ $tabId }}">
                            <div class="row">
                                @forelse (collect(config('rumahgue.properti'))->where('kategori', $cat) as $slug => $property)
                                    <div class="col-xxxl-3 col-xl-4 col-md-6 col-sm-12 pl-5 pr-5 property-item">
                                        <div class="inner-box">
                                            <div class="image-box">
                                                <figure class="image">
                                                    <a href="{{ route('properti.detail', $slug) }}">
                                                        <img src="{{ asset($property['gambar']) }}" alt="{{ $property['judul'] }}" loading="lazy">
                                                    </a>
                                                </figure>
                                                <div class="image__icon__box">
                                                    <ul class="image__icon clearfix">
                                                        <li><a href="{{ route('properti.detail', $slug) }}"><span class="icon-icon-31"></span></a></li>
                                                        <li><a href="{{ route('properti.detail', $slug) }}"><span class="icon-icon-02"></span></a></li>
                                                    </ul>
                                                </div>
                                                <div class="price__section">
                                                    <div class="price">
                                                        <span>{{ $property['harga'] }} / <span class="year">tahun</span></span>
                                                    </div>
                                                    <div class="img__count">
                                                        <span class="icon-icon-25"></span>
                                                        <span>1</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lower-content">
                                                <div class="review__section">
                                                    <div class="review">
                                                        <p><span class="icon-icon-43"></span> <span class="font__bold">{{ $property['ulasan'] }}</span></p>
                                                    </div>
                                                    <div class="catagory">
                                                        <span>{{ $property['kategori'] }}</span>
                                                    </div>
                                                </div>
                                                <div class="properties__title">
                                                    <h4><a href="{{ route('properti.detail', $slug) }}">{{ $property['judul'] }}</a></h4>
                                                </div>
                                                <ul class="more__details">
                                                    <li><span class="icon-icon-04"></span>{{ $property['mandi'] }}</li>
                                                    <li><span class="icon-icon-05"></span>{{ $property['tidur'] }}</li>
                                                    <li><span class="icon-icon-42"></span>{{ $property['luas'] }} m²</li>
                                                    <li><span class="icon-icon-34"></span>{{ $property['mobil'] }}</li>
                                                </ul>
                                                <div class="author-info">
                                                    <div class="author">
                                                        <figure class="author-thumb">
                                                            <img src="{{ asset($property['foto_agen']) }}" alt="">
                                                        </figure>
                                                        <span>{{ $property['agen'] }}</span>
                                                    </div>
                                                    <div class="view__btn">
                                                        <a href="{{ route('properti.detail', $slug) }}">Lihat Detail <span class="icon-57"></span></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div style="text-align: center; background-color: white; margin: auto; display: flex; justify-content: center; align-self: center; padding: 10px 20px; width: fit-content; font-size: 12px; color: var(--theme-color); font-weight: 600;">
                                        <h4>Data Tidak Ditemukan!</h4>
                                    </div>
                                @endforelse
                            </div>
                            <div class="properties__btn">
                                <a href="{{ route('properti', ['kategori' => $cat]) }}" class="btn-1">Lihat Selengkapnya <span></span></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
