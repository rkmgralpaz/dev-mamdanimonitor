<?php

/**
 * Reindex one-off para search-general.
 * Descartable: borrar este archivo cuando termine la validación.
 *
 * Uso:
 *   ?run=1        ejecuta la reindexación
 *   (sin params) modo dry-run, solo muestra qué haría
 */

require_once dirname(__FILE__) . '/../../../wp-load.php';

if (!current_user_can('manage_options')) {
    http_response_code(403);
    die('No access.');
}

$dry_run = !isset($_GET['run']);

header('Content-Type: text/html; charset=utf-8');
echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Reindex Search General</title>';
echo '<style>body{font-family:monospace;padding:24px;line-height:1.5;max-width:900px}h1{font-size:20px}h2{font-size:16px;margin-top:24px;border-bottom:1px solid #ccc;padding-bottom:4px}.ok{color:#0a7}.warn{color:#a70}.muted{color:#888}</style>';
echo '</head><body>';
echo '<h1>Reindex Search General</h1>';

if ($dry_run) {
    echo '<p class="warn">Modo DRY-RUN. No se modifica nada. Agregá <code>?run=1</code> para ejecutar.</p>';
}

echo '<h2>1. Posts-espejo del CPT metapages</h2>';
if (!$dry_run) {
    $created = smr_ensure_metapage_mirrors();
    echo '<p>Posts-espejo creados ahora: <strong>' . (int)$created . '</strong></p>';
} else {
    foreach (smr_get_landing_definitions() as $slug => $def) {
        $exists = smr_get_metapage_id_for_landing($slug);
        echo '<p>' . esc_html($slug) . ' &rarr; ' . ($exists ? '<span class="ok">ya existe (#' . $exists . ')</span>' : '<span class="warn">se creará</span>') . '</p>';
    }
}

echo '<h2>2. Indexación de landings Option Page</h2>';
$landings_processed = 0;
foreach (smr_get_landing_definitions() as $slug => $def) {
    if (!$dry_run) {
        smr_index_landing($slug);
        $landings_processed++;
        echo '<p class="ok">' . esc_html($slug) . ' indexada</p>';
    } else {
        echo '<p class="muted">' . esc_html($slug) . ' (dry-run)</p>';
    }
}

echo '<h2>3. Indexación de CPTs + pages</h2>';
$counts = [];
foreach (smr_get_indexable_cpts() as $cpt) {
    $args = [
        'post_type' => $cpt,
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
    ];
    $ids = get_posts($args);
    $processed = 0;
    $skipped = 0;
    foreach ($ids as $id) {
        if (!smr_should_index_post($id)) {
            $skipped++;
            continue;
        }
        if (!$dry_run) {
            smr_index_post($id);
        }
        $processed++;
    }
    $counts[$cpt] = ['processed' => $processed, 'skipped' => $skipped, 'total' => count($ids)];
    echo '<p>' . esc_html($cpt) . ': <strong>' . $processed . '</strong> indexados';
    if ($skipped) echo ' <span class="muted">(' . $skipped . ' omitidos por home/draft/etc)</span>';
    echo '</p>';
}

echo '<h2>Resumen</h2>';
echo '<p>Modo: ' . ($dry_run ? 'DRY-RUN' : '<span class="ok">EJECUTADO</span>') . '</p>';
$total_indexed = array_sum(array_column($counts, 'processed'));
echo '<p>Total CPTs indexados: <strong>' . $total_indexed . '</strong></p>';
echo '<p>Landings procesadas: <strong>' . $landings_processed . '</strong></p>';

if (!$dry_run) {
    echo '<p class="warn">Cuando termines de validar el search general, podés borrar este archivo (<code>reindex-general.php</code>).</p>';
}

echo '</body></html>';
