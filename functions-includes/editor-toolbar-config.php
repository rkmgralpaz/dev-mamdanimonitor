<?php

// Define toolbars personalizadas para campos ACF WYSIWYG / Defines custom ACF WYSIWYG toolbars
function my_toolbars($toolbars)
{
    $toolbars = array(
        'Bold' => array(
            1 => array('bold', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Italic' => array(
            1 => array('italic', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Link' => array(
            1 => array('link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bullets + Numbers' => array(
            1 => array('bullist', 'numlist', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Font Large' => array(
            1 => array('font_large', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Font Small' => array(
            1 => array('font_small', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Font Color 1' => array(
            1 => array('font_color_1', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Underline' => array(
            1 => array('font_underline', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bullets + Link' => array(
            1 => array('bullist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Numbers + Link' => array(
            1 => array('numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'List + Link' => array(
            1 => array('bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Media Upload' => array(
            1 => array('add_media_custom', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bold + Italic + Link' => array(
            1 => array('bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'fullscreen'),
        ),
        'Color + Bold + Italic + Link' => array(
            1 => array('font_color_1', 'bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'fullscreen'),
        ),
        'Bold + Italic + List + Link + Learn More' => array(
            1 => array('bold', 'italic', 'bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'fullscreen', 'learn_more_separator'),
        ),
        'Font Small + Bold + Italic + Link' => array(
            1 => array('font_small', 'bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'fullscreen', 'add_media_custom'),
        ),
        'Highlight + Bold + Italic' => array(
            1 => array('font_color_1', 'bold', 'italic', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bold + List + Link' => array(
            1 => array('bold', 'bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bold + Italic + Link + Media' => array(
            1 => array('bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Format + Bold + Italic + Link' => array(
            1 => array('formatselect', 'bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Format + Color + Bold + Italic + Lists + Link' => array(
            1 => array('formatselect', 'font_color_1', 'bold', 'italic', 'bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'fullscreen', 'add_media_custom'),
        ),
        'Full Format & Styles' => array(
            1 => array('formatselect', 'font_large', 'font_small', 'font_color_1', 'font_superscript', 'font_subscript', 'bold', 'italic', 'underline', 'bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'pastetext', 'outdent', 'indent', 'undo', 'redo', 'fullscreen', 'add_media_custom'),
        ),
        'Large Font + Color + List' => array(
            1 => array('font_large', 'font_color_1', 'bold', 'italic', 'bullist', 'numlist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Small Font + Italic + Bullets' => array(
            1 => array('font_small', 'italic', 'bullist', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Bold + Italic + Bullets + Link' => array(
            1 => array('bold', 'italic', 'bullist', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Highlight + Bold + Italic + Link' => array(
            1 => array('font_color_1', 'bold', 'italic', 'link', 'unlink', 'removeformat', 'clean_text', 'fullscreen', 'add_media_custom'),
        ),
        'Clean + Remove + Paste Text' => array(
            1 => array('clean_text', 'removeformat', 'pastetext', 'fullscreen', 'add_media_custom'),
        ),



    );

    return $toolbars;
}
add_filter('acf/fields/wysiwyg/toolbars', 'my_toolbars');


// Agrega estilos personalizados a TinyMCE / Adds custom styles to TinyMCE
function custom_tinymce_formats($init_array)
{
    $init_array['block_formats'] = 'Heading 2=h2;Heading 3=h3;Heading 4=h4';
    return $init_array;
}
add_filter('tiny_mce_before_init', 'custom_tinymce_formats');



// Filtra y configura los formatos personalizados para TinyMCE. / Filters and configures custom formats for TinyMCE.
function my_mce_before_init_insert_formats($init_array)
{
    $formats = "{
        font_superscript : { inline: 'span', classes: 'font-superscript' },
        font_subscript : { inline: 'span', classes: 'font-subscript' },
        font_color_1 : { inline: 'span', classes: 'font-color-1' },
        font_color_2 : { inline: 'span', classes: 'font-color-2' },
        font_large : { inline: 'span', classes: 'font-large' },
        font_small : { inline: 'span', classes: 'font-small' },
        font_underline: { inline: 'u', classes: 'font-underline' },
        h_line : { block: 'hr', classes: 'h-line' },
        add_media_custom : { block: 'span', classes: '' },
        list_no_bullets : { block: 'ul', classes: 'ul-no-bulletpoints' }
    }";
    $init_array['formats'] = $formats;
    return $init_array;
}
add_filter('tiny_mce_before_init', 'my_mce_before_init_insert_formats');


// Registra botones personalizados para TinyMCE / Registers custom TinyMCE buttons
function plugin_register_buttons($buttons)
{
    $buttons[] = 'font_color_1';
    $buttons[] = 'font_color_2';
    $buttons[] = 'font_superscript';
    $buttons[] = 'font_subscript';
    $buttons[] = 'font_large';
    $buttons[] = 'font_small';
    $buttons[] = 'font_underline';
    $buttons[] = 'h_line';
    $buttons[] = 'clean_text';
    $buttons[] = 'list_no_bullets';
    $buttons[] = 'add_media_custom';
    $buttons[] = 'learn_more_separator';
    return $buttons;
}
add_filter('mce_buttons', 'plugin_register_buttons');
