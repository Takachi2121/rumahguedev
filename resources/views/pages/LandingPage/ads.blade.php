<section>
    <div class="ads-container swiper">
        <div class="swiper-wrapper">
            @for($img = 1; $img < 3; $img++)
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/news/ads-0'.$img.'.webp') }}" alt="" width="100%">
            </div>
            @endfor
        </div>
    </div>
</section>
