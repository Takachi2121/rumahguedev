@php($berita = collect(config('rumahgue.berita'))->map(fn ($b, $slug) => $b + ['slug' => $slug])->values())
<section class="ul-blogs ul-section-spacing" id="berita">
    <div class="ul-container wow animate__fadeInUp">
        <!-- section heading -->
        <div class="ul-section-heading">
            <div class="left">
                <span class="ul-section-sub-title">Rumahgue.id News</span>
                <h2 class="ul-section-title">Loe Harus Tau!</h2>
            </div>

            <div class="right">
                <a href="{{ route('berita') }}" class="ul-btn ul-blogs-heading-btn">Lihat Semua Berita</a>
            </div>
        </div>


        <div class="row row-cols-lg-2 row-cols-1 ul-bs-row">
            <!-- blog big -->
            <div class="col">
                <div class="ul-blog-wrapper">
                    <div class="ul-blog">
                        <div class="ul-blog-img"><img src="{{ asset($berita[0]['gambar']) }}" alt="" loading="lazy"></div>
                        <div class="ul-blog-txt">
                            <div class="ul-blog-infos">
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-user"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">Oleh Admin</span>
                                </div>
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-calendar"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">{{ \Carbon\Carbon::parse($berita[0]['tanggal'])->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('berita.detail', $berita[0]['slug']) }}" class="ul-blog-title">{{ $berita[0]['judul'] }}</a>
                            <p class="ul-blog-excerpt">{{ $berita[0]['ringkas'] }}</p>
                            <a href="{{ route('berita.detail', $berita[0]['slug']) }}" class="ul-blog-btn">Baca Selengkapnya <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- blog -->
            <div class="col">
                <div class="ul-blog-wrapper">
                    <div class="ul-blog ul-blog-horizontal">
                        <div class="ul-blog-img"><img src="{{ asset($berita[1]['gambar']) }}" alt="" loading="lazy"></div>
                        <div class="ul-blog-txt">
                            <div class="ul-blog-infos">
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-user"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">Oleh Admin</span>
                                </div>
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-calendar"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">{{ \Carbon\Carbon::parse($berita[1]['tanggal'])->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('berita.detail', $berita[1]['slug']) }}" class="ul-blog-title">{{ $berita[1]['judul'] }}</a>
                            <p class="ul-blog-excerpt">{{ $berita[1]['ringkas'] }}</p>
                            <a href="{{ route('berita.detail', $berita[1]['slug']) }}" class="ul-blog-btn">Baca Selengkapnya <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                        </div>
                    </div>

                    <div class="ul-blog ul-blog-horizontal">
                        <div class="ul-blog-img"><img src="{{ asset($berita[2]['gambar']) }}" alt="" loading="lazy"></div>
                        <div class="ul-blog-txt">
                            <div class="ul-blog-infos">
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-user"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">Oleh Admin</span>
                                </div>
                                <!-- single info -->
                                <div class="ul-blog-info">
                                    <span class="icon"><i class="flaticon-calendar"></i></span>
                                    <span class="text font-normal text-[14px] text-etGray">{{ \Carbon\Carbon::parse($berita[2]['tanggal'])->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('berita.detail', $berita[2]['slug']) }}" class="ul-blog-title">{{ $berita[2]['judul'] }}</a>
                            <p class="ul-blog-excerpt">{{ $berita[2]['ringkas'] }}</p>
                            <a href="{{ route('berita.detail', $berita[2]['slug']) }}" class="ul-blog-btn">Baca Selengkapnya <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
