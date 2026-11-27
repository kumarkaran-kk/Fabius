<footer class="fj-footer">
  <div class="fj-footer__main">
    <section class="fj-footer__brand">
      <a href="<?php echo esc_url(fabius_main_site_url()); ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/fabius-logo.png'); ?>" alt="FABIUS"></a>
      <p><?php esc_html_e('Where time becomes legacy. Discover stories of precision, design and defining moments.', 'fabius-journal'); ?></p>
    </section>
    <nav class="fj-footer__column" aria-label="<?php esc_attr_e('The House', 'fabius-journal'); ?>">
      <h2><?php esc_html_e('The House', 'fabius-journal'); ?></h2>
      <a href="<?php echo esc_url(fabius_main_site_url('house-of-fabius.php')); ?>"><?php esc_html_e('Our Story', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('our-philosophy.php')); ?>"><?php esc_html_e('Our Philosophy', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('craftsmanship.php')); ?>"><?php esc_html_e('Craftsmanship', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('art-of-timekeeping.php')); ?>"><?php esc_html_e('The Art of Timekeeping', 'fabius-journal'); ?></a>
    </nav>
    <nav class="fj-footer__column" aria-label="<?php esc_attr_e('Collections', 'fabius-journal'); ?>">
      <h2><?php esc_html_e('Collections', 'fabius-journal'); ?></h2>
      <a href="<?php echo esc_url(fabius_main_site_url('collections.php')); ?>"><?php esc_html_e('All Collections', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('mens-watches.php')); ?>"><?php esc_html_e('Resolute / Men', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('womens-watches.php')); ?>"><?php esc_html_e('Lumina / Women', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Blog', 'fabius-journal'); ?></a>
    </nav>
    <nav class="fj-footer__column" aria-label="<?php esc_attr_e('Client Care', 'fabius-journal'); ?>">
      <h2><?php esc_html_e('Client Care', 'fabius-journal'); ?></h2>
      <a href="<?php echo esc_url(fabius_main_site_url('watch-care-guide.php')); ?>"><?php esc_html_e('Watch Care Guide', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('warranty-service.php')); ?>"><?php esc_html_e('Warranty & Service', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('faqs.php')); ?>"><?php esc_html_e('FAQs', 'fabius-journal'); ?></a>
      <a href="<?php echo esc_url(fabius_main_site_url('contact.php')); ?>"><?php esc_html_e('Contact Us', 'fabius-journal'); ?></a>
    </nav>
  </div>
  <div class="fj-footer__bottom">
    <span>&copy; <?php echo esc_html(wp_date('Y')); ?> FABIUS. <?php esc_html_e('All rights reserved.', 'fabius-journal'); ?></span>
    <div class="fj-socials">
      <a href="https://www.instagram.com/fabius_ofc/" target="_blank" rel="noopener noreferrer">Instagram</a>
      <a href="https://x.com/Fabius_Ofc" target="_blank" rel="noopener noreferrer">X</a>
      <a href="https://www.youtube.com/@Fabius_ofc" target="_blank" rel="noopener noreferrer">YouTube</a>
      <a href="https://www.linkedin.com/company/fabiusofficial" target="_blank" rel="noopener noreferrer">LinkedIn</a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
