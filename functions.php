<?php

function custom_theme_setup() {
    // Register menu location
    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);

    // Featured images
    add_theme_support('post-thumbnails');
    add_image_size('card-thumb', 360, 200, true);
    add_image_size('hero-large', 1140, 600, true);
    add_image_size('hero-small', 480, 270, true);
}
add_action('after_setup_theme', 'custom_theme_setup');

// Load CSS + JS
function mytheme_scripts() {
    wp_enqueue_style('mytheme-style', get_stylesheet_uri());
    wp_enqueue_script('mytheme-js', get_template_directory_uri() . '/theme.js', array(), false, true);

    wp_localize_script('mytheme-js', 'themeData', [
        'url' => get_template_directory_uri()
    ]);
}
add_action('wp_enqueue_scripts', 'mytheme_scripts');

// Register a primary sidebar for right rail widgets
function mytheme_sidebars() {
    register_sidebar([
        'name'          => __('Primary Sidebar', 'onespaceAI-theme3'),
        'id'            => 'primary-sidebar',
        'description'   => __('Right sidebar on blog pages', 'onespaceAI-theme3'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'mytheme_sidebars');

/* ======================= DYNAMIC POST META HELPERS ======================= */
// Increment post views with a simple cookie guard to reduce double counts
function onespace_count_post_view($post_id) {
    if (empty($post_id) || is_user_logged_in()) { // optional: skip logged-in to reduce noise
        // You can remove the is_user_logged_in() check if you want to count all
    }

    $cookie_key = 'onespace_viewed_' . $post_id;
    if (isset($_COOKIE[$cookie_key])) {
        return; // already counted in this browser window for a period
    }

    $views = (int) get_post_meta($post_id, 'onespace_post_views', true);
    $views++;
    update_post_meta($post_id, 'onespace_post_views', $views);

    // Set a short-lived cookie to avoid rapid re-counts (12 hours)
    setcookie($cookie_key, '1', time() + 60 * 60 * 12, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
}

function onespace_maybe_count_view() {
    if (is_singular('post')) {
        onespace_count_post_view(get_the_ID());
    }
}
add_action('template_redirect', 'onespace_maybe_count_view');

function onespace_get_post_views($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    return (int) get_post_meta($post_id, 'onespace_post_views', true);
}

function onespace_estimated_reading_time($post_id = null, $wpm = 200) {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field('post_content', $post_id);
    $content = wp_strip_all_tags(strip_shortcodes($content));
    $word_count = str_word_count($content);
    $minutes = max(1, ceil($word_count / max(1, (int) $wpm)));
    return $minutes;
}

// Render compact meta block that can be reused (optional)
function onespace_render_post_meta($post_id = null, $args = []) {
    $post_id = $post_id ?: get_the_ID();
    $defaults = [
        'show_author'   => true,
        'show_date'     => true,
        'show_updated'  => false,
        'show_views'    => true,
        'show_read'     => true,
        'show_comments' => false,
        'date_format'   => get_option('date_format')
    ];
    $args = wp_parse_args($args, $defaults);

    $author_id    = get_post_field('post_author', $post_id);
    $avatar_html  = get_avatar($author_id, 34, '', '', ['class' => 'meta-avatar']);
    $author_name  = get_the_author_meta('display_name', $author_id);
    $published    = get_the_date($args['date_format'], $post_id);
    $updated      = get_the_modified_date($args['date_format'], $post_id);
    $views        = onespace_get_post_views($post_id);
    $read_minutes = onespace_estimated_reading_time($post_id);
    $comments     = get_comments_number($post_id);

    $base_uri = esc_url(get_template_directory_uri() . '/assets/images/');

    // Determine if updated date is different
    $show_updated_final = $args['show_updated'] && $updated !== $published;

    ob_start();
    echo '<div class="post-meta" role="list" aria-label="Post metadata">';
    if ($args['show_author']) {
        echo '<span class="meta-item meta-author" role="listitem">'
            . $avatar_html
            . '<span class="meta-text">' . esc_html($author_name) . '</span>'
            . '</span>';
    }
    if ($args['show_date']) {
        echo '<span class="meta-item meta-date" role="listitem">'
            . '<img class="meta-icon" src="' . $base_uri . 'schedule.png" alt="Published date" loading="lazy" />'
            . '<span class="meta-label">Published:</span> '
            . '<time datetime="' . esc_attr(get_the_date('c', $post_id)) . '" class="meta-value">' . esc_html($published) . '</time>'
            . '</span>';
    }
    if ($show_updated_final) {
        echo '<span class="meta-item meta-updated" role="listitem">'
            . '<img class="meta-icon" src="' . $base_uri . 'updated.png" alt="Updated date" loading="lazy" />'
            . '<span class="meta-label">Updated:</span> '
            . '<time datetime="' . esc_attr(get_the_modified_date('c', $post_id)) . '" class="meta-value">' . esc_html($updated) . '</time>'
            . '</span>';
    }
    if ($args['show_views']) {
        echo '<span class="meta-item meta-views" role="listitem">'
            . '<img class="meta-icon" src="' . $base_uri . 'view.png" alt="Views" loading="lazy" />'
            . '<span class="meta-value">' . esc_html(number_format_i18n($views)) . ' Views</span>'
            . '</span>';
    }
    if ($args['show_read']) {
        echo '<span class="meta-item meta-read" role="listitem">'
            . '<img class="meta-icon" src="' . $base_uri . 'stopwatch.png" alt="Estimated reading time" loading="lazy" />'
            . '<span class="meta-value">' . esc_html($read_minutes) . ' min read</span>'
            . '</span>';
    }
    if ($args['show_comments']) {
        echo '<span class="meta-item meta-comments" role="listitem">'
            . '<span class="meta-value">' . esc_html(number_format_i18n($comments)) . ' comments</span>'
            . '</span>';
    }
    echo '</div>';
    return ob_get_clean();
}

