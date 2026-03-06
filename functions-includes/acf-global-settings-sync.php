<?php

/**
 * ACF Global Settings Sync for Events
 * 
 * Sincroniza un campo ACF auxiliar con la configuración global de eventos.
 * Syncs an ACF auxiliary field with global event settings.
 * 
 * @package Binky
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load global setting value into event post field
 * Carga el valor de configuración global en el campo del post de evento
 * 
 * Displays the global value in the event post admin form. This ensures
 * that the auxiliary field always shows the current global setting.
 * 
 * Muestra el valor global en el formulario del post (admin). Esto asegura
 * que el campo auxiliar siempre muestre la configuración global actual.
 * 
 * @param mixed  $value   The current field value / El valor actual del campo
 * @param int    $post_id The post ID / El ID del post
 * @param array  $field   The field array / El array del campo
 * @return mixed The global setting value or original value / El valor de configuración global o el valor original
 */
add_filter('acf/load_value/name=single_settings_layout_aux', function ($value, $post_id, $field) {
    // Only apply to events post type / Solo aplicar al post type events
    if (get_post_type($post_id) !== 'events') {
        return $value;
    }

    // Get global event settings / Obtener configuraciones globales de eventos
    $opts = get_field('single_settings', 'events_settings');

    // Return global layout or fallback to current value
    // Retornar layout global o usar el valor actual como fallback
    return $opts['single_settings_layout'] ?? $value;
}, 10, 3);

/**
 * Prevent overwriting global setting on save
 * Evita sobreescribir la configuración global al guardar
 * 
 * When someone saves an event post, this filter ensures the auxiliary
 * field always reverts to the global setting, preventing accidental overrides.
 * 
 * Cuando alguien guarda un post de evento, este filtro asegura que el campo
 * auxiliar siempre vuelva a la configuración global, evitando sobreescrituras accidentales.
 * 
 * @param mixed  $value   The value to be saved / El valor a guardar
 * @param int    $post_id The post ID / El ID del post
 * @param array  $field   The field array / El array del campo
 * @return mixed The global setting value or original value / El valor de configuración global o el valor original
 */
add_filter('acf/update_value/name=single_settings_layout_aux', function ($value, $post_id, $field) {
    // Only apply to events post type / Solo aplicar al post type events
    if (get_post_type($post_id) !== 'events') {
        return $value;
    }

    // Get global event settings / Obtener configuraciones globales de eventos
    $opts = get_field('single_settings', 'events_settings');

    // Force global value on save / Forzar valor global al guardar
    return $opts['single_settings_layout'] ?? $value;
}, 10, 3);

/**
 * Make field read-only in admin
 * Hacer el campo solo lectura en admin
 * 
 * Disables the field in the admin interface to clearly indicate
 * that it's controlled by global settings and cannot be edited per-post.
 * 
 * Deshabilita el campo en la interfaz admin para indicar claramente
 * que está controlado por configuraciones globales y no puede editarse por post.
 * 
 * @param array $field The field array / El array del campo
 * @return array Modified field array / Array del campo modificado
 */
add_filter('acf/prepare_field/name=single_settings_layout_aux', function ($field) {
    // Only apply to events post type / Solo aplicar al post type events
    if (get_post_type() !== 'events') {
        return $field;
    }

    // Disable field to make it read-only / Deshabilitar campo para hacerlo solo lectura
    $field['disabled'] = 1;

    return $field;
});
