<?php
get_header(); ?>
    <div id="primary" class="content">
        <main id="main" class="site-main">
            <div class="error-404 not-found" style="background-image:url(<?php echo get_theme_file_uri('assets/images/404/404-bg.png') ?>)">
                <div class="page-content">
                    <div class="page-header">
                        <div class="img-404-top">
                            <img src="<?php echo get_theme_file_uri('assets/images/404/404.png') ?>" alt="<?php echo esc_attr__('404 Page not found', 'yaglo') ?>">
                        </div>
                        <h2 class="error-subtitle">
                            <?php esc_html_e('Oops! That Page Can’t Be Found.', 'yaglo'); ?>
                        </h2>
                        <div class="error-text">
                            <span><?php esc_html_e("The Page you are looking for doesn't exitst or an other error occured. Go to", 'yaglo') ?>
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="go-back"><?php esc_html_e('Home Page', 'yaglo'); ?>
                            </a></span>
                        </div>
                    </div><!-- .page-content -->
                </div><!-- .error-404 -->
        </main><!-- #main -->
    </div><!-- #primary -->
<?php
get_footer();



