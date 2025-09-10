<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Icons_Manager;
use Yaglo\Elementor\Yaglo_Base_Widgets;


class Yaglo_Elementor_Process_Carousel extends Yaglo_Base_Widgets {

    /**
     * Get widget name.
     *
     * Retrieve testimonial widget name.
     *
     * @return string Widget name.
     * @since  1.0.0
     * @access public
     *
     */
    public function get_name() {
        return 'yaglo-process-carousel';
    }

    /**
     * Get widget title.
     *
     * Retrieve testimonial widget title.
     *
     * @return string Widget title.
     * @since  1.0.0
     * @access public
     *
     */
    public function get_title() {
        return esc_html__('Yaglo Process Carousel', 'yaglo');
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
        return 'eicon-testimonial';
    }

    public function get_script_depends() {
        return ['yaglo-elementor-process-carousel'];
    }

    public function get_categories() {
        return array('yaglo-addons');
    }

    public function get_style_depends() {
        return [ 'e-swiper' ];
    }

    /**
     * Register testimonial widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since  1.0.0
     * @access protected
     */
    protected function register_controls($args = []) {
        $this->start_controls_section(
            'section_process',
            [
                'label' => esc_html__('Process', 'yaglo'),

            ]
        );
        $default_args = [
            'section_condition' => [],
            'button_default_text' => esc_html__( 'Click here', 'yaglo' ),
            'text_control_label' => esc_html__( 'Text', 'yaglo' ),
            'alignment_control_prefix_class' => 'elementor%s-align-',
            'alignment_default' => '',
            'icon_exclude_inline_options' => [],
        ];
        $args = wp_parse_args( $args, $default_args );
        $repeater = new Repeater();
        $repeater->add_control(
            'process_image',
            [
                'label' => esc_html__('Choose Image', 'yaglo'),
                'default' => [
                    'url' => Elementor\Utils::get_placeholder_image_src(),
                ],
                'type' => Controls_Manager::MEDIA,
                'show_label' => false,
            ]
        );
        $repeater->add_control(
            'process_title',
            [
                'label'       => esc_html__('Title', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your title', 'yaglo'),
                'default'     => esc_html__('Add Your Heading Text Here', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'process_sub_title',
            [
                'label'       => esc_html__('Sub Title', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your subtitle', 'yaglo'),
                'default'     => esc_html__('Add Your Subtitle Text Here', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'process_description',
            [
                'label'       => esc_html__('Description', 'yaglo'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your Description', 'yaglo'),
                'default'     => esc_html__('Add Your Description Text Here', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'practice_videos',
            [
                'label'       => esc_html__('List Process', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('32 Pranayama practice videos', 'yaglo'),
                'default'     => esc_html__('32 Pranayama practice videos', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'pranayama_teacher',
            [
                'label'       => esc_html__('List Process', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Pranayama teacher training manual', 'yaglo'),
                'default'     => esc_html__('Pranayama teacher training manual', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'pranayama_practice',
            [
                'label'       => esc_html__('List Process', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Pranayama practice manual', 'yaglo'),
                'default'     => esc_html__('Pranayama practice manual', 'yaglo'),
            ]
        );

        $repeater->add_control(
            'button',
            [
                'label'     => esc_html__('Button Text', 'yaglo'),
                'type'      => Controls_Manager::TEXT,
                'dynamic'   => [
                    'active' => true,
                ],
                'default'   => esc_html__('Click Here', 'yaglo'),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'process_carousel',
            [
                'label' => esc_html__('Items', 'yaglo'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ process_title }}}',
            ]
        );
        $this->add_control(
            'selected_icon',
            [
                'label' => esc_html__( 'Icon', 'yaglo' ),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'skin' => 'inline',
                'label_block' => false,
                'condition' => $args['section_condition'],
                'icon_exclude_inline_options' => $args['icon_exclude_inline_options'],
            ]
        );
        $this->add_control(
            'icon_align',
            [
                'label' => esc_html__( 'Icon Position', 'yaglo' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => esc_html__( 'Before', 'yaglo' ),
                    'right' => esc_html__( 'After', 'yaglo' ),
                ],
                'condition' => array_merge( $args['section_condition'], [ 'selected_icon[value]!' => '' ] ),
            ]
        );
        $this->add_responsive_control(
            'button_icon_spacing',
            [
                'label'     => esc_html__('Spacing', 'yaglo'),
                'type'      => Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .elementor-button .button-icon.elementor-align-icon-left'  => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .elementor-button .button-icon.elementor-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',

                ],
                'condition' => [
                    'button_icon[value]!' => '',
                    'show_button_link!'   => 'yes',
                ],
            ]
        );
        $this->add_control(
            'link',
            [
                'label'       => esc_html__('Link', 'yaglo'),
                'type'        => Controls_Manager::URL,
                'dynamic'     => [
                    'active' => true,
                ],
                'default'     => [
                    'url' => '#',
                ],
                'placeholder' => esc_html__('https://your-link.com', 'yaglo'),

            ]
        );
        $this->add_control(
            'link_click',
            [
                'label'     => esc_html__('Apply Link On', 'yaglo'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'box'    => esc_html__('Whole Box', 'yaglo'),
                    'button' => esc_html__('Button Only', 'yaglo'),
                ],
                'default'   => 'button',
                'separator' => 'none',
                'condition' => [
                    'link[url]!' => '',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'process_image', // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `testimonial_image_size` and `testimonial_image_custom_dimension`.
                'default' => 'full',
                'separator' => 'none',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_process_wrapper',
            [
                'label' => esc_html__('Wrapper', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'height_process',
            [
                'label'      => esc_html__('Height', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'range'      => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                    '%'  => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .swiper-vertical' => 'height: {{SIZE}}{{UNIT}} !important',
                ],
            ]
        );
        $this->add_responsive_control(
            'padding_process_wrapper',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'margin_process_wrapper',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_process_content',
            [
                'label' => esc_html__('Content', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'process_content_width',
            [
                'label'      => esc_html__('Width', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'range'      => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                    '%'  => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-content' => 'width: {{SIZE}}{{UNIT}}',
                ],
            ]
        );
        $this->add_responsive_control(
            'process_alignment',
            [
                'label'       => esc_html__('Alignment Process', 'yaglo'),
                'type'        => Controls_Manager::CHOOSE,
                'options'     => [
                    'left'   => [
                        'title' => esc_html__('Left', 'yaglo'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'yaglo'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__('Right', 'yaglo'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'label_block' => false,
                'selectors'   => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-content' => 'text-align: {{VALUE}};',

                ],
            ]
        );
        $this->add_control(
            'heading_style_title',
            [
                'type'      => Controls_Manager::HEADING,
                'label'     => esc_html__('Heading', 'yaglo'),

            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'title!'    => '',
                'name'      => 'process_heading_typography',
                'selector'  => '{{WRAPPER}} .heading-title',
                'condition' => [
                ],
            ]
        );
        $this->add_responsive_control(
            'process_heading_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .heading-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],

            ]
        );
        $this->add_control(
            'subtitle_style',
            [
                'type'      => Controls_Manager::HEADING,
                'label'     => esc_html__('Subtitle', 'yaglo'),
                'separator' => 'before',

            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'title!'    => '',
                'name'      => 'process_subtitle_typography',
                'selector'  => '{{WRAPPER}} .heading-subtitle',
                'condition' => [
                ],
            ]
        );
        $this->add_responsive_control(
            'process_subtitle_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .heading-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],

            ]
        );
        $this->add_control(
            'description_style',
            [
                'type'      => Controls_Manager::HEADING,
                'label'     => esc_html__('Description', 'yaglo'),
                'separator' => 'before',

            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'title!'    => '',
                'name'      => 'process_description_typography',
                'selector'  => '{{WRAPPER}} .heading-description',
                'condition' => [
                ],
            ]
        );
        $this->add_responsive_control(
            'process_description_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .heading-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],

            ]
        );
        $this->add_control(
            'process_heading_title_color',
            [
                'label'     => esc_html__('Heading Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left  .heading-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'process_subtitle_color',
            [
                'label'     => esc_html__('Subtitle Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left  .heading-subtitle ' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'process_description_color',
            [
                'label'     => esc_html__('Description Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left  .heading-description' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_list_process',
            [
                'label' => esc_html__('List Process', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'process_list_process_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left  .list-process' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'title!'    => '',
                'name'      => 'process_list_typography',
                'selector'  => '{{WRAPPER}} .list-process',
                'condition' => [
                ],
            ]
        );
        $this->add_responsive_control(
            'process_list_process_margin',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .list-process .practice-videos' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .list-process .pranayama-teacher' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],

            ]
        );
        $this->add_control(
            'process_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left  .list-process i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_size_process',
            [
                'label'      => __('Size', 'yaglo'),
                'type'       => Controls_Manager::SLIDER,
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}}  .elementor-process-carousel-item .process-carousel-column-left .list-process i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_process_image',
            [
                'label' => esc_html__('Image', 'yaglo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'width_process_image',
            [
                'label'          => esc_html__('Width', 'yaglo'),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'unit' => 'px',
                ],
                'mobile_default' => [
                    'unit' => 'px',
                ],
                'size_units'     => ['%', 'px', 'vw'],
                'range'          => [
                    '%'  => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'      => [
                    '{{WRAPPER}}  .elementor-process-carousel-item .process-carousel-column-right .process-carousel-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'height_process_image',
            [
                'label'          => esc_html__('Height', 'yaglo'),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit' => 'px',
                ],
                'tablet_default' => [
                    'unit' => 'px',
                ],
                'mobile_default' => [
                    'unit' => 'px',
                ],
                'size_units'     => ['%', 'px', 'vw'],
                'range'          => [
                    '%'  => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'      => [
                    '{{WRAPPER}}  .elementor-process-carousel-item .process-carousel-column-right .process-carousel-image ' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'process_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'yaglo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}}  .elementor-process-carousel-item .process-carousel-column-right .process-carousel-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'process_image_padding',
            [
                'label' => esc_html__('Padding', 'yaglo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-right .process-carousel-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'process_image_margin',
            [
                'label' => esc_html__('Margin', 'yaglo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-right .process-carousel-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'header_carousel_button_section_style',
            [
                'label' => esc_html__('Button', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'button_style_theme',
            [
                'label'        => esc_html__('Style', 'yaglo'),
                'type'         => Controls_Manager::SELECT,
                'options'      => [
                    'default' => 'Default',
                    'outline' => 'Outline',
                    'link'    => 'Link',
                ],
                'default'      => 'default',
                'prefix_class' => 'button-process-carousel-style-yaglo-',
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'button_typography',
                'selector'  => '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button .elementor-button-text',
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'button_border_width',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button',
                'separator'   => 'before',
            ]
        );
        $this->add_control(
            'button_border_radius',
            [
                'label'     => esc_html__('Border Radius', 'yaglo'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->start_controls_tabs('button_tabs');

        $this->start_controls_tab('button_normal',
            [
                'label' => esc_html__('Normal', 'yaglo'),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label'     => esc_html__('Text Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button .elementor-button-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label'     => esc_html__('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_color',
            [
                'label'     => esc_html__('Border Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button .elementor-button-icon i'                                        => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button-hover',
            [
                'label' => esc_html__('Hover', 'yaglo'),
            ]
        );

        $this->add_control(
            'button_hover_text_color',
            [
                'label'     => esc_html__('Text Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button:hover .elementor-button-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_background_color',
            [
                'label'     => esc_html__('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button:hover .elementor-button-icon i' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],

            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'button_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_margin',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-process-carousel-item .process-carousel-column-left .process-carousel-button-wapper .elementor-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
                ],
            ]
        );
        $this->end_controls_section();
        $this->get_controls_column();
        // Carousel options
        $this->get_control_carousel();
    }

    /**
     * Render testimonial widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since  1.0.0
     * @access protected
     */
    protected function render(Widget_Base $instance = null) {
        if ( empty( $instance ) ) {
            $instance = $this;
        }
        $wrapper_tag     = 'div';
        $button_tag      = 'a';
        $animation_class = '';
        $settings = $instance->get_settings_for_display();
        $has_icon = !empty($settings['button_icon']);
        $migrated = isset( $settings['__fa4_migrated']['selected_icon'] );
        $is_new = empty( $settings['icon'] ) && Icons_Manager::is_migration_allowed();
        if ( ! $is_new && empty( $settings['icon_align'] ) ) {
            // @todo: remove when deprecated
            // added as bc in 2.6
            //old default
            $settings['icon_align'] = $instance->get_settings( 'icon_align' );
        }
        $instance->add_render_attribute( [
            'icon-align' => [
                'class' => [
                    'elementor-button-icon',
                    'elementor-align-icon-' . $settings['icon_align'],
                ],
            ],
        ] );
        $this->add_render_attribute('button', 'class', [
            'elementor-button',
        ]);
        if (!empty($settings['link']['url'])) {
            $link_element = 'button';

            if ('box' === $settings['link_click']) {
                $wrapper_tag  = 'a';
                $button_tag   = 'span';
                $link_element = 'wrapper';
            }

            $this->add_link_attributes($link_element, $settings['link']);
        }
        $this->add_inline_editing_attributes('button');
        if (!empty($settings['process_carousel']) && is_array($settings['process_carousel'])) {
            $this->get_data_elementor_columns();
            $this->add_render_attribute('wrapper', 'class', 'elementor-process-carousel-item-wrapper');
            // Item
            $this->add_render_attribute('item', 'class', 'elementor-process-carousel-item');
            $this->add_render_attribute('details', 'class', 'details');
            if ( ! empty( $settings['link']['url'] ) ) {
                $button_tag = 'a';

                $this->add_link_attributes( 'link', $settings['link'] );
            }
            ?>
            <div <?php $this->print_render_attribute_string('wrapper'); ?>>
                <div <?php $this->print_render_attribute_string('container'); ?>>
                    <div <?php $this->print_render_attribute_string('inner'); ?>>
                        <?php foreach ($settings['process_carousel'] as $item): ?>
                            <div <?php $this->print_render_attribute_string('item'); ?>>
                                <div class="process-carousel-column-left">
                                    <div class="process-content">
                                        <div class="heading-subtitle"><?php echo esc_html($item['process_sub_title']);?></div>
                                        <div class="heading-title"><?php echo esc_html($item['process_title']);?></div>
                                        <div class="heading-description"><?php echo esc_html($item['process_description']);?></div>
                                        <div class="list-process">
                                            <div class="practice-videos">
                                                <?php foreach ($this->get_icon_practice_videos() as $key => $process): ?>
                                                    <?php if (!empty($item[$key])) : ?>
                                                        <i class="yaglo-icon-<?php echo esc_attr($process); ?>"></i>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                                <?php echo esc_html($item['practice_videos']);?>
                                            </div>
                                            <div class="pranayama-teacher">
                                                <?php foreach ($this->get_icon_pranayama_teacher() as $key => $process): ?>
                                                    <?php if (!empty($item[$key])) : ?>
                                                        <i class="yaglo-icon-<?php echo esc_attr($process); ?>"></i>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                                <?php echo esc_html($item['pranayama_teacher']);?>
                                            </div>
                                            <div class="pranayama-practice">
                                                <?php foreach ($this->get_icon_pranayama_practice() as $key => $process): ?>
                                                    <?php if (!empty($item[$key])) : ?>
                                                        <i class="yaglo-icon-<?php echo esc_attr($process); ?>"></i>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                                <?php echo esc_html($item['pranayama_practice']);?>
                                            </div>
                                        </div>
                                        <?php if (!empty($item['button'])) : ?>
                                        <div class="process-carousel-button-wapper <?php echo esc_attr($animation_class); ?>">
                                            <<?php echo esc_html($button_tag) . ' ' . $this->get_render_attribute_string('button'); ?>>
                                            <span class="elementor-button-content-wrapper">
                                                <?php if ( ! empty( $settings['icon'] ) || ! empty( $settings['selected_icon']['value'] ) ) : ?>
                                                    <span <?php $instance->print_render_attribute_string( 'icon-align' ); ?>>
                                                        <?php if ( $is_new || $migrated ) :
                                                            Icons_Manager::render_icon( $settings['selected_icon'], [ 'aria-hidden' => 'true' ] );
                                                        else : ?>
                                                            <i class="<?php echo esc_attr( $settings['icon'] ); ?>" aria-hidden="true"></i>
                                                        <?php endif; ?>
                                                    </span>
                                                <?php endif; ?>
                                                 <span class="elementor-button-text"><?php echo sprintf('%s', $item['button']); ?></span>
                                            </span>
                                        </<?php echo esc_html($button_tag); ?>>

                                    </div>
                                    <?php endif; ?>
                                    </div>
                                </div>
                                <div class="process-carousel-column-right">
                                    <div class="process-carousel-image">
                                        <?php $this->render_image($settings, $item); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php $this->get_swiper_navigation(count($settings['process_carousel'])); ?>

            </div>
            <?php
        }
    }
    private function render_image($settings, $process_carousel) {
        if (!empty($process_carousel['process_image']['url'])) :
            ?>
                <?php
                $process_carousel['process_image_size']             = $settings['process_image_size'];
                $process_carousel['process_image_custom_dimension'] = $settings['process_image_custom_dimension'];
                echo Group_Control_Image_Size::get_attachment_image_html($process_carousel, 'process_image');
                ?>
        <?php
        endif;

    }
    private function get_icon_practice_videos() {
        return array(
            'practice_videos' => 'check-02',
        );
    }
    private function get_icon_pranayama_teacher() {
        return array(
            'pranayama_teacher'  => 'check-02',
        );
    }
    private function get_icon_pranayama_practice() {
    return array(
        'pranayama_practice' => 'check-02',
    );
}
}
$widgets_manager->register(new Yaglo_Elementor_Process_Carousel());

