<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <meta name="darkreader-lock">
    <style>:root{color-scheme:light only}</style>
    <title>Kulcha - Kuryer Login</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f5f7;
            font-family: Arial, sans-serif;
        }
        .login {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border: 1px solid #eee;
        }
        .logo { font-size: 30px; font-weight: 800; margin-bottom: 35px; }
        .logo span { color: #6346F8; }
        h2 { font-size: 25px; margin-bottom: 10px; }
        .subtitle { color: #888; margin-bottom: 30px; font-size: 14px; }
        label { display: block; font-size: 13px; margin-bottom: 9px; font-weight: bold; }
        input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            outline: none;
            margin-bottom: 22px;
            font-size: 14px;
        }
        input:focus { border-color: #6346F8; }
        button {
            width: 100%;
            padding: 16px;
            border: none;
            background: #6346F8;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #5034df; }
        .error { color: #dc2626; font-size: 13px; margin-bottom: 15px; }
        .footer { text-align: center; color: #999; font-size: 12px; margin-top: 25px; }
    </style>
</head>
<body>
<div class="login">
    <div class="logo">KULCHA<span>.</span></div>
    <h2>Kuryer kabineti</h2>
    <p class="subtitle">Davom etish uchun login ma'lumotlaringizni kiriting.</p>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('courier.login.submit') }}">
        @csrf
        <label>Email manzil</label>
        <input type="email" name="email" placeholder="courier@kulcha.local" value="{{ old('email') }}" required autofocus>

        <label>Parol</label>
        <input type="password" name="password" placeholder="Parolingizni kiriting" required>

        <button type="submit">Kuryer sifatida kirish</button>
    </form>

    <div class="footer">KULCHA DELIVERY SYSTEM</div>
</div>
</body>
</html>
