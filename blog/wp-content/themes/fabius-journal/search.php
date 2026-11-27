<?php get_header(); ?>
<main id="primary">
  <header class="fj-page-hero"><div class="fj-page-hero__inner"><span class="fj-kicker"><?php esc_html_e('Search', 'fabius-journal'); ?></span><h1><?php printf(esc_html__('Results for “%s”', 'fabius-journal'), esc_html(get_search_query())); ?></h1></div></header>
  <section class="fj-section">
    <?php if (have_posts()): ?><div class="fj-grid"><?php while (have_posts()): the_post(); ?><article <?php post_class('fj-card'); ?>><a class="fj-card__image" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(fabius_journal_image(get_the_ID())); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></a><div class="fj-card__body"><div class="fj-meta"><span><?php echo esc_html(fabius_journal_category()); ?></span></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div></article><?php endwhile; ?></div><?php else: ?><div class="fj-empty"><h2><?php esc_html_e('No matching stories found.', 'fabius-journal'); ?></h2><?php get_search_form(); ?></div><?php endif; ?>
  </section>
</main>
<?php get_footer(); ?>
