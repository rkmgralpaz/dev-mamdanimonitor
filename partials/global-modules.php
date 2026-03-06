<?php
if (!isset($global_modules)):
    $global_modules = get_field('global_modules');
endif;

// DEBUG
//error_log('Global modules count: ' . (is_array($global_modules) ? count($global_modules) : 'not an array'));

if ($global_modules):
    $block_index = 1;
    foreach ($global_modules as $block):
        $block_id = 'section-' . $block_index;
        $block_name = str_replace('_', '-', $block['acf_fc_layout']);
        $block_path = "blocks/block-{$block_name}.php";

        // DEBUG
        //error_log("Intentando cargar: {$block_path}");

        $block_data = [
            'block' => $block,
            'block_id' => $block_id,
        ];
        if (file_exists(get_template_directory() . "/partials/{$block_path}")) {
            error_log("Archivo encontrado: {$block_path}");
            require $block_path;
        } else {
            error_log("Archivo NO encontrado: {$block_path}");
            // Opcional: mostrar mensaje de error solo para administradores
            if (current_user_can('administrator')) {
                echo "<!-- Bloque no encontrado: {$block_path} -->";
            }
        }
        $block_index++;
    endforeach;
else:
    //error_log('No hay global_modules o es false/null');
endif;
