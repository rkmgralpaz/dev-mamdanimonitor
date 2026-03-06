/**
 * Date Range Validator
 * Valida que start_date sea menor que end_date en grupos recurrence_start_end
 */
(function ($) {
    'use strict';

    if (typeof acf === 'undefined') {
        return;
    }

    // Validar un grupo recurrence_start_end específico
    function validateDateRange($dateGroup) {
        // Solo validar si el grupo Y todos sus ancestros están visibles
        if (!$dateGroup.is(':visible')) {
            return;
        }

        var $startDate = $dateGroup.find('[data-name="start_date"] input').first();
        var $endDate = $dateGroup.find('[data-name="end_date"] input').first();

        if (!$startDate.length || !$endDate.length) {
            return;
        }

        var startVal = $startDate.val();
        var endVal = $endDate.val();

        // Si algún campo está vacío, no validar
        if (!startVal || !endVal) {
            clearError($endDate);
            updateSubmitButton();
            return;
        }

        // ACF guarda fechas en formato Ymd (20251107)
        var startDate = parseInt(startVal, 10);
        var endDate = parseInt(endVal, 10);

        // Validar que end_date > start_date (estrictamente mayor, no igual)
        if (startDate >= endDate) {
            showError($endDate, 'End date must be after start date (cannot be the same day)');
        } else {
            clearError($endDate);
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

    // Validar todos los grupos de fechas visibles
    function validateAllDateRanges() {
        // Buscar todos los grupos recurrence_start_end que estén visibles
        $('[data-name="recurrence_start_end"]').each(function () {
            if ($(this).is(':visible')) {
                validateDateRange($(this));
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
        validateAllDateRanges();
    });

    // Re-adjuntar cuando se agregan nuevos campos
    acf.addAction('append', function ($el) {
        attachEventHandlers();
    });

    // Validar cuando campos cambian de visibilidad
    acf.addAction('show', function ($el) {
        setTimeout(validateAllDateRanges, 50);
    });

    acf.addAction('hide', function ($el) {
        // Limpiar errores de elementos ocultos
        $el.find('.acf-error-message').remove();
        $el.find('.acf-error').removeClass('acf-error');
        setTimeout(validateAllDateRanges, 50);
    });

    // Adjuntar event handlers
    function attachEventHandlers() {
        // Validar cuando cambian los date pickers
        $('[data-name="recurrence_start_end"] [data-name="start_date"] input, [data-name="recurrence_start_end"] [data-name="end_date"] input')
            .off('change.datevalidator')
            .on('change.datevalidator', function () {
                var $dateGroup = $(this).closest('[data-name="recurrence_start_end"]');
                validateDateRange($dateGroup);
            });

        // Validar cuando cambian campos que controlan visibilidad (selects, radios, checkboxes)
        $('.acf-field select, .acf-field input[type="radio"], .acf-field input[type="checkbox"]')
            .off('change.datevalidator-global')
            .on('change.datevalidator-global', function () {
                setTimeout(validateAllDateRanges, 100);
            });
    }

    // Hook en validación de ACF para bloquear submit si hay errores
    acf.addFilter('validation_complete', function (json, $form) {
        // Limpiar errores de campos ocultos antes de validar
        $('[data-name="recurrence_start_end"]').each(function () {
            if (!$(this).is(':visible')) {
                $(this).find('.acf-error-message').remove();
                $(this).find('.acf-error').removeClass('acf-error');
            }
        });

        // Verificar si quedan errores en campos visibles
        var hasErrors = $('[data-name="recurrence_start_end"]:visible .acf-error').length > 0;

        if (hasErrors) {
            json.valid = 0;

            // Scroll al primer error
            var $firstError = $('[data-name="recurrence_start_end"]:visible .acf-error').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.offset().top - 100
                }, 300);
            }
        }

        return json;
    });

})(jQuery);
