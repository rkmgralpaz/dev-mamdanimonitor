<?php
$defaults = [
    'custom_class'   => '',
    'title' => '',
    'heading_tag' => 'none'
];
$args = array_merge($defaults, $args);
extract($args);
if (!empty($args['puffy'])):
    $accordion_type = 'component-accordion--puffy';
    $accordion_icon = get_button(array(
        'html_text' => 'icon',
        'class' => 'btn--ghost btn--icon-only icon__default',
        'icon' => 'chevron-down',
        'tag' => 'div'
    ));
    $accordion_icon_expanded = get_button(array(
        'html_text' => 'icon',
        'class' => 'btn--ghost btn--icon-only icon__expanded',
        'icon' => 'chevron-down',
        'tag' => 'div'
    ));
else:
    $accordion_type = '';
    $accordion_icon = get_button(array(
        'html_text' => 'icon',
        'class' => 'btn--ghost btn--icon-only icon__default',
        'icon' => 'plus',
        'tag' => 'div'
    ));
    $accordion_icon_expanded = get_button(array(
        'html_text' => 'icon',
        'class' => 'btn--ghost btn--icon-only icon__expanded',
        'icon' => 'minus',
        'tag' => 'div'
    ));
endif;
?>
<div class="js-module component-accordion <?php echo $accordion_type; ?> <?php echo $args['custom_class']; ?>" data-exclusive="true" data-animate="fade-up">

    <?php
    if (!empty($args['title'])) {
        echo get_dynamic_heading(
            $args['title'],
            $args['heading_tag'],
            'component-accordion__title font-heading-md theme__text--highlight',
            []
        );
    }
    ?>

    <?php if (!empty($args['items'])) : ?>
        <div class="component-accordion__list">
            <?php foreach ($args['items'] as $item) : ?>

                <?php $item_id = 'u' . uniqid(); ?>

                <div class="component-accordion__item">
                    <button class="component-accordion__button"
                        aria-expanded="false"
                        aria-controls="accordion__panel--<?php echo $item_id; ?>"
                        id="accordion__header--<?php echo $item_id; ?>">
                        <?php
                        if (!empty($item['title'])) {
                            echo get_dynamic_heading(
                                $item['title'],
                                $item['heading_tag'] ?? 'none',
                                "component-accordion__item-title font-heading-md theme__text--highlight"
                            );
                        }
                        ?>
                        <div class="component-accordion__icon">
                            <?php
                            echo $accordion_icon;
                            echo $accordion_icon_expanded;
                            ?>
                        </div>
                    </button>
                    <div id="accordion__panel--<?php echo $item_id; ?>"
                        class="component-accordion__panel"
                        role="region"
                        aria-labelledby="accordion__header--<?php echo $item_id; ?>"
                        hidden>
                        <div class="component-accordion__body">
                            <?php if (!empty($item['text'])) : ?>
                                <div class="component-accordion__item-text font-body-lg-loose theme__text--default">
                                    <?php echo  $item['text']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>