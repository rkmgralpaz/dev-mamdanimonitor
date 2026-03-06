<?php

// -----------------------------------------------------------------------------
// Main navigation flexible layout titles
// Titulares personalizados para los menús principales y secundarios del sitio
// -----------------------------------------------------------------------------
add_filter('acf/fields/flexible_content/layout_title/name=primary_menu', 'main_nav_acf_flex_content_title', 10, 4);
add_filter('acf/fields/flexible_content/layout_title/name=secondary_menu', 'main_nav_acf_flex_content_title', 10, 4);

function main_nav_acf_flex_content_title($title, $field, $layout, $i)
{
    // Builds a readable label for primary/secondary navigation layouts.
    // Construye un rótulo legible para los layouts del menú principal/secundario.
    $layout_title = get_sub_field('title');

    if (empty($layout_title)) {
        $link = get_sub_field('link');
        if (!empty($link) && !empty($link['title'])) {
            $layout_title = $link['title'];
        }
    }

    if (!empty($layout_title)) {
        $title = $layout['label'] . ': ' . esc_html($layout_title);
    }

    return $title;
} // End of navigation title helper. Fin del helper de títulos de navegación.


// -----------------------------------------------------------------------------
// Generic flexible content titles across the site
// Títulos genéricos para otros layouts flexibles del sitio
// -----------------------------------------------------------------------------
add_action('acf/init', function () {
    add_filter('acf/fields/flexible_content/layout_title/name=global_modules', 'general_acf_flex_content_title', 10, 4);
    add_filter('acf/fields/flexible_content/layout_title/name=items', 'general_acf_flex_content_title', 10, 4);
    add_filter('acf/fields/flexible_content/layout_title/name=rows', 'general_acf_flex_content_title', 10, 4);
});

function general_acf_flex_content_title($title, $field, $layout, $i)
{
    // Generates context-aware labels for most flexible content layouts.
    // Genera etiquetas según contexto para la mayoría de los layouts flexibles.
    $tmp_title = $title;
    $title = '';
    $truncate = true;

    if ($text = get_sub_field('code') && !get_sub_field('title')) {
        $code = explode('src=', str_replace("'", '', str_replace('"', '', $text)));
        $title = isset($code[1]) ? $code[1] : '';
    } else if ($text = get_sub_field('title')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if (($header = get_sub_field('header')) && is_array($header)) {
        // Check for header_toggle structure (banner-vertical, etc.)
        $header_toggle = isset($header['header_toggle']) ? $header['header_toggle'] : false;
        $header_fields = isset($header['header_fields']) && is_array($header['header_fields']) ? $header['header_fields'] : [];
        $header_value = (!$header_toggle) ? '' : (!empty($header_fields['title']) ? $header_fields['title'] : (!empty($header_fields['label']) ? $header_fields['label'] : ''));

        // Check for direct title/label structure (long-content, features, etc.)
        if (empty($header_value)) {
            $header_value = !empty($header['title']) ? $header['title'] : (!empty($header['label']) ? $header['label'] : '');
        }

        if ($header_value !== '') {
            $title = str_replace('’', "'", strip_tags($header_value));
        }
    } else if ($text = get_sub_field('tagline')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if ($text = get_sub_field('name')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if ($text = get_sub_field('label')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if ($text = get_sub_field('text')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if ($layout['name'] == 'media' && $text = get_sub_field('video_url')) {
        $title = str_replace('’', "'", strip_tags($text));
    } else if ($text = get_sub_field('url')) {
        $truncate = false;
        $title = str_replace('’', "'", strip_tags($text));
    }

    if ($truncate && strlen($title) > 51) {
        $title = substr($title, 0, 51) . '...';
    }
    if ($title == '') {
        $title = '<b> <span style="color:#aaaaaa">' . $tmp_title . '</span></b>';
    } else {
        $title = '<b><span style="color:#aaaaaa">' . $tmp_title . ':</span></b> ' . $title;
    }

    return str_replace("\'", "'", str_replace("\h", "h", $title));
} // End of generic title generator. Fin del generador de títulos genéricos.
