<?php

/**
 * Template para testimonial layout 'video'
 * 
 * @var array $args - Variables pasadas desde get_template_part
 */

extract($args);

$mode = $testimonial['mode'] ?? 'url';
$autoplay = $testimonial['autoplay'] ?? false;
$video_url = $testimonial['video_url'] ?? '';
$video_file = $testimonial['video_file'] ?? null;
$adds = $testimonial['adds'] ?? [];
$poster = $testimonial['poster'] ?? null;
$poster_default = $testimonial['poster_default'] ?? '';
$video_thumb = $testimonial['video_thumb'] ?? null;

// Determinar poster
$poster_img = '';
if (in_array('poster', $adds) && !empty($poster)) {
    $poster_img = $poster['url'];
} elseif (!empty($poster_default)) {
    $poster_img = $poster_default;
}

if (in_array('video_thumb', $adds) && !empty($video_thumb)) {
    $video_thumb_url = $video_thumb['url'];
}

// Forzar aspect ratio 9:16 para videos
$aspect_ratio = 9 / 16; // 0.5625

$video_src = $mode == 'file' && !empty($video_file) ? $video_file['url'] : $video_url;
$animate_delay = $animate_delay ?? 0;

if ($video_src):
?>

    <div class="new-yorkers-item__testimonial new-yorkers-item__testimonial--video" data-animate="fade-up"<?php echo $animate_delay ? ' data-animate-delay="' . esc_attr($animate_delay) . '"' : ''; ?>>
        <?php if (!empty($video_thumb_url)): ?>
            <button class="new-yorkers-item__testimonial-video-thumb"
                data-img-src="<?php echo esc_url($poster_img); ?>"
                data-video-src="<?php echo esc_url($video_src); ?>"
                data-aspect-ratio="<?php echo esc_attr($aspect_ratio); ?>"
                data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
                data-cursor="play-video">
                <video src="<?= $video_thumb_url; ?>"
                    width="100%"
                    height="100%"
                    alt=""
                    draggable="false"
                    muted 
                    autoplay 
                    loop
                    playsinline
                    webkit-playsinline
                    preload="metadata"></video>
            </button>
        <?php elseif ($poster_img): ?>
            <button class="new-yorkers-item__testimonial-video-thumb"
                data-img-src="<?php echo esc_url($poster_img); ?>"
                data-video-src="<?php echo esc_url($video_src); ?>"
                data-aspect-ratio="<?php echo esc_attr($aspect_ratio); ?>"
                data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
                data-cursor="play-video">
                <img src="<?php echo esc_url($poster_img); ?>"
                    width="100%"
                    height="100%"
                    alt=""
                    draggable="false" />
            </button>
        <?php else: ?>
            <div class="new-yorkers-item__testimonial-video" style="aspect-ratio:<?php echo esc_attr($aspect_ratio); ?>">
                <video <?php echo $autoplay ? 'autoplay' : ''; ?> 
                    controls
                    playsinline
                    webkit-playsinline
                    preload="metadata"
                    >
                    <?php if ($mode == 'file' && !empty($video_file)): ?>
                        <source src="<?php echo esc_url($video_file['url']); ?>"
                            type="<?php echo esc_attr($video_file['mime_type'] ?? 'video/mp4'); ?>">
                    <?php endif; ?>
                </video>
            </div>
        <?php endif; ?>

        <?php
        // Mostrar name y secondary_information agrupados debajo del video
        if ($name || $secondary_information): ?>
            <div class="new-yorkers-item__info">
                <?php if ($name): ?>
                    <div class="new-yorkers-item__title font-label-md font-uppercase theme__text--highlight">
                        <a href="<?php echo get_permalink($post_id); ?>" data-cursor="play-video">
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