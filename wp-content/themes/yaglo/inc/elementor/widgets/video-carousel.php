<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Yaglo\Elementor\Yaglo_Base_Widgets;
use Elementor\Repeater;

class Yaglo_Video_Carousel_Popup extends Yaglo_Base_Widgets {


    public function get_name() {
        return 'yaglo-video-carousel-popup';
    }

    public function get_title() {
        return esc_html__('Yaglo Carousel Video Popup', 'yaglo');
    }

    public function get_icon() {
        return 'eicon-youtube';
    }

    public function get_script_depends() {
        return ['yaglo-elementor-video-carousel', 'magnific-popup'];
    }

    public function get_style_depends() {
        return ['magnific-popup', 'e-swiper'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_video-carousel',
            [
                'label' => esc_html__('General', 'yaglo'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $repeater = new Repeater();
        $repeater->add_control(
            'video_image',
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
            'selected_icon',
            [
                'label'            => esc_html__('Icon', 'yaglo'),
                'type'             => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ]
            ]
        );
        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('title', 'yaglo'),
                'default' => 'Title',
                'type' => Controls_Manager::TEXT,
            ]
        );
        $repeater->add_control(
            'text',
            [
                'label' => esc_html__('Description', 'yaglo'),
                'default' => 'description',
                'type' => Controls_Manager::TEXT,
            ]
        );
        $repeater->add_control(
            'link',
            [
                'label'       => __('Link', 'yaglo'),
                'type'        => Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => __('https://your-link.com', 'yaglo'),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'videocarousel',
            [
                'label' => esc_html__('Items', 'yaglo'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ title }}}',
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'video_image',
                'default' => 'full',
                'separator' => 'none',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_video_wrapper',
            [
                'label' => esc_html__('Wrapper', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'video_alignment',
            [
                'label'       => esc_html__('Alignment Content', 'yaglo'),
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
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content'                        => 'text-align: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'wrapper_video_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}}' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'wrapper_video_margin',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}}' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_video_image',
            [
                'label' => esc_html__('Image', 'yaglo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'width_video_image',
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
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'height_video_image',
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
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'video_image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'yaglo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'section_video_icon_style',
            [
                'label' => esc_html__('Icon', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'video_size',
            [
                'label'     => esc_html__('Font Size', 'yaglo'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'video_width',
            [
                'label'     => esc_html__('Width', 'yaglo'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon ' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'video_height',
            [
                'label'     => esc_html__('Height', 'yaglo'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 250,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->start_controls_tabs('tabs_wrapper_style');

        $this->start_controls_tab(
            'tab_video_icon_normal',
            [
                'label' => esc_html__('Normal', 'yaglo'),
            ]
        );
        $this->add_control(
            'video_icon_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon ' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon svg' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'video_icon_background_color',
            [
                'label'     => esc_html__('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
            'tab_video_icon_hover',
            [
                'label' => esc_html__('Hover', 'yaglo'),
            ]
        );

        $this->add_control(
            'video_icon_hover_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'video_icon_hover_background_color',
            [
                'label'     => esc_html__('Background Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon:hover' => 'background: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'video_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'border_icon_video',
                'placeholder' => '1px',
                'default'     => '1px',
                'selector'    => '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon',
                'separator'   => 'before',
            ]
        );
        $this->add_control(
            'video_icon_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'video_icon_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

                ],
            ]
        );
        $this->add_responsive_control(
            'video_icon_margin',
            [
                'label'      => esc_html__('Margin', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-video-carousel-item .elementor-video-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_video_title',
            [
                'label' => esc_html__('Title', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-title' => 'color: {{VALUE}};',

                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__('Color Hover', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-title:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                //'scheme' => Scheme_Typography::TYPOGRAPHY_1,
                'selector' => '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-title',
            ]
        );
        $this->add_responsive_control(
            'video_title_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_video_description',
            [
                'label' => esc_html__('Description', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__('Color', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-description ' => 'color: {{VALUE}};',

                ],
            ]
        );

        $this->add_control(
            'description_hover_color',
            [
                'label'     => esc_html__('Color Hover', 'yaglo'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-description:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'des_typography',
                //'scheme' => Scheme_Typography::TYPOGRAPHY_1,
                'selector' => '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-description ',
            ]
        );
        $this->add_responsive_control(
            'video_description_padding',
            [
                'label'      => esc_html__('Padding', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-video-carousel-item .video-carousel-content .elementor-video-description ' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

                ],
            ]
        );
        $this->end_controls_section();
        // Carousel column
        $this->get_controls_column();
        // Carousel options
        $this->get_control_carousel();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (!empty($settings['videocarousel']) && is_array($settings['videocarousel'])) {
            $this->get_data_elementor_columns();
            $this->add_render_attribute('wrapper', 'class', 'elementor-video-carousel-wrapper');
            $this->add_render_attribute('item', 'class', 'elementor-video-carousel-item');
            $migration_allowed = Icons_Manager::is_migration_allowed();
            ?>
            <div <?php $this->print_render_attribute_string('wrapper'); ?>>
                <div <?php $this->print_render_attribute_string('container'); ?>>
                    <div <?php $this->print_render_attribute_string('inner'); ?>>
                        <?php foreach ($settings['videocarousel'] as $videocarousel => $item):
                            $repeater_setting_key = $this->get_repeater_setting_key('text', 'videocarousel', $videocarousel);
                            $this->add_render_attribute($repeater_setting_key, 'class', 'elementor-video-description');
                            $this->add_inline_editing_attributes($repeater_setting_key);
                            if (!isset($item['icon']) && !$migration_allowed) {
                                $item['icon'] = isset($fallback_defaults[$videocarousel]) ? $fallback_defaults[$videocarousel] : 'fa fa-check';
                            }
                            $migrated = isset($service['__fa4_migrated']['selected_icon']);
                            $is_new   = !isset($service['icon']) && $migration_allowed;
                            ?>
                            <div <?php $this->print_render_attribute_string('item'); ?>>
                                <?php
                                    if (!empty($item['link']['url'])) {
                                        $link_key = 'link_' . $videocarousel;

                                        $this->add_render_attribute($link_key, 'href', $item['link']['url']);
                                        $this->add_render_attribute($link_key, 'class', 'elementor-video-popup');

                                        if ($item['link']['is_external']) {
                                            $this->add_render_attribute($link_key, 'target', '_blank');
                                        }

                                        if ($item['link']['nofollow']) {
                                            $this->add_render_attribute($link_key, 'rel', 'nofollow');
                                        }
                                    }
                                    ?>
                                <a <?php $this->print_render_attribute_string($link_key); ?>>
                                    <div class="video-carousel-image">
                                        <?php $this->render_image($settings, $item); ?>
                                        <?php
                                        if (!empty($item['icon']) || (!empty($item['selected_icon']['value']) && $is_new)) :
                                            ?>
                                            <span class="elementor-video-icon">
                                            <?php
                                            if ($is_new || $migrated) {
                                                Icons_Manager::render_icon($item['selected_icon'], ['aria-hidden' => 'true']);
                                            } else { ?>
                                                <i class="<?php echo esc_attr($service['icon']); ?>" aria-hidden="true"></i>
                                            <?php } ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </a>
                                <div class="video-carousel-content">
                                   <div class="elementor-video-title">
                                        <?php $this->print_unescaped_setting('title', 'videocarousel', $videocarousel); ?>
                                    </div>
                                    <div class="elementor-video-description">
                                        <?php $this->print_unescaped_setting('text', 'videocarousel', $videocarousel); ?>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>
                </div>
                <?php $this->get_swiper_navigation(count($settings['videocarousel'])); ?>
            </div>
            <?php
        }
    }
    private function render_image($settings, $item)
    {
        if (!empty($item['video_image']['url'])) :
            ?>
                <?php
            $item['video_image_size'] = $settings['video_image_size'];
            $item['video_image_custom_dimension'] = $settings['video_image_custom_dimension'];
                echo Group_Control_Image_Size::get_attachment_image_html($item, 'video_image');
                ?>
        <?php
        endif;
    }
}

$widgets_manager->register(new Yaglo_Video_Carousel_Popup());
