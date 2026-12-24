<?php
// Enqueue Scripts and Styles
function blnx_enqueue_assets() {
    $version = wp_get_theme(get_template())->get('Version');
    $fonts   = blnx_google_fonts_url();

    if ($fonts) {
        wp_enqueue_style('blnx-fonts', $fonts, [], null);
    }

    wp_enqueue_style('blnx-main-css', get_template_directory_uri() . '/assets/css/main.css', [], $version);
    wp_add_inline_style('blnx-main-css', blnx_dynamic_css());

    wp_enqueue_script('blnx-mega-menu', get_template_directory_uri() . '/assets/js/mega-menu.js', [], $version, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'blnx_enqueue_assets');
