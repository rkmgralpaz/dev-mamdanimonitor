<?php
$args = array_merge([
    'buttons' => [],
    'layout' => '', //group or dock
    'align' => '', //left, center, right
    'custom_class' => '',
    'size' => 'btn--default',         // Default size
    'icon_position' => 'after',       // Default icon position
    'icon_name' => 'arrow-right',     // Default icon
], $args);
extract($args);

$layout_class = $layout ? 'component-buttons--' . $layout : '';
$align_class = $align ? 'component-buttons--align-' . $align : '';
?>

<div class="component-buttons <?php echo esc_attr("$layout_class $align_class $custom_class"); ?>" data-animate="fade-up">
    <?php
    if (!empty($buttons[0])) {
        echo get_button([
            'html_text' => $buttons[0]['title'],
            'href'      => $buttons[0]['url'],
            'target'    => $buttons[0]['target'],
            'class'     => "btn--primary $size btn--icon-$icon_position",
            'icon'      => $icon_name
        ]);
    }

    if (!empty($buttons[1])) {
        echo get_button([
            'html_text' => $buttons[1]['title'],
            'href'      => $buttons[1]['url'],
            'target'    => $buttons[1]['target'],
            'class'     => "btn--ghost $size btn--icon-$icon_position",
            'icon'      => $icon_name
        ]);
    }
    ?>
</div>