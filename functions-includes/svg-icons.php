<?php

/**
 * Obtiene el contenido de un ícono SVG
 * 
 * @param string $icon_name Nombre del archivo SVG sin extensión (ej: 'arrow-right')
 * @return string Contenido del SVG o vacío si no existe
 */
function get_svg_icon($icon_name)
{
    if (empty($icon_name)) {
        return '';
    }

    // Ruta al archivo SVG
    $icon_path = get_template_directory() . '/assets/general-icons/' . $icon_name . '.svg';

    // Verificar si el archivo existe
    if (!file_exists($icon_path)) {
        return '';
    }

    // Leer y retornar el contenido del SVG
    return file_get_contents($icon_path);
}
