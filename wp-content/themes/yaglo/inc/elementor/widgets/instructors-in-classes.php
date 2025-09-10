<?php

use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Yaglo_Elementor_Instructors_In_Classes extends Elementor\Widget_Base {

    public function get_name() {
        return 'yaglo-instructors-in-classes';
    }

    public function get_title() {
        return esc_html__('Yaglo Instructors in classes', 'yaglo');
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
        if (!is_singular('yaglo_class')) {
            return;
        }
        $id         = get_the_ID();
        $instructor = yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor', true);

        if (!empty($instructor)) : ?>
            <div class="instructor-social">
                <?php
                echo get_the_post_thumbnail( $instructor, 'yaglo-instructor-grid' );
                ?>

                <div class="instructor-content">
                    <h2 class="entry-title"><a href="<?php the_permalink($instructor); ?>"><?php echo get_the_title($instructor); ?></a></h2>
                    <?php if (!empty(yaglo_get_post_meta($instructor, 'instructor_experience'))): ?>
                        <div class="instructor-experience"><?php echo yaglo_get_post_meta($instructor, 'instructor_experience') ?></div>
                    <?php endif; ?>
                    <div class="excerpt-content"><?php echo wp_trim_words(get_the_excerpt(), 35); ?></div>
                    <?php
                    $social = yaglo_get_post_meta($instructor, 'instructor_repeat_social', true);

                    if (!empty($social)) : ?>
                        <div class="instructor-social-wrap">
                            <?php foreach ((array)$social as $key => $entry): ?>
                                <?php if (isset($entry['social_link'])): ?>
                                    <a class="instructor-social-link instructor-social-link-<?php echo esc_attr($key) ?>" href="<?php echo esc_url($entry['social_link']); ?>">
                                        <span class="screen-reader-text"><?php echo esc_html__('social', '') ?></span>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif;
    }
}

$widgets_manager->register(new Yaglo_Elementor_Instructors_In_Classes());
