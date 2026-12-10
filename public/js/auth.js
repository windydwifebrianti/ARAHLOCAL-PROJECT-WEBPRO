/**
 * ARAHLOCAL — Login & Sign Up Frontend Validation & Simulation
 */
(function (window, $) {
  'use strict';

  $(function () {
    // Show / Hide Password toggle
    $(document).on('click', '.js-toggle-pw', function () {
      const target = $($(this).attr('data-target'));
      const isPw = target.attr('type') === 'password';
      target.attr('type', isPw ? 'text' : 'password');
      $(this).find('i').attr('class', isPw ? 'bi bi-eye-slash' : 'bi bi-eye');
    });

    // Check URL param ?role=guide on Register page
    const params = new URLSearchParams(window.location.search);
    if (params.get('role') === 'guide' && $('.js-reg-role[data-role="guide"]').length) {
      setTimeout(function () { $('.js-reg-role[data-role="guide"]').trigger('click'); }, 20);
    }

    // Role switcher on Sign Up
    $('.js-reg-role').on('click', function () {
      const role = $(this).attr('data-role');
      $('#regRoleInput').val(role);
      $('.js-reg-role').removeClass('btn-al-primary').addClass('btn-al-cream');
      $(this).removeClass('btn-al-cream').addClass('btn-al-primary');
      $('#regGuideExtras').toggleClass('d-none', role !== 'guide');
    });

    // Password strength live checks on Register
    function checkPasswordRules() {
      const pw = $('#regPassword').val() || '';
      const confirm = $('#regConfirmPassword').val() || '';
      const okLen = pw.length >= 8;
      const okUpper = /[A-Z]/.test(pw);
      const okNum = /[0-9]/.test(pw);

      $('#pwRuleLen').toggleClass('valid', okLen);
      $('#pwRuleUpper').toggleClass('valid', okUpper);
      $('#pwRuleNum').toggleClass('valid', okNum);

      if (confirm.length > 0) {
        const match = pw === confirm;
        $('#regMatchHint')
          .removeClass('d-none text-danger text-success')
          .addClass(match ? 'text-success' : 'text-danger')
          .html(match ? '<i class="bi bi-check-circle-fill me-1"></i>Kata sandi cocok' : '<i class="bi bi-x-circle-fill me-1"></i>Konfirmasi kata sandi tidak sama');
      } else {
        $('#regMatchHint').addClass('d-none');
      }
      return okLen && okUpper && okNum;
    }

    $('#regPassword, #regConfirmPassword').on('input', checkPasswordRules);

    // Login Form Submit (Frontend Simulation)
    $('#alLoginForm').on('submit', function (e) {
      e.preventDefault();
      const email = $.trim($('#loginEmail').val());
      const pw = $('#loginPassword').val() || '';
      const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      $('#loginEmailErr').toggleClass('d-none', validEmail);
      $('#loginPwErr').toggleClass('d-none', pw.length >= 6);
      if (!validEmail || pw.length < 6) return;

      const state = window.ArahLocalData.loadState();
      state.user.loggedIn = true;
      state.user.email = email;
      window.ArahLocalData.saveState(state);

      window.ArahLocalApp.showToast('Berhasil masuk (simulasi frontend)! Mengalihkan...');
      setTimeout(function () {
        if (email.indexOf('admin') !== -1) window.location.href = '/admin/dashboard';
        else if (email.indexOf('guide') !== -1 || email.indexOf('wayan') !== -1) window.location.href = '/guide/dashboard';
        else window.location.href = '/profile';
      }, 700);
    });

    // Quick Demo Role Buttons
    $('.js-demo-login').on('click', function () {
      const role = $(this).attr('data-role');
      window.ArahLocalApp.showToast('Masuk ke portal demo: ' + role.toUpperCase());
      setTimeout(function () {
        if (role === 'admin') window.location.href = '/admin/dashboard';
        else if (role === 'guide') window.location.href = '/guide/dashboard';
        else window.location.href = '/profile';
      }, 500);
    });

    // Google UI Simulation Buttons
    $('#alGoogleLoginBtn, #alGoogleRegBtn').on('click', function () {
      window.ArahLocalApp.showToast('Simulasi UI Google Sign-In (belum terhubung OAuth backend). Mengalihkan ke profil...', 'warning');
      setTimeout(function () { window.location.href = '/profile'; }, 900);
    });

    // Forgot Password Simulation
    $('#alForgotForm').on('submit', function (e) {
      e.preventDefault();
      const email = $.trim($('#forgotEmailInput').val());
      if (!email) return;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('alForgotModal')).hide();
      window.ArahLocalApp.showToast('Simulasi tautan reset kata sandi dikirim ke ' + email);
      this.reset();
    });

    // Sign Up Form Submit
    $('#alRegisterForm').on('submit', function (e) {
      e.preventDefault();
      const name = $.trim($('#regFullName').val());
      const email = $.trim($('#regEmail').val());
      const pw = $('#regPassword').val() || '';
      const confirm = $('#regConfirmPassword').val() || '';
      const agree = $('#regAgreeTerms').is(':checked');
      const role = $('#regRoleInput').val();
      const $err = $('#regErrorBox');

      if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        $err.removeClass('d-none').text('Harap isi nama lengkap dan alamat email yang valid.');
        return;
      }
      if (!checkPasswordRules()) {
        $err.removeClass('d-none').text('Kata sandi harus minimal 8 karakter, mengandung huruf besar, dan angka.');
        return;
      }
      if (pw !== confirm) {
        $err.removeClass('d-none').text('Konfirmasi kata sandi tidak cocok.');
        return;
      }
      if (!agree) {
        $err.removeClass('d-none').text('Anda perlu menyetujui Syarat & Ketentuan serta Kebijakan Privasi.');
        return;
      }

      $err.addClass('d-none');
      const state = window.ArahLocalData.loadState();
      state.user.loggedIn = true;
      state.user.name = name;
      state.user.email = email;
      state.user.role = role;

      state.adminUsers.unshift({
        id: 'USR-' + Math.floor(100 + Math.random() * 899),
        name: name,
        email: email,
        role: role === 'guide' ? 'Tour Guide' : 'Traveler',
        city: $.trim($('#regGuideCity').val()) || 'Indonesia',
        joined: new Date().toISOString().slice(0, 10),
        status: 'Active'
      });

      if (role === 'guide') {
        state.adminVerifications.unshift({
          id: 'VER-' + Math.floor(200 + Math.random() * 799),
          name: name,
          photo: '/images/guides/guide-bima.jpg',
          city: $.trim($('#regGuideCity').val()) || 'Bali, Indonesia',
          docType: 'KTP + Pengajuan Lisensi Pemandu',
          licenseNo: $.trim($('#regGuideLicense').val()) || 'PENDING-HPI',
          submitted: new Date().toISOString().slice(0, 10),
          status: 'pending'
        });
      }

      window.ArahLocalData.saveState(state);
      window.ArahLocalApp.showToast(role === 'guide' ? 'Akun Pemandu dibuat & masuk antrean verifikasi Admin!' : 'Akun berhasil dibuat (simulasi frontend)!');
      setTimeout(function () {
        window.location.href = role === 'guide' ? '/guide/dashboard' : '/profile';
      }, 850);
    });
  });
})(window, window.jQuery);
