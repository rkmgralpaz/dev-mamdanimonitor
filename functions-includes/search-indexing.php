<?php

/**
 * Indexación automática con FULLTEXT para búsqueda en statements y personnel.
 * Indexa título + campos ACF. Se usa en archive-statements.php y archive-personnel.php
 */

add_action('save_post', 'auto_index_post_content', 10, 3);
add_action('acf/save_post', 'auto_index_post_content_acf', 20);

function auto_index_post_content($post_id, $post = null, $update = null)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $post_type = get_post_type($post_id);
    if (!in_array($post_type, ['statements', 'personnel'])) return;

    index_post_searchable_content($post_id);
}

function auto_index_post_content_acf($post_id)
{
    $post_type = get_post_type($post_id);
    if (!in_array($post_type, ['statements', 'personnel'])) return;

    index_post_searchable_content($post_id);
}

function index_post_searchable_content($post_id)
{
    $searchable_content = '';

    $searchable_content .= get_the_title($post_id) . ' ';

    $fields = get_fields($post_id);

    if ($fields) {
        foreach ($fields as $field_name => $field_value) {
            if (is_array($field_value) || is_object($field_value)) continue;

            $clean_value = strip_tags($field_value);
            $searchable_content .= $clean_value . ' ';
        }
    }

    $searchable_content = strtolower(trim(preg_replace('/\s+/', ' ', $searchable_content)));

    update_post_meta($post_id, '_searchable_content', $searchable_content);
}

function create_fulltext_index()
{
    global $wpdb;

    $index_exists = $wpdb->get_results("
        SHOW INDEX FROM {$wpdb->postmeta} 
        WHERE Key_name = 'searchable_fulltext'
    ");

    if (empty($index_exists)) {
        $wpdb->query("
            ALTER TABLE {$wpdb->postmeta} 
            ADD FULLTEXT searchable_fulltext (meta_value)
        ");
        return true;
    }

    return false;
}

add_action('after_switch_theme', 'create_fulltext_index');

add_action('init', function () {
    $index_created = get_option('fulltext_index_created', false);

    if (!$index_created) {
        $result = create_fulltext_index();
        if ($result) {
            update_option('fulltext_index_created', true);
        }
    }
}, 999);

function reindex_all_posts($post_type = 'statements')
{
    if (!in_array($post_type, ['statements', 'personnel'])) {
        return 0;
    }

    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => -1,
        'post_status' => 'publish'
    );

    $posts = get_posts($args);

    foreach ($posts as $post) {
        index_post_searchable_content($post->ID);
    }

    return count($posts);
}

// Usar en una página o post: [reindex_posts type="statements"]
add_shortcode('reindex_posts', function ($atts) {
    if (!current_user_can('manage_options')) {
        return 'Permisos insuficientes';
    }

    $atts = shortcode_atts(array(
        'type' => 'statements'
    ), $atts);

    if (!in_array($atts['type'], ['statements', 'personnel'])) {
        return "Error: Solo 'statements' o 'personnel'";
    }

    $count = reindex_all_posts($atts['type']);

    return "Reindexados {$count} posts de {$atts['type']}";
});
