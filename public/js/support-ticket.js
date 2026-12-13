
/**
 * ARAHLOCAL — Support Ticket Modal Controller
 *
 * Membuka kembali modal jika:
 * - Pengiriman laporan berhasil.
 * - Terdapat kesalahan validasi.
 */

(function () {

    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        const modalElement = document.getElementById(
            'alSupportModal'
        );

        if (!modalElement) {
            return;
        }

        const successMessage = document.getElementById(
            'alSupportSuccess'
        );

        const errorMessage = document.getElementById(
            'alSupportErrors'
        );

        // Buka modal jika terdapat feedback dari Laravel.
        if (successMessage || errorMessage) {

            if (window.bootstrap) {

                const modal = window.bootstrap.Modal.getOrCreateInstance(
                    modalElement
                );

                modal.show();

            }

        }

    });

})();
