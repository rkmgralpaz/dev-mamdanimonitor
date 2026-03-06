<?php
/**
 * Individual Post Card for New Yorkers Archive
 * Receives 'post_id' and renders the appropriate testimonial layout.
 */

$post_id = $args['post_id'] ?? 0;
$animate_delay = $args['animate_delay'] ?? 0;

if (!$post_id) {
    return;
}

$name = get_field('name', $post_id);
$secondary_information = get_field('secondary_information', $post_id);
$testimonials = get_field('testimonials', $post_id);

if (empty($testimonials)) {
    return;
}

// Get the first testimonial layout
$testimonial = $testimonials[0];
$layout = $testimonial['acf_fc_layout'] ?? '';

global $theme_num;
global $valid_combinations;

// Dispatch to the correct testimonial partials
if ($layout === 'video') {
    get_template_part('partials/new-yorkers/testimonial-video', null, [
        'testimonial' => $testimonial,
        'name' => $name,
        'secondary_information' => $secondary_information,
        'post_id' => $post_id,
        'animate_delay' => $animate_delay
    ]);
} elseif ($layout === 'image') {
    get_template_part('partials/new-yorkers/testimonial-image', null, [
        'testimonial' => $testimonial,
        'name' => $name,
        'secondary_information' => $secondary_information,
        'post_id' => $post_id,
        'animate_delay' => $animate_delay,
        'theme'=> $valid_combinations[$theme_num],
        'cursor' => $valid_combinations[$theme_num]['theme'] == 'theme--1' && $valid_combinations[$theme_num]['mode'] == 'theme--mode-bright' ? 'dark' : 'light'
    ]);
    $theme_num ++;
} elseif ($layout === 'text') {
    get_template_part('partials/new-yorkers/testimonial-text', null, [
        'testimonial' => $testimonial,
        'name' => $name,
        'secondary_information' => $secondary_information,
        'post_id' => $post_id,
        'animate_delay' => $animate_delay,
        'theme'=> $valid_combinations[$theme_num],
        'cursor' => $valid_combinations[$theme_num]['theme'] == 'theme--1' && $valid_combinations[$theme_num]['mode'] == 'theme--mode-bright' ? 'dark' : 'light'
    ]);
    $theme_num ++;
}
if($theme_num >= count($valid_combinations)):
    $theme_num = 0;
endif;