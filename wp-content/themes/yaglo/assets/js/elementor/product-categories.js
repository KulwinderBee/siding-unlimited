(function ($) {
    "use strict";
    $(window).on('elementor/frontend/init', () => {
        const addHandler = ($element) => {
            let addHandler = $('.yaglo-swiper', $element);
            if (addHandler.length > 0) {
                elementorFrontend.elementsHandler.addHandler(yagloSwiperBase, {
                    $element,
                });
            }
        };
        elementorFrontend.hooks.addAction('frontend/element_ready/yaglo-product-categories.default', addHandler);
    });
})(jQuery);