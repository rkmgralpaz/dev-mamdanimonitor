<?php 

$post_type = 'civic-record';

$label = '<b>Civic Record post list:</b> Drag and drop items or use the form to the right to manually reorder.';
$args = array(
    'post_type'  => $post_type,
    'numberposts' => -1,
    'cache_results' => false,
    //'post_status' => array('publish','future','draft','trash','auto-draft','private','pending','inherit'),
    'post_status' => array('publish','future','draft','auto-draft','private','pending','inherit'),
);
$query = get_posts($args);

// ===== OPTIMIZACIÓN: Precarga todo de una vez =====
$post_ids = array_map(function($post) { return $post->ID; }, $query);

// Precarga todos los post meta (incluyendo ACF fields)
update_meta_cache('post', $post_ids);

// Precarga todos los IDs de ACF en un solo paso
global $wpdb;
$ids_results = $wpdb->get_results($wpdb->prepare("
    SELECT post_id, meta_value 
    FROM {$wpdb->postmeta} 
    WHERE post_id IN (" . implode(',', array_map('intval', $post_ids)) . ")
    AND meta_key = %s
", 'id'));

// Crea un mapa de post_id => acf_id para acceso rápido
$acf_ids_map = array();
foreach ($ids_results as $row) {
    $acf_ids_map[$row->post_id] = $row->meta_value;
}

// Pre-obtén todos los post types Y las fechas de los IDs de ACF en UNA SOLA consulta
$acf_post_ids = array_filter(array_values($acf_ids_map));
if (!empty($acf_post_ids)) {
    $combined_results = $wpdb->get_results($wpdb->prepare("
        SELECT 
            p.ID,
            p.post_type,
            pm.meta_value as date_value
        FROM {$wpdb->posts} p
        LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = %s
        WHERE p.ID IN (" . implode(',', array_map('intval', $acf_post_ids)) . ")
    ", 'date'));
    
    $post_types_map = array();
    $dates_map = array();
    
    foreach ($combined_results as $row) {
        $post_types_map[$row->ID] = $row->post_type;
        // Guardamos el valor original sin formatear
        if ($row->date_value) {
            $dates_map[$row->ID] = $row->date_value;
        }
    }
}
// ===== FIN OPTIMIZACIÓN =====

$html = "";
$num = 0;
if(count($query)):
    $html .= "
    <div class='reorder-list-label'>
        <div class='reorder-list-label-txt'>{$label}</div>
        <div class='reorder-tools'>
            <div class='reorder-tools-btn sort-revert-btn' title='Revert Sort'>&#8634;</div>
            <div class='reorder-tools-btn sort-by-az-btn' title='Sort by Title'><span>&uarr;&darr;</span> Az</div>
            <div class='reorder-tools-btn sort-by-date-btn' title='Sort by Date'><span>&uarr;&darr;</span> Date</div>
        </div>
    </div>
    <div class='reorder-list'>
        <ul class='reorder-list-ul'>
    ";
    $order_num = 0;
    $num = 1;
    
    foreach($query as $post):
    $post_title = $post->post_title;
    
    // ===== USO OPTIMIZADO =====
    $acf_id = $acf_ids_map[$post->ID] ?? null;
    $date_ymd = ($acf_id && isset($dates_map[$acf_id])) ? $dates_map[$acf_id] : '';
    
    $date_ymd = str_replace([' ','-',':'],'',$date_ymd);

    // $date_ymd ya viene en formato Ymd (ej: "20251222")
    $post_date = $date_ymd; // Para data-date

    if(strlen($post_date) == 8):
		$post_date .= '000000';
	endif;

    if(strlen($date_ymd) > 8):
        $date_ymd = substr($date_ymd, 0, 8);
	endif;
    
    // Convierte Ymd a formato legible para mostrar
    if ($date_ymd) {
        $date_obj = DateTime::createFromFormat('Ymd', $date_ymd);
        $post_date_str = $date_obj ? $date_obj->format('M j, Y') : $date_ymd;
    } else {
        $post_date_str = '';
    }
    
    $post_type = ($acf_id && isset($post_types_map[$acf_id])) ? $post_types_map[$acf_id] : '';
    $post_type_name = ucwords(str_replace('-', ' ', $post_type));
    // ===== FIN USO OPTIMIZADO =====
    
    $default = '';
    $count_digit = 6-strlen((string)$num);
    for($i=0; $i<$count_digit; $i++):
        $default .= '0';
    endfor;
    $default .= $num;
    
    $html .= "
    <li class='reorder-list-li' data-id='{$post->ID}' data-order='{$order_num}' data-num='{$num}' data-default='{$default}' data-date='{$post_date}' data-title='{$post_title}'>
        <div class='reorder-list-li-btn'>
            <span><span class='item-num'>{$num}</span> - <span class='item-name'>{$post_title}</span></span> <span class='item-date'>{$post_type_name} - {$post_date_str}</span></span>
        </div>
    </li>";
    $order_num++;
    $num ++;
endforeach;
    
    $html .= "
        </ul>
        <div class='reorder-list-dragged'>Dragged</div>
    </div>
    ";
endif;

echo $html;

if($num > 0):
    $total_items = $num-1;
?>

<div class='reorder-fieldset'>
    <div class="reorder-fieldset-title">
        <strong>Reorder Form</strong> (total <?= $total_items ?> items)
    </div>
    <div class="reorder-fieldset-holder">
        <span>Move item number</span> 
        <input class="from" type="number" min="1" max="<?= $total_items ?>" placeholder="1 to <?= $total_items ?>" data-placeholder="1 to <?= $total_items ?>" />
        <span>To position number</span>
        <input class="to" type="number" min="1" max="<?= $total_items ?>" placeholder="1 to <?= $total_items ?>" data-placeholder="1 to <?= $total_items ?>" />
        <a class="button button-primary button-large" href="#">Move</a>
        <input type="range" id="scroll-range" min="0" max="100" value="0" disabled>
    </div>
</div>

<?php
else:
    echo 'No post found.';
endif;
?>