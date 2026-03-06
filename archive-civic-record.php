<?php

if (isset($_GET['action']) && $_GET['action'] == 'read'):

    //esto se usa en el wp-admin para cargar la lista de posts en Civic Records archive page
    include 'functions-includes/reorder-civic-records-read-list.php';

elseif (isset($_POST['action']) && $_POST['action'] == 'save'):

    //esto se usa en el wp-admin para guardar la lista reordenada de posts en Civic Records archive page
    include 'functions-includes/reorder-civic-records-save-list.php';

else:


    $pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
    $pn = $pn ?: 1;
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    $posts_per_page = 24;

    function get_list_html($params = ['pn' => 1, 'posts_per_page' => 24])
    {

        $html = '';

        $num = 0;

        $sort_by_date = get_field('sort_by_date', 'civic-record') ?? 0;
        if ($sort_by_date):
            $args = array(
                'post_type'      => 'civic-record',
                'post_status'    => 'publish',
                'posts_per_page' => $params['posts_per_page'],
                'paged'          => $params['pn'],
                'meta_key' => 'date',
                'orderby' => array(
                    'meta_value_num' => 'DESC', // fecha ACF (Ymd)
                    'title'          => 'ASC',  // empate → orden alfabético
                ),
                'suppress_filters' => false,
            );
        else:
            $args = array(
                'post_type'      => 'civic-record',        // o tu CPT
                'post_status'    => 'publish',
                'posts_per_page' => $params['posts_per_page'],
                'paged'          => $params['pn'],
            );
        endif;

        $query = new WP_Query($args);

        if ($query->have_posts()):

            while ($query->have_posts()) : $query->the_post();

                $num++;
                $id = get_field('id'); //es el id del post original
                $permalink = get_permalink();
                $post_title = get_the_title();
                $post_type = get_post_type($id);
                $post_date = get_field('date', $id); //get_the_date('M j, Y',$id);

                if ($params['pn'] == 1 && $num < 5):
                    $fade_mode = 'data-animate="fade-in"'; //'data-animate="fade-up"';
                    $fade_delay = 'data-animate-delay="' . (100 * $num) . '"';
                else:
                    $fade_mode = 'data-animate="fade-in"';
                    $fade_delay = 'data-animate-delay="100"';
                endif;

                // === capturar template part ===
                ob_start();
                get_template_part('partials/components/component-labels', null, ['terms' => [$post_type]]);
                $tag = ob_get_clean();
                // ==============================
                

                if ($post_type == 'personnel'):
                    $role = get_field('role', $id);
                    $title_position = get_field('department', $id);
                    $post_role_position = [];
                    if (!empty($role)):
                        $post_role_position[] .= $role;
                    endif;
                    if (!empty($title_position)):
                        $post_role_position[] .= $title_position;
                    endif;
                    $post_role_position_str = implode(' / ', $post_role_position);

                    $taxonomy_tags = [];
                    //$terms = wp_get_post_terms($post_id, 'filter-type');
                    $terms = wp_get_post_terms($id, 'filter-risk-per');
                    if (!empty($terms) && !is_wp_error($terms)) {
                        $term_names = array_map(function ($term) {
                            return $term->name;
                        }, $terms);
                        ob_start();
                        get_template_part('partials/components/component-labels', null, ['terms' => $term_names]);
                        $taxonomy_tags[] = ob_get_clean();
                    }
                    $taxonomy_tags_html = '<div class="block-civic-record__post-tags">'.implode('',$taxonomy_tags).'</div>';

                    $html .= "
                <a href='{$permalink}' class='block-civic-record__item block-civic-record__item--personnel' data-theme='theme--3' {$fade_mode} {$fade_delay} data-mnp='{$query->max_num_pages}'>
                    <div class='item__date-mobile font-label-md'>{$post_date}</div>
                    <div class='item__line-mobile'></div>
                    <div class='item__content'>
                        <div class='item__title font-display-sm'>{$post_title}</div>
                        <div class='item__role-position font-label-md'>{$post_role_position_str}</div>
                        <div class='block-civic-record__tags theme theme--3 theme--mode-light'>{$tag}{$taxonomy_tags_html}</div>
                    </div>
                    <div class='item__line'></div>
                    <div class='item__date font-label-md'>{$post_date}</div>
                </a>
                ";
                elseif ($post_type == 'statements'):
                    $post_quote = strip_tags(get_field('blurb_extract', $id));
                    $post_author = strip_tags(get_field('author', $id));
                    if (!empty($post_quote)):
                        $post_quote = "{$post_quote}";
                    endif;

                    $taxonomy_tags = [];
                    //$terms = wp_get_post_terms($post_id, 'filter-type-st');
                    $terms = wp_get_post_terms($id, 'filter-risk-st');
                    if (!empty($terms) && !is_wp_error($terms)) {
                        $term_names = array_map(function ($term) {
                            return $term->name;
                        }, $terms);
                        ob_start();
                        get_template_part('partials/components/component-labels', null, ['terms' => $term_names]);
                        $taxonomy_tags[] = ob_get_clean();
                    }
                    $taxonomy_tags_html = '<div class="block-civic-record__post-tags">'.implode('',$taxonomy_tags).'</div>';

                    $html .= "
                <a href='{$permalink}' class='block-civic-record__item block-civic-record__item--statements' data-theme='theme--2' {$fade_mode} {$fade_delay} data-mnp='{$query->max_num_pages}'>
                    <div class='item__date-mobile font-label-md'>{$post_date}</div>
                    <div class='item__line-mobile'></div>
                    <div class='item__content'>
                        <div class='item__icon'>
                            <svg xmlns='http://www.w3.org/2000/svg' version='1.1' width='85' height='66' viewBox='0 0 85 66'>
                                <path d='M38.9,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14H0V.3L.3,0h38.7Z' fill='currentColor'></path>
                                <path d='M84.3,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14h-17V.3L45.6,0h38.7Z' fill='currentColor'></path>
                            </svg>
                        </div>
                        <div class='item__quote font-body-xl'>{$post_quote}</div>
                        <div class='item__author font-label-md'>{$post_author}</div>
                        <!--<div class='item__tag font-label-md'>{$post_type}</div>-->
                        <div class='block-civic-record__tags theme theme--2 theme--mode-light'>{$tag}{$taxonomy_tags_html}</div>
                    </div>
                    <div class='item__line'></div>
                    <div class='item__date font-label-md'>{$post_date}</div>
                </a>
                ";
                elseif ($post_type == 'policies-programs'):
                    $post_title = get_the_title($id);
                    $item_media = get_field('media',$id);
                    $add_media = get_field('add_media', $id);
                    $item_img = "";
                    if( $add_media && !empty($item_media)):
                        foreach($item_media['media_gallery'] as $md):
                            if($md['acf_fc_layout'] == 'image' && !empty($md['image'])):
                                $item_img = "<div class='item__img'><img src='{$md['image']['url']}' loading='lazy' alt='' draggable='false'/></div>";
                            endif;
                        endforeach;
                    endif;

                    $taxonomy_tags = [];
                    //$terms = wp_get_post_terms($post_id, 'filter-type-pol');
                    $terms = wp_get_post_terms($id, 'filter-risk-pol');
                    if (!empty($terms) && !is_wp_error($terms)) {
                        $term_names = array_map(function ($term) {
                            return $term->name;
                        }, $terms);
                        ob_start();
                        get_template_part('partials/components/component-labels', null, ['terms' => $term_names]);
                        $taxonomy_tags[] = ob_get_clean();
                    }
                    $taxonomy_tags_html = '<div class="block-civic-record__post-tags">'.implode('',$taxonomy_tags).'</div>';

                    $html .= "
                <a href='{$permalink}' class='block-civic-record__item block-civic-record__item--policies' data-theme='theme--4' {$fade_mode} {$fade_delay} data-mnp='{$query->max_num_pages}'>
                    <div class='item__date-mobile font-label-md'>{$post_date}</div>
                    <div class='item__line-mobile'></div>
                    <div class='item__content'>
                        {$item_img}
                        <div class='item__title-v2 font-body-xl'>{$post_title}</div>
                        <div class='block-civic-record__tags theme theme--4 theme--mode-light'>{$tag}{$taxonomy_tags_html}</div>
                    </div>
                    <div class='item__line'></div>
                    <div class='item__date font-label-md'>{$post_date}</div>
                </a>
                ";
                else:
                    //
                endif;

            endwhile;

        endif;

        return $html;
    }

    if ($pn > 1 && $action == 'load_civic_records'):

        echo get_list_html(['pn' => $pn, 'posts_per_page' => $posts_per_page]);

    else:

        get_header();

?>

        <div class="js-module page-civic-record-archive theme theme--1 theme--mode-light">

            <div class="page-civic-record-archive__header" data-animate="fade-in" data-animate-delay="300">
                <h1 class="page-civic-record-archive__header-title font-heading-xl">Civic Record on Antisemitism</h1>
            </div>

            <div class="js-module block block-civic-record block-civic-record--scroller-exclude-mobile" data-animate="fade-in" data-animate-delay="400">

                <div class="block-civic-record__scroller hide-scrollbar">

                    <div class="block-civic-record__content">

                        <?php

                        $post_list_html = get_list_html(['pn' => $pn, 'posts_per_page' => $posts_per_page]);

                        $load_more_btn = get_button(array(
                            'html_text' => 'Load More',
                            'tag' => 'button',
                            'class' => 'block-civic-record__load-more-btn btn--ghost btn--puffy btn--icon-after',
                            'icon' => 'plus',
                        ));

                        $post_list_html .= "
                <div class='block-civic-record__item block-civic-record__item--load-more' data-theme='theme--2' data-animate='fade-in' data-animate-delay='100'>
                    {$load_more_btn}
                    <div class='item__line'></div>
                    <div class='item__date'></div>
                </div>
                ";

                        echo $post_list_html;

                        ?>

                    </div>

                </div>

                <div class="block-civic-record__buttons">

                    <div class="block-civic-record__controls">
                        <?php
                        echo get_button(array(
                            'tag' => 'button',
                            'class' => 'block-civic-record__btn-left btn--primary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-left',
                            'disabled' => 'disabled',
                            'aria-label' => 'Move to newer news',
                            'style' => '--icon-offset-x: -1px',
                        ));
                        echo get_button(array(
                            'tag' => 'button',
                            'class' => 'block-civic-record__btn-right btn--primary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-right',
                            'aria-label' => 'Move to older news',
                            'style' => '--icon-offset-x: 1px',
                        ));
                        ?>
                    </div>
                </div>

            </div>

        </div>

<?php

        get_footer('', ['footer_class' => 'footer--surface-secondary']);

    endif;

endif;

?>