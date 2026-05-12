<?php
$boxes = get_field('dashboard_v2_boxes');

$show_personnel = isset($boxes['personnel']['show'])         ? (bool) $boxes['personnel']['show']         : true;
$show_policies  = isset($boxes['policies_programs']['show']) ? (bool) $boxes['policies_programs']['show'] : true;
$show_news      = isset($boxes['news']['show'])              ? (bool) $boxes['news']['show']              : true;
$news_variant   = $boxes['news']['variant'] ?? 'slider';

$policies_link   = $boxes['policies_programs']['link'] ?? '';
$policies_number = (int) ($boxes['policies_programs']['number_of_items'] ?? 4);
$policies_posts  = $boxes['policies_programs']['posts'] ?? [];

$news_link       = $boxes['news']['link'] ?? '';
$news_number     = (int) ($boxes['news']['number_of_posts'] ?? 5);
$news_query_args = [
    'post_type'      => 'blog',
    'posts_per_page' => $news_number,
    'paged'          => 1,
    'meta_query'     => [
        'relation' => 'OR',
        ['key' => 'date', 'compare' => 'EXISTS'],
        ['key' => 'date', 'compare' => 'NOT EXISTS'],
    ],
    'orderby'  => ['meta_value_num' => 'DESC', 'date' => 'DESC', 'title' => 'ASC'],
    'meta_key' => 'date',
];
$news_posts = get_posts($news_query_args);

$personnel_link = $boxes['personnel']['link'] ?? '';
$personnel_args = [
    'post_type'      => 'personnel',
    'posts_per_page' => $boxes['personnel']['number_of_posts'] ?? 10,
    'paged'          => 1,
    'meta_query'     => [
        'relation' => 'OR',
        ['key' => 'date', 'compare' => 'EXISTS'],
        ['key' => 'date', 'compare' => 'NOT EXISTS'],
    ],
    'orderby'  => ['meta_value_num' => 'DESC', 'date' => 'DESC', 'title' => 'ASC'],
    'meta_key' => 'date',
];
$personnel_posts = get_posts($personnel_args);

$active_blocks = (int)$show_policies + (int)$show_news + (int)$show_personnel;
if ($active_blocks < 2) $active_blocks = 2;
?>

<div class="js-module module block-hero-dashboard-v2 dashboard-v3">
    <div class="dashboard-v3__intro">
        <h1 class="dashboard-v3__title font-display-lg" data-animate="fade-up" data-animate-delay="100">
            <?= get_field('dashboard_title'); ?>
        </h1>
        <div class="dashboard-v3__subtitle font-body-lg" data-animate="fade-up" data-animate-delay="200">
            <?= get_field('dashboard_intro'); ?>
        </div>
    </div>

    <div class="dashboard-v3__boxes" data-blocks="<?= $active_blocks; ?>">

        <?php if ($show_policies && !empty($policies_posts)) : ?>
        <div class="dashboard-v3__box dashboard-v3__box--policies" data-animate="fade-up" data-animate-delay="0">
            <div class="dashboard-v3__box-header">
                <h2 class="dashboard-v3__box-title font-heading-md">Policies &amp; Programs</h2>
                <?php if ($policies_link) : ?>
                    <?= get_button([
                        'href'       => $policies_link,
                        'class'      => 'dashboard-v3__box-viewall btn--subtle btn--icon-after',
                        'icon'       => 'arrow-right',
                        'aria-label' => 'View all Policies & Programs',
                        'text'       => 'VIEW all',
                    ]); ?>
                <?php endif; ?>
            </div>
            <hr class="dashboard-v3__divider">
            <ul class="dashboard-v3__policies-list">
                <?php
                $count = 0;
                foreach ($policies_posts as $policy) :
                    if ($count >= $policies_number) break;
                    $count++;
                    $policy_url   = trailingslashit(get_post_type_archive_link('policies-programs')) . '#/' . get_post_field('post_name', $policy) . '/';
                    $policy_title = get_the_title($policy);
                ?>
                    <?php if ($count > 1) : ?><li class="dashboard-v3__policies-divider" aria-hidden="true"></li><?php endif; ?>
                    <li class="dashboard-v3__policy-item">
                        <a href="<?= esc_url($policy_url); ?>" class="dashboard-v3__policy-link" data-cursor="read-our-analysis">
                            <span class="dashboard-v3__policy-arrow" aria-hidden="true"></span>
                            <span class="dashboard-v3__policy-text font-heading-md"><?= esc_html($policy_title); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if ($show_news && !empty($news_posts)) : ?>
        <div class="dashboard-v3__box dashboard-v3__box--news dashboard-v3__box--news-<?= esc_attr($news_variant); ?> theme theme--1 theme--mode-bright"
             data-news-variant="<?= esc_attr($news_variant); ?>"
             data-animate="fade-up" data-animate-delay="300">
            <div class="dashboard-v3__box-header">
                <h2 class="dashboard-v3__box-title font-heading-md">Latest News</h2>
                <?php if ($news_link) : ?>
                    <?= get_button([
                        'href'       => $news_link,
                        'class'      => 'dashboard-v3__box-viewall btn--subtle btn--icon-after',
                        'icon'       => 'arrow-right',
                        'aria-label' => 'View all news',
                        'text'       => 'VIEW all',
                    ]); ?>
                <?php endif; ?>
            </div>
            <hr class="dashboard-v3__divider">

            <?php if ($news_variant === 'slider') : ?>
                <div class="dashboard-v3__slider-controls js-news-controls">
                    <div class="dashboard-v3__slider-pagination js-news-pagination">
                        <?php foreach ($news_posts as $i => $post) : ?>
                            <button class="dashboard-v3__slider-num js-news-num font-label-md <?= $i === 0 ? 'is-active' : ''; ?>"
                                    data-index="<?= $i; ?>"
                                    aria-label="Noticia <?= $i + 1; ?>">
                                <?= $i + 1; ?>
                            </button>
                        <?php endforeach; ?>
                        <span class="dashboard-v3__slider-progress js-news-progress" aria-hidden="true"></span>
                    </div>
                    <button class="dashboard-v3__slider-pause js-news-pause" aria-label="Pausar slider">
                        <svg class="dashboard-v3__slider-pause-ico dashboard-v3__slider-pause-ico--pause" width="9" height="12" viewBox="0 0 9 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="0" y="0" width="3" height="12" fill="currentColor"/>
                            <rect x="6" y="0" width="3" height="12" fill="currentColor"/>
                        </svg>
                        <svg class="dashboard-v3__slider-pause-ico dashboard-v3__slider-pause-ico--play" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <polygon points="0,0 11,6 0,12" fill="currentColor"/>
                        </svg>
                    </button>
                </div>

                <div class="dashboard-v3__slider-track js-news-track">
                    <?php foreach ($news_posts as $i => $post) :
                        $post_date   = get_field('date', $post->ID);
                        $post_author = get_field('author', $post->ID);
                        $entry_type   = get_field('entry_type', $post->ID);
                        $is_external  = ($entry_type === 'external');
                        $external_url = get_field('external_url', $post->ID);
                        $post_url    = ($is_external && $external_url) ? $external_url : get_permalink($post);
                        $post_target = $is_external ? '_blank' : '';
                    ?>
                        <div class="dashboard-v3__slide <?= $i === 0 ? 'is-active' : ''; ?>" data-index="<?= $i; ?>">
                            <div class="dashboard-v3__slide-content">
                                <div class="dashboard-v3__slide-meta font-label-sm">
                                    <?php if ($post_date) : ?>
                                        <span class="dashboard-v3__slide-date"><?= esc_html($post_date); ?></span>
                                    <?php endif; ?>
                                    <?php if ($post_author) : ?>
                                        <span class="dashboard-v3__slide-author"><?= esc_html($post_author); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="dashboard-v3__slide-title font-heading-md"><?= esc_html($post->post_title); ?></h3>
                            </div>
                            <?= get_button([
                                'href'   => $post_url,
                                'target' => $post_target,
                                'class'  => 'dashboard-v3__slide-cta btn--primary btn--icon-after',
                                'icon'   => 'arrow-up-right',
                                'text'   => 'read more',
                            ]); ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else : ?>
                <div class="dashboard-v3__stacked-list">
                    <?php
                    $stacked_count = 0;
                    foreach ($news_posts as $post) :
                        if ($stacked_count >= 3) break;
                        $stacked_count++;
                        $post_date    = get_field('date', $post->ID);
                        $post_author  = get_field('author', $post->ID);
                        $entry_type   = get_field('entry_type', $post->ID);
                        $is_external  = ($entry_type === 'external');
                        $external_url = get_field('external_url', $post->ID);
                        $post_url     = ($is_external && $external_url) ? $external_url : get_permalink($post);
                        $post_target  = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
                        $meta_parts   = array_filter([$post_date, $post_author]);
                    ?>
                        <a href="<?= esc_url($post_url); ?>"<?= $post_target; ?> class="dashboard-v3__stacked-item">
                            <?php if (!empty($meta_parts)) : ?>
                                <div class="dashboard-v3__stacked-meta font-label-sm">
                                    <?= esc_html(implode(' — ', $meta_parts)); ?>
                                </div>
                            <?php endif; ?>
                            <div class="dashboard-v3__stacked-title font-heading-md"><?= esc_html($post->post_title); ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($show_personnel && !empty($personnel_posts)) : ?>
        <div class="dashboard-v3__box dashboard-v3__box--personnel" data-animate="fade-up" data-animate-delay="600">
            <div class="dashboard-v3__box-header">
                <h2 class="dashboard-v3__box-title font-heading-md">Personnel</h2>
                <?php if ($personnel_link) : ?>
                    <?= get_button([
                        'href'       => $personnel_link,
                        'class'      => 'dashboard-v3__box-viewall btn--subtle btn--icon-after',
                        'icon'       => 'arrow-right',
                        'aria-label' => 'View all Personnel',
                        'text'       => 'VIEW all',
                    ]); ?>
                <?php endif; ?>
            </div>
            <hr class="dashboard-v3__divider">
            <div class="personnel-ticker-list-holder">
                <ul class="personnel-ticker-list">
                    <?php foreach ($personnel_posts as $item) : ?>
                        <li class="personnel-ticker-item js-ticker-item">
                            <a href="<?= esc_url(trailingslashit(get_post_type_archive_link('personnel')) . '#/' . $item->post_name . '/'); ?>" class="personnel-ticker-item__link" data-cursor="learn-more">
                                <span class="personnel-ticker-item__title font-display-xs"><?= esc_html($item->post_title); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php
unset($boxes, $show_policies, $show_news, $show_personnel, $news_variant);
unset($policies_link, $policies_number, $policies_posts, $policies_post, $count, $policy, $policy_url, $policy_title);
unset($news_link, $news_number, $news_query_args, $news_posts);
unset($personnel_link, $personnel_args, $personnel_posts);
unset($active_blocks, $post, $post_date, $post_author, $post_url, $meta_parts, $stacked_count, $i);
?>
