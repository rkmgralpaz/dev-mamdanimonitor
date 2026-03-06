<?php

$args = array_merge([
    'custom_class' => '',
    'text_align' => 'center',
    'text' => '',
    'text_style' => 'default',
    'cta_1' => '',
    'cta_2' => '',
    'button_style' => 'default'
], $args);
extract($args);

if (empty($text) && empty($cta_1) && empty($cta_2)) {
    return;
}

$alignment_class = $text_align === 'center' ? 'component-note--centered' : 'component-note--left';
$text_style_class = $text_style === 'secondary' ? 'font-body-sm' : 'font-body-md';

?>
<div class="component-note <?php echo $alignment_class . ' ' . $custom_class; ?> max-width-text-default">
    <?php if (!empty($text)) : ?>
        <div class="component-note__text <?php echo $text_style_class; ?> font-body-lg theme__text--default max-width-text-lg" data-animate="fade-up">
            <?php echo wp_kses_post($text); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($cta_1) || !empty($cta_2)) : ?>
        <div class="component-note__actions">
            <?php
            $buttons = array_filter([$cta_1, $cta_2]);
            if (!empty($buttons)) {
                get_template_part('partials/components/component', 'buttons', [
                    'buttons'      => $buttons,
                    'layout'       => 'group',
                    'align'        => $text_align === 'center' ? 'center' : 'left',
                    'custom_class' => '',
                    'size'         => 'btn--' . $button_style
                ]);
            }
            ?>
        </div>
    <?php endif; ?>
</div>