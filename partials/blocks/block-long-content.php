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

$layout = !empty($block['layout']) ? $block['layout'] : 'layout_3';
$title_style = !empty($settings['title_style']) ? $settings['title_style'] : 'style-one';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

$header_data = !empty($block['header']) ? $block['header'] : [];
$label = !empty($header_data['label']) ? $header_data['label'] : '';
$heading_tag_label = !empty($header_data['heading_tag_label']) ? $header_data['heading_tag_label'] : 'none';
$title = !empty($header_data['title']) ? $header_data['title'] : '';
$heading_tag = !empty($header_data['heading_tag']) ? $header_data['heading_tag'] : 'none';
$blurb = !empty($header_data['blurb']) ? $header_data['blurb'] : '';
$text_align = !empty($header_data['text_align']) ? $header_data['text_align'] : 'left';

$cta_1 = !empty($block['cta_1']) ? $block['cta_1'] : '';
$cta_2 = !empty($block['cta_2']) ? $block['cta_2'] : '';

$has_media = !empty($block['media']) ? $block['media'] : false;
$media_group = !empty($block['media_group']) ? $block['media_group'] : [];
$media_position = !empty($media_group['media_position']) ? $media_group['media_position'] : 'bottom';

$content_items = !empty($block['content']) ? $block['content'] : [];
?>

<div id="<?= esc_attr($block_id); ?>" class="js-module module block-long-content theme <?php echo esc_attr($palette); ?> <?php echo esc_attr($mode); ?> block-long-content--<?php echo esc_attr($layout); ?>">

    <?php if ($has_media && !empty($media_group) && $media_position === 'top') : ?>
        <div class="block-long-content__media" data-animate="fade-in">
            <?php
            get_template_part('partials/components/component', 'media', [
                'media_type'           => $media_group['media_type'] ?? 'image',
                'media_image'          => $media_group['media_image'] ?? null,
                'media_video_url'      => $media_group['media_video_url'] ?? '',
                'media_video_file'     => $media_group['media_video_file'] ?? null,
                'media_video_cover'    => $media_group['media_video_cover'] ?? null,
                'layout'               => $media_group['media_layout'] ?? 'with-margins',
                'aspect_ratio_desktop' => $media_group['aspect_ratio_desktop'] ?? '16-9',
                'aspect_ratio_mobile'  => $media_group['aspect_ratio_mobile'] ?? '1-1',
                'media_caption'        => $media_group['media_caption'] ?? '',
                'autoplay'             => true,
                'muted'                => false,
                'loop'                 => false,
                'controls'             => true,
                'playsinline'          => true
            ]);
            ?>
        </div>
    <?php endif; ?>

    <div class="block-long-content__container">

        <?php if (!empty($label) || !empty($title) || !empty($blurb)) : ?>
            <div class="block-long-content__header">
                <?php
                get_template_part('partials/components/component', 'header', [
                    'label'             => $label,
                    'title'             => $title,
                    'heading_tag_label' => $heading_tag_label,
                    'heading_tag'       => $heading_tag,
                    'title_style'       => $title_style,
                    'text_align'        => $text_align,
                    'blurb'             => $blurb
                ]);
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($content_items) || !empty($cta_1) || !empty($cta_2)) : ?>
            <div class="block-long-content__items">

                <?php foreach ($content_items as $item) : ?>
                    <?php
                    $layout_name = $item['acf_fc_layout'];

                    switch ($layout_name) {
                        case 'lists_of_links':
                            get_template_part('partials/components/component', 'list-of-links', [
                                'title'        => $item['title'] ?? '',
                                'heading_tag'  => $item['heading_tag'] ?? 'none',
                                'content'      => $item['text'] ?? '',
                                'custom_class' => ''
                            ]);
                            break;

                        case 'text':
                            get_template_part('partials/components/component', 'text', [
                                'text'         => $item['text'] ?? '',
                                'custom_class' => ''
                            ]);
                            break;

                        case 'details_lists':
                            get_template_part('partials/components/component', 'details-lists', [
                                'type'        => $item['type'] ?? 'text-only',
                                'icon'        => $item['icon'] ?? null,
                                'title'       => $item['title'] ?? '',
                                'heading_tag' => $item['heading_tag'] ?? 'none',
                                'items'       => $item['items'] ?? []
                            ]);
                            break;

                        case 'accordion':
                            get_template_part('partials/components/component', 'accordion', [
                                'title'        => $item['title'] ?? '',
                                'heading_tag'  => $item['heading_tag'] ?? 'none',
                                'items'        => $item['items'] ?? [],
                                'puffy'        => $item['puffy'] ?? false,
                                'custom_class' => ''
                            ]);
                            break;

                        default:
                            break;
                    }
                    ?>
                <?php endforeach; ?>

                <?php if (!empty($cta_1) || !empty($cta_2)) : ?>
                    <?php
                    // Preparar botones con todas sus propiedades
                    $button_1 = null;
                    $button_2 = null;

                    if (!empty($cta_1)) {
                        $button_1 = [
                            'html_text' => $cta_1['title'] ?? '',
                            'href'      => $cta_1['url'] ?? '',
                            'target'    => $cta_1['target'] ?? '',
                            'class'     => 'btn--primary btn--puffy btn--icon-after',
                            'icon'      => 'arrow-right'
                        ];
                    }

                    if (!empty($cta_2)) {
                        $button_2 = [
                            'html_text' => $cta_2['title'] ?? '',
                            'href'      => $cta_2['url'] ?? '',
                            'target'    => $cta_2['target'] ?? '',
                            'class'     => 'btn--ghost btn--puffy btn--icon-after',
                            'icon'      => 'arrow-right'
                        ];
                    }

                    get_template_part('partials/components/component', 'cta', [
                        'button_1' => $button_1,
                        'button_2' => $button_2,
                        'align'    => 'left'
                    ]);
                    ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php if ($has_media && !empty($media_group) && $media_position === 'bottom') : ?>
        <div class="block-long-content__media">
            <?php
            get_template_part('partials/components/component', 'media', [
                'media_type'           => $media_group['media_type'] ?? 'image',
                'media_image'          => $media_group['media_image'] ?? null,
                'media_video_url'      => $media_group['media_video_url'] ?? '',
                'media_video_file'     => $media_group['media_video_file'] ?? null,
                'media_video_cover'    => $media_group['media_video_cover'] ?? null,
                'layout'               => $media_group['media_layout'] ?? 'with-margins',
                'aspect_ratio_desktop' => $media_group['aspect_ratio_desktop'] ?? '16-9',
                'aspect_ratio_mobile'  => $media_group['aspect_ratio_mobile'] ?? '1-1',
                'media_caption'        => $media_group['media_caption'] ?? '',
                'autoplay'             => false,
                'muted'                => false,
                'loop'                 => false,
                'controls'             => true,
                'playsinline'          => true
            ]);
            ?>
        </div>
    <?php endif; ?>

</div>