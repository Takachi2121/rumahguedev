<section class="ul-testimonial ul-section-spacing">
    <div class="ul-testimonial-container">
        <div class="row row-cols-lg-2 row-cols-1 gx-0 align-items-center flex-lg-row flex-column-reverse gy-5">
            <!-- img -->
            <div class="col">
                <div class="ul-testimonial-img wow animate__fadeInUp">
                    <img src="{{ asset('assets/images/resource/testimonial-img.webp') }}" alt="Testimonial Image">
                </div>
            </div>

            <!-- testimonial slider -->
            <div class="col">
                <div class="ul-testimonial-txt wow animate__fadeInUp">
                    <div class="ul-section-heading">
                        <div>
                            <span class="ul-section-sub-title">Testimoni Rumahgue.id</span>
                            <h2 class="ul-section-title">Ini Cerita Mereka</h2>
                        </div>
                    </div>
                    <div class="ul-testimonial-slider swiper">
                        <div class="swiper-wrapper">
                            @php
                                $dataTesti = [
                                    [
                                        'image' => 'assets/images/testimoni/user.png',
                                        'name' => 'Adi Sejahtera',
                                        'role' => 'Pegawai Bank',
                                        'rating' => 5,
                                        'testi' => 'Tim Rumahgue.id menata interior rumah saya dengan sangat detail. Semua sesuai keinginan dan selesai tepat waktu. Hasil akhirnya jauh lebih bagus dari yang saya bayangkan.'
                                    ],
                                    [
                                        'image' => 'assets/images/testimoni/user.png',
                                        'name' => 'Indah Pramesti',
                                        'role' => 'Tenaga Medis',
                                        'rating' => 5,
                                        'testi' => 'Saya membeli rumah melalui Rumahgue.id dan langsung dibantu proses renovasi interiornya. Komunikasinya jelas, desainnya modern, dan biayanya transparan. Saya sangat merekomendasikan mereka!'
                                    ],
                                    [
                                        'image' => 'assets/images/testimoni/user.png',
                                        'name' => 'Rizky Wibowo',
                                        'role' => 'Guru',
                                        'rating' => 5,
                                        'testi' => 'Rumahgue.id membantu saya menemukan properti impian dengan harga yang sangat bersaing. Agen mereka sangat ramah dan membantu sepanjang proses pembelian.'
                                    ],
                                ];
                            @endphp
                            <!-- single slide -->
                            @foreach($dataTesti as $data)
                            <div class="swiper-slide">
                                <div class="ul-testimony">
                                    <div class="top">
                                        <div class="ul-testimony-reviewer-img">
                                            <img src="{{ $data['image'] }}" alt="Reviewer Image">
                                        </div>

                                        <div class="ul-testimony-reviewer-info">
                                            <h3 class="ul-testimony-reviewer-name">{{ $data['name'] }}</h3>
                                            <h4 class="ul-testimony-reviewer-role">{{ $data['role'] }}</h4>
                                            <div class="ul-testimony-rating">

                                                @for($i = 0; $i < $data['rating']; $i++)
                                                    <i class="flaticon-star"></i>
                                                @endfor

                                            </div>
                                        </div>

                                        <div class="ul-testimony-quotation-icon flex-shrink-0">
                                            <img src="{{ asset('assets/images/icons/quotation-icon.svg') }}" alt="quotaion-icon">
                                        </div>
                                    </div>
                                    <p class="ul-testimony-txt">{{ $data['testi'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- slider pagination -->
                        <div class="ul-testimonial-slider-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
