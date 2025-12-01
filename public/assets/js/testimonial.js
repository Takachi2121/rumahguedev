document.addEventListener("DOMContentLoaded", (event) => {

    // testimonial slider
    new Swiper(".ul-inner-testimonial-slider", {
        slidesPerView: 1,
        loop: true,
        autoplay: true,
        spaceBetween: 15,
        pagination: {
            el: ".ul-inner-testimonial-slider-pagination",
            type: "progressbar",
        },
        navigation: {
            prevEl: ".ul-inner-testimonial-slider-prev",
            nextEl: ".ul-inner-testimonial-slider-next",
        },
        breakpoints: {
            576: {
                slidesPerView: 2,
            },
            992: {
                spaceBetween: 20,
                slidesPerView: 3,
            },
            1200: {
                spaceBetween: 20,
                slidesPerView: 3,
            },
            1680: {
                slidesPerView: 3,
                spaceBetween: 26,
            },
            1700: {
                slidesPerView: 3,
                spaceBetween: 30,
            }
        }
    });

    // testimonial slider
    new Swiper(".ul-testimonial-slider", {
        slidesPerView: 1.3,
        spaceBetween: 30,
        loop: true,
        autoplay: true,
        pagination: {
            el: ".ul-testimonial-slider-pagination",
            clickable: true,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            992: {
                slidesPerView: 1.3,
                spaceBetween: 27,
            },
            1800: {
                spaceBetween: 30
            }
        }
    });

    // testimonial slider
    new Swiper(".ads-container", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disabledOnInteraction: false,
        },
        pagination: {
            el: ".ads-swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            992: {
                slidesPerView: 1,
                spaceBetween: 27,
            },
            1800: {
                spaceBetween: 30
            }
        }
    });

    new Swiper(".category-swiper", {
        slidesPerView: 5,
        loop: false,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        direction: 'horizontal',
        mousewheel: {
            invert: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            499: {
                slidesPerView: 1,
            },
            711: {
                slidesPerView: 1,
            },
            720: {
                slidesPerView: 3,
            },
            768: {
                slidesPerView: 3,
            },
            992: {
                slidesPerView: 4,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 4,
            },
            1300: {
                slidesPerView: 5,
            },
            1321: {
                slidesPerView: 5,
            },
            1385: {
                slidesPerView: 5,
            }
        }
    });
});
