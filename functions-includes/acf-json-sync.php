<?php

if (!defined('ABSPATH')) exit;

add_filter('acf/settings/save_json', function ($path) {
    if (!empty($GLOBALS['adl_acf_syncing'])) return '';
    return get_template_directory() . '/acf-json';
});

add_filter('acf/settings/load_json', function ($paths) {
    unset($paths[0]);
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
});

add_action('acf/init', function () {
    if (!is_admin()) return;
    if (defined('DOING_AJAX') && DOING_AJAX) return;
    if (!function_exists('acf_import_field_group')) return;

    $dir = get_template_directory() . '/acf-json';
    if (!is_dir($dir)) return;

    $files = glob($dir . '/*.json');
    if (!$files) return;

    $fingerprint = '';
    foreach ($files as $f) {
        $fingerprint .= basename($f) . ':' . filemtime($f) . '|';
    }
    $fingerprint = md5($fingerprint);
    $cached = get_option('adl_acf_json_sync_fp');
    if ($cached === $fingerprint) return;

    global $wpdb;

    $db_groups = $wpdb->get_results("SELECT ID, post_name FROM {$wpdb->posts} WHERE post_type='acf-field-group' AND post_status IN ('publish','acf-disabled')", OBJECT_K);
    $db_keys = [];
    foreach ($db_groups as $row) {
        $db_keys[$row->post_name] = $row->ID;
    }

    $json_keys = [];
    $GLOBALS['adl_acf_syncing'] = true;

    foreach ($files as $file) {
        $raw = file_get_contents($file);
        if ($raw === false) continue;
        $json = json_decode($raw, true);
        if (!is_array($json) || empty($json['key'])) continue;

        $key = $json['key'];
        $json_keys[$key] = true;

        if (isset($db_keys[$key])) {
            $json['ID'] = (int) $db_keys[$key];
        } else {
            unset($json['ID']);
        }

        acf_import_field_group($json);
    }

    foreach ($db_keys as $key => $id) {
        if (isset($json_keys[$key])) continue;
        if (function_exists('acf_delete_field_group')) {
            acf_delete_field_group($id);
        }
    }

    $GLOBALS['adl_acf_syncing'] = false;

    update_option('adl_acf_json_sync_fp', $fingerprint, false);
});
