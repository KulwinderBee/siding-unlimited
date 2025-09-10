<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;

class Yaglo_Elementor_Info_Canvas extends Elementor\Widget_Base {

    public function get_name() {
        return 'yaglo-info-canvas';
    }

    public function get_title() {
        return esc_html__('Yaglo Info Canvas', 'yaglo');
    }

    public function get_icon() {
        return 'eicon-nav-menu';
    }

    public function get_categories() {
        return ['yaglo-addons'];
    }

    public function get_info() {
        global $post;

        $options[''] = esc_html__('Select Info', 'yaglo');
        if (!yaglo_is_elementor_activated()) {
            return;
        }
        $args = array(
            'post_type'      => 'elementor_library',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            's'              => 'Info',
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

    protected function register_controls() {
        $this->start_controls_section(
            'info_sesion_content',
            [
                'label' => esc_html__('Content', 'yaglo'),
            ]
        );

        $this->add_control(
            'info',
            [
                'label'   => esc_html__('Info Page', 'yaglo'),
                'type'    => Controls_Manager::SELECT,
                'options' => $this->get_info(),
                'description' => esc_html__('The templates for Info Page will utilize the elementor library with the prefix name of "Info"', 'yaglo'),
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label'   => esc_html__('Alignment', 'yaglo'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left'  => [
                        'title' => esc_html__('Left', 'yaglo'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'yaglo'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'right',
            ]
        );

        $this->add_responsive_control(
            'info_spacing',
            [
                'label'      => esc_html__('Spacing', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors'  => [
                    'body .yaglo-canvas-info' => '--e-global-info-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'info_index',
            [
                'label'      => esc_html__('Z-index', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'default'        => [
                    'size' => '99999',
                ],
                'range'      => [
                    'px' => [
                        'min' => 9999,
                        'max' => 99999,
                    ],
                ],
                'selectors'  => [
                    'body' => '--e-global-info-z-index: {{SIZE}}; ',
                    'body .yaglo-canvas-info' => 'z-index: var(--e-global-info-z-index);',
                ],
            ]
        );

        $this->add_responsive_control(
            'info_width',
            [
                'label'      => esc_html__('Width', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 300,
                        'max' => 600,
                    ],
                ],
                'selectors'  => [
                    'body .yaglo-canvas-info' => '--e-global-info-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'icon_info_style',
            [
                'label' => esc_html__('Icon', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('color_tabs');

        $this->start_controls_tab('colors_normal',
            [
                'label' => esc_html__('Normal', 'yaglo'),
            ]
        );

        $this->add_control(
            'info_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .kitcho-info-button .yaglo-icon > span' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'layout_style',
            [
                'label'        => esc_html__('Layout Style', 'yaglo'),
                'type'         => Controls_Manager::SELECT,
                'options'      => [
                    'layout-1' => esc_html__('Layout 1', 'yaglo'),
                    'layout-2' => esc_html__('Layout 2', 'yaglo'),
                ],
                'default'      => 'layout-1',
                'prefix_class' => 'yaglo-info-canvas-',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'colors_hover',
            [
                'label' => esc_html__('Hover', 'yaglo'),
            ]
        );

        $this->add_control(
            '_menu_color_hover',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .kitcho-info-button:hover .yaglo-icon > span' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

    }

    public function render_info() {
        $settings     = $this->get_settings_for_display();
        $slug         = $settings['info'];
        $queried_post = get_page_by_path($slug, OBJECT, 'elementor_library');
        ?>
        <div class="yaglo-canvas-info yaglo-canvas-info-<?php echo esc_attr($settings['align']) ?>">
            <a href="#" class="yaglo-canvas-info-close"><i class="yaglo-icon-times"></i></a>
            <?php if (isset($queried_post->ID)) {
                echo Elementor\Plugin::instance()->frontend->get_builder_content($queried_post->ID);
            } else {
                echo '<p>' . esc_html__('No Content', 'yaglo') . '</p>';
            }
            ?>
        </div>

        <div class="yaglo-info-overlay"></div>
        <?php
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slug     = $settings['info'];
        add_action('wp_footer', array($this, 'render_info'));

        $this->add_render_attribute('wrapper', 'class', 'elementor-canvas-info-wrapper');

        ?>
        <div <?php $this->print_render_attribute_string('wrapper'); ?>>
            <a href="#" class="yaglo-info-button">
                <div class="yaglo-icon">
                    <span class="icon-1"></span>
                    <span class="icon-2"></span>
<!--                    <span class="icon-3"></span>-->
                </div>
                <span class="content"><?php echo esc_html__('Menu', 'yaglo'); ?></span>
            </a>
        </div>
        <?php
    }
}

$widgets_manager->register(new Yaglo_Elementor_Info_Canvas());
