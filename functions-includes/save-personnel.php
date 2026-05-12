<?php

add_action('acf/save_post', 'sync_last_name_with_title', 20);
add_action('save_post_personnel', 'sync_last_name_with_title', 20);

function sync_last_name_with_title($post_id) {
    // Evitar autoguardados y revisiones
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    
    // Verificar que sea el post type correcto
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'personnel') return;
    
    // Verificar permisos
    if (!current_user_can('edit_post', $post_id)) return;
    
    // Obtener el valor actual de last_name
    $last_name = get_field('last_name', $post_id);
    
    // Si last_name está vacío, usar el post_title
    if (empty($last_name)) {
        update_field('last_name', $post->post_title, $post_id);
    }
}

?>