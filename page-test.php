<?php 


/* for($i=0; $i<1000; $i++){

    $linked_id = wp_insert_post([
        'post_type'     => 'civic-record',
        'post_title'    => 'Tmp '.$i,
        'post_name'     => 'tmp-'.$i,
        'post_status'   => 'publish',
        'post_password' => '',
        'comment_status'=> 'closed',
        'ping_status'   => 'closed',
    ]);

    update_post_meta($linked_id, 'id', 0);

} */


$auto_drafts = get_posts([
    'post_type'      => 'civic-record',
    //'post_status'    => 'auto-draft',
    'numberposts'    => -1,
    'fields'         => 'ids', // más eficiente
]);

if (!empty($auto_drafts)) {
    foreach ($auto_drafts as $post_id) {
        $title = get_the_title($post_id);
        if(strpos($title,'Tmp ') !== false){
            wp_delete_post($post_id, true); // true = force delete (saltea la papelera)
        }
        //wp_delete_post($post_id, true); // true = force delete (saltea la papelera)
    }
}



print_r($auto_drafts);

?>