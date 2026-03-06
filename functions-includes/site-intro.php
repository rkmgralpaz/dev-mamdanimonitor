<?php
/**
 * Site intro (home only)
 * 
 * ⚠️ IMPORTANTE:
 * - PHP NO decide si la intro se muestra
 * - PHP NO lee cookies
 * - El HTML debe ser estable para el cache de Pantheon
 * - La visibilidad se controla SOLO desde JS
 */

/**
 * Render de la intro (solo en home)
 */
add_action('wp_body_open', function () {

    if (!is_front_page()) {
        return;
    }

    get_template_part('partials/site-intro');

});

/**
 * Agrega la clase has-intro al <html> (solo en home)
 */
add_filter('language_attributes', function ($output) {

    if (!is_front_page()) {
        return $output;
    }

    if (strpos($output, 'class=') !== false) {
        return preg_replace(
            '/class="([^"]*)"/',
            'class="$1 has-intro"',
            $output
        );
    }

    return $output . ' class="has-intro"';
});


?>