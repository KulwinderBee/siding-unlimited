<?php
use Elementor\Controls_Manager;
use Elementor\Control_Media;
use Elementor\Group_Control_Border;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Icon_Box;

add_action('elementor/element/icon-box/section_style_content/before_section_end', function ($element, $args) {
    $element->add_responsive_control(
        'align_content',
        [
            'label'     => esc_html__('Alignment Info ', 'yaglo'),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => [
                'flex-start' => [
                    'title' => esc_html__('Left', 'yaglo'),
                    'icon'  => 'eicon-h-align-left',
                ],
                'center'     => [
                    'title' => esc_html__('Center', 'yaglo'),
                    'icon'  => 'eicon-h-align-center',
                ],
                'flex-end'   => [
                    'title' => esc_html__('Right', 'yaglo'),
                    'icon'  => 'eicon-h-align-right',
                ],
            ],
            'default'   => 'center',
            'selectors' => [
                '{{WRAPPER}} .elementor-icon-box-icon .elementor-icon' => 'justify-content: {{VALUE}}',
            ],
        ]
    );
    $element->add_control(
        'icon_box_title_hover',
        [
            'label'     => esc_html__('Color Title Hover', 'yaglo'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .elementor-icon-box-wrapper:hover .elementor-icon-box-content .elementor-icon-box-title' => 'color: {{VALUE}};',
            ],
            'separator'    => 'before',
        ]
    );
}, 10, 2);
add_action('elementor/element/icon-box/section_icon/before_section_end', function ($element, $args) {
    $element->add_control(
        'circle_enable_effects',
        [
            'label'     => esc_html__('Effects', 'yaglo'),
            'type'      => Controls_Manager::SWITCHER,
            'prefix_class' => 'enable-effects-',
        ]
    );$element->add_control(
        'icon_enable_effects',
        [
            'label'     => esc_html__('Effects Animation', 'yaglo'),
            'type'      => Controls_Manager::SWITCHER,
            'prefix_class' => 'enable-icon-effects-',
        ]
    );
}, 10, 2);
add_action('elementor/element/icon-box/section_style_icon/before_section_end', function ($element, $args) {
    $element->add_control(
        'effects_color',
        [
            'label'     => esc_html__('Effects color', 'yaglo'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}}.enable-effects-yes .elementor-icon-box-icon .elementor-icon' => 'background-color:{{VALUE}};',

            ]
        ]
    );
    $element->add_control(
        'effects_color_animation',
        [
            'label'     => esc_html__('Effects color Animation', 'yaglo'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}}.enable-icon-effects-yes .elementor-icon-box-icon .elementor-icon:before' => 'background-color:{{VALUE}};',

            ]
        ]
    );
    $element->add_control(
        'effects_color_hover',
        [
            'label'     => esc_html__('Effects color hover', 'yaglo'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}}.enable-effects-yes .elementor-icon-box-icon .elementor-icon:hover' => 'background-color:{{VALUE}};',
            ]
        ]
    );
    $element->add_responsive_control(
        'effects_width_svg',
        [
            'label'          => esc_html__('Width SVG', 'yaglo'),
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
                '{{WRAPPER}} .elementor-icon-box-icon .elementor-icon svg' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $element->add_responsive_control(
        'effects_height_svg',
        [
            'label'          => esc_html__('Height SVG', 'yaglo'),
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
                '{{WRAPPER}} .elementor-icon-box-icon .elementor-icon svg' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $element->add_responsive_control(
        'effects_width_icon',
        [
            'label'          => esc_html__('Width Effects', 'yaglo'),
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
                '{{WRAPPER}}.enable-icon-effects-yes .elementor-icon-box-icon .elementor-icon:before' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
    $element->add_responsive_control(
        'effects_height_icon',
        [
            'label'          => esc_html__('Height Effects', 'yaglo'),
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
                '{{WRAPPER}}.enable-icon-effects-yes .elementor-icon-box-icon .elementor-icon:before' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]
    );
}, 10, 2);