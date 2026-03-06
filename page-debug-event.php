<?php

/**
 * Template Name: Debug Event Fields
 * 
 * Muestra todos los custom fields del último evento guardado
 * Displays all custom fields from the last saved event
 */

if (!defined('ABSPATH')) {
    exit;
}

// Encolar estilos específicos para esta página
wp_enqueue_style('debug-event-styles', get_template_directory_uri() . '/css/debug-event.css', array(), null);

get_header();
?>

<div class="debug-container">
    <?php
    // Obtener ID del evento desde URL / Get event ID from URL
    $event_id = isset($_GET['event_id']) ? absint($_GET['event_id']) : 0;

    // Verificar si existe el post y es del tipo correcto / Check if post exists and is correct type
    $post = $event_id ? get_post($event_id) : null;
    $is_valid = $post && $post->post_type === 'events';

    if ($is_valid) {
        $fields = get_fields($event_id);
        $post_title = get_the_title($event_id);
    }
    ?>

    <!-- Formulario de búsqueda / Search form -->
    <div class="debug-header">
        <h1>Debug Event Fields</h1>
        <form method="get" style="margin-top: 20px;">
            <label for="event_id" style="display: block; margin-bottom: 8px; font-size: 14px;">Ingresa el ID del evento:</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <input
                    type="number"
                    name="event_id"
                    id="event_id"
                    value="<?php echo esc_attr($event_id); ?>"
                    placeholder="Ej: 123"
                    min="1"
                    style="padding: 12px 16px; border: 2px solid rgba(255,255,255,0.3); border-radius: 6px; background: rgba(255,255,255,0.15); color: white; font-size: 16px; width: 200px; backdrop-filter: blur(10px);">
                <button type="submit" style="padding: 12px 24px; background: white; color: #667eea; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 16px; transition: all 0.2s;">
                    Ver Campos
                </button>
            </div>
        </form>
    </div>

    <?php if ($event_id && $is_valid && !empty($fields)): ?>
        <div class="debug-section" style="background: #e6fffa; border-left: 4px solid #48bb78;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div>
                    <p style="margin: 0; color: #2d3748;"><strong>Post ID:</strong> <?php echo esc_html($event_id); ?></p>
                    <p style="margin: 5px 0 0 0; color: #2d3748;"><strong>Título del Evento:</strong> <?php echo esc_html($post_title); ?></p>
                </div>
                <span class="badge"><?php echo count($fields); ?> campos</span>
            </div>
        </div>

        <div class="debug-section">
            <h2>Custom Fields ACF</h2>

            <?php
            // Mostrar event_type / Show event_type
            if (isset($fields['event_type'])):
                $event_type = $fields['event_type'];
            ?>
                <div class="field-item">
                    <div class="field-name">
                        event_type
                    </div>
                    <div class="field-value">
                        <?php if (empty($event_type)): ?>
                            <span class="empty-value">(vacío)</span>
                        <?php else: ?>
                            <?php echo esc_html($event_type); ?>
                        <?php endif; ?>
                    </div>
                </div>

                <?php
                // Determinar qué grupo mostrar según event_type
                // Determine which group to show based on event_type
                $group_field_name = 'event_type_' . $event_type;
                $group_data = isset($fields[$group_field_name]) ? $fields[$group_field_name] : null;

                // Mapeo de títulos para cada tipo
                $group_titles = array(
                    'single_day' => 'Single Day Event',
                    'recurrent' => 'Recurrent Event',
                    'date_range' => 'Date Range Event'
                );

                if ($group_data):
                    // Crear una versión limpia del grupo
                    $group_data_clean = $group_data;

                    // LIMPIEZA GLOBAL: Eliminar campos divisor y message_divisor de todos los niveles
                    function remove_divisors(&$array)
                    {
                        if (is_array($array)) {
                            unset($array['divisor']);
                            unset($array['message_divisor']);
                            foreach ($array as &$value) {
                                if (is_array($value)) {
                                    remove_divisors($value);
                                }
                            }
                        }
                    }
                    remove_divisors($group_data_clean);

                    // SINGLE DAY: Limpiar horas cuando all_day = true (1)
                    if ($event_type === 'single_day' && isset($group_data['time_settings'])) {
                        $time_settings = $group_data['time_settings'];
                        // Si all_day es true (1), eliminar start_time y end_time
                        if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                            $group_data_clean['time_settings'] = array(
                                'all_day' => $time_settings['all_day']
                            );
                        }
                    }

                    // RECURRENT: Limpiar subgrupos no seleccionados según recurrence_type
                    if ($event_type === 'recurrent' && isset($group_data['recurrence_type'])) {
                        $recurrence_type = $group_data['recurrence_type'];

                        // Lista de todos los posibles subgrupos de recurrence_type
                        $all_recurrence_groups = array(
                            'recurrence_type_daily',
                            'recurrence_type_weekly',
                            'recurrence_type_monthly',
                            'recurrence_type_flexible'
                        );

                        // Determinar qué subgrupo debe mostrarse según la selección
                        $visible_group = 'recurrence_type_' . $recurrence_type;

                        // weekly y bi_weekly comparten el mismo grupo
                        if ($recurrence_type === 'bi_weekly') {
                            $visible_group = 'recurrence_type_weekly';
                        }

                        // Eliminar todos los subgrupos excepto el visible
                        foreach ($all_recurrence_groups as $group_name) {
                            if ($group_name !== $visible_group && isset($group_data_clean[$group_name])) {
                                unset($group_data_clean[$group_name]);
                            }
                        }

                        // DAILY: Limpiar time_settings si all_day es true (1)
                        if ($recurrence_type === 'daily' && isset($group_data_clean[$visible_group]['time_settings'])) {
                            $time_settings = $group_data_clean[$visible_group]['time_settings'];
                            // Si all_day es true (1), eliminar las horas
                            if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                $group_data_clean[$visible_group]['time_settings'] = array(
                                    'all_day' => $time_settings['all_day']
                                );
                            }
                        }

                        // WEEKLY/BI_WEEKLY: Limpiar días no seleccionados y time_settings
                        if (($recurrence_type === 'weekly' || $recurrence_type === 'bi_weekly') && isset($group_data_clean[$visible_group])) {
                            $weekdays = array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');

                            foreach ($weekdays as $day) {
                                if (isset($group_data_clean[$visible_group][$day])) {
                                    $day_data = $group_data_clean[$visible_group][$day];

                                    // Si el checkbox 'day' no está marcado, eliminar todo el día
                                    if (empty($day_data['day']) || !in_array('selected', (array)$day_data['day'])) {
                                        unset($group_data_clean[$visible_group][$day]);
                                    } else {
                                        // Limpiar time_settings según all_day
                                        if (isset($day_data['time_settings'])) {
                                            $ts = $day_data['time_settings'];

                                            // Si all_day es true (1), solo mostrar all_day (sin horas)
                                            if (!empty($ts['all_day']) && $ts['all_day'] == 1) {
                                                $group_data_clean[$visible_group][$day]['time_settings'] = array(
                                                    'all_day' => $ts['all_day']
                                                );
                                            }
                                            // Si all_day es false/vacío, mantener start_time y end_time
                                        }
                                    }
                                }
                            }
                        }

                        // MONTHLY: Limpiar campos según monthly_mode
                        if ($recurrence_type === 'monthly' && isset($group_data_clean[$visible_group])) {
                            $monthly_data = $group_data_clean[$visible_group];

                            if (isset($monthly_data['monthly_mode'])) {
                                $monthly_mode = $monthly_data['monthly_mode'];

                                // Si es exact_day, eliminar monthly_mode_pattern completo
                                if ($monthly_mode === 'exact_day') {
                                    if (isset($group_data_clean[$visible_group]['monthly_mode_pattern'])) {
                                        unset($group_data_clean[$visible_group]['monthly_mode_pattern']);
                                    }
                                }

                                // Si es weekday_pattern, eliminar day
                                if ($monthly_mode === 'weekday_pattern') {
                                    if (isset($group_data_clean[$visible_group]['day'])) {
                                        unset($group_data_clean[$visible_group]['day']);
                                    }
                                }
                            }

                            // Limpiar time_settings si all_day es true (1)
                            if (isset($monthly_data['time_settings'])) {
                                $time_settings = $monthly_data['time_settings'];
                                if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                    $group_data_clean[$visible_group]['time_settings'] = array(
                                        'all_day' => $time_settings['all_day']
                                    );
                                }
                            }
                        }

                        // FLEXIBLE: Limpiar subgrupos según recurrence_method
                        if ($recurrence_type === 'flexible' && isset($group_data_clean[$visible_group])) {
                            $flexible_data = $group_data_clean[$visible_group];

                            if (isset($flexible_data['recurrence_method'])) {
                                $recurrence_method = $flexible_data['recurrence_method'];

                                // Si es automatic_schedule, eliminar manual_dates
                                if ($recurrence_method === 'automatic_schedule') {
                                    if (isset($group_data_clean[$visible_group]['manual_dates'])) {
                                        unset($group_data_clean[$visible_group]['manual_dates']);
                                    }
                                }

                                // Si es manual_dates, eliminar automatic_schedule
                                if ($recurrence_method === 'manual_dates') {
                                    if (isset($group_data_clean[$visible_group]['automatic_schedule'])) {
                                        unset($group_data_clean[$visible_group]['automatic_schedule']);
                                    }
                                }
                            }

                            // Limpiar time_settings en automatic_schedule si all_day es true (1)
                            if (isset($flexible_data['automatic_schedule']['time_settings'])) {
                                $time_settings = $flexible_data['automatic_schedule']['time_settings'];
                                if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                    $group_data_clean[$visible_group]['automatic_schedule']['time_settings'] = array(
                                        'all_day' => $time_settings['all_day']
                                    );
                                }
                            }

                            // Limpiar time_settings en manual_dates (repeater) si all_day es true (1)
                            if (isset($flexible_data['manual_dates']) && is_array($flexible_data['manual_dates'])) {
                                foreach ($flexible_data['manual_dates'] as $index => $date_item) {
                                    if (isset($date_item['time_settings'])) {
                                        $time_settings = $date_item['time_settings'];
                                        if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                            $group_data_clean[$visible_group]['manual_dates'][$index]['time_settings'] = array(
                                                'all_day' => $time_settings['all_day']
                                            );
                                        }
                                    }

                                    // Limpiar time_settings dentro del repeater event_series
                                    if (isset($date_item['event_series']) && is_array($date_item['event_series'])) {
                                        foreach ($date_item['event_series'] as $series_index => $series_item) {
                                            if (isset($series_item['time_settings'])) {
                                                $ts = $series_item['time_settings'];
                                                if (!empty($ts['all_day']) && $ts['all_day'] == 1) {
                                                    $group_data_clean[$visible_group]['manual_dates'][$index]['event_series'][$series_index]['time_settings'] = array(
                                                        'all_day' => $ts['all_day']
                                                    );
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                ?>
                    <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                        <h3 style="color: #667eea; margin-bottom: 15px; font-size: 16px;">
                            <?php echo isset($group_titles[$event_type]) ? $group_titles[$event_type] : 'Event Details'; ?>
                        </h3>

                        <?php
                        // Función para generar fechas exactas
                        function generate_event_dates($event_type, $group_data_clean)
                        {
                            $dates = array();

                            if ($event_type === 'single_day') {
                                $date = isset($group_data_clean['date']) ? $group_data_clean['date'] : '';
                                $time_settings = isset($group_data_clean['time_settings']) ? $group_data_clean['time_settings'] : array();

                                if ($date) {
                                    $dates[] = array(
                                        'date' => $date,
                                        'time_settings' => $time_settings
                                    );
                                }
                            } elseif ($event_type === 'recurrent' && isset($group_data_clean['recurrence_type'])) {
                                $recurrence_type = $group_data_clean['recurrence_type'];
                                $visible_group = 'recurrence_type_' . $recurrence_type;

                                if ($recurrence_type === 'bi_weekly') {
                                    $visible_group = 'recurrence_type_weekly';
                                }

                                $start_date_str = isset($group_data_clean['recurrence_start_end']['start_date']) ? $group_data_clean['recurrence_start_end']['start_date'] : '';
                                $end_date_str = isset($group_data_clean['recurrence_start_end']['end_date']) ? $group_data_clean['recurrence_start_end']['end_date'] : '';

                                if ($start_date_str && $end_date_str) {
                                    $start = DateTime::createFromFormat('F j, Y', $start_date_str);
                                    $end = DateTime::createFromFormat('F j, Y', $end_date_str);

                                    if ($start && $end) {
                                        // DAILY
                                        if ($recurrence_type === 'daily' && isset($group_data_clean[$visible_group])) {
                                            $time_settings = isset($group_data_clean[$visible_group]['time_settings']) ? $group_data_clean[$visible_group]['time_settings'] : array();
                                            $current = clone $start;

                                            while ($current <= $end) {
                                                $dates[] = array(
                                                    'date' => $current->format('F j, Y'),
                                                    'time_settings' => $time_settings
                                                );
                                                $current->modify('+1 day');
                                            }
                                        }

                                        // WEEKLY / BI-WEEKLY
                                        if (($recurrence_type === 'weekly' || $recurrence_type === 'bi_weekly') && isset($group_data_clean[$visible_group])) {
                                            $weekdays_map = array(
                                                'monday' => 'Monday',
                                                'tuesday' => 'Tuesday',
                                                'wednesday' => 'Wednesday',
                                                'thursday' => 'Thursday',
                                                'friday' => 'Friday',
                                                'saturday' => 'Saturday',
                                                'sunday' => 'Sunday'
                                            );

                                            $interval = ($recurrence_type === 'bi_weekly') ? 2 : 1;

                                            foreach ($weekdays_map as $day_key => $day_name) {
                                                if (isset($group_data_clean[$visible_group][$day_key])) {
                                                    $day_data = $group_data_clean[$visible_group][$day_key];
                                                    $time_settings = isset($day_data['time_settings']) ? $day_data['time_settings'] : array();

                                                    $current = clone $start;
                                                    // Avanzar al primer día de la semana correspondiente
                                                    while ($current->format('l') !== $day_name && $current <= $end) {
                                                        $current->modify('+1 day');
                                                    }

                                                    $week_count = 0;
                                                    while ($current <= $end) {
                                                        if ($recurrence_type === 'weekly' || ($recurrence_type === 'bi_weekly' && $week_count % 2 === 0)) {
                                                            $dates[] = array(
                                                                'date' => $current->format('F j, Y'),
                                                                'time_settings' => $time_settings
                                                            );
                                                        }
                                                        $current->modify('+1 week');
                                                        $week_count++;
                                                    }
                                                }
                                            }
                                        }

                                        // MONTHLY
                                        if ($recurrence_type === 'monthly' && isset($group_data_clean[$visible_group])) {
                                            $monthly_data = $group_data_clean[$visible_group];
                                            $monthly_mode = isset($monthly_data['monthly_mode']) ? $monthly_data['monthly_mode'] : '';
                                            $time_settings = isset($monthly_data['time_settings']) ? $monthly_data['time_settings'] : array();

                                            if ($monthly_mode === 'exact_day' && isset($monthly_data['day'])) {
                                                $day = intval($monthly_data['day']);
                                                $current = clone $start;

                                                while ($current <= $end) {
                                                    $year = intval($current->format('Y'));
                                                    $month = intval($current->format('m'));
                                                    $days_in_month = intval(date('t', mktime(0, 0, 0, $month, 1, $year)));

                                                    $actual_day = min($day, $days_in_month);
                                                    $event_date = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-%02d', $year, $month, $actual_day));

                                                    if ($event_date && $event_date >= $start && $event_date <= $end) {
                                                        $dates[] = array(
                                                            'date' => $event_date->format('F j, Y'),
                                                            'time_settings' => $time_settings
                                                        );
                                                    }

                                                    $current->modify('first day of next month');
                                                }
                                            } elseif ($monthly_mode === 'weekday_pattern' && isset($monthly_data['monthly_mode_pattern'])) {
                                                $pattern = $monthly_data['monthly_mode_pattern'];
                                                $ordinal = isset($pattern['monthly_ordinal']) ? $pattern['monthly_ordinal'] : '';
                                                $weekday = isset($pattern['monthly_weekday']) ? $pattern['monthly_weekday'] : '';

                                                $ordinal_map = array('first' => 'first', 'second' => 'second', 'third' => 'third', 'fourth' => 'fourth', 'last' => 'last');
                                                $weekday_map = array('monday' => 'Monday', 'tuesday' => 'Tuesday', 'wednesday' => 'Wednesday', 'thursday' => 'Thursday', 'friday' => 'Friday', 'saturday' => 'Saturday', 'sunday' => 'Sunday');

                                                if (isset($ordinal_map[$ordinal]) && isset($weekday_map[$weekday])) {
                                                    $current = clone $start;

                                                    while ($current <= $end) {
                                                        $year = intval($current->format('Y'));
                                                        $month = intval($current->format('m'));

                                                        $modifier = $ordinal_map[$ordinal] . ' ' . $weekday_map[$weekday] . ' of ' . $current->format('F Y');
                                                        $event_date = new DateTime($modifier);

                                                        if ($event_date >= $start && $event_date <= $end) {
                                                            $dates[] = array(
                                                                'date' => $event_date->format('F j, Y'),
                                                                'time_settings' => $time_settings
                                                            );
                                                        }

                                                        $current->modify('first day of next month');
                                                    }
                                                }
                                            }
                                        }

                                        // FLEXIBLE
                                        if ($recurrence_type === 'flexible' && isset($group_data_clean[$visible_group])) {
                                            $flexible_data = $group_data_clean[$visible_group];
                                            $recurrence_method = isset($flexible_data['recurrence_method']) ? $flexible_data['recurrence_method'] : '';

                                            // AUTOMATIC SCHEDULE
                                            if ($recurrence_method === 'automatic_schedule' && isset($flexible_data['automatic_schedule'])) {
                                                $auto_data = $flexible_data['automatic_schedule'];
                                                $interval_number = isset($auto_data['interval_number']) ? intval($auto_data['interval_number']) : 0;
                                                $interval_unit = isset($auto_data['interval_unit']) ? $auto_data['interval_unit'] : '';
                                                $time_settings = isset($auto_data['time_settings']) ? $auto_data['time_settings'] : array();

                                                if ($interval_number > 0 && $interval_unit) {
                                                    $current = clone $start;
                                                    $modifier_map = array('days' => 'day', 'weeks' => 'week', 'months' => 'month');
                                                    $modifier = isset($modifier_map[$interval_unit]) ? $modifier_map[$interval_unit] : '';

                                                    if ($modifier) {
                                                        while ($current <= $end) {
                                                            $dates[] = array(
                                                                'date' => $current->format('F j, Y'),
                                                                'time_settings' => $time_settings
                                                            );
                                                            $current->modify('+' . $interval_number . ' ' . $modifier);
                                                        }
                                                    }
                                                }
                                            }

                                            // MANUAL DATES
                                            if ($recurrence_method === 'manual_dates' && isset($flexible_data['manual_dates']['event_series'])) {
                                                $event_series = $flexible_data['manual_dates']['event_series'];

                                                if (is_array($event_series)) {
                                                    foreach ($event_series as $series_item) {
                                                        $event_date = isset($series_item['event_date']) ? $series_item['event_date'] : '';
                                                        $time_settings = isset($series_item['time_settings']) ? $series_item['time_settings'] : array();

                                                        if ($event_date) {
                                                            $dates[] = array(
                                                                'date' => $event_date,
                                                                'time_settings' => $time_settings
                                                            );
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            // Date Range no necesita fechas específicas (es un rango continuo como un campamento)

                            // Ordenar fechas
                            usort($dates, function ($a, $b) {
                                $date_a = DateTime::createFromFormat('F j, Y', $a['date']);
                                $date_b = DateTime::createFromFormat('F j, Y', $b['date']);
                                return $date_a <=> $date_b;
                            });

                            return $dates;
                        }

                        // Generar texto legible del evento
                        $event_readable_text = '';

                        if ($event_type === 'single_day') {
                            $date = isset($group_data_clean['date']) ? $group_data_clean['date'] : '';
                            $time_settings = isset($group_data_clean['time_settings']) ? $group_data_clean['time_settings'] : array();

                            if ($date) {
                                $text_es = $date;
                                $text_en = $date;

                                if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                    $text_es .= ' - Todo el día';
                                    $text_en .= ' - All day';
                                } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                    $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                    $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                }

                                $event_readable_text = $text_es . ' — ' . $text_en;
                            }
                        } elseif ($event_type === 'recurrent' && isset($group_data_clean['recurrence_type'])) {
                            $recurrence_type = $group_data_clean['recurrence_type'];
                            $visible_group = 'recurrence_type_' . $recurrence_type;

                            if ($recurrence_type === 'bi_weekly') {
                                $visible_group = 'recurrence_type_weekly';
                            }

                            // Obtener fechas de inicio y fin
                            $start_date = isset($group_data_clean['recurrence_start_end']['start_date']) ? $group_data_clean['recurrence_start_end']['start_date'] : '';
                            $end_date = isset($group_data_clean['recurrence_start_end']['end_date']) ? $group_data_clean['recurrence_start_end']['end_date'] : '';

                            // DAILY
                            if ($recurrence_type === 'daily' && isset($group_data_clean[$visible_group])) {
                                $time_settings = isset($group_data_clean[$visible_group]['time_settings']) ? $group_data_clean[$visible_group]['time_settings'] : array();

                                if ($start_date && $end_date) {
                                    $text_es = 'Desde ' . $start_date . ' hasta ' . $end_date;
                                    $text_en = 'From ' . $start_date . ' to ' . $end_date;

                                    if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                        $text_es .= ' - Todo el día';
                                        $text_en .= ' - All day';
                                    } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                        $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                        $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                    }

                                    $event_readable_text = $text_es . ' — ' . $text_en;
                                }
                            }

                            // WEEKLY / BI-WEEKLY
                            if (($recurrence_type === 'weekly' || $recurrence_type === 'bi_weekly') && isset($group_data_clean[$visible_group])) {
                                $weekdays_map = array(
                                    'monday' => array('es' => 'Lunes', 'en' => 'Monday'),
                                    'tuesday' => array('es' => 'Martes', 'en' => 'Tuesday'),
                                    'wednesday' => array('es' => 'Miércoles', 'en' => 'Wednesday'),
                                    'thursday' => array('es' => 'Jueves', 'en' => 'Thursday'),
                                    'friday' => array('es' => 'Viernes', 'en' => 'Friday'),
                                    'saturday' => array('es' => 'Sábado', 'en' => 'Saturday'),
                                    'sunday' => array('es' => 'Domingo', 'en' => 'Sunday')
                                );

                                if ($start_date && $end_date) {
                                    // Agregar encabezado según tipo de recurrencia
                                    if ($recurrence_type === 'weekly') {
                                        $text_es = "Semanal\n";
                                        $text_en = "Weekly\n";
                                    } else {
                                        $text_es = "Quincenal\n";
                                        $text_en = "Bi-weekly\n";
                                    }

                                    $text_es .= 'Desde ' . $start_date . ' hasta ' . $end_date . "\n";
                                    $text_en .= 'From ' . $start_date . ' to ' . $end_date . "\n";

                                    foreach ($weekdays_map as $day_key => $day_names) {
                                        if (isset($group_data_clean[$visible_group][$day_key])) {
                                            $day_data = $group_data_clean[$visible_group][$day_key];
                                            $time_settings = isset($day_data['time_settings']) ? $day_data['time_settings'] : array();

                                            $text_es .= $day_names['es'];
                                            $text_en .= $day_names['en'];

                                            if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                                $text_es .= ' - Todo el día';
                                                $text_en .= ' - All day';
                                            } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                                $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                                $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                            }

                                            $text_es .= "\n";
                                            $text_en .= "\n";
                                        }
                                    }

                                    $event_readable_text = trim($text_es) . ' — ' . trim($text_en);
                                }
                            }

                            // MONTHLY
                            if ($recurrence_type === 'monthly' && isset($group_data_clean[$visible_group])) {
                                $monthly_data = $group_data_clean[$visible_group];
                                $monthly_mode = isset($monthly_data['monthly_mode']) ? $monthly_data['monthly_mode'] : '';
                                $time_settings = isset($monthly_data['time_settings']) ? $monthly_data['time_settings'] : array();

                                $ordinal_map = array(
                                    'first' => array('es' => 'primer', 'en' => 'first'),
                                    'second' => array('es' => 'segundo', 'en' => 'second'),
                                    'third' => array('es' => 'tercer', 'en' => 'third'),
                                    'fourth' => array('es' => 'cuarto', 'en' => 'fourth'),
                                    'last' => array('es' => 'último', 'en' => 'last')
                                );

                                $weekday_map = array(
                                    'monday' => array('es' => 'lunes', 'en' => 'Monday'),
                                    'tuesday' => array('es' => 'martes', 'en' => 'Tuesday'),
                                    'wednesday' => array('es' => 'miércoles', 'en' => 'Wednesday'),
                                    'thursday' => array('es' => 'jueves', 'en' => 'Thursday'),
                                    'friday' => array('es' => 'viernes', 'en' => 'Friday'),
                                    'saturday' => array('es' => 'sábado', 'en' => 'Saturday'),
                                    'sunday' => array('es' => 'domingo', 'en' => 'Sunday')
                                );

                                if ($start_date && $end_date) {
                                    $text_es = 'Desde ' . $start_date . ' hasta ' . $end_date . "\n";
                                    $text_en = 'From ' . $start_date . ' to ' . $end_date . "\n";

                                    if ($monthly_mode === 'exact_day' && isset($monthly_data['day'])) {
                                        $day = $monthly_data['day'];
                                        $text_es .= 'El día ' . $day . ' de cada mes';
                                        $text_en .= 'On the ' . $day . 'th of each month';
                                    } elseif ($monthly_mode === 'weekday_pattern' && isset($monthly_data['monthly_mode_pattern'])) {
                                        $pattern = $monthly_data['monthly_mode_pattern'];
                                        $ordinal = isset($pattern['monthly_ordinal']) ? $pattern['monthly_ordinal'] : '';
                                        $weekday = isset($pattern['monthly_weekday']) ? $pattern['monthly_weekday'] : '';

                                        if ($ordinal && $weekday && isset($ordinal_map[$ordinal]) && isset($weekday_map[$weekday])) {
                                            $text_es .= 'El ' . $ordinal_map[$ordinal]['es'] . ' ' . $weekday_map[$weekday]['es'] . ' de cada mes';
                                            $text_en .= 'The ' . $ordinal_map[$ordinal]['en'] . ' ' . $weekday_map[$weekday]['en'] . ' of each month';
                                        }
                                    }

                                    if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                        $text_es .= ' - Todo el día';
                                        $text_en .= ' - All day';
                                    } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                        $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                        $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                    }

                                    $event_readable_text = trim($text_es) . ' — ' . trim($text_en);
                                }
                            }

                            // FLEXIBLE
                            if ($recurrence_type === 'flexible' && isset($group_data_clean[$visible_group])) {
                                $flexible_data = $group_data_clean[$visible_group];
                                $recurrence_method = isset($flexible_data['recurrence_method']) ? $flexible_data['recurrence_method'] : '';

                                // AUTOMATIC SCHEDULE
                                if ($recurrence_method === 'automatic_schedule' && isset($flexible_data['automatic_schedule'])) {
                                    $auto_data = $flexible_data['automatic_schedule'];
                                    $interval_number = isset($auto_data['interval_number']) ? $auto_data['interval_number'] : '';
                                    $interval_unit = isset($auto_data['interval_unit']) ? $auto_data['interval_unit'] : '';
                                    $time_settings = isset($auto_data['time_settings']) ? $auto_data['time_settings'] : array();

                                    $unit_map = array(
                                        'days' => array('es' => 'días', 'en' => 'days'),
                                        'weeks' => array('es' => 'semanas', 'en' => 'weeks'),
                                        'months' => array('es' => 'meses', 'en' => 'months')
                                    );

                                    if ($interval_number && $interval_unit && isset($unit_map[$interval_unit])) {
                                        if ($start_date && $end_date) {
                                            $text_es = 'Desde ' . $start_date . ' hasta ' . $end_date . "\n";
                                            $text_en = 'From ' . $start_date . ' to ' . $end_date . "\n";
                                        } else {
                                            $text_es = '';
                                            $text_en = '';
                                        }

                                        $text_es .= 'Cada ' . $interval_number . ' ' . $unit_map[$interval_unit]['es'];
                                        $text_en .= 'Every ' . $interval_number . ' ' . $unit_map[$interval_unit]['en'];

                                        if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                            $text_es .= ' - Todo el día';
                                            $text_en .= ' - All day';
                                        } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                            $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                            $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                        }

                                        $event_readable_text = trim($text_es) . ' — ' . trim($text_en);
                                    }
                                }

                                // MANUAL DATES
                                if ($recurrence_method === 'manual_dates' && isset($flexible_data['manual_dates']['event_series'])) {
                                    $event_series = $flexible_data['manual_dates']['event_series'];

                                    if (is_array($event_series) && !empty($event_series)) {
                                        $text_es = '';
                                        $text_en = '';

                                        foreach ($event_series as $series_item) {
                                            $event_date = isset($series_item['event_date']) ? $series_item['event_date'] : '';
                                            $time_settings = isset($series_item['time_settings']) ? $series_item['time_settings'] : array();

                                            if ($event_date) {
                                                $text_es .= $event_date;
                                                $text_en .= $event_date;

                                                if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1) {
                                                    $text_es .= ' - Todo el día';
                                                    $text_en .= ' - All day';
                                                } elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])) {
                                                    $text_es .= ' - ' . $time_settings['start_time'] . ' a ' . $time_settings['end_time'];
                                                    $text_en .= ' - ' . $time_settings['start_time'] . ' to ' . $time_settings['end_time'];
                                                }

                                                $text_es .= "\n";
                                                $text_en .= "\n";
                                            }
                                        }

                                        $event_readable_text = trim($text_es) . ' — ' . trim($text_en);
                                    }
                                }
                            }
                        } elseif ($event_type === 'date_range') {
                            $date_settings = isset($group_data_clean['date_settings']) ? $group_data_clean['date_settings'] : array();
                            $start_date = isset($date_settings['start_date']) ? $date_settings['start_date'] : '';
                            $end_date = isset($date_settings['end_date']) ? $date_settings['end_date'] : '';

                            if ($start_date && $end_date) {
                                $text_es = 'Del ' . $start_date . ' al ' . $end_date;
                                $text_en = 'From ' . $start_date . ' to ' . $end_date;

                                $event_readable_text = $text_es . ' — ' . $text_en;
                            }
                        }

                        // Mostrar el texto legible si existe
                        if ($event_readable_text):
                            // Separar español e inglés
                            $parts = explode(' — ', $event_readable_text);
                            $text_es_display = isset($parts[0]) ? $parts[0] : '';
                            $text_en_display = isset($parts[1]) ? $parts[1] : '';
                        ?>
                            <div class="field-item" style="background: #e6fffa; border-left-color: #38b2ac;">
                                <div class="field-name" style="color: #38b2ac;">Evento</div>
                                <div class="field-value" style="font-size: 16px; font-weight: 500;">
                                    <div style="margin-bottom: 15px;">
                                        <strong style="display: block; margin-bottom: 5px; color: #2c7a7b; font-size: 13px;">Español:</strong>
                                        <?php echo nl2br(esc_html($text_es_display)); ?>
                                    </div>
                                    <div>
                                        <strong style="display: block; margin-bottom: 5px; color: #2c7a7b; font-size: 13px;">English:</strong>
                                        <?php echo nl2br(esc_html($text_en_display)); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php
                        // Generar y mostrar fechas exactas
                        $exact_dates = generate_event_dates($event_type, $group_data_clean);

                        if (!empty($exact_dates)):
                            // Mapeo de días de la semana
                            $weekday_names = array(
                                'Monday' => array('es' => 'Lunes', 'en' => 'Monday'),
                                'Tuesday' => array('es' => 'Martes', 'en' => 'Tuesday'),
                                'Wednesday' => array('es' => 'Miércoles', 'en' => 'Wednesday'),
                                'Thursday' => array('es' => 'Jueves', 'en' => 'Thursday'),
                                'Friday' => array('es' => 'Viernes', 'en' => 'Friday'),
                                'Saturday' => array('es' => 'Sábado', 'en' => 'Saturday'),
                                'Sunday' => array('es' => 'Domingo', 'en' => 'Sunday')
                            );
                        ?>
                            <div class="field-item" style="background: #f0f4ff; border-left-color: #4c51bf;">
                                <div class="field-name" style="color: #4c51bf;">Fechas Específicas (<?php echo count($exact_dates); ?> eventos)</div>
                                <div class="field-value" style="font-size: 14px;">
                                    <?php foreach ($exact_dates as $date_item):
                                        $date = $date_item['date'];
                                        $time_settings = $date_item['time_settings'];

                                        // Obtener día de la semana
                                        $date_obj = DateTime::createFromFormat('F j, Y', $date);
                                        $day_of_week = $date_obj ? $date_obj->format('l') : '';
                                        $day_es = isset($weekday_names[$day_of_week]) ? $weekday_names[$day_of_week]['es'] : '';
                                        $day_en = isset($weekday_names[$day_of_week]) ? $weekday_names[$day_of_week]['en'] : '';
                                    ?>
                                        <div style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                            <strong><?php echo esc_html($date); ?></strong>
                                            <?php if ($day_es && $day_en): ?>
                                                <span style="color: #718096; font-size: 13px;">(<?php echo esc_html($day_es); ?> / <?php echo esc_html($day_en); ?>)</span>
                                            <?php endif; ?>
                                            <?php if (!empty($time_settings['all_day']) && $time_settings['all_day'] == 1): ?>
                                                - <span style="color: #718096;">Todo el día / All day</span>
                                            <?php elseif (!empty($time_settings['start_time']) && !empty($time_settings['end_time'])): ?>
                                                - <span style="color: #4a5568;"><?php echo esc_html($time_settings['start_time']); ?> a <?php echo esc_html($time_settings['end_time']); ?> / <?php echo esc_html($time_settings['start_time']); ?> to <?php echo esc_html($time_settings['end_time']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- DEBUG: Estructura completa del grupo (original) -->
                        <details style="margin-bottom: 20px;">
                            <summary style="cursor: pointer; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 8px; font-weight: 700; color: #2d3748; font-size: 14px;">
                                DEBUG - Estructura de <?php echo esc_html($group_field_name); ?> (original) - Click para expandir
                            </summary>
                            <div style="margin-top: 10px; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #ffc107;">
                                <pre style="background: white; padding: 10px; border-radius: 5px; font-size: 12px; overflow-x: auto; margin: 0;"><?php echo esc_html(print_r($group_data, true)); ?></pre>
                            </div>
                        </details>

                        <!-- DEBUG: Estructura limpia (sin horas si all_day = true) -->
                        <div class="field-item" style="background: #d1ecf1; border-left-color: #17a2b8;">
                            <div class="field-name">DEBUG - Estructura de <?php echo esc_html($group_field_name); ?> (limpia)</div>
                            <div class="field-value">
                                <pre style="background: white; padding: 10px; border-radius: 5px; font-size: 12px; overflow-x: auto;"><?php echo esc_html(print_r($group_data_clean, true)); ?></pre>
                            </div>
                        </div>
                    </div>
                <?php endif; ?> <?php else: ?>
                <div class="field-item">
                    <div class="field-name">event_type</div>
                    <div class="field-value">
                        <span class="empty-value">(campo no encontrado)</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($event_id && !$is_valid): ?>
        <div class="no-data">
            <h2>Evento no encontrado</h2>
            <p>El ID <strong><?php echo esc_html($event_id); ?></strong> no existe o no es un evento válido.</p>
            <p style="margin-top: 20px; font-size: 14px; color: #a0aec0;">
                Verifica que el ID sea correcto y corresponda a un post de tipo "Events".
            </p>
        </div>
    <?php elseif ($event_id && empty($fields)): ?>
        <div class="no-data">
            <h2>Sin campos ACF</h2>
            <p>El evento con ID <strong><?php echo esc_html($event_id); ?></strong> no tiene custom fields configurados.</p>
        </div>
    <?php else: ?>
        <div class="no-data">
            <h2>Ingresa un ID de evento</h2>
            <p>Usa el formulario arriba para ver los custom fields de cualquier evento.</p>
            <p style="margin-top: 20px; font-size: 14px; color: #a0aec0;">
                Puedes encontrar el ID en la lista de eventos del admin de WordPress.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>