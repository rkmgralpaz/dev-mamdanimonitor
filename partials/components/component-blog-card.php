<?php
extract($args);

$terms = !empty($terms) ? $terms : array();
$date = !empty($date) ? $date : '';
$author = !empty($author) ? $author : '';
$title = !empty($title) ? $title : '';
$blurb = !empty($blurb) ? $blurb : '';
$permalink = !empty($permalink) ? $permalink : '';
$is_external = !empty($is_external) ? $is_external : false;
$button_text = !empty($button_text) ? $button_text : 'Read';
$target_attr = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
?>

<a href="<?php echo esc_url($permalink); ?>" class="js-module component-blog-card" <?php echo $target_attr; ?>>

    <?php if (!empty($terms)) : ?>
        <div class="component-blog-card__labels">
            <?php foreach ($terms as $term) : ?>
                <?php
                get_template_part('partials/components/component', 'label', array(
                    'text' => $term
                ));
                ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="component-blog-card__content">

        <?php if (!empty($date) || !empty($author)) : ?>
            <div class="component-blog-card__meta font-body-md theme__text--secondary">
                <?php if (!empty($date)) : ?>
                    <div class="component-blog-card__date"><?php echo esc_html($date); ?></div>
                <?php endif; ?>
                <?php if (!empty($author)) : ?>
                    <div class="component-blog-card__author"><?php echo esc_html($author); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="component-blog-card__text">
            <?php if (!empty($title)) : ?>
                <h2 class="component-blog-card__title theme__text--highlight">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>

            <?php if (!empty($blurb)) : ?>
                <div class="component-blog-card__blurb font-body-md theme__text--secondary">
                    <?php echo esc_html($blurb); ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <?php
    echo get_button([
        'html_text' => $button_text,
        'tag'    => 'div',
        'class'     => 'btn--ghost btn--icon-after component-blog-card__cta',
        'icon'      => 'arrow-right'
    ]);
    ?>

</a>