<?php

$palette_raw = !empty($block['color_palette']) ? $block['color_palette'] : 'theme--1';
$palette_parts = explode(';', $palette_raw);
$palette = $palette_parts[0];

if (strpos($palette, '-bright') !== false) {
    $mode = 'theme--mode-bright';
    $palette = str_replace('-bright', '', $palette);
} elseif (strpos($palette, '-dark') !== false) {
    $mode = 'theme--mode-dark';
    $palette = str_replace('-dark', '', $palette);
} else {
    $mode = 'theme--mode-light';
}

$layout = !empty($block['layout']) ? $block['layout'] : 'layout_1';

$header = !empty($block['header']) ? $block['header'] : [];
$header_toggle = !empty($header['header_toggle']) ? $header['header_toggle'] : false;
$header_settings = !empty($header['header_settings']) ? $header['header_settings'] : [];
$header_fields = !empty($header['header_fields']) ? $header['header_fields'] : [];

$text_align = !empty($header_settings['text_align']) ? $header_settings['text_align'] : 'left';
$title_style = !empty($header_settings['title_style']) ? $header_settings['title_style'] : 'style-one';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

$label = !empty($header_fields['label']) ? $header_fields['label'] : '';
$heading_tag_label = !empty($header_fields['heading_tag_label']) ? $header_fields['heading_tag_label'] : 'none';
$title = !empty($header_fields['title']) ? $header_fields['title'] : '';
$heading_tag = !empty($header_fields['heading_tag']) ? $header_fields['heading_tag'] : 'none';
$blurb = !empty($header_fields['blurb']) ? $header_fields['blurb'] : '';
$cta_1 = !empty($header_fields['cta_1']) ? $header_fields['cta_1'] : '';
$cta_2 = !empty($header_fields['cta_2']) ? $header_fields['cta_2'] : '';

// Items
$list_items = !empty($block['items']) ? $block['items'] : [];

// Determinar número de columnas dinámicamente
$items_count = count($list_items);
if ($items_count == 1) {
    $columns = 1;
} elseif ($items_count == 2) {
    $columns = 2;
} elseif ($items_count == 4 || ($items_count > 4 && $items_count % 4 == 0)) {
    $columns = 4;
} elseif ($items_count == 3 || ($items_count > 3 && $items_count % 3 == 0)) {
    $columns = 3;
} else {
    $columns = 3; // Default
}

// Footer/Note
$note_toggle = !empty($block['note_toggle']) ? $block['note_toggle'] : false;
$note_text = !empty($block['note_text']) ? $block['note_text'] : '';
$note_buttons = !empty($block['note_buttons']) ? $block['note_buttons'] : [];
$footer_cta_1 = !empty($note_buttons['cta_1']) ? $note_buttons['cta_1'] : '';
$footer_cta_2 = !empty($note_buttons['cta_2']) ? $note_buttons['cta_2'] : '';
?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-list theme <?php echo esc_attr($palette); ?> <?php echo esc_attr($mode); ?> block-list--<?php echo esc_attr($layout); ?>">

    <div class="block-list__container">

        <?php if (!empty($label) || !empty($title) || !empty($blurb) || !empty($cta_1) || !empty($cta_2)) : ?>
            <div class="block-list__header">
                <?php
                get_template_part('partials/components/component', 'header', [
                    'label'             => $label,
                    'title'             => $title,
                    'heading_tag_label' => $heading_tag_label,
                    'heading_tag'       => $heading_tag,
                    'title_style'       => $title_style,
                    'text_align'        => $text_align,
                    'blurb'             => $blurb,
                    'cta_1'             => $cta_1,
                    'cta_2'             => $cta_2
                ]);
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($list_items)) : ?>
            <div class="block-list__grid block-list__grid--columns-<?php echo esc_attr($columns); ?>">
                <?php foreach ($list_items as $index => $item) : ?>
                    <?php
                    $item_title = !empty($item['title']) ? $item['title'] : '';
                    $item_heading_tag = !empty($item['heading_tag']) ? $item['heading_tag'] : 'h3';
                    $item_small_text = !empty($item['small_text']) ? $item['small_text'] : '';
                    $item_large_text = !empty($item['large_text']) ? $item['large_text'] : '';
                    $item_cta_1 = !empty($item['cta_1']) ? $item['cta_1'] : [];
                    $item_cta_2 = !empty($item['cta_2']) ? $item['cta_2'] : [];
                    ?>
                    <div class="block-list__item" data-animate="fade-up" data-animate-delay="<?php echo $index * 100; ?>">
                        <?php
                        // Use the new list-item-layout component
                        get_template_part('partials/components/component', 'list-item-layout', [
                            'title'       => $item_title,
                            'heading_tag' => $item_heading_tag,
                            'metadata'    => $item_small_text,
                            'description' => $item_large_text,
                            'cta_1'       => $item_cta_1,
                            'cta_2'       => $item_cta_2
                        ]);
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($note_toggle && (!empty($note_text) || !empty($footer_cta_1) || !empty($footer_cta_2))) : ?>
            <div class="block-list__footer">
                <?php
                get_template_part('partials/components/component', 'note', [
                    'text'         => $note_text,
                    'text_align'   => 'center',
                    'text_style'   => 'default',
                    'cta_1'        => $footer_cta_1,
                    'cta_2'        => $footer_cta_2,
                    'button_style' => 'default',
                    'custom_class' => ''
                ]);
                ?>
            </div>
        <?php endif; ?>

    </div>

</div>