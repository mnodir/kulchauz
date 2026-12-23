
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>KULCHA — Tizimga kirish</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #F8F4EC;
            color: #2E1B12;
            font-family: 'DM Sans', sans-serif;
        }

        .guest-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
        }

        .guest-shell {
            width: 100%;
            max-width: 880px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #FFFDF9;
            border: 1px solid rgba(90, 38, 16, .11);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 22px 54px -32px rgba(48, 24, 10, .28);
        }

        .guest-brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px 38px;
            color: #FFF9F0;
            background: #4D2117;
            overflow: hidden;
        }

        .guest-brand-link {
            position: relative;
            z-index: 1;
            display: inline-flex;
            flex-direction: column;
            text-decoration: none;
            color: #FFF9F0;
            width: fit-content;
            line-height: 1;
        }

        .guest-brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 36px;
            font-weight: 500;
            letter-spacing: -.02em;
            color: #FFF9F0;
        }

        .guest-brand-sub {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .28em;
            color: rgba(243, 223, 193, .68);
            margin-top: 5px;
            text-transform: uppercase;
        }

        .guest-brand-copy {
            position: relative;
            z-index: 1;
            margin: 34px 0;
        }

        .guest-brand-tag {
            display: inline-block;
            color: rgba(243, 223, 193, .72);
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .guest-brand-copy h1 {
            margin: 0 0 16px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px;
            line-height: 1.14;
            font-weight: 500;
            letter-spacing: -.02em;
            color: #FFF9F0;
        }

        .guest-brand-copy p {
            margin: 0;
            font-size: 14px;
            line-height: 1.72;
            color: rgba(248, 239, 228, .74);
        }

        .guest-back-link {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #F3DFC1;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            width: fit-content;
            padding-bottom: 3px;
            border-bottom: 1px solid rgba(243, 223, 193, .32);
            transition: border-color .2s ease, transform .2s ease;
        }

        .guest-back-link:hover {
            border-color: #F3DFC1;
            transform: translateX(-2px);
        }

        .guest-card {
            width: 100%;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #FFFDF9;
        }

        .guest-card label {
            color: #5C4638 !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            letter-spacing: .02em;
        }
        .guest-card input[type="text"],
        .guest-card input[type="email"],
        .guest-card input[type="tel"],
        .guest-card input[type="password"] {
            border-radius: 6px !important;
            border: 1px solid rgba(90, 38, 16, .2) !important;
            background: #FFFFFF !important;
            color: #2E1B12 !important;
            padding: 10px 13px !important;
            box-shadow: none !important;
            transition: border-color .2s ease, box-shadow .2s ease !important;
        }
        .guest-card input[type="text"]:focus,
        .guest-card input[type="email"]:focus,
        .guest-card input[type="tel"]:focus,
        .guest-card input[type="password"]:focus {
            border-color: #4D2117 !important;
            box-shadow: 0 0 0 3px rgba(77, 33, 23, .1) !important;
            outline: none !important;
        }
        .guest-card input[type="checkbox"] {
            border-radius: 4px !important;
            border-color: rgba(90, 38, 16, .3) !important;
            color: #4D2117 !important;
        }
        .guest-card button[type="submit"] {
            background: #4D2117 !important;
            color: #FFF9F0 !important;
            border-radius: 6px !important;
            padding: 10px 22px !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            letter-spacing: .12em !important;
            box-shadow: none !important;
            transition: background .2s ease, transform .15s ease !important;
        }
        .guest-card button[type="submit"]:hover {
            background: #3A1710 !important;
            transform: translateY(-1px);
        }
        .guest-card a {
            color: #8E1B12 !important;
        }
        .guest-card a:hover {
            color: #4D2117 !important;
        }

        .guest-mobile-brand {
            display: none;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(90, 38, 16, .1);
        }

        .guest-mobile-brand a.brand-mini {
            display: inline-flex;
            flex-direction: column;
            text-decoration: none;
            line-height: 1;
        }

        .guest-mobile-brand a.brand-mini strong {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 26px;
            font-weight: 500;
            color: #4D2117;
        }

        .guest-mobile-brand a.brand-mini small {
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .24em;
            color: #8C7666;
            margin-top: 3px;
        }

        .guest-mobile-back {
            font-size: 12.5px;
            font-weight: 700;
            color: #8E1B12;
            text-decoration: none;
        }

        @media (max-width: 820px) {
            .guest-page {
                padding: 14px 10px;
            }
            .guest-shell {
                max-width: 440px;
                width: 100%;
                grid-template-columns: minmax(0, 1fr);
                border-radius: 12px;
            }
            .guest-brand-panel {
                display: none;
            }
            .guest-mobile-brand {
                display: flex;
            }
            .guest-card {
                padding: 20px 16px 24px;
                min-width: 0;
                max-width: 100%;
                overflow-x: hidden;
            }
        }
    </style>
</head>

<body>
    <main class="guest-page">
        <div class="guest-shell">
            <aside class="guest-brand-panel" aria-label="Kulcha by Deya">
                <a href="{{ url('/') }}" class="guest-brand-link">
                    <span class="guest-brand-name">Kulcha</span>
                    <span class="guest-brand-sub">BY DEYA</span>
                </a>

                <div class="guest-brand-copy">
                    <span class="guest-brand-tag">JIZZAX · QANDOLAT UYI &amp; KAFE</span>
                    <h1>Tandirdan yangi uzilgan kulcha va shirinliklar</h1>
                    <p>Shaxsiy hisobingiz orqali tezroq buyurtma bering, buyurtmalaringiz holatini kuzating va maxsus chegirmalardan foydalaning.</p>
                </div>

                <a href="{{ url('/') }}" class="guest-back-link">← Bosh sahifaga qaytish</a>
            </aside>

            <div class="guest-card">
                <div class="guest-mobile-brand">
                    <a href="{{ url('/') }}" class="brand-mini">
                        <strong>Kulcha</strong>
                        <small>BY DEYA</small>
                    </a>
                    <a href="{{ url('/') }}" class="guest-mobile-back">← Bosh sahifa</a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </main>
@include('partials.anti-inspect')
</body>
</html>
