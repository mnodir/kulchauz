<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kulcha — Oshxona</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#F7F2E8;color:#2E1B12;font-family:'DM Sans',system-ui,sans-serif}
        header{position:sticky;top:0;z-index:5;display:flex;flex-wrap:wrap;align-items:center;gap:12px;padding:14px 22px;background:#1E140E;color:#FFF6E5}
        header h1{margin:0;font-size:22px}
        header .count{padding:4px 12px;border-radius:99px;background:#F5A31A;color:#1E140E;font-weight:800;font-size:14px}
        header .spacer{flex:1}
        header select,header a,header button{height:40px;padding:0 14px;border-radius:8px;border:1px solid rgba(255,246,229,.25);background:transparent;color:#FFF6E5;font-weight:600;font-size:14px;font-family:inherit;display:inline-flex;align-items:center;text-decoration:none;cursor:pointer}
        header select option{color:#2E1B12}
        #clock{font-weight:700;font-size:18px;font-variant-numeric:tabular-nums}
        main{display:grid;grid-template-columns:300px 1fr;gap:20px;padding:20px 22px;align-items:start}
        aside{position:sticky;top:88px;background:#FFFDF9;border:1px solid #E6D9C4;border-radius:14px;padding:18px}
        aside h2{margin:0 0 12px;font-size:17px}
        .total{display:flex;justify-content:space-between;gap:10px;padding:10px 0;border-top:1px solid #EFE5D4;font-size:17px;font-weight:600}
        .total b{color:#8A4B12;white-space:nowrap}
        .board{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
        .card{display:flex;flex-direction:column;background:#FFFDF9;border:1px solid #E6D9C4;border-top:6px solid #F5A31A;border-radius:14px;overflow:hidden}
        .card.processing{border-top-color:#3B82D6}
        .card.late{border-top-color:#C23B2E}
        .card-head{display:flex;justify-content:space-between;align-items:center;padding:14px 16px 6px}
        .num{font-size:24px;font-weight:800}
        .wait{font-weight:700;font-size:14px;color:#7A6D60}
        .late .wait{color:#C23B2E}
        .meta{padding:0 16px 10px;font-size:13px;color:#7A6D60}
        .tag{display:inline-block;margin-right:6px;padding:2px 8px;border-radius:6px;background:#FEF0D2;color:#7A4A08;font-weight:700}
        .processing .tag{background:#E3EEFB;color:#1F5A9E}
        ul{list-style:none;margin:0;padding:0 16px;flex:1}
        li{display:flex;gap:12px;padding:10px 0;border-top:1px solid #EFE5D4;font-size:19px;font-weight:700;line-height:1.3}
        li .qty{min-width:46px;color:#8A4B12}
        li small{display:block;margin-top:3px;font-size:14px;font-weight:500;color:#7A6D60}
        .note{margin:8px 16px 0;padding:10px 12px;border-radius:8px;background:#FEF6E4;border:1px solid #F2D184;font-size:15px;font-weight:600}
        .actions{display:flex;gap:8px;padding:14px 16px}
        .actions button{flex:1;height:50px;border:0;border-radius:10px;font-family:inherit;font-size:16px;font-weight:800;cursor:pointer;color:#fff;background:#2F7D4A}
        .actions button.start{background:#3B82D6}
        .actions button:disabled{opacity:.6}
        .empty{grid-column:1/-1;padding:70px 20px;text-align:center;font-size:20px;font-weight:600;color:#7A6D60}
        #error{display:none;margin:14px 22px 0;padding:10px 14px;border-radius:8px;background:#FBE3E0;color:#8E2A20;font-weight:600}
        @media(max-width:900px){main{grid-template-columns:1fr;padding:14px}aside{position:static}}
    </style>
</head>
<body>
<header>
    <h1>Oshxona</h1>
    <span class="count" id="count">0</span>
    <span class="spacer"></span>
    <span id="clock"></span>
    <select id="branch" aria-label="Filial">
        <option value="">Barcha filiallar</option>
        @foreach($branches as $branch)
            <option value="{{ $branch['key'] }}" @selected(($activeBranch['key'] ?? '') === $branch['key'])>{{ $branch['name'] }}</option>
        @endforeach
    </select>
    <button type="button" id="fullscreen">To‘liq ekran</button>
    <a href="{{ route('dashboard') }}">Admin panel</a>
</header>
<div id="error" role="alert"></div>
<main>
    <aside>
        <h2>Jami tayyorlash kerak</h2>
        <div id="totals"></div>
    </aside>
    <section class="board" id="board"></section>
</main>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const pollUrl = @json(route('admin.kitchen.poll'));
    const boardEl = document.getElementById('board');
    const totalsEl = document.getElementById('totals');
    const errorEl = document.getElementById('error');
    let board = @json($board);
    let signature = '';

    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const showError = (msg) => { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; };

    function waitLabel(iso) {
        const minutes = Math.max(0, Math.floor((Date.now() - new Date(iso).getTime()) / 60000));
        if (minutes < 60) return minutes + ' daq';
        if (minutes < 1440) return Math.floor(minutes / 60) + ' soat ' + (minutes % 60) + ' daq';
        return Math.floor(minutes / 1440) + ' kun';
    }

    function render() {
        const next = JSON.stringify(board);
        if (next === signature) return;
        signature = next;
        document.getElementById('count').textContent = board.orders.length + ' ta buyurtma';
        totalsEl.innerHTML = board.totals.length
            ? board.totals.map((t) => '<div class="total"><span>' + esc(t.name) + '</span><b>× ' + t.quantity + '</b></div>').join('')
            : '<div class="total"><span>Hozircha hech narsa yo‘q</span></div>';
        boardEl.innerHTML = board.orders.length ? board.orders.map((o) => {
            const items = o.items.map((i) => '<li><span class="qty">' + i.quantity + '×</span><span>' + esc(i.name)
                + (i.parts.length ? '<small>' + i.parts.map((p) => esc(p.name) + ' × ' + (p.quantity * i.quantity)).join(', ') + '</small>' : '')
                + '</span></li>').join('');
            return '<article class="card ' + esc(o.status) + '" data-created="' + esc(o.created_at) + '">'
                + '<div class="card-head"><span class="num">#' + esc(o.number) + '</span><span class="wait"></span></div>'
                + '<div class="meta"><span class="tag">' + (o.status === 'new' ? 'Yangi' : 'Tayyorlanmoqda') + '</span>'
                + esc(o.time) + ' · ' + (o.delivery_type === 'pickup' ? 'Olib ketish' : 'Yetkazish')
                + (o.branch ? ' · ' + esc(o.branch) : '') + ' · ' + esc(o.customer) + '</div>'
                + '<ul>' + items + '</ul>'
                + (o.note ? '<div class="note">' + esc(o.note) + '</div>' : '')
                + '<div class="actions">'
                + (o.status === 'new' ? '<button type="button" class="start" data-url="' + esc(o.status_url) + '" data-status="processing">Boshlash</button>' : '')
                + '<button type="button" data-url="' + esc(o.status_url) + '" data-status="ready">Tayyor</button>'
                + '</div></article>';
        }).join('') : '<div class="empty">Tayyorlanadigan buyurtma yo‘q</div>';
        tick();
    }

    function tick() {
        document.getElementById('clock').textContent = new Date().toLocaleTimeString('ru-RU', {hour: '2-digit', minute: '2-digit'});
        boardEl.querySelectorAll('.card').forEach((card) => {
            const created = card.dataset.created;
            card.querySelector('.wait').textContent = waitLabel(created);
            card.classList.toggle('late', Date.now() - new Date(created).getTime() > 30 * 60000);
        });
    }

    async function refresh() {
        try {
            const res = await fetch(pollUrl, {headers: {Accept: 'application/json'}});
            if (!res.ok) throw new Error();
            board = await res.json();
            showError('');
            render();
        } catch (_) {
            showError('Yangilab bo‘lmadi. Internetni tekshiring yoki sahifani yangilang.');
        }
    }

    boardEl.addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-status]');
        if (!btn) return;
        btn.closest('.actions').querySelectorAll('button').forEach((b) => b.disabled = true);
        try {
            const res = await fetch(btn.dataset.url, {
                method: 'PATCH',
                headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf},
                body: JSON.stringify({status: btn.dataset.status}),
            });
            if (!res.ok) throw new Error();
            await refresh();
        } catch (_) {
            signature = '';
            render();
            showError('Holatni o‘zgartirib bo‘lmadi.');
        }
    });

    document.getElementById('branch').addEventListener('change', (e) => {
        location.href = @json(route('admin.kitchen')) + '?branch=' + encodeURIComponent(e.target.value);
    });
    document.getElementById('fullscreen').addEventListener('click', () => {
        if (document.fullscreenElement) document.exitFullscreen();
        else document.documentElement.requestFullscreen?.();
    });

    render();
    setInterval(refresh, 8000);
    setInterval(tick, 20000);
})();
</script>
</body>
</html>
