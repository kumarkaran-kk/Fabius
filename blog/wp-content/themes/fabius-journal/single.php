<?php get_header(); ?>
<main id="primary">
<?php while (have_posts()): the_post(); ?>
  <?php
    $hero_focus = get_post_meta(get_the_ID(), '_fabius_hero_focus', true);
    $hero_text_position = get_post_meta(get_the_ID(), '_fabius_hero_text_position', true);
    $allowed_focus = ['left top', 'center top', 'right top', 'left center', 'center center', 'right center', 'left bottom', 'center bottom', 'right bottom'];
    if (!in_array($hero_focus, $allowed_focus, true)) $hero_focus = 'center center';
    if (!in_array($hero_text_position, ['left', 'center', 'right'], true)) $hero_text_position = 'center';
  ?>
  <article <?php post_class(); ?>>
    <header class="fj-article-hero fj-article-hero--<?php echo esc_attr($hero_text_position); ?>" style="--fj-article-bg:url('<?php echo esc_url(fabius_journal_image(get_the_ID(), 'full')); ?>');--fj-article-position:<?php echo esc_attr($hero_focus); ?>">
      <div class="fj-article-hero__inner">
        <div class="fj-meta"><span><?php echo esc_html(fabius_journal_category()); ?></span><span><?php echo esc_html(get_the_date('d M Y')); ?></span><span><?php echo esc_html(fabius_journal_reading_time()); ?></span></div>
        <h1><?php the_title(); ?></h1>
        <a class="fj-article-scroll" href="#article-content" aria-label="<?php esc_attr_e('Continue to article', 'fabius-journal'); ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v15M6.5 13.5 12 19l5.5-5.5"/></svg>
        </a>
      </div>
    </header>
    <div class="fj-article-layout" id="article-content">
      <aside class="fj-article-share"><span><?php esc_html_e('FABIUS Blog', 'fabius-journal'); ?></span><span><?php echo esc_html(get_the_date('Y')); ?></span></aside>
      <div class="fj-article-content"><?php the_content(); wp_link_pages(); ?></div>
      <aside class="fj-article-aside"><strong><?php esc_html_e('Filed under', 'fabius-journal'); ?></strong><?php echo wp_kses_post(get_the_category_list('<br>')); ?></aside>
    </div>
  </article>
  <nav class="fj-post-nav" aria-label="<?php esc_attr_e('Previous and next stories', 'fabius-journal'); ?>">
    <div><?php previous_post_link('%link', '<span>' . esc_html__('Previous Story', 'fabius-journal') . '</span><strong>%title</strong>'); ?></div>
    <div><?php next_post_link('%link', '<span>' . esc_html__('Next Story', 'fabius-journal') . '</span><strong>%title</strong>'); ?></div>
  </nav>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
