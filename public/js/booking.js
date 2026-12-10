/**
 * ARAHLOCAL — Interactive Booking & Payment Simulation Flow
 */
(function (window, $) {
  'use strict';

  let guide = null;

  function calcEndTime(startStr, hours) {
    const startH = parseInt((startStr || '08:00').split(':')[0], 10) || 8;
    const endH = Math.min(23, startH + hours);
    return String(endH).padStart(2, '0') + ':00';
  }

  function updateSummary() {
    if (!guide) return;
    const app = window.ArahLocalApp;
    const date = $('#coDateVal').val();
    const start = $('#coStartTime').val();
    const hours = Number($('#coDuration').val()) || 4;
    const guests = Number($('#coGuests').val()) || 2;
    const addon = $('#coAddonCheck').is(':checked') ? 400000 : 0;

    const end = calcEndTime(start, hours);
    const guideFee = guide.hourlyRate * hours;
    const platformFee = Math.round(guideFee * 0.05);
    const total = guideFee + platformFee + addon;

    $('#coSumDate').text(date);
    $('#coSumTime').text(start + ' - ' + end + ' ' + guide.timezone.split(' ')[0]);
    $('#coSumDuration').text(hours + ' jam');
    $('#coSumGuests').text(guests + ' orang');
    $('#coSumGuideFee').text(app.formatIDR(guideFee));
    $('#coSumPlatformFee').text(app.formatIDR(platformFee));
    $('#coSumAddonRow').toggleClass('d-none', addon === 0);
    $('#coSumTotal').text(app.formatIDR(total));
    $('#coSumUSD').text(app.formatUSDApprox(total));
  }

  function renderCalendar() {
    if (!guide) return;
    const state = window.ArahLocalData.loadState();
    const existingDates = state.bookings
      .filter(function (b) { return Number(b.guideId) === Number(guide.id) && b.status !== 'cancelled'; })
      .map(function (b) { return b.date; });

    const picked = $('#coDateVal').val();
    const html = guide.weeklySlots.map(function (s) {
      const booked = s.status === 'booked' || existingDates.indexOf(s.date) !== -1;
      const selected = !booked && s.date === picked;
      return (
        '<div class="col">' +
          '<button type="button" class="al-day-pill ' + (booked ? 'is-booked' : '') + ' ' + (selected ? 'is-selected' : '') + '" ' +
            (booked ? 'disabled' : 'data-co-date="' + s.date + '"') + '>' +
            '<div style="font-size:11px;opacity:.8;">' + s.day + '</div>' +
            '<div class="fw-bold fs-5">' + s.num + '</div>' +
            '<div style="font-size:10.5px;">' + (booked ? 'Terisi' : 'Tersedia') + '</div>' +
          '</button>' +
        '</div>'
      );
    }).join('');
    $('#coCalendarGrid').html(html);
  }

  function setStep(num) {
    $('#coStep1, #coStep2, #coStep3').addClass('d-none');
    $('#coStep' + num).removeClass('d-none');
    $('.js-step-badge').each(function () {
      const s = Number($(this).attr('data-step'));
      $(this).toggleClass('al-badge-verified', s <= num).toggleClass('al-badge-cream', s > num);
    });
    window.scrollTo({ top: 100, behavior: 'smooth' });
  }

  $(function () {
    const id = $('#alCheckoutRoot').attr('data-guide-id') || '1';
    guide = window.ArahLocalData.getGuideById(id);

    // Pre-fill query params if coming from Guide Profile
    const params = new URLSearchParams(window.location.search);
    if (params.get('date')) $('#coDateVal').val(params.get('date'));
    if (params.get('hours')) $('#coDuration').val(params.get('hours'));
    if (params.get('guests')) $('#coGuests').val(params.get('guests'));
    if (params.get('addon') === '1') $('#coAddonCheck').prop('checked', true);

    $('#coGuidePhoto').attr('src', guide.photo);
    $('#coGuideName').text(guide.name);
    $('#coGuideRegion').text(guide.region);
    $('#coGuideRating').text(guide.rating.toFixed(2));
    $('#coTimezoneText').text(guide.timezone);
    $('#coDoneChatBtn').attr('data-open-chat', guide.id);

    try {
      $('#coLocalTz').text(Intl.DateTimeFormat().resolvedOptions().timeZone);
    } catch (e) {
      $('#coLocalTz').text('Asia/Jakarta');
    }

    // Ensure picked date is not booked
    const availSlot = guide.weeklySlots.find(function (s) { return s.status === 'available'; });
    if (availSlot && !params.get('date')) $('#coDateVal').val(availSlot.date);

    renderCalendar();
    updateSummary();

    $(document).on('click', '[data-co-date]', function () {
      $('#coDateVal').val($(this).attr('data-co-date'));
      $('.al-day-pill').removeClass('is-selected');
      $(this).addClass('is-selected');
      updateSummary();
    });

    $('#coStartTime, #coDuration, #coGuests, #coAddonCheck').on('change', updateSummary);

    $('#coGoStep2Btn').on('click', function () {
      if (!$.trim($('#coMeetingPoint').val())) {
        window.ArahLocalApp.showToast('Harap isi lokasi titik temu terlebih dahulu.', 'error');
        return;
      }
      setStep(2);
    });

    $('#coBackStep1Btn').on('click', function () { setStep(1); });

    $('#coConfirmPayBtn').on('click', function () {
      if (!$('#coAgreePolicy').is(':checked')) {
        window.ArahLocalApp.showToast('Harap setujui kebijakan pembatalan sebelum melanjutkan.', 'error');
        return;
      }

      const start = $('#coStartTime').val();
      const hours = Number($('#coDuration').val()) || 4;
      const end = calcEndTime(start, hours);
      const guests = Number($('#coGuests').val()) || 2;
      const addonFee = $('#coAddonCheck').is(':checked') ? 400000 : 0;
      const guideFee = guide.hourlyRate * hours;
      const platformFee = Math.round(guideFee * 0.05);
      const total = guideFee + platformFee + addonFee;
      const method = $('input[name="coPayMethod"]:checked').val() || 'QRIS (Simulasi)';
      const bookingCode = 'BOOK-ARH-' + Math.floor(10000 + Math.random() * 89999);
      const dateVal = $('#coDateVal').val();
      const slotStr = start + ' - ' + end + ' ' + guide.timezone.split(' ')[0];

      const state = window.ArahLocalData.loadState();
      state.bookings.unshift({
        id: bookingCode,
        guideId: guide.id,
        guideName: guide.name,
        guidePhoto: guide.photo,
        destination: guide.region,
        date: dateVal,
        timeSlot: slotStr,
        durationHours: hours,
        guests: guests,
        addonTransport: addonFee > 0,
        guideFee: guideFee,
        platformFee: platformFee,
        addonFee: addonFee,
        total: total,
        status: 'pending',
        paymentStatus: 'paid',
        paymentMethod: method,
        meetingPoint: $.trim($('#coMeetingPoint').val()),
        notes: $.trim($('#coNotes').val()),
        reviewed: false,
        travelerName: state.user.name || 'Raditya Pratama'
      });

      state.notifications.unshift({
        id: 'N' + Date.now(),
        title: { id: 'Pembayaran Simulasi Berhasil', en: 'Simulated Payment Successful' },
        body: { id: 'Booking ' + bookingCode + ' dengan ' + guide.name + ' telah dibuat dan menunggu konfirmasi pemandu.', en: 'Booking ' + bookingCode + ' with ' + guide.name + ' created and awaiting confirmation.' },
        time: 'Baru saja',
        read: false
      });

      window.ArahLocalData.saveState(state);

      $('#coDoneCode').text(bookingCode);
      $('#coDoneGuide').text(guide.name);
      $('#coDoneSchedule').text(dateVal + ' • ' + slotStr);
      $('#coDoneMethod').text(method);
      $('#coDoneTotal').text(window.ArahLocalApp.formatIDR(total));

      setStep(3);
      window.ArahLocalApp.showToast('Simulasi pembayaran & booking berhasil dicatat!');
    });
  });
})(window, window.jQuery);
