@php
    $mobActive = $mobActive ?? 'home';
    $homeHref = $homeHref ?? '/';
    $catalogHref = $catalogHref ?? '#catalog';
    $promoHref = $promoHref ?? '#promo';
    $profileHref = $profileHref ?? '#profile';
@endphp
@auth
<nav class="mob-nav kulcha-scoop-nav" id="mobNav" aria-label="Mobil menyu" data-active="{{ $mobActive }}">
    <span class="mob-nav-lift" aria-hidden="true">
        <span class="mob-nav-glass">
            <span class="mob-nav-frost"></span>
        </span>
    </span>
    <svg class="mob-nav-shape" aria-hidden="true" focusable="false">
        <path class="mob-nav-shape-fill"></path>
    </svg>
    <span class="mob-nav-fab" aria-hidden="true">
        <span class="mob-nav-fab-icon"></span>
        <span class="mob-nav-fab-count" hidden>0</span>
    </span>
    <a href="{{ $homeHref }}" class="{{ $mobActive === 'home' ? 'active' : '' }}" aria-label="Asosiy" @if($mobActive === 'home') aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.8 12 4l8 6.8"/><path d="M6.2 9.6V20h11.6V9.6"/></svg>
        <span data-t="Asosiy">Asosiy</span>
    </a>
    <a href="{{ $catalogHref }}" data-nav-catalog class="{{ $mobActive === 'catalog' ? 'active' : '' }}" aria-label="Katalog" @if($mobActive === 'catalog') aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4.6 13.11 5.79-3.21c1.89-1.05 4.79 1.78 3.71 3.71l-3.22 5.81C8.8 23.16.79 15.23 4.6 13.11Z"/><path d="m10.5 9.5-1-2.29C9.2 6.48 8.8 6 8 6H4.5C2.79 6 2 6.5 2 8.5a7.71 7.71 0 0 0 2 4.83"/><path d="M8 6c0-1.55.24-4-2-4-2 0-2.5 2.17-2.5 4"/><path d="m14.5 13.5 2.29 1c.73.3 1.21.7 1.21 1.5v3.5c0 1.71-.5 2.5-2.5 2.5a7.71 7.71 0 0 1-4.83-2"/><path d="M18 16c1.55 0 4-.24 4 2 0 2-2.17 2.5-4 2.5"/></svg>
        <span data-t="Katalog">Katalog</span>
    </a>
    <button class="mob-cart" id="mobCartBtn" type="button" aria-label="Savatni ochish" aria-pressed="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6.2 8.2h11.6l-.9 11.2H7.1L6.2 8.2Z"/><path d="M9 8.2V6.6a3 3 0 0 1 6 0v1.6"/></svg>
        <span data-t="Savat">Savat</span>
        <span class="mob-cart-count" id="mobCartCount" hidden>0</span>
    </button>
    <a href="{{ $promoHref }}" class="{{ $mobActive === 'promo' ? 'active' : '' }}" aria-label="Chegirmalar" @if($mobActive === 'promo') aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20.2 13.2 12.4 21a1.4 1.4 0 0 1-2 0L3.4 14V4.2h9.6l7.2 7.2a1.3 1.3 0 0 1 0 1.8Z"/><circle cx="7.6" cy="7.6" r="1.2"/></svg>
        <span data-t="Chegirmalar">Chegirmalar</span>
    </a>
    @if(auth()->user()->is_admin)
        <a href="{{ route('dashboard') }}" aria-label="Admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.4"/><path d="M5 19.4c0-3.3 3.1-5.2 7-5.2s7 1.9 7 5.2"/></svg>
            <span data-t="Admin">Admin</span>
        </a>
    @elseif(auth()->user()->is_courier)
        <a href="{{ route('courier.dashboard') }}" aria-label="Kuryer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.4"/><path d="M5 19.4c0-3.3 3.1-5.2 7-5.2s7 1.9 7 5.2"/></svg>
            <span data-t="Kuryer">Kuryer</span>
        </a>
    @else
        <a href="{{ $profileHref }}" class="{{ $mobActive === 'profile' ? 'active' : '' }}" aria-label="Profil" @if($mobActive === 'profile') aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.4"/><path d="M5 19.4c0-3.3 3.1-5.2 7-5.2s7 1.9 7 5.2"/></svg>
            <span data-t="Profil">Profil</span>
        </a>
    @endif
</nav>
<script>
(function () {
    var nav = document.getElementById("mobNav");
    if (!nav) {
        return;
    }
    var hash = (location.hash || "").replace("#", "");
    var path = location.pathname;
    var selector = 'a[href="#home"], a[href="/"]';
    if (hash === "promo") {
        selector = 'a[href="#promo"], a[href="/#promo"], a[href="/mahsulotlar#promo"]';
    } else if (hash === "profile" || hash === "orders" || hash === "profile-info" || hash === "addresses" || hash === "bonus" || hash === "info") {
        selector = 'a[href="#profile"], a[href="/#profile"], a[href="/mahsulotlar#profile"]';
    } else if (hash === "home" || hash === "gallery" || hash === "about" || hash === "contact") {
        selector = 'a[href="#home"], a[href="/"]';
    } else if (hash === "catalog" || /^\d+$/.test(hash) || path === "/mahsulotlar" || path === "/mahsulotlar/" || path.indexOf("/mahsulotlar/") === 0) {
        selector = "a[data-nav-catalog]";
    }
    var item = nav.querySelector(selector);
    if (!item) {
        return;
    }
    Array.prototype.forEach.call(nav.querySelectorAll("a, .mob-cart"), function (el) {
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
})();
</script>
@endauth
