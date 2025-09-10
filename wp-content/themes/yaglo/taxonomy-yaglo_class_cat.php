<?php
get_header(); ?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <?php if (have_posts()) : ?>

                <header class="page-header">
                    <?php
                    the_archive_description('<div class="taxonomy-description">', '</div>');
                    ?>
                </header><!-- .page-header -->
                <?php
                $options = yaglo_get_theme_option('class_settings');
                $layout  = isset($options['layout']) ? $options['layout'] : '';
                $class[] = 'archive-class-wrapper';
                $class[] = 'our-class-' . $layout;
                if ($layout == 'list') {
                    $class[] = 'elementor-grid-' . yaglo_get_theme_option('class-columns', 1);
                } else {
                    $class[] = 'elementor-grid-' . yaglo_get_theme_option('class-columns', 3);
                    $class[] = 'elementor-grid-laptop-' . yaglo_get_theme_option('class-columns-laptop', 3);
                    $class[] = 'elementor-grid-tablet-' . yaglo_get_theme_option('class-columns-tablet', 3);
                    $class[] = 'elementor-grid-mobile-' . yaglo_get_theme_option('class-columns-mobile', 2);
                }

                $class = esc_attr(implode(' ', array_unique($class)));
                ?>
                <div class="<?php echo esc_attr($class) ?>">
                    <div class="elementor-grid">
                        <?php
                        while (have_posts()) : the_post();
                            get_template_part('template-parts/classes/content', $layout);
                        endwhile;
                        ?>
                    </div>

                    <?php

                    /**
                     * Functions hooked in to yaglo_loop_after action
                     *
                     * @see yaglo_paging_nav - 10
                     */
                    do_action('yaglo_loop_after');
                    ?>
                </div>
            <?php
            else :
                get_template_part('content', 'none');
            endif;
            ?>
        </main><!-- #main -->
    </div><!-- #primary -->

<?php
do_action('yaglo_sidebar');
get_footer();
