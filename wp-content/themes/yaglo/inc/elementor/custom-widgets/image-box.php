<?php

use Elementor\Group_Control_Box_Shadow;

add_action('elementor/element/image-box/section_style_image/before_section_end', function ($element, $args) {

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'image_box_shadow',
            'exclude' => [
                'box_shadow_position',
            ],
            'selector' => '{{WRAPPER}} img',
        ]
    );
}, 10, 2);


