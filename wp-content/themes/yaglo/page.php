<?php

get_header(); ?>

	<div id="primary">
		<main id="main" class="site-main">

			<?php
			while ( have_posts() ) :
				the_post();

				do_action( 'yaglo_page_before' );

				get_template_part( 'content', 'page' );

				/**
				 * Functions hooked in to yaglo_page_after action
				 *
				 * @see yaglo_display_comments - 10
				 */
				do_action( 'yaglo_page_after' );

			endwhile; // End of the loop.
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
//do_action( 'yaglo_sidebar' );
get_footer();
