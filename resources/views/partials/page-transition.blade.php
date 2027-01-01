<style>
    html.kulcha-page-leave body {
        opacity: 0;
        transition: opacity .16s ease;
    }

    html.kulcha-page-enter body {
        opacity: 0;
    }

    html.kulcha-page-enter.kulcha-page-ready body {
        opacity: 1;
        transition: opacity .28s cubic-bezier(.22, 1, .36, 1);
    }
</style>
<script>
(function () {
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var leaving = false;

    function showPage() {
        document.documentElement.classList.remove("kulcha-page-leave", "kulcha-page-enter");
        document.documentElement.classList.add("kulcha-page-ready");
    }

    if (!reduce) {
        try {
            if (sessionStorage.getItem("kulcha-page-nav") === "1") {
                sessionStorage.removeItem("kulcha-page-nav");
                document.documentElement.classList.add("kulcha-page-enter");
                document.addEventListener("DOMContentLoaded", function () {
                    requestAnimationFrame(showPage);
                    window.setTimeout(showPage, 40);
                }, { once: true });
                window.setTimeout(showPage, 400);
            }
        } catch (e) {}

        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                showPage();
            }
        });

        document.addEventListener("click", function (event) {
            if (leaving || event.defaultPrevented || event.button !== 0) {
                return;
            }
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            var link = event.target.closest && event.target.closest("a[href]");
            if (!link || link.target === "_blank" || link.hasAttribute("download")) {
                return;
            }

            var url;
            try {
                url = new URL(link.href, location.href);
            } catch (e) {
                return;
            }

            if (url.origin !== location.origin) {
                return;
            }
            if (url.pathname === location.pathname && url.search === location.search) {
                return;
            }

            var storefront = function (path) {
                return path === "/" || path === "/mahsulotlar";
            };
            if (storefront(url.pathname) && storefront(location.pathname) && url.search === location.search) {
                event.preventDefault();
                var nextHash = url.hash || (url.pathname === "/mahsulotlar" ? "#catalog" : "#home");
                if (location.hash !== nextHash) {
                    location.hash = nextHash;
                } else {
                    window.dispatchEvent(new Event("hashchange"));
                }
                return;
            }

            event.preventDefault();
            leaving = true;
            try {
                sessionStorage.setItem("kulcha-page-nav", "1");
            } catch (e) {}
            document.documentElement.classList.add("kulcha-page-leave");
            window.setTimeout(function () {
                location.href = url.href;
            }, 160);
        });
    }
})();
</script>
