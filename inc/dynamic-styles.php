<?php
/**
 * Styles that follow the Customizer settings.
 * Added to the page as inline CSS by blnx_enqueue_assets().
 */

/** Fonts every device already has. Key: the CSS value. */
function blnx_system_fonts() {
    return [
        'system-ui, sans-serif'  => 'System UI',
        'Arial, sans-serif'      => 'Arial',
        'Helvetica, sans-serif'  => 'Helvetica',
        'Georgia, serif'         => 'Georgia',
        'Times New Roman, serif' => 'Times New Roman',
    ];
}

/** Popular Google Fonts. No API key is needed to use them. */
function blnx_google_fonts() {
    $names = [
        'Barlow', 'Bitter', 'Cabin', 'DM Sans', 'DM Serif Display', 'EB Garamond', 'Fira Sans', 'Figtree', 'IBM Plex Sans', 'Inter',
        'Josefin Sans', 'Karla', 'Lato', 'Libre Baskerville', 'Lora', 'Manrope', 'Merriweather', 'Montserrat', 'Mulish', 'Noto Sans',
        'Noto Serif', 'Nunito', 'Open Sans', 'Oswald', 'Playfair Display', 'Plus Jakarta Sans', 'Poppins', 'PT Sans', 'PT Serif', 'Quicksand',
        'Raleway', 'Roboto', 'Roboto Slab', 'Rubik', 'Source Sans 3', 'Source Serif 4', 'Space Grotesk', 'Ubuntu', 'Work Sans',
    ];

    return apply_filters('blnx_google_fonts', array_combine($names, $names));
}

/** Only allow fonts from the two lists. */
function blnx_sanitize_font($value) {
    return isset(blnx_system_fonts()[$value]) || isset(blnx_google_fonts()[$value]) ? $value : 'system-ui, sans-serif';
}

/** The chosen font as a safe CSS value. */
function blnx_font_stack($setting, $default) {
    $font = blnx_sanitize_font(get_theme_mod($setting, $default));

    return isset(blnx_google_fonts()[$font]) ? '"' . $font . '", system-ui, sans-serif' : $font;
}

/** Address of the Google Fonts stylesheet, or an empty string when none is needed. */
function blnx_google_fonts_url() {
    $families = [];

    foreach (['body_font_family' => 'Arial, sans-serif', 'heading_font_family' => 'system-ui, sans-serif'] as $setting => $default) {
        $font = blnx_sanitize_font(get_theme_mod($setting, $default));
        if (isset(blnx_google_fonts()[$font])) {
            $families[$font] = 'family=' . str_replace(' ', '+', $font) . ':wght@400;700';
        }
    }

    return $families ? 'https://fonts.googleapis.com/css2?' . implode('&', $families) . '&display=swap' : '';
}

/** Default sizes and line heights, shared with the Customizer. */
function blnx_heading_sizes() {
    return ['h1' => 32, 'h2' => 28, 'h3' => 24, 'h4' => 20, 'h5' => 18, 'h6' => 16];
}

function blnx_dynamic_css() {
    $color = function ($setting, $default) {
        return sanitize_hex_color(get_theme_mod($setting, $default)) ?: $default;
    };
    $number = function ($setting, $default) {
        $value = (float) get_theme_mod($setting, $default);
        return $value > 0 ? $value : $default;
    };

    $css  = '.site-header{background-color:' . $color('header_bg_color', '#222222') . '}';
    $css .= '.site-logo a,.mobile-menu-toggle{color:' . $color('menu_text_color', '#ffffff') . '}';
    $css .= '.menu>li>a{background-color:' . $color('menu_bg_color', '#222222') . ';color:' . $color('menu_text_color', '#ffffff') . '}';
    $css .= '.menu>li>a:hover,.menu>li:focus-within>a{background-color:' . $color('menu_hover_bg_color', '#444444') . ';color:' . $color('menu_hover_text_color', '#ffffff') . '}';
    $css .= '.custom-width{max-width:' . absint($number('blockenix_custom_width', 1200)) . 'px;margin:0 auto}';
    $css .= '.site-footer{background:' . $color('footer_background_color', '#222222') . '}';
    $css .= 'body{color:' . $color('global_text_color', '#333333') . ';font-family:' . blnx_font_stack('body_font_family', 'Arial, sans-serif') . ';font-size:' . $number('body_font_size', 16) . 'px;line-height:' . $number('body_line_height', 1.6) . '}';
    $css .= 'h1,h2,h3,h4,h5,h6{color:' . $color('global_primary_color', '#222222') . ';font-family:' . blnx_font_stack('heading_font_family', 'system-ui, sans-serif') . '}';

    foreach (blnx_heading_sizes() as $tag => $size) {
        $css .= $tag . '{font-size:' . $number($tag . '_font_size', $size) . 'px;line-height:' . $number($tag . '_line_height', 1.2) . '}';
    }

    return $css;
}
