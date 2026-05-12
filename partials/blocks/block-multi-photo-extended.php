<?php
$settings = $block['settings'] ?? [];

$palette_raw = !empty($settings['color_palette_group']['color_palette']) ? $settings['color_palette_group']['color_palette'] : 'theme--1';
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

$label             = !empty($block['label']) ? $block['label'] : '';
$title             = !empty($block['title']) ? $block['title'] : '';
$blurb             = !empty($block['blurb']) ? $block['blurb'] : '';
$heading_tag_label = !empty($block['heading_tag_label']) ? $block['heading_tag_label'] : 'none';
$heading_tag       = !empty($block['heading_tag']) ? $block['heading_tag'] : 'none';
$cta_1             = !empty($block['cta_1']) ? $block['cta_1'] : '';
$cta_2             = !empty($block['cta_2']) ? $block['cta_2'] : '';

$images = !empty($block['images']) && is_array($block['images']) ? $block['images'] : [];
$images = array_slice($images, 0, 6);

$images_for_preload_html = '';
foreach ($images as $image) {
    if ($image && !empty($image['url'])) {
        $images_for_preload_html .= "<div class='image-for-preload' data-src='" . esc_url($image['url']) . "'></div>";
    }
}
?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-multi-photo-extended theme <?= esc_attr($palette); ?> <?= esc_attr($mode); ?>">

    <div class="block-multi-photo-extended__images" aria-hidden="true">
        <div class="images__image images__image--1"><div class="image__img"></div></div>
        <div class="images__image images__image--2"><div class="image__img"></div></div>
        <div class="images__image images__image--3"><div class="image__img"></div></div>
        <div class="images__image images__image--4"><div class="image__img"></div></div>
        <div class="images__image images__image--5"><div class="image__img"></div></div>
        <div class="images__image images__image--6"><div class="image__img"></div></div>
    </div>

    <div class="block-multi-photo-extended__text-content">
        <?php
        get_template_part('partials/components/component', 'header', [
            'label'             => $label,
            'title'             => $title,
            'heading_tag_label' => $heading_tag_label,
            'heading_tag'       => $heading_tag,
            'title_style'       => 'style-one',
            'text_align'        => 'center',
            'blurb'             => $blurb,
            'cta_1'             => $cta_1,
            'cta_2'             => $cta_2,
            'button_style'      => 'puffy',
        ]);
        ?>
    </div>

    <div class="images-for-preload">
        <?php echo $images_for_preload_html; ?>
    </div>

</div>
