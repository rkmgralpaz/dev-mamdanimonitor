<?php
/**
 * Template para testimonial layout 'text'
 * 
 * @var array $args - Variables pasadas desde get_template_part
 */

extract($args);
$text = $testimonial['text'] ?? '';
$short_text = $testimonial['short_text'] ?? $text;

if ($text):
    
    // ----------------------------------------------------------------------------
    // [TESTING] Random Theme Generator
    // Definir combinaciones válidas: Theme + Mode
    
    /* 
    $valid_combinations = [
        ['theme' => 'theme--2', 'mode' => 'theme--mode-light'],
        ['theme' => 'theme--3', 'mode' => 'theme--mode-light'],
        ['theme' => 'theme--4', 'mode' => 'theme--mode-light'],
        ['theme' => 'theme--1', 'mode' => 'theme--mode-bright'],
        ['theme' => 'theme--1', 'mode' => 'theme--mode-dark'],
    ]; 
    */
    
    // Seleccionar una combinación al azar
    /* 
    $random_config = $valid_combinations[array_rand($valid_combinations)];
    $test_theme_class = $random_config['theme'];
    $test_mode_class = $random_config['mode']; 
    */

    $test_theme_class = $theme['theme'];
    $test_mode_class = $theme['mode'];

    $animate_delay = $animate_delay ?? 0;
    // ----------------------------------------------------------------------------
?>

<div class="new-yorkers-item__testimonial new-yorkers-item__testimonial--text theme <?php echo esc_attr($test_theme_class); ?> <?php echo esc_attr($test_mode_class); ?>" data-animate="fade-up"<?php echo $animate_delay ? ' data-animate-delay="' . esc_attr($animate_delay) . '"' : ''; ?> data-cursor="<?= $cursor == 'dark' ? 'view-more-dark' : 'view-more'; ?>">

    <?php
    if ($name || $secondary_information): ?>
        <div class="new-yorkers-item__info">
            <?php if ($name): ?>
                <div class="new-yorkers-item__title font-label-md font-uppercase theme__text--highlight">
                    <a href="<?php echo get_permalink($post_id); ?>">
                        <?php echo wp_kses_post($name); ?>
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($secondary_information): ?>
                <div class="new-yorkers-item__secondary font-label-md theme__text--secondary">
                    <?php echo wp_kses_post($secondary_information); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="new-yorkers-item__testimonial-text font-heading-md theme__text--highlight" data-animate-text="typewriter">
        <?php echo wp_kses_post($short_text); ?>
    </div>
    
</div>

<?php endif; ?>
