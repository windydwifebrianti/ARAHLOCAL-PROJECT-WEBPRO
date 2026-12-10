/**
 * ARAHLOCAL — Find a Guide Interactive Search, Filter, Sort & Pagination Engine
 */
(function (window, $) {
  'use strict';

  const PER_PAGE = 6;
  let currentPage = 1;
  let selectedGender = 'all';

  function readUrlParams() {
    const params = new URLSearchParams(window.location.search);
    const dest = params.get('dest');
    const date = params.get('date');
    const guests = params.get('guests');
    if (dest) $('#filterKeyword').val(dest);
    if (date) $('#filterDate').val(date);
    if (guests) $('#filterGuests').val(guests);
  }

  function getFilteredGuides() {
    const all = window.ArahLocalData.GUIDES.slice();
    const keyword = $.trim($('#filterKeyword').val()).toLowerCase();
    const maxRate = Number($('#filterMaxRate').val()) || 500000;
    const minRating = Number($('#filterMinRating').val()) || 0;
    const verifiedOnly = $('#filterVerifiedOnly').is(':checked');

    const locs = $('.js-filter-loc:checked').map(function () { return $(this).val().toLowerCase(); }).get();
    const langs = $('.js-filter-lang:checked').map(function () { return $(this).val(); }).get();
    const interests = $('.js-filter-interest:checked').map(function () { return $(this).val(); }).get();

    let filtered = all.filter(function (g) {
      if (keyword) {
        const hay = [
          g.name, g.city, g.province, g.region, g.license,
          g.headline.id, g.headline.en, g.shortBio.id, g.shortBio.en,
          g.languages.join(' '), g.interests.join(' ')
        ].join(' ').toLowerCase();
        if (hay.indexOf(keyword) === -1) return false;
      }
      if (g.hourlyRate > maxRate) return false;
      if (g.rating < minRating) return false;
      if (verifiedOnly && !g.verified) return false;
      if (selectedGender !== 'all' && g.gender !== selectedGender) return false;

      if (locs.length) {
        const reg = (g.region + ' ' + g.province + ' ' + g.city).toLowerCase();
        const matchLoc = locs.some(function (l) { return reg.indexOf(l) !== -1; });
        if (!matchLoc) return false;
      }
      if (langs.length) {
        const matchLang = langs.every(function (l) { return g.languages.indexOf(l) !== -1; });
        if (!matchLang) return false;
      }
      if (interests.length) {
        const matchInt = interests.some(function (it) { return g.interests.indexOf(it) !== -1; });
        if (!matchInt) return false;
      }
      return true;
    });

    const sortVal = $('#sortGuidesSelect').val();
    if (sortVal === 'price_asc') {
      filtered.sort(function (a, b) { return a.hourlyRate - b.hourlyRate; });
    } else if (sortVal === 'price_desc') {
      filtered.sort(function (a, b) { return b.hourlyRate - a.hourlyRate; });
    } else {
      filtered.sort(function (a, b) { return b.rating - a.rating; });
    }
    return filtered;
  }

  function renderCatalog() {
    const i18n = window.ArahLocalI18n;
    const app = window.ArahLocalApp;
    const list = getFilteredGuides();
    const total = list.length;
    const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
    if (currentPage > totalPages) currentPage = 1;

    const start = (currentPage - 1) * PER_PAGE;
    const pageItems = list.slice(start, start + PER_PAGE);

    $('#filterMaxRateLabel').text(app.formatIDR($('#filterMaxRate').val()) + ' ' + i18n.t('common.per_hour'));
    $('#alResultCountText').text(
      i18n.t('guides.showing') + ' ' + pageItems.length + ' ' + i18n.t('guides.of') + ' ' + total + ' ' + i18n.t('guides.guides_unit')
    );

    if (!total) {
      $('#alGuidesGrid').empty();
      $('#alGuidesEmpty').removeClass('d-none');
      $('#alGuidesPagination').empty();
      return;
    }

    $('#alGuidesEmpty').addClass('d-none');
    const html = pageItems.map(function (g) {
      return '<div class="col-md-6 col-xl-4">' + app.renderGuideCard(g) + '</div>';
    }).join('');
    $('#alGuidesGrid').html(html);

    // Pagination buttons
    let pagHtml = '';
    if (totalPages > 1) {
      pagHtml += '<button type="button" class="al-page-btn" data-page="' + Math.max(1, currentPage - 1) + '" aria-label="Prev"><i class="bi bi-chevron-left"></i></button>';
      for (let p = 1; p <= totalPages; p++) {
        pagHtml += '<button type="button" class="al-page-btn ' + (p === currentPage ? 'active' : '') + '" data-page="' + p + '">' + p + '</button>';
      }
      pagHtml += '<button type="button" class="al-page-btn" data-page="' + Math.min(totalPages, currentPage + 1) + '" aria-label="Next"><i class="bi bi-chevron-right"></i></button>';
    }
    $('#alGuidesPagination').html(pagHtml);
  }

  function resetAllFilters() {
    $('#filterKeyword').val('');
    $('#filterMaxRate').val(350000);
    $('#filterMinRating').val(0);
    $('#filterVerifiedOnly').prop('checked', false);
    $('.js-filter-loc, .js-filter-lang, .js-filter-interest').prop('checked', false);
    selectedGender = 'all';
    $('.js-filter-gender').removeClass('btn-al-primary').addClass('btn-al-cream');
    $('.js-filter-gender[data-gender="all"]').removeClass('btn-al-cream').addClass('btn-al-primary');
    currentPage = 1;
    renderCatalog();
  }

  $(function () {
    readUrlParams();
    renderCatalog();

    $('#alGuidesSearchForm').on('submit', function (e) {
      e.preventDefault();
      currentPage = 1;
      renderCatalog();
    });

    $('#filterKeyword').on('input', function () {
      currentPage = 1;
      renderCatalog();
    });

    $('#filterMaxRate, #filterMinRating, #filterVerifiedOnly, #sortGuidesSelect, .js-filter-loc, .js-filter-lang, .js-filter-interest').on('change input', function () {
      currentPage = 1;
      renderCatalog();
    });

    $('.js-filter-gender').on('click', function () {
      selectedGender = $(this).attr('data-gender');
      $('.js-filter-gender').removeClass('btn-al-primary').addClass('btn-al-cream');
      $(this).removeClass('btn-al-cream').addClass('btn-al-primary');
      currentPage = 1;
      renderCatalog();
    });

    $('#alResetFiltersBtn, .js-reset-empty').on('click', resetAllFilters);

    $(document).on('click', '#alGuidesPagination [data-page]', function () {
      currentPage = Number($(this).attr('data-page')) || 1;
      renderCatalog();
      window.scrollTo({ top: 140, behavior: 'smooth' });
    });

    window.addEventListener('arahlocal:langchange', renderCatalog);
  });
})(window, window.jQuery);
