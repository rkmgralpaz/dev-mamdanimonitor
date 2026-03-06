<?php
$args = array_merge([
    'media_type' => 'image',
    'media_image' => null,
    'media_video_url' => '',
    'media_video_file' => null,
    'media_video_cover' => null,
    'layout' => 'with-margins',
    'aspect_ratio_desktop' => '16-9',
    'aspect_ratio_mobile' => '1-1',
    'media_caption' => '',
    'custom_class' => '',
    // Video settings
    'autoplay' => false,
    'muted' => false,
    'loop' => false,
    'controls' => true,
    'playsinline' => true,
], $args);
extract($args);

// No renderizar si no hay media
if (empty($media_image) && empty($media_video_url) && empty($media_video_file)) {
    return;
}

$layout_class = 'component-media--' . $layout;
$ratio_desktop_class = 'component-media--ratio-desktop-' . $aspect_ratio_desktop;
$ratio_mobile_class = 'component-media--ratio-mobile-' . $aspect_ratio_mobile;
?>

<div class="js-module component-media <?php echo esc_attr("$layout_class $ratio_desktop_class $ratio_mobile_class $custom_class"); ?>">
    <div class="component-media__wrapper">

        <?php if ($media_type === 'image' && !empty($media_image)) : ?>
            <div class="component-media__image">
                <img src="<?php echo esc_url($media_image['url']); ?>"
                    alt="<?php echo esc_attr($media_image['alt'] ?? ''); ?>"
                    loading="lazy">
            </div>

        <?php elseif ($media_type === 'video_url' && !empty($media_video_url)) : ?>
            <div class="component-media__video"
                data-video-url="<?php echo esc_url($media_video_url); ?>"
                data-autoplay="<?php echo $autoplay ? '1' : '0'; ?>"
                data-muted="<?php echo $muted ? '1' : '0'; ?>"
                data-loop="<?php echo $loop ? '1' : '0'; ?>"
                data-controls="<?php echo $controls ? '1' : '0'; ?>">

                <?php if (!empty($media_video_cover)) : ?>
                    <div class="component-media__video-cover">
                        <img src="<?php echo esc_url($media_video_cover['url']); ?>"
                            alt="<?php echo esc_attr($media_video_cover['alt'] ?? ''); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>

                <div class="component-media__video-embed">
                    <!-- El iframe se cargará vía JavaScript cuando entre al viewport -->
                </div>
            </div>

        <?php elseif ($media_type === 'video_file' && !empty($media_video_file)) : ?>
            <div class="component-media__video">
                <video
                    class="component-media__video-player"
                    <?php echo $autoplay ? 'autoplay' : ''; ?>
                    <?php echo $muted ? 'muted' : ''; ?>
                    <?php echo $loop ? 'loop' : ''; ?>
                    <?php echo $controls ? 'controls' : ''; ?>
                    <?php echo $playsinline ? 'playsinline' : ''; ?>
                    <?php if (!empty($media_video_cover)) : ?>
                    poster="<?php echo esc_url($media_video_cover['url']); ?>"
                    <?php endif; ?>>
                    <source src="<?php echo esc_url($media_video_file['url']); ?>" type="<?php echo esc_attr($media_video_file['mime_type'] ?? 'video/mp4'); ?>">
                    Your browser does not support the video tag.
                </video>
            </div>
        <?php endif; ?>

        <?php if (!empty($media_caption)) : ?>
            <div class="component-media__caption font-body-sm theme__text--secondary">
                <?php echo wp_kses_post($media_caption); ?>
            </div>
        <?php endif; ?>
    </div>
</div>