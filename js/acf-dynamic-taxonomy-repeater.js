/**
 * ACF Dynamic Taxonomy Repeater - Admin JavaScript
 * 
 * Maneja la interactividad del repeater dinámico de taxonomías:
 * - Actualiza los términos cuando cambia la taxonomía seleccionada
 * - Muestra/oculta el selector de términos según el modo elegido
 * - Resetea el selector cuando cambia la taxonomía
 * - SOLO afecta campos dentro de repeaters, no interfiere con campos externos
 */

(function ($) {
    'use strict';

    // Verifica que ACF y los datos estén disponibles
    if (typeof acf === 'undefined' || typeof acfDtrData === 'undefined') {
        console.warn('[ACF DTR] ACF o acfDtrData no disponible');
        return;
    }

    // Marca para identificar campos que ya están inicializados
    var INITIALIZED_CLASS = 'acf-dtr-field-initialized';

    console.log('[ACF DTR] Script cargado correctamente');

    /**
     * Verifica si un campo está dentro de un repeater
     */
    function isInsideRepeater($element) {
        return $element.closest('.acf-row').length > 0;
    }

    /**
     * Inicializa los controles del repeater
     */
    function initializeRepeater($repeater) {
        if ($repeater.hasClass('acf-dtr-initialized')) {
            return; // Ya inicializado
        }

        $repeater.addClass('acf-dtr-initialized');

        // Procesa cada fila existente
        $repeater.find('> .acf-input > .acf-repeater > table > tbody > .acf-row').each(function () {
            initializeRow($(this));
        });

        console.log('[ACF DTR] Repeater inicializado');
    }

    /**
     * Inicializa una fila del repeater
     */
    function initializeRow($row) {
        // Solo procesar si está dentro de un repeater
        if (!isInsideRepeater($row)) {
            return;
        }

        // Buscar SOLO en esta fila específica (no en filas anidadas)
        var $taxonomyField = $row.find('> .acf-fields > [data-name="taxonomy_select"]').first();
        var $termsModeField = $row.find('> .acf-fields > [data-name="terms_mode"]').first();
        var $termsPickerField = $row.find('> .acf-fields > [data-name="terms_picker"]').first();

        if (!$taxonomyField.length) {
            return; // No es nuestro repeater
        }

        // Marcar campo como inicializado
        if ($taxonomyField.hasClass(INITIALIZED_CLASS)) {
            return;
        }
        $taxonomyField.addClass(INITIALIZED_CLASS);

        var $taxonomySelect = $taxonomyField.find('select').first();

        // Carga términos si ya hay una taxonomía seleccionada
        if ($taxonomySelect.length && $taxonomySelect.val()) {
            loadTerms($taxonomySelect, $termsPickerField, $row);
        }

        // Control de visibilidad inicial basado en terms_mode
        updateTermsPickerVisibility($row);

        console.log('[ACF DTR] Fila inicializada', $row.data('id'));
    }

    /**
     * Actualiza la visibilidad del selector de términos
     */
    function updateTermsPickerVisibility($row) {
        // Buscar SOLO en esta fila específica
        var $termsModeField = $row.find('> .acf-fields > [data-name="terms_mode"]').first();
        var $termsPickerField = $row.find('> .acf-fields > [data-name="terms_picker"]').first();

        if (!$termsModeField.length || !$termsPickerField.length) {
            return;
        }

        var $termsMode = $termsModeField.find('input[type="radio"]:checked');

        if ($termsMode.length) {
            if ($termsMode.val() === 'manual') {
                $termsPickerField.slideDown(200);
            } else {
                $termsPickerField.slideUp(200);
            }
        }
    }

    /**
     * Carga los términos de una taxonomía mediante AJAX
     */
    function loadTerms($taxonomySelect, $termsPickerWrapper, $row) {
        var taxonomy = $taxonomySelect.val();
        var $select = $termsPickerWrapper.find('select').first();

        if (!$select.length) {
            console.warn('[ACF DTR] No se encontró el select de términos');
            return;
        }

        // Si no hay taxonomía seleccionada, resetea el select
        if (!taxonomy) {
            resetTermsSelect($select, acfDtrData.strings.selectTaxonomy);
            return;
        }

        console.log('[ACF DTR] Cargando términos para:', taxonomy, 'en fila', $row.data('id'));

        // Muestra estado de carga
        resetTermsSelect($select, acfDtrData.strings.loading);
        $select.prop('disabled', true);

        // Petición AJAX
        $.ajax({
            url: acfDtrData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'acf_dtr_get_terms',
                taxonomy: taxonomy,
                nonce: acfDtrData.nonce
            },
            success: function (response) {
                if (response.success && response.data.terms) {
                    console.log('[ACF DTR] ✓ Términos cargados:', response.data.count);
                    populateTermsSelect($select, response.data.terms);
                } else {
                    console.warn('[ACF DTR] No se encontraron términos');
                    resetTermsSelect($select, acfDtrData.strings.noTerms);
                }
            },
            error: function (xhr, status, error) {
                console.error('[ACF DTR] Error AJAX:', error);
                resetTermsSelect($select, acfDtrData.strings.noTerms);
            },
            complete: function () {
                $select.prop('disabled', false);
            }
        });
    }

    /**
     * Resetea el select de términos
     */
    function resetTermsSelect($select, message) {
        // Obtener el campo ACF antes de modificar
        var $field = $select.closest('.acf-field');
        var acfField = acf.getField($field.data('key'));

        // Destruir Select2 si existe
        if (acfField && acfField.$select2) {
            acfField.$select2.select2('destroy');
        }

        $select.empty();
        $select.append($('<option>', {
            value: '',
            text: message
        }));

        // Reinicializar el campo ACF
        if (acfField && typeof acfField.initialize === 'function') {
            acfField.initialize();
        }
    }

    /**
     * Puebla el select con términos
     */
    function populateTermsSelect($select, terms) {
        // Guardar valores actualmente seleccionados
        var currentValues = $select.val() || [];

        // Obtener el campo ACF
        var $field = $select.closest('.acf-field');
        var acfField = acf.getField($field.data('key'));

        // Destruir Select2 antes de modificar las opciones
        if (acfField && acfField.$select2) {
            try {
                acfField.$select2.select2('destroy');
            } catch (e) {
                console.warn('[ACF DTR] Error al destruir Select2:', e);
            }
        }

        // Limpiar y poblar el select
        $select.empty();

        if (!terms || terms.length === 0) {
            $select.append($('<option>', {
                value: '',
                text: acfDtrData.strings.noTerms
            }));
        } else {
            // Agregar las opciones
            $.each(terms, function (index, term) {
                var $option = $('<option>', {
                    value: term.value,
                    text: term.label
                });

                // Mantener selección previa si existe
                if (currentValues.indexOf(String(term.value)) !== -1) {
                    $option.prop('selected', true);
                }

                $select.append($option);
            });
        }

        // Reinicializar completamente el campo ACF
        if (acfField) {
            // Método 1: Usar la función initialize de ACF
            if (typeof acfField.initialize === 'function') {
                setTimeout(function () {
                    acfField.initialize();
                    console.log('[ACF DTR] Campo reinicializado con Select2');
                }, 50);
            }

            // Método 2: Forzar validación del campo
            if (typeof acfField.$input === 'function') {
                acfField.$input().trigger('change');
            }
        } else {
            // Fallback: trigger change directo
            $select.trigger('change');
        }
    }

    /**
     * Event: Cuando cambia la taxonomía seleccionada
     * IMPORTANTE: Solo afecta a campos dentro de un repeater
     */
    $(document).on('change', '.acf-row [data-name="taxonomy_select"] select', function (e) {
        var $this = $(this);

        // Verificar que esté dentro de un repeater
        if (!isInsideRepeater($this)) {
            return; // Ignorar campos fuera de repeaters
        }

        // Prevenir propagación para evitar que afecte otros campos
        e.stopPropagation();

        var $row = $this.closest('.acf-row');
        var $termsPickerField = $row.find('> .acf-fields > [data-name="terms_picker"]').first();

        if ($termsPickerField.length) {
            console.log('[ACF DTR] Taxonomía cambiada en repeater');
            loadTerms($this, $termsPickerField, $row);
        }
    });

    /**
     * Event: Cuando cambia el modo (Todos/Manual)
     * IMPORTANTE: Solo afecta a campos dentro de un repeater
     */
    $(document).on('change', '.acf-row [data-name="terms_mode"] input[type="radio"]', function (e) {
        var $this = $(this);

        // Verificar que esté dentro de un repeater
        if (!isInsideRepeater($this)) {
            return; // Ignorar campos fuera de repeaters
        }

        // Prevenir propagación
        e.stopPropagation();

        var $row = $this.closest('.acf-row');
        console.log('[ACF DTR] Modo de términos cambiado');
        updateTermsPickerVisibility($row);
    });

    /**
     * Event: Cuando se agrega una nueva fila al repeater
     */
    acf.addAction('append', function ($el) {
        // Verifica si es una fila de nuestro repeater (contiene taxonomy_select dentro de repeater)
        if ($el.hasClass('acf-row') && $el.find('[data-name="taxonomy_select"]').length) {
            console.log('[ACF DTR] Nueva fila agregada al repeater');
            setTimeout(function () {
                initializeRow($el);
            }, 100);
        }
    });

    /**
     * Inicialización cuando ACF esté listo
     */
    acf.addAction('ready', function () {
        console.log('[ACF DTR] ACF ready - Inicializando repeaters');

        // Encuentra todos los repeaters que contengan taxonomy_select DENTRO de un repeater
        $('.acf-row [data-name="taxonomy_select"]').each(function () {
            var $field = $(this);

            // Solo procesar si está dentro de un repeater
            if (isInsideRepeater($field)) {
                var $repeater = $field.closest('.acf-field-repeater');
                if ($repeater.length) {
                    initializeRepeater($repeater);
                }
            }
        });
    });

    /**
     * Re-inicialización cuando se carga un nuevo repeater
     */
    acf.addAction('load', function ($el) {
        // Si $el contiene un repeater con nuestros campos
        var $repeaters = $el.find('.acf-field-repeater');

        $repeaters.each(function () {
            var $repeater = $(this);

            // Verificar si contiene taxonomy_select
            if ($repeater.find('[data-name="taxonomy_select"]').length) {
                console.log('[ACF DTR] Repeater cargado dinámicamente');
                initializeRepeater($repeater);
            }
        });
    });

    /**
     * Cuando se elimina una fila
     */
    acf.addAction('remove', function ($el) {
        if ($el.hasClass('acf-row')) {
            console.log('[ACF DTR] Fila eliminada del repeater');
        }
    });

})(jQuery);
