<article <?php post_class('classes classes-default class-item-gird-v2'); ?>>
    <div class="classes-inner">
        <?php if (has_post_thumbnail()) : ?>
            <div class="classes-post-thumbnail">
                <?php the_post_thumbnail('yaglo-class-grid'); ?>

            </div><!-- .post-thumbnail -->

        <?php endif; ?>
        <div class="classes-content">
            <div class="classes-content-inner">
                <?php  the_terms(get_the_ID(), 'yaglo_class_cat','<div class="classes-cat">', ', ', '</div>'); ?>
                <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

                <div class="excerpt-content"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></div>

                <div class="entry-classes-instructor">
                    <div class="classes-instructor-thumbnail">
                        <?php echo get_the_post_thumbnail(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor'), 'thumbnail'); ?>
                    </div>
                    <div class="classes-instructor-content">
                        <div class="classes-instructor-label"><?php echo esc_html('Professora:', ''); ?></div>
                        <div class="classes-instructor-title">
                            <a href="<?php the_permalink(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor')); ?>">
                                <?php echo get_the_title(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor')); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="more-link-wrap">
                    <a class="more-link" href="<?php the_permalink(); ?>">
                        <?php echo esc_html__('Saber mais', '') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</article><!-- #post-## -->