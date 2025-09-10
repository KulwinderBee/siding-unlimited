<?php

defined('ABSPATH') || exit;

global $product;

// Ensure visibility.
if (empty($product) || !$product->is_visible()) {
    return;
}

?>
<li <?php wc_product_class('product', $product); ?>>
    <div class="product-block-list">
        <div class="left">
            <?php
            /**
             * Functions hooked in to yaglo_woocommerce_list_item_title action
             *
             * @see yaglo_product_label - 5 - woo
             * @see yaglo_woocommerce_product_list_image - 10 - woo
             *
             */
            do_action('yaglo_woocommerce_list_item_title');
            ?>
        </div>
        <div class="right">
            <?php
            /**
             * Functions hooked in to yaglo_woocommerce_list_item_content action
             *
             * @see woocommerce_template_loop_product_title - 10 - woo
             * @see woocommerce_template_loop_rating - 15 - woo
             * @see woocommerce_template_loop_price - 20 - woo
             *
             */
            do_action('yaglo_woocommerce_list_item_content');
            ?>
        </div>
    </div>
</li>
