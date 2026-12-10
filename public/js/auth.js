(function ($) {
  "use strict";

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

    // Pilihan role saat register
    $(".js-reg-role").on("click", function () {
      const role = $(this).attr("data-role");

      $("#regRoleInput").val(role);

      $(".js-reg-role").removeClass("btn-al-primary").addClass("btn-al-cream");

      $(this).removeClass("btn-al-cream").addClass("btn-al-primary");

      $("#regGuideExtras").toggleClass("d-none", role !== "guide");
    });
  });
})(window.jQuery);
