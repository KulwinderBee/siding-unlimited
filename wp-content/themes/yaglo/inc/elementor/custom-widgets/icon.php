<?php
// Image
use Elementor\Controls_Manager;


add_action('elementor/element/icon/section_icon/before_section_end', function ($element, $args) {
    $element->add_control(
        'moving_mouse_effect',
        [
            'label'        => esc_html__('Moving Mouse Effect', 'yaglo'),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => '',
            'prefix_class' => 'cleanee-moving-mouse-effect-',
        ]
    );
}, 10, 2);



