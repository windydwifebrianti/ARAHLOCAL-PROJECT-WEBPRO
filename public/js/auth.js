
(function (window, $) {
    "use strict";

    $(function () {

        // Menampilkan atau menyembunyikan password.
        $(document).on("click", ".js-toggle-pw", function () {

            const selector = $(this).attr("data-target");
            const target = $(selector);

            if (!target.length) {
                return;
            }

            const isPassword = target.attr("type") === "password";

            target.attr(
                "type",
                isPassword ? "text" : "password"
            );

            $(this)
                .find("i")
                .attr(
                    "class",
                    isPassword
                        ? "bi bi-eye-slash"
                        : "bi bi-eye"
                );

        });

    });

})(window, window.jQuery);
