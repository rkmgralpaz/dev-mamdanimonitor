<?php
$settings = $block['settings'];

$layout = !empty($settings['layout']) ? $settings['layout'] : 'text-only';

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
    $mode = ($layout === 'media-background') ? 'theme--mode-dark' : 'theme--mode-light';
}

$overlay_opacity = !empty($settings['overlay_opacity']) ? $settings['overlay_opacity'] : 0.4;
$in_a_box = !empty($settings['in_a_box']) ? 'in-a-box' : '';
$in_a_box_bg = !empty($settings['in_a_box_body_bg_group']['in_a_box_bg']) ? $settings['in_a_box_body_bg_group']['in_a_box_bg'] : '';
$text_align = !empty($settings['text_align']) ? $settings['text_align'] : 'center';
$title_style = !empty($settings['title_style']) ? $settings['title_style'] : 'style-one';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

$label = !empty($block['label']) ? $block['label'] : '';
$title = !empty($block['title']) ? $block['title'] : '';
$blurb = !empty($block['blurb']) ? $block['blurb'] : '';
$heading_tag_label = !empty($block['heading_tag_label']) ? $block['heading_tag_label'] : 'none';
$heading_tag = !empty($block['heading_tag']) ? $block['heading_tag'] : 'none';
$cta_1 = !empty($block['cta_1']) ? $block['cta_1'] : '';
$cta_2 = !empty($block['cta_2']) ? $block['cta_2'] : '';

$media_type = '';
$media_image = '';
$media_video_url = '';
$media_video_file = '';

if ($layout === 'media-background' && !empty($block['media_background'])) {
    $media_type = !empty($block['media_background']['media_type']) ? $block['media_background']['media_type'] : '';
    $media_image = !empty($block['media_background']['media_image']) ? $block['media_background']['media_image'] : '';
    $media_video_url = !empty($block['media_background']['media_video_url']) ? $block['media_background']['media_video_url'] : '';
    $media_video_file = !empty($block['media_background']['media_video_file']) ? $block['media_background']['media_video_file'] : '';
}

?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-banner-vertical theme <?php echo esc_attr($palette); ?> <?php echo esc_attr($mode); ?> block-banner-vertical--<?php echo esc_attr($layout); ?> <?php echo esc_attr($in_a_box); ?> <?php echo esc_attr($in_a_box_bg); ?>" style="--overlay-opacity: <?php echo esc_attr($overlay_opacity); ?>;" data-animate="fade-in">

    <div class="block-banner-vertical__content">
        <?php if ($layout === 'media-background' && !empty($media_type)) : ?>
            <div class="block-banner-vertical__media-background" <?php echo ($media_type === 'video_url' && !empty($media_video_url)) ? 'data-video-url="' . esc_url($media_video_url) . '"' : ''; ?>>
                <?php if ($media_type === 'image' && !empty($media_image)) : ?>
                    <img src="<?php echo esc_url($media_image['url']); ?>" alt="<?php echo esc_attr($media_image['alt']); ?>" class="block-banner-vertical__bg-image">
                <?php elseif ($media_type === 'video_file' && !empty($media_video_file)) : ?>
                    <video class="block-banner-vertical__bg-video" autoplay muted loop playsinline>
                        <source src="<?php echo esc_url($media_video_file['url']); ?>" type="<?php echo esc_attr($media_video_file['mime_type']); ?>">
                    </video>
                <?php endif; ?>
                <div class="block-banner-vertical__overlay"></div>
            </div>
        <?php endif; ?>

        <div class="block-banner-vertical__text-content">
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
                'button_style'      => 'puffy'
            ]);
            ?>
        </div>
    </div>

</div>