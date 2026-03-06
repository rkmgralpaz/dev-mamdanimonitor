<?php
$args = array_merge([
    'index'                 => 0,
    'feature_type'          => 'simple',
    'feature_type_cta'      => 'button',
    'feature_align'         => 'left',
    'icon'                  => [],
    'label'                 => '',
    'title'                 => '',
    'heading_tag_label'     => 'none',
    'heading_tag'           => 'none',
    'text'                  => '',
    'link'                  => [],
    'image'                 => false,
    'custom_class'          => '',
], $args);
extract($args);

$has_link = !empty($link['url']);
$has_icon = $feature_type === 'icon' && !empty($icon);
$has_number = $feature_type === 'number-badge';
$has_image = $feature_type === 'image' && !empty($image);
$alignment_class = $feature_align === 'center' ? 'component-feature-item--centered' : 'component-feature-item--left';
?>

<div class="component-feature-item <?php echo $custom_class; ?> component-feature-item--<?php echo esc_attr($feature_type); ?> <?php echo $alignment_class; ?>" data-animate="fade-up" data-animate-delay="<?php echo $index * 100 ?>">

    <div class="component-feature-item__container">

        <?php if ($has_icon || $has_number || $has_image) : ?>
            <div class="component-feature-item__graphic">
                <?php if ($has_icon) : ?>
                    <div class="component-feature-item__icon">
                        <?php
                        if (!empty($icon['url'])) {
                            $icon_path = str_replace(
                                [home_url(), site_url()],
                                [ABSPATH, ABSPATH],
                                $icon['url']
                            );
                            $icon_path = str_replace('//', '/', $icon_path);

                            if (file_exists($icon_path)) {
                                echo file_get_contents($icon_path);
                            }
                        }
                        ?>
                    </div>
                <?php elseif ($has_number) : ?>
                    <div class="component-feature-item__number font-label-md theme__text--default font-uppercase">
                        <?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?>
                    </div>
                <?php elseif ($has_image) : ?>
                    <div class="component-feature-item__image">
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?: $title); ?>">
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="component-feature-item__content">

            <?php if (!empty($label)) : ?>
                <?php
                echo get_dynamic_heading(
                    $label,
                    $heading_tag_label,
                    'component-feature-item__label font-label-md theme__text--default font-uppercase'
                );
                ?>
            <?php endif; ?>

            <?php if (!empty($title)) : ?>
                <?php
                echo get_dynamic_heading(
                    $title,
                    $heading_tag,
                    'component-feature-item__title font-heading-md theme__text--highlight'
                );
                ?>
            <?php endif; ?>

            <?php if (!empty($text)) : ?>
                <div class="component-feature-item__text font-body-md theme__text--default">
                    <?php echo $text; ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if ($has_link) : ?>
            <?php
            $btn_class = $feature_type_cta === 'link' ? 'btn--plain' : 'btn--primary';
            echo get_button([
                'html_text' => $link['title'] ?? '',
                'href'      => $link['url'] ?? '',
                'target'    => $link['target'] ?? '',
                'class'     => $btn_class . ' btn--icon-after',
                'icon'      => 'arrow-right'
            ]);
            ?>
        <?php endif; ?>

    </div>

</div>