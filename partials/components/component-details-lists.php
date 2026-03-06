<?php
if (!isset($args) || !is_array($args)) {
    $args = [];
}
extract($args);
?>

<div class="component-details-lists component-details-lists--<?php echo esc_attr($type); ?>" data-animate="fade-up">

    <?php
    // Title
    if (!empty($title)) {
        echo get_dynamic_heading(
            $title,
            $heading_tag,
            'component-details-lists__title font-body-lg-loose theme__text--default'
        );
    }
    ?>

    <?php if (!empty($items)) : ?>
        <div class="component-details-lists__list">
            <?php
            $counter = 1;
            foreach ($items as $item) :
                $item_icon = null;

                // Determinar qué ícono usar según el tipo
                if ($type === 'icon-list-same' && !empty($icon)) {
                    $item_icon = $icon; // Usar el ícono general
                } elseif ($type === 'icon-list-custom' && !empty($item['icon'])) {
                    $item_icon = $item['icon']; // Usar el ícono del item
                }
            ?>
                <div class="component-details-lists__item" data-animate="fade-up">

                    <div class="component-details-lists__left">
                        <?php if ($type === 'numbered') : ?>
                            <span class="component-details-lists__number font-body-lg theme__text--highlight">
                                <?php echo str_pad($counter, 2, '0', STR_PAD_LEFT); ?>
                            </span>
                        <?php endif; ?>

                        <?php if ($item_icon) : ?>
                            <div class="component-details-lists__icon">
                                <?php
                                // Renderizar SVG inline
                                if (!empty($item_icon['url'])) {
                                    $icon_path = str_replace(
                                        [home_url(), site_url()],
                                        [ABSPATH, ABSPATH],
                                        $item_icon['url']
                                    );
                                    $icon_path = str_replace('//', '/', $icon_path);

                                    if (file_exists($icon_path)) {
                                        echo file_get_contents($icon_path);
                                    }
                                }
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($item['title'])) : ?>
                            <span class="component-details-lists__item-title font-body-lg theme__text--highlight">
                                <?php echo esc_html($item['title']); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($item['blurb'])) : ?>
                        <div class="component-details-lists__right">
                            <div class="component-details-lists__item-text font-body-md theme__text--secondary">
                                <?php echo wp_kses_post($item['blurb']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            <?php
                $counter++;
            endforeach;
            ?>
        </div>
    <?php endif; ?>

</div>