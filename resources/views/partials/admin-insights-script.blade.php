<script>
(function () {
    const $ = id => document.getElementById(id);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    const money = n => Math.round(Number(n || 0)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' so‘m';
    const read = (key, fallback) => { try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch (_) { return fallback; } };
    const write = (key, value) => { try { localStorage.setItem(key, JSON.stringify(value)); } catch (_) {} };

    const days = ['Yakshanba', 'Dushanba', 'Seshanba', 'Chorshanba', 'Payshanba', 'Juma', 'Shanba'];
    const tick = () => {
        const d = new Date();
        $('sideClockTime').textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
        $('sideClockDate').textContent = days[d.getDay()] + ', ' + d.getDate() + '-' + months[d.getMonth()] + ' ' + d.getFullYear();
    };
    tick();
    setInterval(tick, 10000);

    $('branchSwitch').addEventListener('change', e => {
        const tab = document.querySelector('.page.active')?.id || 'overview';
        window.location.href = @json(route('dashboard')) + '?branch=' + encodeURIComponent(e.target.value) + '#' + tab;
    });

    const pills = (container, onPick) => {
        const buttons = [...container.querySelectorAll('button')];
        buttons.forEach(btn => btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.toggle('active', b === btn));
            onPick(btn);
        }));
    };

    pills($('financePeriods'), btn => {
        document.querySelectorAll('.fin-period').forEach(p => { p.hidden = p.dataset.period !== btn.dataset.period; });
    });

    const cards = @json($customerCards);
    const statuses = { new: 'Yangi', processing: 'Tayyorlanmoqda', ready: 'Tayyor', on_the_way: 'Yetkazilmoqda', completed: 'Yetkazildi', cancelled: 'Bekor qilingan' };
    const modal = $('customerModal');
    const closeCard = () => { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); };
    const openCard = id => {
        const c = cards[id];
        if (!c) return;
        $('custName').textContent = c.name;
        $('custMeta').textContent = [c.phone, c.email, 'Ro‘yxatdan o‘tgan: ' + c.joined].filter(Boolean).join(' · ');
        const favorites = c.favorites.length
            ? c.favorites.map(f => '<div class="ins-row"><div>' + esc(f.name) + '<small>' + money(f.total) + '</small></div><strong>' + f.quantity + ' dona</strong></div>').join('')
            : '<div class="empty">Hali buyurtma yo‘q</div>';
        const history = c.history.length
            ? c.history.map(o => {
                const cls = ['completed', 'ready'].includes(o.status) ? 'completed' : (o.status === 'cancelled' ? 'cancelled' : 'pending');
                return '<div class="cust-order"><strong>#' + esc(o.number) + ' · ' + esc(o.date) + '</strong><strong style="text-align:right">' + money(o.total) + '</strong>'
                    + '<small>' + esc(o.items) + '</small><span class="status ' + cls + '">' + esc(statuses[o.status] || o.status) + '</span></div>';
            }).join('')
            : '<div class="empty">Buyurtmalar tarixi bo‘sh</div>';
        $('custBody').innerHTML = '<div class="cust-kpis">'
            + '<div class="od-box"><label>Buyurtmalar</label><b>' + c.orders + ' ta</b></div>'
            + '<div class="od-box"><label>Jami xarid</label><b>' + money(c.spent) + '</b></div>'
            + '<div class="od-box"><label>O‘rtacha baho</label><b>' + (c.rating ? '★ ' + c.rating : '—') + '</b></div>'
            + '</div><h4 class="cust-sub">Sevimli mahsulotlar</h4>' + favorites
            + '<h4 class="cust-sub">Buyurtmalar tarixi</h4>' + history;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    };
    document.querySelectorAll('[data-customer]').forEach(el => el.addEventListener('click', () => openCard(el.dataset.customer)));
    $('custClose').addEventListener('click', closeCard);
    modal.addEventListener('click', e => { if (e.target === modal) closeCard(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCard(); });

    const notes = [...document.querySelectorAll('.note-item')];
    const seen = new Set(read('kulcha-admin-seen', []));
    const paintNotes = () => {
        let unread = 0;
        notes.forEach(n => {
            const isUnread = !seen.has(n.dataset.id);
            n.classList.toggle('unread', isUnread);
            if (isUnread) unread++;
        });
        [$('notifBadge'), $('noteNavCount')].forEach(badge => {
            badge.textContent = unread;
            badge.hidden = unread === 0;
        });
        write('kulcha-admin-seen', [...seen].slice(-500));
    };
    notes.forEach(n => n.addEventListener('click', () => {
        seen.add(n.dataset.id);
        paintNotes();
        openPage('orders');
        document.querySelector('tr.ord-row[data-order-id="' + n.dataset.order + '"] .js-order-detail')?.click();
    }));
    $('notesReadAll').addEventListener('click', () => { notes.forEach(n => seen.add(n.dataset.id)); paintNotes(); });
    pills($('noteFilters'), btn => {
        let shown = 0;
        notes.forEach(n => {
            n.hidden = btn.dataset.filter !== 'all' && n.dataset.type !== btn.dataset.filter;
            if (!n.hidden) shown++;
        });
        $('noteEmpty').hidden = shown > 0;
    });
    paintNotes();

    const look = Object.assign({ theme: 'kulcha', banner: 'sky', version: 2 }, read('kulcha-admin-look', {}));
    const applyLook = () => {
        const root = document.documentElement;
        if (look.theme === 'kulcha') delete root.dataset.theme; else root.dataset.theme = look.theme;
        if (look.banner === 'sky') delete root.dataset.banner; else root.dataset.banner = look.banner;
        $('lookThemes').querySelectorAll('.look-opt').forEach(b => b.classList.toggle('active', b.dataset.value === look.theme));
        $('lookBanners').querySelectorAll('.look-opt').forEach(b => b.classList.toggle('active', b.dataset.value === look.banner));
        write('kulcha-admin-look', look);
    };
    $('lookThemes').querySelectorAll('.look-opt').forEach(b => b.addEventListener('click', () => { look.theme = b.dataset.value; applyLook(); }));
    $('lookBanners').querySelectorAll('.look-opt').forEach(b => b.addEventListener('click', () => { look.banner = b.dataset.value; applyLook(); }));
    $('lookReset').addEventListener('click', () => { look.theme = 'kulcha'; look.banner = 'sky'; applyLook(); });
    applyLook();
})();
</script>
