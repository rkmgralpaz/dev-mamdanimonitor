<?php
/**
 * Single template
 * - Modo normal (SEO)
 * - Modo fetch (?mode=fetch) para overlay
 */

defined('ABSPATH') || exit;

/**
 * Detectar modo fetch
 */
$is_fetch = isset($_GET['mode']) && $_GET['mode'] === 'fetch';

/**
 * Seguridad:
 * Si es fetch pero no estamos en una single → 404
 */
if ($is_fetch && !is_singular()) {
    status_header(404);
    exit;
}

/**
 * Obtener el post resuelto por WP
 */
$post = get_post();
if (!$post) {
    status_header(404);
    exit;
}

/**
 * Resolver partial según CPT
 */
$post_type = get_post_type($post);
$partial   = "partials/single/{$post_type}";

/**
 * Fallback
 */
if (!locate_template("{$partial}.php")) {
    $partial = 'partials/single/default';
}

/**
 * ============================
 * MODO FETCH (overlay)
 * ============================
 */
if ($is_fetch) {

    setup_postdata($post);

    /**
     * SOLO contenido
     * Nada de header / footer
     */
    get_template_part(
        $partial,
        null,
        [
            'post' => $post,
            'is_fetch' => true,
        ]
    );

    wp_reset_postdata();
    exit; // ⛔ CRÍTICO
}

/**
 * ============================
 * MODO NORMAL (SEO)
 * ============================
 */

get_header();
?>

    <?php
    setup_postdata($post);

    get_template_part(
        $partial,
        null,
        [
            'post' => $post,
            'is_fetch' => false,
        ]
    );

    wp_reset_postdata();
    ?>

<?php
get_footer();


?>