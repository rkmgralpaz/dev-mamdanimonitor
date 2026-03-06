<?php

$args = array_merge([
    'custom_class' => '',
    'text_align' => 'center',
    'label' => '',
    'heading_tag_label' => 'none',
    'title' => '',
    'heading_tag' => 'none',
    'title_style' => 'style-one',
    'blurb' => '',
    'cta_1' => '',
    'cta_2' => '',
    'button_style' => 'default'
], $args);
extract($args);

if (empty($title) && empty($label) && empty($blurb) && empty($cta_1) && empty($cta_2)) {
    return;
}

$alignment_class = $text_align === 'center' ? 'component-header--centered' : 'component-header--left';

if ($title_style === 'style-one') {
    $title_style_class = 'font-display-lg';
} elseif ($title_style === 'style-two') {
    $title_style_class = 'font-display-sm';
} else {
    $title_style_class = 'font-heading-md';
}

?>
<div class="component-header <?php echo $alignment_class . ' ' . $custom_class; ?>">
    <?php if (!empty($title) || !empty($label) || !empty($blurb)) : ?>
        <div class="component-header__text">
            <?php if (!empty($title) || !empty($label)) : ?>
                <div class="component-header__title-wrap">
                    <?php if (!empty($label)) : ?>
                        <?php
                        echo get_dynamic_heading(
                            $label,
                            $heading_tag_label,
                            'component-header__label font-label-sm font-uppercase theme__text--default',
                            ['data-animate' => 'fade-up']
                        );
                        ?>
                    <?php endif; ?>

                    <?php if (!empty($title)) : ?>
                        <?php
                        echo get_dynamic_heading(
                            $title,
                            $heading_tag,
                            $title_style_class . ' component-header__title theme__text--highlight
                                max-width-text-2xl',
                            ['data-animate' => 'fade-up']
                        );
                        ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($blurb)) : ?>
                <div class="component-header__blurb font-body-md theme__text--default max-width-text-default" data-animate="fade-up">
                    <?php echo $blurb; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($cta_1) || !empty($cta_2)) : ?>
        <div class="component-header__actions">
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