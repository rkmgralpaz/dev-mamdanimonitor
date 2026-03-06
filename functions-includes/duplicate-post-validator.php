<?php
/**
 * Duplicate Post Validator for New Yorkers Archive
 * Detects and warns about duplicate posts selected in the "rows" flexible content.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle duplicate post validation on the New Yorkers Archive page
 */
function nycc_check_duplicate_yorkers() {
    global $pagenow;

    // Detect if we are on the ACF Options Page
    $is_options_page = (isset($_GET['page']) && $_GET['page'] === 'new-yorkers-archive');
    
    // Get current Post ID if it's a regular page
    $post_id = 0;
    if (isset($_GET['post'])) {
        $post_id = intval($_GET['post']);
    } elseif (isset($_POST['post_ID'])) {
        $post_id = intval($_POST['post_ID']);
    }

    // Determine the identifier to fetch fields from
    $field_id = '';
    if ($is_options_page) {
        $field_id = 'new-yorkers'; // Custom storage identifier
    } elseif ($post_id) {
        $current_post = get_post($post_id);
        if ($current_post && $current_post->post_name === 'new-yorkers-archive') {
            $field_id = $post_id;
        }
    }

    if (!$field_id) {
        return;
    }

    // Get the "rows" flexible content
    $rows = get_field('rows', $field_id);

    if (empty($rows) || !is_array($rows)) {
        return;
    }

    $post_id_map = []; // [post_id => [[row_index, layout_label], ...]]

    // 1. Collect all Post Object IDs from all layouts
    foreach ($rows as $index => $row) {
        $row_num = $index + 1;
        $layout_name = $row['acf_fc_layout'] ?? 'Unknown Layout';
        
        // Recursively find all Post Object values in the row data
        nycc_extract_post_object_ids_from_row($row, $row_num, $layout_name, $post_id_map);
    }

    // 2. Identify duplicates
    $duplicates = array_filter($post_id_map, function($occurrences) {
        return count($occurrences) > 1;
    });

    if (empty($duplicates)) {
        return;
    }

    // Display the Warning Notice
    ?>
    <div class="notice notice-warning is-dismissible">
        <p><strong>⚠️ Duplicate posts detected:</strong></p>
        <ul style="list-style: disc; margin-left: 20px;">
            <?php foreach ($duplicates as $duplicate_id => $occurrences) : 
                $post_title = get_the_title($duplicate_id);
                ?>
                <li style="margin-bottom: 10px;">
                    The post <strong>“<?php echo esc_html($post_title); ?>”</strong> (ID: <?php echo $duplicate_id; ?>) is selected <?php echo count($occurrences); ?> times:
                    <ul style="list-style: circle; margin-left: 20px; margin-top: 5px;">
                        <?php foreach ($occurrences as $occ) : ?>
                            <li>Row <?php echo $occ['row']; ?> (layout: <?php echo esc_html(nycc_format_layout_name($occ['layout'])); ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}
add_action('admin_notices', 'nycc_check_duplicate_yorkers');

/**
 * Helper function to recursively find Post Object values in a row
 */
function nycc_extract_post_object_ids_from_row($data, $row_num, $layout_name, &$map) {
    if (!is_array($data)) {
        return;
    }

    foreach ($data as $key => $value) {
        // Skip layout identifier
        if ($key === 'acf_fc_layout') continue;

        if (is_array($value)) {
            // Recurse into groups or nested fields
            nycc_extract_post_object_ids_from_row($value, $row_num, $layout_name, $map);
        } elseif (is_numeric($value)) {
            // POTENTIAL POST OBJECT
            // We assume that if it's a number and we aren't sure of the field type, we check if it's a new-yorker post
            if (get_post_type($value) === 'new-yorkers') {
                $map[$value][] = [
                    'row' => $row_num,
                    'layout' => $layout_name
                ];
            }
        } elseif ($value instanceof WP_Post) {
            // POST OBJECT RETURN FORMAT IS OBJECT
            if ($value->post_type === 'new-yorkers') {
                $map[$value->ID][] = [
                    'row' => $row_num,
                    'layout' => $layout_name
                ];
            }
        }
    }
}

/**
 * Format layout machine name to a more readable label
 */
function nycc_format_layout_name($name) {
    // Replace underscores/hyphens and capitalize
    $label = str_replace(['_', '-'], ' ', $name);
    return ucwords($label);
}
