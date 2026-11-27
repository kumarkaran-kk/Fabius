<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'fabius-journal'); ?></a>
<header class="fj-header">
  <div class="fj-header__inner">
    <button class="fj-menu-toggle" type="button" aria-label="<?php esc_attr_e('Open navigation', 'fabius-journal'); ?>" aria-expanded="false" aria-controls="fj-drawer"><span></span><span></span></button>
    <a class="fj-brand" href="<?php echo esc_url(fabius_main_site_url()); ?>" aria-label="<?php esc_attr_e('FABIUS home', 'fabius-journal'); ?>">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/fabius-logo.png'); ?>" alt="FABIUS">
      <span><?php esc_html_e('Blog', 'fabius-journal'); ?></span>
    </a>
    <div class="fj-header__actions">
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Blog', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('collections.php')); ?>"><?php esc_html_e('Explore Watches', 'fabius-journal'); ?></a>
    </div>
  </div>
</header>
<aside class="fj-drawer" id="fj-drawer" aria-hidden="true">
  <nav aria-label="<?php esc_attr_e('Main navigation', 'fabius-journal'); ?>">
    <a href="<?php echo esc_url(fabius_main_site_url()); ?>"><?php esc_html_e('Home', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(fabius_main_site_url('house-of-fabius.php')); ?>"><?php esc_html_e('The House of FABIUS', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(fabius_main_site_url('collections.php')); ?>"><?php esc_html_e('Collections', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Blog', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(fabius_main_site_url('contact.php')); ?>"><?php esc_html_e('Contact', 'fabius-journal'); ?></a>
  </nav>
  <div class="fj-drawer__minor">
    <a href="<?php echo esc_url(fabius_main_site_url('mens-watches.php')); ?>"><?php esc_html_e('Resolute / Men', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(fabius_main_site_url('womens-watches.php')); ?>"><?php esc_html_e('Lumina / Women', 'fabius-journal'); ?></a>
    <a href="<?php echo esc_url(fabius_main_site_url('watch-care-guide.php')); ?>"><?php esc_html_e('Watch Care', 'fabius-journal'); ?></a>
  </div>
</aside>
