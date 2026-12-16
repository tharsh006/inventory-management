$(document).ready(function () {
    // 1. Dark Mode persistence & navbar toggle button
    if (localStorage.getItem("theme") === "dark") {
        $("body").addClass("dark-mode");
    }
    if ($(".navbar nav").length && !$("#theme-toggle").length) {
        const isDark = $("body").hasClass("dark-mode");
        $(".navbar nav").append(`<button id="theme-toggle" class="theme-toggle-btn" type="button">${isDark ? "Light Mode" : "Dark Mode"}</button>`);
        $("#theme-toggle").on("click", function () {
            $("body").toggleClass("dark-mode");
            const darkNow = $("body").hasClass("dark-mode");
            localStorage.setItem("theme", darkNow ? "dark" : "light");
            $(this).text(darkNow ? "Light Mode" : "Dark Mode");
        });
    }

    // 2. Fetch CSRF token and attach automatically to all jQuery POST requests
    $.getJSON("api/csrf.php", function (res) {
        if (res.csrf_token) {
            $.ajaxSetup({
                headers: { "X-CSRF-Token": res.csrf_token }
            });
        }
    });

    // 3. Dynamically populate category dropdowns if categories table exists
    if ($("#category-filter").length || $("#edit-category").length || $("select[name='category']").length) {
        $.getJSON("api/categories.php", function (res) {
            if (!res.categories || !res.categories.length) return;
            if ($("#category-filter").length) {
                const $cf = $("#category-filter").html('<option value="">All Categories</option>');
                res.categories.forEach(c => $cf.append(`<option value="${c.name}">${c.name}</option>`));
            }
            ["#edit-category", "select[name='category']"].forEach(sel => {
                if ($(sel).length) {
                    const $el = $(sel).empty();
                    res.categories.forEach(c => $el.append(`<option value="${c.name}">${c.name}</option>`));
                }
            });
        });
    }
});
