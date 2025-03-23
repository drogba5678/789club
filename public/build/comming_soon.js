$(document).ready(function() {
    $(document).on('click', '.navicon', function(event) {
        $('.hdnav_lst').toggleClass('active');
    });
    var swiper = new Swiper("#banners", {
        slidesPerView: 3,
        spaceBetween: 0,
        freeMode: true
    });
    var swiper = new Swiper("#toppost", {
        slidesPerView: 2,
        spaceBetween: 10,
        freeMode: true,
        navigation: {
            nextEl: ".toppost-next",
            prevEl: ".toppost-prev",
        },
        breakpoints: {
            575: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
        },
    });
    var swiper = new Swiper("#searchpost", {
        slidesPerView: 2,
        spaceBetween: 10,
        freeMode: true,
        navigation: {
            nextEl: ".searchpost-next",
            prevEl: ".searchpost-prev",
        },
        breakpoints: {
            575: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
        },
    });
});