/**
 * ARAHLOCAL — Server Notification Controller
 *
 * Mengambil dan mengelola notifikasi dari database Laravel.
 */

(function () {
    'use strict';

    /**
     * Jalankan setelah elemen HTML selesai dimuat.
     */
    function initNotifications() {

        const notificationList = document.getElementById(
            'alServerNotifList'
        );

        const notificationCount = document.getElementById(
            'alServerNotifCount'
        );

        const notificationDot = document.getElementById(
            'alServerNotifDot'
        );

        const markAllButton = document.getElementById(
            'alMarkServerNotifReadBtn'
        );

        if (!notificationList) {
            console.error(
                'Elemen alServerNotifList tidak ditemukan.'
            );
            return;
        }

        if (!notificationCount) {
            console.error(
                'Elemen alServerNotifCount tidak ditemukan.'
            );
        }

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content') || '';

        /**
         * Mengamankan teks sebelum dimasukkan ke HTML.
         */
        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, function (char) {

                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[char];

            });

        }

        /**
         * Memperbarui jumlah notifikasi belum dibaca.
         */
        function updateUnreadCount(count) {

            const total = Number(count) || 0;

            if (notificationCount) {
                notificationCount.textContent = total;
            }

            if (notificationDot) {
                notificationDot.style.display = total > 0
                    ? 'block'
                    : 'none';
            }

            console.log(
                'Jumlah notifikasi belum dibaca:',
                total
            );

        }

        /**
         * Menampilkan daftar notifikasi.
         */
        function renderNotifications(notifications) {

            if (!Array.isArray(notifications) || notifications.length === 0) {

                notificationList.innerHTML = `
                    <div class="p-3 text-center text-al-muted small">
                        Tidak ada notifikasi.
                    </div>
                `;

                return;
            }

            notificationList.innerHTML = notifications.map(function (item) {

                const title = escapeHTML(item.title);
                const message = escapeHTML(item.message);
                const createdAt = escapeHTML(item.created_at);
                const id = Number(item.id);

                const readClass = item.is_read
                    ? 'bg-white'
                    : 'bg-al-sage-soft';

                const safeActionURL =
                    typeof item.action_url === 'string' &&
                    item.action_url.startsWith('/') &&
                    !item.action_url.startsWith('//')
                        ? escapeHTML(item.action_url)
                        : null;

                const titleHTML = safeActionURL
                    ? `<a href="${safeActionURL}" class="text-decoration-none text-al-primary">${title}</a>`
                    : title;

                return `
                    <div class="p-3 border-bottom ${readClass}">

                        <div class="d-flex justify-content-between align-items-start gap-2">

                            <strong class="small text-al-primary">
                                ${titleHTML}
                            </strong>

                            <span class="text-al-muted" style="font-size:11px;">
                                ${createdAt}
                            </span>

                        </div>

                        <div class="small text-al-muted mt-1">
                            ${message}
                        </div>

                        ${!item.is_read ? `
                            <button
                                type="button"
                                class="btn btn-link btn-sm p-0 mt-2"
                                data-server-notification-read="${id}"
                            >
                                Tandai sudah dibaca
                            </button>
                        ` : ''}

                    </div>
                `;

            }).join('');

        }

        /**
         * Mengambil notifikasi dari Laravel.
         */
        async function loadNotifications() {

            try {

                const response = await fetch('/notifications', {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    credentials: 'same-origin'

                });

                if (!response.ok) {
                    throw new Error(
                        'Gagal mengambil notifikasi. HTTP ' + response.status
                    );
                }

                const data = await response.json();

                console.log('Data notifikasi:', data);

                updateUnreadCount(data.unread_count);

                renderNotifications(data.notifications || []);

            } catch (error) {

                console.error(
                    'Error memuat notifikasi:',
                    error
                );

                notificationList.innerHTML = `
                    <div class="p-3 text-danger small">
                        Notifikasi gagal dimuat.
                    </div>
                `;

            }

        }

        /**
         * Mengirim request perubahan status notifikasi.
         */
        async function sendNotificationUpdate(url) {

            const response = await fetch(url, {

                method: 'PATCH',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },

                credentials: 'same-origin'

            });

            if (!response.ok) {
                throw new Error(
                    'Gagal memperbarui notifikasi. HTTP ' + response.status
                );
            }

            return response.json();

        }

        /**
         * Tandai semua notifikasi sudah dibaca.
         */
        if (markAllButton) {

            markAllButton.addEventListener('click', async function (event) {

                event.preventDefault();

                try {

                    await sendNotificationUpdate(
                        '/notifications/read-all'
                    );

                    await loadNotifications();

                } catch (error) {

                    console.error(error);

                    alert('Notifikasi gagal diperbarui.');

                }

            });

        }

        /**
         * Tandai satu notifikasi sudah dibaca.
         */
        notificationList.addEventListener('click', async function (event) {

            const button = event.target.closest(
                '[data-server-notification-read]'
            );

            if (!button) {
                return;
            }

            const id = button.getAttribute(
                'data-server-notification-read'
            );

            try {

                await sendNotificationUpdate(
                    `/notifications/${id}/read`
                );

                await loadNotifications();

            } catch (error) {

                console.error(error);

                alert('Notifikasi gagal diperbarui.');

            }

        });

        /**
         * Muat notifikasi saat inisialisasi.
         */
        loadNotifications();

    }

    /**
     * Pastikan DOM sudah siap sebelum mengambil elemen navbar.
     */
    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initNotifications
        );

    } else {

        initNotifications();

    }

})();