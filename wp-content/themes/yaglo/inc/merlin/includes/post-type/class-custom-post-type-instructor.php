<?php

namespace Yaglo;


use Yaglo\Yaglo_Custom_post_type;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Class Yaglo_Custom_Post_Type_Instructor
 */
class Yaglo_Custom_Post_Type_Instructor extends Yaglo_Custom_post_type {

    static $instance;

    public static function getInstance() {
        if (!isset(self::$instance) && !(self::$instance instanceof Yaglo_Custom_Post_Type_Instructor)) {
            self::$instance = new Yaglo_Custom_Post_Type_Instructor();
        }
        return self::$instance;
    }


    public function __construct() {
        $this->posttype = 'yaglo_instructor';
        $this->options  = array(
            'slug'          => 'instructors',
            'singular_name' => 'Instructor',
            'plural_name'   => 'Instructors',
            'slug_cat'      => 'instructor-cat',
        );
        parent::__construct();
        add_action('cmb2_admin_init', array($this, 'create_meta_box'));

    }

    public function create_meta_box() {

        $cmb2 = new_cmb2_box(array(
            'id'           => 'yaglo_instructor',
            'title'        => __('Event Information', 'yaglo'),
            'object_types' => array($this->posttype), // Post type
            'context'      => 'normal',
            'priority'     => 'high',
            'show_names'   => true, // Show field names on the left
        ));

        $cmb2->add_field(array(
            'name'       => __('Experience', 'yaglo'),
            'id'         => 'instructor_experience',
            'type'       => 'text',
            'attributes' => array(
                'required' => 'required',
            ),
            'column'     => array(
                'position' => 2,
            ),
        ));
        $group_field_id = $cmb2->add_field( array(
            'id'          => 'instructor_repeat_social',
            'type'        => 'group',
            'description' => __( 'Generates reusable form entries', 'yaglo' ),
            // 'repeatable'  => false, // use false if you want non-repeatable group
            'options'     => array(
                'group_title'       => __( 'Entry {#}', 'yaglo' ), // since version 1.1.4, {#} gets replaced by row number
                'add_button'        => __( 'Add Another Entry', 'yaglo' ),
                'remove_button'     => __( 'Remove Entry', 'yaglo' ),
                'sortable'          => true,
                // 'closed'         => true, // true to have the groups closed by default
                // 'remove_confirm' => esc_html__( 'Are you sure you want to remove?', 'cmb2' ), // Performs confirmation before removing group.
            ),
        ) );
        $cmb2->add_group_field( $group_field_id, array(
            'name' => 'Link',
            'id'   => 'social_link',
            'type' => 'text_url',
            // 'repeatable' => true, // Repeatable fields are supported w/in repeatable groups (for most types)
        ) );

        apply_filters('yaglo_metabox_instructor_fields', $cmb2);
    }


    public function getAllInstructor() {

        $results = array();
        $params = array(
            'posts_per_page' => -1,
            'order' => 'DESC',
            'post_type'      => [
                $this->posttype,
            ],
            //                'post__not_in'   => [$mainid]
        );

        $query  = new \WP_Query($params);
        while ($query->have_posts()) : $query->the_post();
            $results[get_the_ID()] = '#' . get_the_ID() . ' - ' . get_the_title() . ' (' . yaglo_get_post_meta(get_the_ID(), 'instructor_experience') . ')';
        endwhile;

        return $results;
    }
}// end class
Yaglo_Custom_Post_Type_Instructor::getInstance();