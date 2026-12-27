<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#1E140E">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kulcha — Oshxona</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            color-scheme:light only;
            --bg:#F7F2E8;--surface:#FFFCF6;--soft:#F6EEDF;--line:#E8DCC6;--line-soft:#F0E7D7;
            --ink:#2A1A11;--text:#3F2E22;--muted:#85735F;
            --gold:#C8923B;--gold-light:#FFD68A;--gold-deep:#8C5E18;--gold-soft:#F7EBD3;
            --brown:#4D2117;--brown2:#752C1B;--dark:#1E140E;
            --green:#2F6F4A;--green-soft:#E3EFE5;--blue:#2D5F9A;--blue-soft:#E4ECF6;--red:#B23A2C;--red-soft:#F8E3DE;
            --head:'Playfair Display',Georgia,serif;--body:'DM Sans',system-ui,sans-serif;
            --shadow:0 1px 2px rgba(60,35,15,.05),0 14px 34px -18px rgba(60,35,15,.28);
        }
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;color:var(--text);font:500 14px/1.45 var(--body);-webkit-font-smoothing:antialiased;
            background:radial-gradient(900px 480px at 8% -8%,rgba(200,146,59,.16),transparent 60%),radial-gradient(700px 420px at 100% 0,rgba(117,44,27,.07),transparent 60%),var(--bg);background-attachment:fixed}
        button,input,select{font:inherit;color:inherit}
        button{cursor:pointer}
        svg.i{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        :focus-visible{outline:2px solid var(--gold);outline-offset:2px}

        header{position:sticky;top:0;z-index:20;display:flex;flex-wrap:wrap;align-items:center;gap:12px;padding:12px 28px;color:#FFF6E5;
            background:linear-gradient(100deg,#1A110C 0%,#2A1A11 55%,#3A2115 100%);box-shadow:0 10px 30px -16px rgba(30,20,14,.7)}
        header::after{content:"";position:absolute;left:0;right:0;bottom:0;height:2px;background:linear-gradient(90deg,transparent,var(--gold) 30%,var(--gold-light) 50%,var(--gold) 70%,transparent);opacity:.8}
        .brand{display:flex;align-items:center;gap:12px}
        .brand img{width:44px;height:44px;padding:4px;border-radius:13px;background:linear-gradient(145deg,#752C1B,#2A1A11);border:1px solid rgba(255,214,138,.35);object-fit:contain}
        .brand h1{margin:0;font:600 22px/1.1 var(--head);letter-spacing:-.01em}
        .brand small{display:block;margin-top:3px;font-size:10.5px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--gold-light);opacity:.8}
        .live{display:inline-flex;align-items:center;gap:7px;margin-left:8px;padding:6px 12px;border-radius:99px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);font-size:12px;font-weight:600;color:rgba(255,246,229,.85)}
        .live i{width:8px;height:8px;border-radius:50%;background:#5FCB8A;box-shadow:0 0 0 3px rgba(95,203,138,.2);animation:pulse 2s infinite}
        .live.off i{background:#E86A5C;box-shadow:0 0 0 3px rgba(232,106,92,.2);animation:none}
        @keyframes pulse{50%{opacity:.45}}
        .spacer{flex:1}
        .clock{text-align:right;margin-right:6px}
        .clock b{display:block;font:600 20px/1.1 var(--head);font-variant-numeric:lining-nums tabular-nums}
        .clock span{font-size:11px;color:rgba(255,246,229,.6)}
        .hbtn{height:42px;padding:0 14px;display:inline-flex;align-items:center;gap:8px;border-radius:12px;border:1px solid rgba(255,246,229,.16);background:rgba(255,255,255,.06);color:#FFF6E5;font-weight:600;font-size:13.5px;text-decoration:none;transition:background .15s,border-color .15s}
        .hbtn:hover{background:rgba(255,255,255,.12);border-color:rgba(255,214,138,.4)}
        .hbtn svg.i{width:16px;height:16px;color:var(--gold-light)}
        .hbtn select{height:100%;border:0;background:transparent;color:inherit;font-weight:600;cursor:pointer;outline:none}
        .hbtn option{color:var(--ink);background:#fff}
        .hbtn.gold{background:linear-gradient(135deg,#E7B865,#C8923B);border-color:transparent;color:#2A1A11}
        .hbtn.gold svg.i{color:#2A1A11}
        .hbtn.gold:hover{background:linear-gradient(135deg,#F0C67A,#D29D45)}

        .wrap{max-width:1680px;margin:0 auto;padding:24px 28px 40px}
        #error{display:none;margin:0 0 16px;padding:12px 16px;border-radius:14px;background:var(--red-soft);border:1px solid rgba(178,58,44,.2);color:#8E2A20;font-weight:600}

        .kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:22px}
        .kpi{position:relative;overflow:hidden;display:flex;align-items:center;gap:14px;padding:18px 20px;border-radius:20px;border:1px solid var(--line);background:linear-gradient(160deg,#FFFDF9,#FBF5EA);box-shadow:var(--shadow);text-align:left;transition:transform .15s,border-color .15s}
        .kpi:hover{transform:translateY(-2px);border-color:rgba(200,146,59,.55)}
        .kpi.active{border-color:var(--gold);box-shadow:0 0 0 3px rgba(200,146,59,.18),var(--shadow)}
        .kpi-ico{width:48px;height:48px;flex:none;display:grid;place-items:center;border-radius:15px;background:var(--c-soft);color:var(--c)}
        .kpi-ico svg.i{width:22px;height:22px}
        .kpi b{display:block;font:600 28px/1 var(--head);color:var(--ink);font-variant-numeric:lining-nums tabular-nums}
        .kpi span.l{display:block;margin-top:5px;font-size:13px;font-weight:600;color:var(--muted)}
        .kpi.new{--c:var(--gold-deep);--c-soft:var(--gold-soft)}
        .kpi.processing{--c:var(--blue);--c-soft:var(--blue-soft)}
        .kpi.late{--c:var(--red);--c-soft:var(--red-soft)}
        .kpi.items{--c:var(--green);--c-soft:var(--green-soft)}

        .layout{display:grid;grid-template-columns:310px minmax(0,1fr);gap:22px;align-items:start}
        aside{position:sticky;top:92px;display:flex;flex-direction:column;gap:18px;max-height:calc(100vh - 112px);overflow:auto;scrollbar-width:thin}
        .panel{border-radius:22px;border:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow);overflow:hidden;flex:none}
        .panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:18px 20px 14px}
        .panel-head h2{margin:0;font:600 18px/1.2 var(--head);color:var(--ink)}
        .panel-head small{display:block;margin-top:3px;font-size:12px;color:var(--muted)}
        .pill{padding:4px 11px;border-radius:99px;background:var(--gold-soft);color:var(--gold-deep);font-size:12px;font-weight:800;white-space:nowrap}
        .totals{padding:0 10px 12px}
        .total{width:100%;display:grid;grid-template-columns:42px minmax(0,1fr) auto;align-items:center;gap:12px;padding:10px;border:1px solid transparent;border-radius:14px;background:none;text-align:left;transition:background .15s}
        .total:hover{background:var(--soft)}
        .total.active{background:var(--gold-soft);border-color:rgba(200,146,59,.5)}
        .thumb{width:42px;height:42px;border-radius:12px;object-fit:cover;background:var(--soft);display:grid;place-items:center;font:700 17px var(--head);color:var(--gold-deep);border:1px solid var(--line-soft)}
        .total-name{font-size:14.5px;font-weight:700;color:var(--ink);line-height:1.25;overflow-wrap:anywhere}
        .meter{height:5px;margin-top:7px;border-radius:99px;background:var(--line-soft);overflow:hidden}
        .meter i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,var(--gold-light),var(--gold))}
        .total b{min-width:40px;padding:5px 9px;border-radius:10px;background:var(--dark);color:var(--gold-light);text-align:center;font-size:15px;font-weight:800}
        .ready-list{padding:0 20px 10px}
        .ready{display:flex;align-items:center;gap:12px;padding:11px 0;border-top:1px solid var(--line-soft)}
        .ready .dot{width:32px;height:32px;flex:none;display:grid;place-items:center;border-radius:10px;background:var(--green-soft);color:var(--green)}
        .ready .dot svg.i{width:16px;height:16px}
        .ready div{flex:1;min-width:0}
        .ready strong{display:block;color:var(--ink);font-size:14px}
        .ready span{display:block;font-size:12px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .ready time{font-size:12px;font-weight:700;color:var(--muted)}
        .none{padding:6px 10px 10px;color:var(--muted);font-size:13px}
        .ready-list .none{padding:0 0 8px}

        .toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-bottom:18px}
        .tabs{display:flex;flex-wrap:wrap;gap:4px;padding:4px;border-radius:15px;background:#EFE5D3;border:1px solid var(--line)}
        .tab{height:36px;padding:0 14px;border:0;border-radius:11px;background:none;font-size:13.5px;font-weight:700;color:var(--muted);transition:background .15s,color .15s}
        .tab:hover{color:var(--ink)}
        .tab.active{background:var(--surface);color:var(--ink);box-shadow:0 2px 8px -2px rgba(60,35,15,.25)}
        .tab em{font-style:normal;margin-left:6px;font-size:12px;color:var(--gold-deep)}
        .search{flex:1;min-width:200px;max-width:340px;margin-left:auto;display:flex;align-items:center;gap:9px;height:44px;padding:0 14px;border-radius:14px;border:1px solid var(--line);background:var(--surface);color:var(--muted)}
        .search:focus-within{border-color:var(--gold);box-shadow:0 0 0 3px rgba(200,146,59,.15)}
        .search input{flex:1;min-width:0;border:0;outline:none;background:none;color:var(--ink)}
        .chip{display:inline-flex;align-items:center;gap:8px;height:36px;padding:0 12px;border-radius:99px;border:1px solid rgba(200,146,59,.5);background:var(--gold-soft);color:var(--gold-deep);font-weight:700;font-size:13px}
        .chip[hidden]{display:none}
        .chip svg.i{width:14px;height:14px}

        .board{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:18px}
        .card{--c:var(--gold);--c-soft:var(--gold-soft);--c-ink:var(--gold-deep);position:relative;display:flex;flex-direction:column;border-radius:22px;border:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow);overflow:hidden;transition:transform .18s,box-shadow .18s}
        .card:hover{transform:translateY(-2px);box-shadow:0 1px 2px rgba(60,35,15,.05),0 20px 40px -20px rgba(60,35,15,.38)}
        .card.processing{--c:#3E74B5;--c-soft:var(--blue-soft);--c-ink:var(--blue)}
        .card.late{--c:var(--red);--c-soft:var(--red-soft);--c-ink:var(--red)}
        .card::before{content:"";height:4px;background:linear-gradient(90deg,var(--c),color-mix(in srgb,var(--c) 35%,transparent))}
        .card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;padding:16px 20px 12px;background:linear-gradient(180deg,color-mix(in srgb,var(--c-soft) 70%,transparent),transparent)}
        .num{display:block;font:700 26px/1.1 var(--head);font-variant-numeric:lining-nums;color:var(--ink);letter-spacing:-.01em}
        .tag{display:inline-flex;align-items:center;gap:6px;margin-top:7px;padding:3px 10px;border-radius:99px;background:var(--c-soft);color:var(--c-ink);font-size:12px;font-weight:800}
        .tag::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
        .wait{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:12px;background:var(--surface);border:1px solid var(--line);font-weight:800;font-size:13px;color:var(--text);white-space:nowrap;font-variant-numeric:lining-nums tabular-nums}
        .wait svg.i{width:14px;height:14px}
        .late .wait{background:var(--red);border-color:var(--red);color:#fff}
        .meta{display:flex;flex-wrap:wrap;gap:6px 14px;padding:0 20px 14px;font-size:12.5px;font-weight:600;color:var(--muted)}
        .meta span{display:inline-flex;align-items:center;gap:5px}
        .meta svg.i{width:14px;height:14px;color:var(--gold-deep)}

        .items-list{flex:1;padding:0 12px}
        .item{width:100%;display:grid;grid-template-columns:46px minmax(0,1fr) auto;align-items:center;gap:12px;padding:10px 8px;border:0;border-top:1px solid var(--line-soft);background:none;text-align:left;border-radius:0;transition:background .15s,opacity .15s}
        .item:hover{background:rgba(200,146,59,.07)}
        .item .thumb{width:46px;height:46px}
        .item-name{font-size:16.5px;font-weight:700;color:var(--ink);line-height:1.25;overflow-wrap:anywhere}
        .item-name small{display:block;margin-top:4px;font-size:13px;font-weight:500;color:var(--muted)}
        .qty{min-width:48px;height:36px;padding:0 9px;display:grid;place-items:center;border-radius:11px;background:var(--gold-soft);color:var(--brown);font-size:17px;font-weight:800}
        .qty svg.i{width:18px;height:18px;stroke-width:3}
        .item.done{opacity:.55}
        .item.done .item-name{text-decoration:line-through}
        .item.done .qty{background:var(--green);color:#fff}
        .item.hit{background:var(--gold-soft)}

        .note{display:flex;gap:10px;margin:8px 20px 0;padding:11px 13px;border-radius:13px;background:#FEF4DC;border:1px dashed #D9AE5C;font-size:14px;font-weight:600;color:#5C3A0C;overflow-wrap:anywhere}
        .note svg.i{width:16px;height:16px;margin-top:2px}
        .progress{display:flex;align-items:center;gap:10px;padding:14px 20px 0;font-size:12px;font-weight:700;color:var(--muted)}
        .progress .meter{flex:1;margin:0}
        .progress .meter i{background:linear-gradient(90deg,#5FA77A,var(--green));transition:width .25s}
        .actions{display:flex;gap:10px;padding:14px 20px 20px}
        .act{flex:1;height:50px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:14px;font-size:15.5px;font-weight:800;color:#fff;transition:filter .15s,transform .1s}
        .act:hover{filter:brightness(1.08)}
        .act:active{transform:scale(.98)}
        .act:disabled{opacity:.55;cursor:wait}
        .act.start{background:linear-gradient(135deg,var(--brown),var(--brown2));box-shadow:0 10px 20px -10px rgba(77,33,23,.7)}
        .act.start svg.i{color:var(--gold-light)}
        .act.finish{background:linear-gradient(135deg,#2A6442,#3C8558);box-shadow:0 10px 20px -10px rgba(42,100,66,.7)}
        .act.ghost{flex:0 0 auto;padding:0 16px;background:var(--surface);color:var(--green);border:1.5px solid rgba(47,111,74,.35)}

        .empty{grid-column:1/-1;padding:70px 24px;text-align:center;border-radius:24px;border:1px dashed #D9C7A8;background:rgba(255,252,246,.6)}
        .empty .e-ico{width:72px;height:72px;margin:0 auto 16px;display:grid;place-items:center;border-radius:22px;background:var(--gold-soft);color:var(--gold-deep)}
        .empty .e-ico svg.i{width:32px;height:32px}
        .empty h3{margin:0 0 6px;font:600 22px var(--head);color:var(--ink)}
        .empty p{margin:0;color:var(--muted)}

        #toast{position:fixed;left:50%;bottom:24px;z-index:40;display:flex;align-items:center;gap:14px;max-width:calc(100% - 28px);padding:10px 10px 10px 18px;border-radius:16px;background:linear-gradient(135deg,#2A1A11,#1A110C);color:#FFF6E5;font-weight:600;box-shadow:0 18px 40px -14px rgba(30,20,14,.7);transform:translate(-50%,140%);opacity:0;transition:transform .25s,opacity .25s}
        #toast.show{transform:translate(-50%,0);opacity:1}
        #toast button{height:36px;padding:0 14px;border:0;border-radius:10px;background:linear-gradient(135deg,#E7B865,#C8923B);color:#2A1A11;font-weight:800;white-space:nowrap}

        @media(max-width:1200px){.kpis{gap:12px}.kpi{padding:14px;gap:11px}.kpi-ico{width:40px;height:40px;border-radius:13px}.kpi b{font-size:24px}.kpi span.l{font-size:12px}.layout{grid-template-columns:270px minmax(0,1fr);gap:16px}.wrap{padding:20px}.toolbar .tabs{flex:1}.toolbar .tab{flex:1;padding:0 8px}.search{flex-basis:100%;max-width:none;margin-left:0}}
        @media(max-width:700px){.kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:900px){
            header{position:relative;padding:12px 16px}
            .wrap{padding:16px}
            .layout{grid-template-columns:1fr}
            aside{position:static;max-height:none;overflow:visible;order:2}
            .search{max-width:none;margin-left:0}
            .clock,.live{display:none}
        }
        @media(max-width:520px){
            .kpis{gap:10px}
            .kpi{padding:12px;gap:10px}
            .kpi-ico{width:38px;height:38px;border-radius:12px}
            .kpi b{font-size:22px}
            .hbtn .t{display:none}
            .board{grid-template-columns:1fr}
            .toolbar .tabs{display:grid;grid-template-columns:1fr 1fr}
        }
        @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
    </style>
</head>
<body>
<header>
    <div class="brand">
        <img src="{{ asset('assets/images/kulcha-logo.png') }}" alt="">
        <div><h1>Oshxona</h1><small>Kulcha by Deya</small></div>
    </div>
    <span class="live" id="live"><i></i><span>Jonli</span></span>
    <span class="spacer"></span>
    <div class="clock"><b id="clock"></b><span id="today"></span></div>
    <label class="hbtn">
        <svg class="i" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg>
        <select id="branch" aria-label="Filial">
            <option value="">Barcha filiallar</option>
            @foreach($branches as $branch)
                <option value="{{ $branch['key'] }}" @selected(($activeBranch['key'] ?? '') === $branch['key'])>{{ $branch['name'] }}</option>
            @endforeach
        </select>
    </label>
    <button type="button" class="hbtn" id="fullscreen" title="To‘liq ekran"><svg class="i" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3"/></svg><span class="t">To‘liq ekran</span></button>
    <a class="hbtn gold" href="{{ route('dashboard') }}" title="Admin panel"><svg class="i" viewBox="0 0 24 24"><path d="m12 19-7-7 7-7M19 12H5"/></svg><span class="t">Admin panel</span></a>
</header>

<div class="wrap">
    <div id="error" role="alert"></div>

    <section class="kpis" id="kpis">
        <button type="button" class="kpi new" data-filter="new"><span class="kpi-ico" data-icon="bell"></span><span><b id="kNew">0</b><span class="l">Yangi buyurtmalar</span></span></button>
        <button type="button" class="kpi processing" data-filter="processing"><span class="kpi-ico" data-icon="flame"></span><span><b id="kProc">0</b><span class="l">Tayyorlanmoqda</span></span></button>
        <button type="button" class="kpi late" data-filter="late"><span class="kpi-ico" data-icon="clock"></span><span><b id="kLate">0</b><span class="l">Kechikkan (30+ daq)</span></span></button>
        <button type="button" class="kpi items" data-filter="all"><span class="kpi-ico" data-icon="chef"></span><span><b id="kItems">0</b><span class="l">Tayyorlanadigan mahsulot</span></span></button>
    </section>

    <div class="layout">
        <aside>
            <div class="panel">
                <div class="panel-head">
                    <div><h2>Jami tayyorlash kerak</h2><small>Mahsulotni bosib buyurtmalarni ko‘ring</small></div>
                    <span class="pill" id="totalPill">0</span>
                </div>
                <div class="totals" id="totals"></div>
            </div>
            <div class="panel">
                <div class="panel-head">
                    <div><h2>Tayyor turibdi</h2><small>Topshirilishini kutayotganlar</small></div>
                    <span class="pill" id="readyPill" style="background:var(--green-soft);color:var(--green)">0</span>
                </div>
                <div class="ready-list" id="ready"></div>
            </div>
        </aside>

        <main>
            <div class="toolbar">
                <div class="tabs" id="tabs">
                    <button type="button" class="tab active" data-filter="all">Hammasi<em id="tAll">0</em></button>
                    <button type="button" class="tab" data-filter="new">Yangi<em id="tNew">0</em></button>
                    <button type="button" class="tab" data-filter="processing">Jarayonda<em id="tProc">0</em></button>
                    <button type="button" class="tab" data-filter="late">Kechikkan<em id="tLate">0</em></button>
                </div>
                <button type="button" class="chip" id="productChip" hidden></button>
                <label class="search"><span data-icon="search" style="display:flex"></span><input id="search" type="search" placeholder="Raqam, mijoz yoki mahsulot" aria-label="Qidirish"></label>
            </div>
            <section class="board" id="board"></section>
        </main>
    </div>
</div>

<div id="toast" role="status"><span id="toastText"></span><button type="button" id="undo">Bekor qilish</button></div>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const pollUrl = @json(route('admin.kitchen.poll'));
    const $ = (id) => document.getElementById(id);
    const boardEl = $('board');
    const totalsEl = $('totals');
    const errorEl = $('error');
    const LATE = 30 * 60000;
    const DONE_KEY = 'kulcha-kitchen-done';
    let board = @json($board);
    let signature = '';
    let filter = 'all';
    let product = '';
    let query = '';
    let pending = null;
    let done = {};
    try { done = JSON.parse(localStorage.getItem(DONE_KEY) || '{}') || {}; } catch (_) {}

    const icons = {
        bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        flame: '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        chef: '<path d="M17 21a1 1 0 0 0 1-1v-5.35c0-.457.316-.844.727-1.041a4 4 0 0 0-2.134-7.589 5 5 0 0 0-9.186 0 4 4 0 0 0-2.134 7.588c.411.198.727.585.727 1.041V20a1 1 0 0 0 1 1Z"/><path d="M6 17h12"/>',
        search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        user: '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        bike: '<circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/>',
        bag: '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        pin: '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        cal: '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        wallet: '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
        note: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        play: '<path d="m6 3 14 9-14 9V3z"/>',
        x: '<path d="M18 6 6 18M6 6l12 12"/>',
    };
    const icon = (n) => '<svg class="i" viewBox="0 0 24 24" aria-hidden="true">' + icons[n] + '</svg>';
    document.querySelectorAll('[data-icon]').forEach((el) => { el.innerHTML = icon(el.dataset.icon); });

    const payments = {cash: 'Naqd', card: 'Karta', payme: 'Payme', click: 'Click'};
    const months = ['yanvar','fevral','mart','aprel','may','iyun','iyul','avgust','sentabr','oktabr','noyabr','dekabr'];
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const showError = (msg) => { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; };
    const isLate = (o) => Date.now() - new Date(o.created_at).getTime() > LATE;
    const thumb = (src, name) => src
        ? '<img class="thumb" src="' + esc(src) + '" alt="" loading="lazy" decoding="async">'
        : '<span class="thumb">' + esc((name || '?').charAt(0).toUpperCase()) + '</span>';
    const hasProduct = (i, name) => i.parts.length ? i.parts.some((p) => p.name === name) : i.name === name;
    const deliveryLabel = (t) => t === 'pickup' ? 'Olib ketish' : 'Yetkazish';

    function waitLabel(iso) {
        const minutes = Math.max(0, Math.floor((Date.now() - new Date(iso).getTime()) / 60000));
        if (minutes < 60) return minutes + ' daq';
        if (minutes < 1440) return Math.floor(minutes / 60) + ' soat ' + (minutes % 60) + ' daq';
        return Math.floor(minutes / 1440) + ' kun';
    }

    function whenLabel(o) {
        const d = new Date(o.created_at);
        return d.toDateString() === new Date().toDateString() ? o.time : d.getDate() + '-' + months[d.getMonth()] + ', ' + o.time;
    }

    function activeOrders() {
        return board.orders.filter((o) => !pending || o.id !== pending.order.id);
    }

    function totalsFor(orders) {
        if (!pending) return board.totals;
        const map = new Map();
        const add = (name, q, image) => {
            const t = map.get(name) || {name, quantity: 0, image};
            t.quantity += q;
            t.image = t.image || image;
            map.set(name, t);
        };
        orders.forEach((o) => o.items.forEach((i) => {
            if (i.parts.length) i.parts.forEach((p) => add(p.name, p.quantity * i.quantity, p.image));
            else add(i.name, i.quantity, i.image);
        }));
        return [...map.values()].sort((a, b) => b.quantity - a.quantity);
    }

    function saveDone() {
        const live = new Set(board.orders.flatMap((o) => o.items.map((i) => String(i.id))));
        Object.keys(done).forEach((k) => { if (!live.has(k)) delete done[k]; });
        try { localStorage.setItem(DONE_KEY, JSON.stringify(done)); } catch (_) {}
    }

    function card(o) {
        const finished = o.items.filter((i) => done[i.id]).length;
        const items = o.items.map((i) => {
            const isDone = !!done[i.id];
            return '<button type="button" class="item' + (isDone ? ' done' : '') + (product && hasProduct(i, product) ? ' hit' : '') + '" data-item="' + i.id + '" aria-pressed="' + isDone + '" title="Tayyor deb belgilash">'
                + thumb(i.image, i.name)
                + '<span class="item-name">' + esc(i.name)
                + (i.parts.length ? '<small>' + i.parts.map((p) => esc(p.name) + ' × ' + (p.quantity * i.quantity)).join(' · ') + '</small>' : '')
                + '</span><span class="qty">' + (isDone ? icon('check') : i.quantity + '×') + '</span></button>';
        }).join('');
        const meta = [
            ['cal', whenLabel(o)],
            [o.delivery_type === 'pickup' ? 'bag' : 'bike', deliveryLabel(o.delivery_type)],
            ['user', o.customer],
            o.branch ? ['pin', o.branch] : null,
            payments[o.payment_method] ? ['wallet', payments[o.payment_method]] : null,
        ].filter(Boolean).map(([n, t]) => '<span>' + icon(n) + esc(t) + '</span>').join('');
        const pct = o.items.length ? Math.round(finished / o.items.length * 100) : 0;
        return '<article class="card ' + esc(o.status) + '" data-id="' + o.id + '">'
            + '<div class="card-head"><div><span class="num">#' + esc(o.number) + '</span>'
            + '<span class="tag">' + (o.status === 'new' ? 'Yangi' : 'Tayyorlanmoqda') + '</span></div>'
            + '<span class="wait">' + icon('clock') + '<span></span></span></div>'
            + '<div class="meta">' + meta + '</div>'
            + '<div class="items-list">' + items + '</div>'
            + (o.note ? '<div class="note">' + icon('note') + '<span>' + esc(o.note) + '</span></div>' : '')
            + '<div class="progress"><div class="meter"><i style="width:' + pct + '%"></i></div>' + finished + ' / ' + o.items.length + '</div>'
            + '<div class="actions">'
            + (o.status === 'new'
                ? '<button type="button" class="act start" data-status="processing">' + icon('play') + 'Boshlash</button>'
                    + '<button type="button" class="act ghost" data-status="ready">' + icon('check') + 'Tayyor</button>'
                : '<button type="button" class="act finish" data-status="ready">' + icon('check') + 'Tayyor</button>')
            + '</div></article>';
    }

    function render(force) {
        const orders = activeOrders();
        const counts = {
            all: orders.length,
            new: orders.filter((o) => o.status === 'new').length,
            processing: orders.filter((o) => o.status === 'processing').length,
            late: orders.filter(isLate).length,
        };
        const next = JSON.stringify([board, filter, product, query, pending && pending.order.id, counts.late]);
        if (!force && next === signature) return;
        signature = next;

        const totals = totalsFor(orders);
        const itemCount = totals.reduce((s, t) => s + t.quantity, 0);
        $('kNew').textContent = $('tNew').textContent = counts.new;
        $('kProc').textContent = $('tProc').textContent = counts.processing;
        $('kLate').textContent = $('tLate').textContent = counts.late;
        $('tAll').textContent = counts.all;
        $('kItems').textContent = itemCount;
        $('totalPill').textContent = itemCount + ' dona';
        document.title = (counts.all ? '(' + counts.all + ') ' : '') + 'Kulcha — Oshxona';

        document.querySelectorAll('.tab').forEach((t) => t.classList.toggle('active', t.dataset.filter === filter));
        document.querySelectorAll('.kpi').forEach((k) => k.classList.toggle('active', filter !== 'all' && k.dataset.filter === filter));

        if (product && !totals.some((t) => t.name === product)) product = '';
        const chip = $('productChip');
        chip.hidden = !product;
        chip.innerHTML = product ? esc(product) + icon('x') : '';

        const max = totals.length ? totals[0].quantity : 1;
        totalsEl.innerHTML = totals.length
            ? totals.map((t) => '<button type="button" class="total' + (t.name === product ? ' active' : '') + '" data-product="' + esc(t.name) + '">'
                + thumb(t.image, t.name)
                + '<span><span class="total-name">' + esc(t.name) + '</span><span class="meter" style="display:block"><i style="width:' + Math.max(8, Math.round(t.quantity / max * 100)) + '%"></i></span></span>'
                + '<b>' + t.quantity + '</b></button>').join('')
            : '<div class="none">Hozircha tayyorlanadigan narsa yo‘q</div>';

        const ready = board.ready || [];
        $('readyPill').textContent = ready.length;
        $('ready').innerHTML = ready.length
            ? ready.map((r) => '<div class="ready"><span class="dot">' + icon('check') + '</span><div><strong>#' + esc(r.number) + '</strong><span>'
                + esc(r.customer) + ' · ' + deliveryLabel(r.delivery_type) + '</span></div><time>' + esc(r.time) + '</time></div>').join('')
            : '<div class="none">Kutayotgan tayyor buyurtma yo‘q</div>';

        const q = query.trim().toLowerCase().replace(/^#/, '');
        const shown = orders.filter((o) => {
            if (filter === 'late' ? !isLate(o) : filter !== 'all' && o.status !== filter) return false;
            if (product && !o.items.some((i) => hasProduct(i, product))) return false;
            if (!q) return true;
            return [o.number, o.customer, ...o.items.flatMap((i) => [i.name, ...i.parts.map((p) => p.name)])]
                .some((v) => String(v).toLowerCase().includes(q));
        });

        boardEl.innerHTML = shown.length ? shown.map(card).join('')
            : '<div class="empty"><div class="e-ico">' + icon(orders.length ? 'search' : 'chef') + '</div>'
                + (orders.length
                    ? '<h3>Hech narsa topilmadi</h3><p>Filtr yoki qidiruvni o‘zgartirib ko‘ring.</p>'
                    : '<h3>Oshxona bo‘sh</h3><p>Yangi buyurtma tushishi bilan shu yerda paydo bo‘ladi.</p>')
                + '</div>';
        tick();
    }

    function tick() {
        const now = new Date();
        $('clock').textContent = now.toLocaleTimeString('ru-RU', {hour: '2-digit', minute: '2-digit'});
        $('today').textContent = now.getDate() + '-' + months[now.getMonth()] + ' ' + now.getFullYear();
        boardEl.querySelectorAll('.card').forEach((el) => {
            const o = board.orders.find((x) => String(x.id) === el.dataset.id);
            if (!o) return;
            el.querySelector('.wait span').textContent = waitLabel(o.created_at);
            el.classList.toggle('late', isLate(o));
        });
    }

    function setLive(ok) {
        $('live').classList.toggle('off', !ok);
        $('live').querySelector('span').textContent = ok ? 'Jonli' : 'Aloqa yo‘q';
    }

    let refreshSeq = 0;

    async function refresh() {
        const seq = ++refreshSeq;
        try {
            const res = await fetch(pollUrl, {headers: {Accept: 'application/json'}});
            if (!res.ok) throw new Error();
            const data = await res.json();
            if (seq !== refreshSeq) return;
            board = data;
            showError('');
            setLive(true);
            saveDone();
            render();
        } catch (_) {
            setLive(false);
            showError('Yangilab bo‘lmadi. Internetni tekshiring yoki sahifani yangilang.');
        }
    }

    function changeStatus(order, status, keepalive) {
        return fetch(order.status_url, {
            method: 'PATCH',
            keepalive: !!keepalive,
            headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf},
            body: JSON.stringify({status}),
        }).then((res) => { if (!res.ok) throw new Error(); });
    }

    async function commit(order, status) {
        try {
            await changeStatus(order, status);
            await refresh();
        } catch (_) {
            render(true);
            showError('Holatni o‘zgartirib bo‘lmadi.');
        }
    }

    function flushPending() {
        if (!pending) return Promise.resolve();
        if (pending.saving) return pending.saving;
        const current = pending;
        clearTimeout(current.timer);
        $('toast').classList.remove('show');
        current.saving = changeStatus(current.order, 'ready').then(async () => {
            refreshSeq++;
            board.totals = totalsFor(activeOrders());
            board.orders = activeOrders();
            pending = null;
            render(true);
            await refresh();
        }, () => {
            pending = null;
            render(true);
            showError('Holatni o‘zgartirib bo‘lmadi.');
        });
        return current.saving;
    }

    boardEl.addEventListener('click', async (e) => {
        const item = e.target.closest('[data-item]');
        if (item) {
            const id = item.dataset.item;
            if (done[id]) delete done[id]; else done[id] = 1;
            saveDone();
            render(true);
            return;
        }
        const btn = e.target.closest('button[data-status]');
        if (!btn) return;
        const el = btn.closest('.card');
        const order = board.orders.find((o) => String(o.id) === el.dataset.id);
        if (!order) return;
        btn.closest('.actions').querySelectorAll('button').forEach((b) => b.disabled = true);

        if (btn.dataset.status === 'ready') {
            while (pending) await flushPending();
            pending = {order, timer: setTimeout(flushPending, 5000)};
            $('toastText').textContent = '#' + order.number + ' tayyor deb belgilandi';
            $('toast').classList.add('show');
            render(true);
            return;
        }
        commit(order, btn.dataset.status);
    });

    $('undo').addEventListener('click', () => {
        if (!pending || pending.saving) return;
        clearTimeout(pending.timer);
        pending = null;
        $('toast').classList.remove('show');
        render(true);
    });

    window.addEventListener('pagehide', () => {
        if (!pending || pending.saving) return;
        clearTimeout(pending.timer);
        changeStatus(pending.order, 'ready', true).catch(() => {});
        pending = null;
    });

    document.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
        filter = b.classList.contains('kpi') && filter === b.dataset.filter ? 'all' : b.dataset.filter;
        render(true);
    }));
    totalsEl.addEventListener('click', (e) => {
        const b = e.target.closest('[data-product]');
        if (!b) return;
        product = product === b.dataset.product ? '' : b.dataset.product;
        render(true);
    });
    $('productChip').addEventListener('click', () => { product = ''; render(true); });
    $('search').addEventListener('input', (e) => { query = e.target.value; render(); });

    $('branch').addEventListener('change', (e) => {
        location.href = @json(route('admin.kitchen')) + '?branch=' + encodeURIComponent(e.target.value);
    });
    $('fullscreen').addEventListener('click', () => {
        if (document.fullscreenElement) document.exitFullscreen();
        else document.documentElement.requestFullscreen?.();
    });

    render();
    setInterval(() => { if (!document.hidden) refresh(); }, 8000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
    setInterval(() => { render(); tick(); }, 15000);
})();
</script>
</body>
</html>
