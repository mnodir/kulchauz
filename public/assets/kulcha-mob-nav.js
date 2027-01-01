(function () {
    var nav = document.querySelector(".kulcha-scoop-nav");
    if (!nav) {
        return;
    }

    var path = nav.querySelector(".mob-nav-shape-fill");
    var glass = nav.querySelector(".mob-nav-glass");
    var frost = nav.querySelector(".mob-nav-frost");
    var shape = nav.querySelector(".mob-nav-shape");
    var fab = nav.querySelector(".mob-nav-fab");
    var fabIcon = nav.querySelector(".mob-nav-fab-icon");
    var fabCount = nav.querySelector(".mob-nav-fab-count");
    var cartCount = nav.querySelector("#mobCartCount");
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var items = function () {
        return Array.prototype.filter.call(nav.children, function (el) {
            return el.matches("a, .mob-cart");
        });
    };
    var scoopX = 0;
    var targetX = 0;
    var frame = 0;
    var settleTimer = 0;
    var animFrom = 0;
    var animStart = 0;
    var animDuration = 420;
    var lastItem = null;
    var lastAt = 0;
    var cartWasOpen = false;
    var ignoreClassSync = false;
    var fabMarkup = "";
    var animating = false;
    var lastBarWidth = 0;

    function barWidth() {
        return nav.getBoundingClientRect().width;
    }

    function itemCenter(item) {
        var navBox = nav.getBoundingClientRect();
        var box = item.getBoundingClientRect();
        return box.left - navBox.left + box.width / 2;
    }

    function clampCenter(x) {
        var width = barWidth();
        var inset = 30;
        if (!width) {
            return x;
        }
        return Math.max(inset, Math.min(width - inset, x));
    }

    function scoopPath(width, height, cx) {
        var radius = 26;
        var scoop = Math.min(44, width * 0.13);
        var depth = 32;
        var center = Math.max(radius + 8, Math.min(width - radius - 8, cx));
        var left = Math.max(radius + 6, center - scoop);
        var right = Math.min(width - radius - 6, center + scoop);
        var leftSpan = Math.max(12, center - left);
        var rightSpan = Math.max(12, right - center);
        return [
            "M" + radius + " 0",
            "H" + left,
            "C" + (center - leftSpan * 0.55) + " 0 " + (center - leftSpan * 0.38) + " " + depth + " " + center + " " + depth,
            "C" + (center + rightSpan * 0.38) + " " + depth + " " + (center + rightSpan * 0.55) + " 0 " + right + " 0",
            "H" + (width - radius),
            "A" + radius + " " + radius + " 0 0 1 " + width + " " + radius,
            "V" + (height - radius),
            "A" + radius + " " + radius + " 0 0 1 " + (width - radius) + " " + height,
            "H" + radius,
            "A" + radius + " " + radius + " 0 0 1 0 " + (height - radius),
            "V" + radius,
            "A" + radius + " " + radius + " 0 0 1 " + radius + " 0",
            "Z"
        ].join(" ");
    }

    function draw() {
        var width = barWidth();
        var height = 64;
        if (!width || !path) {
            return;
        }
        var d = scoopPath(width, height, scoopX);
        if (shape) {
            shape.setAttribute("viewBox", "0 0 " + width + " " + height);
        }
        path.setAttribute("d", d);
        var clip = 'path("' + d + '")';
        if (glass) {
            glass.style.clipPath = clip;
        }
        if (frost) {
            frost.style.clipPath = clip;
        }
        nav.style.setProperty("--scoop-x", scoopX + "px");
        if (fab) {
            fab.style.left = scoopX + "px";
        }
    }

    function stopAnimation() {
        if (frame) {
            window.cancelAnimationFrame(frame);
            frame = 0;
        }
        if (settleTimer) {
            window.clearTimeout(settleTimer);
            settleTimer = 0;
        }
    }

    function finishScoop() {
        stopAnimation();
        animating = false;
        scoopX = targetX;
        draw();
    }

    function easeOut(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function tick(now) {
        frame = 0;
        var progress = Math.min(1, (now - animStart) / animDuration);
        scoopX = animFrom + (targetX - animFrom) * easeOut(progress);
        try {
            draw();
        } catch (e) {
            finishScoop();
            return;
        }
        if (progress < 1) {
            frame = window.requestAnimationFrame(tick);
            return;
        }
        finishScoop();
    }

    function moveScoop(x, animate) {
        targetX = clampCenter(x);
        if (!animate || reduce || Math.abs(targetX - scoopX) < 0.4) {
            finishScoop();
            return;
        }
        stopAnimation();
        animating = true;
        animFrom = scoopX;
        animStart = window.performance.now();
        frame = window.requestAnimationFrame(tick);
        settleTimer = window.setTimeout(finishScoop, animDuration + 90);
    }

    function activeItem() {
        return nav.querySelector("a.active, .mob-cart.active") || items()[0];
    }

    function syncFab() {
        var item = activeItem();
        var icon = item && item.querySelector("svg");
        if (fabIcon && icon) {
            var markup = icon.outerHTML;
            if (fabIcon.innerHTML !== markup) {
                fabIcon.innerHTML = markup;
            }
            fabMarkup = markup;
        }
        var cartActive = item && item.classList.contains("mob-cart");
        if (fabCount && cartCount) {
            fabCount.hidden = !cartActive || cartCount.hidden;
            fabCount.textContent = cartCount.textContent;
        }
        if (fab) {
            fab.hidden = false;
        }
    }

    function setActive(item, animate) {
        if (!item) {
            return;
        }
        ignoreClassSync = true;
        try {
            items().forEach(function (el) {
                var on = el === item;
                el.classList.toggle("active", on);
                if (el.matches("a")) {
                    if (on) {
                        el.setAttribute("aria-current", "page");
                    } else {
                        el.removeAttribute("aria-current");
                    }
                }
            });
            var cart = nav.querySelector(".mob-cart");
            if (cart) {
                cart.setAttribute("aria-pressed", cart.classList.contains("active") ? "true" : "false");
            }
            syncFab();
            moveScoop(itemCenter(item), animate);
            try {
                sessionStorage.setItem("kulcha-scoop-index", String(items().indexOf(item)));
            } catch (e) {}
        } finally {
            window.setTimeout(function () {
                ignoreClassSync = false;
            }, 0);
        }
    }

    function scoopMatches(item) {
        if (!item || !fab) {
            return false;
        }
        var center = itemCenter(item);
        var icon = item.querySelector("svg");
        var shown = fabIcon && fabIcon.querySelector("svg");
        var iconMatches = !icon || !shown || shown.outerHTML === icon.outerHTML;
        return iconMatches && Math.abs(center - scoopX) < 1 && Math.abs(center - fabCenter()) < 1.2;
    }

    function reconcile(animate) {
        if (animating && window.performance.now() - animStart > animDuration + 160) {
            finishScoop();
        }
        var item = cartOpen() ? nav.querySelector(".mob-cart") : itemForLocation();
        if (!item) {
            return;
        }
        if (animating && item.classList.contains("active") && Math.abs(targetX - itemCenter(item)) < 1) {
            syncFab();
            return;
        }
        if (item.classList.contains("active") && scoopMatches(item) && !animating) {
            syncFab();
            return;
        }
        setActive(item, animate && !scoopMatches(item));
    }

    function itemForLocation() {
        var hash = (location.hash || "").replace("#", "");
        var pathName = location.pathname;
        if (hash === "promo") {
            return nav.querySelector('a[href="#promo"], a[href="/#promo"], a[href="/mahsulotlar#promo"]') || items()[3];
        }
        if (hash === "profile" || hash === "orders" || hash === "profile-info" || hash === "addresses" || hash === "bonus" || hash === "info") {
            return nav.querySelector('a[href="#profile"], a[href="/#profile"], a[href="/mahsulotlar#profile"]') || items()[4];
        }
        if (hash === "home" || hash === "gallery" || hash === "about" || hash === "contact") {
            return nav.querySelector('a[href="#home"], a[href="/"]') || items()[0];
        }
        if (hash === "catalog" || /^\d+$/.test(hash) || pathName === "/mahsulotlar" || pathName === "/mahsulotlar/" || pathName.indexOf("/mahsulotlar/") === 0) {
            return nav.querySelector('a[href="#catalog"], a[href="/mahsulotlar"], a[data-nav-catalog]') || items()[1];
        }
        return nav.querySelector('a[href="#home"], a[href="/"]') || items()[0];
    }

    function cartOpen() {
        var panel = document.getElementById("cartPanel");
        return !!(panel && panel.classList.contains("open"));
    }

    function closeCartPanel() {
        var panel = document.getElementById("cartPanel");
        var overlay = document.getElementById("cartOverlay") || document.getElementById("overlay");
        var cartBtn = document.getElementById("cartBtn");
        if (panel) {
            panel.classList.remove("open");
            panel.setAttribute("aria-hidden", "true");
            panel.style.transition = "";
            panel.style.transform = "";
        }
        if (overlay) {
            overlay.classList.remove("open");
            overlay.setAttribute("aria-hidden", "true");
        }
        if (cartBtn) {
            cartBtn.setAttribute("aria-expanded", "false");
        }
        document.body.style.overflow = "";
        document.body.classList.remove("cart-open");
    }

    function syncFromState(animate) {
        reconcile(animate);
    }

    function guarded(event, item) {
        var now = Date.now();
        if (item === lastItem && now - lastAt < 320) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }
        lastItem = item;
        lastAt = now;
        return true;
    }

    nav.addEventListener("click", function (event) {
        var item = event.target.closest("a, .mob-cart");
        if (!item || !nav.contains(item)) {
            return;
        }
        if (!guarded(event, item)) {
            return;
        }
        if (item.classList.contains("mob-cart")) {
            if (cartOpen()) {
                event.preventDefault();
                event.stopPropagation();
                closeCartPanel();
                syncFromState(true);
                return;
            }
            setActive(item, true);
            window.setTimeout(function () {
                reconcile(false);
            }, 0);
            return;
        }
        if (cartOpen()) {
            closeCartPanel();
        }
        var href = item.getAttribute("href") || "";
        if (href.charAt(0) !== "#") {
            try {
                sessionStorage.setItem("kulcha-scoop-index", String(items().indexOf(item)));
            } catch (e) {}
        }
        setActive(item, true);
        window.setTimeout(function () {
            reconcile(false);
        }, 0);
        window.setTimeout(function () {
            reconcile(false);
        }, animDuration + 40);
    }, true);

    var panel = document.getElementById("cartPanel");
    if (panel && "MutationObserver" in window) {
        new MutationObserver(function () {
            var open = cartOpen();
            if (open === cartWasOpen) {
                return;
            }
            cartWasOpen = open;
            syncFromState(true);
        }).observe(panel, { attributes: true, attributeFilter: ["class"] });
    }

    if (cartCount && "MutationObserver" in window) {
        new MutationObserver(syncFab).observe(cartCount, { attributes: true, childList: true, characterData: true, subtree: true });
    }

    window.addEventListener("hashchange", function () {
        if (cartOpen()) {
            closeCartPanel();
        }
        syncFromState(true);
    });

    if ("MutationObserver" in window) {
        new MutationObserver(function () {
            if (ignoreClassSync || cartOpen()) {
                return;
            }
            reconcile(true);
        }).observe(nav, { attributes: true, subtree: true, attributeFilter: ["class"] });
    }

    function fabCenter() {
        if (!fab) {
            return scoopX;
        }
        var navBox = nav.getBoundingClientRect();
        var box = fab.getBoundingClientRect();
        return box.left - navBox.left + box.width / 2;
    }

    function realign() {
        if (animating || !barWidth()) {
            return;
        }
        var item = activeItem();
        if (!item) {
            return;
        }
        var next = itemCenter(item);
        var width = barWidth();
        var widthChanged = Math.abs(width - lastBarWidth) >= 0.5;
        lastBarWidth = width;
        if (!widthChanged && Math.abs(next - scoopX) < 0.4 && Math.abs(next - targetX) < 0.4 && Math.abs(next - fabCenter()) < 0.6) {
            return;
        }
        moveScoop(next, false);
    }

    function watchLayout() {
        realign();
        window.requestAnimationFrame(realign);
    }

    window.addEventListener("resize", watchLayout);
    window.addEventListener("orientationchange", watchLayout);
    if (window.visualViewport) {
        window.visualViewport.addEventListener("resize", watchLayout);
        window.visualViewport.addEventListener("scroll", watchLayout);
    }
    if ("ResizeObserver" in window) {
        var layoutObserver = new ResizeObserver(watchLayout);
        layoutObserver.observe(nav);
        layoutObserver.observe(document.documentElement);
    }
    window.addEventListener("load", watchLayout);
    window.addEventListener("pageshow", function () {
        syncFromState(false);
        watchLayout();
    });
    document.addEventListener("visibilitychange", function () {
        if (!document.hidden) {
            watchLayout();
        }
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(watchLayout);
    }

    window.kulchaSyncMobNav = function () {
        reconcile(true);
        watchLayout();
    };

    cartWasOpen = cartOpen();
    syncFromState(false);
    watchLayout();
    window.setTimeout(watchLayout, 80);
    window.setTimeout(watchLayout, 320);
    window.setTimeout(function () {
        reconcile(false);
    }, 480);
})();
