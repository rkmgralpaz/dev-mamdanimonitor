<?php
// Función num_version: devuelve la versión del tema.
// Function num_version: returns the theme version.
function num_version()
{
    return '1.0.124';
}

// Función custom_menu_order: define el orden personalizado de menús en el admin.
// Function custom_menu_order: defines custom menu order in admin.
function custom_menu_order($menu_ord)
{
    if (!$menu_ord) return true;

    return array(
        'separator1', // First separator
        'index.php', // Dashboard
        'website-options',
        'edit.php?post_type=page',
        'edit.php?post_type=blog',
        'edit.php?post_type=new-yorkers',
        'edit.php?post_type=personnel',
        'edit.php?post_type=statements',
        'edit.php?post_type=policies-programs',
        'edit.php?post_type=timeline',
        'edit.php', // Posts Default
        'upload.php', // Media
        'users.php', // Users
        // 'separator   ', // Second separator
        'themes.php', // Appearance
        // 'separator3', // Third separator
        // 'separator4', // Fourth separator
        'plugins.php', // Plugins
        'edit-comments.php', // Comments
        'tools.php', // Tools
        'options-general.php', // Settings
        //'separator-last', // Last separator
    );
}
add_filter('custom_menu_order', 'custom_menu_order');
add_filter('menu_order', 'custom_menu_order');

// Función remove_menus: elimina ciertos menús del panel de administración.
// Function remove_menus: removes specific admin menus.
function remove_menus()
{
    remove_menu_page('index.php');
    remove_menu_page('edit.php');
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'remove_menus');


// Función remove_admin_bar_links: elimina enlaces específicos de la barra de administración.
// Function remove_admin_bar_links: removes specific admin bar links.
function remove_admin_bar_links()
{
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
    $wp_admin_bar->remove_menu('new-content');
}
add_action('wp_before_admin_bar_render', 'remove_admin_bar_links');

// Encola los estilos y scripts del tema / Enqueues theme styles and scripts
function theme_enqueue_styles()
{
    $theme_version = num_version();

    wp_enqueue_style(
        'theme-main-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    // Encola el archivo main.js como módulo ES6
    wp_enqueue_script(
        'theme-main-js',
        get_template_directory_uri() . '/js/main.min.js',
        //get_template_directory_uri() . '/js/main.js',
        array(),
        $theme_version,
        true // Load in footer
    );

    // Pasar variables al script principal
    wp_localize_script('theme-main-js', 'themeVars', array(
        'themeUrl' => get_template_directory_uri()
    ));
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

// Agrega type="module" al script principal / Adds type="module" to main script
function add_type_attribute($tag, $handle, $src)
{
    if ('theme-main-js' === $handle) {
        $tag = '<script type="module" src="' . esc_url($src) . '"></script>';
    }
    return $tag;
}
add_filter('script_loader_tag', 'add_type_attribute', 10, 3);

// Elimina la versión de los assets en las URLs / Removes version query string from asset URLs
function t5_remove_version($url)
{
    return remove_query_arg('ver', $url);
}

// Elimina el soporte para emojis en WordPress / Removes emoji support in WordPress
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');

// Activa soporte para thumbnails en el tema / Enables support for post thumbnails
function theme_setup()
{
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'theme_setup');


// Agrega estilos personalizados para el admin de ACF / Adds custom styles for ACF admin
require_once get_template_directory() . '/functions-includes/acf-admin-styles.php';
add_action('admin_head', 'my_acf_admin_head');

// Dynamic Event Fields Generator / Genera campos WYSIWYG dinámicos para eventos - ELIMINADO
// require_once get_template_directory() . '/functions-includes/acf-dynamic-event-fields.php';

// ACF Global Settings Sync / Sincronización de configuraciones globales ACF
require_once get_template_directory() . '/functions-includes/acf-global-settings-sync.php';

// Event Type Change Handler / Maneja cambios de tipo de evento - DESACTIVADO
// require_once get_template_directory() . '/functions-includes/event-recurrence/event-type-change-handler-v2.php';


function my_admin_enqueue_scripts()
{
    $theme_uri = get_template_directory_uri();
    $version = num_version();

    // ACF Custom Events
    wp_enqueue_script(
        'binky-acf-custom-events',
        $theme_uri . '/js/acf/acf-custom-events.js',
        array('jquery', 'acf-input'),
        $version,
        true
    );
}
add_action('acf/input/admin_enqueue_scripts', 'my_admin_enqueue_scripts');

add_action('admin_enqueue_scripts', function () {

    $theme_uri = get_template_directory_uri();
    $version = num_version();
    // Admin cutoms events
    wp_enqueue_script(
        'wp-admin-custom-events',
        $theme_uri . '/js/wp-admin-custom-events.js',
        array('jquery'),
        $version,
        true
    );
});

// Agrega una hoja de estilo personalizada al editor WYSIWYG / Adds a custom stylesheet to the WYSIWYG editor
add_action('init', 'my_theme_add_editor_styles');
function my_theme_add_editor_styles()
{
    add_editor_style('custom-editor-style.css');
}

// Registra plugin externo para TinyMCE / Registers external plugin for TinyMCE
function plugin_register_plugin($plugin_array)
{
    $plugin_array['customs'] = get_template_directory_uri() . '/js/acf/tinymce-plugin.js';
    return $plugin_array;
}

add_filter('mce_external_plugins', 'plugin_register_plugin');

// Función para cargar íconos SVG / Function to load SVG icons
require_once get_template_directory() . '/functions-includes/svg-icons.php';

// Funcion para generar botones para el frontend / Function to generate buttons for the frontend
require_once get_template_directory() . '/functions-includes/buttons.php';

// Agrega clases personalizadas al body según el tipo de contenido / Adds custom body classes based on content type
add_filter('body_class', 'my_class_names');
function my_class_names($classes)
{
    global $wp_query;

    $id = $wp_query->get_queried_object_id();
    $type = '';
    if ($id) {
        $type = get_post_type($id) ?: '';
    }
    if (!$type && is_post_type_archive()) {
        $queriedType = get_query_var('post_type');
        $type = is_array($queriedType) ? reset($queriedType) : $queriedType;
        $type = $type ?: '';
    }

    if ($type) {
        if (is_single()) {
            $classes[] = 'type-' . $type . '-single';
        } else {
            $classes[] = 'type-' . $type;
        }
    }

    if (($type && $id) && (is_page() || is_single())) {
        $slug = get_post_field('post_name', $id);
        if ($slug) {
            $classes[] = $type . '--' . $slug;
        }
    }


    return array_unique($classes);
}

// Excluye el post actual en campos ACF de relación / Excludes current post in ACF relationship fields
add_filter('acf/fields/post_object/query', 'my_acf_fields_relationship_query', 10, 3);
add_filter('acf/fields/relationship/query', 'my_acf_fields_relationship_query', 10, 3);
function my_acf_fields_relationship_query($args, $field, $post_id)
{
    $args['post__not_in'] = array($post_id);
    return $args;
}

// -----------------------------------------------------
// Inicializar conversión a WebP con parámetros personalizados
// -----------------------------------------------------
// Convierte imágenes subidas a WebP con compresión y borrado opcional / Converts uploaded images to WebP with optional compression and deletion
require_once get_template_directory() . '/functions-includes/webp-conversion.php';


// Genera títulos dinámicos para layouts ACF flexibles (menús y módulos) / Generates flexible layout titles for menus and general modules
require_once get_template_directory() . '/functions-includes/acf-flex-title.php';

// Configuración personalizada de la barra de herramientas del editor / Custom configuration for the editor toolbar
require_once get_template_directory() . '/functions-includes/editor-toolbar-config.php';

// Sistema de indexación de búsqueda automática / Automatic search indexing system
require_once get_template_directory() . '/functions-includes/search-indexing.php';

// Search general (motor unificado, paralelo al FULLTEXT)
require_once get_template_directory() . '/functions-includes/search-general.php';

// Incluye funciones particulares de este proyecto / Includes project-specific helpers
if (file_exists(get_template_directory() . '/functions-custom.php')) {
    require_once get_template_directory() . '/functions-custom.php';
}

// Trunca un texto sin cortar palabras / Truncates text without breaking words
function truncate_text($text, $max_length = 137)
{
    if (strlen($text) <= $max_length) {
        return $text;
    }
    $truncated = substr($text, 0, $max_length);

    $last_space = strrpos($truncated, ' ');
    if ($last_space !== false) {
        $truncated = substr($truncated, 0, $last_space);
    }

    return $truncated . '...';
}

// Oculta ciertas páginas del admin según su slug / Hides specific pages from admin by slug
function hide_pages_from_admin_list($query)
{
    global $pagenow;

    if (is_admin() && $pagenow == 'edit.php' && isset($_GET['post_type']) && $_GET['post_type'] == 'page') {
        $query->query_vars['post__not_in'] = array();

        // Reemplazar con los slugs de las páginas específicas a ocultar
        $pages_to_hide = array('name');
        // Ejemplo de uso: $pages_to_hide = array('about-us', 'contact', 'privacy-policy');

        foreach ($pages_to_hide as $page_slug) {
            $page = get_page_by_path($page_slug, OBJECT, 'page');
            if ($page) {
                $query->query_vars['post__not_in'][] = $page->ID;
            }
        }
    }
}
add_action('pre_get_posts', 'hide_pages_from_admin_list');

/**
 * Sanitiza HTML permitiendo todo lo estándar excepto ciertos tags
 *
 * @param string $html
 * @param array  $disallowed_tags ['a', 'img', 'iframe']
 * @param string $context 'post', 'data', 'entities'
 * @return string
 */
function wp_kses_except_tags($html, array $disallowed_tags = [], $context = 'post')
{

    $allowed = wp_kses_allowed_html($context);

    foreach ($disallowed_tags as $tag) {
        unset($allowed[$tag]);
    }

    return wp_kses($html, $allowed);
}


/* convierte la sintaxis tipo shortcode [script] a <script> */
function restore_script_tags_from_shortcodes( $content ) {
    return preg_replace_callback(
        '/\[script\s+src="([^"]+)"\](?:\s*\[\/script\])?/i',
        function ( $matches ) {
            $src = esc_url( $matches[1] );
            return '<script src="' . $src . '"></script>';
        },
        $content
    );
}

/* GOOGLE TAG MANAGER PUSH TO HEADER */
add_action('wp_head', function () {
    ?>
    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MBE40Y7QSL"></script>
    <script> 
        window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'G-MBE40Y7QSL');
    </script>
    <?php
});

/**
 * Custom admin columns for New Yorkers post type
 */
// Add "Type" column
add_filter('manage_new-yorkers_posts_columns', function($columns) {
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['testimonial_type'] = 'Type';
        }
    }
    return $new_columns;
});

// Populate "Type" column content
add_action('manage_new-yorkers_posts_custom_column', function($column, $post_id) {
    if ($column !== 'testimonial_type') return;
    
    $testimonials = get_field('testimonials', $post_id);
    
    if (empty($testimonials) || !is_array($testimonials)) {
        echo '—';
        return;
    }
    
    $row = $testimonials[0];
    $layout = $row['acf_fc_layout'] ?? '';
    
    $thumb_html = '';
    $label_style = 'color:#8c8f94;';
    
    if ($layout === 'video') {
        // Check for poster first, then poster_default
        $poster_value = $row['poster'] ?? '';
        if (empty($poster_value)) {
            $poster_value = $row['poster_default'] ?? '';
        }
        
        $thumb_url = null;
        
        if (is_array($poster_value)) {
            // ACF image field returns array
            $poster_id = $poster_value['ID'] ?? $poster_value['id'] ?? null;
            if ($poster_id) {
                $thumb_url = wp_get_attachment_image_url($poster_id, 'thumbnail');
            }
        } elseif (is_numeric($poster_value)) {
            // It's an attachment ID
            $thumb_url = wp_get_attachment_image_url((int) $poster_value, 'thumbnail');
        } elseif (is_string($poster_value) && !empty($poster_value)) {
            // It's a URL - check if local or external
            if (strpos($poster_value, home_url()) !== false) {
                // Local URL - try to get attachment ID
                $poster_id = attachment_url_to_postid($poster_value);
                if ($poster_id) {
                    $thumb_url = wp_get_attachment_image_url($poster_id, 'thumbnail');
                } else {
                    // Fallback: use URL directly
                    $thumb_url = $poster_value;
                }
            } else {
                // External URL - use directly
                $thumb_url = $poster_value;
            }
        }
        
        if ($thumb_url) {
            $thumb_html = '<img src="' . esc_url($thumb_url) . '" style="width:40px;height:40px;object-fit:cover;border-radius:4px;vertical-align:middle;margin-right:8px;">';
        }
        echo $thumb_html . '<strong style="' . $label_style . '">Video</strong>';
        
    } elseif ($layout === 'image') {
        $image_id = $row['image'] ?? '';
        
        // If image_id is an array (ACF image field returns array), get the ID
        if (is_array($image_id)) {
            $image_id = $image_id['ID'] ?? $image_id['id'] ?? '';
        }
        
        if ($image_id) {
            $thumb_url = wp_get_attachment_image_url($image_id, 'thumbnail');
            if ($thumb_url) {
                $thumb_html = '<img src="' . esc_url($thumb_url) . '" style="width:40px;height:40px;object-fit:cover;border-radius:4px;vertical-align:middle;margin-right:8px;">';
            }
        }
        echo $thumb_html . '<strong style="' . $label_style . '">Image</strong>';
        
    } elseif ($layout === 'text') {
        echo '<strong style="' . $label_style . '">Text</strong>';
        
    } else {
        echo '—';
    }
}, 10, 2);

// Make column sortable (optional)
add_filter('manage_edit-new-yorkers_sortable_columns', function($columns) {
    $columns['testimonial_type'] = 'testimonial_type';
    return $columns;
});

/**
 * Auto-assign taxonomy term based on testimonials layout
 */
add_action('acf/save_post', function($post_id) {
    // Only for new-yorkers post type
    if (get_post_type($post_id) !== 'new-yorkers') {
        return;
    }
    
    // Avoid autosave and revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (wp_is_post_autosave($post_id)) return;
    
    // Get testimonials flexible content
    $testimonials = get_field('testimonials', $post_id);
    
    if (empty($testimonials) || !is_array($testimonials)) {
        return;
    }
    
    // Get layout from first row
    $layout = $testimonials[0]['acf_fc_layout'] ?? '';
    
    if (empty($layout)) {
        return;
    }
    
    // Map layout to term slug (1:1)
    $term_slug = $layout; // video, image, or text
    
    // Get term object
    $term = get_term_by('slug', $term_slug, 'filter-type-ny');
    
    if ($term) {
        // Set taxonomy term (replaces all existing terms)
        wp_set_object_terms($post_id, $term->term_id, 'filter-type-ny', false);
    }
}, 20);

/**
 * Modify ACF Post Object field results to show testimonial type
 * Adds (Video), (Image), or (Text) suffix to new-yorkers post titles
 */
add_filter('acf/fields/post_object/result', function($title, $post, $field, $post_id) {
    // Only modify for new-yorkers post type
    if ($post->post_type !== 'new-yorkers') {
        return $title;
    }
    
    // Get testimonials flexible content
    $testimonials = get_field('testimonials', $post->ID);
    
    if (empty($testimonials) || !is_array($testimonials)) {
        return $title . ' (—)';
    }
    
    // Get layout from first row
    $layout = $testimonials[0]['acf_fc_layout'] ?? '';
    
    // Map layout to display label
    $type_labels = [
        'video' => 'Video',
        'image' => 'Image',
        'text'  => 'Text',
    ];
    
    $type_label = $type_labels[$layout] ?? '—';
    
    return $title . ' (' . $type_label . ')';
}, 10, 4);

