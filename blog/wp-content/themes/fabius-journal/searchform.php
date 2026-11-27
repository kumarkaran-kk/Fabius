<form class="fj-search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="screen-reader-text" for="fj-search"><?php esc_html_e('Search stories', 'fabius-journal'); ?></label>
  <input id="fj-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Search the blog', 'fabius-journal'); ?>">
  <button type="submit"><?php esc_html_e('Search', 'fabius-journal'); ?></button>
</form>
