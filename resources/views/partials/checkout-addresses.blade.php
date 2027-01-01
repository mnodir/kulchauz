@auth
@php
    $savedAddresses = auth()->user()->savedAddresses()->latest('updated_at')->get()->map->toCheckoutArray()->values();
@endphp
<style>
    .ka-box{display:grid;gap:8px}
    .ka-list{display:flex;flex-wrap:wrap;gap:8px}
    .ka-list:empty{display:none}
    .ka-item{display:inline-flex;align-items:stretch;max-width:100%;border-radius:12px;border:1px solid var(--border);background:var(--surface-strong,var(--surface));overflow:hidden}
    .ka-item.active{border-color:#C8923B;box-shadow:0 0 0 2px rgba(200,146,59,.2)}
    .ka-item button{border:0;background:none;color:var(--text);font-family:inherit;cursor:pointer}
    .ka-pick{min-width:0;padding:8px 6px 8px 12px;text-align:left}
    .ka-pick b{display:block;font-size:13.5px}
    .ka-pick span{display:block;max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:11.5px;color:var(--text-muted,#7A6D60)}
    .ka-del{padding:0 10px;font-size:17px;opacity:.6}
    .ka-del:hover{opacity:1}
    .ka-toggle{justify-self:start;border:0;background:none;padding:2px 0;color:#8E1B12;font-family:inherit;font-size:13px;font-weight:800;cursor:pointer}
    [data-theme="dark"] .ka-toggle{color:#FFD27A}
    .ka-form{display:flex;flex-wrap:wrap;gap:8px}
    .ka-form[hidden]{display:none}
    .ka-form input{flex:1 1 140px;min-width:0;padding:9px 12px;border-radius:12px;border:1px solid var(--border);background:var(--surface-strong,var(--surface));color:var(--text);font-family:inherit;font-size:14px}
    .ka-form .of-opt{flex:0 0 auto}
    .ka-msg{font-size:12.5px;font-weight:600;color:#B23A2E}
    .ka-msg.ok{color:#2F7D4A}
    .ka-msg:empty{display:none}
</style>
<div class="ka-box" id="kaBox">
    <div class="ka-list" id="kaList"></div>
    <button type="button" class="ka-toggle" id="kaToggle">+ Manzilni saqlash</button>
    <div class="ka-form" id="kaForm" hidden>
        <input id="kaLabel" type="text" maxlength="40" list="kaLabels" placeholder="Nomi: Uy, Ish..." aria-label="Manzil nomi">
        <datalist id="kaLabels"><option value="Uy"></option><option value="Ish"></option></datalist>
        <button type="button" class="of-opt" id="kaSave">Saqlash</button>
    </div>
    <div class="ka-msg" id="kaMsg" role="status"></div>
</div>
<script>
(function () {
    let list = @json($savedAddresses);
    const url = @json(route('addresses.store'));
    const primaryKey = 'kulcha-primary-address-' + @json(auth()->id());
    let primaryId = null;
    try { primaryId = Number(localStorage.getItem(primaryKey)); } catch (_) {}
    const primary = () => list.find(a => a.id === primaryId) || list[0];
    const T = {
        uz: {add: '+ Manzilni saqlash', name: 'Nomi: Uy, Ish...', save: 'Saqlash', del: 'O‘chirish', pick: 'Avval manzilni xaritadan belgilang', saved: 'Manzil saqlandi', err: 'Manzilni saqlab bo‘lmadi', home: 'Uy', work: 'Ish', chosen: 'Saqlangan manzil tanlandi'},
        ru: {add: '+ Сохранить адрес', name: 'Название: Дом, Работа...', save: 'Сохранить', del: 'Удалить', pick: 'Сначала отметьте адрес на карте', saved: 'Адрес сохранён', err: 'Не удалось сохранить адрес', home: 'Дом', work: 'Работа', chosen: 'Выбран сохранённый адрес'},
        en: {add: '+ Save address', name: 'Name: Home, Work...', save: 'Save', del: 'Delete', pick: 'Pick an address on the map first', saved: 'Address saved', err: 'Could not save the address', home: 'Home', work: 'Work', chosen: 'Saved address selected'},
    };
    const $ = (id) => document.getElementById(id);
    const listEl = $('kaList');
    const form = $('kaForm');
    const label = $('kaLabel');
    const msg = $('kaMsg');
    let bridge = null;
    let activeId = null;

    const t = (k) => (T[(document.documentElement.lang || 'uz').slice(0, 2)] || T.uz)[k];
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const setMsg = (text, ok) => { msg.textContent = text; msg.classList.toggle('ok', !!ok); };
    const headers = () => ({'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content});

    function render() {
        $('kaToggle').textContent = t('add');
        $('kaSave').textContent = t('save');
        label.placeholder = t('name');
        $('kaLabels').innerHTML = '<option value="' + t('home') + '"></option><option value="' + t('work') + '"></option>';
        listEl.innerHTML = list.map((a) => '<div class="ka-item' + (a.id === activeId ? ' active' : '') + '">'
            + '<button type="button" class="ka-pick" data-pick="' + a.id + '"><b>' + esc(a.label) + '</b><span>' + esc(a.address) + '</span></button>'
            + '<button type="button" class="ka-del" data-del="' + a.id + '" aria-label="' + t('del') + '">×</button></div>').join('');
    }

    function choose(a) {
        if (!bridge) return;
        activeId = a.id;
        bridge.apply(a, t('chosen'));
        setMsg('');
        render();
    }

    function setPrimary(a) {
        primaryId = a.id;
        try { localStorage.setItem(primaryKey, String(a.id)); } catch (_) {}
        choose(a);
    }

    async function store(address) {
        const res = await fetch(url, {method: 'POST', headers: headers(), body: JSON.stringify(address)});
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.address) throw new Error(data.message || t('err'));
        list = [data.address, ...list.filter(a => a.id !== data.address.id)];
        return data.address;
    }

    async function remove(id) {
        const res = await fetch(url + '/' + id, {method: 'DELETE', headers: headers()});
        if (!res.ok) throw new Error(t('err'));
        list = list.filter(a => a.id !== id);
        if (activeId === id) {
            activeId = null;
            bridge?.reset?.();
        }
        render();
    }

    listEl.addEventListener('click', async (e) => {
        const pick = e.target.closest('[data-pick]');
        if (pick) {
            const a = list.find((x) => String(x.id) === pick.dataset.pick);
            if (a) choose(a);
            return;
        }
        const del = e.target.closest('[data-del]');
        if (!del) return;
        try {
            await remove(Number(del.dataset.del));
        } catch (_) {
            setMsg(t('err'));
        }
    });

    $('kaToggle').addEventListener('click', () => {
        const cur = bridge && bridge.read();
        if (!cur) { setMsg(t('pick')); return; }
        setMsg('');
        form.hidden = !form.hidden;
        if (!form.hidden) {
            if (!label.value) label.value = list.some((a) => a.label === t('home')) ? t('work') : t('home');
            label.focus();
        }
    });

    async function save() {
        const cur = bridge && bridge.read();
        if (!cur) { setMsg(t('pick')); return; }
        const name = label.value.trim();
        if (!name) { label.focus(); return; }
        const btn = $('kaSave');
        btn.disabled = true;
        try {
            const saved = await store({label: name, ...cur});
            activeId = saved.id;
            form.hidden = true;
            label.value = '';
            setMsg(t('saved'), true);
            render();
        } catch (err) {
            setMsg(err.message || t('err'));
        } finally {
            btn.disabled = false;
        }
    }
    $('kaSave').addEventListener('click', save);
    label.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); save(); } });

    new MutationObserver(render).observe(document.documentElement, {attributes: true, attributeFilter: ['lang']});

    window.kulchaAddresses = {
        all: () => list.slice(),
        primary, setPrimary, store, remove,
        connect(b) { bridge = b; },
        opened() {
            setMsg('');
            form.hidden = true;
            const cur = bridge && bridge.read();
            if (!cur && list.length) choose(primary());
            else render();
        },
        clear() {
            if (activeId === null) return;
            activeId = null;
            render();
        },
    };
    render();
})();
</script>
@endauth
