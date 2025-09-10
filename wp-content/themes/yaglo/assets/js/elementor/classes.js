(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        elementorFrontend.hooks.addAction('frontend/element_ready/yaglo-classes.default', ($element) => {
            let addHandler = $('.yaglo-swiper', $element);
            if (addHandler.length > 0) {
                elementorFrontend.elementsHandler.addHandler(yagloSwiperBase, {
                    $element,
                });
            }
        });
    });
})(jQuery);