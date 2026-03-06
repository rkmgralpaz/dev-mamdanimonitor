<?php
/**
 * ACF Video URL Auto-Detection
 * Detecta plataforma de video y obtiene poster automáticamente
 */

// ===== PARTE 1: Detección en tiempo real (JavaScript) =====
add_action('acf/input/admin_footer', 'acf_video_realtime_detection');

function acf_video_realtime_detection() {
    ?>
    <script type="text/javascript">
    (function($) {
        console.log('ACF Video Detection loaded');
        
        function detectAndUpdateVideo() {
            console.log('--- Detectando video ---');
            
            // Buscar el input dentro del div con data-name
            var $videoField = $('[data-name="media_video_url"] input').first();
            
            console.log('Campo video encontrado:', $videoField.length);
            
            if (!$videoField.length) {
                console.log('No se encontró campo de video');
                return;
            }
            
            var videoUrl = $videoField.val();
            console.log('URL:', videoUrl);
            
            // Buscar los otros campos por data-name
            var $platformField = $('[data-name="media_video_platform"] input').first();
            var $posterField = $('[data-name="media_poster_default"] input').first();
            
            console.log('Platform field:', $platformField.length);
            console.log('Poster field:', $posterField.length);
            
            // Si el campo está vacío, limpiar platform y poster
            if (!videoUrl) {
                console.log('URL vacía - limpiando campos');
                if ($platformField.length) {
                    $platformField.val('');
                }
                if ($posterField.length) {
                    $posterField.val('');
                }
                return;
            }
            
            if (!$platformField.length || !$posterField.length) {
                console.log('Faltan campos');
                return;
            }
            
            // Detectar plataforma
            var platform = '';
            var videoId = '';
            
            // YouTube
            var youtubeMatch = videoUrl.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/#\s]{11})/i);
            if (youtubeMatch) {
                platform = 'youtube';
                videoId = youtubeMatch[1];
                console.log('YouTube detectado:', videoId);
            }
            
            // Vimeo
            if (!platform) {
                var vimeoMatch = videoUrl.match(/vimeo\.com\/(\d+)/i);
                if (vimeoMatch) {
                    platform = 'vimeo';
                    videoId = vimeoMatch[1];
                    console.log('Vimeo detectado:', videoId);
                }
            }
            
            // Dailymotion
            if (!platform) {
                var dailymotionMatch = videoUrl.match(/dailymotion\.com\/video\/([^_\s]+)/i);
                if (dailymotionMatch) {
                    platform = 'dailymotion';
                    videoId = dailymotionMatch[1];
                    console.log('Dailymotion detectado:', videoId);
                }
            }
            
            if (!platform) {
                console.log('No se detectó plataforma');
                return;
            }
            
            // Actualizar platform
            $platformField.val(platform);
            console.log('Platform actualizado a:', platform);
            
            // Obtener poster
            if (platform === 'youtube') {
                var posterUrl = 'https://img.youtube.com/vi/' + videoId + '/maxresdefault.jpg';
                $posterField.val(posterUrl);
                console.log('Poster actualizado:', posterUrl);
                
            } else if (platform === 'vimeo') {
                $.getJSON('https://vimeo.com/api/oembed.json?url=https://vimeo.com/' + videoId, function(data) {
                    if (data.thumbnail_url) {
                        $posterField.val(data.thumbnail_url);
                        console.log('Vimeo poster actualizado:', data.thumbnail_url);
                    }
                });
                
            } else if (platform === 'dailymotion') {
                var posterUrl = 'https://www.dailymotion.com/thumbnail/video/' + videoId;
                $posterField.val(posterUrl);
                console.log('Dailymotion poster actualizado:', posterUrl);
            }
        }
        
        $(document).ready(function() {
            // Escuchar cambios específicamente en el input de video_url
            $(document).on('change blur keyup paste input', '[data-name="media_video_url"] input', function() {
                console.log('Campo video cambió! Value:', $(this).val());
                setTimeout(detectAndUpdateVideo, 300);
            });
            
            // Ejecutar al cargar
            setTimeout(detectAndUpdateVideo, 1000);
        });
        
    })(jQuery);
    </script>
    <?php
}

// ===== PARTE 2: Guardar en base de datos =====
add_action('acf/save_post', 'acf_save_video_metadata', 20);

function acf_save_video_metadata($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    
    // Obtener TODOS los campos del post
    $fields = get_fields($post_id);
    
    if (!$fields) {
        error_log('ACF: No se encontraron campos');
        return;
    }
    
    // Buscar el campo video_url recursivamente
    $video_url = acf_find_field_value($fields, 'video_url');
    
    error_log('ACF Video URL encontrada: ' . ($video_url ? $video_url : 'ninguna'));
    
    // Si está vacío, limpiar los campos y salir
    if (empty($video_url)) {
        update_field('media_video_platform', '', $post_id);
        update_field('media_poster_default', '', $post_id);
        error_log('ACF: Campos limpiados (URL vacía)');
        return;
    }
    
    // Detectar plataforma
    $video_data = acf_parse_video_url($video_url);
    
    if (!$video_data) {
        error_log('ACF: No se pudo parsear la URL');
        return;
    }
    
    error_log('ACF: Plataforma detectada: ' . $video_data['platform']);
    
    // Obtener poster
    $poster_url = acf_get_video_poster($video_data['platform'], $video_data['id']);
    
    error_log('ACF: Poster obtenido: ' . ($poster_url ? $poster_url : 'ninguno'));
    
    // Actualizar campos
    // Intentar con diferentes combinaciones de nombres
    $field_names = [
        'media_video_platform',
        'video_platform',
        'media' => 'video_platform'
    ];
    
    foreach ($field_names as $key => $field_name) {
        if (is_array($field_name)) {
            // Es un subfield de grupo
            update_sub_field([$key, $field_name], $video_data['platform'], $post_id);
        } else {
            update_field($field_name, $video_data['platform'], $post_id);
        }
    }
    
    if ($poster_url) {
        $poster_names = [
            'media_poster_default',
            'poster_default',
            'media' => 'poster_default'
        ];
        
        foreach ($poster_names as $key => $field_name) {
            if (is_array($field_name)) {
                update_sub_field([$key, $field_name], $poster_url, $post_id);
            } else {
                update_field($field_name, $poster_url, $post_id);
            }
        }
    }
    
    error_log('ACF: Campos actualizados');
}

/**
 * Busca un campo recursivamente en un array
 */
function acf_find_field_value($fields, $needle) {
    foreach ($fields as $key => $value) {
        if (strpos($key, $needle) !== false) {
            return $value;
        }
        if (is_array($value)) {
            $result = acf_find_field_value($value, $needle);
            if ($result) {
                return $result;
            }
        }
    }
    return null;
}

/**
 * Parsea URL de video
 */
function acf_parse_video_url($url) {
    // YouTube
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/#\s]{11})/i', $url, $match)) {
        return ['platform' => 'youtube', 'id' => $match[1]];
    }
    
    // Vimeo
    if (preg_match('/vimeo\.com\/(\d+)/i', $url, $match)) {
        return ['platform' => 'vimeo', 'id' => $match[1]];
    }
    
    // Dailymotion
    if (preg_match('/dailymotion\.com\/video\/([^_\s]+)/i', $url, $match)) {
        return ['platform' => 'dailymotion', 'id' => $match[1]];
    }
    
    return false;
}

/**
 * Obtiene poster según plataforma
 */
function acf_get_video_poster($platform, $video_id) {
    switch ($platform) {
        case 'youtube':
            return "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg";
            
        case 'vimeo':
            $response = wp_remote_get("https://vimeo.com/api/oembed.json?url=https://vimeo.com/{$video_id}");
            if (!is_wp_error($response)) {
                $data = json_decode(wp_remote_retrieve_body($response), true);
                if (!empty($data['thumbnail_url'])) {
                    return $data['thumbnail_url'];
                }
            }
            return false;
            
        case 'dailymotion':
            return "https://www.dailymotion.com/thumbnail/video/{$video_id}";
            
        default:
            return false;
    }
}
?>