@unless(auth()->check() && auth()->user()->is_admin)
<script>
(function () {
    document.addEventListener('contextmenu', function (e) {
        if (e.target && /^(INPUT|TEXTAREA)$/.test(e.target.tagName)) return;
        e.preventDefault();
    });

    document.addEventListener('dragstart', function (e) {
        if (e.target && e.target.tagName === 'IMG') {
            e.preventDefault();
        }
    });

    document.addEventListener('keydown', function (e) {
        const key = (e.key || '').toLowerCase();
        const code = e.code || '';
        const ctrlOrCmd = e.ctrlKey || e.metaKey;

        // F12
        if (e.key === 'F12' || code === 'F12' || e.keyCode === 123) {
            e.preventDefault();
            return false;
        }

        // Ctrl/Cmd + Shift + I / J / C / K
        if (ctrlOrCmd && e.shiftKey && (['i', 'j', 'c', 'k'].includes(key) || ['KeyI', 'KeyJ', 'KeyC', 'KeyK'].includes(code))) {
            e.preventDefault();
            return false;
        }

        // Cmd + Option + I / J / C / U / E / K (Mac klaviaturasida Option bilan e.code tekshiriladi)
        if (e.metaKey && e.altKey && (['i', 'j', 'c', 'u', 'e', 'k'].includes(key) || ['KeyI', 'KeyJ', 'KeyC', 'KeyU', 'KeyE', 'KeyK'].includes(code))) {
            e.preventDefault();
            return false;
        }

        // Ctrl/Cmd + U (View Source) va Ctrl/Cmd + S (Save Page)
        if (ctrlOrCmd && (['u', 's'].includes(key) || ['KeyU', 'KeyS'].includes(code))) {
            e.preventDefault();
            return false;
        }
    }, true);
})();
</script>
@endunless
