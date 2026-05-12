<?php

get_header();

$search_term     = isset($_GET['s']) ? trim(sanitize_text_field($_GET['s'])) : '';
$current_filter  = isset($_GET['cpt']) ? sanitize_key($_GET['cpt']) : '';
$current_page    = isset($_GET['pn']) ? max(1, (int)$_GET['pn']) : 1;
$per_page        = 18;

$post_types = smr_resolve_filter_to_post_types($current_filter);
$results    = smr_relevance_search($search_term, $post_types, $current_page, $per_page);
$results    = smr_handle_timeline_anchor($results, $current_filter);

if ($current_filter) {
    $all_results = smr_relevance_search($search_term, null, 1, 1);
    $all_results = smr_handle_timeline_anchor($all_results, '');
    $all_by_type = $all_results['by_type'];
} else {
    $all_by_type = $results['by_type'];
}

$by_type_for_chips = $all_by_type;
$total_all         = array_sum($by_type_for_chips);

$chips = smr_compute_visible_chips($by_type_for_chips);
$total = $results['total'];

$build_url = function(array $overrides = []) use ($search_term) {
    $params = array_merge(['s' => $search_term], $overrides);
    $params = array_filter($params, function($v) { return $v !== '' && $v !== null; });
    return home_url('/?' . http_build_query($params));
};

?>

<div class="page-search-results theme theme--1 theme--mode-light">

    <div class="page-search-results__inner">

        <div class="page-search-results__header">
            <h1 class="page-search-results__title font-display-sm">
                <?php if ($total_all > 0) : ?>
                    <?php echo (int)$total_all; ?> RESULTS FOR &ldquo;<?php echo esc_html($search_term); ?>&rdquo;
                <?php else : ?>
                    No results for &ldquo;<?php echo esc_html($search_term); ?>&rdquo;
                <?php endif; ?>
            </h1>
            <?php if ($total_all === 0) : ?>
                <p class="page-search-results__blurb font-body-md">Try searching with different keywords, or check your spelling.</p>
            <?php endif; ?>

            <div class="page-search-results__separator" aria-hidden="true"></div>

            <?php if (!empty($chips)) : ?>
            <div class="page-search-results__filters" role="tablist" aria-label="Filter results by type">

                <a href="<?php echo esc_url($build_url(['cpt' => null, 'pn' => null])); ?>"
                   class="search-chip font-body-md<?php echo !$current_filter ? ' search-chip--active' : ''; ?>"
                   role="tab"
                   aria-selected="<?php echo !$current_filter ? 'true' : 'false'; ?>">
                    <span class="search-chip__label">All</span>
                    <span class="search-chip__count"><?php echo (int)$total_all; ?></span>
                </a>

                <?php foreach ($chips as $chip) : ?>
                    <?php $is_active = ($current_filter === $chip['slug']); ?>
                    <a href="<?php echo esc_url($build_url(['cpt' => $chip['slug'], 'pn' => null])); ?>"
                       class="search-chip font-body-md<?php echo $is_active ? ' search-chip--active' : ''; ?>"
                       role="tab"
                       aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>">
                        <span class="search-chip__label"><?php echo esc_html($chip['label']); ?></span>
                        <span class="search-chip__count"><?php echo (int)$chip['count']; ?></span>
                    </a>
                <?php endforeach; ?>

            </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($results['posts'])) : ?>
        <div class="page-search-results__grid">
            <?php foreach ($results['posts'] as $post) : ?>
                <?php include __DIR__ . '/partials/components/component-search-result-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($results['total_pages'] > 1) : ?>
            <?php
            $cur   = $results['current_page'];
            $total_pages = $results['total_pages'];
            $window = 2;
            $start = max(2, $cur - $window);
            $end   = min($total_pages - 1, $cur + $window);
            ?>
            <nav class="page-search-results__pagination" aria-label="Results pagination">

                <?php if ($cur > 1) : ?>
                    <?php echo get_button([
                        'href'       => esc_url($build_url(['pn' => $cur - 1])),
                        'icon'       => 'chevron-left',
                        'class'      => 'btn--primary btn--icon-only',
                        'aria-label' => 'Previous page',
                    ]); ?>
                <?php else : ?>
                    <?php echo get_button([
                        'tag'        => 'button',
                        'icon'       => 'chevron-left',
                        'class'      => 'btn--primary btn--icon-only btn--unhoverable',
                        'aria-label' => 'Previous page',
                        'disabled'   => 'disabled',
                    ]); ?>
                <?php endif; ?>

                <ul class="page-search-results__pages">
                    <li>
                        <a href="<?php echo esc_url($build_url(['pn' => 1])); ?>"
                           class="page-search-results__page-link font-label-md<?php echo $cur === 1 ? ' is-active' : ''; ?>">1</a>
                    </li>
                    <?php if ($start > 2) : ?>
                        <li class="page-search-results__page-ellipsis font-label-md">&hellip;</li>
                    <?php endif; ?>
                    <?php for ($i = $start; $i <= $end; $i++) : ?>
                        <li>
                            <a href="<?php echo esc_url($build_url(['pn' => $i])); ?>"
                               class="page-search-results__page-link font-label-md<?php echo $cur === $i ? ' is-active' : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($end < $total_pages - 1) : ?>
                        <li class="page-search-results__page-ellipsis font-label-md">&hellip;</li>
                    <?php endif; ?>
                    <?php if ($total_pages > 1) : ?>
                        <li>
                            <a href="<?php echo esc_url($build_url(['pn' => $total_pages])); ?>"
                               class="page-search-results__page-link font-label-md<?php echo $cur === $total_pages ? ' is-active' : ''; ?>"><?php echo $total_pages; ?></a>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if ($cur < $total_pages) : ?>
                    <?php echo get_button([
                        'href'       => esc_url($build_url(['pn' => $cur + 1])),
                        'icon'       => 'arrow-right',
                        'class'      => 'btn--primary btn--icon-only',
                        'aria-label' => 'Next page',
                    ]); ?>
                <?php else : ?>
                    <?php echo get_button([
                        'tag'        => 'button',
                        'icon'       => 'arrow-right',
                        'class'      => 'btn--primary btn--icon-only btn--unhoverable',
                        'aria-label' => 'Next page',
                        'disabled'   => 'disabled',
                    ]); ?>
                <?php endif; ?>

            </nav>
        <?php endif; ?>

    </div>

</div>

<?php get_footer(); ?>
