<?php
/**
 * Import New Yorkers Posts
 * Run this file directly in browser to import all posts
 */

require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

if (!current_user_can('manage_options')) {
    die('You must be logged in as admin');
}

// Helper: Get attachment ID from URL
function get_attachment_id_from_url($url) {
    // Try direct lookup
    $attachment_id = attachment_url_to_postid($url);
    
    if ($attachment_id) {
        return $attachment_id;
    }
    
    // Try with filename only (in case URL domain differs)
    $filename = basename(parse_url($url, PHP_URL_PATH));
    global $wpdb;
    $attachment_id = $wpdb->get_var($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s",
        '%' . $filename
    ));
    
    return $attachment_id ? (int) $attachment_id : null;
}

$json_file = __DIR__ . '/POSTS.json';
$data = json_decode(file_get_contents($json_file), true);

if (!$data || empty($data['posts'])) {
    die('No posts found in JSON');
}

$imported = 0;

foreach ($data['posts'] as $post_data) {
    // Create post
    $post_id = wp_insert_post([
        'post_title'   => $post_data['name'],
        'post_status'  => 'publish',
        'post_type'    => 'new-yorkers',
    ]);

    if (is_wp_error($post_id)) {
        echo "Error creating post: " . $post_data['name'] . "<br>";
        continue;
    }

    // ACF fields
    update_field('name', $post_data['name'], $post_id);
    update_field('secondary_information', $post_data['secondary_information'], $post_id);

    // Flexible content - testimonials
    $t = $post_data['testimonials'];
    $layout = $t['layout'];
    
    $row = ['acf_fc_layout' => $layout];

    if ($layout === 'video') {
        $row['mode'] = $t['mode'] ?? 'url';
        $row['autoplay'] = $t['autoplay'] ?? false;
        $row['video_url'] = $t['video_url'] ?? '';
        $row['plattform'] = $t['plattform'] ?? 'youtube';
        $row['aspect_ratio'] = $t['aspect_ratio'] ?? '9:16';
        $row['poster_default'] = $t['poster_default'] ?? '';
    } elseif ($layout === 'text') {
        $row['text'] = $t['text'] ?? '';
        $row['short_text'] = $t['short_text'] ?? '';
    } elseif ($layout === 'image') {
        // Get attachment ID from URL
        $image_url = $t['image'] ?? '';
        $image_id = get_attachment_id_from_url($image_url);
        
        if ($image_id) {
            $row['image'] = $image_id;
            echo "   → Image found: ID $image_id<br>";
        } else {
            echo "   ⚠ Image NOT found: $image_url<br>";
            $row['image'] = '';
        }
        
        $row['text'] = $t['text'] ?? '';
        $row['short_text'] = $t['short_text'] ?? '';
    }

    update_field('testimonials', [$row], $post_id);

    $imported++;
    echo "✓ Imported: " . $post_data['name'] . "<br>";
}

echo "<br><strong>Done! Imported $imported posts.</strong>";
