<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Yaglo\Elementor\Yaglo_Base_Widgets;

class Yaglo_Elementor_MenuList extends Yaglo_Base_Widgets {

    public function get_name() {
        return 'yaglo-menu-list';
    }

    public function get_script_depends() {
        return ['yaglo-elementor-menu-list', 'tweenmax'];
    }

    public function get_title() {
        return esc_html__('Yaglo Price Plans', 'yaglo');
    }

    public function get_icon() {
        return 'eicon-price-table';
    }

    public function get_categories() {
        return array('yaglo-addons');
    }

    protected function register_controls() {

        $this->start_controls_section(
            'section_menu-list',
            [
                'label' => esc_html__('Menu', 'yaglo'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'price',
            [
                'label'   => esc_html__('Price', 'yaglo'),
                'type'    => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'sub_title',
            [
                'label'       => esc_html__('Sub Title', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => 'true',
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'yaglo'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => 'true',
            ]
        );

        $repeater->add_control(
            'item_description',
            [
                'label'   => esc_html__('Description', 'yaglo'),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => '',
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label'   => esc_html__('Image', 'yaglo'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'yaglo'),
                'type'  => Controls_Manager::URL
            ]
        );

        $this->add_control(
            'price_list',
            [
                'label'       => esc_html__('List Items', 'yaglo'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'menu_style',
            [
                'label'   => esc_html__('Style', 'yaglo'),
                'type'    => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => esc_html__('Style 1', 'yaglo'),
                    '2' => esc_html__('Style 2', 'yaglo'),
                    '3' => esc_html__('Style 3', 'yaglo'),
                    '4' => esc_html__('Style 4', 'yaglo'),
                ]
            ]
        );

        $this->add_control('show_effect',
            [
                'label'     => esc_html__('Show Effect', 'yaglo'),
                'type'      => Controls_Manager::SWITCHER,
                'condition' => [
                    'menu_style' => '3'
                ]
            ]
        );


        $this->add_responsive_control(
            'Horizontal_align',
            [
                'label'        => esc_html__('Horizontal Align', 'yaglo'),
                'type'         => Controls_Manager::CHOOSE,
                'options'      => [
                    'left'  => [
                        'title' => esc_html__('Left', 'yaglo'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'yaglo'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default'      => 'left',
                'prefix_class' => 'menulist-align-'
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_list_style',
            [
                'label' => esc_html__('List', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'list_color',
            [
                'label'     => esc_html__('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-text' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'list_spacing',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


        $this->add_control(
            'heading_sub_title',
            [
                'label'     => esc_html__('Sub Title', 'yaglo'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'sub_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-sub-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'sub_typography',
                'selector' => '{{WRAPPER}} .elementor-menu-list-sub-title',
            ]
        );

        $this->add_control(
            'heading_sub_spacing',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading__title',
            [
                'label'     => esc_html__('Title', 'yaglo'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-title'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .elementor-menu-list-title a' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'heading_color_hover',
            [
                'label'     => esc_html__('Color Hover', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'heading_typography',
                'selector' => '{{WRAPPER}} .elementor-menu-list-title',
            ]
        );

        $this->add_control(
            'heading_spacing',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading__price',
            [
                'label'     => esc_html__('Price', 'yaglo'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-price' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'price_typography',
                'selector' => '{{WRAPPER}} .elementor-menu-list-price',
            ]
        );

        $this->add_control(
            'price_spacing',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_item_description',
            [
                'label'     => esc_html__('Description', 'yaglo'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-menu-list-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'description_typography',
                'selector' => '{{WRAPPER}} .elementor-menu-list-description',
            ]
        );

        $this->add_control(
            'description_spacing',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_image_style',
            [
                'label'      => esc_html__('Image', 'yaglo'),
                'tab'        => Controls_Manager::TAB_STYLE,
                'show_label' => false,
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'    => 'image_size',
                'default' => 'full',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label'      => esc_html__('Border Radius', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_spacing',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-menu-list-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Carousel column
        $this->get_controls_column();

        $this->get_control_carousel();

    }

    private function render_image($item, $instance, $html = true) {
        $image_id   = $item['image']['id'];
        $image_size = $instance['image_size_size'];
        if ('custom' === $image_size) {
            $image_src = Group_Control_Image_Size::get_attachment_image_src($image_id, 'image_size', $instance);
        } else {
            $image_src = wp_get_attachment_image_src($image_id, $image_size);
            $image_src = $image_src[0];
        }

        if (!$html) {
            return $image_src;
        }

        return printf('<img src="%s" alt="%s" />', $image_src, $item['title']);
    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $this->add_render_attribute('wrapper', 'class', 'elementor-menu-list-item-wrapper');

        // Row
        $this->add_render_attribute('inner', 'class', 'menu-style-' . esc_attr($settings['menu_style']));

        $this->get_data_elementor_columns();

        // Item
        ?>

        <div <?php $this->print_render_attribute_string('wrapper'); ?>>
            <div <?php $this->print_render_attribute_string('container'); ?>>
                <div <?php $this->print_render_attribute_string('inner'); ?>>
                    <?php foreach ($settings['price_list'] as $index => $item) :
                        $item_key = 'item_' . $index;
                        $this->add_render_attribute($item_key, 'class', 'column-item elementor-menu-list-item ');

                        if ($settings['menu_style'] == '3' && $settings['menu_style'] == '4' && $settings['show_effect'] == 'yes' && !empty($item['image']['url'])) {
                            $this->add_render_attribute($item_key, 'data-fx', '1');
                            $this->add_render_attribute($item_key, 'data-img', $this->render_image($item, $settings, false));
                        }
                        ?>
<!--                        <div --><?php //echo yaglo_elementor_get_strftime($item_key, $this); // WPCS: XSS ok.
                       ?>

                            <?php if ($settings['menu_style'] == '1' || $settings['menu_style'] == '3' || $settings['menu_style'] == '4'): ?>
                                <?php
                                if (!empty($item['image']['url'])) :
                                    if ($settings['show_effect'] !== 'yes') {
                                        ?>
                                        <div class="elementor-menu-list-image">
                                            <?php $this->render_image($item, $settings); ?>
                                        </div>
                                    <?php }
                                endif; ?>
                                <div class="elementor-menu-list-text">
                                    <?php
                                    $name_html = $item['title'];
                                    if (!empty($item['link']['url'])) :
                                        $name_html = '<a href="' . esc_url($item['link']['url']) . '">' . esc_html($name_html) . '</a>';
                                    endif; ?>
                                    <?php if (!empty($item['title'])) : ?>
                                        <?php printf('<div class="elementor-menu-list-title">%s</div>', $name_html); ?>
                                    <?php endif; ?>

                                    <?php if (!empty($item['item_description'])) : ?>
                                        <div class="elementor-menu-list-description"><?php printf('%s', $item['item_description']); ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($item['price'])) : ?>
                                        <div class="elementor-menu-list-price"><?php printf('%s', $item['price']); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($settings['menu_style'] == '2'): ?>

                                <?php if (!empty($item['image']['url'])) : ?>
                                    <div class="elementor-menu-list-image">
                                        <?php $this->render_image($item, $settings); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="elementor-menu-list-text">
                                    <div class="elementor-menu-list-header">
                                        <?php
                                        $name_html = $item['title'];
                                        if (!empty($item['link']['url'])) :
                                            $name_html = '<a href="' . esc_url($item['link']['url']) . '">' . esc_html($name_html) . '</a>';
                                        endif; ?>
                                        <?php if (!empty($item['title'])) : ?>
                                            <?php printf('<div class="elementor-menu-list-title">%s</div>', $name_html); ?>
                                        <?php endif; ?>
                                        <span class="elementor-menu-list-separator"></span>
                                        <?php if (!empty($item['price'])) : ?>
                                            <div class="elementor-menu-list-price"><?php printf('%s', $item['price']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($item['item_description'])) : ?>
                                        <div class="elementor-menu-list-description"><?php printf('%s', $item['item_description']); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
<!--                        </div>-->
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }

}


$widgets_manager->register(new Yaglo_Elementor_MenuList());