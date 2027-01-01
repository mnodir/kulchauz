<style>
    .ord-pre{display:block;margin-top:4px;font-size:11.5px;font-weight:800;color:var(--t-deep,var(--brown));white-space:nowrap}
    .ps-hint{align-self:center;font-size:12.5px;color:var(--muted)}
    .ps-hint:empty{display:none}
    .ps-hint.ok{color:var(--green);font-weight:700}
    .ps-hint.err{color:var(--red);font-weight:700}
    .ps-handle{flex:0 0 auto;width:28px;height:40px;border:0;border-radius:8px;background:none;color:var(--muted);font-size:16px;letter-spacing:-2px;cursor:grab;touch-action:none;user-select:none;-webkit-user-select:none}
    .ps-handle:hover,.ps-handle:focus-visible{background:var(--t-soft,#F6EEDF);color:var(--t-main,var(--ink))}
    #psBody tr.ps-drag{background:var(--t-soft,#F6EEDF);box-shadow:0 6px 18px rgba(60,35,15,.15)}
    #psBody tr.ps-drag .ps-handle{cursor:grabbing}
</style>
<script>
(function () {
    const body = document.getElementById('psBody');
    const hint = document.getElementById('psHint');
    if (!body) return;
    const rows = () => [...body.querySelectorAll('tr[data-pid]')];
    const ids = () => rows().map((r) => Number(r.dataset.pid));
    let saved = ids();
    let queue = Promise.resolve();
    let drag = null;

    const say = (text, cls) => { hint.textContent = text; hint.className = 'ps-hint ' + (cls || ''); };

    function persist() {
        const next = ids();
        if (next.join() === saved.join()) return;
        say('Saqlanmoqda...');
        queue = queue.then(async () => {
            try {
                const res = await fetch(body.dataset.url, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                    body: JSON.stringify({ids: next}),
                });
                if (!res.ok) throw new Error();
                saved = next;
                say('Tartib saqlandi', 'ok');
            } catch (_) {
                const byId = new Map(rows().map((r) => [Number(r.dataset.pid), r]));
                saved.forEach((id) => body.appendChild(byId.get(id)));
                say('Tartibni saqlab bo‘lmadi', 'err');
            }
        });
    }

    function place(y) {
        const others = rows().filter((r) => r !== drag.row && r.style.display !== 'none');
        const before = others.find((r) => { const b = r.getBoundingClientRect(); return y < b.top + b.height / 2; });
        if (before) {
            if (drag.row.nextElementSibling !== before) body.insertBefore(drag.row, before);
        } else if (others.length) {
            const last = others[others.length - 1];
            if (last.nextElementSibling !== drag.row) last.after(drag.row);
        }
    }

    function autoScroll() {
        if (!drag) return;
        const edge = 80;
        const dy = drag.y < edge ? -12 : drag.y > window.innerHeight - edge ? 12 : 0;
        if (dy) { window.scrollBy(0, dy); place(drag.y); }
        drag.frame = requestAnimationFrame(autoScroll);
    }

    function move(e) { drag.y = e.clientY; place(e.clientY); }
    function end() {
        if (!drag) return;
        cancelAnimationFrame(drag.frame);
        drag.row.classList.remove('ps-drag');
        drag = null;
        document.removeEventListener('pointermove', move);
        document.removeEventListener('pointerup', end);
        document.removeEventListener('pointercancel', end);
        persist();
    }

    body.addEventListener('pointerdown', (e) => {
        const handle = e.target.closest('.ps-handle');
        if (!handle || e.button !== 0 || drag) return;
        e.preventDefault();
        handle.focus({preventScroll: true});
        drag = {row: handle.closest('tr'), y: e.clientY};
        drag.row.classList.add('ps-drag');
        document.addEventListener('pointermove', move);
        document.addEventListener('pointerup', end);
        document.addEventListener('pointercancel', end);
        drag.frame = requestAnimationFrame(autoScroll);
    });

    body.addEventListener('dragover', (e) => {
        if (!drag) return;
        e.preventDefault();
        drag.y = e.clientY;
        place(e.clientY);
    });
    body.addEventListener('drop', (e) => {
        if (!drag) return;
        e.preventDefault();
        place(e.clientY);
        end();
    });

    body.addEventListener('keydown', (e) => {
        const handle = e.target.closest('.ps-handle');
        if (!handle || (e.key !== 'ArrowUp' && e.key !== 'ArrowDown')) return;
        e.preventDefault();
        const row = handle.closest('tr');
        const visible = rows().filter((r) => r.style.display !== 'none');
        const target = visible[visible.indexOf(row) + (e.key === 'ArrowUp' ? -1 : 1)];
        if (!target) return;
        if (e.key === 'ArrowUp') target.before(row); else target.after(row);
        handle.focus();
        persist();
    });
})();
</script>
