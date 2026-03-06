<?php
function start_webp_conversion($params)
{
    $image_quality = $params['image_quality'] ?? 80;
    $image_max_size = $params['image_max_size'] ?? 2890;
    $delete_original_images_outscale = $params['delete_original_images_outscale'] ?? false;

    // Remover tamaños de imagen innecesarios
    add_filter('intermediate_image_sizes_advanced', function ($sizes) {
        unset($sizes['1536x1536'], $sizes['2048x2048'], $sizes['medium_large']); // 768px
        return $sizes;
    });

    // -----------------------------------------------------
    // Función auxiliar para reemplazar extensiones
    // -----------------------------------------------------
    function replace_extensions($file, $new_extension = '')
    {
        return preg_replace('/\.(avif|jpeg|jpg|png|gif|bmp)$/i', $new_extension, $file);
    }

    // -----------------------------------------------------
    // Convertir una imagen a formato WebP
    // -----------------------------------------------------
    function convert_to_webp($file, $compression_quality)
    {
        if (!file_exists($file)) return false;

        $file_type   = exif_imagetype($file);
        $output_file = replace_extensions($file, '.webp');

        if (file_exists($output_file)) return $output_file;

        // --- Prioridad: Imagick ---
        if (class_exists('Imagick')) {
            try {
                $image = new Imagick($file);
                $image->setImageFormat('webp');
                $image->setImageCompressionQuality($compression_quality);
                $image->writeImage($output_file);
                $image->destroy();
                return $output_file;
            } catch (Exception $e) {
                // fallback a GD si Imagick falla
            }
        }

        // --- Fallback: GD ---
        if (function_exists('imagewebp')) {
            $image = match ($file_type) {
                IMAGETYPE_GIF  => imagecreatefromgif($file),
                IMAGETYPE_JPEG => imagecreatefromjpeg($file),
                IMAGETYPE_PNG  => imagecreatefrompng($file),
                IMAGETYPE_BMP  => imagecreatefrombmp($file),
                default        => false
            };
            if (!$image) return false;

            // Forzar truecolor
            if (function_exists('imageistruecolor') && !imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            // PNG con transparencia
            if ($file_type === IMAGETYPE_PNG) {
                imagealphablending($image, true);
                imagesavealpha($image, true);
            }

            // Reescalar forzado para asegurar compresión en JPG
            $width  = imagesx($image);
            $height = imagesy($image);
            $truecolor = imagecreatetruecolor($width, $height);
            imagecopy($truecolor, $image, 0, 0, 0, 0, $width, $height);

            if (imagewebp($truecolor, $output_file, $compression_quality)) {
                imagedestroy($image);
                imagedestroy($truecolor);
                return $output_file;
            }
        }

        return false;
    }

    // -----------------------------------------------------
    // Filtrar y convertir imágenes subidas
    // -----------------------------------------------------
    add_filter('wp_handle_upload', function ($file) use ($image_quality) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/bmp'];
        if (in_array($file['type'], $allowed_types)) {
            $webp_file = convert_to_webp($file['file'], $image_quality);
            if ($webp_file) {
                unlink($file['file']); // Borrar el original
                $file['file'] = $webp_file;
                $file['type'] = 'image/webp';
                $file['url']  = replace_extensions($file['url'], '.webp');
            }
        }
        return $file;
    });

    // -----------------------------------------------------
    // Ajustar el tamaño máximo de imágenes
    // -----------------------------------------------------
    add_filter('big_image_size_threshold', function () use ($image_max_size) {
        return $image_max_size;
    });

    // -----------------------------------------------------
    // Borrar imágenes originales si se activa el parámetro
    // -----------------------------------------------------
    if ($delete_original_images_outscale) {
        add_filter('wp_generate_attachment_metadata', function ($metadata) {
            if (!empty($metadata['original_image'])) {
                $upload_dir = wp_upload_dir();
                $original_image = path_join(dirname($metadata['file']), $metadata['original_image']);
                $original_file  = path_join($upload_dir['basedir'], $original_image);

                if (file_exists($original_file)) {
                    unlink($original_file);
                    unset($metadata['original_image']);
                }
            }
            return $metadata;
        }, 10, 1);
    }
}

// -----------------------------------------------------
// Llamada a la función de inicio
// -----------------------------------------------------
start_webp_conversion([
    'image_quality' => 70,
    'image_max_size' => 2500,
    'delete_original_images_outscale' => true
]);
?>