/**
 * ARAHLOCAL — Utilitas bersama halaman Booking & Riwayat (milik Azma).
 * Dimuat SEBELUM booking.js / bookings.js. Tidak mengubah app.js.
 */
(function (window) {
  'use strict';

  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');

    if (meta && meta.getAttribute('content')) {
      return meta.getAttribute('content');
    }

    var input = document.querySelector('input[name="_token"]');

    return input ? input.value : '';
  }

  function escapeHTML(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
    });
  }

  function formatIDR(amount) {
    return 'Rp ' + (Number(amount) || 0).toLocaleString('id-ID');
  }

  function formatCountdown(totalSeconds) {
    var s = Math.max(0, Math.floor(totalSeconds));
    var m = Math.floor(s / 60);
    return String(m).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
  }

  function toast(message, type) {
    if (window.ArahLocalApp && typeof window.ArahLocalApp.showToast === 'function') {
      window.ArahLocalApp.showToast(escapeHTML(message), type);
    } else {
      window.alert(message);
    }
  }

  /**
   * fetch JSON + CSRF. SELALU mengembalikan Promise (tidak pernah melempar
   * sinkron) dan otomatis menyerah setelah 20 detik, sehingga tampilan
   * "Memuat..." tidak bisa menggantung selamanya.
   * Promise ditolak dengan Error yang memiliki .status dan .errors.
   */
  function request(method, url, body) {
    return new Promise(function (resolve, reject) {
      var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
      var timer = controller ? window.setTimeout(function () { controller.abort(); }, 20000) : null;

      var options = {
        method: method,
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrfToken()
        }
      };

      if (controller) { options.signal = controller.signal; }

      if (body !== undefined && body !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
      }

      function fail(message, status, errors) {
        var error = new Error(message);
        error.status = status || 0;
        error.errors = errors || null;
        reject(error);
      }

      fetch(url, options).then(function (res) {
        return res.text().then(function (text) {
          var data = null;
          try { data = text ? JSON.parse(text) : null; } catch (e) { data = null; }

          if (res.ok) {
            if (data === null) { return fail('Respons server tidak valid. Muat ulang halaman lalu coba lagi.', res.status); }
            return resolve(data);
          }

          var message = (data && data.message) || 'Terjadi kesalahan pada server (' + res.status + '). Silakan coba lagi.';

          if (data && data.errors) {
            var first = Object.keys(data.errors)[0];
            if (first && data.errors[first] && data.errors[first][0]) { message = data.errors[first][0]; }
          }

          if (res.status === 401) { message = 'Sesi Anda berakhir. Silakan login kembali.'; }
          if (res.status === 419) { message = 'Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.'; }
          if (res.status === 404 && !(data && data.message && data.message.indexOf('No query') === -1)) {
            message = 'Data tidak ditemukan.';
          }

          fail(message, res.status, data && data.errors);
        });
      }).catch(function (e) {
        if (e && e.name === 'AbortError') { return fail('Server terlalu lama merespons. Periksa koneksi lalu coba lagi.', 0); }
        if (e && typeof e.status === 'number') { return; } // sudah ditangani di atas
        fail('Tidak dapat terhubung ke server. Pastikan server Laravel masih berjalan.', 0);
      }).then(function () {
        if (timer) { window.clearTimeout(timer); }
      });
    });
  }

  /** Hitung mundur untuk semua elemen .js-countdown[data-seconds]. */
  function initCountdowns() {
    var nodes = document.querySelectorAll('.js-countdown[data-seconds]');
    if (!nodes.length) { return; }

    var deadline = Date.now();
    var items = Array.prototype.map.call(nodes, function (node) {
      return { node: node, end: deadline + Number(node.getAttribute('data-seconds')) * 1000 };
    });

    function tick() {
      var now = Date.now();
      var expired = false;
      items.forEach(function (item) {
        var left = (item.end - now) / 1000;
        item.node.textContent = formatCountdown(left);
        if (left <= 0) { expired = true; }
      });
      if (expired) { window.clearInterval(timer); window.location.reload(); }
    }

    var timer = window.setInterval(tick, 1000);
    tick();
  }

  document.addEventListener('DOMContentLoaded', initCountdowns);

  window.ArahBookingUtils = {
    request: request,
    escapeHTML: escapeHTML,
    formatIDR: formatIDR,
    formatCountdown: formatCountdown,
    toast: toast
  };
})(window);
