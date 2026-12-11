
/**
 * ARAHLOCAL — Traveler Profile Controller
 *
 * Mengelola:
 * - Tab informasi pribadi
 * - Tab riwayat booking
 * - Tab keamanan akun
 * - Penghitung karakter bio
 *
 * Data profil sekarang berasal dari Laravel Blade,
 * bukan localStorage.
 */

(function (window, $) {

    'use strict';

    $(function () {

        const profileRoot = document.getElementById('profileRoot');

        if (!profileRoot) {
            return;
        }

        /**
         * Mengaktifkan tab profil.
         */
        function activateTab(tabName) {

            const allowedTabs = [
                'personal',
                'bookings',
                'security'
            ];

            if (!allowedTabs.includes(tabName)) {
                tabName = 'personal';
            }

            $('.js-profile-tab').removeClass('active');

            $('.js-profile-tab[data-tab="' + tabName + '"]')
                .addClass('active');

            $('.js-profile-pane').addClass('d-none');

            if (tabName === 'personal') {
                $('#upPanePersonal').removeClass('d-none');
            }

            if (tabName === 'bookings') {
                $('#upPaneBookings').removeClass('d-none');
            }

            if (tabName === 'security') {
                $('#upPaneSecurity').removeClass('d-none');
            }
        }

        /**
         * Mengaktifkan tab berdasarkan data awal.
         */
        const initialTab = profileRoot.dataset.initialTab || 'personal';

        activateTab(initialTab);

        /**
         * Event klik tab.
         */
        $('.js-profile-tab').on('click', function () {

            const tabName = $(this).attr('data-tab');

            activateTab(tabName);

        });

        /**
         * Tombol Edit Profil.
         */
        $('#upQuickEditBtn').on('click', function () {

            activateTab('personal');

            $('#upInputName').trigger('focus');

        });

        /**
         * Penghitung karakter bio.
         */
        function updateBioCounter() {

            const bio = $('#upInputBio').val() || '';

            $('#upBioCount').text(bio.length);

        }

        $('#upInputBio').on('input', updateBioCounter);

        updateBioCounter();

        /**
         * Tombol Batal.
         *
         * Halaman dimuat ulang agar nilai kembali
         * ke data terakhir yang tersimpan di database.
         */
        $('#upCancelPersonalBtn').on('click', function () {

            window.location.reload();

        });

        /**
         * Form profil, password, dan hapus akun
         * dikirim langsung ke Laravel.
         *
         * Tidak menggunakan preventDefault()
         * dan tidak menyimpan data ke localStorage.
         */

    });

})(window, window.jQuery);
