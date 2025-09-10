<?php

namespace Yaglo;

use Yaglo\Yaglo_Custom_post_type;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Class Yaglo_Custom_Post_Type_Classes
 */
class Yaglo_Custom_Post_Type_Classes extends Yaglo_Custom_post_type {

    static $instance;

    public static function getInstance() {
        if (!isset(self::$instance) && !(self::$instance instanceof Yaglo_Custom_Post_Type_Classes)) {
            self::$instance = new Yaglo_Custom_Post_Type_Classes();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->posttype       = 'yaglo_class';
        $this->options        = array(
            'slug'          => 'classes',
            'singular_name' => 'Class',
            'plural_name'   => 'Classes',
            'slug_cat'      => 'class-cat',
            'layout'        => '',
        );
        $this->args['layout'] = isset($this->args['layout']) ? $this->args['layout'] : $this->options['layout'];
        parent::__construct();

        add_action('admin_init', array($this, 'register_class_settings'));
        add_filter('yaglo_posttype_sanitize_settings', array($this, 'yaglo_posttype_sanitize_settings_class'));
    }

    public function create_meta_box() {
        $cmb2 = new_cmb2_box(array(
            'id'           => 'yaglo_class_setting',
            'title'        => __('Event Information', 'yaglo'),
            'object_types' => array($this->posttype), // Post type
            'context'      => 'normal',
            'priority'     => 'high',
            'show_names'   => true, // Show field names on the left
        ));

        $cmb2->add_field(array(
            'name'             => __('Instructor', 'yaglo'),
            'id'               => 'yaglo_class_instructor',
            'type'             => 'select',
            'show_option_none' => true,
            'attributes'       => array(
                'required' => 'required',
            ),
            'options'          => Yaglo_Custom_Post_Type_Instructor::getInstance()->getAllInstructor(),
        ));

        $cmb2->add_field(array(
            'name'       => __('Price', 'yaglo'),
            'id'         => 'yaglo_class_price',
            'type'       => 'text',
            'attributes' => array(
                'required' => 'required',
            ),
        ));

        $cmb2->add_field(array(
            'name'       => __('Lessons', 'yaglo'),
            'id'         => 'yaglo_class_lessons',
            'type'       => 'text',
            'attributes' => array(
                'required' => 'required',
            ),
        ));
        $cmb2->add_field(array(
            'name'       => __('Students', 'yaglo'),
            'id'         => 'yaglo_class_students',
            'type'       => 'text',
            'attributes' => array(
                'required' => 'required',
            ),
        ));
        $cmb2->add_field(array(
            'name'       => __('Time', 'yaglo'),
            'id'         => 'yaglo_class_time',
            'type'       => 'text',
            'attributes' => array(
                'required' => 'required',
            ),
        ));

        $group_field_id = $cmb2->add_field(array(
            'id'      => 'yaglo_class_repeat_group',
            'type'    => 'group',
            'options' => array(
                'group_title'   => __('Class info {#}', 'yaglo'),
                // since version 1.1.4, {#} gets replaced by row number
                'add_button'    => __('Add another info', 'yaglo'),
                'remove_button' => __('Remove class info', 'yaglo'),
                'sortable'      => true,
            ),
        ));

        $cmb2->add_group_field($group_field_id, array(
            'name' => __('Title', 'yaglo'),
            'id'   => 'title',
            'type' => 'text',
        ));

        $cmb2->add_group_field($group_field_id, array(
            'name' => __('Description', 'yaglo'),
            'id'   => 'description',
            'type' => 'textarea_small',
        ));
        apply_filters('yaglo_metabox_class_fields', $cmb2);
    }

    public function register_class_settings() {

        add_settings_field(
            'layout',
            'Layout',
            array($this, 'layout_field_callback'),
            $this->settings_key,
            $this->posttype . '_settings_section'
        );
    }

    public function yaglo_posttype_sanitize_settings_class($sanitized) {
        if (isset($sanitized['layout'])) {
            $sanitized['layout'] = sanitize_title($sanitized['layout']);
        }
        return $sanitized;
    }

    public function layout_field_callback() {
        ?>

        <select id="<?php echo $this->settings_key . '-layout' ?>" name="<?php echo $this->settings_key . '[layout]' ?>" class="default">
            <option value="" <?php echo selected("", $this->args['layout']) ?>><?php echo esc_html('Grid v1') ?></option>
            <option value="grid_v2" <?php echo selected("grid_v2", $this->args['layout']) ?>><?php echo esc_html('Grid v2') ?></option>
            <option value="list" <?php echo selected("list", $this->args['layout']) ?>><?php echo esc_html('List') ?></option>
        </select>
        <?php
    }

    /**
     * @return $name
     */
    public function set_sidebar($name) {

        if (is_singular($this->posttype) || is_post_type_archive($this->posttype) || is_tax($this->posttype . '_cat')) {
            $name = '';

        } elseif (is_post_type_archive($this->posttype) || is_tax($this->posttype . '_cat')) {
            $name = '';

        }

        return $name;
    }

    public function body_classes($classes) {
        if (is_singular($this->posttype) || is_post_type_archive($this->posttype) || is_tax($this->posttype . '_cat')) {
            $classes   = array_diff($classes, array(
                'yaglo-full-width-content',
                'yaglo-sidebar-none',
                'yaglo-sidebar-left',
                'yaglo-sidebar-right'
            ));
            $classes[] = 'yaglo-full-width-content';
        }
        return $classes;

    }


}// end class

Yaglo_Custom_Post_Type_Classes::getInstance();
