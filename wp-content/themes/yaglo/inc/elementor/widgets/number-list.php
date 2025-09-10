<?php

namespace Elementor;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Elementor icon list widget.
 *
 * Elementor widget that displays a bullet list with any chosen icons and texts.
 *
 * @since 1.0.0
 */
class Yaglo_Widget_Number_List extends Widget_Base {

    /**
     * Get widget name.
     *
     * Retrieve icon list widget name.
     *
     * @return string Widget name.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_name() {
        return 'number-list';
    }

    /**
     * Get widget title.
     *
     * Retrieve icon list widget title.
     *
     * @return string Widget title.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_title() {
        return __('Yaglo Number List', 'yaglo');
    }

    /**
     * Get widget icon.
     *
     * Retrieve icon list widget icon.
     *
     * @return string Widget icon.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_icon() {
        return 'eicon-bullet-list';
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @return array Widget keywords.
     * @since 2.1.0
     * @access public
     *
     */
    public function get_keywords() {
        return ['number list', 'icon', 'list'];
    }

    /**
     * Register icon list widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function register_controls() {
        $this->start_controls_section(
            'section_icon',
            [
                'label' => __('Number List', 'yaglo'),
            ]
        );


        $repeater = new Repeater();
        $repeater->add_control(
            'selected_icon',
            [
                'label'            => esc_html__('Icon', 'yaglo'),
                'type'             => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
            ]
        );
        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'yaglo'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => esc_html__('Enter your title', 'yaglo'),
                'default'     => esc_html__('Add Your Heading Text Here', 'yaglo'),
            ]
        );

        $repeater->add_control(
            'text',
            [
                'label'       => esc_html__('Description', 'yaglo'),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => __('Enter your description', 'yaglo'),
                'default'     => __('Add Your Description Text Here', 'yaglo'),
            ]
        );
        $repeater->add_control(
            'number_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
            ]
        );
        $repeater->add_control(
            'link',
            [
                'label'       => __('Link', 'yaglo'),
                'type'        => Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => __('https://your-link.com', 'yaglo'),
            ]
        );
        $this->add_control(
            'number_list',
            [
                'label'       => esc_html__('Number List', 'yaglo'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'view_style',
            [
                'label'        => __('View', 'yaglo'),
                'type'         => Controls_Manager::SELECT,
                'options'      => [
                    'default' => __('Default', 'yaglo'),
                    'stacked' => __('Stacked', 'yaglo'),
                    'framed'  => __('Framed', 'yaglo'),
                ],
                'default'      => 'default',
                'prefix_class' => 'elementor-view-',
            ]
        );

        $this->add_responsive_control(
            'position',
            [
                'label'          => esc_html__('Number Position', 'yaglo'),
                'type'           => Controls_Manager::CHOOSE,
                'mobile_default' => 'top',
                'options'        => [
                    'left'  => [
                        'title' => esc_html__('Left', 'yaglo'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'top'   => [
                        'title' => esc_html__('Top', 'yaglo'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'yaglo'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'prefix_class'   => 'elementor%s-position-',
            ]
        );

        $this->add_responsive_control(
            'content_position',
            [
                'label'     => __('Content Position', 'yaglo'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'flex-start' => [
                        'title' => __('Above', 'yaglo'),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'center'     => [
                        'title' => __('Center', 'yaglo'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end'   => [
                        'title' => __('Below', 'yaglo'),
                        'icon'  => 'eicon-v-align-bottom',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-number-list-item,{{WRAPPER}} .elementor-number-list-item a' => 'align-items: {{VALUE}};',
                ],
                'condition' => [
                    'position!' => 'top',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_align',
            [
                'label'        => esc_html__('Content Alignment', 'yaglo'),
                'type'         => Controls_Manager::CHOOSE,
                'options'      => [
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
                'prefix_class' => 'elementor%s-align-',
                'selectors'    => [
                    '{{WRAPPER}} .elementor-number-list-item,{{WRAPPER}} .elementor-number-list-item a' => 'text-align: {{VALUE}};',
                ],
                'condition'    => [
                    'position' => 'top',
                ],
            ]
        );
        $this->add_control(
            'divider',
            [
                'label'        => esc_html__('Divider', 'yaglo'),
                'type'         => Controls_Manager::SWITCHER,
                'prefix_class' => 'yaglo-number-list-divider-',
            ]
        );
        $this->end_controls_section();


        $this->start_controls_section(
            'section_number_list',
            [
                'label' => __('List', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'border_list_item',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .elementor-number-list-item',
            ]
        );

        $this->add_control(
            'list_item_border_radius',
            [
                'label'      => __('Border Radius', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'list_item_padding',
            [
                'label'      => __('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'list_item_margin',
            [
                'label'      => __('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_number_style',
            [
                'label' => __('Number', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'number_width',
            [
                'label'          => esc_html__('Width', 'yaglo'),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit' => '%',
                ],
                'tablet_default' => [
                    'unit' => '%',
                ],
                'mobile_default' => [
                    'unit' => '%',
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
                    '{{WRAPPER}} .elementor-number-list-number, {{WRAPPER}} .elementor-number-list-number .number' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'number_height',
            [
                'label'          => esc_html__('Height', 'yaglo'),
                'type'           => Controls_Manager::SLIDER,
                'default'        => [
                    'unit' => '%',
                ],
                'tablet_default' => [
                    'unit' => '%',
                ],
                'mobile_default' => [
                    'unit' => '%',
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
                    '{{WRAPPER}} .elementor-number-list-number, {{WRAPPER}} .elementor-number-list-number .number' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .elementor-number-list-number .number',
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'border_icon',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .elementor-number-list-number',
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'number_border_radius',
            [
                'label'      => __('Border Radius', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-number' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'number_margin',
            [
                'label'      => __('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_number_style');

        $this->start_controls_tab(
            'tab_number_normal',
            [
                'label' => __('Normal', 'yaglo'),
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label'     => __('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-number:not(:hover)' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'number_background_color',
            [
                'label'     => __('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-number :not(:hover)' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_number_hover',
            [
                'label' => __('Hover', 'yaglo'),
            ]
        );

        $this->add_control(
            'number_color_hover',
            [
                'label'     => __('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-number:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'number_border_color_hover',
            [
                'label'     => __('Border Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-number-list-item .elementor-number-list-number:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'number_background_color_hover',
            [
                'label'     => __('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-number-list-item .elementor-number-list-number:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_text_style',
            [
                'label' => __('Content', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'text_align',
            [
                'label'     => esc_html__('Alignment', 'yaglo'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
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
                'selectors' => [
                    '{{WRAPPER}} .elementor-number-list-item,{{WRAPPER}} .elementor-number-list-item a' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'number_typography_title',
                'label'    => __('Title Typography', 'yaglo'),
                'selector' => '{{WRAPPER}} .elementor-number-list-item .elementor-number-list-title',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-number-list-item .elementor-number-list-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'number_typography_description',
                'label'    => __('Description Typography', 'yaglo'),
                'selector' => '{{WRAPPER}} .elementor-number-list-item .elementor-number-list-text',
            ]
        );

        $this->start_controls_tabs('tabs_text_style');

        $this->start_controls_tab(
            'tab_text_normal',
            [
                'label' => __('Normal', 'yaglo'),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => __('Title Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-item .elementor-number-list-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => __('Text Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-item .elementor-number-list-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_text_hover',
            [
                'label' => __('Hover', 'yaglo'),
            ]
        );

        $this->add_control(
            'title_color_hover',
            [
                'label'     => __('Title Color Hover', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}.elementor-widget-number-list .elementor-number-list-item:hover .elementor-number-list-title' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();


        $this->end_controls_section();
    }

    /**
     * Render icon list widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        if (!empty($settings['number_list']) && is_array($settings['number_list'])) {
            $this->add_render_attribute('number_list', 'class', 'elementor-number-list-items');
            $this->add_render_attribute('list_item', 'class', 'elementor-number-list-item');
            $number            = 0;
            $migration_allowed = Icons_Manager::is_migration_allowed();
            ?>
            <ul <?php $this->print_render_attribute_string('number_list'); ?>>
                <?php
                foreach ($settings['number_list'] as $index => $item) :
                    $repeater_setting_key = $this->get_repeater_setting_key('text', 'number_list', $index);
                    $this->add_render_attribute($repeater_setting_key, 'class', 'elementor-number-list-text');
                    $number++;
                    $this->add_inline_editing_attributes($repeater_setting_key);

                    if (!isset($item['icon']) && !$migration_allowed) {
                        $item['icon'] = isset($fallback_defaults[$index]) ? $fallback_defaults[$index] : 'fa fa-check';
                    }
                    $migrated = isset($service['__fa4_migrated']['selected_icon']);
                    $is_new   = !isset($service['icon']) && $migration_allowed;
                    if ($item['number_color']) {
                        $this->remove_render_attribute('color');
                        $this->add_render_attribute('color', 'style ', 'color: '.$item['number_color']);
                    }
                    ?>

                    <li class="elementor-number-list-item">
                        <?php
                        if (!empty($item['link']['url'])) {
                            $link_key = 'link_' . $index;

                            $this->add_render_attribute($link_key, 'href', $item['link']['url']);

                            if ($item['link']['is_external']) {
                                $this->add_render_attribute($link_key, 'target', '_blank');
                            }

                            if ($item['link']['nofollow']) {
                                $this->add_render_attribute($link_key, 'rel', 'nofollow');
                            }

                            echo '<a ' . $this->get_render_attribute_string($link_key) . '>';
                        }
                        ?>
                        <?php
                        if (!empty($item['icon']) || (!empty($item['selected_icon']['value']) && $is_new)) :
                        ?>
                        <span class="elementor-icon-number-icon" <?php $this->print_render_attribute_string('color'); ?>>
                            <?php
                            if ($is_new || $migrated) {
                                Icons_Manager::render_icon($item['selected_icon'], ['aria-hidden' => 'true']);
                            } else { ?>
                                <i class="<?php echo esc_attr($service['icon']); ?>" aria-hidden="true"></i>
                            <?php } ?>
                        </span>
                        <?php endif; ?>
                        <div class="elementor-number-content">
                            <div class="elementor-number-list-number"  <?php $this->print_render_attribute_string('color'); ?>>
                                <span class="number"><?php echo sprintf("%02d.", $number) ?></span>
                            </div>
                            <span class="elementor-number-list-title">
                                <?php $this->print_unescaped_setting('title', 'number_list', $index); ?>
                            </span>
                            <?php if (!empty($item['link']['url'])) : ?>
                                </a>
                            <?php endif; ?>
                            <span class="elementor-number-list-text">
                                <?php $this->print_unescaped_setting('text', 'number_list', $index); ?>
                        </div>
                    </li>
                <?php
                endforeach;
                ?>
            </ul>
            <?php
        }
    }
}

$widgets_manager->register(new Yaglo_Widget_Number_List());