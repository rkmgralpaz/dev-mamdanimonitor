<?php

if (!defined('ABSPATH')) exit;

add_filter('acf/settings/save_json', function () {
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
    if (!function_exists('acf_get_field_groups')) return;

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

    $seen_keys = [];

    foreach ($files as $file) {
        $raw = file_get_contents($file);
        if ($raw === false) continue;
        $json = json_decode($raw, true);
        if (!is_array($json) || empty($json['key'])) continue;

        $seen_keys[$json['key']] = true;

        $existing = acf_get_field_group($json['key']);
        $needs_import = false;

        if (!$existing) {
            $needs_import = true;
        } else {
            $existing_export = function_exists('acf_prepare_field_group_for_export')
                ? acf_prepare_field_group_for_export($existing)
                : $existing;

            $a = $json;
            $b = $existing_export;
            unset($a['modified'], $b['modified']);

            if (md5(json_encode($a)) !== md5(json_encode($b))) {
                $needs_import = true;
            }
        }

        if ($needs_import) {
            acf_import_field_group($json);
        }
    }

    foreach (acf_get_field_groups() as $fg) {
        if (empty($fg['key']) || isset($seen_keys[$fg['key']])) continue;
        if (!empty($fg['local'])) continue;
        acf_delete_field_group($fg['ID']);
    }

    update_option('adl_acf_json_sync_fp', $fingerprint, false);
});
