<div class="ul-app-ad wow animate__fadeInUp">
    <div class="ul-app-ad-container">
        <div class="ul-app-ad-content">
            <div class="row align-items-start gy-5">
                <!-- txt -->
                <div class="col-lg-7">
                    <div class="ul-app-ad-txt">
                        <span class="ul-section-sub-title"></span>
                        <h2 class="ul-section-title">Cari Rumah Lebih Gampang di <span class="colored">Aplikasi Rumahgue</span></h2>
                        <div class="ul-app-ad-btns">
                            @foreach (['app_store' => ['App-Store.svg', 'App Store'], 'google_play' => ['Play-Store.svg', 'Google Play']] as $toko => [$ikon, $nama])
                                @php($link = config("rumahgue.aplikasi.$toko"))
                                <button type="button" @if ($link) onclick="window.open('{{ $link }}', '_blank')" @else disabled @endif>
                                    <img src="{{ asset('assets/images/icons/' . $ikon) }}" alt="">
                                    <span>
                                        <span class="sub-title">{{ $link ? 'Unduh di' : 'Segera hadir di' }}</span>
                                        <span class="title">{{ $nama }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- img -->
                <div class="col-lg-5">
                    <div class="ul-app-ad-imgs">
                        <div class="ul-app-ad-img">
                            <!-- qr code -->
                            <img src="{{ asset('assets/images/resource/qr-code.png') }}" alt="QR Code" class="ul-app-ad-qr-code">
                            <!-- app screenshot 1 -->
                            <img src="{{ asset('assets/images/feature/screenshot-01.webp') }}" alt="App screenshot" class="ul-app-ad-ss-1">
                        </div>
                        <div class="ul-app-ad-img">
                            <!-- app screenshot 2 -->
                            <img src="{{ asset('assets/images/feature/screenshot-02.webp') }}" alt="App Screenshot" class="ul-app-ad-ss-2">
                        </div>

                        <!-- vector -->
                        <img src="{{ asset('assets/images/shape/app-vector.png') }}" alt="vector" class="vector">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
