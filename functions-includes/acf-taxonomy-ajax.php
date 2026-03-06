<?php

/**
 * ACF Taxonomy AJAX Handlers
 * 
 * Maneja las peticiones AJAX para cargar términos de taxonomía
 * y proporciona los datos necesarios para los scripts JavaScript
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Encola scripts y localiza datos para el admin
 * Se agrega al hook existente my_admin_enqueue_scripts en functions.php
 */
function acf_taxonomy_localize_scripts()
{
    // Solo ejecutar si los scripts están encolados
    if (!wp_script_is('acf-taxonomy-simple', 'enqueued') && !wp_script_is('acf-dynamic-taxonomy-repeater', 'enqueued')) {
        $theme_uri = get_template_directory_uri();
        $version = function_exists('num_version') ? num_version() : '1.0';

        // SCRIPTS TEMPORALMENTE DESHABILITADOS - Causan interferencia
        // TODO: Necesitamos identificadores únicos para los campos

        /*
        // Script simple para taxonomía
        wp_enqueue_script(
            'acf-taxonomy-simple',
            $theme_uri . '/js/acf-taxonomy-simple.js',
            array('jquery', 'acf-input'),
            $version,
            true
        );

        // Script para repeater dinámico
        wp_enqueue_script(
            'acf-dynamic-taxonomy-repeater',
            $theme_uri . '/js/acf-dynamic-taxonomy-repeater.js',
            array('jquery', 'acf-input'),
            $version,
            true
        );
        */

        // Script FIX para campos de taxonomía en repeaters
        // TEMPORALMENTE DESHABILITADO - causa interferencia
        /*
        wp_enqueue_script(
            'acf-taxonomy-repeater-fix',
            $theme_uri . '/js/acf-taxonomy-repeater-fix.js',
            array('jquery', 'acf-input'),
            $version,
            true
        );
        */
    }

    // Localizar datos para acf-taxonomy-simple.js
    wp_localize_script('acf-taxonomy-simple', 'acfTaxData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('acf_taxonomy_nonce'),
    ));

    // Localizar datos para acf-dynamic-taxonomy-repeater.js
    wp_localize_script('acf-dynamic-taxonomy-repeater', 'acfDtrData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('acf_dtr_nonce'),
        'strings' => array(
            'loading' => __('Cargando términos...', 'binky'),
            'selectTaxonomy' => __('— Selecciona taxonomía primero —', 'binky'),
            'noTerms' => __('No hay términos disponibles', 'binky'),
        )
    ));
}
add_action('acf/input/admin_enqueue_scripts', 'acf_taxonomy_localize_scripts', 20);

/**
 * AJAX Handler: Obtiene términos de una taxonomía (para acf-taxonomy-simple.js)
 */
function acf_get_taxonomy_terms_ajax()
{
    // Verificar nonce
    check_ajax_referer('acf_taxonomy_nonce', 'nonce');

    // Obtener taxonomía
    $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field($_POST['taxonomy']) : '';

    if (empty($taxonomy) || !taxonomy_exists($taxonomy)) {
        wp_send_json_error(array(
            'message' => __('Taxonomía no válida', 'binky')
        ));
    }

    // Obtener términos
    $terms = get_terms(array(
        'taxonomy' => $taxonomy,
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ));

    if (is_wp_error($terms)) {
        wp_send_json_error(array(
            'message' => $terms->get_error_message()
        ));
    }

    // Formatear términos para Select2
    $formatted_terms = array();
    foreach ($terms as $term) {
        $formatted_terms[] = array(
            'value' => $term->term_id,
            'label' => $term->name,
        );
    }

    wp_send_json_success(array(
        'terms' => $formatted_terms,
        'count' => count($formatted_terms)
    ));
}
add_action('wp_ajax_acf_get_taxonomy_terms', 'acf_get_taxonomy_terms_ajax');

/**
 * AJAX Handler: Obtiene términos con jerarquía (para acf-dynamic-taxonomy-repeater.js)
 */
function acf_dtr_get_terms_ajax()
{
    // Verificar nonce
    check_ajax_referer('acf_dtr_nonce', 'nonce');

    // Obtener taxonomía
    $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field($_POST['taxonomy']) : '';

    if (empty($taxonomy) || !taxonomy_exists($taxonomy)) {
        wp_send_json_error(array(
            'message' => __('Taxonomía no válida', 'binky')
        ));
    }

    // Obtener términos con jerarquía
    $terms = get_terms(array(
        'taxonomy' => $taxonomy,
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
        'hierarchical' => true,
    ));

    if (is_wp_error($terms)) {
        wp_send_json_error(array(
            'message' => $terms->get_error_message()
        ));
    }

    // Formatear términos con jerarquía
    $formatted_terms = acf_format_hierarchical_terms($terms, $taxonomy);

    wp_send_json_success(array(
        'terms' => $formatted_terms,
        'count' => count($formatted_terms)
    ));
}
add_action('wp_ajax_acf_dtr_get_terms', 'acf_dtr_get_terms_ajax');

/**
 * Formatea términos jerárquicos con indentación
 * 
 * @param array $terms Lista de términos
 * @param string $taxonomy Nombre de la taxonomía
 * @param int $parent_id ID del término padre (para recursión)
 * @param int $level Nivel de profundidad (para indentación)
 * @return array Términos formateados
 */
function acf_format_hierarchical_terms($terms, $taxonomy, $parent_id = 0, $level = 0)
{
    $formatted = array();

    foreach ($terms as $term) {
        if ($term->parent == $parent_id) {
            // Agregar indentación visual si es hijo
            $indent = str_repeat('— ', $level);

            $formatted[] = array(
                'value' => $term->term_id,
                'label' => $indent . $term->name,
                'parent' => $term->parent,
                'level' => $level,
            );

            // Buscar hijos recursivamente
            $children = acf_format_hierarchical_terms($terms, $taxonomy, $term->term_id, $level + 1);
            if (!empty($children)) {
                $formatted = array_merge($formatted, $children);
            }
        }
    }

    return $formatted;
}

/**
 * Obtiene todas las taxonomías públicas para usar en ACF
 * 
 * @return array Array de taxonomías formateadas
 */
function acf_get_public_taxonomies()
{
    $taxonomies = get_taxonomies(array(
        'public' => true,
    ), 'objects');

    $formatted = array();
    foreach ($taxonomies as $taxonomy) {
        $formatted[$taxonomy->name] = $taxonomy->label;
    }

    return $formatted;
}
