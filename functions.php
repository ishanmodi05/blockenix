<?php

/**
 * Main theme setup function
 * Adds theme supports and registers navigation menus
 */
function blnx_theme_setup() {
    // Add support for various WordPress features
    add_theme_support('title-tag');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('post-thumbnails');
    add_theme_support('editor-styles');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'blockenix'),
    ]);
}
add_action('after_setup_theme', 'blnx_theme_setup');

// Include required theme files
require_once get_template_directory() . '/inc/enqueue-scripts.php';
require_once get_template_directory() . '/inc/class-mega-menu-walker.php';
require_once get_template_directory() . '/inc/class-footer.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/dynamic-styles.php';
