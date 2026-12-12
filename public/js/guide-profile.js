/**
 * ARAHLOCAL — Guide Profile Interactive Controller
 */
(function (window, $) {
  'use strict';

  let currentGuide = null;
  let selectedHours = 4;
  let selectedSlot = '08:00 - 12:00';
  let guestCount = 2;

  // ---- Ketersediaan NYATA dari backend (menggantikan weeklySlots mock) ----
  const availability = { loaded: false, error: false, days: [] };

  function guideIdFromPage() {
    return $('#alGuideProfileRoot').attr('data-guide-id') || '1';
  }

  function renderAvailabilityGrid() {
    const i18n = window.ArahLocalI18n;
    const $grid = $('#gpWeeklyGrid');
    if (!$grid.length) return;

    if (!availability.loaded) {
      $grid.html('<div class="col-12 small text-al-muted">Memuat ketersediaan...</div>');
      return;
    }

    if (availability.error || !availability.days.length) {
      $grid.html('<div class="col-12 small text-danger">Ketersediaan belum dapat dimuat. Muat ulang halaman untuk mencoba lagi.</div>');
      return;
    }

    const activeDate = $('#bpDateInput').val();
    const lang = i18n.getLanguage() === 'en' ? 'en-US' : 'id-ID';

    $grid.html(availability.days.map(function (d) {
      const ok = d.status === 'available';
      const selected = ok && d.date === activeDate;
      const dayLabel = new Date(d.date + 'T00:00:00').toLocaleDateString(lang, { weekday: 'short' });
      const stateLabel = ok ? i18n.t('common.available') : (d.status === 'off' ? 'Libur' : i18n.t('common.booked'));
      return (
        '<div class="col">' +
          '<button type="button" class="al-day-pill ' + (ok ? '' : 'is-booked') + ' ' + (selected ? 'is-selected' : '') + '" ' +
            (ok ? 'data-pick-date="' + d.date + '"' : 'disabled') + '>' +
            '<div class="text-uppercase" style="font-size:11px;opacity:.8;">' + dayLabel + '</div>' +
            '<div class="fw-bold fs-5">' + d.day_number + '</div>' +
            '<div style="font-size:10.5px;">' + stateLabel + '</div>' +
          '</button>' +
        '</div>'
      );
    }).join(''));
  }

  function loadAvailability() {
    availability.loaded = false;
    availability.error = false;
    renderAvailabilityGrid();

    const url = '/guides/' + encodeURIComponent(guideIdFromPage()) + '/availability?duration=' + selectedHours;

    return fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
      })
      .then(function (data) {
        availability.days = data.days || [];
        availability.loaded = true;

        const available = availability.days.filter(function (d) { return d.status === 'available'; });
        const $date = $('#bpDateInput');

        if (availability.days.length) { $date.attr('min', availability.days[0].date); }

        // Pastikan tanggal yang terpilih benar-benar tersedia.
        const stillValid = available.some(function (d) { return d.date === $date.val(); });
        if (!stillValid && available.length) { $date.val(available[0].date); }

        renderAvailabilityGrid();
        updateBookingCalculation();
      })
      .catch(function () {
        availability.loaded = true;
        availability.error = true;
        renderAvailabilityGrid();
      });
  }

  function updateBookingCalculation() {
    if (!currentGuide) return;
    const app = window.ArahLocalApp;
    const addon = $('#bpAddonCheck').is(':checked') ? 400000 : 0;
    const guideFee = currentGuide.hourlyRate * selectedHours;
    const platformFee = Math.round(guideFee * 0.05);
    const total = guideFee + platformFee + addon;

    $('#bpHoursText').text(selectedHours);
    $('#bpGuideFee').text(app.formatIDR(guideFee));
    $('#bpPlatformFee').text(app.formatIDR(platformFee));
    $('#bpAddonRow').toggleClass('d-none', addon === 0);
    $('#bpTotalIDR').text(app.formatIDR(total));
    $('#bpTotalUSD').text(app.formatUSDApprox(total));

    const date = $('#bpDateInput').val() || new Date().toISOString().slice(0, 10);
    const qs = $.param({
      date: date,
      hours: selectedHours,
      slot: selectedSlot,
      guests: guestCount,
      addon: addon > 0 ? 1 : 0
    });
    $('#bpProceedBookingBtn').attr('href', '/booking/' + currentGuide.id + '?' + qs);
  }

  function renderGuideProfile() {
    const id = $('#alGuideProfileRoot').attr('data-guide-id') || '1';
    const data = window.ArahLocalData;
    const i18n = window.ArahLocalI18n;
    const app = window.ArahLocalApp;
    const state = data.loadState();

    currentGuide = data.getGuideById(id);
    const g = currentGuide;
    document.title = g.name + ' — ARAHLOCAL';

    $('#gpBreadcrumbName, #gpName').text(g.name);
    $('#gpLicenseBadge').text(g.license);
    $('#gpHeadlineBadge').text(i18n.pick(g.headline));
    $('#gpVerifiedDot').toggle(g.verified);
    $('#gpRating, #gpReviewScoreBig').text(g.rating.toFixed(2));
    $('#gpReviewCount').text(g.reviewCount);
    $('#gpReviewCountBig').text(g.reviewCount + ' ' + i18n.t('common.reviews'));
    $('#gpRegion').text(g.region);
    $('#gpTimezone').text(g.timezone);
    $('#gpResponse').text(g.responseTime);
    $('#gpExpYears').text(g.experienceYears);
    $('#gpAvatarImg').attr('src', g.photo);
    $('#gpCoverImg').attr('src', g.coverPhoto);
    $('#gpSecondCoverImg').attr('src', g.gallery[0] || g.coverPhoto);
    $('#gpQuote').text(i18n.pick(g.quote));
    $('#gpOverview').text(i18n.pick(g.overview));
    $('#gpChatTopBtn, #bpChatBtn').attr('data-open-chat', g.id);

    // Rate
    $('#bpRateIDR').text(app.formatIDR(g.hourlyRate));
    $('#bpRateUSD').text('approx. ' + app.formatUSDApprox(g.hourlyRate) + ' ' + i18n.t('common.per_hour'));

    // Save state
    const isFav = state.favorites.indexOf(g.id) !== -1;
    $('#gpSaveBtn i').attr('class', isFav ? 'bi bi-heart-fill text-danger' : 'bi bi-heart');
    $('#gpSaveText').text(isFav ? i18n.t('profile_guide.saved') : i18n.t('profile_guide.save'));

    // Languages
    $('#gpLanguagePills').html(g.languages.map(function (l) {
      return '<span class="al-badge al-badge-cream"><i class="bi bi-translate text-al-secondary"></i>' + l + '</span>';
    }).join(''));

    // Specialties
    $('#gpSpecialtiesWrap').html(g.specialties.map(function (s) {
      return '<span class="al-guide-tag"><i class="bi bi-compass"></i>' + i18n.pick(s) + '</span>';
    }).join(''));

    // Gallery
    $('#gpGalleryGrid').html(g.gallery.map(function (imgUrl) {
      return (
        '<div class="col-6 col-md-4">' +
          '<a href="#" class="d-block rounded-3 overflow-hidden js-lightbox-img" data-img="' + imgUrl + '" style="aspect-ratio:4/3;">' +
            '<img src="' + imgUrl + '" alt="Field journal" class="w-100 h-100" style="object-fit:cover;">' +
          '</a>' +
        '</div>'
      );
    }).join(''));

    // Certifications
    $('#gpCertsGrid').html(g.certifications.map(function (c) {
      return (
        '<div class="col-md-6">' +
          '<div class="p-3 rounded-3 bg-al-cream border border-al h-100 d-flex gap-3">' +
            '<div class="al-kpi-icon flex-shrink-0"><i class="bi bi-patch-check"></i></div>' +
            '<div><div class="fw-bold small text-al-primary">' + i18n.pick(c.title) + '</div><div class="small text-al-muted">' + c.detail + '</div></div>' +
          '</div>' +
        '</div>'
      );
    }).join(''));

    // Inclusions & Exclusions
    $('#gpInclusionsList').html(g.inclusions.map(function (x) {
      return '<li class="d-flex gap-2"><i class="bi bi-check2 text-al-primary fw-bold"></i><span>' + i18n.pick(x) + '</span></li>';
    }).join(''));
    $('#gpExclusionsList').html(g.exclusions.map(function (x) {
      return '<li class="d-flex gap-2"><i class="bi bi-x text-danger fw-bold"></i><span>' + i18n.pick(x) + '</span></li>';
    }).join(''));

    // Jadwal ketersediaan: data nyata dari backend (di-cache, tidak fetch ulang tiap render)
    renderAvailabilityGrid();

    // Reviews
    const guideReviews = state.reviews.filter(function (r) { return Number(r.guideId) === Number(g.id); });
    const displayReviews = guideReviews.length ? guideReviews : state.reviews.slice(0, 2);
    $('#gpReviewsList').html(displayReviews.map(function (r) {
      const stars = '<i class="bi bi-star-fill al-rating-star"></i>'.repeat(r.rating);
      return (
        '<div class="p-3 rounded-3 bg-al-cream-soft border border-al">' +
          '<div class="d-flex justify-content-between align-items-start gap-2 mb-2">' +
            '<div class="d-flex align-items-center gap-2">' +
              '<img src="' + r.avatar + '" alt="' + r.author + '" class="rounded-circle" style="width:38px;height:38px;object-fit:cover;">' +
              '<div>' +
                '<div class="fw-bold small">' + r.author + ' <span class="text-al-muted fw-normal">• ' + r.country + '</span></div>' +
                '<div class="text-al-muted" style="font-size:11.5px;">' + r.date + ' • ' + r.tag + '</div>' +
              '</div>' +
            '</div>' +
            '<div class="small">' + stars + '</div>' +
          '</div>' +
          '<p class="small text-al-muted mb-0">“' + r.text + '”</p>' +
          (r.reply ? '<div class="mt-2 p-2 rounded-2 bg-white border-start border-3 small" style="border-color:var(--al-primary)!important;"><strong class="text-al-primary">' + g.name + ':</strong> ' + r.reply + '</div>' : '') +
        '</div>'
      );
    }).join(''));

    // Similar Guides
    const similar = data.GUIDES.filter(function (x) { return x.id !== g.id; }).slice(0, 3);
    $('#gpSimilarGrid').html(similar.map(function (s) {
      return (
        '<div class="col-md-4">' +
          '<a href="/guides/' + s.id + '" class="d-flex align-items-center gap-3 p-3 rounded-3 bg-al-cream-soft border border-al text-decoration-none text-dark h-100">' +
            '<img src="' + s.photo + '" alt="' + s.name + '" class="rounded-3 flex-shrink-0" style="width:54px;height:54px;object-fit:cover;">' +
            '<div class="min-w-0">' +
              '<div class="fw-bold small text-truncate">' + s.name + '</div>' +
              '<div class="text-al-muted text-truncate" style="font-size:11.5px;">' + s.region + '</div>' +
              '<div class="small fw-semibold text-al-primary"><i class="bi bi-star-fill al-rating-star me-1"></i>' + s.rating.toFixed(2) + ' • ' + app.formatIDR(s.hourlyRate) + '</div>' +
            '</div>' +
          '</a>' +
        '</div>'
      );
    }).join(''));

    updateBookingCalculation();
  }

  $(function () {
    renderGuideProfile();
    loadAvailability();

    $(document).on('click', '[data-pick-date]', function () {
      const picked = $(this).attr('data-pick-date');
      $('#bpDateInput').val(picked);
      $('.al-day-pill').removeClass('is-selected');
      $(this).addClass('is-selected');
      updateBookingCalculation();
    });

    $('#bpDateInput, #bpAddonCheck').on('change', updateBookingCalculation);

    $('.js-bp-duration').on('click', function () {
      selectedHours = Number($(this).attr('data-hours')) || 4;
      selectedSlot = $(this).attr('data-slot') || '08:00 - 12:00';
      $('.js-bp-duration').removeClass('btn-al-primary').addClass('btn-al-cream');
      $(this).removeClass('btn-al-cream').addClass('btn-al-primary');
      updateBookingCalculation();
      loadAvailability();
    });

    $('#bpGuestMinus').on('click', function () {
      if (guestCount > 1) { guestCount--; $('#bpGuestCount').text(guestCount); updateBookingCalculation(); }
    });
    $('#bpGuestPlus').on('click', function () {
      if (guestCount < 6) { guestCount++; $('#bpGuestCount').text(guestCount); updateBookingCalculation(); }
    });

    $('#gpShareBtn').on('click', function () {
      if (navigator.clipboard) navigator.clipboard.writeText(window.location.href).catch(function () {});
      window.ArahLocalApp.showToast(window.ArahLocalI18n.getLanguage() === 'en' ? 'Guide profile link copied!' : 'Tautan profil pemandu disalin!');
    });

    $('#gpSaveBtn').on('click', function () {
      const state = window.ArahLocalData.loadState();
      const idx = state.favorites.indexOf(currentGuide.id);
      if (idx === -1) {
        state.favorites.push(currentGuide.id);
        window.ArahLocalApp.showToast('Pemandu disimpan ke favorit.');
      } else {
        state.favorites.splice(idx, 1);
        window.ArahLocalApp.showToast('Pemandu dihapus dari favorit.', 'warning');
      }
      window.ArahLocalData.saveState(state);
      renderGuideProfile();
    });

    $(document).on('click', '.js-lightbox-img', function (e) {
      e.preventDefault();
      $('#gpLightboxImg').attr('src', $(this).attr('data-img'));
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('gpLightboxModal')).show();
    });

    window.addEventListener('arahlocal:langchange', renderGuideProfile);
  });
})(window, window.jQuery);
