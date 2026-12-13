/**
 * ARAHLOCAL - Katalog Guide
 * Pencarian, filter, urutan, dan pagination diproses server (GuideController@index).
 * File ini hanya mengirim form GET saat filter berubah.
 */
(function (window, $) {
  'use strict';

  $(function () {
    const $form = $('#alGuidesFilterForm');
    if (!$form.length) return;

    function formatIDR(value) {
      const app = window.ArahLocalApp;
      return app && app.formatIDR
        ? app.formatIDR(value)
        : 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function submitForm() {
      $form.trigger('submit');
    }

    // Label tarif ikut bergerak saat slider digeser, form dikirim saat dilepas
    $('#filterMaxRate').on('input', function () {
      $('#filterMaxRateLabel').text(formatIDR(this.value) + ' /jam');
    });

    $('#filterMaxRate, #filterMinRating, #filterVerifiedOnly, #sortGuidesSelect, .js-filter-loc')
      .on('change', submitForm);

    $('.js-filter-gender').on('click', function () {
      $('#filterGender').val($(this).attr('data-gender'));
      submitForm();
    });

    // Parameter yang masih bernilai default tidak ikut dikirim agar URL tetap bersih
    $form.on('submit', function () {
      if (!$.trim($('#filterKeyword').val())) {
        $('#filterKeyword').prop('disabled', true);
      }
      if ($('#filterGender').val() === 'all') {
        $('#filterGender').prop('disabled', true);
      }
      if (Number($('#filterMinRating').val()) === 0) {
        $('#filterMinRating').prop('disabled', true);
      }
      if (Number($('#filterMaxRate').val()) >= Number($('#filterMaxRate').attr('max'))) {
        $('#filterMaxRate').prop('disabled', true);
      }
      if ($('#sortGuidesSelect').val() === 'rating_desc') {
        $('#sortGuidesSelect').prop('disabled', true);
      }
    });
  });
})(window, window.jQuery);