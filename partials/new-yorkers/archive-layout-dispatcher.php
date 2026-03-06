<?php
/**
 * Layout Dispatcher for New Yorkers Archive
 * Handles the 3 layout types (1, 2, 4) and their variants.
 */

$row = $args['row'] ?? null;

if (!$row) {
    return;
}

$layout_type = $row['acf_fc_layout'] ?? '';

// Extract item values (Post Object IDs)
$items = array_filter($row, function($k) { 
    return $k !== 'acf_fc_layout'; 
}, ARRAY_FILTER_USE_KEY);
$items = array_values($items);

// Helper to get item diagnostic type (video, image, text)
if (!function_exists('nycc_get_type_label')) {
    function nycc_get_type_label($post_id) {
        if (!$post_id) return 'text';
        if (is_object($post_id)) $post_id = $post_id->ID;
        $terms = get_the_terms($post_id, 'filter-type-ny');
        $slug = ($terms && !is_wp_error($terms)) ? $terms[0]->slug : 'text';
        
        $map = [
            'video' => 'video',
            'image' => 'image',
            'text'  => 'text'
        ];
        
        return $map[$slug] ?? 'text';
    }
}


// 1. Layout 1 Logic
if ($layout_type === 'layout_1' && count($items) >= 3) {
    $t1 = nycc_get_type_label($items[0]);
    $class = "layout-1--" . $t1 . "-2-video";
    ?>
    <div class="row <?php echo esc_attr($class); ?>">
        <div class="subrow-1">
            <div class="item item-1"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[0], 'animate_delay' => 100]); ?></div>
        </div>
        <div class="subrow-2">
            <div class="item item-2"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[1], 'animate_delay' => 200]); ?></div>
            <div class="item item-3"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[2], 'animate_delay' => 300]); ?></div>
        </div>
    </div>
    <?php
}

// 2. Layout 2 Logic
elseif ($layout_type === 'layout_2' && count($items) >= 3) {
    $t1 = nycc_get_type_label($items[0]);
    $t2 = nycc_get_type_label($items[1]);
    $t3 = nycc_get_type_label($items[2]);

    // 2 clases posibles:
    // layout-2--mixed: video + image + text (tipos diferentes)
    // layout-2--same-type: video + 2 textos o video + 2 imágenes (tipos iguales)
    $class = ($t2 !== $t3) ? "layout-2--mixed" : "layout-2--same-type";
    ?>
    <div class="row <?php echo esc_attr($class); ?>">
        <div class="subrow-1 subrow-<?php echo esc_attr($t1); ?>">
            <div class="item item-1"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[0], 'animate_delay' => 100]); ?></div>
        </div>
        <div class="subrow-2 subrow-<?php echo esc_attr($t2); ?>">
            <div class="item item-2"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[1], 'animate_delay' => 200]); ?></div>
        </div>
        <div class="subrow-3 subrow-<?php echo esc_attr($t3); ?>">
            <div class="item item-3"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[2], 'animate_delay' => 300]); ?></div>
        </div>
    </div>
    <?php
}




// 3. Layout 4 Logic
elseif ($layout_type === 'layout_4' && count($items) >= 2) {
    $t1 = nycc_get_type_label($items[0]);
    $t2 = nycc_get_type_label($items[1]);

    if ($t1 === $t2) {
        $type_label = ($t1 === 'image') ? '2-image' : '2-text';
    } else {
        // Order insensitive? Assuming image then text for the label
        $types = [$t1, $t2];
        if (in_array('image', $types) && in_array('text', $types)) {
            $type_label = 'image-text';
        } else {
            $type_label = $t1 . '-' . $t2;
        }
    }
    $class = "layout-4--" . $type_label;
    ?>
    <div class="row <?php echo esc_attr($class); ?>">
        <div class="subrow-1 subrow-<?php echo esc_attr($t1); ?>">
            <div class="item item-1"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[0], 'animate_delay' => 100]); ?></div>
        </div>
        <div class="subrow-2 subrow-<?php echo esc_attr($t2); ?>">
            <div class="item item-2"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[1], 'animate_delay' => 200]); ?></div>
        </div>
    </div>
    <?php
}

// 4. Layout 5 Logic: 1 Video + 1 Text/Image
elseif ($layout_type === 'layout_5' && count($items) >= 2) {
    $t1 = nycc_get_type_label($items[0]); // video
    $t2 = nycc_get_type_label($items[1]); // text or image
    
    $class = "layout-5--video-" . $t2;
    ?>
    <div class="row <?php echo esc_attr($class); ?>">
        <div class="subrow-1 subrow-<?php echo esc_attr($t1); ?>">
            <div class="item item-1"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[0], 'animate_delay' => 100]); ?></div>
        </div>
        <div class="subrow-2 subrow-<?php echo esc_attr($t2); ?>">
            <div class="item item-2"><?php get_template_part('partials/new-yorkers/archive-post-card', null, ['post_id' => $items[1], 'animate_delay' => 200]); ?></div>
        </div>
    </div>
    <?php
}

?>
