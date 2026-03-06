<?php

/**
 * Obtiene prev/next circular basado en ACF Flexible Content "rows"
 * (leyendo dinámicamente todos los subfields tipo post_object del layout).
 *
 * Uso:
 * $context = get_manual_order_context( get_the_ID(), 'new-yorkers' );
 */
function get_manual_order_context( int $post_id, string $source = 'new-yorkers' ): array {

    $field_name = 'rows';

    $rows = get_field( $field_name, $source );

    if ( empty($rows) || !is_array($rows) ) {
        return [];
    }

    $flex_field = get_field_object( $field_name, $source );

    if ( empty($flex_field['layouts']) || !is_array($flex_field['layouts']) ) {
        return [];
    }

    $ids = [];

    foreach ( $rows as $row ) {

        $layout = $row['acf_fc_layout'] ?? '';

        if ( !$layout ) {
            continue;
        }

        // Buscar layout actual en la definición del flexible
        $current_layout = null;

        foreach ( $flex_field['layouts'] as $layout_data ) {
            if ( ($layout_data['name'] ?? '') === $layout ) {
                $current_layout = $layout_data;
                break;
            }
        }

        if ( empty($current_layout) || empty($current_layout['sub_fields']) ) {
            continue;
        }

        // Recorrer subfields del layout
        foreach ( $current_layout['sub_fields'] as $sub_field ) {

            if ( ($sub_field['type'] ?? '') !== 'post_object' ) {
                continue;
            }

            $sub_name = $sub_field['name'] ?? '';

            if ( !$sub_name ) {
                continue;
            }

            // Tomar el valor directamente desde $row
            $value = $row[ $sub_name ] ?? null;

            if ( empty($value) ) {
                continue;
            }

            // Normalizar: single o multiple
            $posts = is_array($value) ? $value : [ $value ];

            foreach ( $posts as $p ) {

                // Puede venir como ID, array o WP_Post
                if ( is_numeric($p) ) {
                    $p = (int) $p;
                } elseif ( is_array($p) && !empty($p['ID']) ) {
                    $p = (int) $p['ID'];
                } elseif ( $p instanceof WP_Post ) {
                    $p = (int) $p->ID;
                } else {
                    continue;
                }

                if ( $p > 0 ) {
                    $ids[] = $p;
                }
            }
        }
    }

    // Limpiar y reindexar
    $ids   = array_values(array_unique($ids));
    $count = count($ids);

    if ( $count === 0 ) {
        return [];
    }

    $index = array_search( $post_id, $ids, true );

    if ( $index === false ) {
        //return [];
        return [
            'index'           => 0,
            'count'           => 1,
            'prev_id'         => 0,
            'next_id'         => 0,
            'prev_permalink'  => '',
            'next_permalink'  => '',
            'is_first'        => false,
            'is_last'         => false,
        ];
    }

    // Navegación circular
    $prev_index = ( $index - 1 + $count ) % $count;
    $next_index = ( $index + 1 ) % $count;

    $prev_id = $ids[ $prev_index ];
    $next_id = $ids[ $next_index ];

    return [
        'index'           => $index,
        'count'           => $count,
        'prev_id'         => $prev_id,
        'next_id'         => $next_id,
        'prev_permalink'  => get_permalink( $prev_id ),
        'next_permalink'  => get_permalink( $next_id ),
        'is_first'        => $index === 0,
        'is_last'         => $index === ( $count - 1 ),
    ];
}


function get_manual_order_context___deprecated( int $post_id, string $post_type ): array {

    $query = new WP_Query([
        'post_type'      => $post_type,
        'posts_per_page' => -1,
        'orderby'        => [
            'menu_order' => 'ASC',
            'date'       => 'DESC', // fallback estable
        ],
        'fields'        => 'ids',
        'no_found_rows' => true,
    ]);

    if ( empty( $query->posts ) ) {
        return [];
    }

    $ids   = array_values( $query->posts ); // reindexa por seguridad
    $count = count( $ids );

    if ( $count === 0 ) {
        return [];
    }

    $index = array_search( $post_id, $ids, true );

    if ( $index === false ) {
        return [];
    }

    // navegación circular
    $prev_index = ( $index - 1 + $count ) % $count;
    $next_index = ( $index + 1 ) % $count;

    $prev_id = $ids[ $prev_index ];
    $next_id = $ids[ $next_index ];

    return [
        'index'           => $index,       // 0-based
        'count'           => $count,
        'prev_id'         => $prev_id,
        'next_id'         => $next_id,
        'prev_permalink'  => get_permalink( $prev_id ),
        'next_permalink'  => get_permalink( $next_id ),
        'is_first'        => $index === 0,
        'is_last'         => $index === ( $count - 1 ),
    ];
}
