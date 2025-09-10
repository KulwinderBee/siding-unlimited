<?php
if (!defined('ABSPATH')) {
    exit;
}
if (!class_exists('Yaglo_Customize')) {

    class Yaglo_Customize {


        public function __construct() {
            add_action('customize_register', array($this, 'customize_register'));
        }

        public function get_banner() {
            global $post;

            $options[''] = esc_html__('Select Banner', 'yaglo');
            if (!yaglo_is_elementor_activated()) {
                return;
            }
            $args = array(
                'post_type'      => 'elementor_library',
                'posts_per_page' => -1,
                'orderby'        => 'title',
                's'              => 'Banner ',
                'order'          => 'ASC',
            );

            $query1 = new WP_Query($args);
            while ($query1->have_posts()) {
                $query1->the_post();
                $options[$post->post_name] = $post->post_title;
            }

            wp_reset_postdata();
            return $options;
        }

        /**
         * @param $wp_customize WP_Customize_Manager
         */
        public function tesst($wp_customize) {
            $wp_customize->add_control(
                new WP_Customize_Image_Control(
                    $wp_customize,
                    'dav_bgImage',
                    array(
                        'label'    => esc_attr__('Background image', 'yaglo'),
                        'section'  => 'dav_display_options',
                        'settings' => 'dav_bgImage',
                        'priority' => 8
                    )
                )
            );
        }

        public function customize_register($wp_customize) {

            /**
             * Theme options.
             */
            require_once get_theme_file_path('inc/customize-control/editor.php');
            $this->init_yaglo_blog($wp_customize);
            $this->yaglo_register_theme_customizer($wp_customize);


            if (yaglo_is_woocommerce_activated()) {
                $this->init_woocommerce($wp_customize);
            }

            do_action('yaglo_customize_register', $wp_customize);
        }

        function yaglo_register_theme_customizer($wp_customize) {

        } // end yaglo_register_theme_customizer

        /**
         * @param $wp_customize WP_Customize_Manager
         *
         * @return void
         */
        public function init_yaglo_blog($wp_customize) {

            $wp_customize->add_panel('yaglo_blog', array(
                'title' => esc_html__('Blog', 'yaglo'),
            ));

            // =========================================
            // Blog Archive
            // =========================================
            $wp_customize->add_section('yaglo_blog_archive', array(
                'title'      => esc_html__('Archive', 'yaglo'),
                'panel'      => 'yaglo_blog',
                'capability' => 'edit_theme_options',
            ));

            $wp_customize->add_setting('yaglo_options_blog_sidebar', array(
                'type'              => 'option',
                'default'           => 'left',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_sidebar', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Sidebar Position', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'none'  => esc_html__('None', 'yaglo'),
                    'left'  => esc_html__('Left', 'yaglo'),
                    'right' => esc_html__('Right', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_blog_style', array(
                'type'              => 'option',
                'default'           => 'standard',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_style', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Blog style', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'standard' => esc_html__('Blog Standard', 'yaglo'),
                    'list'     => esc_html__('Blog List', 'yaglo'),
                    'style-1'  => esc_html__('Blog Grid', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_blog_columns', array(
                'type'              => 'option',
                'default'           => 3,
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_columns', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Colunms', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    1 => esc_html__('1', 'yaglo'),
                    2 => esc_html__('2', 'yaglo'),
                    3 => esc_html__('3', 'yaglo'),
                    4 => esc_html__('4', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_blog_columns_laptop', array(
                'type'              => 'option',
                'default'           => 3,
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_columns_laptop', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Colunms Laptop', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    1 => esc_html__('1', 'yaglo'),
                    2 => esc_html__('2', 'yaglo'),
                    3 => esc_html__('3', 'yaglo'),
                    4 => esc_html__('4', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_blog_columns_tablet', array(
                'type'              => 'option',
                'default'           => 2,
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_columns_tablet', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Colunms Tablet', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    1 => esc_html__('1', 'yaglo'),
                    2 => esc_html__('2', 'yaglo'),
                    3 => esc_html__('3', 'yaglo'),
                    4 => esc_html__('4', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_blog_columns_mobile', array(
                'type'              => 'option',
                'default'           => 1,
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_columns_mobile', array(
                'section' => 'yaglo_blog_archive',
                'label'   => esc_html__('Colunms Mobile', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    1 => esc_html__('1', 'yaglo'),
                    2 => esc_html__('2', 'yaglo'),
                    3 => esc_html__('3', 'yaglo'),
                    4 => esc_html__('4', 'yaglo'),
                ),
            ));

            // =========================================
            // Blog Single
            // =========================================
            $wp_customize->add_section('yaglo_blog_single', array(
                'title'      => esc_html__('Singular', 'yaglo'),
                'panel'      => 'yaglo_blog',
                'capability' => 'edit_theme_options',
            ));
            $wp_customize->add_setting('yaglo_options_blog_single_sidebar', array(
                'type'              => 'option',
                'default'           => 'left',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_blog_single_sidebar', array(
                'section' => 'yaglo_blog_single',
                'label'   => esc_html__('Sidebar Position', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'none'  => esc_html__('None', 'yaglo'),
                    'left'  => esc_html__('Left', 'yaglo'),
                    'right' => esc_html__('Right', 'yaglo'),
                ),
            ));
        }

        /**
         * @param $wp_customize WP_Customize_Manager
         *
         * @return void
         */


        public function init_woocommerce($wp_customize) {

            $wp_customize->add_panel('woocommerce', array(
                'title' => esc_html__('Woocommerce', 'yaglo'),
            ));

            $wp_customize->add_section('yaglo_woocommerce_archive', array(
                'title'      => esc_html__('Archive', 'yaglo'),
                'capability' => 'edit_theme_options',
                'panel'      => 'woocommerce',
                'priority'   => 1,
            ));

            $wp_customize->add_setting('yaglo_options_woocommerce_archive_content_width', array(
                'type'              => 'option',
                'default'           => 'default',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_woocommerce_archive_content_width', array(
                'section' => 'yaglo_woocommerce_archive',
                'label'   => esc_html__('Content Width', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'default' => esc_html__('default', 'yaglo'),
                    'wide'    => esc_html__('Wide', 'yaglo'),

                ),
            ));

            $wp_customize->add_setting('yaglo_options_woocommerce_archive_layout', array(
                'type'              => 'option',
                'default'           => 'default',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_woocommerce_archive_layout', array(
                'section' => 'yaglo_woocommerce_archive',
                'label'   => esc_html__('Sidebar Position', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'default'  => esc_html__('Sidebar', 'yaglo'),
                    //====start_premium
                    'canvas'   => esc_html__('Canvas Filter', 'yaglo'),
//                    'menu'     => esc_html__('Menu Filter', 'yaglo'),
//                    'dropdown' => esc_html__('Dropdown Filter', 'yaglo'),
                    //====end_premium
                ),
            ));

            $wp_customize->add_setting('yaglo_options_woocommerce_product_layout', array(
                'type'              => 'option',
                'default'           => 'grid',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_woocommerce_product_layout', array(
                'section' => 'yaglo_woocommerce_archive',
                'label'   => esc_html__('Product layout', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'grid' => esc_html__('Grid', 'yaglo'),
                    'list' => esc_html__('List', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_woocommerce_archive_sidebar', array(
                'type'              => 'option',
                'default'           => 'left',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_woocommerce_archive_sidebar', array(
                'section' => 'yaglo_woocommerce_archive',
                'label'   => esc_html__('Sidebar Position', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'left'  => esc_html__('Left', 'yaglo'),
                    'right' => esc_html__('Right', 'yaglo'),
                ),
            ));

            $wp_customize->add_setting('yaglo_options_woocommerce_shop_pagination', array(
                'type'              => 'option',
                'default'           => 'default',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_woocommerce_shop_pagination', array(
                'section' => 'yaglo_woocommerce_archive',
                'label'   => esc_html__('Products pagination', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'default'  => esc_html__('Pagination', 'yaglo'),
                    'more-btn' => esc_html__('Load More', 'yaglo'),
                    'infinit'  => esc_html__('Infinit Scroll', 'yaglo'),
                ),
            ));

            if (yaglo_is_elementor_activated()) {
                $wp_customize->add_setting('yaglo_options_shop_banner', array(
                    'type'              => 'option',
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ));

                $wp_customize->add_control('yaglo_options_shop_banner', array(
                    'section'     => 'yaglo_woocommerce_archive',
                    'label'       => esc_html__('Banner', 'yaglo'),
                    'type'        => 'select',
                    'description' => __('Banner will take templates name prefix is "Banner"', 'yaglo'),
                    'choices'     => $this->get_banner()
                ));

            }


            // =========================================
            // Single Product
            // =========================================

            $wp_customize->add_section('yaglo_woocommerce_single', array(
                'title'      => esc_html__('Singular', 'yaglo'),
                'capability' => 'edit_theme_options',
                'panel'      => 'woocommerce',
                'priority'   => 1,
            ));

            $wp_customize->add_setting('yaglo_options_single_product_gallery_layout', array(
                'type'              => 'option',
                'default'           => 'horizontal',
                'transport'         => 'refresh',
                'sanitize_callback' => 'sanitize_text_field',
            ));
            $wp_customize->add_control('yaglo_options_single_product_gallery_layout', array(
                'section' => 'yaglo_woocommerce_single',
                'label'   => esc_html__('Style', 'yaglo'),
                'type'    => 'select',
                'choices' => array(
                    'horizontal' => esc_html__('Horizontal', 'yaglo'),
                    //====start_premium
                    'vertical'   => esc_html__('Vertical', 'yaglo'),
                    'gallery'    => esc_html__('Gallery', 'yaglo'),
                    'sticky'     => esc_html__('Sticky', 'yaglo'),
                    //====end_premium
                ),
            ));

            $wp_customize->add_setting(
                'yaglo_options_single_product_content_meta',
                array(
                    /* translators: %s privacy policy page name and link */
                    'type'              => 'option',
                    'sanitize_callback' => 'wp_kses_post',
                    'capability'        => 'edit_theme_options',
                    'transport'         => 'postMessage',
                )
            );

            $wp_customize->add_control(
                'yaglo_options_single_product_content_meta',
                array(

                    'label'    => esc_html__('Single extra description', 'yaglo'),
                    'section'  => 'yaglo_woocommerce_single',
                    'settings' => 'yaglo_options_single_product_content_meta',
                    'type'     => 'textarea',
                )
            );

            // =========================================
            // Product
            // =========================================
            $wp_customize->add_setting('yaglo_options_wocommerce_row_laptop', array(
                'type'              => 'option',
                'default'           => 3,
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_wocommerce_row_laptop', array(
                'section' => 'woocommerce_product_catalog',
                'label'   => esc_html__('Products per row Laptop', 'yaglo'),
                'type'    => 'number',
            ));

            $wp_customize->add_setting('yaglo_options_wocommerce_row_tablet', array(
                'type'              => 'option',
                'default'           => 2,
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_wocommerce_row_tablet', array(
                'section' => 'woocommerce_product_catalog',
                'label'   => esc_html__('Products per row tablet', 'yaglo'),
                'type'    => 'number',
            ));

            $wp_customize->add_setting('yaglo_options_wocommerce_row_mobile', array(
                'type'              => 'option',
                'default'           => 1,
                'transport'         => 'postMessage',
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $wp_customize->add_control('yaglo_options_wocommerce_row_mobile', array(
                'section' => 'woocommerce_product_catalog',
                'label'   => esc_html__('Products per row mobile', 'yaglo'),
                'type'    => 'number',
            ));

        }
    }
}
return new Yaglo_Customize();
