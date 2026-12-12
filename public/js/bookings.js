/**
 * ARAHLOCAL — Riwayat & Detail Booking: pembatalan dengan pratinjau refund (milik Azma)
 * Daftar dirender server (Blade); file ini hanya menangani modal pembatalan.
 */
(function (window, $) {
  'use strict';

  var U = window.ArahBookingUtils;
  var modalEl = document.getElementById('bkCancelModal');

  if (!U || !modalEl) { return; }

  var activeCode = null;

  function modal() { return window.bootstrap.Modal.getOrCreateInstance(modalEl); }

  function showError(message) {
    var $el = $('#bkCancelError');
    if (!message) { $el.addClass('d-none').text(''); return; }
    $el.removeClass('d-none').text(message);
  }

  $(document).on('click', '.js-bk-cancel', function () {
    activeCode = $(this).attr('data-code');

    $('#bkCancelCode').text(activeCode);
    $('#bkCancelReason').val('');
    $('#bkConfirmCancelBtn').prop('disabled', true);
    $('#bkCancelPolicyBox').html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memeriksa kebijakan refund...');
    showError('');
    modal().show();

    U.request('GET', '/booking-api/bookings/' + encodeURIComponent(activeCode) + '/cancel-preview')
      .then(function (p) {
        var html = '<div class="fw-semibold mb-1">' + U.escapeHTML(p.label) + '</div>';
        if (p.paid) {
          html += '<div>Dana yang dikembalikan: <strong>' + U.formatIDR(p.amount) + '</strong> (' + p.percent + '% dari total)</div>';
        }
        $('#bkCancelPolicyBox').html(html);
        $('#bkConfirmCancelBtn').prop('disabled', false);
      })
      .catch(function (e) {
        $('#bkCancelPolicyBox').text('Tidak dapat memuat kebijakan refund.');
        showError(e.message);
      });
  });

  $('#bkConfirmCancelBtn').on('click', function () {
    if (!activeCode) { return; }

    var $btn = $(this).prop('disabled', true);
    showError('');

    U.request('POST', '/booking-api/bookings/' + encodeURIComponent(activeCode) + '/cancel', {
      reason: $.trim($('#bkCancelReason').val())
    })
      .then(function () {
        modal().hide();
        U.toast('Booking dibatalkan. Memperbarui halaman...', 'warning');
        window.setTimeout(function () { window.location.reload(); }, 900);
      })
      .catch(function (e) {
        showError(e.message);
        $btn.prop('disabled', false);
      });
  });

})(window, window.jQuery);
