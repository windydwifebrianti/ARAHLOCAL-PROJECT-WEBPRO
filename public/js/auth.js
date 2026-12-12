(function ($) {
  "use strict";

  function lang() {
    return window.ArahLocalI18n && window.ArahLocalI18n.getLanguage
      ? window.ArahLocalI18n.getLanguage()
      : "id";
  }

  function toast(idText, enText, type) {
    if (window.ArahLocalApp && window.ArahLocalApp.showToast) {
      window.ArahLocalApp.showToast(lang() === "en" ? enText : idText, type);
    }
  }

  // Terapkan pilihan role (tombol, input hidden, dan kolom tambahan pemandu)
  function applyRole(role) {
    role = role === "guide" ? "guide" : "traveler";

    $("#regRoleInput").val(role);
    $(".js-reg-role").removeClass("btn-al-primary").addClass("btn-al-cream");
    $('.js-reg-role[data-role="' + role + '"]')
      .removeClass("btn-al-cream")
      .addClass("btn-al-primary");
    $("#regGuideExtras").toggleClass("d-none", role !== "guide");
  }

  $(function () {
    // Show / Hide Password
    $(document).on("click", ".js-toggle-pw", function () {
      const target = $($(this).attr("data-target"));
      const isPassword = target.attr("type") === "password";

      target.attr("type", isPassword ? "text" : "password");

      $(this)
        .find("i")
        .attr("class", isPassword ? "bi bi-eye-slash" : "bi bi-eye");
    });

    // ---------- Register ----------
    if ($("#alRegisterForm").length) {
      // Sinkronkan tampilan dengan nilai dari server (old() / ?role=guide)
      applyRole($("#regRoleInput").val());

      $(".js-reg-role").on("click", function () {
        applyRole($(this).attr("data-role"));
      });

      // Indikator kekuatan password
      $("#regPassword").on("input", function () {
        const v = $(this).val();
        $("#pwRuleLen").toggleClass("valid", v.length >= 8);
        $("#pwRuleUpper").toggleClass("valid", /[A-Z]/.test(v) && /[a-z]/.test(v));
        $("#pwRuleNum").toggleClass("valid", /[0-9]/.test(v));
        checkMatch();
      });

      function checkMatch() {
        const pw = $("#regPassword").val();
        const cf = $("#regConfirmPassword").val();
        const $hint = $("#regMatchHint");

        if (!cf) {
          $hint.addClass("d-none").text("");
          return true;
        }

        const ok = pw === cf;
        $hint
          .removeClass("d-none text-danger text-success")
          .addClass(ok ? "text-success" : "text-danger")
          .text(
            ok
              ? lang() === "en" ? "Passwords match." : "Kata sandi cocok."
              : lang() === "en" ? "Passwords do not match." : "Kata sandi tidak sama."
          );
        return ok;
      }

      $("#regConfirmPassword").on("input", checkMatch);

      $("#alRegisterForm").on("submit", function (e) {
        const $box = $("#regErrorBox");
        $box.addClass("d-none").text("");

        if (!checkMatch()) {
          e.preventDefault();
          $box
            .removeClass("d-none")
            .text(lang() === "en" ? "Passwords do not match." : "Konfirmasi kata sandi tidak sama.");
        }
      });

      $("#alGoogleRegBtn").on("click", function () {
        toast(
          "Daftar dengan Google belum tersedia (hanya simulasi tampilan).",
          "Google sign-up is not available yet (UI simulation only).",
          "warning"
        );
      });
    }

    // ---------- Login ----------
    if ($("#alLoginForm").length) {
      // Tombol akses cepat demo (hanya dirender server di APP_ENV=local)
      $(document).on("click", ".js-demo-login", function () {
        $("#loginEmail").val($(this).attr("data-email"));
        $("#loginPassword").val($(this).attr("data-password"));
        $("#alLoginForm")[0].submit();
      });

      $("#alGoogleLoginBtn").on("click", function () {
        toast(
          "Login dengan Google belum tersedia (hanya simulasi tampilan).",
          "Google sign-in is not available yet (UI simulation only).",
          "warning"
        );
      });

      $("#alForgotForm").on("submit", function (e) {
        e.preventDefault();
        const modalEl = document.getElementById("alForgotModal");
        if (modalEl && window.bootstrap) {
          window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
        this.reset();
        toast(
          "Fitur reset kata sandi belum aktif (simulasi). Hubungi administrator.",
          "Password reset is not active yet (simulation). Please contact the administrator.",
          "warning"
        );
      });
    }
  });
})(window.jQuery);
