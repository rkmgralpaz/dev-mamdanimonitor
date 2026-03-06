<?php
/**
 * PHP Stubs for IDE / Static Analysis
 * This file is NOT loaded by the theme. It exists only to provide function signatures 
 * and silence "Unknown function" errors in IDEs that don't have the WordPress core 
 * or ACF source indexed.
 */

if (false) {
    // WordPress Core Functions
    function get_header($name = null, $args = []) {}
    function get_footer($name = null, $args = []) {}
    function get_template_part($slug, $name = null, $args = []) {}
    function get_post_type($post = null) {}
    function get_post($post = null, $output = 'OBJECT', $filter = 'raw') {}
    function get_the_title($post = 0) {}
    function get_permalink($post = 0, $leavename = false) {}
    function get_the_terms($post, $taxonomy) {}
    function get_term_by($field, $value, $taxonomy = '', $output = 'OBJECT', $filter = 'raw') {}
    function wp_is_post_revision($post) {}
    function wp_is_post_autosave($post) {}
    function wp_set_object_terms($object_id, $terms, $taxonomy, $append = false) {}
    function wp_kses_post($data) {}
    function is_wp_error($thing) {}
    function add_action($hook_name, $callback, $priority = 10, $accepted_args = 1) {}
    function add_filter($hook_name, $callback, $priority = 10, $accepted_args = 1) {}
    function esc_html($text) {}
    function esc_attr($text) {}
    function esc_url($url, $protocols = null, $_context = 'display') {}
    function wp_kses($content, $allowed_html, $allowed_protocols = []) {}
    function locate_template($template_names, $load = false, $require_once = true, $args = []) {}
    function nocache_headers() {}
    function property_exists($object, $property) {}

    // ACF Functions
    function get_field($selector, $post_id = false, $format_value = true) {}
    function the_field($selector, $post_id = false, $format_value = true) {}
    function get_sub_field($selector, $format_value = true) {}
    function has_sub_field($selector, $post_id = false) {}
    function have_rows($selector, $post_id = false) {}
    function the_row() {}
    function get_row_index() {}

    // Theme Specific / Custom Functions
    function get_button($args = []) {}
}
