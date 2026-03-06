/**
 * Event Type Change Handler
 * Intercepta cambios de event_type y muestra modal ANTES de guardar
 */
(function ($) {
    'use strict';

    let modalShown = false;
    let userDecision = null;

    // Crear el modal en el DOM
    function createModal(occurrenceCount) {
        const modalHTML = `
            <div class="event-type-change-overlay" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.7);
                z-index: 999999;
                display: flex;
                align-items: center;
                justify-content: center;
            ">
                <div class="event-type-change-dialog" style="
                    background: white;
                    padding: 32px;
                    border-radius: 8px;
                    max-width: 600px;
                    width: 90%;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
                ">
                    <h2 style="margin: 0 0 16px 0; font-size: 22px; color: #d63638;">
                        Event Type Changed
                    </h2>
                    <p style="margin: 0 0 16px 0;">
                        You are changing this event from <strong>Recurring</strong> to another type.
                    </p>
                    <div style="background: #f0f0f1; padding: 12px 16px; border-radius: 4px; margin-bottom: 24px; font-weight: 600;">
                        This event has ${occurrenceCount} occurrence${occurrenceCount > 1 ? 's' : ''}.
                    </div>
                    <p style="margin: 0 0 16px 0;"><strong>What should we do with the existing occurrences?</strong></p>

                    <div style="display: grid; gap: 12px; margin-bottom: 24px;">
                        <label style="border: 2px solid #dcdcde; padding: 16px; border-radius: 6px; cursor: pointer; display: flex; align-items: start;">
                            <input type="radio" name="event_type_change_action" value="delete_all" style="margin: 2px 12px 0 0; cursor: pointer;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: 4px;">Delete all occurrences</div>
                                <div style="font-size: 13px; color: #646970;">${occurrenceCount} occurrence${occurrenceCount > 1 ? 's' : ''} will be permanently deleted.</div>
                            </div>
                        </label>

                        <label style="border: 2px solid #dcdcde; padding: 16px; border-radius: 6px; cursor: pointer; display: flex; align-items: start;">
                            <input type="radio" name="event_type_change_action" value="keep_independent" style="margin: 2px 12px 0 0; cursor: pointer;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: 4px;">Keep them as independent events</div>
                                <div style="font-size: 13px; color: #646970;">${occurrenceCount} occurrence${occurrenceCount > 1 ? 's' : ''} will be unlinked and become independent events.</div>
                            </div>
                        </label>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="button-secondary event-type-cancel" style="padding: 8px 24px; border-radius: 4px; border: 1px solid #2c3338; cursor: pointer; font-size: 14px; background: white; color: #2c3338;">
                            Cancel
                        </button>
                        <button type="button" class="button-primary event-type-confirm" disabled style="padding: 8px 24px; border-radius: 4px; border: none; cursor: pointer; font-size: 14px; background: #2271b1; color: white;">
                            Confirm Update
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('body').append(modalHTML);

        // Habilitar botón cuando se selecciona una opción
        $('input[name="event_type_change_action"]').on('change', function () {
            $('.event-type-confirm').prop('disabled', false);
        });

        // Manejar cancelación
        $('.event-type-cancel').on('click', function () {
            // Revertir el valor del select
            $('.acf-field[data-name="event_type"] select').val(eventTypeChangeData.currentType).trigger('change');
            $('.event-type-change-overlay').remove();
            modalShown = false;
            userDecision = null;
        });

        // Manejar confirmación
        $('.event-type-confirm').on('click', function () {
            const action = $('input[name="event_type_change_action"]:checked').val();
            userDecision = action;

            // Procesar acción via AJAX
            $('.event-type-confirm').prop('disabled', true).text('Processing...');

            const ajaxAction = action === 'delete_all' ? 'delete_all_occurrences' : 'keep_occurrences_independent';

            $.ajax({
                url: eventTypeChangeData.ajaxUrl,
                method: 'POST',
                data: {
                    action: ajaxAction,
                    post_id: eventTypeChangeData.postId,
                    nonce: eventTypeChangeData.nonce
                },
                success: function (response) {
                    if (response.success) {
                        $('.event-type-change-overlay').remove();
                        modalShown = false;
                        // Permitir que se guarde el post
                        $('#publish, #save-post').trigger('click');
                    } else {
                        alert('Error: ' + (response.data || 'Unknown error'));
                        $('.event-type-change-overlay').remove();
                        modalShown = false;
                        userDecision = null;
                    }
                },
                error: function () {
                    alert('Error processing request');
                    $('.event-type-change-overlay').remove();
                    modalShown = false;
                    userDecision = null;
                }
            });
        });
    }    // Interceptar el guardado del post
    $(document).ready(function () {
        if (typeof eventTypeChangeData === 'undefined') {
            return;
        }

        // Si el tipo actual NO es recurrent, no hacer nada
        if (eventTypeChangeData.currentType !== 'recurrent') {
            return;
        }

        // Si no hay occurrences, no hacer nada
        if (eventTypeChangeData.occurrenceCount === 0) {
            return;
        }

        // Interceptar el guardado del post
        $('#publish, #save-post').on('click', function (e) {
            const currentSelectValue = $('.acf-field[data-name="event_type"] select').val();

            // Si está intentando guardar un cambio de recurrent a otro tipo
            if (eventTypeChangeData.currentType === 'recurrent' && currentSelectValue !== 'recurrent' && !userDecision) {
                e.preventDefault();
                e.stopImmediatePropagation();

                if (!modalShown) {
                    modalShown = true;
                    createModal(eventTypeChangeData.occurrenceCount);
                }

                return false;
            }
        });

        // También interceptar el submit del form
        $('#post').on('submit', function (e) {
            const currentSelectValue = $('.acf-field[data-name="event_type"] select').val();

            if (eventTypeChangeData.currentType === 'recurrent' && currentSelectValue !== 'recurrent' && !userDecision) {
                e.preventDefault();
                e.stopImmediatePropagation();

                if (!modalShown) {
                    modalShown = true;
                    createModal(eventTypeChangeData.occurrenceCount);
                }

                return false;
            }
        });
    });

})(jQuery);
