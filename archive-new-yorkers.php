<?php

$pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
$pn = $pn ?: 1;
$action = isset($_GET['action']) ? $_GET['action'] : '';

$is_ajax = $pn > 1 && $action === 'load_new_yorkers';

if ($is_ajax) :

    nocache_headers();

    get_template_part('partials/new-yorkers-list');

else:

    get_header();

?>

    <div class="js-module page-new-yorkers page-new-yorkers-archive theme theme--1 theme--mode-light">


        <?php
        // Obtener opciones desde la página de opciones 'new-yorkers'
        $options_id = 'new-yorkers';

        // Simular estructura de bloque ACF
        $block = [
            'settings' => [
                'text_align'    => 'center',
                'title_style'   => 'style-two',
                'color_palette' => 'theme--1',
                'color_mode'    => 'theme--mode-light'
            ],
            'label'             => get_field('label', $options_id),
            'title'             => get_field('title', $options_id),
            'intro'             => get_field('intro', $options_id), // Algunos bloques usan 'intro', otros 'blurb'
            'blurb'             => get_field('intro', $options_id), // Mapeamos ambos por seguridad
            'heading_tag'       => get_field('heading_tag', $options_id) ?: 'h1',
            'heading_tag_label' => 'h2',
            'cta_1'             => get_field('cta_1', $options_id),
            'cta_2'             => get_field('cta_2', $options_id)
        ];

        $block_id = 'archive-header-new-yorkers';

        // Incluir el partial de bloque pasándole las variables en scope
        include(locate_template('partials/blocks/block-header.php'));
        ?>

            <div class="archive-layout__content grid">

                <?php
                $rows = get_field('rows', $options_id);

                $valid_combinations = [
                    ["theme" => "theme--1", "mode" => "theme--mode-bright"],
                    ["theme" => "theme--3", "mode" => "theme--mode-light"],
                    ["theme" => "theme--4", "mode" => "theme--mode-light"],
                    ["theme" => "theme--1", "mode" => "theme--mode-dark"],
                    ["theme" => "theme--2", "mode" => "theme--mode-light"],
                    ["theme" => "theme--1", "mode" => "theme--mode-bright"],
                    ["theme" => "theme--4", "mode" => "theme--mode-light"],
                ];
                $theme_num = random_int(0, count($valid_combinations)-1);

                //azul electrico / rosa / lila / azul oscuro / naranja / azul electrico / lila
                

                if (!empty($rows)) :
                    foreach ($rows as $row_index => $row) :
                        get_template_part('partials/new-yorkers/archive-layout-dispatcher', null, [
                            'row' => $row,
                            'row_index' => $row_index + 1
                        ]);
                    endforeach;
                else :
                ?>
                    <div class="new-yorkers-list__empty">
                        <p class="font-body-lg theme__text--highlight">No rows configured in the archive.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>

<?php

    $global_modules = get_field('global_modules', 'new-yorkers');

    include 'partials/global-modules.php';

    get_footer('', ['footer_class' => 'footer--surface-secondary']);

endif;

?>