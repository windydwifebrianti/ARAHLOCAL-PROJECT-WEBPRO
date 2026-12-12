/**
 * ARAHLOCAL - Profile Page
 * Data profil dikelola oleh Laravel, bukan mock-data.js.
 */
(function (window, $) {
    'use strict';

    $(function () {

        // Navigasi tab profil
        $('.js-profile-tab').on('click', function () {
            const tab = $(this).data('tab');

            $('.js-profile-tab').removeClass('active');
            $(this).addClass('active');

            $('.js-profile-pane').addClass('d-none');

            if (tab === 'personal') {
                $('#upPanePersonal').removeClass('d-none');
            }

            if (tab === 'bookings') {
                $('#upPaneBookings').removeClass('d-none');
            }

            if (tab === 'security') {
                $('#upPaneSecurity').removeClass('d-none');
            }
        });

        // Tombol Edit Profil
        $('#upQuickEditBtn').on('click', function () {
            $('.js-profile-tab[data-tab="personal"]').trigger('click');
            $('#upInputName').trigger('focus');
        });

    });

})(window, window.jQuery);