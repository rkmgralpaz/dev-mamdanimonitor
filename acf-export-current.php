<?php

require_once dirname(__FILE__) . '/../../../wp-load.php';

if (!current_user_can('manage_options')) {
    http_response_code(403);
    die('No access.');
}

if (!function_exists('acf_get_field_groups')) {
    die('ACF Pro is not active.');
}

$run = isset($_GET['run']) && $_GET['run'] === '1';
$dir = get_template_directory() . '/acf-json';

if (!is_dir($dir)) {
    if (!mkdir($dir, 0755, true)) {
        die('Could not create acf-json directory.');
    }
}

$field_groups = acf_get_field_groups();

header('Content-Type: text/plain; charset=utf-8');
echo "ACF JSON Export\n";
echo "================\n";
echo "Target: $dir\n";
echo "Mode: " . ($run ? 'RUN (writing files)' : 'DRY RUN (preview only — add ?run=1 to write)') . "\n\n";

if (empty($field_groups)) {
    echo "No field groups found.\n";
    exit;
}

foreach ($field_groups as $fg) {
    $key = $fg['key'];
    $title = $fg['title'];
    $filename = $key . '.json';
    $filepath = $dir . '/' . $filename;

    $fg['fields'] = acf_get_fields($fg);

    foreach (['ID', 'local', '_valid'] as $strip) {
        if (isset($fg[$strip])) unset($fg[$strip]);
    }

    $json = json_encode($fg, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    echo sprintf("%-50s -> %s\n", $title, $filename);

    if ($run) {
        file_put_contents($filepath, $json);
    }
}

echo "\nDone.\n";
echo "Files written: " . ($run ? count($field_groups) : 0) . "\n";
