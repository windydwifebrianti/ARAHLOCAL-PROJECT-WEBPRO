/**
 * ARAHLOCAL — Global Frontend Application Controller (jQuery + Bootstrap 5)
 * Mengelola toast, format mata uang, notifikasi dropdown, favorit,
 * modal chat simulasi, dan modal pusat bantuan / pelaporan.
 */
(function (window, $) {
  'use strict';

  // ---- Gambar rusak / hilang -> placeholder (logo diganti teks) ----
  var FALLBACK_SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" fill="#E3EDE6"/>' +
    '<circle cx="48" cy="38" r="16" fill="#9DB8A8"/><path d="M16 88c2-18 16-28 32-28s30 10 32 28z" fill="#9DB8A8"/></svg>';
  var FALLBACK_IMG = 'data:image/svg+xml;utf8,' + encodeURIComponent(FALLBACK_SVG);

  function handleBrokenImage(img) {
    if (!img || img.getAttribute('data-al-fallback')) return;
    img.setAttribute('data-al-fallback', '1');
    var src = img.getAttribute('src') || '';

    if (src.indexOf('/logo/') !== -1) {
      var span = document.createElement('span');
      span.className = (img.className || '') + ' fw-bold text-al-primary';
      span.style.fontFamily = "'Plus Jakarta Sans', sans-serif";
      span.style.letterSpacing = '.02em';
      span.textContent = 'ARAHLOCAL';
      if (img.parentNode) img.parentNode.replaceChild(span, img);
      return;
    }
    img.src = FALLBACK_IMG;
  }

  document.addEventListener('error', function (e) {
    if (e.target && e.target.tagName === 'IMG') handleBrokenImage(e.target);
  }, true);

  document.addEventListener('DOMContentLoaded', function () {
    // gambar yang sudah gagal dimuat sebelum listener terpasang
    Array.prototype.forEach.call(document.images, function (img) {
      if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) handleBrokenImage(img);
    });
  });

  function formatIDR(amount) {
    const num = Number(amount) || 0;
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  function formatUSDApprox(idr) {
    const usd = Math.round((Number(idr) || 0) / 16000);
    return '~$' + usd + ' USD';
  }

  function statusBadgeHTML(status) {
    const t = window.ArahLocalI18n.t;
    const map = {
      pending: { cls: 'al-badge-status-pending', icon: 'bi-clock-history', label: t('status.pending') },
      confirmed: { cls: 'al-badge-status-confirmed', icon: 'bi-check-circle-fill', label: t('status.confirmed') },
      completed: { cls: 'al-badge-status-completed', icon: 'bi-patch-check-fill', label: t('status.completed') },
      cancelled: { cls: 'al-badge-status-cancelled', icon: 'bi-x-circle-fill', label: t('status.cancelled') }
    };
    const item = map[status] || map.pending;
    return '<span class="al-badge ' + item.cls + '"><i class="bi ' + item.icon + '"></i>' + item.label + '</span>';
  }

  function paymentLabel(status) {
    const t = window.ArahLocalI18n.t;
    if (status === 'paid') return t('payment.paid');
    if (status === 'refunded') return t('payment.refunded');
    return t('payment.pending');
  }

  function showToast(message, type) {
    const $container = $('#alToastContainer');
    if (!$container.length) return;
    const icon = type === 'error' ? 'bi-exclamation-circle-fill'
      : type === 'warning' ? 'bi-info-circle-fill'
      : 'bi-check-circle-fill';
    const bgStyle = type === 'error' ? 'background:#C83E3E;'
      : type === 'warning' ? 'background:#B8782B;'
      : '';
    const $toast = $(
      '<div class="al-toast" style="' + bgStyle + '">' +
        '<i class="bi ' + icon + ' fs-5"></i>' +
        '<div class="flex-grow-1">' + message + '</div>' +
      '</div>'
    );
    $container.append($toast);
    setTimeout(function () {
      $toast.fadeOut(280, function () { $(this).remove(); });
    }, 3400);
  }

  function renderNotifications() {
    const $list = $('#alNotifList');
    if (!$list.length) return;
    const state = window.ArahLocalData.loadState();
    const pick = window.ArahLocalI18n.pick;
    const unread = state.notifications.filter(function (n) { return !n.read; }).length;
    $('#alNotifDot').toggle(unread > 0);
    $('#alNotifCount').text(unread);

    if (!state.notifications.length) {
      $list.html('<div class="p-3 text-center text-al-muted small">Tidak ada notifikasi.</div>');
      return;
    }

    const html = state.notifications.map(function (n) {
      return (
        '<div class="p-3 border-bottom ' + (n.read ? 'bg-white' : 'bg-al-sage-soft') + '">' +
          '<div class="d-flex justify-content-between align-items-start gap-2">' +
            '<strong class="small text-al-primary">' + pick(n.title) + '</strong>' +
            '<span class="text-al-muted" style="font-size:11px;">' + n.time + '</span>' +
          '</div>' +
          '<div class="small text-al-muted mt-1">' + pick(n.body) + '</div>' +
        '</div>'
      );
    }).join('');
    $list.html(html);
  }

  function renderGuideCard(guide) {
    const i18n = window.ArahLocalI18n;
    const state = window.ArahLocalData.loadState();
    const isFav = state.favorites.indexOf(guide.id) !== -1;
    const tags = guide.specialties.slice(0, 2).map(function (s) {
      return '<span class="al-guide-tag"><i class="bi bi-compass"></i>' + i18n.pick(s) + '</span>';
    }).join('');

    return (
      '<article class="al-guide-card">' +
        '<div class="al-guide-card-media">' +
          '<a href="/guides/' + guide.id + '">' +
            '<img src="' + guide.photo + '" alt="' + guide.name + '" loading="lazy">' +
          '</a>' +
          '<span class="al-guide-license-badge">' +
            (guide.verified ? '<i class="bi bi-patch-check-fill text-al-primary"></i>' : '<i class="bi bi-clock"></i>') +
            guide.license +
          '</span>' +
          '<button type="button" class="al-fav-btn ' + (isFav ? 'is-fav' : '') + '" data-fav-guide="' + guide.id + '" aria-label="Simpan favorit">' +
            '<i class="bi ' + (isFav ? 'bi-heart-fill' : 'bi-heart') + '"></i>' +
          '</button>' +
          '<span class="al-guide-avail-pill"><i class="bi bi-calendar-check"></i>' + i18n.pick(guide.availabilityLabel) + '</span>' +
        '</div>' +
        '<div class="al-guide-card-body">' +
          '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<span class="text-uppercase fw-bold text-al-secondary" style="font-size:11px;letter-spacing:.04em;">' + guide.region + '</span>' +
            '<span class="small fw-bold"><i class="bi bi-star-fill al-rating-star me-1"></i>' + guide.rating.toFixed(2) + ' <span class="text-al-muted fw-normal">(' + guide.reviewCount + ')</span></span>' +
          '</div>' +
          '<h5 class="mb-1 fs-6"><a href="/guides/' + guide.id + '" class="text-decoration-none text-dark">' + guide.name + '</a></h5>' +
          '<p class="small text-al-muted mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">' + i18n.pick(guide.shortBio) + '</p>' +
          '<div class="d-flex flex-wrap gap-1 mb-2">' + tags + '</div>' +
          '<div class="small text-al-muted mb-3"><i class="bi bi-translate me-1 text-al-secondary"></i>' + guide.languages.join(', ') + '</div>' +
          '<div class="mt-auto pt-3 border-top border-al d-flex justify-content-between align-items-center gap-2">' +
            '<div>' +
              '<div class="text-al-muted" style="font-size:11px;">' + i18n.t('common.hourly_rate') + '</div>' +
              '<div class="fw-bold text-al-primary">' + formatIDR(guide.hourlyRate) + '<span class="fw-normal small text-al-muted">' + i18n.t('common.per_hour') + '</span></div>' +
            '</div>' +
            '<a href="/guides/' + guide.id + '" class="btn btn-al-primary btn-sm px-3">' + i18n.t('common.view_profile') + '</a>' +
          '</div>' +
        '</div>' +
      '</article>'
    );
  }

  // Global Chat Modal controller
  let activeChatGuideId = 1;

  function openChatModal(guideId) {
    activeChatGuideId = Number(guideId) || 1;
    const guide = window.ArahLocalData.getGuideById(activeChatGuideId);
    $('#alChatGuideName').text(guide.name);
    $('#alChatGuideRegion').text(guide.region + ' • ' + guide.responseTime);
    $('#alChatGuideAvatar').attr('src', guide.photo);
    renderChatMessages();
    const modalEl = document.getElementById('alChatModal');
    if (modalEl && window.bootstrap) {
      window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  }

  function renderChatMessages() {
    const state = window.ArahLocalData.loadState();
    const msgs = state.messages[activeChatGuideId] || [
      { from: 'guide', text: 'Halo! Ada yang bisa saya bantu untuk rencana perjalanan Anda di Indonesia?', time: 'Baru saja' }
    ];
    const html = msgs.map(function (m) {
      const cls = m.from === 'user' ? 'al-bubble al-bubble-out' : 'al-bubble al-bubble-in';
      return (
        '<div class="d-flex flex-column">' +
          '<div class="' + cls + '">' +
            '<div>' + $('<div>').text(m.text).html() + '</div>' +
            '<div class="text-end mt-1" style="font-size:10px;opacity:.75;">' + m.time + '</div>' +
          '</div>' +
        '</div>'
      );
    }).join('');
    const $box = $('#alChatMessagesBox');
    $box.html(html);
    $box.scrollTop($box[0] ? $box[0].scrollHeight : 0);
  }

  // Nama di navbar dirender server (Laravel), jangan ditimpa data contoh.
  function syncNavbarUser() {}

  // ---------- Favorit (tersimpan di database) ----------
  function metaContent(name) {
    return $('meta[name="' + name + '"]').attr('content') || '';
  }

  let favorites = [];
  try { favorites = JSON.parse(metaContent('al-favorites') || '[]').map(Number); } catch (err) { favorites = []; }

  function isFavorite(id) {
    return favorites.indexOf(Number(id)) !== -1;
  }

  function paintFavorites() {
    $('[data-fav-guide]').each(function () {
      const fav = isFavorite($(this).attr('data-fav-guide'));
      $(this).toggleClass('is-fav', fav).find('i')
        .toggleClass('bi-heart-fill', fav).toggleClass('bi-heart', !fav);
    });
  }

  function toggleFavorite(id) {
    if (metaContent('al-auth') !== '1') {
      window.location.href = '/login';
      return Promise.resolve();
    }
    const remove = isFavorite(id);
    const body = new URLSearchParams();
    if (remove) body.append('_method', 'DELETE');

    return fetch('/guides/' + id + '/favorite', {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': metaContent('csrf-token') },
      credentials: 'same-origin',
      body: body
    }).then(function (res) {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      favorites = remove
        ? favorites.filter(function (x) { return x !== Number(id); })
        : favorites.concat(Number(id));
      paintFavorites();
      showToast(remove ? 'Pemandu dihapus dari favorit.' : 'Pemandu ditambahkan ke daftar favorit.', remove ? 'warning' : undefined);
    }).catch(function () {
      showToast('Favorit gagal disimpan. Muat ulang halaman lalu coba lagi.', 'error');
    });
  }

  $(function () {
    renderNotifications();
    syncNavbarUser();

    window.addEventListener('arahlocal:langchange', function () {
      renderNotifications();
    });
    window.addEventListener('arahlocal:statechange', function () {
      renderNotifications();
      syncNavbarUser();
    });

    // Mark all notifications read
    $(document).on('click', '#alMarkNotifReadBtn', function (e) {
      e.preventDefault();
      const state = window.ArahLocalData.loadState();
      state.notifications.forEach(function (n) { n.read = true; });
      window.ArahLocalData.saveState(state);
      showToast(window.ArahLocalI18n.getLanguage() === 'en' ? 'All notifications marked as read.' : 'Semua notifikasi ditandai sudah dibaca.');
    });

    // Favorite toggle across all cards
    $(document).on('click', '[data-fav-guide]', function (e) {
      e.preventDefault();
      toggleFavorite(Number($(this).attr('data-fav-guide')));
    });
    paintFavorites();

    // Open chat modal trigger
    $(document).on('click', '[data-open-chat]', function (e) {
      e.preventDefault();
      openChatModal($(this).attr('data-open-chat'));
    });

    // Send chat message simulation
    $('#alChatForm').on('submit', function (e) {
      e.preventDefault();
      const $input = $('#alChatInput');
      const text = $.trim($input.val());
      if (!text) return;
      const state = window.ArahLocalData.loadState();
      if (!state.messages[activeChatGuideId]) state.messages[activeChatGuideId] = [];
      const now = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
      state.messages[activeChatGuideId].push({ from: 'user', text: text, time: now });
      window.ArahLocalData.saveState(state);
      $input.val('');
      renderChatMessages();

      // Simulated async guide reply
      setTimeout(function () {
        const s2 = window.ArahLocalData.loadState();
        const guide = window.ArahLocalData.getGuideById(activeChatGuideId);
        const reply = window.ArahLocalI18n.getLanguage() === 'en'
          ? 'Thanks for reaching out! I am available to customize your itinerary in ' + guide.city + '. Feel free to pick a slot on my booking page.'
          : 'Terima kasih pesannya! Saya siap membantu menyesuaikan rute perjalanan Anda di ' + guide.city + '. Silakan pilih slot jadwal di halaman pemesanan ya.';
        s2.messages[activeChatGuideId].push({ from: 'guide', text: reply, time: now });
        window.ArahLocalData.saveState(s2);
        renderChatMessages();
      }, 750);
    });

    // Support / Report form submission -> syncs directly to Admin Dashboard Reports!
    $('#alSupportForm').on('submit', function (e) {
      e.preventDefault();
      const category = $('#alSupportCategory').val();
      const subject = $.trim($('#alSupportSubject').val());
      const desc = $.trim($('#alSupportDesc').val());
      if (!subject || !desc) {
        showToast(window.ArahLocalI18n.getLanguage() === 'en' ? 'Please fill in all required fields.' : 'Harap lengkapi subjek dan deskripsi laporan.', 'error');
        return;
      }
      const state = window.ArahLocalData.loadState();
      state.adminReports.unshift({
        id: 'RPT-' + Math.floor(300 + Math.random() * 699),
        reporter: $('meta[name="al-user-name"]').attr('content') || state.user.name || 'Wisatawan',
        reported: subject,
        category: category,
        description: desc,
        date: new Date().toISOString().slice(0, 10),
        status: 'in_review'
      });
      window.ArahLocalData.saveState(state);
      $('#alSupportForm')[0].reset();
      const modalEl = document.getElementById('alSupportModal');
      if (modalEl && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
      showToast(window.ArahLocalI18n.getLanguage() === 'en' ? 'Support ticket submitted (frontend simulation).' : 'Laporan / pesan bantuan terkirim (simulasi frontend).');
    });

    // Dashboard mobile sidebar toggle
    $(document).on('click', '#alSidebarToggle', function () {
      $('#alDashboardSidebar').toggleClass('open');
      $('#alSidebarBackdrop').toggleClass('show');
    });
    $(document).on('click', '#alSidebarBackdrop', function () {
      $('#alDashboardSidebar').removeClass('open');
      $('#alSidebarBackdrop').removeClass('show');
    });
  });

  window.ArahLocalApp = {
    formatIDR: formatIDR,
    isFavorite: isFavorite,
    toggleFavorite: toggleFavorite,
    formatUSDApprox: formatUSDApprox,
    statusBadgeHTML: statusBadgeHTML,
    paymentLabel: paymentLabel,
    showToast: showToast,
    renderGuideCard: renderGuideCard,
    openChatModal: openChatModal
  };
})(window, window.jQuery);
