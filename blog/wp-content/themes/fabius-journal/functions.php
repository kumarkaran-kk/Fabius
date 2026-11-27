<?php
if (!defined('ABSPATH')) exit;

function fabius_journal_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('style.css');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['journal' => __('Blog navigation', 'fabius-journal')]);
}
add_action('after_setup_theme', 'fabius_journal_setup');

function fabius_journal_assets(): void {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('fabius-journal-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap', [], null);
    wp_enqueue_style('fabius-journal', get_stylesheet_uri(), ['fabius-journal-fonts'], $version);
    wp_enqueue_script('fabius-journal', get_template_directory_uri() . '/assets/js/theme.js', [], $version, true);
}
add_action('wp_enqueue_scripts', 'fabius_journal_assets');

function fabius_main_site_url(string $path = ''): string {
    if (defined('FABIUS_MAIN_SITE_URL') && FABIUS_MAIN_SITE_URL) {
        $base = untrailingslashit(FABIUS_MAIN_SITE_URL);
    } else {
        $base = preg_replace('~/blog$~i', '', untrailingslashit(home_url('/')));
    }
    return $base . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

function fabius_journal_image(int $post_id, string $size = 'large'): string {
    if (has_post_thumbnail($post_id)) return (string) get_the_post_thumbnail_url($post_id, $size);
    $fallbacks = ['journal-resolute.webp', 'journal-lumina.webp', 'journal-craft.jpg'];
    return get_template_directory_uri() . '/assets/images/' . $fallbacks[$post_id % count($fallbacks)];
}

function fabius_journal_category(int $post_id = 0): string {
    $categories = get_the_category($post_id ?: get_the_ID());
    return $categories ? $categories[0]->name : __('Blog', 'fabius-journal');
}

function fabius_journal_reading_time(int $post_id = 0): string {
    $content = get_post_field('post_content', $post_id ?: get_the_ID());
    $words = str_word_count(wp_strip_all_tags((string) $content));
    return sprintf(_n('%d minute read', '%d minute read', max(1, (int) ceil($words / 220)), 'fabius-journal'), max(1, (int) ceil($words / 220)));
}

function fabius_journal_excerpt_length(): int { return 28; }
add_filter('excerpt_length', 'fabius_journal_excerpt_length');

add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

function fabius_journal_hero_meta_box(): void {
    add_meta_box(
        'fabius-journal-hero',
        __('Article Hero Composition', 'fabius-journal'),
        'fabius_journal_hero_meta_box_html',
        'post',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'fabius_journal_hero_meta_box');

function fabius_journal_hero_meta_box_html(WP_Post $post): void {
    $focus = get_post_meta($post->ID, '_fabius_hero_focus', true) ?: 'center center';
    $text_position = get_post_meta($post->ID, '_fabius_hero_text_position', true) ?: 'center';
    $focus_options = [
        'left top' => __('Top left', 'fabius-journal'),
        'center top' => __('Top centre', 'fabius-journal'),
        'right top' => __('Top right', 'fabius-journal'),
        'left center' => __('Centre left', 'fabius-journal'),
        'center center' => __('Centre', 'fabius-journal'),
        'right center' => __('Centre right', 'fabius-journal'),
        'left bottom' => __('Bottom left', 'fabius-journal'),
        'center bottom' => __('Bottom centre', 'fabius-journal'),
        'right bottom' => __('Bottom right', 'fabius-journal'),
    ];
    wp_nonce_field('fabius_journal_save_hero', 'fabius_journal_hero_nonce');
    ?>
    <p><label for="fabius-hero-focus"><strong><?php esc_html_e('Image focal point', 'fabius-journal'); ?></strong></label></p>
    <select id="fabius-hero-focus" name="fabius_hero_focus" style="width:100%">
      <?php foreach ($focus_options as $value => $label): ?>
        <option value="<?php echo esc_attr($value); ?>" <?php selected($focus, $value); ?>><?php echo esc_html($label); ?></option>
      <?php endforeach; ?>
    </select>
    <p class="description"><?php esc_html_e('Choose the area containing the watch or primary subject.', 'fabius-journal'); ?></p>
    <p><label for="fabius-hero-text"><strong><?php esc_html_e('Heading position', 'fabius-journal'); ?></strong></label></p>
    <select id="fabius-hero-text" name="fabius_hero_text_position" style="width:100%">
      <option value="left" <?php selected($text_position, 'left'); ?>><?php esc_html_e('Bottom left', 'fabius-journal'); ?></option>
      <option value="center" <?php selected($text_position, 'center'); ?>><?php esc_html_e('Bottom centre', 'fabius-journal'); ?></option>
      <option value="right" <?php selected($text_position, 'right'); ?>><?php esc_html_e('Bottom right', 'fabius-journal'); ?></option>
    </select>
    <?php
}

function fabius_journal_save_hero_meta(int $post_id): void {
    if (!isset($_POST['fabius_journal_hero_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fabius_journal_hero_nonce'])), 'fabius_journal_save_hero')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $allowed_focus = ['left top', 'center top', 'right top', 'left center', 'center center', 'right center', 'left bottom', 'center bottom', 'right bottom'];
    $focus = isset($_POST['fabius_hero_focus']) ? sanitize_text_field(wp_unslash($_POST['fabius_hero_focus'])) : 'center center';
    $text_position = isset($_POST['fabius_hero_text_position']) ? sanitize_key(wp_unslash($_POST['fabius_hero_text_position'])) : 'center';
    update_post_meta($post_id, '_fabius_hero_focus', in_array($focus, $allowed_focus, true) ? $focus : 'center center');
    update_post_meta($post_id, '_fabius_hero_text_position', in_array($text_position, ['left', 'center', 'right'], true) ? $text_position : 'center');
}
add_action('save_post_post', 'fabius_journal_save_hero_meta');

function fabius_journal_gtm_head(): void {
    $id = defined('FABIUS_GTM_ID') ? FABIUS_GTM_ID : 'GTM-KWKXW7HG';
    if (!$id || is_admin() || wp_get_environment_type() === 'local') return;
    ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js($id); ?>');</script>
    <!-- End Google Tag Manager -->
    <?php
}
add_action('wp_head', 'fabius_journal_gtm_head', 1);

function fabius_journal_gtm_body(): void {
    $id = defined('FABIUS_GTM_ID') ? FABIUS_GTM_ID : 'GTM-KWKXW7HG';
    if (!$id || is_admin() || wp_get_environment_type() === 'local') return;
    echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr($id) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
}
add_action('wp_body_open', 'fabius_journal_gtm_body', 1);
