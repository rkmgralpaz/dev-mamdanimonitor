<?php
if (!defined('ABSPATH')) {
    exit;
}


require_once get_template_directory() . '/functions-includes/admin-columns.php';
require_once get_template_directory() . '/functions-includes/acf-json-sync.php';

// Helper functions
require_once get_template_directory() . '/functions-includes/site-intro.php';
require_once get_template_directory() . '/functions-includes/dynamic-heading.php';
require_once get_template_directory() . '/functions-includes/learn-more.php';
require_once get_template_directory() . '/functions-includes/save-delete-timeline.php';
require_once get_template_directory() . '/functions-includes/save-personnel.php';
require_once get_template_directory() . '/functions-includes/wp-admin-restricted-sections.php';
require_once get_template_directory() . '/functions-includes/acf-video-poster.php';
require_once get_template_directory() . '/functions-includes/single-page-share-options.php';
require_once get_template_directory() . '/functions-includes/video-file-auto-poster.php';
require_once get_template_directory() . '/functions-includes/duplicate-post-validator.php';
require_once get_template_directory() . '/functions-includes/get-manual-order-context.php';
require_once get_template_directory() . '/functions-includes/parse_subs.php';
require_once get_template_directory() . '/functions-includes/print-archive-statements.php';
require_once get_template_directory() . '/functions-includes/print-archive-personnel.php';
require_once get_template_directory() . '/functions-includes/print-archive-policies.php';