<?php get_header(); ?>
<main id="primary">
  <header class="fj-journal-intro">
    <div class="fj-journal-intro__inner">
      <span class="fj-kicker"><?php esc_html_e('FABIUS Editorial', 'fabius-journal'); ?></span>
      <h1><?php esc_html_e('Blog', 'fabius-journal'); ?></h1>
      <p><?php esc_html_e('Stories of precision, craftsmanship and considered design, created for those who understand that time is more than a measure.', 'fabius-journal'); ?></p>
    </div>
  </header>

  <section class="fj-section fj-journal-list">
    <header class="fj-list-heading fj-reveal">
      <h2><?php esc_html_e('Latest stories', 'fabius-journal'); ?></h2>
      <span><?php esc_html_e('The world of FABIUS', 'fabius-journal'); ?></span>
    </header>

    <?php if (have_posts()): ?>
      <div class="fj-grid">
        <?php while (have_posts()): the_post(); ?>
          <article <?php post_class('fj-card fj-reveal'); ?>>
            <a class="fj-card__image" href="<?php the_permalink(); ?>">
              <img src="<?php echo esc_url(fabius_journal_image(get_the_ID(), 'large')); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
            </a>
            <div class="fj-card__body">
              <div class="fj-meta">
                <span><?php echo esc_html(fabius_journal_category()); ?></span>
                <span><?php echo esc_html(get_the_date('d M Y')); ?></span>
              </div>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <?php the_excerpt(); ?>
              <a class="fj-read-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read article', 'fabius-journal'); ?><i aria-hidden="true"></i></a>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <nav class="fj-pagination" aria-label="<?php esc_attr_e('Blog pagination', 'fabius-journal'); ?>"><?php the_posts_pagination(['mid_size' => 1, 'prev_text' => esc_html__('Previous', 'fabius-journal'), 'next_text' => esc_html__('Next', 'fabius-journal')]); ?></nav>
    <?php else: ?>
      <div class="fj-empty"><h2><?php esc_html_e('The first story is being prepared.', 'fabius-journal'); ?></h2></div>
    <?php endif; ?>
  </section>
</main>
<?php get_footer(); ?>
