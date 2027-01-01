<button type="button" class="icon-button cart-nav" id="cartBtn" aria-label="Savatni ochish" aria-controls="cartPanel" aria-expanded="false">
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M5.8 7.5h12.4a1.5 1.5 0 0 1 1.5 1.35l1 10A2 2 0 0 1 18.7 21H5.3a2 2 0 0 1-2-2.15l1-10A1.5 1.5 0 0 1 5.8 7.5Z"/>
        <path d="M8.5 10V6a3.5 3.5 0 0 1 7 0v4"/>
    </svg>
    <span class="cart-count" id="navCartCount" hidden>0</span>
</button>
<style>
    @layer cart-controls {
        .navbar #cartBtn,
        .navbar #cartBtn:hover,
        .navbar #cartBtn:active {
            overflow: visible !important;
            background: transparent !important;
            border: 0 !important;
            border-radius: 50% !important;
            box-shadow: none !important;
        }
        .navbar #cartBtn svg {
            color: #fff8ee !important;
            stroke: currentColor !important;
            stroke-width: 1.7 !important;
            filter: none !important;
        }
        .navbar #navCartCount {
            top: -3px !important;
            right: -4px !important;
            min-width: 16px !important;
            height: 16px !important;
            padding: 0 4px !important;
            border: 0 !important;
            border-radius: 999px !important;
            background: #e7b15a !important;
            color: #2c160e !important;
            font: 800 10px/1 "Nunito", sans-serif !important;
            font-variant-numeric: tabular-nums !important;
            box-shadow: none !important;
        }
    }
    .bag-control {
        display: flex;
        width: 100%;
        min-width: 0;
        height: 42px;
        align-items: center;
        justify-content: space-between;
        border-radius: 12px;
        background: #f3ebdf;
        color: #442719;
        font: 650 15px/1 "DM Sans","Nunito",sans-serif;
        font-variant-numeric: tabular-nums;
    }
    .bag-control button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0;
        width: 42px;
        height: 100%;
        border: 0;
        border-radius: inherit;
        background: transparent;
        color: inherit;
        font: inherit;
        touch-action: manipulation;
    }
    .bag-control svg { width: 18px; height: 18px; stroke: currentColor; stroke-linecap: round; stroke-width: 2; fill: none }
    .bag-control[data-count="0"] > :not([data-step="1"]),
    .bag-control:not([data-count="0"]) button span { display: none }
    .bag-control[data-count="0"] button[data-step="1"] { width: 100%; font-size: 14px }
    .bag-control button[data-step="1"] { background: #442719; color: #fffaf1 }
    .bag-control button:hover { background: #e8dbc7 }
    .bag-control button[data-step="1"]:hover { background: #633922 }
    .bag-control button:focus-visible, #cartBtn:focus-visible { outline: 2px solid #dc9d46; outline-offset: 2px }
    .bag-control button:disabled { opacity: .55; cursor: not-allowed }
    .bag-control button:active:not(:disabled) svg { transform: scale(.85) }
</style>
<script>
const cartControls = (() => {
    const labels = {
        uz: ["Savatga", "Kamaytirish", "Ko‘paytirish", "Savatni ochish"],
        ru: ["В корзину", "Уменьшить", "Увеличить", "Открыть корзину"],
        en: ["Add", "Decrease", "Increase", "Open cart"],
    };
    const words = () => labels[document.documentElement.lang] || labels.uz;

    function markup(id) {
        return `<div class="bag-control" data-product="${id}" data-count="0">
            <button type="button" data-step="-1"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg></button>
            <span aria-live="polite">0</span>
            <button type="button" data-step="1"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5v14"/></svg><span></span></button>
        </div>`;
    }

    function sync(items) {
        const quantities = new Map(items.map(item => [item.id, item.quantity]));
        const count = items.reduce((total, item) => total + item.quantity, 0);
        const [add, less, more, open] = words();
        for (const id of ["navCartCount", "mobCartCount"]) {
            const badge = document.getElementById(id);
            if (!badge) continue;
            badge.hidden = count === 0;
            badge.textContent = count > 99 ? "99+" : count;
            badge.closest("button").setAttribute("aria-label", count ? `${open} (${count})` : open);
        }
        document.querySelectorAll(".bag-control").forEach(control => {
            const n = quantities.get(Number(control.dataset.product)) || 0;
            const [minus, plus] = control.querySelectorAll("button");
            const name = control.closest("article, .profile-cart-item, .pd-info")?.querySelector("h3, h1, .profile-cart-name")?.textContent || "";
            control.dataset.count = n;
            control.querySelector(":scope > span").textContent = n;
            plus.querySelector("span").textContent = add;
            minus.setAttribute("aria-label", `${less}: ${name}`);
            plus.setAttribute("aria-label", `${n ? more : add}: ${name}`);
            if (!n && document.activeElement === minus) plus.focus({preventScroll: true});
            if (n === 99 && document.activeElement === plus) minus.focus({preventScroll: true});
            plus.disabled = n >= 99;
        });
    }

    function bind(change) {
        document.addEventListener("click", event => {
            const button = event.target.closest(".bag-control [data-step]");
            if (!button) return;
            const control = button.closest(".bag-control");
            change(Number(control.dataset.product), Number(button.dataset.step));
        });
    }

    return { markup, sync, bind };
})();
window.cartControls = cartControls;
</script>
