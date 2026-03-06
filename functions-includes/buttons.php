<?php

// Genera botones para el frontend 
function get_button($_params = [])
{
    $params = array_merge(['text' => '', 'html_text' => '', 'href' => '', 'target' => '', 'class' => '', 'id' => '', 'icon' => '', 'tag' => 'button', 'mobile_class' => ''], $_params);

    $is_link = $params['href'] != '';
    $id_attribute = $params['id'] != '' ? "id='{$params['id']}'" : '';

    $classes = 'btn ' . $params['class'];

    // Si hay mobile_class, agregar data attribute y clase para JS
    if ($params['mobile_class'] != '') {
        $classes .= ' js-btn-mobile-swap';
    }

    if ($params['icon'] == '') {
        $classes .= ' btn--no-icon';
    }

    if ($params['text'] == '') {
        $params['text'] = $params['html_text'];
    }

    if ($is_link && strpos($params['href'], '#action=') !== false) {
        $is_link = false;
        $id = 'action-' . uniqid();
        if ($id_attribute == '') {
            $id_attribute = "id='{$id}'";
        }
        $action = str_replace('#action=', '', $params['href']);
        if ($action == '') {
            $is_link = true;
            $params['tag'] = 'button';
        } else {
            custom_actions_for_buttons($action, $id);
        }
    }

    $has_aria_label = false;

    // Filtrar los atributos adicionales que no son parte de los parámetros principales
    $standard_keys = ['text', 'html_text', 'href', 'target', 'class', 'id', 'icon', 'tag', 'mobile_class'];
    $additional_attributes = '';

    // Si hay mobile_class, agregar como data attribute
    if ($params['mobile_class'] != '') {
        $additional_attributes .= " data-mobile-class='{$params['mobile_class']}'";
    }

    foreach ($params as $key => $value) {
        if (!in_array($key, $standard_keys) && $value !== '') {
            $additional_attributes .= " {$key}='{$value}'";
            if ($key == 'aria-label') {
                $has_aria_label = true;
            }
        }
    }

    $has_icon_only = strpos($params['class'], 'btn--icon-only') !== false;
    $has_icon_before = strpos($params['class'], 'btn--icon-before') !== false;

    if (!$has_aria_label && $params['text'] && ($is_link || $params['tag'] == 'button')) {
        $aria_label = "aria-label='{$params['text']}'";
    } else {
        $aria_label = '';
    }

    if ($is_link) {
        $tag_open = "<a {$id_attribute} class='{$classes}' href='{$params['href']}' target='{$params['target']}'{$additional_attributes} {$aria_label}>";
        $tag_close = "</a>";
    } else {
        $tag_open = "<{$params['tag']} {$id_attribute} class='{$classes}'{$additional_attributes} {$aria_label}>"; //
        $tag_close = "</{$params['tag']}>";
    }

    $icon = $params['icon'] ? get_svg_icon($params['icon']) : '';

    $text_style = strpos($params['class'], 'label') !== false ? '' : 'font-body-md';

    if ($has_icon_only) {
        $html = "
            {$tag_open}
                <div class='btn__holder'>
                    <div class='btn__icon'>{$icon}</div>
                </div>
            {$tag_close}
        ";
    } elseif ($params['icon'] == '') {
        $html = "
            {$tag_open}
                <div class='btn__holder'>
                    <div class='btn__text {$text_style}'>{$params['text']}</div>
                </div>
            {$tag_close}
        ";
    } elseif ($has_icon_before) {
        $html = "
            {$tag_open}
                <div class='btn__holder'>
                    <div class='btn__icon'>{$icon}</div>
                    <div class='btn__text {$text_style}'>{$params['text']}</div>
                </div>
            {$tag_close}
        ";
    } else {
        $html = "
            {$tag_open}
                <div class='btn__holder'>
                    <div class='btn__text {$text_style}'>{$params['text']}</div>
                    <div class='btn__icon'>{$icon}</div>
                </div>
            {$tag_close}
        ";
    }

    return $html;
}
