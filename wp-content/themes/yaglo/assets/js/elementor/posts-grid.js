(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        elementorFrontend.hooks.addAction('frontend/element_ready/yaglo-post-grid.default', ($element) => {
            let addHandler = $('.yaglo-swiper-wrapper', $element);
            if (addHandler.length > 0) {
                elementorFrontend.elementsHandler.addHandler(yagloSwiperBase, {
                    $element,
                });
            }
        });
    });
})(jQuery);

