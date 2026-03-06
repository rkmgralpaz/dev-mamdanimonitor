/**
 * ACF Taxonomy Simple - Solo actualiza términos cuando cambia taxonomía
 * IMPORTANTE: Solo maneja campos FUERA de repeaters
 */
(function ($) {
    'use strict';

    if (typeof acf === 'undefined' || typeof acfTaxData === 'undefined') {
        console.warn('[ACF TAX] ACF o acfTaxData no disponible');
        return;
    }

    console.log('[ACF TAX] Script cargado correctamente');

    /**
     * Verifica si un campo está dentro de un repeater
     */
    function isInsideRepeater($element) {
        return $element.closest('.acf-row').length > 0;
    }

    // Cuando cambia la taxonomía, actualizar términos via AJAX
    // SOLO para campos FUERA de repeaters
    $(document).on('change', '[data-name$="_tax_select"] select', function (e) {
        var $taxonomySelect = $(this);

        // IMPORTANTE: Ignorar si está dentro de un repeater
        if (isInsideRepeater($taxonomySelect)) {
            console.log('[ACF TAX] Campo dentro de repeater - ignorado');
            return;
        }

        // Prevenir propagación
        e.stopPropagation();

        var taxonomy = $taxonomySelect.val();
        var $container = $taxonomySelect.closest('.acf-field-group, .acf-fields').first();

        // Buscar el campo de términos en el mismo contenedor
        var $termsField = $container.find('[data-name$="_selected_terms"]').first();

        if (!$termsField.length) {
            console.warn('[ACF TAX] No se encontró el campo de términos');
            return;
        }

        var $termsSelect = $termsField.find('select').first();

        console.log('[ACF TAX] Taxonomía cambiada:', taxonomy);

        // Validar duplicados (solo entre campos del mismo nivel, no en repeaters)
        if (taxonomy) {
            var $parentContainer = $taxonomySelect.closest('.acf-fields').first();
            var isDuplicate = false;

            // Buscar solo hermanos en el mismo nivel
            $parentContainer.find('[data-name$="_tax_select"] select').not($taxonomySelect).each(function () {
                var $otherSelect = $(this);

                // Solo comparar si NO está en un repeater
                if (!isInsideRepeater($otherSelect) && $otherSelect.val() === taxonomy) {
                    isDuplicate = true;
                    var taxLabel = $otherSelect.find('option:selected').text();
                    alert(' La taxonomía "' + taxLabel + '" ya está agregada en otro filtro.');
                    $taxonomySelect.val('').trigger('change');
                    return false;
                }
            });

            if (isDuplicate) {
                return;
            }
        }

        // Limpiar select y mostrar cargando
        $termsSelect.empty().append($('<option>', {
            value: '',
            text: taxonomy ? 'Cargando términos...' : '— Selecciona taxonomía primero —'
        }));

        if (!taxonomy) {
            return;
        }

        // Cargar términos via AJAX
        $.ajax({
            url: acfTaxData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'acf_get_taxonomy_terms',
                taxonomy: taxonomy,
                nonce: acfTaxData.nonce
            },
            success: function (response) {
                $termsSelect.empty();

                if (response.success && response.data.terms && response.data.terms.length > 0) {
                    $.each(response.data.terms, function (i, term) {
                        $termsSelect.append($('<option>', {
                            value: term.value,
                            text: term.label
                        }));
                    });

                    // Reinicializar Select2
                    var acfField = acf.getField($termsField.data('key'));
                    if (acfField && acfField.$select2) {
                        acfField.$select2.select2('destroy');
                        acfField.initialize();
                    }

                    console.log('[ACF TAX] ✓ Cargados', response.data.terms.length, 'términos para', taxonomy);
                } else {
                    $termsSelect.append($('<option>', {
                        value: '',
                        text: 'No hay términos disponibles'
                    }));
                }
            },
            error: function () {
                $termsSelect.empty().append($('<option>', {
                    value: '',
                    text: 'Error al cargar términos'
                }));
            }
        });
    });

})(jQuery);
