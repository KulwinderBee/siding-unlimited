<?php
// Button
use Elementor\Controls_Manager;

add_action('elementor/element/button/section_button/after_section_end', function ($element, $args) {

    $element->update_control(
        'button_type',
        [
            'label'        => esc_html__('Type', 'yaglo'),
            'type'         => Controls_Manager::SELECT,
            'default'      => 'default',
            'options'      => [
                'default' => esc_html__('Default', 'yaglo'),
                'outline' => esc_html__('OutLine', 'yaglo'),
                'info'    => esc_html__('Info', 'yaglo'),
                'success' => esc_html__('Success', 'yaglo'),
                'warning' => esc_html__('Warning', 'yaglo'),
                'danger'  => esc_html__('Danger', 'yaglo'),
                'link'    => esc_html__('Link', 'yaglo'),
            ],
            'prefix_class' => 'elementor-button-',
        ]
    );
}, 10, 2);

add_action('elementor/element/button/section_button/before_section_end', function ($element, $args) {
    $element->add_control(
        'icon_button_effects',
        [
            'label'        => esc_html__('Effects_button', 'yaglo'),
            'type'         => Controls_Manager::SWITCHER,
            'prefix_class' => 'enable-effects-',
        ]
    );
}, 10, 2);

add_action('elementor/element/button/section_style/after_section_end', function ($element, $args) {
    $element->update_control(
        'background_color',
        [
            'global'    => [
                'default' => '',
            ],
            'selectors' => [
                '{{WRAPPER}} .elementor-button' => ' background-color: {{VALUE}};',
            ],
        ]
    );
}, 10, 2);




