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
                        $categories = [
                            3 => 'Orchid',
                            4 => 'Family',
                            5 => 'Apartemen',
                            6 => 'Villa',
                            7 => 'Studio',
                        ];

                        $properties = [
                            [
                                'image' => 'assets/images/feature/feature-1.png',
                                'title' => 'Rumah Obellix',
                                'price' => 'Rp 2.135 / <span class="year">tahun</span>',
                                'reviews' => '5.0 (30 Reviews)',
                                'category' => 'Perusahaan',
                                'details' => [ '03', '02', '600 Sq Ft', '2' ],
                                'author' => 'Burhan',
                                'author_image' => 'assets/images/feature/author-1.png',
                            ],
                            [
                                'image' => 'assets/images/feature/feature-2.png',
                                'title' => 'Rumah Obellax',
                                'price' => 'Rp 2.135 / <span class="year">tahun</span>',
                                'reviews' => '5.0 (30 Reviews)',
                                'category' => 'Family',
                                'details' => [ '03', '02', '600 Sq Ft', '2' ],
                                'author' => 'Udin',
                                'author_image' => 'assets/images/feature/author-2.png',
                            ],
                            [
                                'image' => 'assets/images/feature/feature-3.png',
                                'title' => 'Modern Villa For Rent',
                                'price' => 'Rp 2.135 / <span class="year">tahun</span>',
                                'reviews' => '5.0 (30 Reviews)',
                                'category' => 'Family',
                                'details' => [ '03', '02', '600 Sq Ft', '2' ],
                                'author' => 'Sardi',
                                'author_image' => 'assets/images/feature/author-3.png',
                            ],
                            [
                                'image' => 'assets/images/feature/feature-4.png',
                                'title' => 'Fortune Condo Town',
                                'price' => 'Rp 2.135 / <span class="year">tahun</span>',
                                'reviews' => '5.0 (30 Reviews)',
                                'category' => 'Family',
                                'details' => [ '03', '02', '600 Sq Ft', '2' ],
                                'author' => 'Suryatmaja',
                                'author_image' => 'assets/images/feature/author-4.png',
                            ],
                        ];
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
                                @forelse (collect($properties)->where('category', $cat) as $property)
                                    <div class="col-xxxl-3 col-xl-4 col-md-6 col-sm-12 pl-5 pr-5 property-item">
                                        <div class="inner-box">
                                            <div class="image-box">
                                                <figure class="image">
                                                    <a href="property-details.html">
                                                        <img src="{{ asset($property['image']) }}" alt="">
                                                    </a>
                                                </figure>
                                                <div class="image__icon__box">
                                                    <ul class="image__icon clearfix">
                                                        <li><a href="property.html"><span class="icon-icon-31"></span></a></li>
                                                        <li><a href="property.html"><span class="icon-icon-02"></span></a></li>
                                                    </ul>
                                                </div>
                                                <div class="price__section">
                                                    <div class="price">
                                                        <span>{!! $property['price'] !!}</span>
                                                    </div>
                                                    <div class="img__count">
                                                        <span class="icon-icon-25"></span>
                                                        <span>10</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lower-content">
                                                <div class="review__section">
                                                    <div class="review">
                                                        <p><span class="icon-icon-43"></span> <span class="font__bold">{{ $property['reviews'] }}</span></p>
                                                    </div>
                                                    <div class="catagory">
                                                        <span>{{ $property['category'] }}</span>
                                                    </div>
                                                </div>
                                                <div class="properties__title">
                                                    <h4><a href="property-details.html">{{ $property['title'] }}</a></h4>
                                                </div>
                                                <ul class="more__details">
                                                    <li><span class="icon-icon-04"></span>{{ $property['details'][0] }}</li>
                                                    <li><span class="icon-icon-05"></span>{{ $property['details'][1] }}</li>
                                                    <li><span class="icon-icon-42"></span>{{ $property['details'][2] }}</li>
                                                    <li><span class="icon-icon-34"></span>{{ $property['details'][3] }}</li>
                                                </ul>
                                                <div class="author-info">
                                                    <div class="author">
                                                        <figure class="author-thumb">
                                                            <img src="{{ asset($property['author_image']) }}" alt="">
                                                        </figure>
                                                        <span>{{ $property['author'] }}</span>
                                                    </div>
                                                    <div class="view__btn">
                                                        <a href="property-details.html">Lihat Detail <span class="icon-57"></span></a>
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
                                <a href="property.html" class="btn-1">Lihat Selengkapnya <span></span></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
