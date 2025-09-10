<article <?php post_class('instructor instructor-default instructor-item-gird'); ?>>
    <div class="instructor-inner">
        <?php if (has_post_thumbnail()) : ?>
            <div class="instructor-post-thumbnail">
                <?php the_post_thumbnail('yaglo-instructor-grid'); ?>
            </div><!-- .post-thumbnail -->
        <?php endif; ?>
        <div class="instructor-content">
            <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php if (!empty(yaglo_get_post_meta(get_the_ID(), 'instructor_experience'))): ?>
                <div class="instructor-experience"><?php echo yaglo_get_post_meta(get_the_ID(), 'instructor_experience') ?></div>
            <?php endif; ?>

            <?php
            $social = yaglo_get_post_meta(get_the_ID(), 'instructor_repeat_social', true);

            if (!empty($social)) : ?>
                <div class="instructor-social-wrap">
                    <?php foreach ((array)$social as $key => $entry): ?>
                        <?php if (isset($entry['social_link'])): ?>
                            <a class="instructor-social-link teacher-social-link-<?php echo esc_attr($key) ?>" href="<?php echo esc_url($entry['social_link']); ?>">
                                <span class="screen-reader-text"><?php echo esc_html__('social', '') ?></span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</article><!-- #post-## -->
