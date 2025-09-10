<?php

class Yaglo_Age_Verification {
    private static $_instance = null;

    public static function instance() {
        if (!isset(self::$_instance)) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        add_action('customize_register', array($this, 'customize_register'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'), 10);
        add_action('wp_footer', array($this, 'yaglo_avpublic_js'));
    }


    public function customize_register($wp_customize) {
        /**
         * Defining our own 'Display Options' section
         */
        $wp_customize->add_section(
            'yaglo_display_options',
            array(
                'title'    => esc_attr__('Age Verification', 'yaglo'),
                'priority' => 55,
            )
        );

        /* minAge */
        $wp_customize->add_setting(
            'yaglo_minAge',
            array(
                'default'           => '18',
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_minAge',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Minimum age?', 'yaglo'),
                'type'     => 'number',
                'priority' => 7,
            )
        );

        /* Add setting for background image uploader. */
        $wp_customize->add_setting('yaglo_bgImage');

        /* Add control for background image uploader (actual uploader) */
        $wp_customize->add_control(
            new WP_Customize_Image_Control(
                $wp_customize,
                'yaglo_bgImage',
                array(
                    'label'    => esc_attr__('Background image', 'yaglo'),
                    'section'  => 'yaglo_display_options',
                    'settings' => 'yaglo_bgImage',
                    'priority' => 8
                )
            )
        );

        /* Add setting for logo uploader. */
        $wp_customize->add_setting('yaglo_logo');

        /* Add control for logo uploader (actual uploader) */
        $wp_customize->add_control(
            new WP_Customize_Image_Control(
                $wp_customize,
                'yaglo_logo',
                array(
                    'label'    => esc_attr__('Logo image', 'yaglo'),
                    'section'  => 'yaglo_display_options',
                    'settings' => 'yaglo_logo',
                    'priority' => 9
                )
            )
        );

        /* title */
        $wp_customize->add_setting(
            'yaglo_title',
            array(
                'default'           => esc_attr__('Are you over [age] years old?', 'yaglo'),
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_title',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Title', 'yaglo'),
                'type'     => 'text',
                'priority' => 10,
            )
        );

        /* description */
        $wp_customize->add_setting(
            'yaglo_description',
            array(
                'default'           => esc_attr__('You must be of legal drinking age to buy our products. Age will be verified upon delivery through ID.', 'yaglo'),
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_description',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Description', 'yaglo'),
                'type'     => 'textarea',
                'priority' => 11,
            )
        );

        /* Yes button */
        $wp_customize->add_setting(
            'yaglo_button_yes',
            array(
                'default'           => esc_attr__('Yes i am', 'yaglo'),
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_button_yes',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Button yes text', 'yaglo'),
                'type'     => 'text',
                'priority' => 14,
            )
        );

        /* No button */
        $wp_customize->add_setting(
            'yaglo_button_no',
            array(
                'default'           => esc_attr__('No i am not', 'yaglo'),
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_button_no',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Button no text', 'yaglo'),
                'type'     => 'text',
                'priority' => 13,
            )
        );

        /* Success/Failure message display time */
        $wp_customize->add_setting(
            'yaglo_message_display_time',
            array(
                'default'           => 2000,
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_message_display_time',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Message display time (milliseconds)', 'yaglo'),
                'type'     => 'number',
                'priority' => 18,
            )
        );
        /* Success/Failure message display time */
        $wp_customize->add_setting(
            'yaglo_cookie_days',
            array(
                'default'           => 30,
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_cookie_days',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Cookie (day)', 'yaglo'),
                'type'     => 'number',
                'priority' => 20,
            )
        );

        /* Show or Hide Blog Description */
        $wp_customize->add_setting(
            'yaglo_adminHide',
            array(
                'default'           => '',
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_adminHide',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Hide for admin users?', 'yaglo'),
                'type'     => 'checkbox',
                'priority' => 99,
            )
        );

        /* Show or Hide Blog Description */
        $wp_customize->add_setting(
            'yaglo_Enable',
            array(
                'default'           => '',
                'sanitize_callback' => 'yaglo_sanitize_input',
                'transport'         => 'refresh',
            )
        );
        $wp_customize->add_control(
            'yaglo_Enable',
            array(
                'section'  => 'yaglo_display_options',
                'label'    => esc_attr__('Enable Age Verification', 'yaglo'),
                'type'     => 'checkbox',
                'priority' => 99,
            )
        );
    }

    public function enqueue_scripts() {
        global $yaglo_version;
        if ('1' == get_theme_mod('yaglo_Enable')) {
            wp_enqueue_script('age-verification-cookie', get_template_directory_uri() . '/assets/js/frontend/js.cookie.js', array('jquery'), $yaglo_version, false);
            wp_enqueue_script('age-verification', get_template_directory_uri() . '/assets/js/frontend/age-verification.js', array('jquery'), $yaglo_version, false);
        }
    }

    function yaglo_avpublic_js() {
        $landing = apply_filters('yaglo_landing_id', '');
        // Empty redirect.
        $redirect_fail = '';

        // Set the redirect URL.
        $redirectOnFail = esc_url(apply_filters('yaglo_avredirect_on_fail_link', $redirect_fail));

        // Add content before popup contents.
        $beforeContent = apply_filters('yaglo_avbefore_popup_content', '');

        // Add content after popup contents.
        $afterContent = apply_filters('yaglo_avafter_popup_content', '');

        // Add JavaScript codes to footer based on setting in the Customizer.

        if ('1' != get_theme_mod('yaglo_Enable') || ('1' === get_theme_mod('yaglo_adminHide') && current_user_can('administrator')) || $landing === get_queried_object_id()) {
            // Do nothing.
        } else { ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    $.yagloageCheck({
                        "bgImage": '<?php echo get_theme_mod('yaglo_bgImage', '') ?>',
                        "minAge": '<?php echo get_theme_mod('yaglo_minAge', '18')?>',
                        "imgLogo": '<?php echo get_theme_mod('yaglo_logo', '')?>',
                        "title": '<?php echo get_theme_mod('yaglo_title', 'Are you over [age] years old?')?>',
                        "description": '<?php echo get_theme_mod('yaglo_description', 'You must be of legal drinking age to buy our products. Age will be verified upon delivery through ID.')?>',
                        'btnYes': '<?php  echo get_theme_mod('yaglo_button_yes', esc_attr__('Yes i am', 'yaglo'))?>',
                        'btnNo': '<?php echo get_theme_mod('yaglo_button_no', esc_attr__('No i am not', 'yaglo'))?>',
                        "successTitle": '<?php echo esc_attr__('Success!', 'yaglo')?>',
                        "successText": '<?php echo esc_attr__('You are now being redirected back to the site ...', 'yaglo')?>',
                        "successMessage": '<?php echo get_theme_mod('yaglo_success_message', 'show')?>',
                        "failTitle": '<?php echo esc_attr__('Sorry!', 'yaglo')?>',
                        "failText": '<?php echo esc_attr__('You are not old enough to view the site ...', 'yaglo')?>',
                        "messageTime": '<?php echo get_theme_mod('yaglo_message_display_time', '2000')?>',
                        "cookieDays": '<?php echo get_theme_mod('yaglo_cookie_days', '30')?>',
                        "redirectOnFail": '<?php echo $redirectOnFail?>',
                        "beforeContent": '<?php echo $beforeContent?>',
                        "afterContent": '<?php echo $afterContent?>'
                    });
                });
            </script>
            <?php
        } // end adminHide check.
    }

}

Yaglo_Age_Verification::instance();