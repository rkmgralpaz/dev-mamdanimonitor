<?php

/**
 * Dynamic Event Fields Generator
 * 
 * Genera campos WYSIWYG dinámicos para el CPT 'events' 
 * basados en un repeater configurado en la página de opciones 'events-settings'
 * 
 * ORDEN FIJO DE CAMPOS:
 * - Location (menu_order: 6)
 * - Campos dinámicos (menu_order: 7, 8, 9... según cantidad)
 * - Blurb (menu_order: 7 + total_campos_dinámicos)
 * - Content y resto de campos después de Blurb
 * 
 * Los campos dinámicos SIEMPRE estarán entre Location y Blurb,
 * sin importar cuántos campos se agreguen después.
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Crear/actualizar/eliminar campos automáticamente cuando se guarda el repeater
 */
add_action('acf/save_post', function ($post_id) {
    // Solo ejecutar en la página de opciones
    if ($post_id !== 'events_settings' && $post_id !== 'options') {
        return;
    }

    if (!function_exists('get_field') || !function_exists('acf_update_field')) {
        return;
    }

    // Obtener el repeater actual
    $custom_boxes = get_field('single_settings_custom_event_boxes', 'events_settings');

    if (!is_array($custom_boxes)) {
        $custom_boxes = array();
    }

    // Obtener todos los campos dinámicos existentes del field group
    $existing_dynamic_fields = get_posts(array(
        'post_type' => 'acf-field',
        'post_parent' => 6855, // Field group Events CPT
        'posts_per_page' => -1,
        'post_status' => 'any',
    ));

    // Filtrar solo los campos que empiezan con "field_dynamic_box_"
    $existing_dynamic_fields = array_filter($existing_dynamic_fields, function ($field) {
        return strpos($field->post_name, 'field_dynamic_box_') === 0;
    });

    // Crear array de field_keys del repeater actual
    $current_field_keys = array();
    foreach ($custom_boxes as $box) {
        if (!empty($box['field_name'])) {
            $field_key = binky_sanitize_field_key($box['field_name']);
            $current_field_keys[] = 'field_dynamic_box_' . $field_key;
        }
    }

    $created_count = 0;
    $updated_count = 0;
    $deleted_count = 0;
    $skipped_count = 0;
    $debug_log = array(); // Para debugging

    // PASO 0: Reordenar TODOS los campos para hacer espacio
    // Los campos dinámicos SIEMPRE van entre Location (6) y Blurb (7)
    $total_dynamic_fields = count($current_field_keys);

    $debug_log[] = "INICIO - Total campos dinámicos a crear/mantener: {$total_dynamic_fields}";
    $debug_log[] = "Campos dinámicos existentes: " . count($existing_dynamic_fields);

    // Obtener TODOS los campos del grupo (excepto dinámicos)
    $all_fields_in_group = get_posts(array(
        'post_type' => 'acf-field',
        'post_parent' => 6855,
        'posts_per_page' => -1,
        'post_status' => 'any',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ));

    $debug_log[] = "Total campos en el grupo: " . count($all_fields_in_group);
    $debug_log[] = "";
    $debug_log[] = "ESTADO ACTUAL DE TODOS LOS CAMPOS:";
    foreach ($all_fields_in_group as $field) {
        $is_dynamic = strpos($field->post_name, 'field_dynamic_box_') === 0 ? '.' : '';
        $debug_log[] = "   {$is_dynamic} {$field->post_excerpt} (order: {$field->menu_order}, key: {$field->post_name})";
    }

    // Separar campos estáticos de dinámicos
    $static_fields = array();
    foreach ($all_fields_in_group as $field) {
        // Si NO es dinámico, es estático
        if (strpos($field->post_name, 'field_dynamic_box_') !== 0) {
            $static_fields[] = $field;
        }
    }

    $debug_log[] = "";
    $debug_log[] = " REORDENANDO CAMPOS ESTÁTICOS (después de location order 6):";
    // Reordenar todos los campos estáticos que están después de menu_order 6 (location)
    $new_order_offset = 7 + $total_dynamic_fields;
    $debug_log[] = "   Los estáticos empezarán en: {$new_order_offset}";

    foreach ($static_fields as $field) {
        if ($field->menu_order > 6) {
            $old_order = $field->menu_order;
            $new_order = $field->menu_order + ($total_dynamic_fields - count($existing_dynamic_fields));
            // Si es mayor a 6, moverlo después de los dinámicos
            if ($new_order < $new_order_offset) {
                $new_order = $new_order_offset;
                $new_order_offset++;
            }

            wp_update_post(array(
                'ID' => $field->ID,
                'menu_order' => $new_order,
            ));
            $debug_log[] = "   {$field->post_excerpt}: {$old_order} → {$new_order}";
        }
    }

    // Reordenar TODOS los campos dinámicos existentes
    if ($total_dynamic_fields > 0) {
        $debug_log[] = "";
        $debug_log[] = " REORDENANDO CAMPOS DINÁMICOS EXISTENTES:";
        $order_index = 0;
        foreach ($existing_dynamic_fields as $dynamic_field) {
            $new_order = 7 + $order_index;
            $old_order = $dynamic_field->menu_order;
            if ($old_order != $new_order) {
                wp_update_post(array(
                    'ID' => $dynamic_field->ID,
                    'menu_order' => $new_order,
                ));
                $debug_log[] = "    {$dynamic_field->post_excerpt}: {$old_order} → {$new_order}";
            } else {
                $debug_log[] = "    {$dynamic_field->post_excerpt}: ya en {$new_order}";
            }
            $order_index++;
        }
    }

    // PASO 1: Crear o actualizar campos del repeater
    $debug_log[] = "";
    $debug_log[] = "PASO 1: CREAR/ACTUALIZAR CAMPOS DEL REPEATER:";

    foreach ($custom_boxes as $box) {
        if (empty($box['field_name'])) {
            $debug_log[] = " Box sin field_name";
            continue;
        }

        $field_name = $box['field_name'];
        $field_key = binky_sanitize_field_key($field_name);
        $field_label = !empty($box['field_label']) ? $box['field_label'] : ucfirst($field_name);

        $debug_log[] = "Procesando: '{$field_name}' → key: '{$field_key}'";

        // Verificar si ya existe
        $existing = acf_get_field('field_dynamic_box_' . $field_key);

        if ($existing) {
            $debug_log[] = "   Ya existe field_dynamic_box_{$field_key}";
            // Actualizar label si cambió
            if ($existing['label'] !== $field_label) {
                $existing['label'] = $field_label;
                acf_update_field($existing);
                $updated_count++;
                $debug_log[] = "   Label actualizado: '{$field_label}'";
            } else {
                $skipped_count++;
                $debug_log[] = "   Sin cambios";
            }
            continue;
        }

        $debug_log[] = "   Creando campo nuevo...";

        // Crear campo nuevo
        $field_data = array(
            'key' => 'field_dynamic_box_' . $field_key,
            'label' => $field_label,
            'name' => 'box_' . $field_key,
            'type' => 'wysiwyg',
            'parent' => 'group_68e7a77eb2d10',
            'instructions' => '',
            'required' => 0,
            'wrapper' => array(
                'width' => '50',
                'class' => '',
                'id' => '',
            ),
            'default_value' => '',
            'tabs' => 'visual',
            'toolbar' => 'bold_italic_link',
            'media_upload' => 0,
            'delay' => 0,
        );

        $result = acf_update_field($field_data);

        $debug_log[] = "   acf_update_field result: " . ($result ? 'SUCCESS' : 'FAILED');

        if ($result) {
            // Actualizar el post_parent
            $field_post = get_page_by_path('field_dynamic_box_' . $field_key, OBJECT, 'acf-field');

            $debug_log[] = "   get_page_by_path result: " . ($field_post ? "ID {$field_post->ID}" : 'NOT FOUND');

            if ($field_post) {
                // Calcular menu_order: Location está en 6, dinámicos empiezan en 7
                $dynamic_order = 7 + $created_count;

                wp_update_post(array(
                    'ID' => $field_post->ID,
                    'post_parent' => 6855,
                    'menu_order' => $dynamic_order,
                ));
                $debug_log[] = "    Post parent: 6855 | menu_order: {$dynamic_order}";
            } else {
                $debug_log[] = "   ERROR: No se encontró el post del campo";
            }

            $created_count++;
        } else {
            // $debug_log[] = "    ERROR: acf_update_field falló";
        }
    }

    // PASO 2: Eliminar campos que ya no están en el repeater
    foreach ($existing_dynamic_fields as $field_post) {
        // Si el campo no está en la lista actual, eliminarlo
        if (!in_array($field_post->post_name, $current_field_keys)) {
            wp_delete_post($field_post->ID, true); // true = eliminar permanentemente
            $deleted_count++;
        }
    }

    // Display messages
    $messages = array();

    if ($created_count > 0) {
        $messages[] = "{$created_count} field(s) created";
    }
    if ($updated_count > 0) {
        $messages[] = "{$updated_count} field(s) updated";
    }
    if ($deleted_count > 0) {
        $messages[] = "{$deleted_count} field(s) deleted";
    }
    if ($skipped_count > 0) {
        $messages[] = "{$skipped_count} field(s) unchanged";
    }

    if (!empty($messages)) {
        set_transient('binky_fields_sync_notice', implode(' | ', $messages), 30);
    }

    // Save debug log
    if (!empty($debug_log)) {
        set_transient('binky_fields_debug_log', $debug_log, 60);
    }
}, 20);

/**
 * Mostrar mensajes de admin
 */
add_action('admin_notices', function () {
    $sync_notice = get_transient('binky_fields_sync_notice');
    $debug_log = get_transient('binky_fields_debug_log');

    if ($sync_notice) {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>' . $sync_notice . '</strong></p>';
        echo '</div>';
        delete_transient('binky_fields_sync_notice');
    }

    // Debug log desactivado - descomentar para debugging
    /*
    if ($debug_log && !empty($debug_log)) {
        echo '<div class="notice notice-info is-dismissible" style="max-height: 400px; overflow-y: auto;">';
        echo '<p><strong>Debug Log:</strong></p>';
        echo '<pre style="font-size: 11px; line-height: 1.4;">';
        foreach ($debug_log as $line) {
            echo esc_html($line) . "\n";
        }
        echo '</pre>';
        echo '</div>';
        delete_transient('binky_fields_debug_log');
    }
    */
});

/**
 * Sanitiza el nombre del campo para usarlo como key
 * Convierte "Price Details" en "price_details"
 * 
 * @param string $name Nombre original del campo
 * @return string Nombre sanitizado
 */
function binky_sanitize_field_key($name)
{
    // Convertir a minúsculas
    $sanitized = strtolower($name);

    // Reemplazar espacios y caracteres especiales por guión bajo
    $sanitized = preg_replace('/[^a-z0-9]+/', '_', $sanitized);

    // Eliminar guiones bajos al inicio y final
    $sanitized = trim($sanitized, '_');

    return $sanitized;
}

/**
 * Helper function para obtener el valor de una box dinámica
 * 
 * Uso: binky_get_event_box('price', $post_id);
 * 
 * @param string $box_name Nombre de la box (sin el prefijo 'box_')
 * @param int|null $post_id ID del post (null para post actual)
 * @return mixed Valor del campo
 */
function binky_get_event_box($box_name, $post_id = null)
{
    $field_key = binky_sanitize_field_key($box_name);
    return get_field('box_' . $field_key, $post_id);
}

/**
 * Helper function para obtener todas las boxes configuradas
 * 
 * @return array Array de nombres de boxes configuradas
 */
function binky_get_configured_event_boxes()
{
    $custom_boxes = get_field('single_settings_custom_event_boxes', 'events_settings');

    if (!$custom_boxes || !is_array($custom_boxes)) {
        return array();
    }

    $box_names = array();
    foreach ($custom_boxes as $box) {
        if (!empty($box['field_name'])) {
            $box_names[] = $box['field_name'];
        }
    }

    return $box_names;
}
