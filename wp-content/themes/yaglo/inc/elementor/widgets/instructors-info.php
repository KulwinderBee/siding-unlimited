<?php

use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Yaglo_Elementor_Instructors_Info extends Elementor\Widget_Base {

    public function get_name() {
        return 'yaglo-instructors-info';
    }

    public function get_title() {
        return esc_html__('Yaglo Instructors Info', 'yaglo');
    }

    public function get_categories() {
        return array('yaglo-addons');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'yaglo'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'width',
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
                    '{{WRAPPER}} img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'height',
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
                'size_units'     => ['px', 'vh'],
                'range'          => [
                    'px' => [
                        'min' => 1,
                        'max' => 900,
                    ],
                    'vh' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'      => [
                    '{{WRAPPER}} img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label'      => esc_html__('Border Radius', 'yaglo'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        if (!is_singular('yaglo_instructor')) {
            return;
        }
        $id         = get_the_ID();
        $experience = yaglo_get_post_meta(get_the_ID(), 'instructor_experience', true);
        $social     = yaglo_get_post_meta(get_the_ID(), 'instructor_repeat_social', true);
        the_title('<h2 class="alpha entry-title">', '</h2>');
        if (!empty($social)) : ?>
            <div class="instructor-experience"><?php echo esc_html($experience); ?></div>

        <?php endif;
        if (!empty($social)) : ?>
            <div class="instructor-social">
                <?php foreach ((array)$social as $key => $entry): ?>
                    <?php if (isset($entry['social_link'])): ?>
                        <a class="instructor-social-link instructor-social-link-<?php echo esc_attr($key) ?>" href="<?php echo esc_url($entry['social_link']); ?>">
                            <span class="screen-reader-text"><?php echo esc_html__('social', '') ?></span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}

$widgets_manager->register(new Yaglo_Elementor_Instructors_Info());
