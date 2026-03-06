/**
 * ACF Event Recurrence Validator
 * Validates that recurring events don't exceed max occurrences
 */
(function ($) {
    'use strict';

    const MAX_OCCURRENCES = (typeof eventRecurrenceConfig !== 'undefined' && eventRecurrenceConfig.maxOccurrences) ? eventRecurrenceConfig.maxOccurrences : 10;

    function calculateOccurrences() {
        let eventType = null;

        eventType = $('input[name="acf[field_68ee72fc33617]"]:checked').val();
        if (!eventType) {
            eventType = $('input[data-key="field_68ee72fc33617"]:checked').val();
        }
        if (!eventType) {
            eventType = $('.acf-field[data-key="field_68ee72fc33617"] input:checked').val();
        }
        if (!eventType && typeof acf !== 'undefined') {
            let field = acf.getField('field_68ee72fc33617');
            if (field) {
                eventType = field.val();
            }
        }

        if (eventType !== 'recurrent') {
            return 0;
        }

        let startDate = $('.acf-field[data-name="start_date"] input').val();
        let endDate = $('.acf-field[data-name="end_date"] input').val();
        let recurrenceType = $('.acf-field[data-name="recurrence_type"] select').val();

        if (!startDate || !endDate || !recurrenceType) {
            return 0;
        }

        let start, end;
        if (startDate.match(/^\d{8}$/)) {
            start = new Date(startDate.replace(/(\d{4})(\d{2})(\d{2})/, '$1-$2-$3'));
        } else {
            start = new Date(startDate);
        }

        if (endDate.match(/^\d{8}$/)) {
            end = new Date(endDate.replace(/(\d{4})(\d{2})(\d{2})/, '$1-$2-$3'));
        } else {
            end = new Date(endDate);
        }

        let count = 0;

        switch (recurrenceType) {
            case 'daily':
                count = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
                break;

            case 'weekly':
            case 'bi_weekly':
                // Get selected days and build lookup object
                let selectedDaysMap = {};
                $('.acf-field[data-name*="day"] input:checked').each(function () {
                    let dayName = $(this).closest('.acf-field').data('name');
                    // Map day names to JavaScript day numbers (0 = Sunday, 1 = Monday, etc.)
                    const dayMap = {
                        'sunday': 0,
                        'monday': 1,
                        'tuesday': 2,
                        'wednesday': 3,
                        'thursday': 4,
                        'friday': 5,
                        'saturday': 6
                    };
                    if (dayMap.hasOwnProperty(dayName)) {
                        selectedDaysMap[dayMap[dayName]] = true;
                    }
                });

                // Count occurrences day by day
                let currentDate = new Date(start);

                while (currentDate <= end) {
                    let dayOfWeek = currentDate.getDay();
                    if (selectedDaysMap[dayOfWeek]) {
                        count++;
                    }
                    currentDate.setDate(currentDate.getDate() + 1);
                }
                break;

            case 'monthly':
                count = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth()) + 1;
                break;

            case 'flexible':
                let intervalNumber = parseInt($('.acf-field[data-name="interval_number"] input').val()) || 1;
                let intervalUnit = $('.acf-field[data-name="interval_unit"] select').val() || 'days';

                let current = new Date(start);
                while (current <= end) {
                    count++;
                    switch (intervalUnit) {
                        case 'days':
                            current.setDate(current.getDate() + intervalNumber);
                            break;
                        case 'weeks':
                            current.setDate(current.getDate() + (intervalNumber * 7));
                            break;
                        case 'months':
                            current.setMonth(current.getMonth() + intervalNumber);
                            break;
                    }
                }
                break;
        }

        return count;
    }

    $(document).ready(function () {
        $(document).on('click', '#publish', function (e) {
            const count = calculateOccurrences();

            if (count > MAX_OCCURRENCES) {
                e.preventDefault();
                e.stopImmediatePropagation();
                alert('This date range will generate ' + count + ' recurring events.\n\nMaximum allowed is ' + MAX_OCCURRENCES + '.\n\nPlease adjust the date range or recurrence type.');
                return false;
            }
        });

        $('#post').on('submit.recurrence-validator', function (e) {
            const count = calculateOccurrences();

            if (count > MAX_OCCURRENCES) {
                e.preventDefault();
                e.stopImmediatePropagation();
                alert('This date range will generate ' + count + ' recurring events.\n\nMaximum allowed is ' + MAX_OCCURRENCES + '.\n\nPlease adjust the date range or recurrence type.');
                return false;
            }
        });
    });

})(jQuery);
