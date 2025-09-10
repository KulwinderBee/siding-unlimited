<header id="masthead" class="site-header header-1" role="banner">
    <div class="header-container">
        <div class="header-main">
            <div class="header-left">
                <?php
                yaglo_site_branding();
                if (yaglo_is_woocommerce_activated()) {
                    ?>
                    <div class="site-header-cart header-cart-mobile">
                        <?php yaglo_cart_link(); ?>
                    </div>
                    <?php
                }
                ?>
                <?php yaglo_mobile_nav_button(); ?>
            </div>
            <div class="header-center">
                <?php yaglo_primary_navigation(); ?>
            </div>
            <div class="header-right desktop-hide-down">
                <div class="header-group-action">
                    <?php
                    yaglo_header_account();
                    if (yaglo_is_woocommerce_activated()) {
                        yaglo_header_wishlist();
                        yaglo_header_cart();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</header><!-- #masthead -->
