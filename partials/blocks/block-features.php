<?php
$settings = $block['settings'];

$palette_raw = !empty($settings['color_palette']) ? $settings['color_palette'] : 'theme--1';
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

$feature_type = !empty($settings['feature_type']) ? $settings['feature_type'] : 'icon';
$feature_type_cta = !empty($settings['feature_type_cta']) ? $settings['feature_type_cta'] : 'button';
$feature_align = !empty($settings['feature_align']) ? $settings['feature_align'] : 'left';
$in_a_box = !empty($settings['in_a_box']) ? 'in-a-box' : '';
$in_a_box_bg = !empty($settings['in_a_box_body_bg_group']['in_a_box_bg']) ? $settings['in_a_box_body_bg_group']['in_a_box_bg'] : '';
$layout = !empty($block['layout']) ? $block['layout'] : 'simple';

$header = !empty($block['header']) ? $block['header'] : [];
$header_toggle = !empty($header['header_toggle']) ? $header['header_toggle'] : false;
$text_align = !empty($header['header_settings']['text_align']) ? $header['header_settings']['text_align'] : 'center';
$title_style = !empty($header['header_settings']['title_style']) ? $header['header_settings']['title_style'] : 'style-one';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

$header_fields = !empty($header['header_fields']) ? $header['header_fields'] : [];
$label = !empty($header_fields['label']) ? $header_fields['label'] : '';
$title = !empty($header_fields['title']) ? $header_fields['title'] : '';
$blurb = !empty($header_fields['blurb']) ? $header_fields['blurb'] : '';
$heading_tag_label = !empty($header_fields['heading_tag_label']) ? $header_fields['heading_tag_label'] : 'none';
$heading_tag = !empty($header_fields['heading_tag']) ? $header_fields['heading_tag'] : 'none';
$cta_1 = !empty($header_fields['cta_1']) ? $header_fields['cta_1'] : '';
$cta_2 = !empty($header_fields['cta_2']) ? $header_fields['cta_2'] : '';

$items = !empty($block['items']) ? $block['items'] : [];

// Determinar número de columnas dinámicamente
$items_count = count($items);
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

$note = !empty($block['note']) ? $block['note'] : [];
$note_toggle = !empty($note['note_toggle']) ? $note['note_toggle'] : false;
$note_text = !empty($note['note_text']) ? $note['note_text'] : '';
$note_buttons = !empty($note['note_buttons']) ? $note['note_buttons'] : [];

?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-features theme <?php echo esc_attr($palette); ?> <?php echo esc_attr($mode); ?> layout--<?php echo esc_attr($layout); ?> <?php echo esc_attr($in_a_box); ?> <?php echo esc_attr($in_a_box_bg); ?>" data-animate="fade-in">

    <div class="block-features__container">

        <?php if ($header_toggle && (!empty($label) || !empty($title) || !empty($blurb))) : ?>
            <div class="block-features__header">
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
                    'cta_2'             => $cta_2,
                ]);
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($items)) : ?>
            <div class="block-features__grid block-features__grid--columns-<?php echo esc_attr($columns); ?>">
                <?php foreach ($items as $index => $item) : ?>
                    <?php
                    get_template_part('partials/components/component', 'feature-item', [
                        'index'                 => $index,
                        'feature_type'          => $feature_type,
                        'feature_type_cta'      => $feature_type_cta,
                        'feature_align'         => $feature_align,
                        'icon'                  => $item['icon'] ?: [],
                        'label'                 => $item['label'],
                        'title'                 => $item['title'],
                        'heading_tag_label'     => $item['heading_tag_label'],
                        'heading_tag'           => $item['heading_tag'],
                        'text'                  => $item['text'],
                        'link'                  => $item['link'],
                        'image'                 => $item['image'],
                        'custom_class'          => 'block-features__item',
                    ]);
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($note_toggle && !empty($note_text)) : ?>
            <div class="block-features__footer">
                <?php
                get_template_part('partials/components/component', 'note', [
                    'text'         => $note_text,
                    'text_align'   => 'center',
                    'text_style'   => 'default',
                    'cta_1'        => $note_buttons['cta_1'] ?? '',
                    'cta_2'        => $note_buttons['cta_2'] ?? '',
                    'button_style' => 'default',
                    'custom_class' => ''
                ]);
                ?>
            </div>
        <?php endif; ?>

    </div>

</div>