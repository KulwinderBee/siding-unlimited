<?php


if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Yaglo_Elementor')) :

    /**
     * The Yaglo Elementor Integration class
     */
    class Yaglo_Elementor {
        private $suffix;

        public function __construct() {
            $this->suffix = (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) ? '' : '.min';
            add_action('elementor/frontend/after_enqueue_scripts', [$this, 'register_auto_scripts_frontend']);
            add_action('elementor/init', array($this, 'add_category'));
            add_action('wp_enqueue_scripts', [$this, 'add_scripts'], 15);
            add_action('elementor/widgets/register', array($this, 'include_widgets'));
            add_action('elementor/frontend/after_enqueue_scripts', [$this, 'add_js']);

            // Custom Animation Scroll
            add_filter('elementor/controls/animations/additional_animations', [$this, 'add_animations_scroll']);
            add_filter('wp_enqueue_scripts', [$this, 'add_animations_scroll_style']);

            // Elementor Fix Noitice WooCommerce
            add_action('elementor/editor/before_enqueue_scripts', array($this, 'woocommerce_fix_notice'));

            // Backend
            add_action('elementor/editor/after_enqueue_styles', [$this, 'add_style_editor'], 99);

            // Add Icon Custom
            add_action('elementor/icons_manager/native', [$this, 'add_icons_native']);
            add_action('elementor/controls/controls_registered', [$this, 'add_icons']);

            // Add Breakpoints
            add_action('wp_enqueue_scripts', 'yaglo_elementor_breakpoints', 9999);

            if (!yaglo_is_elementor_pro_activated()) {
//                require trailingslashit(get_template_directory()) . 'inc/elementor/class-custom-css.php';
                require trailingslashit(get_template_directory()) . 'inc/elementor/class-section-sticky.php';
                if (is_admin()) {
                    add_action('manage_elementor_library_posts_columns', [$this, 'admin_columns_headers']);
                    add_action('manage_elementor_library_posts_custom_column', [$this, 'admin_columns_content'], 10, 2);
                }
            }

            add_filter('elementor/fonts/additional_fonts', [$this, 'additional_fonts']);

        }

        public function additional_fonts($fonts) {
            $fonts["Wix Madefor Text"] = 'system';
            return $fonts;
        }

        public function admin_columns_headers($defaults) {
            $defaults['shortcode'] = esc_html__('Shortcode', 'yaglo');

            return $defaults;
        }

        public function admin_columns_content($column_name, $post_id) {
            if ('shortcode' === $column_name) {
                ob_start();
                ?>
                <input class="elementor-shortcode-input" type="text" readonly onfocus="this.select()" value="[hfe_template id='<?php echo esc_attr($post_id); ?>']"/>
                <?php
                ob_get_contents();
            }
        }

        public function add_js() {
            global $yaglo_version;
            wp_enqueue_script('yaglo-elementor-frontend', get_theme_file_uri('/assets/js/elementor-frontend.js'), [], $yaglo_version);
        }

        public function add_style_editor() {
            global $yaglo_version;
            wp_enqueue_style('yaglo-icon', get_template_directory_uri() . '/assets/css/icons.css', '', $yaglo_version);
        }

        public function add_scripts() {
            global $yaglo_version;
            $suffix = (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) ? '' : '.min';
            wp_enqueue_style('yaglo-elementor', get_template_directory_uri() . '/assets/css/elementor.css', '', $yaglo_version);
            wp_style_add_data('yaglo-elementor', 'rtl', 'replace');

            // Add Scripts
            wp_register_script('tweenmax', get_theme_file_uri('/assets/js/libs/TweenMax.min.js'), array('jquery'), '1.11.1');
            wp_register_script('parallaxmouse', get_theme_file_uri('/assets/js/libs/jquery-parallax.js'), array('jquery'), $yaglo_version);
            if (yaglo_elementor_check_type('animated-bg-parallax')) {
                wp_enqueue_script('tweenmax');
                wp_enqueue_script('jquery-panr', get_theme_file_uri('/assets/js/libs/jquery-panr' . $suffix . '.js'), array('jquery'), '0.0.1');
            }
        }

        public function register_auto_scripts_frontend() {
            global $yaglo_version;
            wp_register_script('yaglo-elementor-animated-headline', get_theme_file_uri('/assets/js/elementor/animated-headline.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-brand', get_theme_file_uri('/assets/js/elementor/brand.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-classes', get_theme_file_uri('/assets/js/elementor/classes.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-image-carousel', get_theme_file_uri('/assets/js/elementor/image-carousel.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-image-gallery', get_theme_file_uri('/assets/js/elementor/image-gallery.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-instructors', get_theme_file_uri('/assets/js/elementor/instructors.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-nav-menu-vertical', get_theme_file_uri('/assets/js/elementor/nav-menu-vertical.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-posts-grid', get_theme_file_uri('/assets/js/elementor/posts-grid.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-process-carousel', get_theme_file_uri('/assets/js/elementor/process-carousel.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-product-categories', get_theme_file_uri('/assets/js/elementor/product-categories.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-products', get_theme_file_uri('/assets/js/elementor/products.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-team-box', get_theme_file_uri('/assets/js/elementor/team-box.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-testimonial', get_theme_file_uri('/assets/js/elementor/testimonial.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-video', get_theme_file_uri('/assets/js/elementor/video.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
            wp_register_script('yaglo-elementor-video-carousel', get_theme_file_uri('/assets/js/elementor/video-carousel.js'), array('jquery','elementor-frontend'), $yaglo_version, true);
           
        }

        public function add_category() {
            Elementor\Plugin::instance()->elements_manager->add_category(
                'yaglo-addons',
                array(
                    'title' => esc_html__('Yaglo Addons', 'yaglo'),
                    'icon'  => 'fa fa-plug',
                ), 1);
        }

        public function add_animations_scroll_style() {
            global $yaglo_version;
            $animations =[
                'pavo-move-up'    => 'Move Up',
                'pavo-move-down'  => 'Move Down',
                'pavo-move-left'  => 'Move Left',
                'pavo-move-right' => 'Move Right',
                'pavo-flip'       => 'Flip',
                'pavo-helix'      => 'Helix',
                'pavo-scale-up'   => 'Scale',
                'pavo-am-popup'   => 'Popup',
            ];
            foreach ($animations as $animation => $name) {
                wp_deregister_style('e-animation-' . $animation);
                wp_register_style('e-animation-' . $animation, get_theme_file_uri('/assets/css/animations/' . $animation . '.css'), [], $yaglo_version);
            }
        }

        public function add_animations_scroll($animations) {
            $animations['Yaglo Animation'] = [
                'pavo-move-up'    => 'Move Up',
                'pavo-move-down'  => 'Move Down',
                'pavo-move-left'  => 'Move Left',
                'pavo-move-right' => 'Move Right',
                'pavo-flip'       => 'Flip',
                'pavo-helix'      => 'Helix',
                'pavo-scale-up'   => 'Scale',
                'pavo-am-popup'   => 'Popup',
            ];

            return $animations;
        }

        /**
         * @param $widgets_manager Elementor\Widgets_Manager
         */
        public function include_widgets($widgets_manager) {
            require 'base_widgets.php';

            $files_custom = glob(get_theme_file_path('/inc/elementor/custom-widgets/*.php'));
            foreach ($files_custom as $file) {
                if (file_exists($file)) {
                    require_once $file;
                }
            }

            $files = glob(get_theme_file_path('/inc/elementor/widgets/*.php'));
            foreach ($files as $file) {
                if (file_exists($file)) {
                    require_once $file;
                }
            }
        }

        public function woocommerce_fix_notice() {
            if (yaglo_is_woocommerce_activated()) {
                remove_action('woocommerce_cart_is_empty', 'woocommerce_output_all_notices', 5);
                remove_action('woocommerce_shortcode_before_product_cat_loop', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_before_single_product', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_before_cart', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_before_checkout_form', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_account_content', 'woocommerce_output_all_notices', 10);
                remove_action('woocommerce_before_customer_login_form', 'woocommerce_output_all_notices', 10);
            }
        }

        public function add_icons( $manager ) {
            $new_icons = json_decode( '{"yaglo-icon-360":"360","yaglo-icon-add-line":"add-line","yaglo-icon-add-line1":"add-line1","yaglo-icon-add-to-cart":"add-to-cart","yaglo-icon-angle-down":"angle-down","yaglo-icon-angle-left":"angle-left","yaglo-icon-angle-right":"angle-right","yaglo-icon-angle-up":"angle-up","yaglo-icon-arr-right":"arr-right","yaglo-icon-arrow-alt-circle-down":"arrow-alt-circle-down","yaglo-icon-arrow-alt-circle-left":"arrow-alt-circle-left","yaglo-icon-arrow-alt-circle-right":"arrow-alt-circle-right","yaglo-icon-arrow-alt-circle-up":"arrow-alt-circle-up","yaglo-icon-arrow-alt-down":"arrow-alt-down","yaglo-icon-arrow-alt-from-bottom":"arrow-alt-from-bottom","yaglo-icon-arrow-alt-from-left":"arrow-alt-from-left","yaglo-icon-arrow-alt-from-right":"arrow-alt-from-right","yaglo-icon-arrow-alt-from-top":"arrow-alt-from-top","yaglo-icon-arrow-alt-left":"arrow-alt-left","yaglo-icon-arrow-alt-right":"arrow-alt-right","yaglo-icon-arrow-alt-square-down":"arrow-alt-square-down","yaglo-icon-arrow-alt-square-left":"arrow-alt-square-left","yaglo-icon-arrow-alt-square-right":"arrow-alt-square-right","yaglo-icon-arrow-alt-square-up":"arrow-alt-square-up","yaglo-icon-arrow-alt-to-bottom":"arrow-alt-to-bottom","yaglo-icon-arrow-alt-to-left":"arrow-alt-to-left","yaglo-icon-arrow-alt-to-right":"arrow-alt-to-right","yaglo-icon-arrow-alt-to-top":"arrow-alt-to-top","yaglo-icon-arrow-alt-up":"arrow-alt-up","yaglo-icon-arrow-circle-down":"arrow-circle-down","yaglo-icon-arrow-circle-left":"arrow-circle-left","yaglo-icon-arrow-circle-right":"arrow-circle-right","yaglo-icon-arrow-circle-up":"arrow-circle-up","yaglo-icon-arrow-down":"arrow-down","yaglo-icon-arrow-from-bottom":"arrow-from-bottom","yaglo-icon-arrow-from-left":"arrow-from-left","yaglo-icon-arrow-from-right":"arrow-from-right","yaglo-icon-arrow-from-top":"arrow-from-top","yaglo-icon-arrow-left":"arrow-left","yaglo-icon-arrow-right":"arrow-right","yaglo-icon-arrow-square-down":"arrow-square-down","yaglo-icon-arrow-square-left":"arrow-square-left","yaglo-icon-arrow-square-right":"arrow-square-right","yaglo-icon-arrow-square-up":"arrow-square-up","yaglo-icon-arrow-to-bottom":"arrow-to-bottom","yaglo-icon-arrow-to-left":"arrow-to-left","yaglo-icon-arrow-to-right":"arrow-to-right","yaglo-icon-arrow-to-top":"arrow-to-top","yaglo-icon-arrow-up":"arrow-up","yaglo-icon-arrows-alt-h":"arrows-alt-h","yaglo-icon-arrows-alt-v":"arrows-alt-v","yaglo-icon-arrows-alt":"arrows-alt","yaglo-icon-arrows-h":"arrows-h","yaglo-icon-arrows-v":"arrows-v","yaglo-icon-arrows":"arrows","yaglo-icon-bag-02":"bag-02","yaglo-icon-bow-arrow":"bow-arrow","yaglo-icon-bullseye-arrow":"bullseye-arrow","yaglo-icon-calendar":"calendar","yaglo-icon-caret-circle-down":"caret-circle-down","yaglo-icon-caret-circle-left":"caret-circle-left","yaglo-icon-caret-circle-right":"caret-circle-right","yaglo-icon-caret-circle-up":"caret-circle-up","yaglo-icon-caret-down":"caret-down","yaglo-icon-caret-left":"caret-left","yaglo-icon-caret-right":"caret-right","yaglo-icon-caret-square-down":"caret-square-down","yaglo-icon-caret-square-left":"caret-square-left","yaglo-icon-caret-square-right":"caret-square-right","yaglo-icon-caret-square-up":"caret-square-up","yaglo-icon-caret-up":"caret-up","yaglo-icon-cart-arrow-down":"cart-arrow-down","yaglo-icon-cart-empty":"cart-empty","yaglo-icon-chat":"chat","yaglo-icon-check-02":"check-02","yaglo-icon-check-circle":"check-circle","yaglo-icon-check-double":"check-double","yaglo-icon-check-square":"check-square","yaglo-icon-chevron-double-down":"chevron-double-down","yaglo-icon-chevron-double-left":"chevron-double-left","yaglo-icon-chevron-double-right":"chevron-double-right","yaglo-icon-chevron-double-up":"chevron-double-up","yaglo-icon-chevron-down":"chevron-down","yaglo-icon-chevron-left":"chevron-left","yaglo-icon-chevron-right":"chevron-right","yaglo-icon-chevron-selector-vertical":"chevron-selector-vertical","yaglo-icon-chevron-square-down":"chevron-square-down","yaglo-icon-chevron-up":"chevron-up","yaglo-icon-close":"close","yaglo-icon-cloud-download-alt":"cloud-download-alt","yaglo-icon-compare":"compare","yaglo-icon-compress-arrows-alt":"compress-arrows-alt","yaglo-icon-credit-card":"credit-card","yaglo-icon-dot-circle":"dot-circle","yaglo-icon-double-quotes":"double-quotes","yaglo-icon-double-quotes1":"double-quotes1","yaglo-icon-edit":"edit","yaglo-icon-email-01":"email-01","yaglo-icon-email-02":"email-02","yaglo-icon-envelope-1":"envelope-1","yaglo-icon-envelope":"envelope","yaglo-icon-equalizer-line":"equalizer-line","yaglo-icon-expand-arrows-alt":"expand-arrows-alt","yaglo-icon-expand-arrows":"expand-arrows","yaglo-icon-eye-dropper":"eye-dropper","yaglo-icon-eye-evil":"eye-evil","yaglo-icon-eye-slash":"eye-slash","yaglo-icon-eye":"eye","yaglo-icon-file-alt":"file-alt","yaglo-icon-file-archive":"file-archive","yaglo-icon-filter":"filter","yaglo-icon-frown-open":"frown-open","yaglo-icon-frown":"frown","yaglo-icon-gift-card":"gift-card","yaglo-icon-gift":"gift","yaglo-icon-gifts":"gifts","yaglo-icon-home":"home","yaglo-icon-info-circle":"info-circle","yaglo-icon-layout-grid":"layout-grid","yaglo-icon-layout-list":"layout-list","yaglo-icon-location-arrow":"location-arrow","yaglo-icon-locationn-1":"locationn-1","yaglo-icon-locationn":"locationn","yaglo-icon-long-arrow-alt-down":"long-arrow-alt-down","yaglo-icon-long-arrow-alt-left":"long-arrow-alt-left","yaglo-icon-long-arrow-alt-right":"long-arrow-alt-right","yaglo-icon-long-arrow-alt-up":"long-arrow-alt-up","yaglo-icon-long-arrow-down":"long-arrow-down","yaglo-icon-long-arrow-left":"long-arrow-left","yaglo-icon-long-arrow-right":"long-arrow-right","yaglo-icon-long-arrow-up":"long-arrow-up","yaglo-icon-meh-blank":"meh-blank","yaglo-icon-meh-rolling-eyes":"meh-rolling-eyes","yaglo-icon-meh":"meh","yaglo-icon-minus-circle":"minus-circle","yaglo-icon-minus":"minus","yaglo-icon-money-check-alt":"money-check-alt","yaglo-icon-phone":"phone","yaglo-icon-pinterest-1":"pinterest-1","yaglo-icon-plane-arrival":"plane-arrival","yaglo-icon-play-fill":"play-fill","yaglo-icon-plus-circle":"plus-circle","yaglo-icon-plus":"plus","yaglo-icon-quickview":"quickview","yaglo-icon-rating":"rating","yaglo-icon-repeat":"repeat","yaglo-icon-reply-line":"reply-line","yaglo-icon-search-01":"search-01","yaglo-icon-search-plus":"search-plus","yaglo-icon-share-all":"share-all","yaglo-icon-share":"share","yaglo-icon-shopping-bag":"shopping-bag","yaglo-icon-shopping-basket":"shopping-basket","yaglo-icon-shopping-cart":"shopping-cart","yaglo-icon-sign-out-alt":"sign-out-alt","yaglo-icon-smile":"smile","yaglo-icon-spinner-third":"spinner-third","yaglo-icon-spinner":"spinner","yaglo-icon-square-full":"square-full","yaglo-icon-star-exclamation":"star-exclamation","yaglo-icon-star-half-alt":"star-half-alt","yaglo-icon-star-half":"star-half","yaglo-icon-star":"star","yaglo-icon-stars":"stars","yaglo-icon-sync-alt":"sync-alt","yaglo-icon-sync":"sync","yaglo-icon-tachometer-alt":"tachometer-alt","yaglo-icon-times-circle":"times-circle","yaglo-icon-times":"times","yaglo-icon-truck":"truck","yaglo-icon-twiter01":"twiter01","yaglo-icon-user-01":"user-01","yaglo-icon-user-02":"user-02","yaglo-icon-wishlist":"wishlist","yaglo-icon-youtube-line":"youtube-line","yaglo-icon-500px":"500px","yaglo-icon-accessible-icon":"accessible-icon","yaglo-icon-accusoft":"accusoft","yaglo-icon-acquisitions-incorporated":"acquisitions-incorporated","yaglo-icon-adn":"adn","yaglo-icon-adversal":"adversal","yaglo-icon-affiliatetheme":"affiliatetheme","yaglo-icon-airbnb":"airbnb","yaglo-icon-algolia":"algolia","yaglo-icon-alipay":"alipay","yaglo-icon-amazon-pay":"amazon-pay","yaglo-icon-amazon":"amazon","yaglo-icon-amilia":"amilia","yaglo-icon-android":"android","yaglo-icon-angellist":"angellist","yaglo-icon-angrycreative":"angrycreative","yaglo-icon-angular":"angular","yaglo-icon-app-store-ios":"app-store-ios","yaglo-icon-app-store":"app-store","yaglo-icon-apper":"apper","yaglo-icon-apple-pay":"apple-pay","yaglo-icon-apple":"apple","yaglo-icon-artstation":"artstation","yaglo-icon-asymmetrik":"asymmetrik","yaglo-icon-atlassian":"atlassian","yaglo-icon-audible":"audible","yaglo-icon-autoprefixer":"autoprefixer","yaglo-icon-avianex":"avianex","yaglo-icon-aviato":"aviato","yaglo-icon-aws":"aws","yaglo-icon-bandcamp":"bandcamp","yaglo-icon-battle-net":"battle-net","yaglo-icon-behance-square":"behance-square","yaglo-icon-behance":"behance","yaglo-icon-bimobject":"bimobject","yaglo-icon-bitbucket":"bitbucket","yaglo-icon-bitcoin":"bitcoin","yaglo-icon-bity":"bity","yaglo-icon-black-tie":"black-tie","yaglo-icon-blackberry":"blackberry","yaglo-icon-blogger-b":"blogger-b","yaglo-icon-blogger":"blogger","yaglo-icon-bluetooth-b":"bluetooth-b","yaglo-icon-bluetooth":"bluetooth","yaglo-icon-bootstrap":"bootstrap","yaglo-icon-btc":"btc","yaglo-icon-buffer":"buffer","yaglo-icon-buromobelexperte":"buromobelexperte","yaglo-icon-buy-n-large":"buy-n-large","yaglo-icon-buysellads":"buysellads","yaglo-icon-canadian-maple-leaf":"canadian-maple-leaf","yaglo-icon-cc-amazon-pay":"cc-amazon-pay","yaglo-icon-cc-amex":"cc-amex","yaglo-icon-cc-apple-pay":"cc-apple-pay","yaglo-icon-cc-diners-club":"cc-diners-club","yaglo-icon-cc-discover":"cc-discover","yaglo-icon-cc-jcb":"cc-jcb","yaglo-icon-cc-mastercard":"cc-mastercard","yaglo-icon-cc-paypal":"cc-paypal","yaglo-icon-cc-stripe":"cc-stripe","yaglo-icon-cc-visa":"cc-visa","yaglo-icon-centercode":"centercode","yaglo-icon-centos":"centos","yaglo-icon-chrome":"chrome","yaglo-icon-chromecast":"chromecast","yaglo-icon-cloudflare":"cloudflare","yaglo-icon-cloudscale":"cloudscale","yaglo-icon-cloudsmith":"cloudsmith","yaglo-icon-cloudversify":"cloudversify","yaglo-icon-codepen":"codepen","yaglo-icon-codiepie":"codiepie","yaglo-icon-confluence":"confluence","yaglo-icon-connectdevelop":"connectdevelop","yaglo-icon-contao":"contao","yaglo-icon-cotton-bureau":"cotton-bureau","yaglo-icon-cpanel":"cpanel","yaglo-icon-creative-commons-by":"creative-commons-by","yaglo-icon-creative-commons-nc-eu":"creative-commons-nc-eu","yaglo-icon-creative-commons-nc-jp":"creative-commons-nc-jp","yaglo-icon-creative-commons-nc":"creative-commons-nc","yaglo-icon-creative-commons-nd":"creative-commons-nd","yaglo-icon-creative-commons-pd-alt":"creative-commons-pd-alt","yaglo-icon-creative-commons-pd":"creative-commons-pd","yaglo-icon-creative-commons-remix":"creative-commons-remix","yaglo-icon-creative-commons-sa":"creative-commons-sa","yaglo-icon-creative-commons-sampling-plus":"creative-commons-sampling-plus","yaglo-icon-creative-commons-sampling":"creative-commons-sampling","yaglo-icon-creative-commons-share":"creative-commons-share","yaglo-icon-creative-commons-zero":"creative-commons-zero","yaglo-icon-creative-commons":"creative-commons","yaglo-icon-critical-role":"critical-role","yaglo-icon-css3-alt":"css3-alt","yaglo-icon-css3":"css3","yaglo-icon-cuttlefish":"cuttlefish","yaglo-icon-d-and-d-beyond":"d-and-d-beyond","yaglo-icon-d-and-d":"d-and-d","yaglo-icon-dailymotion":"dailymotion","yaglo-icon-dashcube":"dashcube","yaglo-icon-deezer":"deezer","yaglo-icon-delicious":"delicious","yaglo-icon-deploydog":"deploydog","yaglo-icon-deskpro":"deskpro","yaglo-icon-dev":"dev","yaglo-icon-deviantart":"deviantart","yaglo-icon-dhl":"dhl","yaglo-icon-diaspora":"diaspora","yaglo-icon-digg":"digg","yaglo-icon-digital-ocean":"digital-ocean","yaglo-icon-discord":"discord","yaglo-icon-discourse":"discourse","yaglo-icon-dochub":"dochub","yaglo-icon-docker":"docker","yaglo-icon-draft2digital":"draft2digital","yaglo-icon-dribbble-square":"dribbble-square","yaglo-icon-dribbble":"dribbble","yaglo-icon-dropbox":"dropbox","yaglo-icon-drupal":"drupal","yaglo-icon-dyalog":"dyalog","yaglo-icon-earlybirds":"earlybirds","yaglo-icon-ebay":"ebay","yaglo-icon-edge-legacy":"edge-legacy","yaglo-icon-edge":"edge","yaglo-icon-elementor":"elementor","yaglo-icon-ello":"ello","yaglo-icon-ember":"ember","yaglo-icon-empire":"empire","yaglo-icon-envira":"envira","yaglo-icon-erlang":"erlang","yaglo-icon-ethereum":"ethereum","yaglo-icon-etsy":"etsy","yaglo-icon-evernote":"evernote","yaglo-icon-expeditedssl":"expeditedssl","yaglo-icon-facebook-f":"facebook-f","yaglo-icon-facebook-messenger":"facebook-messenger","yaglo-icon-facebook-square":"facebook-square","yaglo-icon-facebook":"facebook","yaglo-icon-fantasy-flight-games":"fantasy-flight-games","yaglo-icon-fedex":"fedex","yaglo-icon-fedora":"fedora","yaglo-icon-figma":"figma","yaglo-icon-firefox-browser":"firefox-browser","yaglo-icon-firefox":"firefox","yaglo-icon-first-order-alt":"first-order-alt","yaglo-icon-first-order":"first-order","yaglo-icon-firstdraft":"firstdraft","yaglo-icon-flickr":"flickr","yaglo-icon-flipboard":"flipboard","yaglo-icon-fly":"fly","yaglo-icon-font-awesome":"font-awesome","yaglo-icon-fonticons-fi":"fonticons-fi","yaglo-icon-fonticons":"fonticons","yaglo-icon-fort-awesome-alt":"fort-awesome-alt","yaglo-icon-fort-awesome":"fort-awesome","yaglo-icon-forumbee":"forumbee","yaglo-icon-foursquare":"foursquare","yaglo-icon-free-code-camp":"free-code-camp","yaglo-icon-freebsd":"freebsd","yaglo-icon-fulcrum":"fulcrum","yaglo-icon-galactic-republic":"galactic-republic","yaglo-icon-galactic-senate":"galactic-senate","yaglo-icon-get-pocket":"get-pocket","yaglo-icon-gg-circle":"gg-circle","yaglo-icon-gg":"gg","yaglo-icon-git-alt":"git-alt","yaglo-icon-git-square":"git-square","yaglo-icon-git":"git","yaglo-icon-github-alt":"github-alt","yaglo-icon-github-square":"github-square","yaglo-icon-github":"github","yaglo-icon-gitkraken":"gitkraken","yaglo-icon-gitlab":"gitlab","yaglo-icon-gitter":"gitter","yaglo-icon-glide-g":"glide-g","yaglo-icon-glide":"glide","yaglo-icon-gofore":"gofore","yaglo-icon-goodreads-g":"goodreads-g","yaglo-icon-goodreads":"goodreads","yaglo-icon-google-drive":"google-drive","yaglo-icon-google-pay":"google-pay","yaglo-icon-google-play":"google-play","yaglo-icon-google-plus-g":"google-plus-g","yaglo-icon-google-plus-square":"google-plus-square","yaglo-icon-google-plus":"google-plus","yaglo-icon-google-wallet":"google-wallet","yaglo-icon-google":"google","yaglo-icon-gratipay":"gratipay","yaglo-icon-grav":"grav","yaglo-icon-gripfire":"gripfire","yaglo-icon-grunt":"grunt","yaglo-icon-guilded":"guilded","yaglo-icon-gulp":"gulp","yaglo-icon-hacker-news-square":"hacker-news-square","yaglo-icon-hacker-news":"hacker-news","yaglo-icon-hackerrank":"hackerrank","yaglo-icon-hips":"hips","yaglo-icon-hire-a-helper":"hire-a-helper","yaglo-icon-hive":"hive","yaglo-icon-hooli":"hooli","yaglo-icon-hornbill":"hornbill","yaglo-icon-hotjar":"hotjar","yaglo-icon-houzz":"houzz","yaglo-icon-html5":"html5","yaglo-icon-hubspot":"hubspot","yaglo-icon-ideal":"ideal","yaglo-icon-imdb":"imdb","yaglo-icon-innosoft":"innosoft","yaglo-icon-instagram-square":"instagram-square","yaglo-icon-instagram":"instagram","yaglo-icon-instalod":"instalod","yaglo-icon-intercom":"intercom","yaglo-icon-internet-explorer":"internet-explorer","yaglo-icon-invision":"invision","yaglo-icon-ioxhost":"ioxhost","yaglo-icon-itch-io":"itch-io","yaglo-icon-itunes-note":"itunes-note","yaglo-icon-itunes":"itunes","yaglo-icon-java":"java","yaglo-icon-jedi-order":"jedi-order","yaglo-icon-jenkins":"jenkins","yaglo-icon-jira":"jira","yaglo-icon-joget":"joget","yaglo-icon-joomla":"joomla","yaglo-icon-js-square":"js-square","yaglo-icon-js":"js","yaglo-icon-jsfiddle":"jsfiddle","yaglo-icon-kaggle":"kaggle","yaglo-icon-keybase":"keybase","yaglo-icon-keycdn":"keycdn","yaglo-icon-kickstarter-k":"kickstarter-k","yaglo-icon-kickstarter":"kickstarter","yaglo-icon-korvue":"korvue","yaglo-icon-laravel":"laravel","yaglo-icon-lastfm-square":"lastfm-square","yaglo-icon-lastfm":"lastfm","yaglo-icon-leanpub":"leanpub","yaglo-icon-less":"less","yaglo-icon-line":"line","yaglo-icon-linkedin-in":"linkedin-in","yaglo-icon-linkedin":"linkedin","yaglo-icon-linode":"linode","yaglo-icon-linux":"linux","yaglo-icon-lyft":"lyft","yaglo-icon-magento":"magento","yaglo-icon-mailchimp":"mailchimp","yaglo-icon-mandalorian":"mandalorian","yaglo-icon-markdown":"markdown","yaglo-icon-mastodon":"mastodon","yaglo-icon-maxcdn":"maxcdn","yaglo-icon-mdb":"mdb","yaglo-icon-medapps":"medapps","yaglo-icon-medium":"medium","yaglo-icon-medrt":"medrt","yaglo-icon-meetup":"meetup","yaglo-icon-megaport":"megaport","yaglo-icon-mendeley":"mendeley","yaglo-icon-microblog":"microblog","yaglo-icon-microsoft":"microsoft","yaglo-icon-mix":"mix","yaglo-icon-mixcloud":"mixcloud","yaglo-icon-mixer":"mixer","yaglo-icon-mizuni":"mizuni","yaglo-icon-modx":"modx","yaglo-icon-monero":"monero","yaglo-icon-napster":"napster","yaglo-icon-neos":"neos","yaglo-icon-nimblr":"nimblr","yaglo-icon-node-js":"node-js","yaglo-icon-node":"node","yaglo-icon-npm":"npm","yaglo-icon-ns8":"ns8","yaglo-icon-nutritionix":"nutritionix","yaglo-icon-octopus-deploy":"octopus-deploy","yaglo-icon-odnoklassniki-square":"odnoklassniki-square","yaglo-icon-odnoklassniki":"odnoklassniki","yaglo-icon-old-republic":"old-republic","yaglo-icon-opencart":"opencart","yaglo-icon-openid":"openid","yaglo-icon-opera":"opera","yaglo-icon-optin-monster":"optin-monster","yaglo-icon-orcid":"orcid","yaglo-icon-osi":"osi","yaglo-icon-page4":"page4","yaglo-icon-pagelines":"pagelines","yaglo-icon-palfed":"palfed","yaglo-icon-patreon":"patreon","yaglo-icon-paypal":"paypal","yaglo-icon-penny-arcade":"penny-arcade","yaglo-icon-perbyte":"perbyte","yaglo-icon-periscope":"periscope","yaglo-icon-phabricator":"phabricator","yaglo-icon-phoenix-framework":"phoenix-framework","yaglo-icon-phoenix-squadron":"phoenix-squadron","yaglo-icon-php":"php","yaglo-icon-pied-piper-alt":"pied-piper-alt","yaglo-icon-pied-piper-hat":"pied-piper-hat","yaglo-icon-pied-piper-pp":"pied-piper-pp","yaglo-icon-pied-piper-square":"pied-piper-square","yaglo-icon-pied-piper":"pied-piper","yaglo-icon-pinterest-p":"pinterest-p","yaglo-icon-pinterest-square":"pinterest-square","yaglo-icon-pinterest":"pinterest","yaglo-icon-playstation":"playstation","yaglo-icon-product-hunt":"product-hunt","yaglo-icon-pushed":"pushed","yaglo-icon-python":"python","yaglo-icon-qq":"qq","yaglo-icon-quinscape":"quinscape","yaglo-icon-quora":"quora","yaglo-icon-r-project":"r-project","yaglo-icon-raspberry-pi":"raspberry-pi","yaglo-icon-ravelry":"ravelry","yaglo-icon-react":"react","yaglo-icon-reacteurope":"reacteurope","yaglo-icon-readme":"readme","yaglo-icon-rebel":"rebel","yaglo-icon-red-river":"red-river","yaglo-icon-reddit-alien":"reddit-alien","yaglo-icon-reddit-square":"reddit-square","yaglo-icon-reddit":"reddit","yaglo-icon-redhat":"redhat","yaglo-icon-renren":"renren","yaglo-icon-replyd":"replyd","yaglo-icon-researchgate":"researchgate","yaglo-icon-resolving":"resolving","yaglo-icon-rev":"rev","yaglo-icon-rocketchat":"rocketchat","yaglo-icon-rockrms":"rockrms","yaglo-icon-rust":"rust","yaglo-icon-safari":"safari","yaglo-icon-salesforce":"salesforce","yaglo-icon-sass":"sass","yaglo-icon-schlix":"schlix","yaglo-icon-scribd":"scribd","yaglo-icon-searchengin":"searchengin","yaglo-icon-sellcast":"sellcast","yaglo-icon-sellsy":"sellsy","yaglo-icon-servicestack":"servicestack","yaglo-icon-shirtsinbulk":"shirtsinbulk","yaglo-icon-shopify":"shopify","yaglo-icon-shopware":"shopware","yaglo-icon-simplybuilt":"simplybuilt","yaglo-icon-sistrix":"sistrix","yaglo-icon-sith":"sith","yaglo-icon-sketch":"sketch","yaglo-icon-skyatlas":"skyatlas","yaglo-icon-skype":"skype","yaglo-icon-slack":"slack","yaglo-icon-slideshare":"slideshare","yaglo-icon-snapchat-square":"snapchat-square","yaglo-icon-snapchat":"snapchat","yaglo-icon-soundcloud":"soundcloud","yaglo-icon-sourcetree":"sourcetree","yaglo-icon-speakap":"speakap","yaglo-icon-speaker-deck":"speaker-deck","yaglo-icon-spotify":"spotify","yaglo-icon-square-font-awesome-stroke":"square-font-awesome-stroke","yaglo-icon-square-font-awesome":"square-font-awesome","yaglo-icon-squarespace":"squarespace","yaglo-icon-stack-exchange":"stack-exchange","yaglo-icon-stack-overflow":"stack-overflow","yaglo-icon-stackpath":"stackpath","yaglo-icon-staylinked":"staylinked","yaglo-icon-steam-square":"steam-square","yaglo-icon-steam-symbol":"steam-symbol","yaglo-icon-steam":"steam","yaglo-icon-sticker-mule":"sticker-mule","yaglo-icon-strava":"strava","yaglo-icon-stripe-s":"stripe-s","yaglo-icon-stripe":"stripe","yaglo-icon-studiovinari":"studiovinari","yaglo-icon-stumbleupon-circle":"stumbleupon-circle","yaglo-icon-stumbleupon":"stumbleupon","yaglo-icon-superpowers":"superpowers","yaglo-icon-supple":"supple","yaglo-icon-suse":"suse","yaglo-icon-swift":"swift","yaglo-icon-symfony":"symfony","yaglo-icon-teamspeak":"teamspeak","yaglo-icon-telegram":"telegram","yaglo-icon-tencent-weibo":"tencent-weibo","yaglo-icon-the-red-yeti":"the-red-yeti","yaglo-icon-themeco":"themeco","yaglo-icon-themeisle":"themeisle","yaglo-icon-think-peaks":"think-peaks","yaglo-icon-tiktok":"tiktok","yaglo-icon-trade-federation":"trade-federation","yaglo-icon-trello":"trello","yaglo-icon-tripadvisor":"tripadvisor","yaglo-icon-tumblr-square":"tumblr-square","yaglo-icon-tumblr":"tumblr","yaglo-icon-twitch":"twitch","yaglo-icon-twitter-square":"twitter-square","yaglo-icon-twitter":"twitter","yaglo-icon-typo3":"typo3","yaglo-icon-uber":"uber","yaglo-icon-ubuntu":"ubuntu","yaglo-icon-uikit":"uikit","yaglo-icon-umbraco":"umbraco","yaglo-icon-uncharted":"uncharted","yaglo-icon-uniregistry":"uniregistry","yaglo-icon-unity":"unity","yaglo-icon-unsplash":"unsplash","yaglo-icon-untappd":"untappd","yaglo-icon-ups":"ups","yaglo-icon-usb":"usb","yaglo-icon-usps":"usps","yaglo-icon-ussunnah":"ussunnah","yaglo-icon-vaadin":"vaadin","yaglo-icon-viacoin":"viacoin","yaglo-icon-viadeo-square":"viadeo-square","yaglo-icon-viadeo":"viadeo","yaglo-icon-viber":"viber","yaglo-icon-vimeo-square":"vimeo-square","yaglo-icon-vimeo-v":"vimeo-v","yaglo-icon-vimeo":"vimeo","yaglo-icon-vine":"vine","yaglo-icon-vk":"vk","yaglo-icon-vnv":"vnv","yaglo-icon-vuejs":"vuejs","yaglo-icon-watchman-monitoring":"watchman-monitoring","yaglo-icon-waze":"waze","yaglo-icon-weebly":"weebly","yaglo-icon-weibo":"weibo","yaglo-icon-weixin":"weixin","yaglo-icon-whatsapp-square":"whatsapp-square","yaglo-icon-whatsapp":"whatsapp","yaglo-icon-whmcs":"whmcs","yaglo-icon-wikipedia-w":"wikipedia-w","yaglo-icon-windows":"windows","yaglo-icon-wix":"wix","yaglo-icon-wizards-of-the-coast":"wizards-of-the-coast","yaglo-icon-wodu":"wodu","yaglo-icon-wolf-pack-battalion":"wolf-pack-battalion","yaglo-icon-wordpress-simple":"wordpress-simple","yaglo-icon-wordpress":"wordpress","yaglo-icon-wpbeginner":"wpbeginner","yaglo-icon-wpexplorer":"wpexplorer","yaglo-icon-wpforms":"wpforms","yaglo-icon-wpressr":"wpressr","yaglo-icon-xbox":"xbox","yaglo-icon-xing-square":"xing-square","yaglo-icon-xing":"xing","yaglo-icon-y-combinator":"y-combinator","yaglo-icon-yahoo":"yahoo","yaglo-icon-yammer":"yammer","yaglo-icon-yandex-international":"yandex-international","yaglo-icon-yandex":"yandex","yaglo-icon-yarn":"yarn","yaglo-icon-yelp":"yelp","yaglo-icon-yoast":"yoast","yaglo-icon-youtube-square":"youtube-square","yaglo-icon-youtube":"youtube","yaglo-icon-zhihu":"zhihu"}', true );
			$icons     = $manager->get_control( 'icon' )->get_settings( 'options' );
			$new_icons = array_merge(
				$new_icons,
				$icons
			);
			// Then we set a new list of icons as the options of the icon control
			$manager->get_control( 'icon' )->set_settings( 'options', $new_icons ); 
        }

        public function add_icons_native($tabs) {
            global $yaglo_version;
            $tabs['pavo-custom'] = [
                'name'          => 'yaglo-icon',
                'label'         => esc_html__('Yaglo Icon', 'yaglo'),
                'prefix'        => 'yaglo-icon-',
                'displayPrefix' => 'yaglo-icon-',
                'labelIcon'     => 'fab fa-font-awesome-alt',
                'ver'           => $yaglo_version,
                'fetchJson'     => get_theme_file_uri('/inc/elementor/icons.json'),
                'native'        => true,
            ];

            return $tabs;
        }
    }

endif;

return new Yaglo_Elementor();
