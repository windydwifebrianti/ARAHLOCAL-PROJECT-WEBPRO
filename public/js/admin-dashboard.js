/**
 * ARAHLOCAL — Administrator Dashboard Interactive Controller
 */
(function (window, $) {
  'use strict';

  function renderAdminDashboard() {
    const state = window.ArahLocalData.loadState();
    const guides = window.ArahLocalData.GUIDES;
    const app = window.ArahLocalApp;

    const pendingVer = state.adminVerifications.filter(function (v) { return v.status === 'pending'; }).length;
    const txVol = state.bookings.reduce(function (acc, b) {
      return b.paymentStatus === 'paid' ? acc + (Number(b.total) || 0) : acc;
    }, 0);

    $('#adKpiUsers').text(state.adminUsers.length);
    $('#adKpiGuides').text(guides.length);
    $('#adKpiPendingVer').text(pendingVer);
    $('#adKpiBookings').text(state.bookings.length);
    $('#adKpiTxVol').text(app.formatIDR(txVol));

    // Overview Verification preview
    $('#adOverviewVerList').html(state.adminVerifications.map(function (v) {
      const badge = v.status === 'approved' ? '<span class="al-badge al-badge-status-confirmed">Approved</span>'
        : v.status === 'rejected' ? '<span class="al-badge al-badge-status-cancelled">Rejected</span>'
        : '<span class="al-badge al-badge-status-pending">Pending</span>';
      return (
        '<div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-al-cream-soft border border-al">' +
          '<div class="d-flex align-items-center gap-2">' +
            '<img src="' + v.photo + '" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;" alt="' + v.name + '">' +
            '<div><div class="fw-bold small">' + v.name + '</div><div class="text-al-muted" style="font-size:11.5px;">' + v.city + ' • ' + v.licenseNo + '</div></div>' +
          '</div>' + badge +
        '</div>'
      );
    }).join(''));

    // Overview Activity
    $('#adOverviewActivity').html(state.adminReports.map(function (r) {
      return (
        '<div class="p-2 rounded-3 bg-al-cream-soft border border-al">' +
          '<div class="d-flex justify-content-between"><strong class="text-al-primary">' + r.id + ' • ' + r.category + '</strong><span class="text-al-muted">' + r.date + '</span></div>' +
          '<div class="text-al-muted">' + r.reporter + ': ' + r.description + '</div>' +
        '</div>'
      );
    }).join(''));

    // Users Table
    const q = $.trim($('#adUserSearch').val() || '').toLowerCase();
    const users = state.adminUsers.filter(function (u) {
      return !q || (u.name + ' ' + u.email + ' ' + u.role).toLowerCase().indexOf(q) !== -1;
    });
    $('#adUsersTable').html(users.map(function (u) {
      const active = u.status === 'Active';
      return (
        '<tr>' +
          '<td class="fw-semibold text-al-muted">' + u.id + '</td>' +
          '<td class="fw-bold">' + u.name + '</td>' +
          '<td><span class="al-badge al-badge-cream">' + u.role + '</span></td>' +
          '<td>' + u.email + '</td>' +
          '<td>' + u.city + '</td>' +
          '<td><span class="al-badge ' + (active ? 'al-badge-status-confirmed' : 'al-badge-status-cancelled') + '">' + u.status + '</span></td>' +
          '<td class="text-end"><button class="btn btn-al-cream btn-sm js-ad-toggle-user" data-id="' + u.id + '">' + (active ? 'Nonaktifkan' : 'Aktifkan') + '</button></td>' +
        '</tr>'
      );
    }).join(''));

    // Verification Table
    $('#adVerifyTable').html(state.adminVerifications.map(function (v) {
      const badge = v.status === 'approved' ? '<span class="al-badge al-badge-status-confirmed">Disetujui</span>'
        : v.status === 'rejected' ? '<span class="al-badge al-badge-status-cancelled">Ditolak</span>'
        : '<span class="al-badge al-badge-status-pending">Menunggu</span>';
      const btns = v.status === 'pending'
        ? '<button class="btn btn-al-primary btn-sm me-1 js-ad-ver-approve" data-id="' + v.id + '"><i class="bi bi-check-lg"></i> Approve</button>' +
          '<button class="btn btn-outline-danger btn-sm js-ad-ver-reject" data-id="' + v.id + '"><i class="bi bi-x-lg"></i> Reject</button>'
        : '<span class="text-al-muted">Diproses</span>';
      return (
        '<tr>' +
          '<td><div class="d-flex align-items-center gap-2"><img src="' + v.photo + '" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;" alt="' + v.name + '"><strong>' + v.name + '</strong></div></td>' +
          '<td>' + v.city + '</td>' +
          '<td><div>' + v.docType + '</div><div class="text-al-muted" style="font-size:11.5px;">' + v.licenseNo + '</div></td>' +
          '<td>' + v.submitted + '</td>' +
          '<td>' + badge + '</td>' +
          '<td class="text-end text-nowrap">' + btns + '</td>' +
        '</tr>'
      );
    }).join(''));

    // Tour Guides Table
    $('#adGuidesTable').html(guides.map(function (g) {
      return (
        '<tr>' +
          '<td><div class="d-flex align-items-center gap-2"><img src="' + g.photo + '" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;" alt="' + g.name + '"><strong>' + g.name + '</strong></div></td>' +
          '<td>' + g.region + '</td>' +
          '<td>' + g.license + '</td>' +
          '<td class="fw-semibold">' + app.formatIDR(g.hourlyRate) + '</td>' +
          '<td><i class="bi bi-star-fill al-rating-star me-1"></i>' + g.rating.toFixed(2) + '</td>' +
          '<td>' + (g.verified ? '<span class="al-badge al-badge-status-confirmed">Terverifikasi</span>' : '<span class="al-badge al-badge-status-pending">Pending</span>') + '</td>' +
          '<td class="text-end"><a href="/guides/' + g.id + '" class="btn btn-al-cream btn-sm">Lihat</a></td>' +
        '</tr>'
      );
    }).join(''));

    // Bookings Monitor
    $('#adBookingsTable').html(state.bookings.map(function (b) {
      return (
        '<tr>' +
          '<td class="fw-bold text-al-primary">' + b.id + '</td>' +
          '<td>' + (b.travelerName || state.user.name) + '</td>' +
          '<td>' + b.guideName + '</td>' +
          '<td>' + b.date + ' • ' + b.timeSlot + '</td>' +
          '<td class="fw-semibold">' + app.formatIDR(b.total) + '</td>' +
          '<td>' + app.statusBadgeHTML(b.status) + '</td>' +
        '</tr>'
      );
    }).join(''));

    // Transactions Monitor
    $('#adTxTable').html(state.bookings.map(function (b) {
      return (
        '<tr>' +
          '<td class="fw-bold text-al-primary">' + b.id + '</td>' +
          '<td>' + b.paymentMethod + '</td>' +
          '<td class="fw-semibold">' + app.formatIDR(b.total) + '</td>' +
          '<td class="text-al-muted">' + app.formatIDR(b.platformFee) + '</td>' +
          '<td><span class="al-badge ' + (b.paymentStatus === 'paid' ? 'al-badge-status-confirmed' : 'al-badge-status-cancelled') + '">' + app.paymentLabel(b.paymentStatus) + '</span></td>' +
        '</tr>'
      );
    }).join(''));

    // Reports & Complaints
    $('#adReportsTable').html(state.adminReports.map(function (r) {
      const done = r.status === 'resolved';
      return (
        '<tr>' +
          '<td class="fw-bold text-al-primary">' + r.id + '</td>' +
          '<td>' + r.reporter + '</td>' +
          '<td><div class="fw-semibold">' + r.reported + '</div><div class="text-al-muted" style="font-size:11px;">' + r.category + '</div></td>' +
          '<td style="max-width:260px;">' + r.description + '</td>' +
          '<td><span class="al-badge ' + (done ? 'al-badge-status-confirmed' : 'al-badge-status-pending') + '">' + (done ? 'Selesai Ditangani' : 'Sedang Ditinjau') + '</span></td>' +
          '<td class="text-end"><button class="btn btn-al-primary btn-sm js-ad-resolve-rpt" data-id="' + r.id + '">' + (done ? 'Buka Kembali' : 'Tandai Selesai') + '</button></td>' +
        '</tr>'
      );
    }).join(''));
  }

  function showAdminSec(sec) {
    $('.js-ad-sec').addClass('d-none');
    const map = {
      overview: '#adSecOverview', users: '#adSecUsers', verification: '#adSecVerification',
      guides: '#adSecGuides', bookings: '#adSecBookings', transactions: '#adSecTransactions',
      reports: '#adSecReports'
    };
    $(map[sec] || '#adSecOverview').removeClass('d-none');
    $('.js-ad-nav').removeClass('active');
    $('.js-ad-nav[data-section="' + sec + '"]').addClass('active');
    $('#alDashboardSidebar').removeClass('open');
    $('#alSidebarBackdrop').removeClass('show');
  }

  $(function () {
    renderAdminDashboard();

    $('.js-ad-nav, .js-ad-jump').on('click', function () {
      showAdminSec($(this).attr('data-section'));
    });

    $('#adUserSearch').on('input', renderAdminDashboard);

    $(document).on('click', '.js-ad-toggle-user', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const u = state.adminUsers.find(function (x) { return x.id === id; });
      if (u) {
        u.status = u.status === 'Active' ? 'Suspended' : 'Active';
        window.ArahLocalData.saveState(state);
        renderAdminDashboard();
        window.ArahLocalApp.showToast('Status akun ' + u.name + ' diubah menjadi ' + u.status);
      }
    });

    $(document).on('click', '.js-ad-ver-approve', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const v = state.adminVerifications.find(function (x) { return x.id === id; });
      if (v) {
        v.status = 'approved';
        window.ArahLocalData.saveState(state);
        renderAdminDashboard();
        window.ArahLocalApp.showToast('Verifikasi ' + v.name + ' disetujui (Approved)!');
      }
    });

    $(document).on('click', '.js-ad-ver-reject', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const v = state.adminVerifications.find(function (x) { return x.id === id; });
      if (v) {
        v.status = 'rejected';
        window.ArahLocalData.saveState(state);
        renderAdminDashboard();
        window.ArahLocalApp.showToast('Verifikasi ' + v.name + ' ditolak (Rejected).', 'warning');
      }
    });

    $(document).on('click', '.js-ad-resolve-rpt', function () {
      const id = $(this).attr('data-id');
      const state = window.ArahLocalData.loadState();
      const r = state.adminReports.find(function (x) { return x.id === id; });
      if (r) {
        r.status = r.status === 'resolved' ? 'in_review' : 'resolved';
        window.ArahLocalData.saveState(state);
        renderAdminDashboard();
        window.ArahLocalApp.showToast('Status laporan ' + r.id + ' diperbarui.');
      }
    });

    $('#adResetDemoBtn').on('click', function () {
      window.ArahLocalData.resetState();
      renderAdminDashboard();
      window.ArahLocalApp.showToast('Seluruh data simulasi dikembalikan ke kondisi awal.', 'warning');
    });

    window.addEventListener('arahlocal:langchange', renderAdminDashboard);
  });
})(window, window.jQuery);
