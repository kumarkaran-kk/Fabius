<?php get_header(); ?>
<main id="primary">
  <header class="fj-page-hero"><div class="fj-page-hero__inner"><span class="fj-kicker"><?php esc_html_e('FABIUS Blog', 'fabius-journal'); ?></span><h1><?php the_archive_title(); ?></h1><?php the_archive_description('<p>', '</p>'); ?></div></header>
  <section class="fj-section">
    <?php if (have_posts()): ?><div class="fj-grid">
      <?php while (have_posts()): the_post(); ?>
        <article <?php post_class('fj-card fj-reveal'); ?>>
          <a class="fj-card__image" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(fabius_journal_image(get_the_ID())); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></a>
          <div class="fj-card__body"><div class="fj-meta"><span><?php echo esc_html(fabius_journal_category()); ?></span><span><?php echo esc_html(get_the_date('d M Y')); ?></span></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a class="fj-read-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Continue', 'fabius-journal'); ?><i></i></a></div>
        </article>
      <?php endwhile; ?>
    </div><nav class="fj-pagination"><?php the_posts_pagination(['prev_text' => '←', 'next_text' => '→']); ?></nav><?php else: ?><div class="fj-empty"><h2><?php esc_html_e('No stories found.', 'fabius-journal'); ?></h2></div><?php endif; ?>
  </section>
</main>
<?php get_footer(); ?>
