<?php

require_once dirname(__FILE__) . '/../../../wp-load.php';

if (!current_user_can('manage_options')) {
    http_response_code(403);
    die('No access.');
}

$source = isset($_GET['source']) ? (string) $_GET['source'] : '';
$run = isset($_GET['run']) && $_GET['run'] === '1';
$dir = get_template_directory() . '/acf-json';

header('Content-Type: text/plain; charset=utf-8');
echo "ACF JSON Split-Import\n";
echo "=====================\n";

if ($source === '') {
    echo "Usage: ?source=/absolute/path/to/acf-export.json[&run=1]\n";
    echo "Example: ?source=" . rawurlencode('/Users/rebecakarenmossetto/Desktop/acf-export-2026-05-04.json') . "&run=1\n";
    exit;
}

if (!file_exists($source)) {
    die("Source file not found: $source\n");
}

$raw = file_get_contents($source);
$data = json_decode($raw, true);

if (!is_array($data)) {
    die("Invalid JSON in source.\n");
}

if (isset($data['key'])) {
    $data = [$data];
}

echo "Source: $source\n";
echo "Target: $dir\n";
echo "Mode: " . ($run ? 'RUN (writing files)' : 'DRY RUN (preview only — add &run=1 to write)') . "\n";
echo "Field groups in source: " . count($data) . "\n\n";

if (!is_dir($dir)) {
    if ($run) mkdir($dir, 0755, true);
}

foreach ($data as $fg) {
    if (empty($fg['key'])) {
        echo "  [skip] entry without key\n";
        continue;
    }

    $key = $fg['key'];
    $title = $fg['title'] ?? '(no title)';
    $filename = $key . '.json';
    $filepath = $dir . '/' . $filename;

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
