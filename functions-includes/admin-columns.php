<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * List of custom post types that should display the image column.
 */
const BINKY_IMAGE_COLUMN_POST_TYPES = array('events', 'people');

/**
 * Registers the column hooks for supported post types.
 */
function binky_admin_setup_image_columns()
{
    foreach (BINKY_IMAGE_COLUMN_POST_TYPES as $post_type) {
        add_filter("manage_{$post_type}_posts_columns", 'binky_admin_add_image_column');
        add_action("manage_{$post_type}_posts_custom_column", 'binky_admin_render_image_column', 10, 2);
    }

    add_action('admin_head', 'binky_admin_image_column_styles');
}
add_action('admin_init', 'binky_admin_setup_image_columns');

/**
 * Inserts the thumbnail column immediately after the checkbox column.
 *
 * @param array $columns
 * @return array
 */
function binky_admin_add_image_column($columns)
{
    $new_columns = array();

    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;

        if ($key === 'cb') {
            $new_columns['binky_admin_thumbnail'] = __('Image', 'binky');
        }
    }

    return $new_columns;
}

/**
 * Determines the best image URL and alt text for the given post ID.
 *
 * @param int $post_id
 * @return array{src:string|null,alt:string}
 */
function binky_admin_get_image_for_column($post_id)
{
    $image = null;

    if (function_exists('get_field')) {
        $image = get_field('image', $post_id);
    }

    $attachment_id = 0;
    $src = null;
    $alt = '';

    if (is_array($image)) {
        if (!empty($image['ID'])) {
            $attachment_id = (int) $image['ID'];
        } elseif (!empty($image['id'])) {
            $attachment_id = (int) $image['id'];
        }

        if (!empty($image['sizes']['thumbnail'])) {
            $src = $image['sizes']['thumbnail'];
        } elseif (!empty($image['url'])) {
            $src = $image['url'];
        }

        if (!empty($image['alt'])) {
            $alt = $image['alt'];
        }
    } elseif (is_numeric($image)) {
        $attachment_id = (int) $image;
    } elseif (is_string($image) && filter_var($image, FILTER_VALIDATE_URL)) {
        $src = $image;
    }

    if (!$src && $attachment_id) {
        $thumb = wp_get_attachment_image_src($attachment_id, 'thumbnail');
        if ($thumb) {
            $src = $thumb[0];
        }
    }

    if (!$alt && $attachment_id) {
        $alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
    }

    if (!$src && has_post_thumbnail($post_id)) {
        $thumb_id = get_post_thumbnail_id($post_id);
        $thumb = wp_get_attachment_image_src($thumb_id, 'thumbnail');
        if ($thumb) {
            $src = $thumb[0];
        }
        if (!$alt && $thumb_id) {
            $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
        }
    }

    if (!$alt) {
        $alt = get_the_title($post_id);
    }

    return array(
        'src' => $src,
        'alt' => $alt,
    );
}

/**
 * Renders the custom column content.
 *
 * @param string $column
 * @param int    $post_id
 * @return void
 */
function binky_admin_render_image_column($column, $post_id)
{
    if ($column !== 'binky_admin_thumbnail') {
        return;
    }

    $image = binky_admin_get_image_for_column($post_id);

    if ($image['src']) {
        printf(
            '<span class="binky-admin-thumbnail"><img src="%1$s" alt="%2$s" loading="lazy" /></span>',
            esc_url($image['src']),
            esc_attr($image['alt'])
        );
        return;
    }

    echo '<span class="binky-admin-thumbnail binky-admin-thumbnail--empty"><span class="dashicons dashicons-format-image"></span></span>';
}

/**
 * Adds minimal styling so the thumbs look consistent.
 *
 * @return void
 */
function binky_admin_image_column_styles()
{
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->post_type, BINKY_IMAGE_COLUMN_POST_TYPES, true)) {
        return;
    }

    echo '<style>
        .column-binky_admin_thumbnail { width: 64px; }
        .binky-admin-thumbnail {
            display: inline-flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 4px;
            background: #f6f7f7;
        }
        .binky-admin-thumbnail img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        .binky-admin-thumbnail--empty {
            color: #a0a5aa;
        }
    </style>';
}
