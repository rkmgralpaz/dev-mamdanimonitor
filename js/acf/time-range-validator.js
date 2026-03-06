/**
 * Time Range Validator for time_settings groups
 * Valida que end_time > start_time cuando all_day está OFF
 */
(function ($) {
    'use strict';

    if (typeof acf === 'undefined') {
        return;
    }

    // Convertir tiempo a minutos desde medianoche para comparar
    function parseTime(timeStr) {
        if (!timeStr) return null;

        // ACF time picker: "9:00 am", "2:45 pm", "09:00:00"
        var match = timeStr.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(am|pm)?/i);
        if (!match) return null;

        var hours = parseInt(match[1], 10);
        var minutes = parseInt(match[2], 10);
        var period = match[4];

        // Convertir a formato 24h si tiene am/pm
        if (period) {
            period = period.toLowerCase();
            if (period === 'pm' && hours !== 12) {
                hours += 12;
            } else if (period === 'am' && hours === 12) {
                hours = 0;
            }
        }

        return hours * 60 + minutes;
    }

    // Validar un grupo time_settings específico
    function validateTimeSettings($timeSettingsGroup) {
        // Solo validar si el grupo Y todos sus ancestros están visibles
        if (!$timeSettingsGroup.is(':visible')) {
            return;
        }

        var $allDay = $timeSettingsGroup.find('[data-name="all_day"] input[type="checkbox"]').first();
        var $startTime = $timeSettingsGroup.find('[data-name="start_time"] input').first();
        var $endTime = $timeSettingsGroup.find('[data-name="end_time"] input').first();

        // Si all_day está marcado, limpiar errores y salir
        if ($allDay.length && $allDay.is(':checked')) {
            clearError($endTime);
            updateSubmitButton();
            return;
        }

        var startVal = $startTime.val();
        var endVal = $endTime.val();

        // Si algún campo está vacío, no validar
        if (!startVal || !endVal) {
            clearError($endTime);
            updateSubmitButton();
            return;
        }

        var startMinutes = parseTime(startVal);
        var endMinutes = parseTime(endVal);

        // Validar que end_time > start_time
        if (startMinutes !== null && endMinutes !== null && startMinutes >= endMinutes) {
            showError($endTime, 'End time must be after start time');
        } else {
            clearError($endTime);
        }

        updateSubmitButton();
    }

    // Mostrar mensaje de error
    function showError($input, message) {
        var $field = $input.closest('.acf-field');

        // Remover error previo
        $field.find('.acf-error-message').remove();

        // Crear mensaje de error
        var $error = $('<div class="acf-error-message"><p><strong>Error:</strong> ' + message + '</p></div>');
        $error.css({
            'background': '#f8d7da',
            'padding': '6px 10px',
            'border-left': '3px solid #dc3545',
            'border-radius': '0 3px 3px 0',
            'margin-top': '5px',
            'font-size': '12px',
            'color': '#721c24'
        });

        $input.closest('.acf-input').append($error);
        $input.addClass('acf-error');
        $field.addClass('acf-error');
    }

    // Limpiar error
    function clearError($input) {
        var $field = $input.closest('.acf-field');
        $field.find('.acf-error-message').remove();
        $input.removeClass('acf-error');
        $field.removeClass('acf-error');
    }

    // Validar todos los time_settings visibles
    function validateAllTimeSettings() {
        // Buscar todos los grupos time_settings que estén visibles
        $('[data-name="time_settings"]').each(function () {
            if ($(this).is(':visible')) {
                validateTimeSettings($(this));
            }
        });

        // Actualizar estado del botón de submit
        updateSubmitButton();
    }

    // Actualizar estado del botón Update/Publish
    function updateSubmitButton() {
        // Verificar errores de AMBOS validadores (time y date)
        var hasTimeErrors = $('[data-name="time_settings"]:visible .acf-error').length > 0;
        var hasDateErrors = $('[data-name="recurrence_start_end"]:visible .acf-error').length > 0;
        var hasAnyErrors = hasTimeErrors || hasDateErrors;

        if (hasAnyErrors) {
            $('#publish, #save-post').prop('disabled', true).addClass('disabled');
        } else {
            $('#publish, #save-post').prop('disabled', false).removeClass('disabled');
        }
    }

    // Inicializar cuando ACF está listo
    acf.addAction('ready', function () {
        attachEventHandlers();
        validateAllTimeSettings();
    });

    // Re-adjuntar cuando se agregan nuevos campos (repeaters)
    acf.addAction('append', function ($el) {
        attachEventHandlers();
    });

    // Validar cuando campos cambian de visibilidad
    acf.addAction('show', function ($el) {
        setTimeout(validateAllTimeSettings, 50);
    });

    acf.addAction('hide', function ($el) {
        // Limpiar errores de elementos ocultos
        $el.find('.acf-error-message').remove();
        $el.find('.acf-error').removeClass('acf-error');
        setTimeout(validateAllTimeSettings, 50);
    });

    // Adjuntar event handlers
    function attachEventHandlers() {
        // Validar cuando cambia all_day
        $('[data-name="all_day"] input[type="checkbox"]').off('change.timevalidator').on('change.timevalidator', function () {
            var $timeSettings = $(this).closest('[data-name="time_settings"]');
            validateTimeSettings($timeSettings);
        });

        // Validar cuando cambian los time pickers
        $('[data-name="time_settings"] [data-name="start_time"] input, [data-name="time_settings"] [data-name="end_time"] input')
            .off('change.timevalidator blur.timevalidator')
            .on('change.timevalidator blur.timevalidator', function () {
                var $timeSettings = $(this).closest('[data-name="time_settings"]');
                validateTimeSettings($timeSettings);
            });

        // Validar cuando cambian campos que controlan visibilidad (selects, radios, checkboxes)
        $('.acf-field select, .acf-field input[type="radio"], .acf-field input[type="checkbox"]')
            .off('change.timevalidator-global')
            .on('change.timevalidator-global', function () {
                setTimeout(validateAllTimeSettings, 100);
            });
    }

    // Hook en validación de ACF para bloquear submit si hay errores
    acf.addFilter('validation_complete', function (json, $form) {
        // Limpiar errores de campos ocultos antes de validar
        $('[data-name="time_settings"]').each(function () {
            if (!$(this).is(':visible')) {
                $(this).find('.acf-error-message').remove();
                $(this).find('.acf-error').removeClass('acf-error');
            }
        });

        // Verificar si quedan errores en campos visibles
        var hasErrors = $('[data-name="time_settings"]:visible .acf-error').length > 0;

        if (hasErrors) {
            json.valid = 0;

            // Scroll al primer error
            var $firstError = $('[data-name="time_settings"]:visible .acf-error').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.offset().top - 100
                }, 300);
            }
        }

        return json;
    });

})(jQuery);

