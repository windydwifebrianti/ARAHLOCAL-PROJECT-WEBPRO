/**
 * ARAHLOCAL — User Profile (3 Tabs: Personal Info, Booking History, Account & Security)
 */
(function (window, $) {
  'use strict';

  function renderProfilePage() {
    const state = window.ArahLocalData.loadState();
    const u = state.user;
    const app = window.ArahLocalApp;

    $('#upAvatarImg').attr('src', u.avatar);
    $('#upDisplayName').text(u.name);
    $('#upDisplayEmail').text(u.email);
    $('#upDisplayPhone').text(u.phone);
    $('#upMemberSince').text(u.memberSince);

    $('#upInputName').val(u.name);
    $('#upInputEmail').val(u.email);
    $('#upInputPhone').val(u.phone);
    $('#upInputBirth').val(u.birthDate);
    $('#upInputCity').val(u.city);
    $('#upInputBio').val(u.bio);
    $('#upBioCount').text((u.bio || '').length);

    // Languages pill tags
    const langHtml = (u.languages || []).map(function (lang, idx) {
      return '<span class="al-badge al-badge-verified">' + lang + ' <button type="button" class="btn-close ms-1 js-remove-lang" data-idx="' + idx + '" style="font-size:9px;"></button></span>';
    }).join('');
    $('#upLangTags').html(langHtml);

    // Stats
    const total = state.bookings.length;
    const upcoming = state.bookings.filter(function (b) { return b.status === 'confirmed' || b.status === 'pending'; }).length;
    const completed = state.bookings.filter(function (b) { return b.status === 'completed'; }).length;
    $('#upStatTotal, #upTabBookingBadge').text(total);
    $('#upStatUpcoming').text(upcoming);
    $('#upStatCompleted').text(completed);
    $('#upStatFavs').text(state.favorites.length);

    renderProfileBookings();
  }

  function renderProfileBookings() {
    const state = window.ArahLocalData.loadState();
    const app = window.ArahLocalApp;
    const filter = $('#upBookingFilter').val() || 'all';
    const items = state.bookings.filter(function (b) {
      return filter === 'all' || b.status === filter;
    });

    if (!items.length) {
      $('#upBookingsList').html('<div class="al-empty-state"><p class="text-al-muted mb-2">Belum ada pemesanan pada filter ini.</p><a href="/guides" class="btn btn-al-primary btn-sm">Jelajahi Pemandu</a></div>');
      return;
    }

    const html = items.map(function (b) {
      return (
        '<div class="p-3 p-md-4 rounded-4 bg-al-cream-soft border border-al">' +
          '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom border-al">' +
            '<div class="d-flex align-items-center gap-2">' +
              app.statusBadgeHTML(b.status) +
              '<span class="small fw-semibold text-al-muted">' + b.id + '</span>' +
            '</div>' +
            '<div class="text-end">' +
              '<div class="small text-al-muted">Total Biaya</div>' +
              '<div class="fw-bold text-al-primary">' + app.formatIDR(b.total) + '</div>' +
            '</div>' +
          '</div>' +
          '<div class="row align-items-center g-3">' +
            '<div class="col-md-7 d-flex align-items-center gap-3">' +
              '<img src="' + b.guidePhoto + '" alt="' + b.guideName + '" class="rounded-3 flex-shrink-0" style="width:64px;height:64px;object-fit:cover;">' +
              '<div>' +
                '<div class="fw-bold text-al-primary">' + b.guideName + '</div>' +
                '<div class="small text-al-muted">' + b.destination + '</div>' +
                '<div class="small text-al-muted mt-1"><i class="bi bi-calendar-event me-1"></i>' + b.date + ' • ' + b.timeSlot + ' (' + b.durationHours + ' jam)</div>' +
              '</div>' +
            '</div>' +
            '<div class="col-md-5 d-flex flex-wrap justify-content-md-end gap-2">' +
              '<button type="button" class="btn btn-al-primary btn-sm" data-open-chat="' + b.guideId + '"><i class="bi bi-chat-dots"></i> Chat Pemandu</button>' +
              '<a href="/bookings" class="btn btn-al-outline btn-sm">Lihat Detail</a>' +
              (b.status === 'completed' ? '<a href="/booking/' + b.guideId + '" class="btn btn-al-cream btn-sm">Pesan Lagi</a>' : '') +
            '</div>' +
          '</div>' +
        '</div>'
      );
    }).join('');
    $('#upBookingsList').html(html);
  }

  $(function () {
    renderProfilePage();

    // Switch Tabs
    $('.js-profile-tab').on('click', function () {
      const tab = $(this).attr('data-tab');
      $('.js-profile-tab').removeClass('active');
      $(this).addClass('active');
      $('.js-profile-pane').addClass('d-none');
      if (tab === 'personal') $('#upPanePersonal').removeClass('d-none');
      if (tab === 'bookings') $('#upPaneBookings').removeClass('d-none');
      if (tab === 'security') $('#upPaneSecurity').removeClass('d-none');
    });

    $('#upQuickEditBtn').on('click', function () {
      $('.js-profile-tab[data-tab="personal"]').trigger('click');
      $('#upInputName').focus();
    });

    $('#upInputBio').on('input', function () {
      $('#upBioCount').text($(this).val().length);
    });

    // Add / Remove Language
    $('#upAddLangBtn').on('click', function () {
      const val = $.trim($('#upNewLangInput').val());
      if (!val) return;
      const state = window.ArahLocalData.loadState();
      state.user.languages.push(val);
      window.ArahLocalData.saveState(state);
      $('#upNewLangInput').val('');
      renderProfilePage();
    });

    $(document).on('click', '.js-remove-lang', function () {
      const idx = Number($(this).attr('data-idx'));
      const state = window.ArahLocalData.loadState();
      state.user.languages.splice(idx, 1);
      window.ArahLocalData.saveState(state);
      renderProfilePage();
    });

    // Save Personal Info
    $('#upPersonalForm').on('submit', function (e) {
      e.preventDefault();
      const state = window.ArahLocalData.loadState();
      state.user.name = $.trim($('#upInputName').val()) || state.user.name;
      state.user.email = $.trim($('#upInputEmail').val()) || state.user.email;
      state.user.phone = $.trim($('#upInputPhone').val());
      state.user.birthDate = $('#upInputBirth').val();
      state.user.city = $.trim($('#upInputCity').val());
      state.user.bio = $.trim($('#upInputBio').val());
      window.ArahLocalData.saveState(state);
      renderProfilePage();
      window.ArahLocalApp.showToast('Informasi pribadi berhasil diperbarui (simulasi frontend).');
    });

    $('#upCancelPersonalBtn').on('click', function () {
      renderProfilePage();
      window.ArahLocalApp.showToast('Perubahan dibatalkan.', 'warning');
    });

    $('#upBookingFilter').on('change', renderProfileBookings);

    // Change Password Simulation
    $('#upPasswordForm').on('submit', function (e) {
      e.preventDefault();
      const newPw = $('#upNewPw').val();
      const conf = $('#upConfirmPw').val();
      if (newPw.length < 8) {
        window.ArahLocalApp.showToast('Kata sandi baru minimal 8 karakter.', 'error');
        return;
      }
      if (newPw !== conf) {
        window.ArahLocalApp.showToast('Konfirmasi kata sandi tidak cocok.', 'error');
        return;
      }
      this.reset();
      window.ArahLocalApp.showToast('Kata sandi berhasil diperbarui (simulasi frontend).');
    });

    // Delete Account Simulation
    $('#upDeleteAccForm').on('submit', function (e) {
      e.preventDefault();
      window.ArahLocalData.resetState();
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('upDeleteAccModal')).hide();
      window.ArahLocalApp.showToast('Akun simulasi telah dihapus dan direset.', 'warning');
      setTimeout(function () { window.location.href = '/login'; }, 900);
    });

    window.addEventListener('arahlocal:langchange', renderProfilePage);
  });
})(window, window.jQuery);
