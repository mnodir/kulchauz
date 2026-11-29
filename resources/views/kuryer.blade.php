
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#5A2610">
    <title>Kulcha — Kuryer paneli</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --yellow:#F5A31A;
            --gold:#F5B52E;
            --brown:#5A2610;
            --red:#8E1B12;
            --bg:#FFF6E5;
            --surface:#FFFFFF;
            --soft:#FFFDF9;
            --cream:#FFF1D6;
            --line:#EFE0C6;
            --text:#4a1f0d;
            --muted:rgba(90,38,16,.62);
            --shadow:0 18px 40px -26px rgba(90,38,16,.5);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg:#17100c;
                --surface:#241913;
                --soft:#2a1d16;
                --cream:#33231a;
                --line:#43322a;
                --text:#fbeedd;
                --muted:rgba(251,238,221,.62);
                --shadow:0 18px 40px -26px rgba(0,0,0,.9);
            }
        }

        * {
            box-sizing:border-box;
            -webkit-tap-highlight-color:transparent;
        }

        html {
            -webkit-text-size-adjust:100%;
            scroll-behavior:smooth;
        }

        body {
            margin:0;
            min-height:100vh;
            color:var(--text);
            font-family:'Nunito',system-ui,sans-serif;
            line-height:1.5;
            background:
                radial-gradient(760px 340px at 4% -6%, rgba(245,163,26,.24), transparent 70%),
                radial-gradient(640px 320px at 100% 0%, rgba(245,181,46,.16), transparent 70%),
                var(--bg);
            background-attachment:fixed;
        }

        a { color:inherit; }

        .container {
            max-width:1120px;
            margin:0 auto;
            padding:max(16px,env(safe-area-inset-top)) 16px 90px;
        }

        /* HERO */
        .hero {
            position:relative;
            overflow:hidden;
            border-radius:30px;
            padding:28px 30px;
            color:#fff;
            background:linear-gradient(135deg,#4a1f0d 0%,#6b2d12 55%,#8E1B12 130%);
            box-shadow:0 28px 50px -30px rgba(90,38,16,.95);
            animation:rise .6s cubic-bezier(.2,.8,.2,1) both;
        }

        .hero::before,.hero::after {
            content:"";
            position:absolute;
            border-radius:50%;
            pointer-events:none;
        }

        .hero::before {
            right:-70px;
            top:-90px;
            width:280px;
            height:280px;
            background:radial-gradient(circle,rgba(245,181,46,.5),transparent 70%);
        }

        .hero::after {
            left:-60px;
            bottom:-110px;
            width:240px;
            height:240px;
            background:radial-gradient(circle,rgba(245,163,26,.28),transparent 70%);
        }

        .hero-row {
            position:relative;
            z-index:1;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            flex-wrap:wrap;
        }

        .who {
            display:flex;
            align-items:center;
            gap:16px;
            min-width:0;
        }

        .avatar {
            width:68px;
            height:68px;
            border-radius:50%;
            padding:3px;
            flex:none;
            background:linear-gradient(135deg,var(--yellow),var(--gold),#fff3);
        }

        .avatar img,.avatar .ini {
            width:100%;
            height:100%;
            border-radius:50%;
            display:block;
            object-fit:cover;
        }

        .avatar .ini {
            display:flex;
            align-items:center;
            justify-content:center;
            background:#5A2610;
            color:var(--gold);
            font-family:'Baloo 2',sans-serif;
            font-weight:800;
            font-size:28px;
        }

        .hello small {
            display:block;
            font-size:13px;
            font-weight:700;
            letter-spacing:.08em;
            text-transform:uppercase;
            color:rgba(255,255,255,.7);
        }

        .hello h1 {
            margin:2px 0 0;
            font-family:'Baloo 2',sans-serif;
            font-weight:800;
            font-size:28px;
            line-height:1.15;
            word-break:break-word;
        }

        .hello h1 span { color:var(--gold); }

        .hello p {
            margin:3px 0 0;
            font-size:14px;
            color:rgba(255,255,255,.75);
        }

        .actions {
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .pill {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            height:46px;
            padding:0 20px;
            border-radius:15px;
            font:800 14.5px 'Nunito',sans-serif;
            text-decoration:none;
            cursor:pointer;
            border:0;
            transition:transform .2s,background .2s,box-shadow .2s;
        }

        .pill svg {
            width:18px;
            height:18px;
            fill:none;
            stroke:currentColor;
            stroke-width:2;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .pill:hover { transform:translateY(-2px); }

        .pill.ghost {
            background:rgba(255,255,255,.12);
            color:#fff;
            border:1px solid rgba(255,255,255,.3);
            backdrop-filter:blur(6px);
        }

        .pill.ghost:hover { background:rgba(255,255,255,.22); }

        .pill.gold {
            background:linear-gradient(135deg,var(--yellow),var(--gold));
            color:#4a1f0d;
            box-shadow:0 12px 22px -12px rgba(245,163,26,1);
        }

        /* STATISTICS */
        .stats {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:14px;
            margin:20px 0 0;
        }

        .stat {
            position:relative;
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:22px;
            padding:18px 20px;
            display:flex;
            align-items:center;
            gap:14px;
            box-shadow:var(--shadow);
            overflow:hidden;
            animation:rise .6s cubic-bezier(.2,.8,.2,1) both;
        }

        .stat:nth-child(1) { animation-delay:.08s; }
        .stat:nth-child(2) { animation-delay:.14s; }
        .stat:nth-child(3) { animation-delay:.2s; }

        .stat-ico {
            width:50px;
            height:50px;
            border-radius:16px;
            flex:none;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,var(--yellow),var(--gold));
            color:#4a1f0d;
        }

        .stat-ico svg {
            width:25px;
            height:25px;
            fill:none;
            stroke:currentColor;
            stroke-width:1.9;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .stat small {
            display:block;
            font-size:12px;
            font-weight:800;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.07em;
        }

        .stat strong {
            font-family:'Baloo 2',sans-serif;
            font-size:25px;
            font-weight:800;
            line-height:1.15;
            word-break:break-word;
        }

        .section-title {
            display:flex;
            align-items:center;
            gap:12px;
            margin:34px 0 18px;
            font-family:'Baloo 2',sans-serif;
            font-weight:800;
            font-size:26px;
        }

        .section-title i {
            font-style:normal;
            font-size:13px;
            font-weight:800;
            padding:4px 12px;
            border-radius:999px;
            background:var(--cream);
            border:1px solid var(--line);
            font-family:'Nunito',sans-serif;
        }

        .section-title::after {
            content:"";
            flex:1;
            height:2px;
            background:linear-gradient(90deg,var(--line),transparent);
        }

        /* ORDERS */
        .orders {
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(340px,1fr));
            gap:22px;
        }

        .card {
            position:relative;
            display:flex;
            flex-direction:column;
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:26px;
            padding:0;
            box-shadow:var(--shadow);
            transition:transform .25s,box-shadow .25s;
            animation:rise .6s cubic-bezier(.2,.8,.2,1) both;
            animation-delay:calc(var(--i,0) * 70ms + .15s);
        }

        .card:hover { transform:translateY(-4px); }

        .card-head {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:18px 22px;
            border-radius:26px 26px 0 0;
            background:linear-gradient(135deg,rgba(245,163,26,.22),rgba(245,181,46,.08));
            border-bottom:1px dashed var(--line);
        }

        .order-no {
            margin:0;
            font-family:'Baloo 2',sans-serif;
            font-weight:800;
            font-size:22px;
            line-height:1.1;
        }

        .order-no small {
            display:block;
            font-family:'Nunito',sans-serif;
            font-size:11.5px;
            font-weight:800;
            letter-spacing:.08em;
            text-transform:uppercase;
            color:var(--muted);
        }

        .badge {
            font-size:12px;
            font-weight:800;
            padding:6px 12px;
            border-radius:999px;
            white-space:nowrap;
            background:var(--surface);
            border:1px solid var(--line);
        }

        .card-body {
            padding:20px 22px 22px;
            display:flex;
            flex-direction:column;
            flex:1;
        }

        .info {
            display:grid;
            gap:12px;
            margin-bottom:18px;
        }

        .row {
            display:flex;
            gap:12px;
            align-items:flex-start;
        }

        .row-ico {
            width:36px;
            height:36px;
            border-radius:12px;
            background:var(--cream);
            flex:none;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .row-ico svg {
            width:18px;
            height:18px;
            fill:none;
            stroke:var(--text);
            stroke-width:1.9;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .row-main { flex:1; min-width:0; }

        .row small {
            display:block;
            font-size:11.5px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:var(--muted);
            line-height:1.2;
            margin-bottom:2px;
        }

        .row .val {
            font-weight:800;
            font-size:15.5px;
            word-break:break-word;
        }

        .row .val.muted {
            color:var(--muted);
            font-weight:600;
        }

        .row a.val {
            text-decoration:none;
            color:var(--red);
        }

        @media (prefers-color-scheme: dark) {
            .row a.val { color:var(--gold); }
        }

        .copy {
            flex:none;
            width:34px;
            height:34px;
            border-radius:11px;
            border:1px solid var(--line);
            background:var(--soft);
            color:var(--text);
            cursor:pointer;
            display:flex;
            align-items:center;
            justify-content:center;
            transition:background .2s,transform .2s;
        }

        .copy:hover {
            background:var(--cream);
            transform:scale(1.06);
        }

        .copy svg {
            width:16px;
            height:16px;
            fill:none;
            stroke:currentColor;
            stroke-width:2;
            stroke-linecap:round;
            stroke-linejoin:round;
        }

        .note {
            margin-top:2px;
            padding:11px 14px;
            border-radius:14px;
            background:var(--cream);
            border-left:4px solid var(--yellow);
            font-weight:700;
            font-size:14.5px;
        }

        .items-title {
            margin:0 0 9px;
            font-size:12px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:var(--muted);
        }

        .items {
            list-style:none;
            margin:0 0 18px;
            padding:0;
            border:1px solid var(--line);
            border-radius:18px;
            overflow:hidden;
        }

        .items li {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:12px 14px;
            margin:0;
            background:var(--soft);
            font-weight:700;
            font-size:14.5px;
        }

        .items li + li { border-top:1px dashed var(--line); }

        .items .name {
            display:flex;
            align-items:center;
            gap:10px;
            min-width:0;
        }

        .qty {
            flex:none;
            min-width:38px;
            text-align:center;
            font-size:12.5px;
            font-weight:800;
            padding:3px 9px;
            border-radius:999px;
            background:linear-gradient(135deg,var(--yellow),var(--gold));
            color:#4a1f0d;
        }

        .items .sum {
            white-space:nowrap;
            color:var(--muted);
            font-size:13.5px;
        }

        .card-foot { margin-top:auto; }

        .total {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:15px 18px;
            border-radius:18px;
            margin-bottom:14px;
            background:linear-gradient(135deg,#5A2610,#8E1B12);
            color:#fff;
        }

        .total small {
            font-size:12px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:rgba(255,255,255,.75);
        }

        .price {
            margin:0;
            font-family:'Baloo 2',sans-serif;
            font-size:27px;
            font-weight:800;
            line-height:1;
            color:var(--gold);
        }

        .price em {
            font-style:normal;
            font-size:15px;
            font-weight:700;
            margin-left:4px;
            color:#fff;
        }

        /* ORDER STATUS */
        .status-box {
            margin-bottom:14px;
            padding:16px;
            border:1px solid var(--line);
            border-radius:18px;
            background:var(--soft);
        }

        .status-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            margin-bottom:12px;
        }

        .status-heading strong {
            font-size:13px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.06em;
            color:var(--muted);
        }

        .status-chip {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:800;
            background:var(--cream);
            border:1px solid var(--line);
        }

        .status-chip::before {
            content:"";
            width:7px;
            height:7px;
            border-radius:50%;
            background:var(--yellow);
        }

        .status-chip.done {
            background:#d9f8df;
            color:#17652a;
            border-color:#b8e9c1;
        }

        .status-chip.done::before { background:#239b45; }

        .status-select {
            width:100%;
            height:46px;
            padding:0 12px;
            border:1px solid var(--line);
            border-radius:10px;
            outline:none;
            background:var(--surface);
            color:var(--text);
            font:700 14px 'Nunito',sans-serif;
        }

        .status-select:focus {
            border-color:var(--yellow);
            box-shadow:0 0 0 3px rgba(245,163,26,.15);
        }

        .status-submit {
            width:100%;
            min-height:46px;
            margin-top:10px;
            padding:10px 14px;
            border:0;
            border-radius:10px;
            background:linear-gradient(135deg,var(--yellow),var(--gold));
            color:#4a1f0d;
            font:800 14px 'Nunito',sans-serif;
            cursor:pointer;
            transition:filter .2s,transform .2s;
        }

        .status-submit:hover {
            filter:brightness(1.04);
            transform:translateY(-1px);
        }

        .status-submit:active { transform:scale(.99); }

        .status-done {
            padding:12px;
            border-radius:10px;
            background:#d9f8df;
            color:#17652a;
            font-weight:800;
            text-align:center;
        }

        /* ACTION BUTTONS */
        .cta {
            display:grid;
            grid-template-columns:1fr 1.5fr;
            gap:10px;
        }

        .btn {
            display:flex;
            align-items:center;
            justify-content:center;
            gap:9px;
            min-height:54px;
            padding:10px;
            border-radius:17px;
            font:800 15px 'Nunito',sans-serif;
            text-decoration:none;
            cursor:pointer;
            border:0;
            transition:transform .2s,box-shadow .2s,filter .2s;
        }

        .btn:hover { transform:translateY(-2px); }

        .btn svg {
            width:20px;
            height:20px;
            fill:none;
            stroke:currentColor;
            stroke-width:2;
            stroke-linecap:round;
            stroke-linejoin:round;
            flex:none;
        }

        .btn.call {
            background:var(--cream);
            color:var(--text);
            border:1.5px solid var(--line);
        }

        .btn.go {
            background:linear-gradient(135deg,var(--yellow),var(--gold));
            color:#4a1f0d;
            box-shadow:0 14px 26px -14px rgba(245,163,26,1);
        }

        .btn.go:hover {
            box-shadow:0 18px 30px -14px rgba(245,163,26,1);
        }

        .no-loc {
            grid-column:2;
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:54px;
            border-radius:17px;
            margin:0;
            border:1.5px dashed var(--line);
            color:var(--muted);
            font-weight:700;
            font-size:13.5px;
            text-align:center;
            padding:0 8px;
        }

        /* ALERTS */
        .alert {
            margin:0 0 18px;
            padding:14px 18px;
            border-radius:12px;
            font-weight:800;
        }

        .alert-success {
            background:#d9f8df;
            color:#17652a;
            border:1px solid #b8e9c1;
        }

        .alert-error {
            background:#ffe0dc;
            color:#9b2115;
            border:1px solid #ffc4bc;
        }

        /* EMPTY */
        .empty {
            background:var(--surface);
            border:1.5px dashed var(--line);
            border-radius:30px;
            padding:64px 24px;
            text-align:center;
            box-shadow:var(--shadow);
            animation:rise .6s cubic-bezier(.2,.8,.2,1) both;
        }

        .empty-ico {
            width:96px;
            height:96px;
            margin:0 auto 18px;
            border-radius:50%;
            font-size:44px;
            background:linear-gradient(135deg,var(--cream),var(--surface));
            border:1px solid var(--line);
            display:flex;
            align-items:center;
            justify-content:center;
            animation:float 3.2s ease-in-out infinite;
        }

        .empty h3 {
            margin:0 0 6px;
            font-family:'Baloo 2',sans-serif;
            font-weight:800;
            font-size:25px;
        }

        .empty p {
            margin:0;
            color:var(--muted);
            font-weight:600;
        }

        /* TOAST */
        .toast {
            position:fixed;
            left:50%;
            bottom:calc(24px + env(safe-area-inset-bottom));
            transform:translate(-50%,30px);
            opacity:0;
            background:#4a1f0d;
            color:#fff;
            padding:12px 20px;
            border-radius:999px;
            font-weight:800;
            font-size:14px;
            box-shadow:0 14px 30px -10px rgba(0,0,0,.5);
            pointer-events:none;
            transition:all .3s;
            z-index:50;
        }

        .toast.show {
            opacity:1;
            transform:translate(-50%,0);
        }

        @keyframes rise {
            from { opacity:0; transform:translateY(18px); }
            to { opacity:1; transform:none; }
        }

        @keyframes float {
            0%,100% { transform:translateY(0); }
            50% { transform:translateY(-8px); }
        }

        @media(max-width:760px) {
            .stats { grid-template-columns:1fr 1fr; }
            .stats .stat:first-child { grid-column:1/-1; }
        }

        @media(max-width:420px) {
            .orders { grid-template-columns:1fr; }
        }

        @media(max-width:600px) {
            .container {
                padding-left:12px;
                padding-right:12px;
            }

            .hero {
                padding:22px 18px;
                border-radius:24px;
            }

            .hello h1 { font-size:23px; }
            .avatar { width:58px; height:58px; }
            .actions { width:100%; }
            .actions .pill,.actions form { flex:1; }
            .actions form .pill { width:100%; }
            .section-title { font-size:22px; }
            .cta { grid-template-columns:1fr; }
            .no-loc { grid-column:1; }
        }

        @media(prefers-reduced-motion:reduce) {
            * {
                animation:none!important;
                transition:none!important;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $hour = now()->hour;

    $greeting = $hour < 5
        ? 'Xayrli tun'
        : ($hour < 12 ? 'Xayrli tong' : ($hour < 18 ? 'Xayrli kun' : 'Xayrli kech'));

    $initial = mb_strtoupper(mb_substr($user->name ?? 'K', 0, 1));

    $withLocation = $orders->filter(fn ($o) => $o->latitude && $o->longitude)->count();

    $statusNames = [
        'pending' => 'Kutilmoqda',
        'processing' => 'Tayyorlanmoqda',
        'on_the_way' => 'Yo‘lda',
        'delivered' => 'Yetkazildi',
        'cancelled' => 'Bekor qilingan',
    ];
@endphp

<div class="container">

    {{-- XABARLAR --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- HERO --}}
    <header class="hero">
        <div class="hero-row">
            <div class="who">
                <div class="avatar">
                    @if(!empty($user->profile_photo))
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profil rasmi">
                    @else
                        <div class="ini">{{ $initial }}</div>
                    @endif
                </div>

                <div class="hello">
                    <small>Kulcha Courier</small>
                    <h1>{{ $greeting }}, <span>{{ $user->name }}</span>!</h1>
                    <p>{{ now()->format('d.m.Y') }} · Yo'lingiz oq bo'lsin 🚴</p>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('profile.edit') }}" class="pill ghost">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-1a8 8 0 0 1 16 0v1"/>
                    </svg>
                    Profil
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="pill gold">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                        </svg>
                        Chiqish
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- STATISTIKA --}}
    <section class="stats" aria-label="Statistika">
        <div class="stat">
            <div class="stat-ico">
                <svg viewBox="0 0 24 24">
                    <path d="M6 8h12l-1 12H7L6 8Z"/>
                    <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                </svg>
            </div>
            <div>
                <small>Buyurtmalar</small>
                <strong>{{ $orders->count() }} ta</strong>
            </div>
        </div>

        <div class="stat">
            <div class="stat-ico">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="6" width="18" height="12" rx="2"/>
                    <circle cx="12" cy="12" r="2.6"/>
                </svg>
            </div>
            <div>
                <small>Umumiy summa</small>
                <strong>{{ number_format($orders->sum('total'), 0, '.', ' ') }} so‘m</strong>
            </div>
        </div>

        <div class="stat">
            <div class="stat-ico">
                <svg viewBox="0 0 24 24">
                    <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/>
                    <circle cx="12" cy="9.5" r="2.5"/>
                </svg>
            </div>
            <div>
                <small>Lokatsiya bilan</small>
                <strong>{{ $withLocation }} ta</strong>
            </div>
        </div>
    </section>

    <h2 class="section-title">
        Mening buyurtmalarim
        <i>{{ $orders->count() }}</i>
    </h2>

    @forelse($orders as $order)

        @if($loop->first)
            <div class="orders">
        @endif

        <article class="card" style="--i:{{ $loop->index }}">

            <div class="card-head">
                <h3 class="order-no">
                    <small>Buyurtma</small>
                    #{{ $order->order_number }}
                </h3>

                <span class="badge">
                    {{ $order->items->count() }} xil mahsulot
                </span>
            </div>

            <div class="card-body">

                {{-- MIJOZ MA'LUMOTLARI --}}
                <div class="info">

                    <div class="row">
                        <div class="row-ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21v-1a8 8 0 0 1 16 0v1"/>
                            </svg>
                        </div>

                        <div class="row-main">
                            <small>Mijoz</small>
                            <div class="val">{{ $order->customer_name }}</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="row-ico">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 18a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 3.2 2 2 0 0 1 4.1 1h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                            </svg>
                        </div>

                        <div class="row-main">
                            <small>Telefon</small>
                            <a class="val" href="tel:{{ $order->customer_phone }}">
                                {{ $order->customer_phone }}
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="row-ico">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/>
                                <circle cx="12" cy="9.5" r="2.5"/>
                            </svg>
                        </div>

                        <div class="row-main">
                            <small>Manzil</small>
                            <div class="val">{{ $order->address }}</div>
                        </div>

                        <button
                            type="button"
                            class="copy"
                            data-copy="{{ $order->address }}"
                            aria-label="Manzilni nusxalash"
                            title="Nusxalash"
                        >
                            <svg viewBox="0 0 24 24">
                                <rect x="9" y="9" width="11" height="11" rx="2"/>
                                <path d="M5 15V5a2 2 0 0 1 2-2h10"/>
                            </svg>
                        </button>
                    </div>

                    <div class="row">
                        <div class="row-ico">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 4h14a1 1 0 0 1 1 1v11l-4 4H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z"/>
                                <path d="M8 9h8M8 13h5"/>
                            </svg>
                        </div>

                        <div class="row-main">
                            <small>Izoh</small>

                            @if($order->note)
                                <div class="note">{{ $order->note }}</div>
                            @else
                                <div class="val muted">Izoh yo‘q</div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- MAHSULOTLAR --}}
                <p class="items-title">Mahsulotlar</p>

                <ul class="items">
                    @foreach($order->items as $item)
                        <li>
                            <span class="name">
                                <span class="qty">× {{ $item->quantity }}</span>
                                {{ $item->product_name }}
                            </span>

                            <span class="sum">
                                {{ number_format($item->total, 0, '.', ' ') }} so‘m
                            </span>
                        </li>
                    @endforeach
                </ul>

                {{-- JAMI VA STATUS --}}
                <div class="card-foot">

                    <div class="total">
                        <small>Jami to‘lov</small>
                        <p class="price">
                            {{ number_format($order->total, 0, '.', ' ') }}
                            <em>so‘m</em>
                        </p>
                    </div>

                    {{-- BUYURTMA STATUSI --}}
                    <div class="status-box">

                        <div class="status-heading">
                            <strong>Buyurtma holati</strong>

                            <span class="status-chip {{ $order->status === 'delivered' ? 'done' : '' }}">
                                {{ $statusNames[$order->status] ?? $order->status }}
                            </span>
                        </div>

                        @if($order->status === 'delivered')

                            <div class="status-done">
                                ✓ Buyurtma yetkazib berilgan
                            </div>

                        @elseif($order->status === 'processing')

                            <form
                                action="{{ route('courier.orders.status', $order->id) }}"
                                method="POST"
                                onsubmit="return confirm('Buyurtma holatini o‘zgartirmoqchimisiz?')"
                            >
                                @csrf
                                @method('PATCH')

                                <select name="status" class="status-select" required>
                                    <option value="on_the_way">Yo‘lda</option>
                                    <option value="delivered">Yetkazildi</option>
                                </select>

                                <button type="submit" class="status-submit">
                                    Statusni yangilash
                                </button>
                            </form>

                        @elseif($order->status === 'on_the_way')

                            <form
                                action="{{ route('courier.orders.status', $order->id) }}"
                                method="POST"
                                onsubmit="return confirm('Buyurtmani yetkazilgan deb belgilaysizmi?')"
                            >
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="delivered">

                                <button type="submit" class="status-submit">
                                    ✓ Yetkazildi deb belgilash
                                </button>
                            </form>

                        @else

                            <div class="status-done">
                                Hozirgi holat: {{ $statusNames[$order->status] ?? $order->status }}
                            </div>

                        @endif

                    </div>

                    {{-- QO‘NG‘IROQ VA XARITA --}}
                    <div class="cta">

                        <a class="btn call" href="tel:{{ $order->customer_phone }}">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 18a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 3.2 2 2 0 0 1 4.1 1h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>
                            </svg>
                            Qo‘ng‘iroq
                        </a>

                        @if($order->latitude && $order->longitude)

                            <a
                                class="btn go"
                                target="_blank"
                                rel="noopener"
                                href="https://www.google.com/maps/dir/?api=1&destination={{ $order->latitude }},{{ $order->longitude }}"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 11l18-8-8 18-2-8-8-2Z"/>
                                </svg>
                                Manzilga borish
                            </a>

                        @else

                            <p class="no-loc">Lokatsiya belgilanmagan.</p>

                        @endif

                    </div>
                </div>

            </div>
        </article>

        @if($loop->last)
            </div>
        @endif

    @empty

        <div class="empty">
            <div class="empty-ico">🧺</div>
            <h3>Hozircha buyurtmalar yo‘q</h3>
            <p>Admin sizga buyurtma biriktirganda shu yerda ko‘rinadi.</p>
        </div>

    @endforelse

</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(function () {
    const toast = document.getElementById('toast');
    let timer;

    function show(text) {
        toast.textContent = text;
        toast.classList.add('show');

        clearTimeout(timer);

        timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 1800);
    }

    async function copy(text) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';

                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }

            show('Manzil nusxalandi ✓');

        } catch (e) {
            show('Nusxalab bo‘lmadi');
        }
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-copy]');

        if (btn) {
            copy(btn.getAttribute('data-copy'));
        }
    });
})();
</script>

</body>
</html>
