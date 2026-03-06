<?php

if (!defined('ABSPATH')) {
    exit;
}

// process_learn_more_content
// ------------------------------
function process_learn_more_content($content, $title = '', $heading_tag = 'h2', $title_classes = '')
{
    if (empty($content) && empty($title)) {
        return '';
    }

    ob_start();
?>
    <div class="intro-content" data-animate="fade-up">
        <?php if (!empty($title)): ?>
            <?php
            echo get_dynamic_heading(
                $title,
                $heading_tag,
                $title_classes
            );
            ?>
        <?php endif; ?>

        <?php if (!empty($content)): ?>
            <?php
            // Buscar el separador "<!--more-->"
            $parts = preg_split('/<!--\s*more\s*-->/i', $content);

            if (count($parts) < 2) {
                // No hay separador, devolver contenido normal
            ?>
                <div class="intro-content__text font-body-lg theme__text--secondary">
                    <?php echo wpautop($content); ?>
                </div>
            <?php
            } else {
                $main_content = trim($parts[0]);
                $learn_more_content = trim($parts[1]);
            ?>
                <div class="content-with-learn-more">
                    <div class="content-with-learn-more__main font-body-lg theme__text--secondary">
                        <?php echo wpautop($main_content); ?>
                    </div>

                    <div class="content-with-learn-more__extra">
                        <div class="content-with-learn-more__extra-inner font-body-lg theme__text--secondary">
                            <?php echo wpautop($learn_more_content); ?>
                        </div>
                    </div>

                    <div class="content-with-learn-more__toggle">
                        <?php
                        echo get_button(array(
                            'html_text' => 'Read More',
                            'target' => 'button',
                            'class' => 'btn--ghost btn--icon-after js-learn-more-toggle',
                            'icon' => 'plus',
                            'mobile_class' => 'btn--plain',
                        ));
                        ?>
                    </div>
                </div>
            <?php
            }
            ?>
        <?php endif; ?>
    </div>
<?php
    return ob_get_clean();
}
