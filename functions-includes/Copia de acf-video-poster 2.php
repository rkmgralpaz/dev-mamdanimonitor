<?php
/**
 * ACF Video URL Auto-Detection
 * Detecta plataforma de video y obtiene poster automáticamente
 */

// ===== PARTE 1: Detección en tiempo real (JavaScript) =====
add_action('acf/input/admin_footer', 'acf_video_realtime_detection_v2');

function acf_video_realtime_detection_v2() {
    ?>
    <script type="text/javascript">
    (function($) {
        console.log('ACF Video Detection loaded');
        
        // Variable para evitar que callbacks viejos sobrescriban
        var lastVideoUrl = '';
        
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
            
            // Guardar la URL actual
            lastVideoUrl = videoUrl;
            
            // Buscar los otros campos por data-name
            var $platformField = $('[data-name="media_video_platform"] input').first();
            var $posterField = $('[data-name="media_poster_default"] input').first();
            var $aspectRatioField = $('[data-name="media_video_aspect_ratio"] input').first();
            
            console.log('Platform field:', $platformField.length);
            console.log('Poster field:', $posterField.length);
            console.log('Aspect Ratio field:', $aspectRatioField.length);
            
            // Si el campo está vacío, limpiar platform, poster y aspect ratio
            if (!videoUrl) {
                console.log('URL vacía - limpiando campos');
                if ($platformField.length) {
                    $platformField.val('');
                }
                if ($posterField.length) {
                    $posterField.val('');
                }
                if ($aspectRatioField.length) {
                    $aspectRatioField.val('');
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
            var aspectRatio = '16:9'; // Default
            
            // YouTube (incluye Shorts)
            var youtubeMatch = videoUrl.match(/(?:youtube\.com\/(?:shorts\/|[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/#\s]{11})/i);
            if (youtubeMatch) {
                platform = 'youtube';
                videoId = youtubeMatch[1];
                // Detectar si es un Short (vertical)
                aspectRatio = videoUrl.includes('/shorts/') ? '9:16' : '16:9';
                console.log('YouTube detectado:', videoId);
                console.log('URL completa:', videoUrl);
                console.log('Es Short?', videoUrl.includes('/shorts/'));
                console.log('Aspect Ratio inicial:', aspectRatio);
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
            
            // Actualizar aspect ratio
            if ($aspectRatioField.length) {
                $aspectRatioField.val(aspectRatio);
                console.log('Aspect Ratio actualizado a:', aspectRatio);
            }
            
            // Obtener poster y aspect ratio según plataforma
            if (platform === 'youtube') {
                var posterUrl = 'https://img.youtube.com/vi/' + videoId + '/maxresdefault.jpg';
                $posterField.val(posterUrl);
                console.log('Poster actualizado:', posterUrl);
                
                // Obtener aspect ratio real desde oEmbed API
                $.getJSON('https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=' + videoId + '&format=json', function(data) {
                    if (data.width && data.height) {
                        var ratio = acf_calculate_aspect_ratio(data.width, data.height);
                        if ($aspectRatioField.length) {
                            $aspectRatioField.val(ratio);
                            console.log('YouTube Aspect Ratio (API):', ratio, '(' + data.width + 'x' + data.height + ')');
                        }
                    }
                }).fail(function() {
                    // Si falla la API, usar detección por URL
                    console.log('YouTube API falló, usando detección por URL');
                });
                
            } else if (platform === 'vimeo') {
                $.getJSON('https://vimeo.com/api/oembed.json?url=https://vimeo.com/' + videoId, function(data) {
                    if (data.thumbnail_url) {
                        $posterField.val(data.thumbnail_url);
                        console.log('Vimeo poster actualizado:', data.thumbnail_url);
                    }
                    
                    // Obtener aspect ratio de la API
                    if (data.width && data.height) {
                        var ratio = acf_calculate_aspect_ratio(data.width, data.height);
                        if ($aspectRatioField.length) {
                            $aspectRatioField.val(ratio);
                            console.log('Vimeo Aspect Ratio (API):', ratio, '(' + data.width + 'x' + data.height + ')');
                        }
                    }
                });
                
            } else if (platform === 'dailymotion') {
                var posterUrl = 'https://www.dailymotion.com/thumbnail/video/' + videoId;
                $posterField.val(posterUrl);
                console.log('Dailymotion poster actualizado:', posterUrl);
                
                // Dailymotion API - obtener metadata
                $.getJSON('https://api.dailymotion.com/video/' + videoId + '?fields=thumbnail_large_url,height,width', function(data) {
                    if (data.thumbnail_large_url) {
                        $posterField.val(data.thumbnail_large_url);
                        console.log('Dailymotion poster actualizado (API):', data.thumbnail_large_url);
                    }
                    
                    // Obtener aspect ratio
                    if (data.width && data.height) {
                        var ratio = acf_calculate_aspect_ratio(data.width, data.height);
                        if ($aspectRatioField.length) {
                            $aspectRatioField.val(ratio);
                            console.log('Dailymotion Aspect Ratio (API):', ratio, '(' + data.width + 'x' + data.height + ')');
                        }
                    }
                });
            }
        }
        
        // Función para calcular aspect ratio
        function acf_calculate_aspect_ratio(width, height) {
            var gcd = function(a, b) {
                return b === 0 ? a : gcd(b, a % b);
            };
            
            var divisor = gcd(width, height);
            var ratioW = width / divisor;
            var ratioH = height / divisor;
            
            // Retornar ratios comunes reconocibles
            var ratio = ratioW + ':' + ratioH;
            
            // Normalizar ratios comunes
            if (Math.abs((width/height) - (16/9)) < 0.1) return '16:9';
            if (Math.abs((width/height) - (9/16)) < 0.1) return '9:16';
            if (Math.abs((width/height) - (4/3)) < 0.1) return '4:3';
            if (Math.abs((width/height) - (1/1)) < 0.1) return '1:1';
            if (Math.abs((width/height) - (21/9)) < 0.1) return '21:9';
            
            return ratio;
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
    // YouTube (incluye Shorts)
    if (preg_match('/(?:youtube\.com\/(?:shorts\/|[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/#\s]{11})/i', $url, $match)) {
        $aspect_ratio = strpos($url, '/shorts/') !== false ? '9:16' : '16:9';
        return [
            'platform' => 'youtube',
            'id' => $match[1],
            'aspect_ratio' => $aspect_ratio
        ];
    }
    
    // Vimeo (por defecto 16:9, pero podría ser vertical)
    if (preg_match('/vimeo\.com\/(\d+)/i', $url, $match)) {
        return [
            'platform' => 'vimeo',
            'id' => $match[1],
            'aspect_ratio' => '16:9' // Default, Vimeo no indica en URL
        ];
    }
    
    // Dailymotion (por defecto 16:9)
    if (preg_match('/dailymotion\.com\/video\/([^_\s]+)/i', $url, $match)) {
        return [
            'platform' => 'dailymotion',
            'id' => $match[1],
            'aspect_ratio' => '16:9'
        ];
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