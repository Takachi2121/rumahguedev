<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="logged-in" content="{{ Auth::check() ? 'true' : 'false' }}">

<title>Rumah Gue - Solusi Cerdas untuk Rumah Idamanmu</title>

<!-- Fav Icon -->
<link rel="icon" href="assets/images/icons/map-marker-2.svg" type="image/x-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;0,1000;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,1000&display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="{{ asset('assets/css/font-awesome-all.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/owl.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/jquery.fancybox.min.css') }}" rel="stylesheet">

<!-- libraries CSS -->
<link rel="stylesheet" href="{{ asset('assets/icon/flaticon_real_estate.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/splide/splide.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/slim-select/slimselect.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/animate-wow/animate.min.css') }}">

<link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/color.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/nice-select.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/global.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/swiper.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/timePicker.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">

</head>

<!-- page wrapper -->
<body>
    <div class="boxed_wrapper">

        <!-- preloader -->
        {{-- @include('preloader') --}}
        <!-- preloader end -->

        <!-- main navbar -->
        @include('components.navbar')
        <!-- main-navbar end -->

        <!-- Mobile Menu  -->
        @include('components.mobile')
        <!-- End Mobile Menu -->

        <!-- banner-one -->
        @include('pages.LandingPage.main')
        <!-- banner-one end -->

        <!-- feature-section -->
        @include('pages.LandingPage.feature')
        <!-- feature-section end -->

        <!-- feature-section -->
        @include('pages.LandingPage.ads')
        <!-- feature-section end -->

        <!-- propertiest-section -->
        @include('pages.LandingPage.properties')
        <!-- propertiest-section end -->

        <!-- frame-section -->
        @include('pages.LandingPage.frame')
        <!-- frame-section end -->

        <!-- testimonial-section -->
        @include('pages.LandingPage.testimonial')
        <!-- testimonial-section end -->

        <!-- blog-section -->
        @include('pages.LandingPage.blog')
        <!-- blog-section end -->

        <!-- apps-section -->
        @include('pages.LandingPage.apps')
        <!-- apps-section end -->

        <!-- main-footer -->
        @include('pages.LandingPage.footer')
        <!-- main-footer end -->


        <!--Scroll to top-->
        <button class="scroll-top scroll-to-target" data-target="html">
            <span class="icon-icon-49"></span>
        </button>
    </div>


    <!-- Jquery plugins -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.js') }}"></script>
    <script src="{{ asset('assets/js/timePicker.js') }}"></script>
    <script src="{{ asset('assets/js/wow.js') }}"></script>
    <script src="{{ asset('assets/js/validation.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/js/appear.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.countTo.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/nav-tool.js') }}"></script>
    <script src="{{ asset('assets/js/parallax.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>

    <!-- libraries JS -->
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/splide/splide.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/splide/splide-extension-auto-scroll.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/slim-select/slimselect.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/animate-wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/splittype/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/mixitup/mixitup.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/fslightbox/fslightbox.js') }}"></script>
    <script async defer src="//assets.pinterest.com/js/pinit.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- main-js -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/testimonial.js') }}"></script>
    <script src="{{ asset('assets/js/mathLand.js') }}"></script>


</body><!-- End of .page_wrapper -->
</html>

