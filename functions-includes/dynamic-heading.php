<?php

if (!defined('ABSPATH')) {
    exit;
}

// get_dynamic_heading
// ------------------------------
function get_dynamic_heading($title, $heading_tag, $classes = '', $attributes = [])
{
    if (!$title) {
        return '';
    }

    if ($heading_tag && $heading_tag !== 'none') {
        $heading_tag = str_replace('header-', '', $heading_tag);
    } else {
        $heading_tag = null;
    }

    $attr_string = '';
    foreach ($attributes as $key => $value) {
        $attr_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
    }

    ob_start();
?>
    <?php if ($heading_tag): ?>
        <<?php echo esc_html($heading_tag); ?> class="<?php echo esc_attr($classes); ?>" <?php echo $attr_string; ?>>
            <?php echo wp_kses_post($title); ?>
        </<?php echo esc_html($heading_tag); ?>>
    <?php else: ?>
        <div class="<?php echo esc_attr($classes); ?>" <?php echo $attr_string; ?>>
            <?php echo wp_kses_post($title); ?>
        </div>
    <?php endif; ?>
<?php
    return ob_get_clean();
}
