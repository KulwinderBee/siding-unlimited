<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Yaglo\Elementor\Yaglo_Base_Widgets;
use Elementor\Controls_Manager;
use Elementor\Repeater;


/**
 * Class OSF_Elementor_Blog
 */
class Yaglo_Elementor_Classes extends Yaglo_Base_Widgets {

    public function get_name() {
        return 'yaglo-classes';
    }

    public function get_title() {
        return esc_html__('Classes', 'yaglo');
    }

    /**
     * Get widget icon.
     *
     * Retrieve testimonial widget icon.
     *
     * @return string Widget icon.
     * @since  1.0.0
     * @access public
     *
     */
    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return array('yaglo-addons');
    }

    public function get_script_depends() {
        return ['yaglo-elementor-classes'];
    }

    public function get_style_depends() {
        return [ 'e-swiper' ];
    }

    protected function get_post_classes() {
        $params  = array(
            'posts_per_page' => -1,
            'post_type'      => [
                'yaglo_class',
            ],
        );
        $query   = new WP_Query($params);
        $options = array();
        while ($query->have_posts()): $query->the_post();
            $options[get_the_ID()] = get_the_title();
        endwhile;

        return $options;
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_query',
            [
                'label' => esc_html__('Classes', 'yaglo'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'classes_type',
            [
                'label'   => esc_html__('Classes Query', 'yaglo'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'ranrom',
                'options' => [
                    'ranrom' => esc_html__('Random', 'yaglo'),
                    'name'   => esc_html__('Name', 'yaglo')
                ],
            ]
        );

        $this->add_control(
            'classes',
            [
                'label'     => esc_html__('Show Classes', 'yaglo'),
                'type'      => \Elementor\Controls_Manager::SELECT2,
                'multiple'  => true,
                'options'   => $this->get_post_classes(),
                'condition' => [
                    'classes_type' => 'name'
                ]
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label'     => esc_html__('Posts Per Page', 'yaglo'),
                'type'      => Controls_Manager::NUMBER,
                'default'   => 6,
                'condition' => [
                    'classes_type' => 'ranrom'
                ]
            ]
        );

        $this->add_control(
            'categories',
            [
                'label'    => __('Include Categories', 'yaglo'),
                'type'     => Controls_Manager::SELECT2,
                'options'  => $this->get_classes_categories(),
                'multiple' => true,
            ]
        );

        $this->add_control(
            'classes_style',
            [
                'label'   => esc_html__('Style', 'yaglo'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    ''        => esc_html__('Default', 'yaglo'),
                    'grid_v2' => esc_html__('Style 1', 'yaglo'),
                    'list' => esc_html__('Style 2', 'yaglo'),
                ],
                'default' => ''
            ]
        );

        $this->end_controls_section();
        $this->get_control_style_column(['selectors'=>'.classes-inner']);

        // Carousel options
        $this->get_controls_column();
        $this->get_control_carousel();
    }

    public static function get_query_args($settings) {
        $query_args = [
            'post_type'           => 'yaglo_class',
            'ignore_sticky_posts' => 1,
            'post_status'         => 'publish', // Hide drafts/private posts for admins
        ];

        if (isset($settings['classes']) && !empty($settings['classes']) && $settings['classes_type'] == 'name') {
            $query_args['post__in']       = $settings['classes'];
            $query_args['posts_per_page'] = -1;
        } else {
            $query_args['posts_per_page'] = $settings['posts_per_page'];
        }


        if (!empty($settings['categories'])) {
            $query_args['tax_query'] = [
                [
                    'taxonomy' => 'yaglo_class_cat',
                    'field'    => 'slug',
                    'terms'    => $settings['categories'],
                ]
            ];
        }

        if (is_front_page()) {
            $query_args['paged'] = (get_query_var('page')) ? get_query_var('page') : 1;
        } else {
            $query_args['paged'] = (get_query_var('paged')) ? get_query_var('paged') : 1;
        }

        return $query_args;
    }

    public function query_posts() {
        $query_args = $this->get_query_args($this->get_settings());
        return new WP_Query($query_args);
    }

    protected function get_classes_categories() {
        $categories = get_terms(array(
                'taxonomy'   => 'yaglo_class_cat',
                'hide_empty' => false,
            )
        );

        $results = array();
        if (!is_wp_error($categories) && !empty($categories)) {
            foreach ($categories as $category) {
                $results[$category->slug] = $category->name;
            }
        }
        return $results;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $query    = $this->query_posts();
        if (!$query->found_posts) {
            return;
        }

        $this->add_render_attribute('wrapper', 'class', 'elementor-classesr-wrapper');
        $this->add_render_attribute('item', 'class', 'elementor-item-classes item-inner');
        $this->get_data_elementor_columns();
        ?>
        <div <?php $this->print_render_attribute_string('wrapper'); ?>>
            <div <?php $this->print_render_attribute_string('container'); ?>>
                <div <?php $this->print_render_attribute_string('inner'); ?>>
                    <?php
                    $style = $settings['classes_style'];
                    while ($query->have_posts()) {
                        $query->the_post(); ?>
                        <div <?php $this->print_render_attribute_string('item'); ?>>
                            <?php
                            get_template_part('/template-parts/classes/content', $style);
//                            if ($style == '') {
//                                get_template_part('/template-parts/classes/content', $style);
//                            } else {
//                                get_template_part('/template-parts/classes/' . $style);
//                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <?php $this->get_swiper_navigation($query->post_count); ?>
        </div>
        <?php
        wp_reset_postdata();
    }
}

$widgets_manager->register(new Yaglo_Elementor_Classes());