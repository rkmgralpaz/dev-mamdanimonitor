<?php 

get_header(); 

global $wp_query;

$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

if($wp_query->found_posts){
    //$title = "{$query->found_posts} Results for: \"{$search_query}\":";
    $title = "<span class='font-display-sm'>{$wp_query->found_posts} Results for: \"{$search_query}\"</span>";
    $blurb = '';
    $results_page_classes = '';
}else{
    //$title = "No Results for \"{$search_query}\";
    $title = "<span class='font-display-sm'>No Results for \"{$search_query}\"<span>";
    $blurb = 'Try searching with different keywords, or check your spelling';
    $results_page_classes = 'page-search-results--no-results';
}

$items_title_style = 'title-case';

?>

<div class="page-search-results <?= $results_page_classes ?> theme theme--blue theme--mode-neutral">

    <div class="page-search-results__header">

    <?php 

    $header_args = [
        'layout'                => 'layout--centered',
        'title'                 =>  $title,
        'heading_tag'           => 'h1',
        'title_style'           => 'caps-large',
        'blurb'                 => $blurb,
    ];
    get_template_part('partials/components/component', 'header', $header_args);

    ?>

    </div>


    <div class="js-module module block-items-list theme theme--blue theme--mode-neutral" >

<?php 

if (!empty($posts)) :

    //--- create groups ---//

    $post_groups = [
        'page' =>[
            'title' => '',
            'posts' => []
        ],
        'events' =>[
            'title' => 'Events & Programs',
            'posts' => []
        ],
        'programs' =>[
            'title' => 'Recorded Programs',
            'posts' => []
        ],
        'news' =>[
            'title' => 'News & Insights',
            'posts' => []
        ],
        'people' =>[
            'title' => 'People',
            'posts' => []
        ],
        'ungroup' =>[
            'title' => 'Ungroup',
            'posts' => []
        ],
    ];

    //--- save posts at groups ---//

   foreach ($posts as $post) :

        $title = $post->post_title;
        $heading_tag = '';
        $secondary_info = '';
        $text = '';
        $link = $post->ID > 0 ? get_permalink($post->ID) : $post->guid;
        $link_target = '';
        $post_type = $post->post_type;
        if($post_type == 'people'){
            $external_link = get_field('external_link', $post->ID);
            if($external_link){
                $link = $external_link;
                $link_target = '_blank';
            }elseif(get_field('bio', $post->ID) == ''){
                $link = BASE_URL.'people';
            }
        }

        if(!empty($post_groups[$post_type])){
            array_push($post_groups[$post_type]['posts'], [
                'title' => $title,
                'heading_tag' => $heading_tag,
                'secondary_info' => $secondary_info,
                'text' => $text,
                'link' => $link,
                'link_target' => $link_target,
                'post_type' => $post_type,
            ]);
        }else{
            array_push($post_groups['ungroup']['posts'], [
                'title' => $title,
                'heading_tag' => $heading_tag,
                'secondary_info' => $secondary_info,
                'text' => $text,
                'link' => $link,
                'link_target' => $link_target,
                'post_type' => $post_type,
            ]);
        }

    endforeach;

    //--- print list by groups ---//

    foreach ($post_groups as $group) :

        if(!empty($group['posts'])):

            echo '<div class="block-items-list__group" data-animate="fade-up">';
            
            if(!empty($group['title'])):
                echo '<div class="block-items-list__group-title font-label-md theme__text--secondary">'.$group['title'].'</div>';
            endif;
            
                echo '<div class="block-items-list__items">';

                foreach ($group['posts'] as $post) :

                ?>

                <a href="<?= $post['link'] ?>" target="<?= $post['link_target'] ?>" class="block-items-list__item">

                    <div class="block-items-list__item-body">

                        <div class="block-items-list__item-top">

                            <div class="block-items-list__item-heading">
                                <?php
                                $title_class = 'font-body-md theme__text--default';
                                if ($items_title_style === 'caps') {
                                    $title_class = 'font-display-xs';
                                } elseif ($items_title_style === 'title-case') {
                                    $title_class = 'font-heading-md';
                                }
                                ?>
                                <?php if (!empty($post['title'])) : ?>
                                    <div class='block-items-list__item-title'>
                                        <?php
                                        echo get_dynamic_heading(
                                            $post['title'],
                                            $post['heading_tag'],
                                            $title_class . ' theme__text--default',  
                                        );
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($post['secondary_info'])): ?>
                                    <div class='block-items-list__item-secondary font-body-md theme__text--default'>
                                        <?php echo esc_html($post['secondary_info']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($post['text'])) : ?>
                                <div class='block-items-list__item-text font-body-md theme__text--default'>
                                    <?php echo wp_kses_post($post['text']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php echo get_button([
                            'html_text' => 'Read More',
                            'tag' => 'div',
                            'icon' => 'arrow-right',
                            'class' => 'btn--plain'
                        ]); ?>

                    </div>

                </a>

                <?php

                endforeach;

                echo '</div>';

            echo '</div>';

        endif;

    endforeach;

endif;

wp_reset_postdata();

?>

    </div>

</div>
    
<?php

get_footer(); 

?>
