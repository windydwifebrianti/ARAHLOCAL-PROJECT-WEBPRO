/**
 * ARAHLOCAL — Tour Guide Dashboard Interactive Controller
 */
(function (window, $) {
  'use strict';

  function renderGuideDashboard() {
    const state = window.ArahLocalData.loadState();
    const app = window.ArahLocalApp;
    const i18n = window.ArahLocalI18n;

    // KPIs
    const allBookings = state.bookings;
    const upcoming = allBookings.filter(function (b) { return b.status === 'pending' || b.status === 'confirmed'; }).length;
    const completed = allBookings.filter(function (b) { return b.status === 'completed'; }).length;
    $('#gdKpiTotal').text(allBookings.length);
    $('#gdKpiUpcoming').text(upcoming);
    $('#gdKpiCompleted').text(completed);

    // Recent table
    $('#gdRecentTable').html(allBookings.slice(0, 5).map(function (b) {
      return (
        '<tr>' +
          '<td class="fw-bold text-al-primary">' + b.id + '</td>' +
          '<td>' + (b.travelerName || state.user.name) + '</td>' +
          '<td>' + b.date + ' • ' + b.timeSlot + '</td>' +
          '<td>' + b.durationHours + ' jam</td>' +
          '<td class="fw-semibold">' + app.formatIDR(b.total) + '</td>' +
          '<td>' + app.statusBadgeHTML(b.status) + '</td>' +
        '</tr>'
      );
    }).join(''));

    // Bookings management table with Accept / Reject
    $('#gdBookingsTable').html(allBookings.map(function (b) {
      const actions = b.status === 'pending'
        ? '<button class="btn btn-al-primary btn-sm me-1 js-gd-accept" data-id="' + b.id + '"><i class="bi bi-check-lg"></i> Accept</button>' +
          '<button class="btn btn-outline-danger btn-sm js-gd-reject" data-id="' + b.id + '"><i class="bi bi-x-lg"></i> Reject</button>'
        : '<span class="text-al-muted small">Selesai diproses</span>';
      return (
        '<tr>' +
          '<td class="fw-bold text-al-primary">' + b.id + '</td>' +
          '<td><div class="fw-semibold">' + (b.travelerName || state.user.name) + '</div><div class="text-al-muted" style="font-size:11.5px;">' + b.guests + ' peserta</div></td>' +
          '<td>' + b.date + '<div class="text-al-muted" style="font-size:11.5px;">' + b.timeSlot + ' (' + b.durationHours + 'j)</div></td>' +
          '<td class="fw-semibold">' + app.formatIDR(b.total) + '</td>' +
          '<td>' + app.statusBadgeHTML(b.status) + '</td>' +
          '<td class="text-end text-nowrap">' + actions + '</td>' +
        '</tr>'
      );
    }).join(''));

    // Availability Table
    $('#gdAvailTable').html(state.guideAvailability.map(function (a) {
      const badge = a.status === 'available'
        ? '<span class="al-badge al-badge-status-confirmed">Tersedia</span>'
        : a.status === 'booked'
        ? '<span class="al-badge al-badge-status-pending">Terisi</span>'
        : '<span class="al-badge al-badge-status-cancelled">Unavailable</span>';
      return (
        '<tr>' +
          '<td class="fw-semibold">' + a.date + '</td>' +
          '<td>' + a.start + ' - ' + a.end + '</td>' +
          '<td class="text-al-muted">' + (a.note || '-') + '</td>' +
          '<td>' + badge + '</td>' +
          '<td class="text-end text-nowrap">' +
            '<button class="btn btn-al-cream btn-sm me-1 js-av-toggle" data-id="' + a.id + '" title="Ubah Status"><i class="bi bi-arrow-repeat"></i></button>' +
            '<button class="btn btn-outline-danger btn-sm js-av-del" data-id="' + a.id + '" title="Hapus"><i class="bi bi-trash"></i></button>' +
          '</td>' +
        '</tr>'
      );
    }).join(''));

    // Reviews with Reply
    $('#gdReviewsWrap').html(state.reviews.map(function (r) {
      const stars = '<i class="bi bi-star-fill al-rating-star"></i>'.repeat(r.rating);
      return (
        '<div class="p-3 rounded-4 bg-al-cream-soft border border-al">' +
          '<div class="d-flex justify-content-between align-items-start mb-2">' +
            '<div><strong>' + r.author + '</strong> <span class="small text-al-muted">• ' + r.country + ' • ' + r.date + '</span></div>' +
            '<div class="small">' + stars + '</div>' +
          '</div>' +
          '<p class="small text-al-muted mb-2">“' + r.text + '”</p>' +
          (r.reply
            ? '<div class="p-2 rounded-3 bg-white border-start border-3 small mb-2" style="border-color:var(--al-primary)!important;"><strong class="text-al-primary">Tanggapan Anda:</strong> ' + r.reply + '</div>'
            : '') +
          '<form class="d-flex gap-2 js-gd-reply-form" data-rev-id="' + r.id + '">' +
            '<input type="text" class="al-input py-1 small" placeholder="Tulis atau perbarui tanggapan pemandu..." value="' + (r.reply || '').replace(/"/g, '&quot;') + '">' +
            '<button type="submit" class="btn btn-al-primary btn-sm text-nowrap">Kirim Balasan</button>' +
          '</form>' +
        '</div>'
      );
    }).join(''));

    // Messages (guide perspective for conversation 1)
    const msgs = state.messages[1] || [];
    $('#gdChatBox').html(msgs.map(function (m) {
      const cls = m.from === 'guide' ? 'al-bubble al-bubble-out' : 'al-bubble al-bubble-in';
      return '<div class="d-flex flex-column"><div class="' + cls + '"><div>' + $('<div>').text(m.text).html() + '</div><div class="text-end" style="font-size:10px;opacity:.75;">' + m.time + '</div></div></div>';
    }).join(''));

    // Notifications
    $('#gdNotifList').html(state.notifications.map(function (n) {
      return (
        '<div class="p-3 rounded-3 border border-al ' + (n.read ? 'bg-white' : 'bg-al-sage-soft') + '">' +
          '<div class="d-flex justify-content-between"><strong class="small text-al-primary">' + i18n.pick(n.title) + '</strong><span class="small text-al-muted">' + n.time + '</span></div>' +
          '<div class="small text-al-muted mt-1">' + i18n.pick(n.body) + '</div>' +
        '</div>'
      );
    }).join(''));
  }

  function showSection(sec) {
    $('.js-gd-sec').addClass('d-none');
    const map = {
      overview: '#gdSecOverview', profile: '#gdSecProfile', availability: '#gdSecAvailability',
      bookings: '#gdSecBookings', reviews: '#gdSecReviews', messages: '#gdSecMessages',
      notifications: '#gdSecNotifications', settings: '#gdSecSettings'
    };
    $(map[sec] || '#gdSecOverview').removeClass('d-none');
    $('.js-gd-nav').removeClass('active');
    $('.js-gd-nav[data-section="' + sec + '"]').addClass('active');
    $('#alDashboardSidebar').removeClass('open');
    $('#alSidebarBackdrop').removeClass('show');
  }

  $(function () {
    renderGuideDashboard();

    $('.js-gd-nav, .js-gd-jump').on('click', function () {
      showSection($(this).attr('data-section'));
    });

    // Accept / Reject Booking
    $(document).on('click', '.js-gd-accept', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const b = state.bookings.find(function (x) { return x.id === id; });
      if (b) {
        b.status = 'confirmed';
        state.notifications.unshift({
          id: 'N' + Date.now(),
          title: { id: 'Booking Dikonfirmasi Pemandu', en: 'Booking Accepted by Guide' },
          body: { id: 'Permintaan ' + b.id + ' telah Anda terima.', en: 'Booking request ' + b.id + ' has been accepted.' },
          time: 'Baru saja',
          read: false
        });
        window.ArahLocalData.saveState(state);
        renderGuideDashboard();
        window.ArahLocalApp.showToast('Booking ' + id + ' diterima (Confirmed)!');
      }
    });

    $(document).on('click', '.js-gd-reject', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const b = state.bookings.find(function (x) { return x.id === id; });
      if (b) {
        b.status = 'cancelled';
        b.paymentStatus = 'refunded';
        window.ArahLocalData.saveState(state);
        renderGuideDashboard();
        window.ArahLocalApp.showToast('Booking ' + id + ' ditolak & dana simulasi dikembalikan.', 'warning');
      }
    });

    // Add / Toggle / Delete Availability
    $('#gdAddAvailForm').on('submit', function (e) {
      e.preventDefault();
      const state = window.ArahLocalData.loadState();
      state.guideAvailability.unshift({
        id: 'AV-' + Date.now(),
        date: $('#gdAvDate').val(),
        start: $('#gdAvStart').val(),
        end: $('#gdAvEnd').val(),
        status: $('#gdAvStatus').val(),
        note: $.trim($('#gdAvNote').val()) || 'Jadwal Pemandu'
      });
      window.ArahLocalData.saveState(state);
      $('#gdAvNote').val('');
      renderGuideDashboard();
      window.ArahLocalApp.showToast('Slot jadwal ketersediaan berhasil ditambahkan.');
    });

    $(document).on('click', '.js-av-toggle', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const item = state.guideAvailability.find(function (x) { return x.id === id; });
      if (item) {
        item.status = item.status === 'available' ? 'unavailable' : 'available';
        window.ArahLocalData.saveState(state);
        renderGuideDashboard();
        window.ArahLocalApp.showToast('Status ketersediaan diperbarui.');
      }
    });

    $(document).on('click', '.js-av-del', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      state.guideAvailability = state.guideAvailability.filter(function (x) { return x.id !== id; });
      window.ArahLocalData.saveState(state);
      renderGuideDashboard();
      window.ArahLocalApp.showToast('Slot jadwal dihapus.', 'warning');
    });

    // Reply Review
    $(document).on('submit', '.js-gd-reply-form', function (e) {
      e.preventDefault();
      const revId = $(this).attr('data-rev-id');
      const replyText = $.trim($(this).find('input').val());
      if (!replyText) return;
      const state = window.ArahLocalData.loadState();
      const rev = state.reviews.find(function (r) { return r.id === revId; });
      if (rev) {
        rev.reply = replyText;
        window.ArahLocalData.saveState(state);
        renderGuideDashboard();
        window.ArahLocalApp.showToast('Tanggapan ulasan tersimpan dan tampil di profil publik.');
      }
    });

    // Guide Chat Send
    $('#gdChatForm').on('submit', function (e) {
      e.preventDefault();
      const txt = $.trim($('#gdChatInput').val());
      if (!txt) return;
      const state = window.ArahLocalData.loadState();
      if (!state.messages[1]) state.messages[1] = [];
      state.messages[1].push({ from: 'guide', text: txt, time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) });
      window.ArahLocalData.saveState(state);
      $('#gdChatInput').val('');
      renderGuideDashboard();
    });

    $('#gdProfileForm').on('submit', function (e) {
      e.preventDefault();
      window.ArahLocalApp.showToast('Profil pemandu berhasil diperbarui (simulasi frontend).');
    });

    $('#gdSettingsForm').on('submit', function (e) {
      e.preventDefault();
      window.ArahLocalApp.showToast('Pengaturan akun & rekening simulasi tersimpan.');
    });

    $('#gdMarkReadBtn').on('click', function () {
      const state = window.ArahLocalData.loadState();
      state.notifications.forEach(function (n) { n.read = true; });
      window.ArahLocalData.saveState(state);
      renderGuideDashboard();
      window.ArahLocalApp.showToast('Semua notifikasi ditandai dibaca.');
    });

    window.addEventListener('arahlocal:langchange', renderGuideDashboard);
  });
})(window, window.jQuery);
