<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php
	/**
	 * Functions hooked in to yaglo_page action
	 *
	 * @see yaglo_page_header          - 10
	 * @see yaglo_page_content         - 20
	 *
	 */
	do_action( 'yaglo_page' );
	?>
</article><!-- #post-## -->
