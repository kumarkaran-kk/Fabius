<?php get_header(); ?>
<main id="primary"><section class="fj-page-hero"><div class="fj-page-hero__inner"><span class="fj-kicker">404</span><h1><?php esc_html_e('This moment has passed.', 'fabius-journal'); ?></h1><p><?php esc_html_e('The story you are looking for may have moved or is no longer available.', 'fabius-journal'); ?></p><a class="fj-read-link" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Return to the Blog', 'fabius-journal'); ?><i></i></a></div></section></main>
<?php get_footer(); ?>
