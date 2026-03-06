<?php
/**
 * Template para testimonial layout 'image'
 * 
 * @var array $args - Variables pasadas desde get_template_part
 */

extract($args);
$image = $testimonial['image'] ?? null;
$text = $testimonial['text'] ?? '';
$short_text = $testimonial['short_text'] ?? $text;

if ($image || $text):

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
    
    // Seleccionar una combinación al azar
    $random_config = $valid_combinations[array_rand($valid_combinations)];
    
    $test_theme_class = $random_config['theme'];
    $test_mode_class = $random_config['mode']; 
    */

    $test_theme_class = $theme['theme'];
    $test_mode_class = $theme['mode'];

    $animate_delay = $animate_delay ?? 0;
    // ----------------------------------------------------------------------------
?>

<div class="new-yorkers-item__testimonial new-yorkers-item__testimonial--image" data-animate="fade-up"<?php echo $animate_delay ? ' data-animate-delay="' . esc_attr($animate_delay) . '"' : ''; ?> data-cursor="<?= $cursor == 'dark' ? 'view-more-dark' : 'view-more'; ?>">
    
    <div class="testimonial-image-wrapper theme <?php echo esc_attr($test_theme_class); ?> <?php echo esc_attr($test_mode_class); ?>"> <!-- Wrapper relativo para posicionar el hover -->
        <?php if ($image && !empty($image['url'])): ?>
            <img src="<?php echo esc_url($image['url']); ?>" 
                 alt="<?php echo esc_attr($image['alt'] ?? ''); ?>" 
                 class="new-yorkers-item__testimonial-image"
                 
                 >
        <?php endif; ?>

        <?php if ($short_text): ?>
            <div class="testimonial-quote-box">
                <div class="testimonial-quote-icon">
                    <svg width="83" height="55" viewBox="0 0 83 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g class="quote-parts">
                            <path d="M32.4112 -0.000976562L32.4043 23.616C32.4043 26.6641 32.3778 28.865 31.6475 31.8926C28.3355 45.633 14.0773 54.4283 0.130758 54.0027L0.0570326 42.0114C3.22304 41.3161 6.39044 40.7331 9.08627 38.8443C12.728 36.2944 14.3055 31.6572 14.1886 27.3718H0V0.204329L0.208656 -0.000976562H32.4112Z" fill="var(--icon-highlight)"/>
                            <path d="M83.2696 -0.000976562L83.2627 23.616C83.2627 26.6641 83.2362 28.865 82.5059 31.8926C79.1939 45.633 64.9357 54.4283 50.9892 54.0027L50.9154 42.0114C54.0814 41.3161 57.2488 40.7331 59.9447 38.8443C63.5864 36.2944 65.1639 31.6572 65.047 27.3718H50.8584V0.204329L51.0671 -0.000976562H83.2696Z" fill="var(--icon-highlight)"/>
                        </g>
                    </svg>
                </div>
                <div class="new-yorkers-item__testimonial-text font-heading-md theme__text--default" data-animate-text="typewriter">
                    <?php echo wp_kses_post($short_text); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php
    // Mostrar name y secondary_information agrupados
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
</div>

<?php endif; ?>
