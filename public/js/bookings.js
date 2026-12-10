/**
 * ARAHLOCAL — Booking History Interactive Controller (Filter, Detail, Cancel, Review)
 */
(function (window, $) {
  'use strict';

  let currentFilter = 'all';
  let activeCancelId = null;
  let activeReviewBookingId = null;

  function renderBookings() {
    const state = window.ArahLocalData.loadState();
    const app = window.ArahLocalApp;
    const i18n = window.ArahLocalI18n;

    const list = state.bookings.filter(function (b) {
      return currentFilter === 'all' || b.status === currentFilter;
    });

    if (!list.length) {
      $('#alBookingsContainer').html(
        '<div class="al-empty-state">' +
          '<div class="al-kpi-icon mx-auto mb-3"><i class="bi bi-calendar-x"></i></div>' +
          '<h5 class="text-al-primary mb-2">Belum ada riwayat booking pada kategori ini</h5>' +
          '<p class="small text-al-muted mb-3">Mulai eksplorasi pemandu lokal terverifikasi untuk merencanakan perjalanan Anda.</p>' +
          '<a href="/guides" class="btn btn-al-primary btn-sm">' + i18n.t('nav.find_guide') + '</a>' +
        '</div>'
      );
      return;
    }

    const html = list.map(function (b) {
      const canCancel = b.status === 'pending' || b.status === 'confirmed';
      const canReview = b.status === 'completed' && !b.reviewed;
      return (
        '<div class="al-card p-4">' +
          '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom border-al">' +
            '<div class="d-flex flex-wrap align-items-center gap-2">' +
              app.statusBadgeHTML(b.status) +
              '<span class="al-badge al-badge-cream">' + b.id + '</span>' +
              '<span class="small text-al-muted"><i class="bi bi-credit-card me-1"></i>' + app.paymentLabel(b.paymentStatus) + '</span>' +
            '</div>' +
            '<div class="fw-bold text-al-primary fs-5">' + app.formatIDR(b.total) + '</div>' +
          '</div>' +
          '<div class="row align-items-center g-3">' +
            '<div class="col-lg-7 d-flex align-items-center gap-3">' +
              '<img src="' + b.guidePhoto + '" alt="' + b.guideName + '" class="rounded-3 flex-shrink-0" style="width:72px;height:72px;object-fit:cover;">' +
              '<div>' +
                '<h5 class="fs-6 mb-1 text-al-primary"><a href="/guides/' + b.guideId + '" class="text-decoration-none">' + b.guideName + '</a></h5>' +
                '<div class="small text-al-muted"><i class="bi bi-geo-alt me-1 text-al-secondary"></i>' + b.destination + '</div>' +
                '<div class="small text-al-muted mt-1"><i class="bi bi-calendar-event me-1"></i>' + b.date + ' • ' + b.timeSlot + ' • ' + b.durationHours + ' ' + i18n.t('common.hours') + ' • ' + b.guests + ' ' + i18n.t('common.guests') + '</div>' +
              '</div>' +
            '</div>' +
            '<div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">' +
              '<button type="button" class="btn btn-al-cream btn-sm js-bk-detail" data-id="' + b.id + '"><i class="bi bi-receipt"></i> ' + i18n.t('common.detail') + '</button>' +
              '<button type="button" class="btn btn-al-outline btn-sm" data-open-chat="' + b.guideId + '"><i class="bi bi-chat-dots"></i> Chat</button>' +
              (canCancel ? '<button type="button" class="btn btn-outline-danger btn-sm js-bk-cancel" data-id="' + b.id + '"><i class="bi bi-x-circle"></i> ' + i18n.t('bookings.cancel_btn') + '</button>' : '') +
              (canReview ? '<button type="button" class="btn btn-al-primary btn-sm js-bk-review" data-id="' + b.id + '"><i class="bi bi-star-fill"></i> ' + i18n.t('bookings.review_btn') + '</button>' : '') +
              (b.status === 'completed' ? '<a href="/booking/' + b.guideId + '" class="btn btn-al-secondary btn-sm">' + i18n.t('bookings.rebook_btn') + '</a>' : '') +
            '</div>' +
          '</div>' +
        '</div>'
      );
    }).join('');
    $('#alBookingsContainer').html(html);
  }

  $(function () {
    renderBookings();

    $('.js-bk-filter').on('click', function () {
      currentFilter = $(this).attr('data-status');
      $('.js-bk-filter').removeClass('active');
      $(this).addClass('active');
      renderBookings();
    });

    // View Detail Modal
    $(document).on('click', '.js-bk-detail', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const b = state.bookings.find(function (x) { return x.id === id; });
      if (!b) return;
      const app = window.ArahLocalApp;
      $('#bkDetailBody').html(
        '<div class="d-flex justify-content-between align-items-center mb-3">' +
          '<strong class="text-al-primary">' + b.id + '</strong>' + app.statusBadgeHTML(b.status) +
        '</div>' +
        '<div class="small d-flex flex-column gap-2 mb-3">' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Pemandu:</span><strong>' + b.guideName + '</strong></div>' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Destinasi:</span><strong>' + b.destination + '</strong></div>' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Jadwal:</span><strong>' + b.date + ' • ' + b.timeSlot + '</strong></div>' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Titik Temu:</span><strong>' + (b.meetingPoint || '-') + '</strong></div>' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Metode Pembayaran:</span><strong>' + b.paymentMethod + '</strong></div>' +
          '<div class="d-flex justify-content-between"><span class="text-al-muted">Status Pembayaran:</span><strong>' + app.paymentLabel(b.paymentStatus) + '</strong></div>' +
        '</div>' +
        '<div class="p-3 rounded-3 bg-al-cream small">' +
          '<div class="d-flex justify-content-between mb-1"><span>Honorarium Pemandu (' + b.durationHours + 'j)</span><span>' + app.formatIDR(b.guideFee) + '</span></div>' +
          '<div class="d-flex justify-content-between mb-1"><span>Biaya Layanan Platform (5%)</span><span>' + app.formatIDR(b.platformFee) + '</span></div>' +
          (b.addonFee ? '<div class="d-flex justify-content-between mb-1"><span>Tambahan Transportasi</span><span>' + app.formatIDR(b.addonFee) + '</span></div>' : '') +
          '<div class="d-flex justify-content-between fw-bold text-al-primary pt-2 mt-2 border-top border-al"><span>Total</span><span>' + app.formatIDR(b.total) + '</span></div>' +
        '</div>'
      );
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('bkDetailModal')).show();
    });

    // Cancel Booking
    $(document).on('click', '.js-bk-cancel', function () {
      activeCancelId = $(this).attr('data-id');
      $('#bkCancelCode').text(activeCancelId);
      $('#bkCancelReason').val('');
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('bkCancelModal')).show();
    });

    $('#bkConfirmCancelBtn').on('click', function () {
      const state = window.ArahLocalData.loadState();
      const target = state.bookings.find(function (x) { return x.id === activeCancelId; });
      if (target) {
        target.status = 'cancelled';
        target.paymentStatus = 'refunded';
        state.notifications.unshift({
          id: 'N' + Date.now(),
          title: { id: 'Booking Dibatalkan', en: 'Booking Cancelled' },
          body: { id: 'Reservasi ' + target.id + ' dibatalkan. Simulasi refund 100% diproses.', en: 'Reservation ' + target.id + ' cancelled. Simulated 100% refund processed.' },
          time: 'Baru saja',
          read: false
        });
        window.ArahLocalData.saveState(state);
      }
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('bkCancelModal')).hide();
      renderBookings();
      window.ArahLocalApp.showToast('Reservasi dibatalkan & status refund diperbarui (simulasi).', 'warning');
    });

    // Write Review Modal
    $(document).on('click', '.js-bk-review', function () {
      activeReviewBookingId = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const b = state.bookings.find(function (x) { return x.id === activeReviewBookingId; });
      if (!b) return;
      $('#bkReviewGuideName').text(b.guideName);
      $('#bkReviewText').val('');
      $('#bkReviewRatingVal').val(5);
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('bkReviewModal')).show();
    });

    $('.js-star-pick').on('click', function () {
      const val = Number($(this).attr('data-val'));
      $('#bkReviewRatingVal').val(val);
      $('.js-star-pick').each(function () {
        const v = Number($(this).attr('data-val'));
        $(this).toggleClass('bi-star-fill', v <= val).toggleClass('bi-star', v > val);
      });
    });

    $('#bkReviewForm').on('submit', function (e) {
      e.preventDefault();
      const rating = Number($('#bkReviewRatingVal').val()) || 5;
      const text = $.trim($('#bkReviewText').val());
      if (!text) return;
      const state = window.ArahLocalData.loadState();
      const b = state.bookings.find(function (x) { return x.id === activeReviewBookingId; });
      if (b) {
        b.reviewed = true;
        b.userRating = rating;
        state.reviews.unshift({
          id: 'REV-' + Date.now(),
          guideId: b.guideId,
          author: state.user.name || 'Wisatawan',
          country: 'Indonesia',
          avatar: state.user.avatar,
          date: 'Des 2026',
          tag: b.destination,
          rating: rating,
          text: text,
          reply: ''
        });
        window.ArahLocalData.saveState(state);
      }
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('bkReviewModal')).hide();
      renderBookings();
      window.ArahLocalApp.showToast('Terima kasih! Ulasan Anda kini tampil pada profil pemandu.');
    });

    window.addEventListener('arahlocal:langchange', renderBookings);
  });
})(window, window.jQuery);
