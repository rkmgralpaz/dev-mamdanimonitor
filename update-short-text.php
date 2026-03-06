<?php
/**
 * Update short_text field for existing New Yorkers posts
 * Run this file directly in browser
 */

require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

if (!current_user_can('manage_options')) {
    die('You must be logged in as admin');
}

$json_file = __DIR__ . '/POSTS.json';
$data = json_decode(file_get_contents($json_file), true);

if (!$data || empty($data['posts'])) {
    die('No posts found in JSON');
}

$updated = 0;
$not_found = 0;

foreach ($data['posts'] as $post_data) {
    $name = $post_data['name'];
    $short_text = $post_data['testimonials']['short_text'] ?? '';
    
    // Skip if no short_text in JSON
    if (empty($short_text)) {
        continue;
    }
    
    // Find post by title (name)
    $posts = get_posts([
        'post_type' => 'new-yorkers',
        'post_status' => 'publish',
        'title' => $name,
        'posts_per_page' => 1,
    ]);
    
    if (empty($posts)) {
        echo "⚠ Post not found: $name<br>";
        $not_found++;
        continue;
    }
    
    $post_id = $posts[0]->ID;
    
    // Get current testimonials
    $testimonials = get_field('testimonials', $post_id);
    
    if (empty($testimonials) || !is_array($testimonials)) {
        echo "⚠ No testimonials for: $name<br>";
        continue;
    }
    
    // Update short_text in first row
    $testimonials[0]['short_text'] = $short_text;
    
    // Save back
    update_field('testimonials', $testimonials, $post_id);
    
    $updated++;
    echo "✓ Updated short_text for: $name<br>";
}

echo "<br><strong>Done! Updated $updated posts. Not found: $not_found</strong>";
