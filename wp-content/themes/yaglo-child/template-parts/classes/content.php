<article <?php post_class('classes classes-default class-item-gird-v1'); ?>>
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

                <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_price'))): ?>
                    <div class="class-price">
                        <?php echo yaglo_get_post_meta(get_the_ID(), 'yaglo_class_price') ?>
                    </div>
                <?php endif; ?>

                <div class="entry-classes-instructor">
                    <div class="classes-instructor-thumbnail">
                        <?php echo get_the_post_thumbnail(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor'), 'thumbnail'); ?>
                    </div>
                    <div class="classes-instructor-content">
                        <div class="classes-instructor-label"><?php echo esc_html('Teacher:', ''); ?></div>
                        <div class="classes-instructor-title">
                            <a href="<?php the_permalink(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor')); ?>">
                                <?php echo get_the_title(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_instructor')); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="class-meta">
                    <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_lessons'))
                              || !empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_students'))
                              || !empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_time'))
                    ): ?>

                        <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_time'))): ?>
                            <div class="entry-classes-time">
                                <div class="yaglo-class-label"><?php echo esc_html__('Time:', 'yaglo') ?></div>
                                <div class="yaglo-meta-value"> <?php echo yaglo_get_post_meta(get_the_ID(), 'yaglo_class_time', '') ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_lessons'))): ?>
                            <div class="entry-class-lessons">
                                <div class="yaglo-class-label"><?php echo esc_html__('Lessons:', '') ?></div>
                                <div class="yaglo-meta-value"><?php echo sprintf('%s', yaglo_get_post_meta(get_the_ID(), 'yaglo_class_lessons')); ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'yaglo_class_students'))): ?>
                            <div class="entry-students">
                                <div class="yaglo-class-label"><?php echo esc_html__('Students:', '') ?></div>
                                <div class="yaglo-meta-value"><?php echo sprintf('%s', yaglo_get_post_meta(get_the_ID(), 'yaglo_class_students')); ?></div>
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>

                </div>
            </div>
            <div class="more-link-wrap">
                <a class="more-link" href="<?php the_permalink(); ?>">
                    <?php echo esc_html__('Saber mais', '') ?>
                </a>
            </div>

        </div>
    </div>
</article><!-- #post-## -->