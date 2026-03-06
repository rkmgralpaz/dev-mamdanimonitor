<?php
$settings     = $block['settings'];
$theme        = !empty($settings['color_palette']) ? explode(';', $settings['color_palette'])[0] : 'theme--1';
$theme_mode   = !empty($settings['color_mode']) ? $settings['color_mode'] : 'theme--mode-light';
$text_align   = !empty($settings['text_align']) ? $settings['text_align'] : 'center';
$title_style  = !empty($settings['title_style']) ? $settings['title_style'] : 'style-one';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

$label              = !empty($block['label']) ? $block['label'] : '';
$title              = !empty($block['title']) ? $block['title'] : '';
$blurb              = !empty($block['blurb']) ? $block['blurb'] : '';

$heading_tag_label  = !empty($block['heading_tag_label']) ? $block['heading_tag_label'] : 'none';
$heading_tag        = !empty($block['heading_tag']) ? $block['heading_tag'] : 'none';

$cta_1 = !empty($block['cta_1']) ? $block['cta_1'] : '';
$cta_2 = !empty($block['cta_2']) ? $block['cta_2'] : '';

?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-header theme <?php echo esc_attr($theme); ?> <?php echo esc_attr($theme_mode); ?>">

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