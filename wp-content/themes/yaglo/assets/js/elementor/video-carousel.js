(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        const addHandler = ($element) => {
            let addHandler = $('.yaglo-swiper', $element);
            if (addHandler.length > 0) {
                elementorFrontend.elementsHandler.addHandler(yagloSwiperBase, {
                    $element,
                });

                $element.find('.elementor-video-carousel-wrapper a.elementor-video-popup').magnificPopup({
                    type: 'iframe',
                    removalDelay: 500,
                    midClick: true,
                    closeBtnInside: true,
                    callbacks: {
                        beforeOpen: function () {
                            this.st.mainClass = this.st.el.attr('data-effect');
                        }
                    },
                });
            }
        };
        elementorFrontend.hooks.addAction('frontend/element_ready/yaglo-video-carousel-popup.default', addHandler);
    });
})(jQuery);