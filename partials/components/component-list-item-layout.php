<?php

$args = array_merge([
    'title'        => '',
    'heading_tag'  => 'h3',
    'metadata'     => '',
    'description'  => '',
    'cta_1'        => [],
    'cta_2'        => [],
    'custom_class' => '',
], $args);

extract($args);
?>

<div class="component-list-item-layout  <?php echo esc_attr($custom_class); ?>">

    <div class="component-list-item-layout__content">

        <div class="component-list-item-layout__text-group">

            <div class="component-list-item-layout__header">
                <?php if ($title) : ?>
                    <?php
                    echo get_dynamic_heading(
                        $title,
                        $heading_tag,
                        'font-heading-md theme__text--highlight '
                    );
                    ?>
                <?php endif; ?>

                <?php if ($metadata) : ?>
                    <div class="component-list-item-layout__metadata font-body-md theme__text--default">
                        <?php echo wp_kses_post($metadata); ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($description) : ?>
                <div class="component-list-item-layout__description font-body-md theme__text--secondary">
                    <?php echo wp_kses_post($description); ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if (!empty($cta_1) || !empty($cta_2)) : ?>
            <?php
            // Determinar si hay 1 o 2 botones
            $has_two_buttons = !empty($cta_1) && !empty($cta_2);

            // Si hay 2 botones: primero primary, segundo ghost
            // Si hay 1 botón: ghost
            $button_1_class = $has_two_buttons ? 'btn--primary btn--default btn--icon-after' : 'btn--ghost btn--default btn--icon-after';
            $button_2_class = 'btn--ghost btn--default btn--icon-after';

            // Transformar los datos de ACF al formato que espera get_button()
            $button_1 = !empty($cta_1) ? [
                'text'   => $cta_1['title'] ?? '',
                'href'   => $cta_1['url'] ?? '',
                'target' => $cta_1['target'] ?? '',
                'class'  => $button_1_class,
                'icon'   => 'arrow-right'
            ] : [];

            $button_2 = !empty($cta_2) ? [
                'text'   => $cta_2['title'] ?? '',
                'href'   => $cta_2['url'] ?? '',
                'target' => $cta_2['target'] ?? '',
                'class'  => $button_2_class,
                'icon'   => 'arrow-right'
            ] : [];

            // Usar el componente CTA anidado
            get_template_part('partials/components/component', 'cta', [
                'button_1'     => $button_1,
                'button_2'     => $button_2,
                'align'        => 'left',
                'custom_class' => 'component-list-item-layout__cta'
            ]);
            ?>
        <?php endif; ?>

    </div>

</div>