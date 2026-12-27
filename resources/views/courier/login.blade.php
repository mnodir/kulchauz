<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <meta name="darkreader-lock">
    <style>:root{color-scheme:light only}</style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kulcha — Kuryer kirish</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #F6F0E4;
            font-family: Arial, sans-serif;
            color: #26211C;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 38px;
            background: #fff;
            border: 1px solid #DDD0B8;
            border-radius: 18px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 30px;
            letter-spacing: 3px;
            color: #8A6A22;
        }

        .logo p {
            margin-top: 8px;
            color: #7A6D60;
            font-size: 13px;
        }

        h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7A6D60;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DDD0B8;
            border-radius: 9px;
            margin-bottom: 18px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #B8923F;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #8A6A22;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #6B4A32;
        }

        .error {
            color: #a52a2a;
            font-size: 13px;
            margin: -10px 0 15px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #7A6D60;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo">
        <h1>KULCHA</h1>
        <p>Kuryer kabineti</p>
    </div>

    <h2>Tizimga kirish</h2>
    <p class="subtitle">Kuryer hisobingiz orqali davom eting.</p>

    <form method="POST" action="{{ route('courier.login.submit') }}">
        @csrf

        <label for="login">Telefon raqam yoki Login (Email)</label>
        <input
            type="text"
            id="login"
            name="login"
            value="{{ old('login', '+998 ') }}"
            placeholder="+998 90 123 45 67 yoki email"
            required
            autofocus
        >

        @error('login')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">Parol</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Parolingiz"
            required
        >

        <label for="show_password_courier" style="display:inline-flex;align-items:center;gap:8px;font-weight:500;font-size:13px;color:#5C4638;margin:-8px 0 16px;cursor:pointer;user-select:none">
            <input type="checkbox" id="show_password_courier" style="width:auto;margin:0;padding:0;accent-color:#8A6A22">
            Parolni ko‘rsatish
        </label>

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Kirish</button>
    </form>

    <div class="footer">
        © {{ date('Y') }} Kulcha. Barcha huquqlar himoyalangan.
    </div>
</div>
<script>
    (function () {
        const inp = document.getElementById('login');
        if (!inp) return;
        function fmt(val) {
            let d = String(val || '').replace(/\D/g, '');
            if (d.startsWith('998')) d = d.slice(3);
            d = d.slice(0, 9);
            let out = '+998';
            if (d.length > 0) out += ' ' + d.slice(0, 2);
            if (d.length > 2) out += ' ' + d.slice(2, 5);
            if (d.length > 5) out += ' ' + d.slice(5, 7);
            if (d.length > 7) out += ' ' + d.slice(7, 9);
            return d.length ? out : '+998 ';
        }
        function moveCaretAfterPrefix(toEnd) {
            setTimeout(() => {
                if (document.activeElement !== inp) return;
                const v = inp.value || '';
                if (v === '+998' || v === '+998 ') {
                    if (v !== '+998 ') inp.value = '+998 ';
                    inp.setSelectionRange(5, 5);
                } else if (toEnd) {
                    const len = v.length;
                    inp.setSelectionRange(len, len);
                } else if (v.startsWith('+998 ') && inp.selectionStart === inp.selectionEnd && inp.selectionStart < 5) {
                    inp.setSelectionRange(5, 5);
                }
            }, 0);
        }
        if (!inp.value || inp.value.trim() === '+998') inp.value = '+998 ';
        inp.focus();
        moveCaretAfterPrefix(true);
        inp.addEventListener('focus', () => moveCaretAfterPrefix(inp.value.trim() === '+998'));
        inp.addEventListener('click', () => moveCaretAfterPrefix(false));
        inp.addEventListener('input', () => {
            const v = inp.value;
            if (!v || v.trim() === '') return;
            if (/[a-zA-Z@]/.test(v)) {
                if (v.startsWith('+998 ')) inp.value = v.slice(5);
                else if (v.startsWith('+998')) inp.value = v.slice(4);
                return;
            }
            if (v === '+998' || v === '+99' || v === '+9' || v === '+') {
                return;
            }
            if (v.startsWith('+998') || /^\d+$/.test(v.trim())) {
                inp.value = fmt(v);
            }
        });
    })();
    (function () {
        const cb = document.getElementById('show_password_courier');
        const pwd = document.getElementById('password');
        if (!cb || !pwd) return;
        cb.addEventListener('change', () => {
            pwd.type = cb.checked ? 'text' : 'password';
        });
    })();
</script>
@include('partials.anti-inspect')
</body>
</html>
