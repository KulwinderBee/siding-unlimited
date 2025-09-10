<?php
/**
 * =================================================
 * Hook yaglo_loop_after
 * =================================================
 */
add_action('yaglo_loop_after', 'yaglo_paging_nav', 10);

/**
 * =================================================
 * Hook yaglo_page
 * =================================================
 */
add_action('yaglo_page', 'yaglo_page_header', 10);
add_action('yaglo_page', 'yaglo_page_content', 20);

/**
 * =================================================
 * Hook yaglo_single_post_top
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_single_post
 * =================================================
 */
add_action('yaglo_single_post', 'yaglo_post_header', 10);
add_action('yaglo_single_post', 'yaglo_post_thumbnail', 20);
add_action('yaglo_single_post', 'yaglo_post_content', 30);

/**
 * =================================================
 * Hook yaglo_single_post_bottom
 * =================================================
 */
add_action('yaglo_single_post_bottom', 'yaglo_post_taxonomy', 5);
add_action('yaglo_single_post_bottom', 'yaglo_post_nav', 10);
add_action('yaglo_single_post_bottom', 'yaglo_display_comments', 20);

/**
 * =================================================
 * Hook yaglo_loop_post
 * =================================================
 */
add_action('yaglo_loop_post', 'yaglo_post_header', 15);
add_action('yaglo_loop_post', 'yaglo_post_content', 30);

/**
 * =================================================
 * Hook yaglo_footer
 * =================================================
 */
add_action('yaglo_footer', 'yaglo_footer_default', 20);

/**
 * =================================================
 * Hook yaglo_after_footer
 * =================================================
 */

/**
 * =================================================
 * Hook wp_footer
 * =================================================
 */
add_action('wp_footer', 'yaglo_template_account_dropdown', 1);
add_action('wp_footer', 'yaglo_mobile_nav', 1);

/**
 * =================================================
 * Hook wp_head
 * =================================================
 */
add_action('wp_head', 'yaglo_pingback_header', 1);

/**
 * =================================================
 * Hook yaglo_before_header
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_affter_header
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_before_content
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_content_top
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_post_content_before
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_post_content_after
 * =================================================
 */

/**
 * =================================================
 * Hook wp_enqueue_scripts
 * =================================================
 */

/**
 * =================================================
 * Hook yaglo_sidebar
 * =================================================
 */
add_action('yaglo_sidebar', 'yaglo_get_sidebar', 10);

/**
 * =================================================
 * Hook yaglo_page_after
 * =================================================
 */
add_action('yaglo_page_after', 'yaglo_display_comments', 10);
