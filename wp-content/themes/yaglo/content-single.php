<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="single-content">
        <?php
        /**
         * Functions hooked in to yaglo_single_post_top action
         *
         */
        do_action('yaglo_single_post_top');

        /**
         * Functions hooked in to yaglo_single_post action
         * @see yaglo_post_header         - 10
         * @see yaglo_post_thumbnail - 20
         * @see yaglo_post_content         - 30
         */
        do_action('yaglo_single_post');

        /**
         * Functions hooked in to yaglo_single_post_bottom action
         *
         * @see yaglo_post_taxonomy       - 5
         * @see yaglo_post_nav            - 10
         * @see yaglo_display_comments    - 20
         */
        do_action('yaglo_single_post_bottom');
        ?>

    </div>

</article><!-- #post-## -->
