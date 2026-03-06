/**
 * ACF Taxonomy Repeater Fix
 * 
 * Solución DEFINITIVA para campos de taxonomía dentro de repeaters de ACF
 * 
 * Problemas que soluciona:
 * 1. Los valores no se guardan en múltiples rows del repeater
 * 2. "Select All" no funciona en campos de taxonomía
 * 3. Select2 no se reinicializa correctamente
 * 
 * @version 2.0
 */

(function ($) {
    'use strict';

    if (typeof acf === 'undefined') {
        console.error('[ACF Tax Fix] ACF no está disponible');
        return;
    }

    console.log('[ACF Tax Fix] ✓ Script cargado');

    /**
     * Verifica si un elemento está dentro de un repeater
     */
    function isInRepeater($element) {
        return $element.closest('.acf-row').length > 0;
    }

    /**
     * Obtiene el campo ACF de un elemento
     */
    function getAcfField($element) {
        var $field = $element.closest('.acf-field');
        if ($field.length && $field.data('key')) {
            return acf.getField($field.data('key'));
        }
        return null;
    }

    /**
     * Reinicializa Select2 en un campo
     */
    function reinitializeSelect2(acfField) {
        if (!acfField) return;

        // Destruir Select2 existente
        if (acfField.$select2) {
            try {
                acfField.$select2.select2('destroy');
            } catch (e) {
                console.warn('[ACF Tax Repeater Fix] Error destruyendo Select2:', e);
            }
        }

        // Reinicializar
        if (typeof acfField.initialize === 'function') {
            setTimeout(function () {
                acfField.initialize();
            }, 100);
        }
    }

    /**
     * Hook: Después de que ACF inicializa un campo
     * IMPORTANTE: SOLO afecta campos dentro de repeaters
     */
    acf.addAction('new_field', function (field) {
        // Verificación 1: Debe ser campo de taxonomía
        if (field.get('type') !== 'taxonomy') {
            return;
        }

        // Verificación 2: DEBE estar dentro de un repeater
        var $field = field.$el;
        if (!isInRepeater($field)) {
            console.log('[ACF Tax Fix] Campo de taxonomía FUERA de repeater - ignorado:', field.get('name'));
            return;
        }

        console.log('[ACF Tax Fix] ✓ Campo de taxonomía DENTRO de repeater:', field.get('name'));

        // Asegurar que Select2 funcione correctamente
        setTimeout(function () {
            reinitializeSelect2(field);
        }, 200);
    });

    /**
     * Hook: Cuando se agrega una fila al repeater
     */
    acf.addAction('append', function ($el) {
        if (!$el.hasClass('acf-row')) {
            return;
        }

        console.log('[ACF Tax Repeater Fix] Nueva fila agregada al repeater');

        // Buscar campos de taxonomía en la nueva fila
        $el.find('.acf-field[data-type="taxonomy"]').each(function () {
            var $field = $(this);
            var field = acf.getField($field.data('key'));

            if (field) {
                setTimeout(function () {
                    reinitializeSelect2(field);
                }, 300);
            }
        });
    });

    /**
     * Hook: Cuando ACF está completamente listo
     * IMPORTANTE: SOLO inicializa campos dentro de repeaters
     */
    acf.addAction('ready', function () {
        console.log('[ACF Tax Fix] ACF ready - buscando campos en repeaters...');

        var countInRepeater = 0;
        var countOutsideRepeater = 0;

        // Inicializar SOLO los campos de taxonomía dentro de repeaters
        $('.acf-field[data-type="taxonomy"]').each(function () {
            var $field = $(this);

            // Verificar si está dentro de un repeater
            if (isInRepeater($field)) {
                countInRepeater++;
                var field = acf.getField($field.data('key'));

                if (field) {
                    // Asegurar que Select2 funcione
                    setTimeout(function () {
                        reinitializeSelect2(field);
                    }, 100);
                }
            } else {
                countOutsideRepeater++;
                console.log('[ACF Tax Fix] Campo fuera de repeater - ignorado');
            }
        });

        console.log('[ACF Tax Fix] Inicializados:', countInRepeater, 'en repeater |', countOutsideRepeater, 'fuera (ignorados)');
    });

    /**
     * Hook: Antes de guardar el post - CRÍTICO para que se guarden los valores
     * IMPORTANTE: SOLO sincroniza campos dentro de repeaters
     */
    acf.addAction('validation_begin', function () {
        console.log('[ACF Tax Fix] 💾 Guardando - sincronizando valores en repeaters...');

        var syncedCount = 0;
        var skippedCount = 0;

        // Asegurar que SOLO los valores de Select2 EN REPEATERS estén sincronizados
        $('.acf-field[data-type="taxonomy"] select').each(function () {
            var $select = $(this);

            // Verificar que esté dentro de un repeater
            if (!isInRepeater($select)) {
                skippedCount++;
                return; // Saltar campos fuera de repeaters
            }

            var field = getAcfField($select);

            if (field && field.$select2) {
                try {
                    // Obtener valores de Select2
                    var val = field.$select2.val();

                    if (val && val.length > 0) {
                        // Forzar sincronización con el select nativo
                        $select.val(val);
                        $select.find('option').prop('selected', false);

                        $.each(val, function (i, v) {
                            $select.find('option[value="' + v + '"]').prop('selected', true);
                        });

                        syncedCount++;
                        console.log('[ACF Tax Fix] ✓ Sincronizado (repeater):', field.get('name'), '=', val);
                    }
                } catch (e) {
                    console.error('[ACF Tax Fix] ✗ Error sincronizando:', e);
                }
            }
        });

        console.log('[ACF Tax Fix] Sincronizados:', syncedCount, 'en repeater |', skippedCount, 'fuera (ignorados)');
    });

    /**
     * Hook adicional: Al hacer submit del formulario
     * IMPORTANTE: SOLO afecta campos dentro de repeaters
     */
    $('#post').on('submit', function () {
        console.log('[ACF Tax Fix] 📤 Formulario enviándose...');

        // Última verificación antes del submit - SOLO para campos en repeaters
        $('.acf-field[data-type="taxonomy"] select').each(function () {
            var $select = $(this);

            // Verificar que esté dentro de un repeater
            if (!isInRepeater($select)) {
                return; // Saltar campos fuera de repeaters
            }

            var field = getAcfField($select);

            if (field && field.$select2) {
                var val = field.$select2.val();
                if (val) {
                    $select.val(val).trigger('change');
                    console.log('[ACF Tax Fix] Último sync (repeater):', field.get('name'));
                }
            }
        });
    });

    /**
     * Fix para "Select All" en campos de taxonomía con checkboxes
     * SOLO dentro de repeaters
     */
    $(document).on('change', '.acf-row .acf-field[data-type="taxonomy"] .select-all', function (e) {
        var $checkbox = $(this);

        // Verificar que esté dentro de un repeater
        if (!isInRepeater($checkbox)) {
            return; // Ignorar si no está en repeater
        }

        // Prevenir propagación
        e.stopPropagation();

        var $field = $checkbox.closest('.acf-field');
        var isChecked = $checkbox.is(':checked');

        console.log('[ACF Tax Fix] Select All en repeater:', isChecked ? 'seleccionar todo' : 'deseleccionar todo');

        // Seleccionar o deseleccionar todos los checkboxes
        $field.find('input[type="checkbox"]').not('.select-all').prop('checked', isChecked).trigger('change');
    });

    /**
     * Fix para campos con Select2: forzar actualización al cambiar selección
     * SOLO dentro de repeaters
     */
    $(document).on('select2:selecting select2:unselecting', '.acf-row .acf-field[data-type="taxonomy"] select', function (e) {
        var $select = $(this);

        // Verificar que esté dentro de un repeater
        if (!isInRepeater($select)) {
            return; // Ignorar si no está en repeater
        }

        console.log('[ACF Tax Fix] Select2 cambiando en repeater...', e.type);
    });

    $(document).on('select2:select select2:unselect', '.acf-row .acf-field[data-type="taxonomy"] select', function (e) {
        var $select = $(this);

        // Verificar que esté dentro de un repeater
        if (!isInRepeater($select)) {
            return; // Ignorar si no está en repeater
        }

        console.log('[ACF Tax Fix] Select2 cambió en repeater');

        setTimeout(function () {
            var val = $select.val();
            $select.trigger('change');
            console.log('[ACF Tax Fix] Valor actual en repeater:', val);
        }, 50);
    });

    /**
     * Eventos de repeater
     */
    $(document).on('click', '.acf-repeater .acf-button[data-event="add-row"]', function () {
        console.log('[ACF Tax Fix] ➕ Agregando fila...');
    });

    $(document).on('click', '.acf-repeater .acf-button[data-event="duplicate-row"]', function () {
        console.log('[ACF Tax Fix]  Duplicando fila...');
    });

    $(document).on('click', '.acf-repeater .acf-icon[data-event="remove-row"]', function () {
        console.log('[ACF Tax Fix] 🗑 Eliminando fila...');
    });

    /**
     * Debug: Mostrar valores al hacer click en Update
     * IMPORTANTE: SOLO muestra campos dentro de repeaters
     */
    $(document).on('click', '#publish, #save-post', function () {
        console.log('[ACF Tax Fix]  Debug - Valores en repeaters:');

        var inRepeater = [];
        var outsideRepeater = [];

        $('.acf-field[data-type="taxonomy"]').each(function () {
            var $field = $(this);
            var field = getAcfField($field);
            var $select = $field.find('select');

            var fieldData = {
                name: field ? field.get('name') : 'unknown',
                domValue: $select.val(),
                select2Value: field && field.$select2 ? field.$select2.val() : 'no-select2'
            };

            if (isInRepeater($field)) {
                inRepeater.push(fieldData);
            } else {
                outsideRepeater.push(fieldData);
            }
        });

        console.log('   Campos EN repeater (' + inRepeater.length + '):', inRepeater);
        console.log('  🚫 Campos FUERA de repeater (' + outsideRepeater.length + ') [NO TOCADOS]:', outsideRepeater);
    });

})(jQuery);
