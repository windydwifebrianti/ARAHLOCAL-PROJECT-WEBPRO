/**
 * ARAHLOCAL — Homepage Interactive Renderer
 */
(function (window, $) {
  'use strict';

  function renderHomeSections() {
    const i18n = window.ArahLocalI18n;
    const app = window.ArahLocalApp;
    const data = window.ArahLocalData;

    // 1. Render 8 Popular Destinations
    const destHtml = data.DESTINATIONS.map(function (d) {
      return (
        '<div class="col-6 col-md-4 col-lg-3">' +
          '<a href="/guides?dest=' + encodeURIComponent(d.name) + '" class="al-dest-card text-decoration-none">' +
            '<img src="' + d.image + '" alt="' + d.name + '" loading="lazy">' +
            '<div class="al-dest-overlay">' +
              '<div class="d-flex justify-content-between align-items-start">' +
                '<span class="badge bg-dark bg-opacity-50 fw-semibold rounded-pill">' + d.timezone.split(' ')[0] + '</span>' +
                '<span class="badge bg-white text-al-primary fw-bold rounded-pill">' + d.guideCount + ' ' + i18n.t('guides.guides_unit') + '</span>' +
              '</div>' +
              '<div>' +
                '<h5 class="text-white mb-1 fs-5">' + d.name + '</h5>' +
                '<div class="small text-white-50 mb-1" style="line-height:1.3;">' + i18n.pick(d.tagline) + '</div>' +
                '<div class="small fw-semibold text-white">' + app.formatIDR(d.startRate) + i18n.t('common.per_hour') + '</div>' +
              '</div>' +
            '</div>' +
          '</a>' +
        '</div>'
      );
    }).join('');
    $('#alHomeDestinations').html(destHtml);

    // 2. Render Top 6 Featured Guides
    const featured = data.GUIDES.slice(0, 6);
    const guidesHtml = featured.map(function (g) {
      return '<div class="col-md-6 col-lg-4">' + app.renderGuideCard(g) + '</div>';
    }).join('');
    $('#alHomeFeaturedGuides').html(guidesHtml);
  }

  $(function () {
    renderHomeSections();
    window.addEventListener('arahlocal:langchange', renderHomeSections);
  });
})(window, window.jQuery);
