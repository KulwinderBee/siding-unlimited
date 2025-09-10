<?php

namespace Yaglo;

use Yaglo\Yaglo_Custom_post_type;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Class Yaglo_Custom_Post_Type_Setting
 */
class Yaglo_Custom_Post_Type_Setting extends Yaglo_Custom_Post_Type {

    static $instance;

    public static function getInstance() {
        if (!isset(self::$instance) && !(self::$instance instanceof Yaglo_Custom_Post_Type_Setting)) {
            self::$instance = new Yaglo_Custom_Post_Type_Setting();
        }
        return self::$instance;
    }

    public function __construct() {
        parent::__construct();
        $this->setup();
    }

    public function getPosttypes() {
        return self::$posttypes;
    }

    public function setup() {
        $theme_support = array();
        foreach (self::$posttypes as $key => $posttype) {
            $theme_support[] = str_replace('yaglo_', '', $key);
        }
        add_theme_support('custom-post-types', $theme_support);
    }
}

Yaglo_Custom_Post_Type_Setting::getInstance();