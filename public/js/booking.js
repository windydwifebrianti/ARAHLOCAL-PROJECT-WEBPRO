/**
 * ARAHLOCAL — Halaman Checkout Booking (milik Azma)
 *
 * Seluruh data jadwal, harga, dan status berasal dari backend Laravel.
 * JavaScript hanya menampilkan hasil; harga TIDAK dihitung di sini.
 *
 * Alur:
 *   1. kalender + jam dari server -> kuotasi harga server
 *   2. "Lanjutkan" membuat booking (slot ditahan) -> pilih metode -> tagihan
 *   3. status "lunas" hanya dari server (webhook/simulasi) melalui polling
 */
(function (window, $) {
  'use strict';

  var cfg = window.ARAH_BOOKING;
  var U = window.ArahBookingUtils;

  if (!cfg || !U || !$('#alCheckoutRoot').length) { return; }

  var state = {
    booking: null,
    payment: null,
    quoteOk: false,
    quoteSeq: 0,
    pollTimer: null,
    holdTimer: null,
    holdEnd: 0
  };

  /* ------------------------------ Util UI ------------------------------ */

  function showError(selector, message) {
    var $el = $(selector);
    if (!message) { $el.addClass('d-none').text(''); return; }
    $el.removeClass('d-none').text(message);
  }

  function setStep(num) {
    $('#coStep1, #coStep2, #coStep3').addClass('d-none');
    $('#coStep' + num).removeClass('d-none');
    $('.js-step-badge').each(function () {
      var s = Number($(this).attr('data-step'));
      $(this).toggleClass('al-badge-verified', s <= num).toggleClass('al-badge-cream', s > num);
    });
    window.scrollTo({ top: 100, behavior: 'smooth' });
  }

  function selectedDuration() { return Number($('#coDuration').val()) || 4; }

  function scheduleBody() {
    return {
      guide_id: cfg.guideId,
      date: $('#coDateVal').val(),
      start_time: $('#coStartTime').val(),
      duration_hours: selectedDuration(),
      guests: Number($('#coGuests').val()) || 1,
      include_transport: $('#coAddonCheck').is(':checked')
    };
  }

  function renderPricing(pricing, usd) {
    $('#coSumGuideFee').text(U.formatIDR(pricing.guide_fee));
    $('#coSumPlatformFee').text(U.formatIDR(pricing.service_fee));
    $('#coSumAddonRow').toggleClass('d-none', !pricing.transport_fee);
    $('#coSumAddonFee').text(U.formatIDR(pricing.transport_fee));
    $('#coSumTotal').text(U.formatIDR(pricing.total));
    $('#coSumUSD').text(usd != null ? '~$' + usd + ' USD' : '');
  }

  function renderSchedule(s) {
    $('#coSumDate').text(s.date_label || s.date);
    $('#coSumTime').text(s.start_time + ' - ' + s.end_time + ' ' + s.timezone_short);
    $('#coSumDuration').text(s.duration_hours + ' jam');
    $('#coSumGuests').text(s.guests + ' orang');
  }

  function resetSummary() {
    $('#coSumDate, #coSumTime, #coSumDuration, #coSumGuests, #coSumGuideFee, #coSumPlatformFee, #coSumTotal').text('-');
    $('#coSumUSD').text('');
    $('#coSumAddonRow').addClass('d-none');
  }

  /* ------------------------------ Langkah 1 ------------------------------ */

  function loadCalendar(preferredDate) {
    var $grid = $('#coCalendarGrid');
    $grid.html('<div class="col-12 small text-al-muted">Memuat ketersediaan...</div>');
    $('#coDateVal').val('');
    resetStartTimes('Pilih tanggal terlebih dahulu');
    setQuoteState(false);

    return U.request('GET', cfg.routes.calendar + '?duration=' + selectedDuration()).then(function (data) {
      var html = data.days.map(function (d) {
        var ok = d.status === 'available';
        return '<div class="col">' +
          '<button type="button" class="al-day-pill ' + (ok ? '' : 'is-booked') + '" ' +
            (ok ? 'data-co-date="' + U.escapeHTML(d.date) + '"' : 'disabled') + '>' +
            '<div style="font-size:11px;opacity:.8;">' + U.escapeHTML(d.day_label) + '</div>' +
            '<div class="fw-bold fs-5">' + d.day_number + '</div>' +
            '<div style="font-size:10.5px;">' + U.escapeHTML(d.month_label) + ' · ' + U.escapeHTML(d.status_label) + '</div>' +
          '</button></div>';
      }).join('');
      $grid.html(html);

      var pick = null;
      data.days.forEach(function (d) {
        if (pick === null && d.status === 'available' && d.date === preferredDate) { pick = d.date; }
      });
      if (pick === null) {
        data.days.forEach(function (d) { if (pick === null && d.status === 'available') { pick = d.date; } });
      }

      if (pick) {
        return selectDate(pick);
      }
      showError('#coStep1Error', 'Belum ada jadwal tersedia untuk durasi ini dalam beberapa hari ke depan. Coba durasi lebih singkat.');
    }).catch(function (e) {
      $grid.html('');
      showError('#coStep1Error', e.message);
    });
  }

  function resetStartTimes(label) {
    $('#coStartTime').prop('disabled', true).html('<option value="">' + U.escapeHTML(label) + '</option>');
  }

  function selectDate(date, preferredTime) {
    $('#coDateVal').val(date);
    $('.al-day-pill').removeClass('is-selected');
    $('.al-day-pill[data-co-date="' + date + '"]').addClass('is-selected');
    showError('#coStep1Error', '');

    return U.request('GET', cfg.routes.slots + '?date=' + encodeURIComponent(date) + '&duration=' + selectedDuration())
      .then(function (data) {
        if (!data.slots.length) {
          resetStartTimes('Tidak ada jam tersedia');
          setQuoteState(false);
          return;
        }
        var options = data.slots.map(function (s) {
          return '<option value="' + U.escapeHTML(s.time) + '">' + U.escapeHTML(s.time) + ' – ' + U.escapeHTML(s.end) + '</option>';
        }).join('');
        $('#coStartTime').prop('disabled', false).html(options);

        if (preferredTime) { $('#coStartTime').val(preferredTime); }
        return refreshQuote();
      })
      .catch(function (e) { showError('#coStep1Error', e.message); });
  }

  function setQuoteState(ok) {
    state.quoteOk = ok;
    $('#coGoStep2Btn').prop('disabled', !ok);
  }

  function refreshQuote() {
    var body = scheduleBody();
    if (!body.date || !body.start_time) { setQuoteState(false); return Promise.resolve(); }

    var seq = ++state.quoteSeq;
    setQuoteState(false);

    return U.request('POST', cfg.routes.quote, body).then(function (data) {
      if (seq !== state.quoteSeq) { return; } // permintaan lama diabaikan
      showError('#coStep1Error', '');
      var schedule = data.schedule;
      schedule.date_label = body.date;
      renderSchedule(schedule);
      renderPricing(data.pricing, data.usd_estimate);
      setQuoteState(true);
    }).catch(function (e) {
      if (seq !== state.quoteSeq) { return; }
      showError('#coStep1Error', e.message);
      resetSummary();
    });
  }

  /* ------------------------------ Langkah 2 ------------------------------ */

  function startHoldTimer(secondsLeft) {
    window.clearInterval(state.holdTimer);
    state.holdEnd = Date.now() + secondsLeft * 1000;

    function tick() {
      var left = (state.holdEnd - Date.now()) / 1000;
      $('#coHoldTimer').text(U.formatCountdown(left));
      if (left <= 0) {
        window.clearInterval(state.holdTimer);
        stopPolling();
        U.toast('Waktu pembayaran habis. Jadwal dilepas, silakan pilih ulang.', 'warning');
        window.setTimeout(function () { window.location.reload(); }, 1500);
      }
    }
    state.holdTimer = window.setInterval(tick, 1000);
    tick();
  }

  function enterPaymentStep(booking) {
    state.booking = booking;
    renderSchedule({
      date_label: booking.date_label,
      start_time: booking.start_time,
      end_time: booking.end_time,
      timezone_short: booking.timezone_short,
      duration_hours: booking.duration_hours,
      guests: booking.guests
    });
    renderPricing(booking.pricing, null);
    $('#coSumUSD').text('');
    showError('#coStep2Error', '');
    showMethods();
    setStep(2);
    startHoldTimer(booking.seconds_left || 0);
  }

  function createBooking() {
    var body = scheduleBody();
    body.meeting_point = $.trim($('#coMeetingPoint').val());
    body.notes = $.trim($('#coNotes').val());

    if (!body.meeting_point) {
      showError('#coStep1Error', 'Harap isi titik temu terlebih dahulu.');
      return;
    }

    var $btn = $('#coGoStep2Btn').prop('disabled', true);

    U.request('POST', cfg.routes.store, body).then(function (data) {
      enterPaymentStep(data.booking);
    }).catch(function (e) {
      showError('#coStep1Error', e.message);
      // Jadwal mungkin baru saja diambil orang lain: segarkan kalender.
      if (e.status === 409) { loadCalendar(body.date); }
    }).then(function () {
      $btn.prop('disabled', !state.quoteOk);
    });
  }

  function showMethods() {
    stopPolling();
    state.payment = null;
    $('#coPaymentPanel').addClass('d-none');
    $('#coMethodsBox').removeClass('d-none');
    $('#coConfirmPayBtn').removeClass('d-none').prop('disabled', false);
  }

  function renderInstruction(payment) {
    var i = payment.instruction || {};
    var html = '';

    if (i.type === 'qr') {
      html = '<div class="small text-al-muted mb-1">Kode QR (simulasi)</div>' +
        '<div class="p-3 rounded-3 bg-white border border-al text-break" style="font-family:monospace;font-size:12px;">' + U.escapeHTML(i.qr_string) + '</div>';
    } else if (i.type === 'va') {
      html = '<div class="small text-al-muted mb-1">' + U.escapeHTML(i.bank || 'Virtual Account') + '</div>' +
        '<div class="p-3 rounded-3 bg-white border border-al fw-bold fs-5" style="letter-spacing:.08em;">' + U.escapeHTML(i.va_number) + '</div>';
    }
    if (i.note) { html += '<div class="small text-al-muted mt-2">' + U.escapeHTML(i.note) + '</div>'; }

    $('#coPayInstruction').html(html);
  }

  function createPayment() {
    if (!state.booking) { return; }
    if (!$('#coAgreePolicy').is(':checked')) {
      showError('#coStep2Error', 'Harap setujui kebijakan pembatalan sebelum melanjutkan.');
      return;
    }
    showError('#coStep2Error', '');

    var method = $('input[name="coPayMethod"]:checked').val();
    var $btn = $('#coConfirmPayBtn').prop('disabled', true);

    U.request('POST', cfg.routes.cancelBase + '/' + state.booking.code + '/payments', { method: method })
      .then(function (data) {
        state.payment = data.payment;
        $('#coPayMethodLabel').text(data.payment.method_label);
        $('#coPayCode').text(data.payment.code);
        $('#coPayAmount').text(data.payment.amount_formatted);
        renderInstruction(data.payment);
        $('#coSimBox').toggleClass('d-none', !data.payment.simulator);
        $('#coMethodsBox').addClass('d-none');
        $('#coConfirmPayBtn').addClass('d-none');
        $('#coPaymentPanel').removeClass('d-none');
        startPolling();
      })
      .catch(function (e) {
        showError('#coStep2Error', e.message);
        $btn.prop('disabled', false);
      });
  }

  /* ------------------------------ Polling & hasil ------------------------------ */

  function startPolling() {
    stopPolling();
    state.pollTimer = window.setInterval(checkStatus, 4000);
  }

  function stopPolling() {
    if (state.pollTimer) { window.clearInterval(state.pollTimer); state.pollTimer = null; }
  }

  function checkStatus() {
    if (!state.payment) { return; }
    U.request('GET', cfg.routes.paymentsBase + '/' + state.payment.code + '/status')
      .then(function (data) { handleOutcome(data); })
      .catch(function () { /* abaikan gangguan jaringan sesaat */ });
  }

  /** Satu-satunya tempat halaman memutuskan lanjut/gagal: berdasar respons SERVER. */
  function handleOutcome(data) {
    var booking = data.booking;
    var payment = data.payment;

    if (booking.status === 'confirmed' || booking.status === 'completed') {
      stopPolling();
      window.clearInterval(state.holdTimer);
      showConfirmation(booking, payment);
      return;
    }

    if (booking.status === 'expired' || booking.status === 'cancelled') {
      stopPolling();
      U.toast('Booking tidak lagi aktif. Silakan buat pemesanan baru.', 'warning');
      window.setTimeout(function () { window.location.href = cfg.routes.bookingsIndex; }, 1500);
      return;
    }

    if (payment.status === 'failed' || payment.status === 'expired') {
      stopPolling();
      showMethods();
      showError('#coStep2Error', 'Pembayaran belum berhasil. Silakan pilih metode dan coba lagi.');
    }
  }

  function simulate(outcome) {
    if (!state.payment) { return; }
    $('#coSimSuccessBtn, #coSimFailBtn').prop('disabled', true);

    U.request('POST', cfg.routes.paymentsBase + '/' + state.payment.code + '/simulate', { outcome: outcome })
      .then(function (data) { handleOutcome(data); })
      .catch(function (e) { showError('#coStep2Error', e.message); })
      .then(function () { $('#coSimSuccessBtn, #coSimFailBtn').prop('disabled', false); });
  }

  function showConfirmation(booking, payment) {
    $('#coDoneCode').text(booking.code);
    $('#coDoneGuide').text(booking.guide.name);
    $('#coDoneSchedule').text(booking.date_label + ' • ' + booking.start_time + '–' + booking.end_time + ' ' + booking.timezone_short);
    $('#coDoneMethod').text(payment.method_label);
    $('#coDoneTotal').text(booking.total_formatted);
    $('#coDoneDetailLink').attr('href', booking.urls.show);
    setStep(3);
    U.toast('Pembayaran diterima dan booking dikonfirmasi!');
  }

  /* ------------------------------ Kembali ke langkah 1 ------------------------------ */

  function backToStep1() {
    var booking = state.booking;
    stopPolling();
    window.clearInterval(state.holdTimer);

    function proceed() {
      state.booking = null;
      state.payment = null;
      setStep(1);
      loadCalendar($('#coDateVal').val());
    }

    if (!booking) { proceed(); return; }

    // Lepaskan slot yang ditahan agar bisa dipilih ulang.
    U.request('POST', cfg.routes.cancelBase + '/' + booking.code + '/cancel', { reason: 'Mengubah jadwal' })
      .then(proceed)
      .catch(function (e) { U.toast(e.message, 'error'); proceed(); });
  }

  /* ------------------------------ Init ------------------------------ */

  $(function () {
    try {
      $('#coLocalTz').text(Intl.DateTimeFormat().resolvedOptions().timeZone);
    } catch (e) {
      $('#coLocalTz').text('-');
    }

    // Mode lanjutkan pembayaran (?resume=KODE)
    if (cfg.resume) {
      enterPaymentStep(cfg.resume);
      return;
    }

    // Isi awal dari halaman profil guide (?date=&hours=&guests=&addon=)
    var pre = cfg.prefill || {};
    if (pre.hours && cfg.durations.indexOf(Number(pre.hours)) !== -1) { $('#coDuration').val(pre.hours); }
    if (pre.guests && Number(pre.guests) >= 1 && Number(pre.guests) <= cfg.maxGuests) { $('#coGuests').val(pre.guests); }
    if (pre.addon) { $('#coAddonCheck').prop('checked', true); }

    loadCalendar(pre.date);

    $(document).on('click', '[data-co-date]', function () { selectDate($(this).attr('data-co-date')); });
    $('#coDuration').on('change', function () { loadCalendar($('#coDateVal').val()); });
    $('#coStartTime, #coGuests, #coAddonCheck').on('change', refreshQuote);

    $('#coGoStep2Btn').on('click', createBooking);
  });

  // Tombol-tombol langkah 2 juga aktif pada mode resume.
  $(function () {
    $('#coConfirmPayBtn').on('click', createPayment);
    $('#coBackStep1Btn').on('click', function () {
      if (cfg.resume) { window.location.href = cfg.routes.bookingsIndex; return; }
      backToStep1();
    });
    $('#coChangeMethodBtn').on('click', showMethods);
    $('#coSimSuccessBtn').on('click', function () { simulate('success'); });
    $('#coSimFailBtn').on('click', function () { simulate('failed'); });

    $('input[name="coPayMethod"]').on('change', function () {
      $('input[name="coPayMethod"]').each(function () {
        $(this).closest('label').toggleClass('bg-al-cream-soft', this.checked).toggleClass('bg-white', !this.checked);
      });
    });
  });

})(window, window.jQuery);
