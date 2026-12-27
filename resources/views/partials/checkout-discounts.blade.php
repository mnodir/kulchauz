@auth
@php
    $discountService = app(\App\Services\OrderDiscounts::class);
    $loyaltyCfg = $discountService->loyaltySettings();
    $bonusBalance = $discountService->bonusBalance(auth()->user());
@endphp
<style>
    .kd-box{display:grid;gap:10px}
    .kd-row{display:flex;gap:8px}
    .kd-row input{flex:1;min-width:0;padding:11px 14px;border-radius:14px;border:1px solid var(--border);background:var(--surface-strong,var(--surface));color:var(--text);font-family:inherit;font-size:15px;font-weight:700;text-transform:uppercase}
    .kd-row input::placeholder{text-transform:none;font-weight:500}
    .kd-row button{flex:0 0 auto;min-width:0}
    .kd-msg{font-size:13px;font-weight:600;color:#B23A2E}
    .kd-msg.ok{color:#2F7D4A}
    .kd-msg:empty{display:none}
    .kd-bonus{display:flex;align-items:center;gap:10px;padding:11px 14px;border-radius:14px;border:1px solid var(--border);font-size:14px;font-weight:700;cursor:pointer}
    .kd-bonus[hidden]{display:none}
    .kd-bonus input{width:18px;height:18px;accent-color:#C8923B}
    .kd-earn{font-size:12px;color:var(--text-muted,#7A6D60)}
    .kd-earn:empty{display:none}
    .of-line.kd-line{color:#2F7D4A}
</style>
<div class="kd-box" id="kdBox">
    <div class="kd-row">
        <input id="kdCode" type="text" maxlength="32" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Promokod" aria-label="Promokod">
        <button type="button" class="of-opt" id="kdApply">Qo‘llash</button>
    </div>
    <div class="kd-msg" id="kdMsg" role="status"></div>
    <label class="kd-bonus" id="kdBonusRow" hidden>
        <input type="checkbox" id="kdBonus">
        <span id="kdBonusLabel"></span>
    </label>
    <div class="kd-earn" id="kdEarn"></div>
</div>
<script>
(function () {
    const cfg = @json(['balance' => $bonusBalance, 'earn' => $loyaltyCfg['earn_percent'], 'spend' => $loyaltyCfg['max_spend_percent']]);
    const url = @json(route('orders.promo'));
    const T = {
        uz: {code: 'Promokod', apply: 'Qo‘llash', remove: 'Olib tashlash', applied: 'promokodi qo‘llandi', min: 'Bu promokod kattaroq buyurtma uchun', bonus: 'Bonusdan foydalanish', earn: 'Bu buyurtmadan bonus olasiz:', disc: 'Chegirma', err: 'Promokodni tekshirib bo‘lmadi'},
        ru: {code: 'Промокод', apply: 'Применить', remove: 'Убрать', applied: 'промокод применён', min: 'Этот промокод для заказа на большую сумму', bonus: 'Использовать бонусы', earn: 'Бонус за этот заказ:', disc: 'Скидка', err: 'Не удалось проверить промокод'},
        en: {code: 'Promo code', apply: 'Apply', remove: 'Remove', applied: 'promo code applied', min: 'This promo code needs a larger order', bonus: 'Use bonus', earn: 'You will earn bonus:', disc: 'Discount', err: 'Could not check the promo code'},
    };
    const codeEl = document.getElementById('kdCode');
    const btn = document.getElementById('kdApply');
    const msg = document.getElementById('kdMsg');
    const bonusRow = document.getElementById('kdBonusRow');
    const bonusEl = document.getElementById('kdBonus');
    const bonusLabel = document.getElementById('kdBonusLabel');
    const earnEl = document.getElementById('kdEarn');
    let promo = null;
    let subtotal = 0;
    let rerender = () => {};

    const lang = () => {
        const l = (document.documentElement.lang || 'uz').slice(0, 2);
        return T[l] ? l : 'uz';
    };
    const t = (k) => T[lang()][k];
    const setMsg = (text, ok) => { msg.textContent = text; msg.classList.toggle('ok', !!ok); };

    function amounts(sub) {
        let promoOff = 0;
        if (promo && sub >= promo.min_order) {
            promoOff = promo.type === 'percent' ? Math.floor(sub * promo.value / 100) : promo.value;
            promoOff = Math.max(0, Math.min(promoOff, Math.floor(sub)));
        }
        const rest = Math.max(0, sub - promoOff);
        const available = Math.min(cfg.balance, Math.floor(rest * cfg.spend / 100));
        const bonusOff = bonusEl.checked ? available : 0;
        return {promoOff, available, bonusOff, earn: Math.floor((rest - bonusOff) * cfg.earn / 100)};
    }

    async function apply() {
        if (promo) {
            promo = null;
            codeEl.value = '';
            codeEl.readOnly = false;
            setMsg('');
            rerender();
            return;
        }
        const code = codeEl.value.trim();
        if (!code) { codeEl.focus(); return; }
        btn.disabled = true;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({promo_code: code, subtotal: subtotal}),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                setMsg((data.errors && Object.values(data.errors).flat()[0]) || t('err'));
                return;
            }
            promo = data;
            codeEl.value = data.code;
            codeEl.readOnly = true;
            rerender();
        } catch (_) {
            setMsg(t('err'));
        } finally {
            btn.disabled = false;
        }
    }

    btn.addEventListener('click', apply);
    codeEl.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
    bonusEl.addEventListener('change', () => rerender());

    window.kulchaDiscount = {
        render(sub, money, refresh) {
            subtotal = sub;
            rerender = refresh;
            const a = amounts(sub);
            codeEl.placeholder = t('code');
            btn.textContent = promo ? t('remove') : t('apply');
            if (promo) {
                if (sub < promo.min_order) setMsg(t('min'));
                else setMsg(promo.code + ' ' + t('applied'), true);
            }
            bonusRow.hidden = a.available <= 0;
            bonusLabel.textContent = t('bonus') + ': ' + money(a.available);
            earnEl.textContent = a.earn > 0 ? t('earn') + ' ' + money(a.earn) : '';
            let html = '';
            if (a.promoOff > 0) html += '<div class="of-line kd-line"><span>' + t('code') + ' ' + promo.code + '</span><b>−' + money(a.promoOff) + '</b></div>';
            if (a.bonusOff > 0) html += '<div class="of-line kd-line"><span>' + (lang() === 'ru' ? 'Бонус' : 'Bonus') + '</span><b>−' + money(a.bonusOff) + '</b></div>';
            return {html, total: a.promoOff + a.bonusOff};
        },
        payload() {
            return {
                promo_code: promo && subtotal >= promo.min_order ? promo.code : null,
                use_bonus: bonusEl.checked && !bonusRow.hidden,
            };
        },
        done(result, money) {
            if (typeof result.bonus_balance === 'number') {
                cfg.balance = result.bonus_balance;
                const profile = document.getElementById('profBonusValue');
                if (profile) profile.textContent = money(cfg.balance);
            }
            promo = null;
            codeEl.value = '';
            codeEl.readOnly = false;
            bonusEl.checked = false;
            setMsg('');
            return result.discount > 0 ? '<div class="dl"><span>' + t('disc') + '</span><b>−' + money(result.discount) + '</b></div>' : '';
        },
    };
})();
</script>
@endauth
