<section class="find__places p_relative see__pad">
    <div class="anim-icon">
        <div class="icon icon-01 float-bob-y" style="background-image:url({{ asset('assets/images/icons/icon-04.svg') }})"></div>
        <div class="icon icon-03 float-bob-y" style="background-image:url({{ asset('assets/images/icons/icon-06.svg') }})"></div>
    </div>
    <div class="container">
        <div class="find-places owl-carousel owl-theme owl-dots-none nav-style-one">
            @php
                $places = [
                    ['image' => 'one.png', 'name' => 'Mulai Bangun Rumahmu'],
                    ['image' => 'two.png', 'name' => 'Tukang Bangunan'],
                    ['image' => 'three.png', 'name' => 'Desainer Arsitek'],
                    ['image' => 'four.png', 'name' => 'Desainer Interior'],
                    ['image' => 'five.png', 'name' => 'Perizinan'],
                    ['image' => 'six.png', 'name' => 'Marketplace'],
                    ['image' => 'seven.png', 'name' => 'Desain Lanskap']
                ];
            @endphp
                
            @foreach($places as $place)
                <div class="find__places__block">
                    <div class="find__places__left">
                        <div class="inner__image">
                            <img src="{{ asset('assets/images/resource/' . $place['image']) }}" alt="">
                        </div>
                    </div>
                    <div class="find__places__right">
                        <p class="one">{{ $place['name'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
