<?php

defined('ABSPATH') || exit();

/**
 * Yaglo_Megamenu_Walker
 *
 * extends Walker_Nav_Menu
 */
class Yaglo_Admin_Megamenu_Assets {

    public static function init() {
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_scripts'));
        add_action('elementor/editor/after_enqueue_scripts', array(__CLASS__, 'add_scripts_editor'));
    }

    public static function add_scripts_editor() {
        global $yaglo_version;
        if (isset($_REQUEST['yaglo-menu-editable']) && $_REQUEST['yaglo-menu-editable']) {
            wp_register_script('yaglo-elementor-menu', get_template_directory_uri() . '/inc/megamenu/assets/js/editor.js', [], $yaglo_version);
            wp_enqueue_script('yaglo-elementor-menu');
        }
    }

    /**
     * enqueue scripts
     */
    public static function enqueue_scripts($page) {
        global $yaglo_version;
        if ($page === 'nav-menus.php') {
            wp_enqueue_script('backbone');
            wp_enqueue_script('underscore');

            $suffix = '.min';
            wp_register_script(
                'jquery-elementor-select2',
                ELEMENTOR_ASSETS_URL . 'lib/e-select2/js/e-select2.full' . $suffix . '.js',
                [
                    'jquery',
                ],
                '4.0.6-rc.1',
                true
            );
            wp_enqueue_script('jquery-elementor-select2');
            wp_register_style(
                'elementor-select2',
                ELEMENTOR_ASSETS_URL . 'lib/e-select2/css/e-select2' . $suffix . '.css',
                [],
                '4.0.6-rc.1'
            );
            wp_enqueue_style('elementor-select2');
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            wp_register_script('yaglo-megamenu', get_template_directory_uri() . '/inc/megamenu/assets/js/admin.js', array(
                'jquery',
                'backbone',
                'underscore'
            ), $yaglo_version, true);
            wp_localize_script('yaglo-megamenu', 'yaglo_memgamnu_params', apply_filters('yaglo_admin_megamenu_localize_scripts', array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'i18n'    => array(
                    'close'  => esc_html__('Close', 'yaglo'),
                    'submit' => esc_html__('Save', 'yaglo')
                ),
                'nonces'  => array(
                    'load_menu_data' => wp_create_nonce('yaglo-menu-data-nonce')
                )
            )));
            wp_enqueue_script('yaglo-megamenu');

            wp_enqueue_style('yaglo-megamenu', get_template_directory_uri() . '/inc/megamenu/assets/css/admin.css', [], $yaglo_version);
            wp_enqueue_style('yaglo-icon', get_template_directory_uri() . '/assets/css/icons.css', '', $yaglo_version);
        }

    }

}

Yaglo_Admin_Megamenu_Assets::init();
