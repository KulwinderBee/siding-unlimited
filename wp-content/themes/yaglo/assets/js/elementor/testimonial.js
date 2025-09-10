(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        elementorFrontend.hooks.addAction('frontend/element_ready/yaglo-testimonials.default', ($element) => {
            let addHandler = $('.yaglo-swiper', $element);
            if (addHandler.length > 0) {

                elementorFrontend.elementsHandler.addHandler(yagloSwiperBase, {
                    $element,
                });

                $element.on("swiperInit", function(e, slider){
                    if($('.elementor-custom-swiper-pagination').length > 0) {
                        var thumbs = new Swiper ('.elementor-custom-swiper-pagination', {
                            slidesPerView: 3,
                            spaceBetween: 26,
                            centeredSlides: true,
                            loop: true,
                            slideToClickedSlide: true,
                            breakpoints: {
                                375: {
                                    slidesPerView: 3,
                                    spaceBetween: 10
                                },
                                320: {
                                    slidesPerView: 3,
                                    spaceBetween: 10
                                },
                            },
                        });
                        slider.controller.control = thumbs;
                        thumbs.controller.control = slider;
                    }
                });
            }

        });
    });


})(jQuery);
