<?php 

// Recibir por POST en lugar de GET
$sorted_id_list = explode(',', $_POST['list']);

if (empty($sorted_id_list)) {
    wp_send_json_error('No se recibieron IDs');
}

$sorted_id_list = array_map('intval', $sorted_id_list);
$sorted_id_list = array_filter($sorted_id_list); // Elimina valores 0 o vacíos

$n = 0;
$errors = [];
$success_count = 0;

foreach($sorted_id_list as $post_id) {
    $args = array(
        'ID' => $post_id,
        'menu_order' => $n
    );

    $result = wp_update_post($args);
    
    if (is_wp_error($result)) {
        $errors[] = 'Error en ID ' . $post_id . ': ' . $result->get_error_message();
    } else {
        $success_count++;
    }

    $n++;
}

if (empty($errors)) {
    wp_send_json_success("Se actualizaron {$success_count} posts correctamente");
} else {
    wp_send_json_error([
        'success_count' => $success_count,
        'errors' => $errors
    ]);
}

?>
<?php 

/* $sorted_id_list = explode(',',$_GET['list']);
foreach($sorted_id_list as $n => $post_id):
    
    // Actualiza el campo menu_order
    $args = array(
        'ID' => $post_id,
        'menu_order' => $n
    );

    // wp_update_post para aplicar los cambios
    $result = wp_update_post($args);
    if (is_wp_error($result)) {
        echo 'Error al actualizar el menu_order: ' . $result->get_error_message();
    } else {
        echo 'menu_order actualizado correctamente';
    }
endforeach; */

?>

