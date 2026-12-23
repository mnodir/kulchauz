<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light only">
<script>document.documentElement.dataset.theme="light";try{localStorage.removeItem("kulcha-theme");}catch(e){}</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Katalog — Kulcha</title>
<meta property="og:title" content="Katalog — Kulcha">
<meta property="og:description" content="Tandirdan yangi uzilgan kulcha, somsa, kruassan va pitsa. Onlayn buyurtma — Jizzax bo'ylab yetkazib berish.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('assets/images/og-kulcha.jpg') }}?v=2">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ asset('assets/images/og-kulcha.jpg') }}?v=2">
<link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>

:root{color-scheme:light only;--yellow:#F5A31A;--gold:#F5B52E;--brown:#5A2610;--red:#8E1B12;--bg:#FFF6E5;--text:#482512;--muted:#795C49;
--surface:rgba(255,255,255,.72);--surface-strong:rgba(255,255,255,.92);--border:rgba(90,38,16,.12);--shadow:0 12px 40px rgba(90,38,16,.09);
--header-bg:#5A2610;--chip:rgba(245,163,26,.14);--h:76px}
[data-theme="dark"]{color-scheme:dark;--bg:#1A0D07;--text:#FFF1D9;--muted:#D1BDA8;--surface:rgba(65,35,23,.76);--surface-strong:rgba(75,39,24,.94);
--border:rgba(255,181,46,.19);--shadow:0 15px 45px rgba(0,0,0,.4);--header-bg:#28150D}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);line-height:1.65;overflow-x:hidden;transition:background .4s,color .4s}
button{font-family:inherit;color:inherit;cursor:pointer}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
:focus-visible{outline:3px solid var(--yellow);outline-offset:3px}

/* HEADER (welcome sahifasi bilan bir xil) */
header{position:sticky;top:0;z-index:1000}
.navbar{height:var(--h);padding:0 clamp(14px,2.2vw,30px);background:linear-gradient(180deg,rgba(255,255,255,.16),rgba(255,255,255,.05)),rgba(20,12,8,.5);-webkit-backdrop-filter:blur(24px) saturate(170%);backdrop-filter:blur(24px) saturate(170%);border-bottom:1px solid rgba(255,255,255,.28);box-shadow:0 10px 34px rgba(25,10,4,.28),inset 0 1px 0 rgba(255,255,255,.35);display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;position:relative}
[data-theme="dark"] .navbar{background:linear-gradient(180deg,rgba(255,255,255,.1),rgba(255,255,255,.02)),rgba(0,0,0,.55);border-bottom-color:rgba(255,255,255,.16)}
.navbar::before{content:"";position:absolute;left:0;right:0;top:0;height:2px;opacity:.8;background:linear-gradient(90deg,transparent,var(--yellow),#fff0b0,var(--yellow),transparent)}
@keyframes shimmer{0%{background-position:200% 0}100%{background-position:-20% 0}}
.nav-left{display:flex;align-items:center;gap:8px;min-width:0}
.brand{display:flex;width:42px;height:42px;flex:0 0 42px}
.brand img{width:42px;height:42px;object-fit:contain;filter:drop-shadow(0 4px 8px rgba(231,140,8,.35))}
.brand-title{margin:0;padding:0;color:#fff;font-family:'Arial Black',Arial,sans-serif;font-size:clamp(25px,2.2vw,31px);font-weight:900;line-height:1;letter-spacing:-.8px;white-space:nowrap;text-shadow:0 2px 10px rgba(0,0,0,.4)}
.nav-links{list-style:none;display:flex;gap:clamp(16px,2.2vw,36px);justify-self:center}
.nav-links a{position:relative;display:inline-flex;align-items:center;min-height:44px;padding:7px 0;font-size:16.5px;font-weight:700;white-space:nowrap;color:#fff;text-shadow:0 1px 8px rgba(35,15,6,.55);transition:color .25s}
.nav-links a::after{content:"";position:absolute;left:0;right:0;bottom:3px;height:2px;background:linear-gradient(90deg,var(--yellow),#fff0b0);transform:scaleX(0);transform-origin:left;transition:transform .3s}
.nav-links a:hover,.nav-links a.active{color:#FFD27A}
.nav-links a:hover::after,.nav-links a.active::after{transform:scaleX(1)}
.nav-actions{justify-self:end;display:flex;align-items:center;gap:9px}
.icon-button{position:relative;width:46px;height:46px;min-width:46px;border:0;border-radius:50%;background:transparent;color:#fff;display:grid;place-items:center;transition:transform .25s}
.icon-button:hover{transform:translateY(-3px)}
.icon-button svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;color:#fff;filter:drop-shadow(0 2px 5px rgba(30,12,5,.65)) drop-shadow(0 0 1px rgba(30,12,5,.5))}
.theme-toggle .sun,.theme-toggle .moon{position:absolute;display:grid;place-items:center;transition:transform .4s,opacity .3s}
.theme-toggle .sun{opacity:0;transform:rotate(-80deg) scale(.4)}
.theme-toggle .moon{opacity:1;transform:none}
[data-theme="dark"] .theme-toggle .sun{opacity:1;transform:none}
[data-theme="dark"] .theme-toggle .moon{opacity:0;transform:rotate(80deg) scale(.4)}
.cart-count{position:absolute;top:0;right:-2px;min-width:17px;height:17px;padding:0 4px;border-radius:999px;background:var(--yellow);color:#3b2205;font-size:9px;line-height:1;font-weight:900;display:grid;place-items:center;box-shadow:0 0 0 2px rgba(30,12,5,.55)}
#cartBtn svg{color:var(--yellow)}
.cart-count[hidden]{display:none}
.hamburger{display:none}

/* PAGE */
.page{width:min(1560px,calc(100% - 48px));margin:0 auto;padding:36px 0 90px}
.cat-hero{position:relative;padding:calc(var(--h) + 46px) clamp(16px,5vw,80px) 56px;background:linear-gradient(135deg,#8E1B12,#5A2610 55%,#F5A31A);color:#fff;border-radius:0 0 32px 32px;overflow:hidden}
.cat-hero::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(35,15,6,.55),transparent 80%);pointer-events:none}
.cat-hero>*{position:relative;z-index:1}
.cat-hero h1{font-size:clamp(34px,5.4vw,60px);font-weight:900;line-height:1.1;text-shadow:0 4px 24px rgba(0,0,0,.3)}
.cat-hero p{font-weight:700;color:#FFF5E6;margin-top:8px;max-width:540px}
.layout{display:grid;grid-template-columns:250px minmax(0,1fr);gap:28px;align-items:start}
.layout>section{min-width:0}

/* SIDEBAR */
.sidebar{position:sticky;top:calc(var(--h) + 16px);height:auto;max-height:calc(100vh - var(--h) - 32px);display:flex;flex-direction:column;overflow:hidden;background:#FFFDF9;border:1px solid rgba(90,38,16,.1);border-radius:12px;padding:12px;box-shadow:0 10px 26px -22px rgba(48,24,10,.22)}
.sidebar h2{font-size:11px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:#8C7666;padding:6px 10px 12px;border-bottom:1px solid rgba(90,38,16,.07);margin-bottom:8px}
.cat-list{list-style:none;display:grid;gap:4px;min-height:0;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:rgba(90,38,16,.2) transparent}
@keyframes catIn{from{opacity:0;transform:translateX(-10px)}to{opacity:1;transform:none}}
.cat-btn{width:100%;display:flex;align-items:center;gap:12px;padding:8px 10px;border:1px solid transparent;border-radius:10px;background:transparent;font-size:14px;font-weight:700;color:#482512;text-align:left;transition:background .25s ease,border-color .25s ease,color .25s ease;animation:catIn .45s cubic-bezier(.22,1,.36,1) both}
.cat-btn:hover{background:rgba(77,33,23,.05)}
.cat-btn .ic{width:46px;height:46px;flex:0 0 46px;border-radius:8px;overflow:hidden;background:#EFE6D8;border:1px solid rgba(90,38,16,.08);transition:transform .3s ease}
.cat-btn:hover .ic,.cat-btn.active .ic{transform:scale(1.03)}
.cat-btn .ic img{width:100%;height:100%;object-fit:cover;display:block}
.cat-btn .n{margin-left:auto;font-size:11.5px;font-weight:800;color:#8C7666;background:rgba(90,38,16,.06);border-radius:6px;padding:2px 8px;transition:background .25s ease,color .25s ease}
.cat-btn.active{background:rgba(77,33,23,.07);border-color:rgba(77,33,23,.24);color:#2E1B12;font-weight:800}
.cat-btn.active .n{background:#4D2117;color:#FFF9F0}

.lang-wrap{position:relative;display:flex;align-items:center}
.lang-menu{position:absolute;top:calc(100% + 12px);right:0;z-index:1200;width:min(252px,calc(100vw - 32px));padding:9px;background:#F5F2EC;border:1px solid rgba(90,38,16,.08);border-radius:22px;box-shadow:0 30px 60px -32px rgba(60,30,10,.55),0 2px 10px rgba(60,30,10,.05);opacity:0;visibility:hidden;transform:translateY(-8px) scale(.97);transform-origin:top right;transition:opacity .22s ease,transform .22s ease,visibility .22s}
.lang-menu.open{opacity:1;visibility:visible;transform:none}
.lang-item{display:block;width:100%;padding:14px 20px;border:0;border-radius:999px;background:transparent;color:#241F19;font-family:inherit;font-size:16px;font-weight:600;line-height:1.2;text-align:left;cursor:pointer;transition:background .2s ease,color .2s ease}
.lang-item:hover,.lang-item:focus-visible{background:#fff;outline:none}
.lang-item.active{background:#fff;font-weight:700;box-shadow:0 8px 20px -16px rgba(60,30,10,.6)}
[data-theme="dark"] .lang-menu{background:#291B11;border-color:rgba(245,181,46,.16)}
[data-theme="dark"] .lang-item{color:#F6EEDF}
[data-theme="dark"] .lang-item:hover,[data-theme="dark"] .lang-item:focus-visible,[data-theme="dark"] .lang-item.active{background:#3B2515}
@media(max-width:600px){.lang-item{padding:12px 16px;font-size:15px}.lang-menu{width:min(232px,calc(100vw - 24px))}}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.cat-btn .catalog-cat-glyph{display:grid;place-items:center;width:100%;height:100%;font-size:20px}

/* PRODUCTS */
.cat-title{display:flex;align-items:baseline;gap:12px;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid rgba(90,38,16,.09);transition:opacity .28s ease,transform .28s ease}
.cat-title h2{font-family:Georgia,serif;font-size:clamp(24px,2.8vw,32px);font-weight:500;color:#2E1B12;letter-spacing:-.02em}
.cat-title span{color:#8C7666;font-weight:700;font-size:12.5px;letter-spacing:.04em}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;transition:opacity .28s ease,transform .28s ease}
@media(min-width:1360px){.grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.grid.is-switching,.cat-title.is-switching{opacity:0;transform:translateY(10px)}
.card{background:#FFFDF9;border:1px solid rgba(90,38,16,.09);border-radius:8px;overflow:hidden;box-shadow:none;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
.card:hover{transform:translateY(-2px);box-shadow:0 14px 28px -22px rgba(48,24,10,.3);border-color:rgba(90,38,16,.2)}
.card-img{height:220px;position:relative;overflow:hidden;isolation:isolate;transform:translateZ(0);background:#fff}
.card-img.image-missing::before{content:attr(data-placeholder);position:absolute;inset:0;display:grid;place-items:center;color:#795c49;font-weight:800;background:linear-gradient(135deg,#f4dfbd,#d9a76d)}
.card-img::after{content:"Kulcha";position:absolute;inset:auto 12px 10px auto;color:rgba(90,38,16,.14);font-weight:700;font-size:10.5px;letter-spacing:1.4px;pointer-events:none}
.card-img img{width:100%;height:100%;object-fit:contain;padding:8px;transform-origin:center center;transform:scale(1.001) translateZ(0);backface-visibility:hidden;will-change:transform;transition:transform .35s cubic-bezier(.25,.46,.45,.94)}
.card.is-cake .card-img img{object-fit:cover!important;object-position:center!important;padding:0!important}
.card:hover .card-img img{transform:scale(1.045) translateZ(0);transition-duration:.38s}
.label{position:absolute;top:10px;left:10px;background:rgba(255,253,249,.94);border:1px solid rgba(90,38,16,.1);color:#4D2117;font-weight:700;font-size:10.5px;letter-spacing:.04em;padding:4px 9px;border-radius:4px;backdrop-filter:blur(6px)}
.card-body{padding:15px 16px 16px}
.card-body h3{font-size:17px;font-weight:800;color:#2E1B12;margin-bottom:5px;line-height:1.25}
.card-body p{color:#7C6A5E;font-size:13px;min-height:40px;margin-bottom:12px;line-height:1.55}
.price{font-size:17.5px;font-weight:800;color:#4D2117}
.card-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:12px}
.qty{display:flex;align-items:center;gap:8px;background:rgba(90,38,16,.05);padding:3px;border-radius:8px;border:1px solid rgba(90,38,16,.08)}
.qty button{width:28px;height:28px;border:0;border-radius:6px;background:#fff;font-size:16px;font-weight:700;color:#4D2117}
.qty span{min-width:16px;text-align:center;font-weight:800;font-size:13.5px}
.add{width:38px;height:38px;border:0;border-radius:8px;background:#4D2117;color:#FFF9F0;font-size:20px;font-weight:600;transition:background .2s,transform .2s}
.add:hover{background:#8E1B12;transform:scale(1.04)}
.btn-detail{width:100%;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:transparent;border:1px solid rgba(90,38,16,.2);color:#4D2117;font-size:13px;font-weight:700;transition:background .2s,border-color .2s,color .2s}
.btn-detail:hover{background:#4D2117;border-color:#4D2117;color:#FFF9F0}
.btn-detail:hover{background:#fff;border-color:rgba(245,163,26,.55);transform:translateY(-1px)}

/* CART */
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);z-index:1500;opacity:0;pointer-events:none;transition:opacity .4s}
.overlay.open{opacity:1;pointer-events:auto}
.cart-panel{position:fixed;top:0;right:0;width:100%;max-width:420px;height:100vh;background:var(--bg);z-index:1600;transform:translateX(100%);transition:transform .5s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;box-shadow:-10px 0 40px rgba(0,0,0,.2);border-left:1px solid var(--border)}
.cart-panel.open{transform:none}
.cart-header{display:flex;justify-content:space-between;align-items:center;padding:22px 24px;border-bottom:1px solid var(--border)}
.cart-header h3{font-size:1.4rem}
.cart-close{width:40px;height:40px;border:0;border-radius:50%;background:var(--surface-strong);font-size:1.4rem;transition:.3s}
.cart-close:hover{background:var(--yellow);color:var(--brown);transform:rotate(90deg)}
.cart-items{flex:1;overflow-y:auto;padding:12px 24px}
.cart-empty{text-align:center;padding:60px 20px;color:var(--muted)}
.cart-empty .e{font-size:56px;opacity:.5}
.cart-item{display:flex;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);align-items:center}
.cart-item-img{width:62px;height:62px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,var(--yellow),var(--gold))}
.cart-item-img img{width:100%;height:100%;object-fit:cover}
.cart-item-info{flex:1}
.cart-item-info h4{font-size:1rem}
.cart-item-price{font-size:.9rem;font-weight:800;color:var(--red)}
.cart-item-qty{display:flex;align-items:center;gap:6px}
.cart-item-qty button{width:26px;height:26px;border-radius:50%;background:var(--surface-strong);border:1px solid var(--border)}
.cart-item-qty button:hover{background:var(--yellow);color:var(--brown)}
.cart-item-remove{background:none;border:0;color:var(--muted);padding:4px}
.cart-item-remove:hover{color:#e74c3c}
.cart-footer{padding:22px 24px;border-top:1px solid var(--border)}
.cart-total{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;font-weight:700}
.cart-total span:last-child{font-size:1.5rem;font-weight:900;color:var(--red)}
.checkout{width:100%;padding:16px;border:0;border-radius:50px;background:linear-gradient(135deg,var(--yellow),var(--gold));color:var(--brown);font-weight:800;font-size:1.05rem;box-shadow:0 4px 20px rgba(245,163,26,.4);transition:.3s}
.checkout:hover{transform:translateY(-3px)}
.checkout:disabled{opacity:.5;cursor:not-allowed;transform:none}

/* TOAST (ixcham bitta bildirishnoma) */
.toasts{position:fixed;z-index:100000;top:calc(var(--h) + 12px);left:50%;right:auto;transform:translateX(-50%);display:flex;justify-content:center;width:auto;max-width:min(320px,calc(100vw - 28px));pointer-events:none}
.toast{max-width:calc(100vw - 32px);white-space:normal;text-align:center;background:rgba(38,24,16,.93);color:#FFF9F0;-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.14);border-radius:999px;padding:8px 15px;box-shadow:0 10px 26px -10px rgba(0,0,0,.48);font-size:12.5px;font-weight:700;line-height:1.3;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;animation:t-in .2s ease forwards}
.toast.out{animation:t-out .18s ease forwards}
@keyframes t-in{from{opacity:0;transform:translateY(8px) scale(.96)}to{opacity:1;transform:none}}
@keyframes t-out{to{opacity:0;transform:translateY(-6px) scale(.96)}}

/* RESPONSIVE */
.mob-nav{display:none}
@media(max-width:1100px){
  .nav-links{gap:14px}.nav-links a{font-size:15px}
  .nav-actions{gap:6px}
  .icon-button{width:42px;height:42px;min-width:42px}
  .icon-button svg{width:20px;height:20px}
}
@media(max-width:1000px){
  .layout{grid-template-columns:210px minmax(0,1fr);gap:20px}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
}
@media(max-width:900px){
  .navbar{grid-template-columns:1fr auto;padding:0 14px}
  .nav-links,.hamburger{display:none!important}
  :root{--h:68px}
  .brand,.brand img{width:46px;height:46px;flex-basis:46px}
  .brand,.brand img{width:39px;height:39px;flex-basis:39px}
  .brand-title{font-size:27px}
  body{padding-bottom:calc(88px + env(safe-area-inset-bottom))}
  .page{padding-top:16px;padding-bottom:40px}
  .layout{grid-template-columns:minmax(0,1fr);gap:14px}
  .sidebar{position:sticky;top:var(--h);z-index:50;height:42vh;min-height:185px;max-height:340px;display:flex;flex-direction:column;overflow:hidden;padding:10px 12px;border-radius:0 0 18px 18px;margin:0 -16px;border-left:0;border-right:0;background:rgba(255,246,229,.92);-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px)}
  [data-theme="dark"] .sidebar{background:var(--surface)}
  .sidebar h2{display:block;font-size:13px;padding:0 7px 8px}
  .cat-list{display:grid;flex:1;min-height:0;max-height:none;overflow-x:hidden;overflow-y:auto;gap:5px;scrollbar-width:thin;-webkit-overflow-scrolling:touch}
  .cat-btn{width:100%;min-width:0;flex:none;white-space:normal;padding:6px 8px;font-size:13px;background:var(--surface);border-color:var(--border)}
  .cat-btn:hover{transform:none}
  .cat-btn .ic{width:44px;height:44px;flex-basis:44px}
  .cat-btn.active{background:rgba(245,163,26,.16);border-color:rgba(245,163,26,.6)}
  .cart-panel{max-width:100%;height:100dvh;padding-bottom:calc(88px + env(safe-area-inset-bottom))}
  .toasts{top:auto;bottom:calc(82px + env(safe-area-inset-bottom));left:50%;right:auto;transform:translateX(-50%)}
  /* pastki menyu (welcome bilan bir xil) */
  .mob-nav{position:fixed;left:14px;right:14px;bottom:calc(10px + env(safe-area-inset-bottom));z-index:900;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));align-items:center;gap:4px;padding:6px 8px;background:rgba(255,253,249,.88);-webkit-backdrop-filter:blur(24px) saturate(190%);backdrop-filter:blur(24px) saturate(190%);border:1px solid rgba(90,38,16,.09);border-radius:26px;box-shadow:0 14px 36px -12px rgba(48,24,10,.22),0 2px 6px rgba(48,24,10,.06),inset 0 1px 0 rgba(255,255,255,.92)}
  [data-theme="dark"] .mob-nav{background:rgba(36,27,22,.88);border-color:rgba(255,255,255,.1)}
  .mob-nav a,.mob-nav .mob-link{display:grid;justify-items:center;gap:3px;padding:7px 2px;border:0;border-radius:18px;background:transparent;color:#7A685A;font-size:10px;font-weight:700;letter-spacing:-.01em;transition:color .2s,background .2s,transform .15s}
  .mob-nav a:active,.mob-nav .mob-link:active{transform:scale(.93)}
  .mob-nav a svg,.mob-nav .mob-link svg{width:20px;height:20px;fill:none;stroke:currentColor}
  .mob-nav a.active{color:#9A4809;background:rgba(245,163,26,.15);font-weight:800}
  .mob-profile-avatar{width:20px;height:20px;border-radius:50%;object-fit:cover}
  .mob-cart{position:relative;margin-top:0;width:48px;height:42px;justify-self:center;border:0;border-radius:16px;background:linear-gradient(145deg,#F8BC45 0%,#E78D10 100%);color:#3D1E08;display:grid;place-items:center;box-shadow:0 8px 18px -6px rgba(231,141,16,.55),inset 0 1px 0 rgba(255,255,255,.45);transition:transform .15s}
  .mob-cart:active{transform:scale(.92)}
  .mob-cart svg{width:20px;height:20px;fill:none;stroke:currentColor}
  .mob-cart-count{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:#8E1B12;color:#fff;font-size:9.5px;font-weight:900;display:grid;place-items:center;box-shadow:0 0 0 2px #FFFDF9}
  .mob-cart-count[hidden]{display:none}
}
@media(max-width:600px){
  .navbar{padding:0 12px}
  .nav-left{gap:6px}
  .brand,.brand img{width:42px;height:42px;flex-basis:42px}
  .brand,.brand img{width:35px;height:35px;flex-basis:35px}
  .brand-title{font-size:24px;letter-spacing:-.6px}
  .brand-title{font-size:28px;letter-spacing:-.8px}
  .nav-actions{gap:2px}
  .icon-button{width:40px;height:40px;min-width:40px}
  .icon-button svg{width:20px;height:20px}
  .page{width:calc(100% - 24px)}
  .sidebar{margin:0 -12px}
  .cat-title{margin-bottom:12px}
  .cat-title h2{font-size:21px}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
  .card{border-radius:16px}
  .card:hover{transform:none}
  .card-img{height:122px}
  .card-img::after{display:none}
  .label{top:8px;left:8px;font-size:10px;padding:3px 8px}
  .card-body{padding:12px}
  .card-body h3{font-size:13.5px;line-height:1.25}
  .card-body p{font-size:11px;line-height:1.35;min-height:0;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .price{font-size:14px}
  .card-foot{flex-wrap:wrap;gap:8px;margin-top:10px}
  .qty{gap:4px;padding:3px}
  .qty button{width:24px;height:24px;font-size:15px}
  .add{width:36px;height:36px;font-size:19px}
  .cart-header{padding:16px 18px}
  .cart-items{padding:8px 18px}
  .cart-footer{padding:16px 18px}
}
@media(max-width:360px){
  .grid{grid-template-columns:minmax(0,1fr)}
  .card-img{height:170px}
  .brand-title{font-size:25px}
  .icon-button{width:38px;height:38px;min-width:38px}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}



/* ===== PROFIL + BUYURTMA (welcome sahifasidan) ===== */
:root{--brand-yellow:var(--yellow);--brand-gold:var(--gold);--brand-red:var(--red);--text-muted:var(--muted)}
.toasts{z-index:100000}
.navbar .profile-header-avatar{width:40px;height:40px;align-self:center;padding:0!important;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;border-radius:50%!important}
.navbar .profile-header-avatar img{display:block;width:100%;height:100%;object-fit:cover;border-radius:50%}
.navbar .profile-header-avatar .profile-placeholder-icon{width:20px;height:20px;display:block;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;opacity:.85}

.profile-modal{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:16px}
.profile-modal.is-open{display:flex}
.profile-modal__backdrop{position:absolute;inset:0;background:rgba(36,20,12,.58);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
.profile-card{position:relative;z-index:1;width:min(100%,410px);max-height:90dvh;overflow:auto;background:#FFFDF9;color:#2E1B12;border:1px solid rgba(90,38,16,.14);border-radius:20px;padding:24px 22px;box-shadow:0 28px 70px -24px rgba(36,18,8,.48);animation:profilePop .2s ease-out}
@keyframes profilePop{from{opacity:0;transform:translateY(10px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.profile-card__close{position:absolute;right:14px;top:14px;border:0;background:rgba(90,38,16,.08);width:34px;height:34px;border-radius:50%;font-size:20px;line-height:1;cursor:pointer;color:#4D2117;display:grid;place-items:center}
.profile-card h2{margin:0;font-size:20px;font-weight:800;color:#2E1B12;padding-right:36px}
.profile-card__subtitle{margin:5px 0 18px;color:#7A6355;font-size:13px}
.profile-field{display:block;margin:12px 0}
.profile-field span{display:block;margin-bottom:6px;font-size:12.5px;font-weight:700;color:#5C4638}
.profile-field input{box-sizing:border-box;width:100%;height:44px;padding:0 13px;border:1px solid rgba(90,38,16,.2);border-radius:10px;background:#fff;color:#2E1B12;font:inherit;font-size:14.5px;outline:none}
.profile-field input:focus{border-color:#4D2117;box-shadow:0 0 0 3px rgba(77,33,23,.1)}
.profile-form-message{min-height:18px;margin:8px 0;color:#991B1B;font-size:13px;font-weight:600}
.profile-form-message.success{color:#166534}
.profile-save-btn{width:100%;height:44px;border:0;border-radius:10px;background:#4D2117;color:#FFF9F0;font-size:14px;font-weight:700;cursor:pointer;transition:background .2s ease}
.profile-save-btn:hover{background:#3A1710}
.profile-save-btn:disabled{opacity:.65;cursor:wait}
.profile-logout-form{margin-top:18px;padding-top:16px;border-top:1px solid rgba(90,38,16,.1)}
.profile-logout-btn{width:100%;min-height:44px;padding:10px 16px;display:flex;align-items:center;justify-content:center;gap:8px;border:1px solid rgba(142,27,18,.2);border-radius:12px;background:transparent;color:#8E1B12;font:600 13.5px inherit;cursor:pointer;transition:background .2s ease,border-color .2s ease}
.profile-logout-btn svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.profile-logout-btn:hover{background:rgba(142,27,18,.07);border-color:rgba(142,27,18,.38)}
@media(max-width:480px){.profile-card{padding:20px 18px;border-radius:18px}.profile-card h2{font-size:18.5px}}

.order-modal{position:fixed;inset:0;z-index:3200;display:none;padding:18px;overflow:auto;background:rgba(25,12,5,.62);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
.order-modal.open{display:grid;place-items:center}
.order-card{position:relative;width:min(560px,calc(100vw - 20px));max-width:100%;max-height:92dvh;overflow:auto;box-sizing:border-box;padding:26px;background:var(--bg);border:1px solid var(--border);border-radius:24px;box-shadow:0 40px 90px -40px rgba(0,0,0,.7)}
.order-card [hidden]{display:none!important}
.order-card h3{font-size:22px;font-weight:900;margin-bottom:16px;padding-right:38px}
.order-close{position:absolute;top:14px;right:14px;width:38px;height:38px;border:0;border-radius:50%;background:var(--chip);font-size:20px;line-height:1;cursor:pointer;color:var(--text)}
.order-form{display:grid;gap:12px}
.of-field{display:grid;gap:6px;font-size:12.5px;font-weight:800;color:var(--text-muted)}
.of-field input{width:100%;padding:12px 14px;border-radius:14px;border:1px solid var(--border);background:var(--surface-strong);color:var(--text);font-family:inherit;font-size:15px;font-weight:700}
.of-row{display:flex;gap:8px;flex-wrap:wrap}
.of-location-wrap{display:grid;gap:8px}
.of-location-btn{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:14px;background:var(--surface);color:var(--text);font-family:inherit;font-size:13px;font-weight:800;cursor:pointer}
.of-location-btn svg{width:18px;height:18px;display:inline-block;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:0 0 18px}
.of-location-btn:disabled{opacity:.6;cursor:wait}
.of-location-status{font-size:12px;color:var(--text-muted);line-height:1.5}
.of-map-link{font-size:12px;font-weight:800;color:var(--brand-red);text-decoration:underline}

.of-error{display:none;color:#e5484d;font-size:12.5px;font-weight:900;line-height:1.4}
.of-invalid>.of-error{display:block}
.of-field.of-invalid input,.of-location-wrap.of-invalid .of-location-btn,.of-location-wrap.of-invalid #ofAddr{border-color:#e5484d;box-shadow:0 0 0 3px rgba(229,72,77,.16)}
.of-location-btn.is-set{border-color:#46b45f;background:rgba(70,180,95,.10)}
.of-static{display:block;text-align:center;cursor:default}
#ofPayNote{margin-top:-2px}

.of-opt{flex:1;min-width:130px;padding:11px 12px;border-radius:14px;border:1px solid var(--border);background:var(--surface);font-family:inherit;font-weight:900;font-size:13px;color:var(--text);cursor:pointer;transition:.25s}
.of-opt.active{background:var(--brand-yellow);color:#3b2205;border-color:transparent}
.of-pickup-chooser{padding:12px;border:1px solid rgba(180,124,34,.28);border-radius:14px;background:rgba(245,163,26,.09)}
.of-pickup-chooser[hidden]{display:none}
.of-pickup-chooser label{display:grid;gap:8px;color:var(--text-muted);font-size:12.5px;font-weight:800}
.of-pickup-chooser select{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:12px;background:var(--surface-strong);color:var(--text);font-family:inherit;font-size:14px;font-weight:700}
.of-pickup-branch{padding:10px 12px;border-radius:12px;background:rgba(245,163,26,.1);color:var(--text);font-size:13px;line-height:1.5}
.of-pickup-branch[hidden]{display:none}
.of-summary{display:grid;gap:6px;padding:12px;border-radius:14px;background:var(--surface);border:1px dashed var(--border);font-size:13px}
.of-line{display:flex;justify-content:space-between;gap:12px}
.of-total{display:flex;justify-content:space-between;align-items:center;font-weight:900;font-size:16px;margin-top:4px}
.of-total b{font-size:20px;color:var(--brand-red)}
[data-theme="dark"] .of-total b{color:var(--brand-gold)}
.of-card{padding:12px;border-radius:14px;background:rgba(245,163,26,.14);font-size:13px;line-height:1.6}
.of-card b{font-size:16px;letter-spacing:.07em}
.order-card .btn{border:0;display:inline-flex;justify-content:center;align-items:center;gap:9px;padding:13px 25px;border-radius:50px;font-weight:900;font-size:15px;transition:transform .3s,box-shadow .3s}
.order-card .btn-primary{color:#48200A;background:linear-gradient(120deg,#F5B52E,#F5A31A,#F18B12);box-shadow:0 8px 24px rgba(245,163,26,.28)}
.order-card .btn-primary:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(245,163,26,.4)}
.order-card .btn:disabled{opacity:.6;cursor:wait;transform:none}
.order-done{display:grid;justify-items:center;text-align:center;gap:10px;padding:8px 4px}
.order-done .done-art{width:84px;height:84px;border-radius:50%;display:grid;place-items:center;font-size:38px;background:radial-gradient(circle at 35% 30%,rgba(70,180,95,.28),rgba(70,180,95,.06) 70%)}
.order-done h3{font-size:22px;line-height:1.25;padding-right:0}
.done-code{display:inline-block;padding:7px 16px;border-radius:999px;background:var(--chip);font-size:14px;font-weight:800;color:var(--text-muted)}
.done-code b{color:var(--text);letter-spacing:.06em}
.done-box{width:100%;margin-top:6px;padding:14px;border-radius:16px;background:var(--surface);border:1px dashed var(--border);display:grid;gap:6px;font-size:13px;text-align:left}
.done-box .dl{display:flex;justify-content:space-between;gap:12px}
.done-box .dl b{font-weight:900}
.done-note{font-size:12.5px;color:var(--text-muted);max-width:280px;margin:2px auto 0}
.done-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-top:8px;width:100%}
.done-actions .btn{flex:1;min-width:140px}
.done-again{background:var(--chip);color:var(--text);font-weight:900}
@media(max-width:600px){.order-card{padding:20px;border-radius:20px;max-height:94vh}.order-card h3{font-size:19px}.of-opt{min-width:0;padding:10px 8px;font-size:12px}}

.old-price{font-size:14px;font-weight:700;color:var(--muted);margin-right:4px}
.sale-flag{position:absolute;top:12px;right:12px;background:var(--red);color:#fff;font-weight:900;font-size:12px;padding:5px 11px;border-radius:30px}
    /* ===== KMAP: xaritadan manzil tanlash (Leaflet + OpenStreetMap) =====
       Barcha klass nomlari "kmap-" bilan boshlanadi, boshqa elementlarga ta'sir qilmaydi. */
    .kmap-preview{height:150px;border-radius:14px;border:1px solid var(--border);overflow:hidden;cursor:pointer;
        position:relative;z-index:0;isolation:isolate;background:var(--surface)}
    .kmap-modal{position:fixed;inset:0;z-index:3300;display:none;padding:12px;overflow:hidden;
        background:rgba(25,12,5,.62);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
    .kmap-modal.open{display:grid;place-items:center}
    .kmap-card{position:relative;width:min(720px,calc(100vw - 24px));max-width:100%;height:min(88dvh,640px);display:flex;flex-direction:column;gap:10px;
        padding:20px;background:var(--bg);border:1px solid var(--border);border-radius:24px;overflow:hidden;box-sizing:border-box;
        box-shadow:0 40px 90px -40px rgba(0,0,0,.7)}
    .kmap-card h3{font-size:19px;font-weight:1000;padding-right:42px;margin:0}
    .kmap-close{position:absolute;top:12px;right:12px;width:36px;height:36px;border:0;border-radius:50%;
        background:var(--chip);font-size:19px;line-height:1;cursor:pointer;color:var(--text);display:grid;place-items:center}
    .kmap-map{flex:1;min-height:190px;width:100%;border-radius:16px;border:1px solid var(--border);overflow:hidden;
        position:relative;z-index:0;isolation:isolate;background:var(--surface)}
    /* sahifadagi umumiy "img{max-width:100%}" qoidasi Leaflet plitkalarini buzmasligi uchun */
    .kmap-map img,.kmap-preview img{max-width:none!important;max-height:none!important}
    .kmap-info{display:grid;gap:3px;font-size:12.5px;font-weight:800}
    .kmap-info small{color:var(--text-muted);font-size:11.5px;font-weight:700}
    .kmap-addr{min-height:18px;line-height:1.35}
    .kmap-actions{display:flex;gap:8px;width:100%}
    .kmap-actions .btn{flex:1;min-width:0}
    .kmap-cancel{background:var(--chip);color:var(--text)}
    .kmap-actions .btn:disabled{opacity:.55;cursor:not-allowed}
    .kmap-pin{background:none;border:0}
    .kmap-search{display:flex;align-items:center;gap:8px;width:100%;min-width:0;max-width:100%}
    .kmap-search input{flex:1 1 0;min-width:0;width:100%;padding:10px 12px;border-radius:13px;border:1.5px solid var(--border);
        background:var(--surface-strong);color:var(--text);font-size:14px;font-weight:700;outline:none}
    .kmap-search input:focus{border-color:var(--brand-yellow);box-shadow:0 0 0 2px rgba(245,163,26,.22)}
    .kmap-search-btn{flex:0 0 auto;white-space:nowrap;height:42px;padding:0 14px;border:0;border-radius:13px;background:var(--brand-yellow);color:#3b2205;
        font-weight:900;font-size:13.5px;cursor:pointer}
    .kmap-search-btn:disabled{opacity:.55;cursor:wait}
    .kmap-search .kmap-gps{flex:0 0 auto;width:42px;height:42px;padding:0;display:grid;place-items:center}
    .kmap-search .kmap-gps svg{width:19px;height:19px;fill:none!important;stroke:#3b2205!important;stroke-width:2.1}
    .kmap-center-pin{position:absolute;left:50%;top:50%;transform:translate(-50%,-100%);z-index:500;pointer-events:none;transition:transform .16s ease,filter .16s ease;filter:drop-shadow(0 6px 8px rgba(45,18,6,.35))}
    .kmap-center-pin.moving{transform:translate(-50%,-118%) scale(1.06);filter:drop-shadow(0 14px 12px rgba(45,18,6,.25))}
    .kmap-center-dot{position:absolute;left:50%;top:50%;width:8px;height:8px;border-radius:50%;background:rgba(77,33,23,.45);transform:translate(-50%,-50%);z-index:499;pointer-events:none}
    .kmap-results{display:grid;max-height:120px;overflow:auto;border:1px solid var(--border);border-radius:14px;background:var(--surface-strong)}
    .kmap-results[hidden]{display:none}
    .kmap-result{text-align:left;padding:9px 12px;border:0;border-bottom:1px solid var(--border);background:none;
        color:var(--text);font-size:13px;font-weight:700;line-height:1.35;cursor:pointer}
    .kmap-result:last-child{border-bottom:0}
    .kmap-result:hover{background:var(--chip)}

/* Xarita oynasi tugmalari */
.kmap-card .btn{border:0;display:inline-flex;justify-content:center;align-items:center;gap:8px;padding:12px 20px;border-radius:50px;font-weight:900;font-size:14.5px;cursor:pointer;transition:.25s}
.kmap-card .btn-primary{color:#48200A;background:linear-gradient(120deg,#F5B52E,#F5A31A,#F18B12);box-shadow:0 8px 25px rgba(245,163,26,.3)}
.kmap-card .btn-primary:disabled{opacity:.5;cursor:not-allowed;box-shadow:none}
.kmap-card .kmap-cancel{background:var(--chip);color:var(--text)}
    @media(max-width:700px){
        .kmap-modal{padding:10px}
        .kmap-card{width:min(720px,calc(100vw - 20px));padding:14px;border-radius:20px;height:min(92dvh,660px);gap:8px}
        .kmap-card h3{font-size:16px;padding-right:36px}
        .kmap-close{top:10px;right:10px;width:34px;height:34px;font-size:18px}
        .kmap-search input{padding:9px 11px;font-size:14px;border-radius:12px}
        .kmap-search-btn{padding:0 11px;font-size:13px;height:40px;border-radius:12px}
        .kmap-search .kmap-gps{width:40px;height:40px;padding:0}
        .kmap-actions{flex-direction:column-reverse;gap:6px}
        .kmap-card .btn{padding:11px 16px;font-size:14px}
    }
/* SVG ikonlar */
.ico{width:1.15em;height:1.15em;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;vertical-align:-.2em;flex:none}
.of-location-btn .ico{margin-right:6px}
.done-art .ico{width:40px;height:40px;stroke:#46b45f}
.cart-empty .e .ico{width:56px;height:56px;stroke-width:1.6}

/* Match the welcome page's compact mobile header and navigation. */
@media(max-width:900px){
  :root{--h:64px}
  .navbar{height:64px!important;padding:0 12px!important;gap:6px!important}
  .nav-left{gap:6px!important}
  .brand,.brand img{width:40px!important;height:40px!important;flex-basis:40px!important}
  .brand-title{font-size:27px!important;line-height:1!important;letter-spacing:-.8px!important}
  .nav-actions{gap:3px!important;flex-shrink:0}
  .navbar .icon-button{width:34px!important;height:34px!important;min-width:34px!important;padding:0!important}
  .navbar .icon-button svg{width:17px!important;height:17px!important}
  body{padding-bottom:calc(64px + env(safe-area-inset-bottom))!important}
  .mob-nav{left:14px!important;right:14px!important;bottom:calc(10px + env(safe-area-inset-bottom))!important;
    padding:6px 8px!important;gap:4px!important;border-radius:26px!important}
  .mob-nav a,.mob-nav .mob-link{gap:3px!important;padding:6px 2px!important;font-size:10px!important;line-height:1.1!important;border-radius:18px!important}
  .mob-nav a svg,.mob-nav .mob-link svg,.mob-profile-avatar{width:19px!important;height:19px!important}
  .mob-cart{width:48px!important;height:42px!important;margin-top:0!important;border-radius:16px!important;
    box-shadow:0 8px 18px -6px rgba(231,141,16,.55),inset 0 1px 0 rgba(255,255,255,.45)!important}
  .mob-cart svg{width:20px!important;height:20px!important}
  .mob-cart-count{min-width:18px!important;height:18px!important;font-size:9.5px!important}
}
@media(max-width:600px){
  .navbar{padding:0 12px!important}
  .nav-left{gap:6px!important}
  .brand-title{font-size:24px!important;letter-spacing:-.6px!important}
  .nav-actions{gap:3px!important}
  .icon-button,.navbar .icon-button{width:34px!important;height:34px!important;min-width:34px!important}
  .icon-button svg,.navbar .icon-button svg{width:17px!important;height:17px!important}
  .page{padding-bottom:76px}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .card-img{height:118px}
  .card-body{padding:11px}
  .card-body h3{font-size:14px;line-height:1.22}
  .card-body p{font-size:11px;line-height:1.3;min-height:0;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .price{font-size:14px}
  .card-foot{gap:6px;margin-top:9px}
}
@media(max-width:360px){
  .navbar{padding:0 10px!important;gap:5px!important}
  .nav-left{gap:4px!important}
  .brand,.brand img{width:36px!important;height:36px!important;flex-basis:36px!important}
  .brand-title{font-size:23px!important;letter-spacing:-.6px!important}
  .nav-actions{gap:2px!important}
  .navbar .icon-button{width:30px!important;height:30px!important;min-width:30px!important}
  .navbar .icon-button svg{width:15px!important;height:15px!important}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px}
  .card-img{height:102px}
  .card-body{padding:9px}
  .card-body h3{font-size:12.5px;min-height:30px}
  .card-body p{font-size:10px}
  .price{font-size:13px}
  .card-foot{flex-wrap:nowrap;gap:4px}
  .qty{gap:3px;padding:3px}
  .qty button{width:22px;height:22px;font-size:13px}
  .qty span{min-width:12px;font-size:13px}
  .add{width:32px;height:32px;font-size:17px;flex:none}
}

/* Mobil katalog menyusi: tepadagi gorizontal suriladigan kategoriya qatori. */
@media(max-width:900px){
  .sidebar{position:sticky!important;top:var(--h)!important;z-index:50!important;height:auto!important;min-height:0!important;max-height:none!important;display:block!important;overflow:hidden!important;padding:10px 12px 12px!important;border-radius:0 0 18px 18px!important;margin:0 -16px!important;background:var(--surface)!important;-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px)}
  [data-theme="dark"] .sidebar{background:var(--surface)!important}
  .sidebar h2{display:block!important;font-size:13px!important;padding:0 7px 8px!important}
  .cat-list{display:flex!important;flex:0 0 auto!important;min-height:0!important;max-height:none!important;overflow-x:auto!important;overflow-y:hidden!important;gap:8px!important;padding:0 4px 5px!important;scrollbar-width:none!important;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
  .cat-list>li{flex:0 0 220px!important;width:220px!important;min-width:0!important}
  .cat-list::-webkit-scrollbar{display:none}
  .cat-btn{display:flex!important;flex:0 0 100%!important;width:100%!important;min-width:0!important;min-height:62px!important;align-items:center!important;white-space:nowrap!important;padding:7px 9px!important;border-radius:18px!important;font-size:12px!important;scroll-snap-align:start;background:var(--surface-strong)!important}
  .cat-btn .ic{width:44px!important;height:44px!important;flex:0 0 44px!important}
  .cat-btn .cat-label{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .cat-btn .n{flex:0 0 auto;margin-left:8px!important;padding:1px 8px!important;font-size:11px!important}
}
@media(max-width:380px){.cat-list>li{flex-basis:205px!important;width:205px!important}}

.load-more{grid-column:1/-1;justify-self:center;min-height:46px;margin:8px auto 28px;padding:10px 24px;border:1px solid var(--border);border-radius:999px;background:var(--surface-strong);color:var(--text);font:800 14px 'Nunito',sans-serif;box-shadow:var(--shadow);cursor:pointer;transition:transform .2s,background .2s,border-color .2s}
.load-more:hover{transform:translateY(-2px);background:var(--chip);border-color:rgba(245,163,26,.5)}
.cart-empty{display:grid;justify-items:center;gap:12px;padding:44px 22px 52px;line-height:1.5}
.cart-empty p{max-width:300px}
.cat-title{gap:16px;margin-top:10px}

@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}

/* Functional navigation rules from the working file */
/* First-file navigation behavior retained with the second-file visual style */
header{position:sticky;top:0;z-index:1000}
.navbar.is-scrolled{background:rgba(54,25,13,.72);-webkit-backdrop-filter:blur(20px) saturate(150%);backdrop-filter:blur(20px) saturate(150%);border-bottom:1px solid rgba(255,255,255,.16);box-shadow:0 12px 32px rgba(25,10,4,.22)}
[data-theme="dark"] .navbar.is-scrolled{background:rgba(25,15,11,.78)}
@media(max-width:900px){
  .navbar{grid-template-columns:1fr auto}
  .nav-links{position:absolute!important;top:100%;left:12px;right:12px;display:flex!important;flex-direction:column;gap:2px;padding:12px 18px;background:rgba(255,248,235,.97);color:#482512;-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);border-radius:0 0 20px 20px;opacity:0;visibility:hidden;transform:translateY(-10px);transition:.3s;z-index:1100}
  [data-theme="dark"] .nav-links{background:rgba(40,21,13,.97)}
  .nav-links.open{opacity:1;visibility:visible;transform:none}
  .nav-links a{color:#482512;text-shadow:none}
  [data-theme="dark"] .nav-links a{color:#fff}
}

.theme-toggle .sun{opacity:1;transform:none}
.theme-toggle .moon{opacity:0;transform:rotate(-80deg) scale(.4)}
[data-theme="dark"] .theme-toggle .sun{opacity:0;transform:rotate(80deg) scale(.4)}
[data-theme="dark"] .theme-toggle .moon{opacity:1;transform:none}

/* Final mobile safety fixes */
@media(max-width:900px){
  html,body{width:100%;max-width:100%;overflow-x:hidden}
  .page,.layout,.layout>section,.grid,.card{min-width:0;max-width:100%}
  .grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .card-body,.card-foot{min-width:0}
  .card-foot{flex-wrap:wrap;justify-content:space-between}
  .card-body h3,.card-body p{overflow-wrap:anywhere}
  .cat-list{max-width:100%}
}
@media(max-width:380px){
  .grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .card-body{padding:9px}
  .card-body h3{font-size:12.5px}
  .price{font-size:13px}
  .qty{gap:2px}
  .qty button{width:22px;height:22px}
  .add{width:32px;height:32px}
}


@media (max-width: 900px) {
    body { padding-bottom: calc(92px + env(safe-area-inset-bottom)); }
    .page { padding-bottom: calc(104px + env(safe-area-inset-bottom)); }
    .mob-nav { display: grid; }
}
@media (min-width: 901px) {
    .mob-nav { display: none !important; }
}


.lang-wrap{position:relative;display:flex;align-items:center}
.lang-menu{position:absolute;top:calc(100% + 12px);right:0;z-index:1200;width:min(240px,calc(100vw - 32px));padding:9px;
  background:#F5F2EC;border:1px solid rgba(90,38,16,.08);border-radius:22px;
  box-shadow:0 30px 60px -32px rgba(60,30,10,.55),0 2px 10px rgba(60,30,10,.05);
  opacity:0;visibility:hidden;transform:translateY(-8px) scale(.97);transform-origin:top right;
  transition:opacity .22s ease,transform .22s ease,visibility .22s}
.lang-menu.open{opacity:1;visibility:visible;transform:none}
.lang-item{display:block;width:100%;padding:13px 18px;border:0;border-radius:999px;background:transparent;
  color:#241F19;font-family:inherit;font-size:15px;font-weight:600;line-height:1.2;text-align:left;cursor:pointer;
  transition:background .2s ease,color .2s ease}
.lang-item:hover,.lang-item:focus-visible{background:#fff;outline:none}
.lang-item.active{background:#fff;font-weight:700;box-shadow:0 8px 20px -16px rgba(60,30,10,.6)}
[data-theme="dark"] .lang-menu{background:#291B11;border-color:rgba(245,181,46,.16)}
[data-theme="dark"] .lang-item{color:#F6EEDF}
[data-theme="dark"] .lang-item:hover,[data-theme="dark"] .lang-item:focus-visible,[data-theme="dark"] .lang-item.active{background:#3B2515}

@view-transition { navigation: auto; }
::view-transition-old(root),
::view-transition-new(root) {
  animation-duration: .34s;
  animation-timing-function: cubic-bezier(.22, 1, .36, 1);
}
body.page-leaving { opacity: 0; transition: opacity .22s ease; }
@keyframes kulchaFadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
main.page { animation: kulchaFadeIn .36s cubic-bezier(.16, 1, .3, 1) both; }

@media (max-width: 600px) {
  .card-img {
    height: auto !important;
    aspect-ratio: 4 / 3;
    background: #fff !important;
  }
  [data-theme="dark"] .card-img {
    background: #2b1810 !important;
  }
  .card-img img {
    object-fit: contain !important;
    padding: 6px;
  }
}

.cart-count[hidden], .mob-cart-count[hidden] { display: none !important; }

/* ===== HEADER SYNC: welcome.blade.php bilan 100% bir xil o'lcham ===== */
.navbar{height:78px!important;padding:0 clamp(14px,2.2vw,30px)!important}
.nav-left{gap:8px!important;min-width:0}
.nav-left .brand,.nav-left .brand img{width:44px!important;height:44px!important;flex-basis:44px!important}
.navbar .nav-left .brand-title{font-size:clamp(34px,3vw,42px)!important;letter-spacing:-1px!important;line-height:1!important}
.navbar .nav-links{gap:clamp(12px,1.55vw,22px)!important}
.navbar .nav-links a{font-size:16px!important}
@media (max-width:1024px){
  .navbar .nav-links{gap:10px!important}
  .navbar .nav-links a{font-size:13px!important}
}
@media (max-width:768px){
  .navbar{height:64px!important;padding:0 14px!important}
  .nav-left .brand,.nav-left .brand img{width:42px!important;height:42px!important;flex-basis:42px!important}
  .navbar .nav-left .brand-title{font-size:30px!important;letter-spacing:-.5px!important}
}
@media (max-width:520px){
  .navbar .nav-left .brand-title{font-size:27px!important}
}
@media (max-width:768px){
  .navbar .nav-actions{gap:6px!important}
  .navbar .icon-button{width:35px!important;height:35px!important;min-width:35px!important}
  .navbar .icon-button svg{width:17px!important;height:17px!important}
}
@media (max-width:420px){
  .nav-left{gap:6px!important}
  .navbar .nav-left .brand-title{font-size:24px!important;letter-spacing:-.6px!important}
  .navbar .icon-button{width:32px!important;height:32px!important;min-width:32px!important}
  .navbar .icon-button svg{width:16px!important;height:16px!important}
}

/* ===== SENIOR SAMI-INSPIRED VISUAL MENU (KULCHA BY DEYA) ===== */
.sami-menu-page{
  max-width:1280px!important;
  margin:0 auto!important;
  padding:clamp(92px,11vw,116px) clamp(14px,3vw,32px) 110px!important;
}
.sami-hero{
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:16px;
  flex-wrap:wrap;
  margin-bottom:clamp(22px,3vw,34px);
  animation:samiFadeDown .75s cubic-bezier(.16,1,.3,1) both;
}
@keyframes samiFadeDown{
  from{opacity:0;transform:translate3d(0,-14px,0)}
  to{opacity:1;transform:translate3d(0,0,0)}
}
.sami-hero-left{display:flex;flex-direction:column;gap:4px}
.sami-eyebrow{
  font-size:11.5px;
  font-weight:700;
  letter-spacing:.22em;
  text-transform:uppercase;
  color:var(--muted,#8a6b52);
}
.sami-greeting{
  margin:0;
  font-family:"Playfair Display",Georgia,serif;
  font-size:clamp(30px,4.4vw,48px);
  font-weight:600;
  line-height:1.08;
  letter-spacing:-.02em;
  color:var(--ink,#3a1e10);
}
[data-theme="dark"] .sami-greeting{color:#fff5e6}
.sami-hero-right{
  display:flex;
  align-items:center;
  gap:10px;
  flex-wrap:wrap;
}
.sami-back-btn{
  display:inline-flex;
  align-items:center;
  gap:7px;
  height:40px;
  padding:0 16px;
  border-radius:999px;
  border:1px solid rgba(92,48,26,.18);
  background:rgba(255,250,242,.92);
  color:#3a1e10;
  font-size:13.5px;
  font-weight:700;
  cursor:pointer;
  box-shadow:0 6px 18px rgba(58,30,16,.07);
  transition:transform .32s cubic-bezier(.22,1,.36,1),background .25s ease,color .25s ease,border-color .25s ease;
}
.sami-back-btn[hidden]{display:none!important}
.sami-back-btn:hover{
  transform:translateX(-3px);
  background:#3a1e10;
  border-color:#3a1e10;
  color:#fff6e8;
}
[data-theme="dark"] .sami-back-btn{
  background:rgba(48,24,14,.9);
  border-color:rgba(255,220,170,.2);
  color:#fff0d8;
}
.sami-lang-pills{
  display:inline-flex;
  align-items:center;
  gap:6px;
  padding:4px;
  border-radius:999px;
  background:rgba(72,37,18,.07);
  border:1px solid rgba(72,37,18,.11);
}
[data-theme="dark"] .sami-lang-pills{
  background:rgba(255,235,205,.08);
  border-color:rgba(255,235,205,.14);
}
.sami-lp{
  min-width:44px;
  height:34px;
  padding:0 12px;
  border-radius:999px;
  border:0;
  background:transparent;
  color:#5b351e;
  font-size:12.5px;
  font-weight:800;
  letter-spacing:.04em;
  cursor:pointer;
  transition:background .35s cubic-bezier(.22,1,.36,1),color .25s ease,transform .25s ease,box-shadow .35s ease;
}
[data-theme="dark"] .sami-lp{color:rgba(255,235,205,.75)}
.sami-lp:hover{transform:translateY(-1px)}
.sami-lp.active{
  background:linear-gradient(135deg,#4d2117,#7d2e1b);
  color:#fff7ea;
  box-shadow:0 6px 16px rgba(77,33,23,.28);
}
[data-theme="dark"] .sami-lp.active{
  background:linear-gradient(135deg,#e2a44c,#f5c976);
  color:#2b1408;
}

/* Visual Square Category Grid (SAMI style) */
.sami-cat-stage[hidden],.sami-prod-stage[hidden]{display:none!important}
.sami-cat-grid{
  display:grid;
  grid-template-columns:repeat(4,minmax(0,1fr));
  gap:clamp(12px,1.8vw,20px);
}
@media (max-width:1080px){
  .sami-cat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media (max-width:680px){
  .sami-cat-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
}
.sami-cat-card{
  position:relative;
  display:block;
  width:100%;
  aspect-ratio:1/1;
  padding:0;
  border:0;
  border-radius:22px;
  overflow:hidden;
  background:#2a150b;
  cursor:pointer;
  isolation:isolate;
  box-shadow:0 14px 32px -14px rgba(42,18,8,.28);
  opacity:0;
  transform:translate3d(0,30px,0) scale(.94);
  animation:samiCardIn .82s cubic-bezier(.16,1,.3,1) forwards;
  transition:transform .52s cubic-bezier(.22,1,.36,1),box-shadow .52s cubic-bezier(.22,1,.36,1);
}
@keyframes samiCardIn{
  to{opacity:1;transform:translate3d(0,0,0) scale(1)}
}
.sami-cat-card:hover{
  transform:translate3d(0,-5px,0) scale(1.012);
  box-shadow:0 24px 48px -16px rgba(42,18,8,.42);
}
.sami-cat-card:active{
  transform:scale(.97);
}
.sami-cat-card img{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:cover;
  transform:scale(1.02);
  transition:transform .88s cubic-bezier(.22,1,.36,1);
}
.sami-cat-card:hover img{
  transform:scale(1.09);
}
.sami-cat-card::before{
  content:"";
  position:absolute;
  inset:0;
  z-index:1;
  background:linear-gradient(180deg, rgba(18,8,4,.06) 0%, rgba(18,8,4,.14) 42%, rgba(18,8,4,.46) 100%);
  transition:opacity .45s ease;
}
.sami-cat-card:hover::before{
  background:linear-gradient(180deg, rgba(18,8,4,.04) 0%, rgba(18,8,4,.10) 42%, rgba(18,8,4,.38) 100%);
}
.sami-cat-card::after{
  content:"";
  position:absolute;
  inset:0;
  z-index:2;
  border-radius:inherit;
  border:1px solid rgba(255,240,215,.18);
  pointer-events:none;
  transition:border-color .4s ease;
}
.sami-cat-card:hover::after{
  border-color:rgba(255,214,132,.52);
}
.sami-cat-label{
  position:absolute;
  inset:0;
  z-index:3;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:16px;
  text-align:center;
}
.sami-cat-name{
  color:#fff;
  font-size:clamp(15px,2.1vw,21px);
  font-weight:800;
  letter-spacing:.06em;
  text-transform:uppercase;
  line-height:1.18;
  text-shadow:0 3px 18px rgba(0,0,0,.62);
  transition:letter-spacing .48s cubic-bezier(.22,1,.36,1),transform .48s cubic-bezier(.22,1,.36,1);
}
.sami-cat-card:hover .sami-cat-name{
  letter-spacing:.105em;
  transform:translateY(-2px);
}
.sami-cat-badge{
  position:absolute;
  bottom:14px;
  left:50%;
  transform:translateX(-50%);
  z-index:3;
  padding:4px 11px;
  border-radius:999px;
  font-size:11.5px;
  font-weight:700;
  color:rgba(255,248,236,.92);
  background:rgba(24,11,5,.48);
  border:1px solid rgba(255,255,255,.18);
  backdrop-filter:blur(8px);
  -webkit-backdrop-filter:blur(8px);
  transition:background .35s ease,transform .4s cubic-bezier(.22,1,.36,1);
}
.sami-cat-card:hover .sami-cat-badge{
  background:rgba(255,210,122,.92);
  color:#2b1408;
  border-color:transparent;
  transform:translateX(-50%) translateY(-2px);
}

.sami-hero-left[hidden]{display:none!important}
.sami-prod-head{
  display:flex;
  flex-direction:column;
  gap:4px;
  margin-bottom:clamp(18px,2.5vw,28px);
}
.sami-prod-head h2{
  margin:0;
  font-family:"Playfair Display",Georgia,serif;
  font-size:clamp(26px,3.6vw,40px);
  font-weight:600;
  text-transform:uppercase;
  letter-spacing:.03em;
  color:var(--ink,#3a1e10);
}
[data-theme="dark"] .sami-prod-head h2{color:#fff5e6}
.sami-prod-head span{
  font-size:12px;
  font-weight:700;
  letter-spacing:.16em;
  text-transform:uppercase;
  color:var(--muted,#8a6b52);
}
.sami-prod-grid{
  display:grid!important;
  grid-template-columns:repeat(4,minmax(0,1fr))!important;
  gap:clamp(12px,1.8vw,20px)!important;
}
@media (max-width:1080px){
  .sami-prod-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important}
}
@media (max-width:680px){
  .sami-prod-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}
}
/* Silky Stage-2 Product Entrance + Mobile Fast-Load Shimmer */
.sami-prod-head{
  animation:samiFadeDown .55s cubic-bezier(.16,1,.3,1) both;
}
.sami-prod-grid .card{
  opacity:0;
  transform:translate3d(0,26px,0) scale(.96);
  animation:samiProdIn .68s cubic-bezier(.16,1,.3,1) forwards;
  transition:transform .42s cubic-bezier(.22,1,.36,1),box-shadow .42s cubic-bezier(.22,1,.36,1)!important;
}
@keyframes samiProdIn{
  to{opacity:1;transform:translate3d(0,0,0) scale(1)}
}
.sami-prod-grid .card:hover{
  transform:translate3d(0,-5px,0)!important;
  box-shadow:0 22px 44px -16px rgba(58,30,16,.24)!important;
}
.sami-cat-card,.sami-prod-grid .card-img{
  background:linear-gradient(110deg,rgba(92,52,28,.08) 25%,rgba(255,232,198,.26) 45%,rgba(92,52,28,.08) 65%);
  background-size:220% 100%;
  animation-name:samiCardIn,samiShimmer;
}
.sami-prod-grid .card-img{
  animation:samiShimmer 1.35s ease-in-out infinite;
}
.sami-prod-grid .card-img.img-ready{animation:none;background:#fff}
@keyframes samiShimmer{
  0%{background-position:100% 0}
  100%{background-position:-100% 0}
}
.sami-cat-card img,.sami-prod-grid .card-img img{
  opacity:0;
  transition:opacity .38s ease,transform .82s cubic-bezier(.22,1,.36,1)!important;
}
.sami-cat-card img.is-loaded,.sami-prod-grid .card-img img.is-loaded{
  opacity:1;
}
/* Stage 2: Horizontal Category Pill Strip + Products */
.sami-prod-stage{
  animation:samiStageIn .55s cubic-bezier(.16,1,.3,1) both;
}
@keyframes samiStageIn{
  from{opacity:0;transform:translate3d(0,18px,0)}
  to{opacity:1;transform:translate3d(0,0,0)}
}
.sami-pills-wrap{
  margin-bottom:22px;
  overflow-x:auto;
  scrollbar-width:none;
  -webkit-overflow-scrolling:touch;
  padding:4px 2px 8px;
}
.sami-pills-wrap::-webkit-scrollbar{display:none}
.sami-cat-pills{
  display:flex!important;
  flex-direction:row!important;
  flex-wrap:nowrap!important;
  gap:10px!important;
  list-style:none!important;
  margin:0!important;
  padding:0!important;
}
.sami-cat-pills li{flex:none!important}
.sami-cat-pills .cat-btn{
  width:auto!important;
  white-space:nowrap!important;
  padding:8px 14px 8px 8px!important;
  border-radius:999px!important;
  gap:9px!important;
  border:1px solid rgba(92,48,26,.14)!important;
  background:rgba(255,250,242,.9)!important;
  transition:transform .3s cubic-bezier(.22,1,.36,1),background .3s ease,color .25s ease,box-shadow .3s ease!important;
}
.sami-cat-pills .cat-btn .ic{
  width:30px!important;
  height:30px!important;
  border-radius:999px!important;
}
.sami-cat-pills .cat-btn.active{
  background:linear-gradient(135deg,#4d2117,#7d2e1b)!important;
  color:#fff8ee!important;
  border-color:transparent!important;
  box-shadow:0 8px 20px -6px rgba(77,33,23,.4)!important;
}
.sami-cat-pills .cat-btn.active .n{
  background:rgba(255,255,255,.18)!important;
  color:#fff!important;
}
@media (max-width:680px){
  .sami-menu-page{padding-top:84px!important}
  .sami-hero{align-items:center;flex-wrap:nowrap;gap:10px}
  .sami-hero-left{min-width:0;flex:1}
  .sami-hero-right{flex:none}
  .sami-eyebrow{font-size:10px;letter-spacing:.18em}
  .sami-greeting{font-size:clamp(21px,5.8vw,28px);white-space:nowrap}
  .sami-lang-pills{gap:3px;padding:3px}
  .sami-lp{min-width:34px;height:30px;padding:0 9px;font-size:11.5px}
  .sami-cat-card{border-radius:18px}
  .sami-cat-badge{bottom:10px;font-size:10.5px;padding:3px 9px}
}


#ofPreorderWrap[hidden]{display:none!important}
</style>
</head>
<body>

<header>
  <nav class="navbar" aria-label="Asosiy navigatsiya">
    <div class="nav-left">
      <a href="/" class="brand" aria-label="Kulcha bosh sahifa"><img id="logo" alt="Kulcha logotipi" width="54" height="54"></a>
      <span class="brand-title">Kulcha</span>
    </div>
    <ul class="nav-links" id="navLinks">
      <li><a href="/">Bosh sahifa</a></li>
      <li><a href="/mahsulotlar" data-nav-catalog class="{{ ($initialMode ?? '') === 'promo' ? '' : 'active' }}">Mahsulotlar</a></li>
      <li><a href="/chegirmalar" data-nav-promo class="{{ ($initialMode ?? '') === 'promo' ? 'active' : '' }}">Chegirmalar</a></li>
      <li><a href="/#gallery">Galereya</a></li>
      <li><a href="/#about">Biz haqimizda</a></li>
      <li><a href="/#contact">Aloqa</a></li>
    </ul>
    <div class="nav-actions">
      @guest
        <a class="icon-button login-btn" href="{{ route('login') }}" aria-label="Kirish" title="Kirish">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
        </a>
      @endguest
      @auth
        @if(auth()->user()->is_admin)
          <a class="icon-button" href="{{ route('dashboard') }}" title="Admin panel" aria-label="Admin panel"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg></a>
        @else
          <button class="icon-button profile-header-avatar" id="profileOpen" type="button" title="Mening akkauntim" aria-label="Mening akkauntim">
            @if(auth()->user()->profile_photo)
              <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Profil rasmi">
            @else
              <svg class="profile-placeholder-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21v-1a8 8 0 0 1 16 0v1"></path></svg>
            @endif
          </button>
        @endif
      @endauth


      <button type="button" class="icon-button" id="cartBtn" aria-label="Savatni ochish" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2.4 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/><circle cx="10" cy="21" r="1"/><circle cx="19" cy="21" r="1"/></svg>
        <span class="cart-count" id="navCartCount" hidden>0</span>
      </button>
    </div>
  </nav>
</header>

@auth
<nav class="mob-nav" id="mobNav" aria-label="Mobil menyu">
    <a href="/" aria-label="Asosiy">
        <svg viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
        <span>Asosiy</span>
    </a>
    <a href="/mahsulotlar" data-nav-catalog class="{{ ($initialMode ?? '') === 'promo' ? '' : 'active' }}" aria-label="Katalog">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m4.6 13.11 5.79-3.21c1.89-1.05 4.79 1.78 3.71 3.71l-3.22 5.81C8.8 23.16.79 15.23 4.6 13.11Z"/><path d="m10.5 9.5-1-2.29C9.2 6.48 8.8 6 8 6H4.5C2.79 6 2 6.5 2 8.5a7.71 7.71 0 0 0 2 4.83"/><path d="M8 6c0-1.55.24-4-2-4-2 0-2.5 2.17-2.5 4"/><path d="m14.5 13.5 2.29 1c.73.3 1.21.7 1.21 1.5v3.5c0 1.71-.5 2.5-2.5 2.5a7.71 7.71 0 0 1-4.83-2"/><path d="M18 16c1.55 0 4-.24 4 2 0 2-2.17 2.5-4 2.5"/></svg>
        <span>Katalog</span>
    </a>
    <button class="mob-cart" id="mobCartBtn" type="button" aria-label="Savatni ochish">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
        <span class="mob-cart-count" id="mobCartCount" hidden>0</span>
    </button>
    <a href="/chegirmalar" data-nav-promo class="{{ ($initialMode ?? '') === 'promo' ? 'active' : '' }}" aria-label="Chegirmalar">
        <svg viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 12 22l-9-9V4h9l8.6 8.6a1.2 1.2 0 0 1 0 1.8Z"/><circle cx="7.5" cy="7.5" r="1.3"/></svg>
        <span>Chegirmalar</span>
    </a>
    @if(auth()->user()->is_admin)
        <a href="{{ route('dashboard') }}" aria-label="Admin">
            <svg viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg>
            <span>Admin</span>
        </a>
    @elseif(auth()->user()->is_courier)
        <a href="{{ route('courier.dashboard') }}" aria-label="Kuryer">
            <svg viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg>
            <span>Kuryer</span>
        </a>
    @else
        <a href="/#profile" aria-label="Profil">
            <svg viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg>
            <span>Profil</span>
        </a>
    @endif
</nav>
@endauth

<script>
(() => {
    const mobileCartButton = document.getElementById('mobCartBtn');
    const desktopCartButton = document.getElementById('cartBtn');
    const mobileCartCount = document.getElementById('mobCartCount');
    const desktopCartCount = document.getElementById('navCartCount');

    if (mobileCartButton && desktopCartButton) {
        mobileCartButton.addEventListener('click', () => desktopCartButton.click());
    }

    const syncCartCount = () => {
        if (!mobileCartCount || !desktopCartCount) return;
        mobileCartCount.textContent = desktopCartCount.textContent.trim();
        mobileCartCount.hidden = desktopCartCount.hidden;
    };

    syncCartCount();
    if (desktopCartCount && mobileCartCount) {
        new MutationObserver(syncCartCount).observe(desktopCartCount, {
            childList: true, subtree: true, characterData: true, attributes: true
        });
    }
})();
</script>

<main class="page sami-menu-page">
  <section class="sami-hero" id="menuHeroBar">
    <div class="sami-hero-left" id="samiHeroHome">
      <span class="sami-eyebrow">KULCHA BY DEYA</span>
      <h1 class="sami-greeting" id="samiGreeting">Xayrli kun</h1>
    </div>
    <div class="sami-hero-left" id="samiHeroBack" hidden>
      <button type="button" class="sami-back-btn" id="backToCatsBtn">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        <span id="backToCatsLabel">Bosh ekran</span>
      </button>
    </div>
    <div class="sami-hero-right">
      <div class="sami-lang-pills" id="samiLangPills" role="group" aria-label="Til tanlash">
        <button type="button" class="sami-lp" data-lang-pill="uz">UZ</button>
        <button type="button" class="sami-lp" data-lang-pill="ru">RU</button>
        <button type="button" class="sami-lp" data-lang-pill="en">EN</button>
      </div>
    </div>
  </section>

  <!-- STAGE 1: SAMI-USLUBIDAGI VIZUAL KVADRAT KATEGORIYALAR -->
  <section class="sami-cat-stage" id="catShowcase" aria-label="Menyu kategoriyalari">
    <div class="sami-cat-grid" id="samiCatGrid"></div>
  </section>

  <!-- STAGE 2: TANLANGAN KATEGORIYA MAHSULOTLARI (ALOHIDA EKRAN, PILL CHIZIG'ISIZ) -->
  <section class="sami-prod-stage" id="catProductsWrap" aria-live="polite" hidden>
    <div class="sami-prod-head">
      <h2 id="catName"></h2>
      <span id="catCount"></span>
    </div>
    <div class="grid sami-prod-grid" id="grid"></div>
  </section>
</main>

<div class="overlay" id="overlay"></div>
<aside class="cart-panel" id="cartPanel" aria-label="Savat" aria-hidden="true">
  <div class="cart-header"><h3>Savat</h3><button class="cart-close" id="cartClose" aria-label="Yopish">×</button></div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-footer">
    <div class="cart-total"><span>Jami:</span><span id="cartTotal">0 so'm</span></div>
    <button class="checkout" id="checkoutBtn">Buyurtma berish</button>
  </div>
</aside>
    <!-- BUYURTMA OYNASI -->
    <div class="order-modal" id="orderModal" aria-hidden="true">
        <div class="order-card" role="dialog" aria-modal="true" aria-label="Buyurtma">
            <button class="order-close" id="orderClose" type="button" aria-label="Yopish">×</button>
            <div id="orderFormView">
                <h3>Buyurtmani rasmiylashtirish</h3>
                <div class="order-form">
                    @php
                        $authUser = auth()->user();
                        $hasAuthContact = $authUser && trim((string) $authUser->name) !== '' && trim((string) $authUser->phone) !== '';
                    @endphp
                    @if($hasAuthContact)
                        <div id="ofContactSummary" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 13px;border-radius:12px;background:var(--surface-strong);border:1px solid var(--border);font-size:13px">
                            <div style="min-width:0"><span style="color:var(--text-muted);font-weight:700">Buyurtmachi:</span> <strong>{{ $authUser->name }}</strong> · <span style="white-space:nowrap">{{ $authUser->phone }}</span></div>
                            <button type="button" onclick="document.getElementById('ofContactFields').hidden=false;document.getElementById('ofContactSummary').hidden=true;" style="border:0;background:none;color:#8E1B12;font-weight:800;font-size:12px;cursor:pointer;white-space:nowrap">O‘zgartirish</button>
                        </div>
                    @endif
                    <div id="ofContactFields" style="display:grid;gap:12px" @if($hasAuthContact) hidden @endif>
                        <label class="of-field">Ismingiz
                            <input id="ofName" type="text" value="{{ $authUser?->name ?? '' }}" placeholder="Ism familiya" autocomplete="name">
                            <span class="of-error" role="alert">Mana shu joyni to'ldirmadingiz</span>
                        </label>
                        <label class="of-field">Telefon
                            <input id="ofPhone" type="tel" value="{{ $authUser?->phone ?: '+998 ' }}" placeholder="+998 __ ___ __ __" autocomplete="tel">
                            <span class="of-error" role="alert">Mana shu joyni to'ldirmadingiz</span>
                        </label>
                    </div>
                    <div class="of-row">
                        <button type="button" class="of-opt active" data-delivery="delivery">Yetkazib berish</button>
                        <button type="button" class="of-opt" data-delivery="pickup">Olib ketish</button>
                    </div>
                    <div id="ofAddrWrap" class="of-location-wrap">
                        <label class="of-field">Yetkazib berish manzili
                            <input id="ofAddr" type="text" placeholder="Xaritadan joyni tanlang, keyin uy/xonadonni qo'shing" autocomplete="street-address">
                        </label>
                        <button type="button" class="of-location-btn" id="ofGetLocation"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/><circle cx="12" cy="12" r="7"/></svg>Turgan joyimni aniqlash</button>
                        <button type="button" class="of-location-btn" id="kmapOpen"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Xaritadan joyni belgilash</button>
                        <div class="kmap-preview" id="kmapPreview" hidden></div>
                        <div class="of-location-status" id="ofLocationStatus" aria-live="polite">Buyurtma yetkaziladigan joyni xaritadan qidirib, belgilang.</div>
                        <a id="ofMapLink" class="of-map-link" href="#" target="_blank" rel="noopener" hidden>Xaritada joylashuvni ko'rish</a>
                        <div class="of-error" role="alert">Mana shu joyni to'ldirmadingiz — xaritadan yetkazib berish joyini belgilang</div>
                    </div>
                    <div class="of-row" id="ofTimingRow">
                        <button type="button" class="of-opt active" data-timing="now">Hozir</button>
                        <button type="button" class="of-opt" data-timing="preorder">Oldindan buyurtma</button>
                    </div>
                    <div id="ofPreorderWrap" hidden style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px;border-radius:14px;background:rgba(200,146,59,.08);border:1px solid rgba(107,74,50,.14)">
                        <label class="of-field" style="margin:0">Yetkazib berish sanasi
                            <input id="ofPreDate" type="date">
                        </label>
                        <label class="of-field" style="margin:0">Vaqti
                            <select id="ofPreTime" style="width:100%;height:42px;padding:0 12px;border-radius:10px;border:1px solid rgba(107,74,50,.2);background:var(--surface,#fff);color:inherit;font:inherit">
                                <option value="09:00">09:00</option>
                                <option value="10:00">10:00</option>
                                <option value="11:00">11:00</option>
                                <option value="12:00">12:00</option>
                                <option value="13:00">13:00</option>
                                <option value="14:00">14:00</option>
                                <option value="15:00">15:00</option>
                                <option value="16:00">16:00</option>
                                <option value="17:00">17:00</option>
                                <option value="18:00" selected>18:00</option>
                                <option value="19:00">19:00</option>
                                <option value="20:00">20:00</option>
                                <option value="21:00">21:00</option>
                                <option value="22:00">22:00</option>
                                <option value="23:00">23:00</option>
                            </select>
                        </label>
                        <div style="grid-column:1/-1;font-size:12px;color:var(--text-muted,#7A6D60)">Tortlar va bayram buyurtmalari uchun qulay sana hamda vaqtni belgilang.</div>
                    </div>
                    <label class="of-field">Izoh (ixtiyoriy)
                        <input id="ofNote" type="text" placeholder="Qo'shimcha izoh">
                    </label>
                    <div class="of-row" id="ofPayRow">
                        <button type="button" class="of-opt active" data-pay="cash">Naqd (borganda)</button>
                        <button type="button" class="of-opt" data-pay="card">Karta (borganda)</button>
                    </div>
                    <div class="of-card" id="ofPayNote">Buyurtma yetkazib berilganda tanlangan usulda to‘lov qilasiz. Oldindan to‘lash shart emas.</div>
                    <div class="of-summary" id="ofSummary"></div>
                    <div class="of-total"><span>Jami</span><b id="ofTotal">0 so'm</b></div>
                    <input type="text" id="ofWebsite" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;pointer-events:none">
                    <button class="btn btn-primary" id="ofSubmit" type="button">Buyurtma berish</button>
                    <p style="font-size:12px;color:var(--text-muted);text-align:center">Minimal buyurtma: {{ number_format($siteSettings['min_order_amount'] ?? 30000, 0, '.', ' ') }} so'm @if(($siteSettings['delivery_fee'] ?? 0) > 0) · Yetkazish: {{ number_format($siteSettings['delivery_fee'], 0, '.', ' ') }} so'm · {{ number_format($siteSettings['free_delivery_from'] ?? 200000, 0, '.', ' ') }} so'mdan yuqori buyurtmaga bepul @endif</p>
                </div>
            </div>
            <div id="orderDoneView" hidden>
                <div class="order-done">
                    <div class="done-art" style="background:#FAF6EE;border:1px solid rgba(90,38,16,.12)"><img src="{{ asset('assets/images/kulcha-logo.png') }}" alt="Kulcha" style="width:62px;height:62px;object-fit:contain"></div>
                    <h3>Buyurtmangiz qabul qilindi!</h3>
                    <span class="done-code">Buyurtma raqami: <b id="ofCode">—</b></span>
                    <div class="done-box" id="ofDoneSummary"></div>
                    <div class="done-actions">
                        <a class="btn" id="ofTelegramLink" href="{{ route('orders.telegram') }}" target="_blank" rel="noopener noreferrer" style="background:#229ED9;color:#fff;flex-basis:100%"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9 22 2z"/></svg>Telegramda kuzatish</a>
                        <a class="btn btn-primary" id="ofTrackLink" href="{{ route('orders.track') }}">Saytda kuzatish</a>
                        <button class="btn done-again" id="ofAgain" type="button">Katalogga qaytish</button>
                        <button class="btn done-again" id="ofDone" type="button">Yopish</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- XARITADAN JOY TANLASH -->
    <div class="kmap-modal" id="kmapModal" aria-hidden="true">
        <div class="kmap-card" role="dialog" aria-modal="true" aria-label="Xaritadan joy tanlash">
            <button class="kmap-close" id="kmapClose" type="button" aria-label="Yopish">×</button>
            <h3>Yetkazib berish joyini belgilang</h3>
            <div class="kmap-search">
                <input id="kmapSearch" type="search" placeholder="Ko'cha, mo'ljal yoki joy nomi..." autocomplete="off">
                <button type="button" class="kmap-search-btn" id="kmapSearchBtn">Qidirish</button>
                <button type="button" class="kmap-search-btn kmap-gps" id="kmapGps" title="Mening joylashuvim" aria-label="Mening joylashuvim"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></button>
            </div>
            <div class="kmap-results" id="kmapResults" hidden></div>
            <div class="kmap-map" id="kmapMap"></div>
            <div class="kmap-info">
                <div class="kmap-addr" id="kmapAddr">Xaritada joyni bosing yoki pinni suring.</div>
                <small id="kmapCoords">Koordinatalar: —</small><small>Pinni aniq uyingiz oldiga qo'ying.</small>
            </div>
            <div class="kmap-actions">
                <button type="button" class="btn kmap-cancel" id="kmapCancel">Bekor qilish</button>
                <button type="button" class="btn btn-primary" id="kmapConfirm" disabled>Shu joyni tanlash</button>
            </div>
        </div>
    </div>



    @auth
  @unless(auth()->user()->is_admin)
    <div class="profile-modal" id="profileModal" aria-hidden="true">
      <div class="profile-modal__backdrop" data-profile-close></div>
      <section class="profile-card" role="dialog" aria-modal="true" aria-labelledby="profileModalTitle">
        <button class="profile-card__close" type="button" data-profile-close aria-label="Yopish">&times;</button>
        <h2 id="profileModalTitle">Profilni tahrirlash</h2>
        <p class="profile-card__subtitle">Shaxsiy ma’lumotlaringizni yangilang</p>

        <form id="profileForm" autocomplete="off">
          @csrf
          <label class="profile-field">
            <span>Ism</span>
            <input type="text" name="name" value="{{ auth()->user()->name }}" maxlength="255" autocomplete="off" required>
          </label>

          <label class="profile-field">
            <span>Telefon raqami</span>
            <input type="tel" name="phone" value="{{ auth()->user()->phone ?: '+998 ' }}" placeholder="+998 90 123 45 67" maxlength="30" autocomplete="off">
          </label>

          <p class="profile-form-message" id="profileFormMessage" role="status"></p>
          <button class="profile-save-btn" id="profileSaveBtn" type="submit">O‘zgarishlarni saqlash</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="profile-logout-form">
          @csrf
          <button type="submit" class="profile-logout-btn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Hisobdan chiqish</button>
        </form>
      </section>
    </div>
  @endunless
@endauth



<div class="toasts" id="toasts"></div>

<script>
"use strict";
/* Logotip: images/logo.png ga saqlang yoki index.html dagi LOGO_SRC qiymatini shu yerga qo'ying */
const LOGO_SRC = "data:image/png;base64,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";
document.getElementById("logo").src = LOGO_SRC;

const CONFIG = { telegramBot: "kulchauz_bot", theme: "kulcha-theme", cart: "kulcha-cart" };

// Ma'lumotlar Laravel bazasidan keladi. ID larni stringga aylantiramiz,
// chunki kategoriya filtri JavaScript ichida string ID bilan ishlaydi.
let currentLang = "uz";
try { localStorage.removeItem("kulcha-lang"); const sl = sessionStorage.getItem("kulcha-session-lang"); if (sl === "ru" || sl === "en") currentLang = sl; } catch(e) {}
const I18N_CAT = {
  ru: {
    "Bosh sahifa": "Главная", "Mahsulotlar": "Продукция", "Galereya": "Галерея",
    "Biz haqimizda": "О нас", "Aloqa": "Контакты", "Menyu": "Меню",
    "Asosiy": "Главная", "Katalog": "Каталог", "Chegirmalar": "Скидки", "Profil": "Профиль", "Kirish": "Войти",
    "Savat": "Корзина", "Jami:": "Итого:", "Jami": "Итого",
    "Buyurtma berish": "Заказать", "Buyurtmani rasmiylashtirish": "Оформить заказ",
    "Ismingiz": "Ваше имя", "Telefon": "Телефон", "Yetkazib berish": "Доставка", "Olib ketish": "Самовывоз",
    "Yetkazib berish manzili": "Адрес доставки", "Xaritadan joyni belgilash": "Указать на карте",
    "Izoh (ixtiyoriy)": "Комментарий (необязательно)",
            "Hozir": "Сейчас",
            "Oldindan buyurtma": "Предзаказ",
            "Yetkazib berish sanasi": "Дата доставки",
            "Vaqti": "Время",
            "Tortlar va bayram buyurtmalari uchun qulay sana hamda vaqtni belgilang.": "Выберите удобную дату и время для тортов и праздничных заказов.", "Borganda to'lanadi": "Оплата при получении",
    "Qidirish": "Поиск", "Bekor qilish": "Отмена", "Shu joyni tanlash": "Выбрать это место",
    "ta mahsulot": "товаров", "Bu kategoriyada hozircha mahsulot yo'q.": "В этой категории пока нет товаров.",
    "Savat hozircha bo'sh": "Корзина пока пуста", "Katalogdan mahsulot tanlang": "Выберите товар из каталога",
    "Xayrli tong": "Доброе утро",
    "Xayrli kun": "Добрый день",
    "Xayrli kech": "Добрый вечер",
    "Kategoriyalar": "Категории",
    "Bosh ekran": "Главный экран",
    "Hozircha chegirmadagi mahsulotlar yo'q.": "Сейчас нет товаров со скидкой.",
    "ta": "шт",
    "savatga qo'shildi!": "добавлено в корзину!",
    "savatdan o'chirildi.": "удалено из корзины.",
    "Joylashuvga ruxsat berilmadi": "Доступ к геолокации запрещён",
    "Joylashuvni aniqlab bo'lmadi": "Не удалось определить местоположение",
    "QANDOLAT UYI & KAFE · JIZZAX": "КОНДИТЕРСКАЯ И КАФЕ · ДЖИЗАК",
    "0 so'm": "0 сум",
    "Jizzax, Mustaqillik ko‘chasi": "Джизак, улица Мустакиллик",
    "Mo‘ljal: O‘ratepalik, Korzinka yonida": "Ориентир: Уратепалик, рядом с Korzinka",
    "BIZ BILAN BOG‘LANING": "СВЯЖИТЕСЬ С НАМИ",
    "Kulcha · Jizzax": "Kulcha · Джизак",
    "Admin": "Админ",
    "Kuryer": "Курьер",
    "Tahrirlash": "Изменить",
    "Kulcha hisobiga kiring": "Войдите в аккаунт Kulcha",
    "Buyurtmalarni kuzatish, manzillarni saqlash va chegirmalardan foydalanish uchun": "Чтобы отслеживать заказы, сохранять адреса и пользоваться скидками",
    "Buyurtmalar": "Заказы",
    "Tarix va holat": "История и статус",
    "Telegram bot": "Telegram-бот",
    "Sozlamalar va yordam": "Настройки и помощь",
    "Shaxsiy ma’lumotlar": "Личные данные",
    "Admin panelni ochish": "Открыть админ-панель",
    "Ism, telefon va profil rasmi": "Имя, телефон и фото профиля",
    "Hisobga kirish yoki ro‘yxatdan o‘tish": "Войти или зарегистрироваться",
    "Mening manzillarim": "Мои адреса",
    "Saqlangan yetkazib berish manzillari": "Сохранённые адреса доставки",
    "Filiallar, xarita va telefon": "Филиалы, карта и телефон",
    "Ma’lumot": "Информация",
    "Ish vaqti va yetkazib berish shartlari": "Часы работы и условия доставки",
    "Hisobdan chiqish": "Выйти из аккаунта",
    "Mening buyurtmalarim": "Мои заказы",
    "Faol": "Активные",
    "Yakunlangan": "Завершённые",
    "Buyurtmachi:": "Заказчик:",
    "O‘zgartirish": "Изменить",
    "Ismingiz": "Ваше имя",
    "Mana shu joyni to'ldirmadingiz": "Вы не заполнили это поле",
    "Telefon": "Телефон",
    "Yetkazib berish": "Доставка",
    "Olib ketish": "Самовывоз",
    "Yetkazib berish manzili": "Адрес доставки",
    "Turgan joyimni aniqlash": "Определить моё местоположение",
    "📍 Turgan joyimni aniqlash": "📍 Определить моё местоположение",
    "✓ Joylashuv belgilandi (qayta aniqlash)": "✓ Местоположение выбрано (обновить)",
    "Xaritadan joyni belgilash": "Указать на карте",
    "Buyurtma yetkaziladigan joyni xaritadan qidirib, belgilang.": "Найдите и укажите адрес доставки на карте.",
    "Xaritada joylashuvni ko'rish": "Посмотреть на карте",
    "Mana shu joyni to'ldirmadingiz — xaritadan yetkazib berish joyini belgilang": "Заполните это поле — укажите адрес доставки на карте",
    "Izoh (ixtiyoriy)": "Комментарий (необязательно)",
    "Naqd (borganda)": "Наличными (при получении)",
    "Karta (borganda)": "Картой (при получении)",
    "Buyurtma yetkazib berilganda tanlangan usulda to‘lov qilasiz. Oldindan to‘lash shart emas.": "Оплата выбранным способом при получении. Предоплата не требуется.",
    "Buyurtma yetkazib berilganda naqd pul bilan to‘lov qilasiz.": "Оплата наличными при получении заказа.",
    "Jami": "Итого",
    "Buyurtma berish": "Оформить заказ",
    "Buyurtmangiz qabul qilindi!": "Ваш заказ принят!",
    "Buyurtma raqami:": "Номер заказа:",
    "Telegramda kuzatish": "Отслеживать в Telegram",
    "Saytda kuzatish": "Отслеживать на сайте",
    "Katalogga qaytish": "Вернуться в каталог",
    "Yopish": "Закрыть",
    "Yetkazib berish joyini belgilang": "Укажите адрес доставки",
    "Qidirish": "Поиск",
    "Xaritada joyni bosing yoki pinni suring.": "Нажмите на карту или перетащите метку.",
    "Koordinatalar: —": "Координаты: —",
    "Pinni aniq uyingiz oldiga qo'ying.": "Поставьте метку точно у вашего дома.",
    "Bekor qilish": "Отмена",
    "Shu joyni tanlash": "Выбрать это место",
    "Profilni tahrirlash": "Редактировать профиль",
    "Shaxsiy ma’lumotlaringizni yangilang": "Обновите ваши личные данные",
    "Ism": "Имя",
    "Telefon raqami": "Номер телефона",
    "O‘zgarishlarni saqlash": "Сохранить изменения",
    "Saqlangan manzillar buyurtma berishda avtomatik to‘ldiriladi": "Сохранённые адреса заполняются автоматически при заказе",
    "Manzil nomi": "Название адреса",
    "To‘liq manzil": "Полный адрес",
    "Manzilni saqlash": "Сохранить адрес",
    "Kulcha haqida ma’lumot": "Информация о Kulcha",
    "Ish vaqti, filiallar va yetkazib berish shartlari": "Часы работы, филиалы и условия доставки",
    "Har kuni · 08:00 — 00:00": "Ежедневно · 08:00 — 00:00",
    "Filiallar (Jizzax shahri)": "Филиалы (г. Джизак)",
    "1. O‘ratepalik filiali (Mustaqillik ko‘chasi · Mo‘ljal: O‘ratepalik, Korzinka yonida)": "1. Филиал Уратепалик (ул. Мустакиллик · ориентир: рядом с Korzinka)",
    "2. Orom bozor filiali": "2. Филиал рынок Ором",
    "Yetkazib berish shartlari": "Условия доставки",
    "Minimal buyurtma:": "Минимальный заказ:",
    "dan yuqori buyurtmalarga bepul": "и выше — доставка бесплатно",
    "Bog‘lanish": "Связаться",
    "Ism familiya": "Имя и фамилия",
    "Xaritadan joyni tanlang, keyin uy/xonadonni qo'shing": "Выберите точку на карте, затем укажите дом/квартиру",
    "Qo'shimcha izoh": "Дополнительный комментарий",
    "Ko'cha, mo'ljal yoki joy nomi...": "Улица, ориентир или название места...",
    "Masalan: Uy yoki Ishxona": "Например: Дом или Работа",
    "Masalan: Jizzax, Mustaqillik ko‘chasi, 12-uy": "Например: Джизак, ул. Мустакиллик, дом 12",
    "Hozircha kategoriyalar yo'q.": "Категорий пока нет.",
    "Avval admin paneldan kategoriya yarating.": "Сначала создайте категорию в админ-панели.",
    "Buyurtma berish uchun avval ro‘yxatdan o‘ting": "Сначала зарегистрируйтесь для оформления заказа",
    "Manzil avtomatik aniqlanmadi. Iltimos, qo'lda kiriting": "Адрес не определён автоматически. Введите вручную",
    "Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi": "Ваш браузер не поддерживает геолокацию",
    "GPS faqat HTTPS orqali ishlaydi": "GPS работает только через HTTPS",
    "Joylashuvingiz olindi": "Местоположение определено",
    "Hech narsa topilmadi. Boshqacha yozib ko'ring yoki xaritadan belgilang.": "Ничего не найдено. Попробуйте другой запрос или выберите на карте.",
    "Joy tanlandi": "Место выбрано",
    "Xarita hali yuklanmoqda. Biroz kuting.": "Карта ещё загружается. Подождите немного.",
    "Ismingizni kiriting": "Введите ваше имя",
    "Telefon raqamini kiriting": "Введите номер телефона",
    "Manzilni kiriting": "Введите адрес",
    "Avval 'Turgan joyimni aniqlash' tugmasini bosing yoki xaritadan joy tanlang": "Сначала нажмите «Определить местоположение» или выберите на карте",
    "Manzil aniqlanmoqda, bir soniya kuting": "Определяем адрес, подождите секунду",
    "Savatingiz bo'sh": "Ваша корзина пуста",
    "Savatchadagi mahsulotlar topilmadi": "Товары в корзине не найдены",
    "Buyurtma yuborilmadi": "Заказ не отправлен",
    "Internet yoki server bilan bog'liq xatolik": "Ошибка интернета или сервера",
    "Bepul": "Бесплатно",
    "Savatda hozircha hech narsa yo'q": "В корзине пока ничего нет",
    "Katalogdan sevimli mahsulotingizni tanlang — tandirdan yangi uzilgan kulchalar sizni kutmoqda.": "Выберите любимые товары из каталога — свежая выпечка из тандыра ждёт вас.",
    "Katalogga o'tish": "Перейти в каталог",
    "O'zgarishlarni saqlash": "Сохранить изменения", "Accountdan chiqish": "Выйти из аккаунта",
    "Profilni tahrirlash": "Редактировать профиль", "Shaxsiy ma’lumotlaringizni yangilang": "Обновите личные данные",
    "Ichimliklar": "Напитки", "Kruassanlar": "Круассаны", "Pechenyeler": "Печенье", "Tortlar": "Торты", "Batafsil": "Подробнее"
  },
  en: {
    "Bosh sahifa": "Home", "Mahsulotlar": "Products", "Galereya": "Gallery",
    "Biz haqimizda": "About us", "Aloqa": "Contact", "Menyu": "Menu",
    "Asosiy": "Home", "Katalog": "Catalog", "Chegirmalar": "Discounts", "Profil": "Profile", "Kirish": "Log in",
    "Savat": "Cart", "Jami:": "Total:", "Jami": "Total",
    "Buyurtma berish": "Place order", "Buyurtmani rasmiylashtirish": "Checkout",
    "Ismingiz": "Your name", "Telefon": "Phone", "Yetkazib berish": "Delivery", "Olib ketish": "Pickup",
    "Yetkazib berish manzili": "Delivery address", "Xaritadan joyni belgilash": "Pick on map",
    "Izoh (ixtiyoriy)": "Note (optional)",
            "Hozir": "Now",
            "Oldindan buyurtma": "Pre-order",
            "Yetkazib berish sanasi": "Delivery date",
            "Vaqti": "Time",
            "Tortlar va bayram buyurtmalari uchun qulay sana hamda vaqtni belgilang.": "Choose a convenient date and time for cakes and celebration orders.", "Borganda to'lanadi": "Pay on delivery",
    "Qidirish": "Search", "Bekor qilish": "Cancel", "Shu joyni tanlash": "Select this location",
    "ta mahsulot": "items", "Bu kategoriyada hozircha mahsulot yo'q.": "No products in this category yet.",
    "Savat hozircha bo'sh": "Your cart is empty", "Katalogdan mahsulot tanlang": "Choose a product from catalog",
    "Xayrli tong": "Good morning",
    "Xayrli kun": "Good afternoon",
    "Xayrli kech": "Good evening",
    "Kategoriyalar": "Categories",
    "Bosh ekran": "Home",
    "Hozircha chegirmadagi mahsulotlar yo'q.": "No discounted products right now.",
    "ta": "items",
    "savatga qo'shildi!": "added to cart!",
    "savatdan o'chirildi.": "removed from cart.",
    "Joylashuvga ruxsat berilmadi": "Location permission denied",
    "Joylashuvni aniqlab bo'lmadi": "Could not determine location",
    "QANDOLAT UYI & KAFE · JIZZAX": "PATISSERIE & CAFE · JIZZAX",
    "0 so'm": "0 UZS",
    "Jizzax, Mustaqillik ko‘chasi": "Jizzax, Mustaqillik Street",
    "Mo‘ljal: O‘ratepalik, Korzinka yonida": "Landmark: O'ratepalik, near Korzinka",
    "BIZ BILAN BOG‘LANING": "CONTACT US",
    "Kulcha · Jizzax": "Kulcha · Jizzax",
    "Admin": "Admin",
    "Kuryer": "Courier",
    "Tahrirlash": "Edit",
    "Kulcha hisobiga kiring": "Sign in to Kulcha",
    "Buyurtmalarni kuzatish, manzillarni saqlash va chegirmalardan foydalanish uchun": "To track orders, save addresses and enjoy discounts",
    "Buyurtmalar": "Orders",
    "Tarix va holat": "History & status",
    "Telegram bot": "Telegram bot",
    "Sozlamalar va yordam": "Settings & help",
    "Shaxsiy ma’lumotlar": "Personal details",
    "Admin panelni ochish": "Open admin panel",
    "Ism, telefon va profil rasmi": "Name, phone & profile photo",
    "Hisobga kirish yoki ro‘yxatdan o‘tish": "Sign in or create an account",
    "Mening manzillarim": "My addresses",
    "Saqlangan yetkazib berish manzillari": "Saved delivery addresses",
    "Filiallar, xarita va telefon": "Branches, map & phone",
    "Ma’lumot": "Information",
    "Ish vaqti va yetkazib berish shartlari": "Opening hours & delivery terms",
    "Hisobdan chiqish": "Sign out",
    "Mening buyurtmalarim": "My orders",
    "Faol": "Active",
    "Yakunlangan": "Completed",
    "Buyurtmachi:": "Customer:",
    "O‘zgartirish": "Change",
    "Ismingiz": "Your name",
    "Mana shu joyni to'ldirmadingiz": "Please fill in this field",
    "Telefon": "Phone",
    "Yetkazib berish": "Delivery",
    "Olib ketish": "Pickup",
    "Yetkazib berish manzili": "Delivery address",
    "Turgan joyimni aniqlash": "Detect my location",
    "📍 Turgan joyimni aniqlash": "📍 Detect my location",
    "✓ Joylashuv belgilandi (qayta aniqlash)": "✓ Location set (update)",
    "Xaritadan joyni belgilash": "Pin on map",
    "Buyurtma yetkaziladigan joyni xaritadan qidirib, belgilang.": "Search and pin your delivery location on the map.",
    "Xaritada joylashuvni ko'rish": "View location on map",
    "Mana shu joyni to'ldirmadingiz — xaritadan yetkazib berish joyini belgilang": "Please pin your delivery location on the map",
    "Izoh (ixtiyoriy)": "Note (optional)",
    "Naqd (borganda)": "Cash (on delivery)",
    "Karta (borganda)": "Card (on delivery)",
    "Buyurtma yetkazib berilganda tanlangan usulda to‘lov qilasiz. Oldindan to‘lash shart emas.": "Pay with your chosen method upon delivery. No prepayment required.",
    "Buyurtma yetkazib berilganda naqd pul bilan to‘lov qilasiz.": "You will pay in cash upon delivery.",
    "Jami": "Total",
    "Buyurtma berish": "Place order",
    "Buyurtmangiz qabul qilindi!": "Your order has been received!",
    "Buyurtma raqami:": "Order number:",
    "Telegramda kuzatish": "Track in Telegram",
    "Saytda kuzatish": "Track on website",
    "Katalogga qaytish": "Back to catalog",
    "Yopish": "Close",
    "Yetkazib berish joyini belgilang": "Select delivery location",
    "Qidirish": "Search",
    "Xaritada joyni bosing yoki pinni suring.": "Tap the map or drag the pin.",
    "Koordinatalar: —": "Coordinates: —",
    "Pinni aniq uyingiz oldiga qo'ying.": "Place the pin right in front of your building.",
    "Bekor qilish": "Cancel",
    "Shu joyni tanlash": "Select this spot",
    "Profilni tahrirlash": "Edit profile",
    "Shaxsiy ma’lumotlaringizni yangilang": "Update your personal details",
    "Ism": "Name",
    "Telefon raqami": "Phone number",
    "O‘zgarishlarni saqlash": "Save changes",
    "Saqlangan manzillar buyurtma berishda avtomatik to‘ldiriladi": "Saved addresses auto-fill during checkout",
    "Manzil nomi": "Address label",
    "To‘liq manzil": "Full address",
    "Manzilni saqlash": "Save address",
    "Kulcha haqida ma’lumot": "About Kulcha",
    "Ish vaqti, filiallar va yetkazib berish shartlari": "Hours, branches & delivery terms",
    "Har kuni · 08:00 — 00:00": "Every day · 08:00 — 00:00",
    "Filiallar (Jizzax shahri)": "Branches (Jizzax)",
    "1. O‘ratepalik filiali (Mustaqillik ko‘chasi · Mo‘ljal: O‘ratepalik, Korzinka yonida)": "1. O'ratepalik Branch (Mustaqillik St. · near Korzinka)",
    "2. Orom bozor filiali": "2. Orom Bazaar Branch",
    "Yetkazib berish shartlari": "Delivery terms",
    "Minimal buyurtma:": "Minimum order:",
    "dan yuqori buyurtmalarga bepul": "and above — free delivery",
    "Bog‘lanish": "Contact us",
    "Ism familiya": "Full name",
    "Xaritadan joyni tanlang, keyin uy/xonadonni qo'shing": "Pick a spot on the map, then add house/apartment",
    "Qo'shimcha izoh": "Additional note",
    "Ko'cha, mo'ljal yoki joy nomi...": "Street, landmark or place name...",
    "Masalan: Uy yoki Ishxona": "e.g. Home or Office",
    "Masalan: Jizzax, Mustaqillik ko‘chasi, 12-uy": "e.g. Jizzax, Mustaqillik St., 12",
    "Hozircha kategoriyalar yo'q.": "No categories yet.",
    "Avval admin paneldan kategoriya yarating.": "Create a category in the admin panel first.",
    "Buyurtma berish uchun avval ro‘yxatdan o‘ting": "Please sign up first to place an order",
    "Manzil avtomatik aniqlanmadi. Iltimos, qo'lda kiriting": "Could not detect address automatically. Please enter manually",
    "Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi": "Your browser does not support geolocation",
    "GPS faqat HTTPS orqali ishlaydi": "GPS only works over HTTPS",
    "Joylashuvingiz olindi": "Location detected",
    "Hech narsa topilmadi. Boshqacha yozib ko'ring yoki xaritadan belgilang.": "Nothing found. Try another search or pin on the map.",
    "Joy tanlandi": "Location selected",
    "Xarita hali yuklanmoqda. Biroz kuting.": "Map is still loading. Please wait.",
    "Ismingizni kiriting": "Enter your name",
    "Telefon raqamini kiriting": "Enter your phone number",
    "Manzilni kiriting": "Enter your address",
    "Avval 'Turgan joyimni aniqlash' tugmasini bosing yoki xaritadan joy tanlang": "First tap Detect location or pick a spot on the map",
    "Manzil aniqlanmoqda, bir soniya kuting": "Detecting address, please wait",
    "Savatingiz bo'sh": "Your cart is empty",
    "Savatchadagi mahsulotlar topilmadi": "Cart items not found",
    "Buyurtma yuborilmadi": "Order could not be sent",
    "Internet yoki server bilan bog'liq xatolik": "Internet or server error",
    "Bepul": "Free",
    "Savatda hozircha hech narsa yo'q": "Your cart is empty",
    "Katalogdan sevimli mahsulotingizni tanlang — tandirdan yangi uzilgan kulchalar sizni kutmoqda.": "Choose your favorite items from the catalog — fresh tandoor-baked kulcha awaits.",
    "Katalogga o'tish": "Go to catalog",
    "O'zgarishlarni saqlash": "Save changes", "Accountdan chiqish": "Log out",
    "Profilni tahrirlash": "Edit profile", "Shaxsiy ma’lumotlaringizni yangilang": "Update your personal details",
    "Ichimliklar": "Drinks", "Kruassanlar": "Croissants", "Pechenyeler": "Cookies", "Tortlar": "Cakes", "Batafsil": "Details"
  }
};
function tr(str) {
  const d = I18N_CAT[currentLang];
  return (d && d[str]) || str;
}
function locField(obj, field) {
  if (!obj) return "";
  const base = obj[field] || "";
  if (currentLang === "ru") return (obj[field + "_ru"] && obj[field + "_ru"] !== base) ? obj[field + "_ru"] : tr(base);
  if (currentLang === "en") return (obj[field + "_en"] && obj[field + "_en"] !== base) ? obj[field + "_en"] : tr(base);
  return base;
}
const _rawCats = @js($categories ?? []);
const CATEGORIES = (Array.isArray(_rawCats) ? _rawCats : Object.values(_rawCats || {})).map(c => ({
  ...c,
  id: String(c.id),
  name: String(c.name ?? ""),
  image: String(c.image ?? "")
}));

const _rawProds = @js($products ?? []);
const PRODUCTS = (Array.isArray(_rawProds) ? _rawProds : Object.values(_rawProds || {})).map(p => ({
  ...p,
  id: Number(p.id),
  cat: String(p.cat ?? p.category_id ?? ""),
  name: String(p.name ?? ""),
  description: String(p.description ?? ""),
  price: Number(p.price ?? 0),
  image: String(p.image ?? ""),
  label: String(p.label ?? ""),
  promoPrice: Number(p.promo_price ?? p.promoPrice ?? p.discount_price ?? p.sale_price ?? 0)
}));
function tashkentMinutes() {
  const now = new Date();
  return (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
}
function isPromoWindow() {
  const m = tashkentMinutes();
  return m >= 18 * 60 && m < 24 * 60;
}
// Chegirma faqat 18:00 — 00:00 (Toshkent vaqti) oralig'ida amal qiladi
const isPromoProduct = p => p.promoPrice > 0 && p.promoPrice < p.price;
const hasSale = p => isPromoWindow() && isPromoProduct(p);
const priceOf = p => hasSale(p) ? p.promoPrice : p.price;
const salePct = p => Math.max(1, Math.round((1 - p.promoPrice / p.price) * 100));
let _lastPromoWin = isPromoWindow();
setInterval(() => {
  const cur = isPromoWindow();
  if (cur !== _lastPromoWin) {
    _lastPromoWin = cur;
    if (typeof renderProducts === "function") renderProducts();
    if (typeof renderCart === "function") renderCart();
    if (typeof renderOrderSummary === "function") renderOrderSummary();
  }
}, 10000);

const $ = (s, p = document) => p.querySelector(s);
const $$ = (s, p = document) => [...p.querySelectorAll(s)];
const fmt = n => new Intl.NumberFormat("uz-UZ").format(n) + (currentLang === "ru" ? " сум" : currentLang === "en" ? " UZS" : " so'm");
const sGet = k => { try { return localStorage.getItem(k); } catch (e) { return null; } };
const sSet = (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} };

let _toastTimer = null;
function toast(msg) {
  const box = $("#toasts");
  if (!box) return;
  clearTimeout(_toastTimer);
  box.innerHTML = "";
  const el = document.createElement("div");
  el.className = "toast";
  el.textContent = tr(msg);
  box.appendChild(el);
  _toastTimer = setTimeout(() => {
    el.classList.add("out");
    setTimeout(() => { if (el.parentNode) el.remove(); }, 200);
  }, 1700);
}
function imgFallback(img) { img.style.display = "none"; img.parentElement.classList.add("image-missing"); }

/* THEME */
document.documentElement.dataset.theme = "light";

/* GLASS HEADER */
const navbar = document.querySelector(".navbar");
const onScroll = () => navbar.classList.toggle("is-scrolled", window.scrollY > 12);
addEventListener("scroll", onScroll, { passive: true }); onScroll();

/* CATEGORIES & SAMI VISUAL MENU */
const hasHashCat = CATEGORIES.some(c => "#" + c.id === location.hash);
let activeCat = CATEGORIES.length
  ? (hasHashCat ? location.hash.slice(1) : CATEGORIES[0].id)
  : "";
const INITIAL_MODE = @json($initialMode ?? "");
let menuMode = (INITIAL_MODE === "promo" || location.pathname === "/chegirmalar") ? "promo" : (hasHashCat ? "products" : "categories");
const qtys = {};

function updateSamiHero() {
  const hr = new Date().getHours();
  const baseGreeting = hr >= 5 && hr < 12 ? "Xayrli tong" : (hr >= 12 && hr < 18 ? "Xayrli kun" : "Xayrli kech");
  const gEl = $("#samiGreeting");
  if (gEl) gEl.textContent = tr(baseGreeting);
  const bLbl = $("#backToCatsLabel");
  if (bLbl) bLbl.textContent = tr("Bosh ekran");
  $$("[data-lang-pill]").forEach(btn => {
    btn.classList.toggle("active", btn.dataset.langPill === currentLang);
  });
}

function getCatPhoto(c) {
  if (c && c.image) return c.image;
  const firstProd = PRODUCTS.find(p => p.cat === c.id && p.image);
  return firstProd ? firstProd.image : "/assets/images/galery1.jpg";
}

function syncPromoNavActive(isPromo) {
  $$("[data-nav-promo]").forEach(el => el.classList.toggle("active", !!isPromo));
  $$("[data-nav-catalog]").forEach(el => el.classList.toggle("active", !isPromo));
}

function setMenuMode(mode, catId) {
  menuMode = mode;
  if (catId) activeCat = catId;
  const showcase = $("#catShowcase");
  const prodWrap = $("#catProductsWrap");
  const heroHome = $("#samiHeroHome");
  const heroBack = $("#samiHeroBack");
  syncPromoNavActive(mode === "promo");
  if (mode === "products" || mode === "promo") {
    if (showcase) showcase.hidden = true;
    if (prodWrap) {
      prodWrap.hidden = false;
      prodWrap.style.animation = "none";
      void prodWrap.offsetWidth;
      prodWrap.style.animation = "";
    }
    if (heroHome) heroHome.hidden = true;
    if (heroBack) heroBack.hidden = false;
    if (mode === "promo" && history.replaceState) {
      history.replaceState(null, "", "/chegirmalar");
    }
    updateSamiHero();
    renderProducts(false);
    window.scrollTo({ top: 0, behavior: "smooth" });
  } else {
    if (showcase) showcase.hidden = false;
    if (prodWrap) prodWrap.hidden = true;
    if (heroHome) heroHome.hidden = false;
    if (heroBack) heroBack.hidden = true;
    if (history.replaceState) history.replaceState(null, "", "/mahsulotlar");
    renderSamiShowcase(true);
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
}

function renderSamiShowcase(forceRebuild = false) {
  const grid = $("#samiCatGrid");
  if (!grid) return;
  updateSamiHero();
  if (!CATEGORIES.length) {
    grid.innerHTML = `<p style="color:var(--muted)">${tr("Hozircha kategoriyalar yo'q.")}</p>`;
    return;
  }
  const existing = $$("#samiCatGrid [data-sami-cat]");
  if (!forceRebuild && existing.length === CATEGORIES.length) {
    existing.forEach((card, idx) => {
      const c = CATEGORIES[idx];
      if (!c) return;
      const n = PRODUCTS.filter(p => p.cat === c.id).length;
      const nameEl = card.querySelector(".sami-cat-name");
      const badgeEl = card.querySelector(".sami-cat-badge");
      const imgEl = card.querySelector("img");
      const locName = locField(c, "name");
      if (nameEl) nameEl.textContent = locName;
      if (badgeEl) badgeEl.textContent = `${n} ${tr("ta")}`;
      if (imgEl) imgEl.alt = locName;
    });
    return;
  }
  grid.innerHTML = CATEGORIES.map((c, idx) => {
    const n = PRODUCTS.filter(p => p.cat === c.id).length;
    const img = getCatPhoto(c);
    return `<button type="button" class="sami-cat-card" data-sami-cat="${c.id}" style="animation-delay:${Math.min(idx, 12) * 65}ms">
      <img src="${img}" alt="${locField(c, "name")}" loading="${idx < 4 ? "eager" : "lazy"}" fetchpriority="${idx < 4 ? "high" : "auto"}" decoding="async" onload="this.classList.add('is-loaded')">
      <span class="sami-cat-label"><span class="sami-cat-name">${locField(c, "name")}</span></span>
      <span class="sami-cat-badge">${n} ${tr("ta")}</span>
    </button>`;
  }).join("");
  $$("#samiCatGrid img").forEach(img => {
    if (img.complete && img.naturalWidth > 0) img.classList.add("is-loaded");
    img.addEventListener("error", () => img.classList.add("is-loaded"), { once: true });
  });
}

document.addEventListener("click", e => {
  const card = e.target.closest("[data-sami-cat]");
  if (card) {
    const cid = card.dataset.samiCat;
    if (history.replaceState) history.replaceState(null, "", "#" + cid);
    setMenuMode("products", cid);
    return;
  }
  const lp = e.target.closest("[data-lang-pill]");
  if (lp) {
    const lang = lp.dataset.langPill;
    if (typeof window.setLang === "function") window.setLang(lang, true);
    return;
  }
  if (e.target.closest("#backToCatsBtn")) {
    setMenuMode("categories");
    return;
  }
  if (e.target.closest("[data-nav-promo]")) {
    e.preventDefault();
    setMenuMode("promo");
    return;
  }
  if (e.target.closest("[data-nav-catalog]")) {
    e.preventDefault();
    setMenuMode("categories");
    return;
  }
});

if (window.matchMedia("(hover: hover)").matches) {
  document.addEventListener("pointermove", e => {
    const card = e.target.closest(".sami-cat-card");
    if (!card) return;
    const r = card.getBoundingClientRect();
    card.style.setProperty("--gx", (((e.clientX - r.left) / Math.max(1, r.width)) * 100).toFixed(1) + "%");
    card.style.setProperty("--gy", (((e.clientY - r.top) / Math.max(1, r.height)) * 100).toFixed(1) + "%");
  }, { passive: true });
}

function renderCats() {
  updateSamiHero();
  if (menuMode === "categories") renderSamiShowcase();
  if (!$("#catList")) return;
  if (!CATEGORIES.length) {
    $("#catList").innerHTML = `<li style="padding:12px;color:var(--muted)">Hozircha kategoriyalar yo'q.</li>`;
    return;
  }
  const existing = $$("#catList [data-cat]");
  if (existing.length === CATEGORIES.length) {
    existing.forEach((btn, idx) => {
      const c = CATEGORIES[idx];
      const on = c && c.id === activeCat;
      btn.classList.toggle("active", on);
      btn.setAttribute("aria-pressed", on ? "true" : "false");
      const labelEl = btn.querySelector(".cat-label");
      if (labelEl && c) labelEl.textContent = locField(c, "name");
    });
    return;
  }
  $("#catList").innerHTML = CATEGORIES.map((c, idx) => {
    const n = PRODUCTS.filter(p => p.cat === c.id).length;
    return `<li><button class="cat-btn${c.id === activeCat ? " active" : ""}" data-cat="${c.id}" aria-pressed="${c.id === activeCat}" style="animation-delay:${Math.min(idx, 10) * 60}ms">
      <span class="ic"><img src="${c.image}" alt="" loading="lazy"></span><span class="cat-label">${locField(c, "name")}</span><span class="n">${n}</span></button></li>`;
  }).join("");
}

function renderProducts(inPlaceOnly = false) {
  const isPromoMode = menuMode === "promo";
  const cat = isPromoMode ? null : CATEGORIES.find(c => c.id === activeCat);
  if (!isPromoMode && !cat) {
    $("#catName").textContent = tr("Mahsulotlar");
    $("#catCount").textContent = PRODUCTS.length + " " + tr("ta mahsulot");
    $("#grid").innerHTML = `<p style="color:var(--muted)">${tr("Avval admin paneldan kategoriya yarating.")}</p>`;
    return;
  }
  const items = isPromoMode ? PRODUCTS.filter(p => isPromoProduct(p)) : PRODUCTS.filter(p => p.cat === activeCat);
  const isCake = !isPromoMode && String(cat.name || "").toLowerCase().includes("tort");
  $("#catName").textContent = isPromoMode ? tr("Chegirmalar") : locField(cat, "name");
  $("#catCount").textContent = items.length + " " + tr("ta mahsulot");
  const existingCards = $$("#grid .card");
  if (inPlaceOnly && existingCards.length === items.length && items.length > 0) {
    existingCards.forEach((card, i) => {
      const p = items[i];
      if (!p) return;
      const h3 = card.querySelector("h3");
      const desc = card.querySelector(".card-body > p");
      const priceEl = card.querySelector(".price");
      const detailEl = card.querySelector(".btn-detail");
      if (h3) h3.textContent = locField(p, "name");
      if (desc) desc.textContent = locField(p, "description");
      const showSale = isPromoMode ? isPromoProduct(p) : hasSale(p);
      if (priceEl) priceEl.innerHTML = showSale ? `<s class="old-price">${fmt(p.price)}</s> ${fmt(p.promoPrice)}` : fmt(p.price);
      if (detailEl) detailEl.textContent = tr("Batafsil");
    });
    return;
  }
  $("#grid").innerHTML = items.length ? items.map((p, i) => `
    <article class="card${isCake ? " is-cake" : ""}" style="animation-delay:${Math.min(i, 12) * 70}ms">
      <div class="card-img">
        <img src="${p.image}" alt="${p.name}" loading="${i < 4 ? "eager" : "lazy"}" fetchpriority="${i < 4 ? "high" : "auto"}" decoding="async" onload="this.classList.add('is-loaded');this.parentElement&&this.parentElement.classList.add('img-ready')">
        ${p.label ? `<span class="label">${p.label}</span>` : ""}
        ${(isPromoMode ? isPromoProduct(p) : hasSale(p)) ? `<span class="sale-flag">−${salePct(p)}%</span>` : ""}
      </div>
      <div class="card-body">
        <h3>${locField(p, "name")}</h3>
        ${isCake ? "" : `<p>${locField(p, "description")}</p>`}
        <div class="price">${(isPromoMode ? isPromoProduct(p) : hasSale(p)) ? `<s class="old-price">${fmt(p.price)}</s> ${fmt(p.promoPrice)}` : fmt(p.price)}</div>
        <div class="card-foot">
          <div class="qty">
            <button type="button" data-act="dec" data-id="${p.id}" aria-label="Kamaytirish">−</button>
            <span>${qtys[p.id] || 1}</span>
            <button type="button" data-act="inc" data-id="${p.id}" aria-label="Ko'paytirish">+</button>
          </div>
          <button class="add" type="button" data-act="add" data-id="${p.id}" aria-label="${p.name} savatga qo'shish">+</button>
        </div>
        ${isCake ? `<a class="btn-detail" href="/mahsulotlar/${p.id}" style="margin-top:8px">${tr("Batafsil")}</a>` : ""}
      </div>
    </article>`).join("") : `<p style="color:var(--muted)">${isPromoMode ? tr("Hozircha chegirmadagi mahsulotlar yo'q.") : tr("Bu kategoriyada hozircha mahsulot yo'q.")}</p>`;
  document.querySelectorAll("#grid img").forEach(img => {
    if (img.complete && img.naturalWidth > 0) { img.classList.add("is-loaded"); img.parentElement && img.parentElement.classList.add("img-ready"); }
    img.addEventListener("error", () => { img.classList.add("is-loaded"); img.parentElement && img.parentElement.classList.add("img-ready"); imgFallback(img); }, { once: true });
  });
}

let catSwitchTimer = null;
if ($("#catList")) $("#catList").addEventListener("click", e => {
  const b = e.target.closest("[data-cat]");
  if (!b || b.dataset.cat === activeCat) return;
  activeCat = b.dataset.cat;
  history.replaceState(null, "", "#" + activeCat);
  renderCats();
  const gridEl = $("#grid"), titleEl = $(".cat-title");
  if (gridEl) gridEl.classList.add("is-switching");
  if (titleEl) titleEl.classList.add("is-switching");
  clearTimeout(catSwitchTimer);
  catSwitchTimer = setTimeout(() => {
    renderProducts();
    requestAnimationFrame(() => {
      if (gridEl) gridEl.classList.remove("is-switching");
      if (titleEl) titleEl.classList.remove("is-switching");
    });
  }, 240);
});

$("#grid").addEventListener("click", e => {
  const b = e.target.closest("[data-act]");
  if (!b) return;
  const id = Number(b.dataset.id), cur = qtys[id] || 1;
  if (b.dataset.act === "inc") { qtys[id] = Math.min(cur + 1, 99); updateQty(b, id); }
  if (b.dataset.act === "dec") { qtys[id] = Math.max(cur - 1, 1); updateQty(b, id); }
  if (b.dataset.act === "add") addToCart(id, cur);
});
function updateQty(btn, id) { btn.closest(".qty").querySelector("span").textContent = qtys[id]; }

/* CART (index.html bilan bir xil "kulcha-cart" kaliti) */
let cart = [];
try {
  const s = JSON.parse(sGet(CONFIG.cart) || "[]");
  if (Array.isArray(s)) {
    const byId = new Map();
    s.forEach(i => {
      const rawId = Number(i && i.id);
      const id = rawId >= 100000 ? rawId - 100000 : rawId;
      const qty = Number(i && i.quantity);
      if (!PRODUCTS.some(p => p.id === id) || !Number.isInteger(qty) || qty <= 0) return;
      byId.set(id, Math.min((byId.get(id) || 0) + qty, 99));
    });
    cart = Array.from(byId.entries()).map(([id, quantity]) => ({ id, quantity }));
    sSet(CONFIG.cart, JSON.stringify(cart));
  }
} catch (e) { cart = []; }

const panel = $("#cartPanel"), overlay = $("#overlay"), cartBtn = $("#cartBtn");
function openCart() {
  panel.classList.add("open"); overlay.classList.add("open");
  panel.setAttribute("aria-hidden", "false"); cartBtn.setAttribute("aria-expanded", "true");
  document.body.style.overflow = "hidden"; $("#cartClose").focus();
}
function closeCart() {
  panel.classList.remove("open"); overlay.classList.remove("open");
  panel.setAttribute("aria-hidden", "true"); cartBtn.setAttribute("aria-expanded", "false");
  document.body.style.overflow = ""; cartBtn.focus();
}
cartBtn.addEventListener("click", openCart);
$("#cartClose").addEventListener("click", closeCart);
overlay.addEventListener("click", closeCart);
document.addEventListener("keydown", e => { if (e.key === "Escape" && panel.classList.contains("open")) closeCart(); });

const save = () => sSet(CONFIG.cart, JSON.stringify(cart));
const find = id => PRODUCTS.find(p => p.id === id);

function addToCart(id, q = 1) {
  const p = find(id); if (!p) return;
  const ex = cart.find(i => i.id === id);
  if (ex) ex.quantity = Math.min(ex.quantity + q, 99); else cart.push({ id, quantity: Math.min(q, 99) });
  save(); renderCart(); toast(`${locField(p, "name")} — ${tr("savatga qo'shildi!")}`);
}
function changeQty(id, d) {
  const it = cart.find(i => i.id === id); if (!it) return;
  it.quantity += d;
  if (it.quantity <= 0) return removeItem(id);
  it.quantity = Math.min(it.quantity, 99); save(); renderCart();
}
function removeItem(id) {
  const p = find(id);
  cart = cart.filter(i => i.id !== id); save(); renderCart();
  if (p) toast(`${locField(p, "name")} — ${tr("savatdan o'chirildi.")}`);
}

function renderCart() {
  const count = cart.reduce((s, i) => s + i.quantity, 0);
  const total = cart.reduce((s, i) => { const p = find(i.id); return s + (p ? priceOf(p) * i.quantity : 0); }, 0);
  $("#navCartCount").textContent = count;
  $("#navCartCount").hidden = count === 0;
  $("#cartTotal").textContent = fmt(total);
  $("#checkoutBtn").disabled = !cart.length;
  if (!cart.length) {
    $("#cartItems").innerHTML = `<div class="cart-empty"><div class="e">🛒</div><p>${tr("Savat hozircha bo'sh")}</p><p style="font-size:.85rem;margin-top:8px">${tr("Katalogdan mahsulot tanlang")}</p></div>`;
    return;
  }
  cart = cart.filter(i => find(i.id));
  save();
  if (!cart.length) {
    $("#cartItems").innerHTML = `<div class="cart-empty"><div class="e">🛒</div><p>${tr("Savat hozircha bo'sh")}</p></div>`;
    $("#navCartCount").textContent = "0";
    $("#navCartCount").hidden = true;
    $("#cartTotal").textContent = fmt(0);
    $("#checkoutBtn").disabled = true;
    return;
  }
  $("#cartItems").innerHTML = cart.map(i => {
    const p = find(i.id);
    return `<div class="cart-item">
      <div class="cart-item-img"><img src="${p.image}" alt="${p.name}" onerror="this.style.display='none'"></div>
      <div class="cart-item-info"><h4>${p.name}</h4><div class="cart-item-price">${fmt(priceOf(p))}</div></div>
      <div class="cart-item-qty">
        <button type="button" data-c="dec" data-id="${i.id}" aria-label="Kamaytirish">−</button>
        <span>${i.quantity}</span>
        <button type="button" data-c="inc" data-id="${i.id}" aria-label="Ko'paytirish">+</button>
      </div>
      <button type="button" class="cart-item-remove" data-c="rm" data-id="${i.id}" aria-label="${p.name} ni o'chirish">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
      </button></div>`;
  }).join("");
}
$("#cartItems").addEventListener("click", e => {
  const b = e.target.closest("[data-c]"); if (!b) return;
  const id = Number(b.dataset.id);
  if (b.dataset.c === "rm") removeItem(id);
  if (b.dataset.c === "inc") changeQty(id, 1);
  if (b.dataset.c === "dec") changeQty(id, -1);
});

/* KATALOGNI DARHOL CHIZISH (hech qanday pastki blok uni to'xtata olmasligi uchun) */
try { renderCats(); if (menuMode !== "categories") renderProducts(); renderCart(); setMenuMode(menuMode, activeCat); } catch (e) { console.error(e); }

    /* 10. BUYURTMA (saytdan) */
    const PROMO = { minOrder: {{ (int) ($siteSettings['min_order_amount'] ?? 30000) }}, deliveryFee: {{ (int) ($siteSettings['delivery_fee'] ?? 0) }}, freeDeliveryFrom: {{ (int) ($siteSettings['free_delivery_from'] ?? 200000) }} };
    const orderModal = $("#orderModal");
    const orderFormView = $("#orderFormView");
    const orderDoneView = $("#orderDoneView");
    const ofName = $("#ofName");
    const ofPhone = $("#ofPhone");
    const ofAddr = $("#ofAddr");
    const ofNote = $("#ofNote");
    const ofGetLocation = $("#ofGetLocation");
    const ofLocationStatus = $("#ofLocationStatus");
    const ofMapLink = $("#ofMapLink");
    let orderLatitude = null;
    let orderLongitude = null;
    const ofSummary = $("#ofSummary");
    const ofTotal = $("#ofTotal");
    let deliveryMode = "delivery";
    let payMode = "cash";
    $$("#ofPayRow [data-pay]").forEach(btn => {
        btn.addEventListener("click", () => {
            payMode = btn.dataset.pay || "cash";
            $$("#ofPayRow [data-pay]").forEach(b => b.classList.toggle("active", b === btn));
            const noteEl = $("#ofPayNote");
            if (noteEl) {
                noteEl.textContent = payMode === "click"
                    ? "Kuryer yetkazib berganda Click orqali o‘tkazma qilasiz."
                    : payMode === "card"
                        ? "Kuryer yetkazib berganda karta orqali to‘lov qilasiz."
                        : "Buyurtma yetkazib berilganda naqd pul bilan to‘lov qilasiz.";
            }
        });
    });

    function cartSubtotal() {
        return cart.reduce((sum, i) => {
            const p = find(i.id);
            return sum + (p ? priceOf(p) * i.quantity : 0);
        }, 0);
    }
    function deliveryCost(sub) {
        if (deliveryMode === "pickup")
            return 0;
        return sub >= PROMO.freeDeliveryFrom ? 0 : PROMO.deliveryFee;
    }
    function renderOrderSummary() {
        const sub = cartSubtotal();
        const fee = deliveryCost(sub);
        if (ofSummary) {
            ofSummary.innerHTML = cart.map(i => {
                const p = find(i.id);
                return p ? `<div class="of-line"><span>${p.name} × ${i.quantity}</span><b>${fmt(priceOf(p) * i.quantity)}</b></div>` : "";
            }).join("") +
                `<div class="of-line"><span>${tr("Mahsulotlar")}</span><b>${fmt(sub)}</b></div>` +
                (fee > 0 ? `<div class="of-line"><span>Yetkazib berish</span><b>${fmt(fee)}</b></div>` : "");
        }
        if (ofTotal)
            ofTotal.textContent = fmt(sub + fee);
    }
    const KULCHA_IS_AUTH = @json(auth()->check());
    const KULCHA_REGISTER_URL = @json(route('register'));
    function redirectToRegisterForCheckout() {
        toast("Buyurtma berish uchun avval ro‘yxatdan o‘ting");
        const ret = encodeURIComponent(window.location.pathname || '/mahsulotlar');
        window.location.href = KULCHA_REGISTER_URL + "?checkout=1&return_to=" + ret;
    }
    function openOrderModal() {
        if (!cart.length) {
            toast(tz().empty);
            return;
        }
        if (!KULCHA_IS_AUTH) {
            redirectToRegisterForCheckout();
            return;
        }
        orderFormView.hidden = false;
        orderDoneView.hidden = true;
        renderOrderSummary();
        orderModal.classList.add("open");
        orderModal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
    }
    function closeOrderModal() {
        orderModal.classList.remove("open");
        orderModal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    }
    $("#checkoutBtn").addEventListener("click", () => {
        const sub = cart.reduce((s, i) => {
            const p = PRODUCTS.find(x => x.id === i.id);
            return s + (p ? Number(priceOf(p)) * i.quantity : 0);
        }, 0);
        if (PROMO.minOrder > 0 && sub < PROMO.minOrder) {
            toast(tr("Minimal buyurtma:") + " " + fmt(PROMO.minOrder));
            return;
        }
        openOrderModal();
    });
    if (KULCHA_IS_AUTH && new URLSearchParams(window.location.search).get("open_checkout") === "1") {
        if (history.replaceState) history.replaceState(null, "", window.location.pathname);
        setTimeout(() => { if (cart.length) openOrderModal(); }, 250);
    }
    $("#orderClose").addEventListener("click", closeOrderModal);
    $("#ofDone").addEventListener("click", closeOrderModal);
    $("#ofAgain")?.addEventListener("click", () => {
        closeOrderModal();
        const mob = $('.mob-nav a[href="#catalog"]');
        if (mob) mob.click();
        else document.querySelector("#promo").scrollIntoView({ behavior: "smooth" });
    });
    orderModal.addEventListener("click", e => {
        if (e.target === orderModal)
            closeOrderModal();
    });

    /* 10.1 MANZIL: "Turgan joyimni aniqlash" (GPS) + "Xaritadan joy tanlash" (Leaflet / OpenStreetMap / Nominatim)
       Eslatma: orderLatitude / orderLongitude o'zgaruvchilari yagona manba bo'lib qoladi,
       ularni faqat kmapSetLocation() yangilaydi (GPS ham, xarita ham shu funksiya orqali). */
    const KMAP = {
        center: [40.14001, 67.83093],   // xarita boshlang'ich markazi (Jizzax)
        zoom: 13,
        pointZoom: 17,
        leafletCss: "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css",
        leafletCssSri: "sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=",
        leafletJs: "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js",
        leafletJsSri: "sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=",
        tiles: "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
        attribution: "&copy; OpenStreetMap contributors",
        nominatim: "https://nominatim.openstreetmap.org/reverse",
        nominatimSearch: "https://nominatim.openstreetmap.org/search",
        countryCodes: "uz",    // qidiruv faqat shu davlat ichida (bo'sh qoldirsangiz butun dunyo bo'ylab)
        minGapMs: 1100,        // Nominatim: soniyasiga 1 tadan ko'p so'rov yuborilmaydi
        debounceMs: 800,       // marker surilib to'xtagandan keyin kutish
        weakAccuracyM: 500     // GPS aniqligi shundan past bo'lsa ogohlantiriladi
    };
    const kmapOpenBtn = $("#kmapOpen");
    const kmapPreviewEl = $("#kmapPreview");
    const kmapModal = $("#kmapModal");
    const kmapMapEl = $("#kmapMap");
    const kmapAddrEl = $("#kmapAddr");
    const kmapCoordsEl = $("#kmapCoords");
    const kmapConfirmBtn = $("#kmapConfirm");
    const kmapSearchInput = $("#kmapSearch");
    const kmapSearchBtn = $("#kmapSearchBtn");
    const kmapGpsBtn = $("#kmapGps");
    const kmapResultsEl = $("#kmapResults");
    let kmapSeq = 0;              // har yangi tanlov/bekor qilishda oshadi: eski javoblarni bekor qiladi
    let kmapAddrPending = false;  // manzil hali aniqlanmoqda
    let kmapAddrEdited = false;   // mijoz manzilni o'zi tahrirladi (avtomatik yozuv uni bosib ketmaydi)

    const kmapRound = n => Number(Number(n).toFixed(7));
    const kmapValid = (lat, lng) => Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180;
    function hasValidOrderLocation() {
        return orderLatitude !== null && orderLongitude !== null && kmapValid(orderLatitude, orderLongitude);
    }
    function kmapStatus(message) {
        if (ofLocationStatus) ofLocationStatus.textContent = message;
    }
    function kmapGpsLabel() {
        return hasValidOrderLocation() ? "✓ Joylashuv belgilandi (qayta aniqlash)" : "📍 Qayta aniqlash";
    }

    /* --- Leaflet'ni faqat kerak bo'lganda yuklash --- */
    let kmapLeafletPromise = null;
    function kmapLoadTag(el) {
        return new Promise((resolve, reject) => {
            el.onload = resolve;
            el.onerror = () => reject(new Error("Leaflet yuklanmadi"));
            document.head.appendChild(el);
        });
    }
    function kmapLoadLeaflet() {
        if (window.L && window.L.map) return Promise.resolve(window.L);
        if (!kmapLeafletPromise) {
            const css = document.createElement("link");
            css.rel = "stylesheet";
            css.href = KMAP.leafletCss;
            css.integrity = KMAP.leafletCssSri;
            css.crossOrigin = "";
            const js = document.createElement("script");
            js.src = KMAP.leafletJs;
            js.integrity = KMAP.leafletJsSri;
            js.crossOrigin = "";
            kmapLeafletPromise = Promise.all([kmapLoadTag(css), kmapLoadTag(js)])
                .then(() => window.L)
                .catch(err => {
                    kmapLeafletPromise = null;
                    css.remove();
                    js.remove();
                    throw err;
                });
        }
        return kmapLeafletPromise;
    }
    function kmapPinIcon(L) {
        return L.divIcon({
            className: "kmap-pin",
            iconSize: [30, 40],
            iconAnchor: [15, 39],
            html: '<svg width="30" height="40" viewBox="0 0 30 40" aria-hidden="true"><path d="M15 39C15 39 2 24 2 14a13 13 0 0 1 26 0c0 10-13 25-13 25z" fill="#F5A31A" stroke="#5A2610" stroke-width="2.5"/><circle cx="15" cy="14" r="5" fill="#5A2610"/></svg>'
        });
    }
    function kmapCreateMap(L, el, interactive) {
        const map = L.map(el, interactive
            ? { zoomControl: true }
            : { zoomControl: false, dragging: false, touchZoom: false, doubleClickZoom: false, scrollWheelZoom: false, boxZoom: false, keyboard: false, tap: false });
        map.attributionControl.setPrefix(false);
        L.tileLayer(KMAP.tiles, { maxZoom: 19, attribution: KMAP.attribution }).addTo(map);
        // modal ochilganda/yopilganda yoki oyna o'zgarganda xarita o'lchamini to'g'rilab turadi
        if (window.ResizeObserver) new ResizeObserver(() => map.invalidateSize()).observe(el);
        return map;
    }

    /* --- Reverse geocoding (Nominatim): navbat, 1 so'rov/soniya, kesh --- */
    const kmapGeoCache = new Map();
    let kmapNomChain = Promise.resolve();
    let kmapNomLast = 0;
    function kmapFormatAddress(data) {
        const a = (data && data.address) || {};
        const street = [a.road || a.pedestrian || a.footway || "", a.house_number || ""].filter(Boolean).join(" ");
        const area = a.neighbourhood || a.suburb || a.city_district || "";
        const city = a.city || a.town || a.village || a.municipality || "";
        const text = [street, area, city].filter(Boolean).join(", ");
        return text || String((data && data.display_name) || "").split(",").slice(0, 3).join(",").trim();
    }
    function kmapNominatim(url) {
        const run = kmapNomChain.then(async () => {
            const wait = kmapNomLast + KMAP.minGapMs - Date.now();
            if (wait > 0) await new Promise(r => setTimeout(r, wait));
            kmapNomLast = Date.now();
            const ctrl = new AbortController();
            const timer = setTimeout(() => ctrl.abort(), 9000);
            try {
                return await fetch(url, { headers: { "Accept": "application/json" }, signal: ctrl.signal });
            } finally {
                clearTimeout(timer);
            }
        });
        kmapNomChain = run.catch(() => {});
        return run;
    }
    function kmapReverse(lat, lng) {
        const key = lat.toFixed(5) + "," + lng.toFixed(5);
        if (kmapGeoCache.has(key)) return kmapGeoCache.get(key);
        const url = KMAP.nominatim + "?format=jsonv2&addressdetails=1&zoom=18&accept-language=uz,ru,en&lat=" + lat.toFixed(6) + "&lon=" + lng.toFixed(6);
        const promise = kmapNominatim(url)
            .then(res => {
                if (!res.ok) throw new Error("HTTP " + res.status);
                return res.json();
            })
            .then(data => {
                const text = data && !data.error ? kmapFormatAddress(data) : "";
                if (!text) throw new Error("Manzil topilmadi");
                return text;
            });
        kmapGeoCache.set(key, promise);
        promise.catch(() => kmapGeoCache.delete(key));
        return promise;
    }

    /* --- Joy qidirish (Nominatim /search): faqat "Qidirish" bosilganda, har yozuvda emas --- */
    const kmapSearchCache = new Map();
    function kmapSearch(query) {
        const q = query.trim();
        const key = q.toLowerCase();
        if (kmapSearchCache.has(key)) return kmapSearchCache.get(key);
        let url = KMAP.nominatimSearch + "?format=jsonv2&addressdetails=1&limit=5&accept-language=uz,ru,en&q=" + encodeURIComponent(q);
        if (KMAP.countryCodes) url += "&countrycodes=" + encodeURIComponent(KMAP.countryCodes);
        const promise = kmapNominatim(url)
            .then(res => {
                if (!res.ok) throw new Error("HTTP " + res.status);
                return res.json();
            })
            .then(list => (Array.isArray(list) ? list : []).map(item => {
                const label = String(item.display_name || "").split(",").slice(0, 4).join(",").trim();
                const addr = [item.name && item.name !== (item.address || {}).road ? item.name : "", kmapFormatAddress(item)].filter(Boolean).join(", ") || label;
                return { lat: Number(item.lat), lng: Number(item.lon), label: label || addr, addr };
            }).filter(r => kmapValid(r.lat, r.lng)));
        kmapSearchCache.set(key, promise);
        promise.catch(() => kmapSearchCache.delete(key));
        return promise;
    }

    /* --- Formadagi kichik xarita (marker ko'rsatadi, bosilsa katta xarita ochiladi) --- */
    let kmapPreviewMap = null;
    let kmapPreviewMarker = null;
    function kmapShowPreview() {
        if (!kmapPreviewEl) return;
        kmapPreviewEl.hidden = false;
        kmapLoadLeaflet().then(L => {
            if (!hasValidOrderLocation()) return;
            const ll = [orderLatitude, orderLongitude];
            if (!kmapPreviewMap) {
                kmapPreviewMap = kmapCreateMap(L, kmapPreviewEl, false);
                kmapPreviewMap.setView(ll, KMAP.pointZoom, { animate: false });
                kmapPreviewMarker = L.marker(ll, { icon: kmapPinIcon(L), interactive: false, keyboard: false }).addTo(kmapPreviewMap);
                kmapPreviewMap.on("click", kmapOpenPicker);
            }
            kmapPreviewMap.invalidateSize();
            kmapPreviewMap.setView(ll, KMAP.pointZoom, { animate: false });
            kmapPreviewMarker.setLatLng(ll);
        }).catch(() => {
            kmapPreviewEl.hidden = true;   // Leaflet yuklanmasa ham GPS koordinatalari saqlanadi
        });
    }

    /* --- Yagona kirish nuqtasi: GPS ham, xarita ham shu orqali koordinatani yangilaydi --- */
    function kmapSetLocation(lat, lng, source, accuracy) {
        orderLatitude = kmapRound(lat);
        orderLongitude = kmapRound(lng);
        const seq = ++kmapSeq;
        kmapAddrEdited = false;
        kmapAddrPending = true;
        const weak = source === "gps" && accuracy > KMAP.weakAccuracyM;
        const note = weak ? " Aniqlik past - xaritadan aniq joyni belgilang." : "";
        if (ofMapLink) {
            ofMapLink.href = `https://www.google.com/maps?q=${orderLatitude},${orderLongitude}`;
            ofMapLink.hidden = false;
        }
        if (ofGetLocation) {
            ofGetLocation.disabled = false;
            ofGetLocation.innerHTML = "✓ Joylashuv belgilandi (qayta aniqlash)";
        }
        kmapStatus((source === "gps"
            ? `Joylashuv aniqlandi (taxminan ${Math.round(accuracy)} metr). Manzil aniqlanmoqda...`
            : "Joy tanlandi. Manzil aniqlanmoqda...") + note);
        kmapShowPreview();
        kmapReverse(orderLatitude, orderLongitude).then(addr => {
            if (seq !== kmapSeq) return;   // shu orada boshqa joy tanlangan
            kmapAddrPending = false;
            if (!kmapAddrEdited) ofAddr.value = addr;
            kmapStatus("Manzil aniqlandi. Kerak bo'lsa uy/xonadon raqamini qo'shing." + note);
        }).catch(() => {
            if (seq !== kmapSeq) return;
            kmapAddrPending = false;
            if (!kmapAddrEdited) ofAddr.value = "";   // eski joyning manzili qolib ketmasin
            kmapStatus("Joylashuv saqlandi, lekin manzil avtomatik aniqlanmadi. Manzilni qo'lda kiriting.");
            toast("Manzil avtomatik aniqlanmadi. Iltimos, qo'lda kiriting");
        });
    }
    if (ofAddr) ofAddr.addEventListener("input", () => { kmapAddrEdited = true; });

    /* --- 1) GPS --- */
    if (ofGetLocation) {
        ofGetLocation.addEventListener("click", () => {
            if (!navigator.geolocation) {
                kmapStatus("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi. Xaritadan joy tanlang.");
                toast("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi");
                return;
            }
            if (window.isSecureContext === false) {
                kmapStatus("GPS faqat HTTPS (yoki localhost) orqali ishlaydi. Xaritadan joy tanlang.");
                toast("GPS faqat HTTPS orqali ishlaydi");
                return;
            }

            const token = kmapSeq;
            ofGetLocation.disabled = true;
            ofGetLocation.textContent = "Joylashuv aniqlanmoqda...";
            kmapStatus("Telefon yoki kompyuteringiz GPS joylashuviga ruxsat bering.");

            navigator.geolocation.getCurrentPosition(position => {
                ofGetLocation.disabled = false;
                if (token !== kmapSeq) {
                    // GPS kutilayotganda mijoz xaritadan boshqa joy tanlagan (yoki olib ketishni tanlagan)
                    ofGetLocation.innerHTML = kmapGpsLabel();
                    return;
                }
                kmapSetLocation(position.coords.latitude, position.coords.longitude, "gps", position.coords.accuracy);
                toast("Joylashuvingiz olindi");
            }, error => {
                let message = "Joylashuvni aniqlab bo'lmadi. GPS ruxsatini tekshiring yoki xaritadan joy tanlang.";
                if (error.code === 1) message = "Joylashuvga ruxsat berilmadi. Brauzer sozlamasidan ruxsat bering yoki xaritadan joy tanlang.";
                if (error.code === 2) message = "Joylashuv ma'lumoti topilmadi. GPS ni yoqing yoki xaritadan joy tanlang.";
                if (error.code === 3) message = "Joylashuvni aniqlash uzoq davom etdi. Qayta urinib ko'ring yoki xaritadan joy tanlang.";
                kmapStatus(message);
                toast(message);
                ofGetLocation.disabled = false;
                ofGetLocation.innerHTML = kmapGpsLabel();   // avval tanlangan to'g'ri joy (bo'lsa) o'zgarmaydi
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        });
    }

    /* --- 2) Xaritadan joy tanlash --- */
    let kmapPickMap = null;
    let kmapPickMarker = null;
    let kmapPick = null;
    let kmapPickSeq = 0;
    let kmapPickTimer = null;

    function kmapCoordsText(lat, lng) {
        return `Koordinatalar: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    }
    function kmapPlacePick(latlng) {
        const ll = latlng.wrap();
        const lat = kmapRound(ll.lat);
        const lng = kmapRound(ll.lng);
        kmapPick = { lat, lng };
        if (!kmapPickMarker) {
            kmapPickMarker = window.L.marker(ll, { icon: kmapPinIcon(window.L), draggable: true }).addTo(kmapPickMap);
            kmapPickMarker.on("drag", () => {
                const p = kmapPickMarker.getLatLng().wrap();
                kmapCoordsEl.textContent = kmapCoordsText(p.lat, p.lng);
            });
            kmapPickMarker.on("dragend", () => kmapPlacePick(kmapPickMarker.getLatLng()));
        } else {
            kmapPickMarker.setLatLng(ll);
        }
        kmapCoordsEl.textContent = kmapCoordsText(lat, lng);
        kmapConfirmBtn.disabled = false;
        kmapAddrEl.textContent = "Manzil aniqlanmoqda...";
        const seq = ++kmapPickSeq;
        clearTimeout(kmapPickTimer);
        kmapPickTimer = setTimeout(() => {
            kmapReverse(lat, lng).then(addr => {
                if (seq === kmapPickSeq) kmapAddrEl.textContent = addr;
            }).catch(() => {
                if (seq === kmapPickSeq) kmapAddrEl.textContent = "Manzil aniqlanmadi. Koordinatalar saqlanadi, manzilni formada qo'lda kiriting.";
            });
        }, KMAP.debounceMs);
    }
    function kmapEnsureCenterPin() {
        if (!kmapMapEl || kmapMapEl.querySelector(".kmap-center-pin")) return;
        const dot = document.createElement("div");
        dot.className = "kmap-center-dot";
        const pin = document.createElement("div");
        pin.className = "kmap-center-pin";
        pin.innerHTML = '<svg width="36" height="44" viewBox="0 0 36 44" fill="none"><path d="M18 2C9.7 2 3 8.7 3 17c0 11.2 15 25 15 25s15-13.8 15-25C33 8.7 26.3 2 18 2Z" fill="#8E1B12" stroke="#FFF9F0" stroke-width="2.5"/><circle cx="18" cy="17" r="5.5" fill="#F5A31A"/></svg>';
        kmapMapEl.appendChild(dot);
        kmapMapEl.appendChild(pin);
    }
    function kmapOpenPicker() {
        if (!kmapModal) return;
        kmapModal.classList.add("open");
        kmapModal.setAttribute("aria-hidden", "false");
        kmapPick = null;
        kmapConfirmBtn.disabled = true;
        kmapCoordsEl.textContent = "Koordinatalar: —";
        kmapAddrEl.textContent = "Xarita yuklanmoqda...";
        kmapLoadLeaflet().then(L => {
            if (!kmapModal.classList.contains("open")) return;
            kmapEnsureCenterPin();
            const centerPin = kmapMapEl.querySelector(".kmap-center-pin");
            if (!kmapPickMap) {
                kmapPickMap = kmapCreateMap(L, kmapMapEl, true);
                kmapPickMap.setView(KMAP.center, KMAP.zoom);
                kmapPickMap.on("click", e => kmapPickMap.panTo(e.latlng));
                kmapPickMap.on("movestart", () => { if (centerPin) centerPin.classList.add("moving"); });
                kmapPickMap.on("moveend", () => {
                    if (centerPin) centerPin.classList.remove("moving");
                    const c = kmapPickMap.getCenter();
                    if (kmapPickMarker) { kmapPickMap.removeLayer(kmapPickMarker); kmapPickMarker = null; }
                    kmapPick = { lat: Number(c.lat.toFixed(6)), lng: Number(c.lng.toFixed(6)), addr: "" };
                    kmapConfirmBtn.disabled = false;
                    kmapCoordsEl.textContent = `Koordinatalar: ${kmapPick.lat}, ${kmapPick.lng}`;
                    if (typeof kmapScheduleReverse === "function") kmapScheduleReverse(kmapPick.lat, kmapPick.lng);
                });
            }
            kmapPickMap.invalidateSize();
            if (kmapPickMarker) { kmapPickMap.removeLayer(kmapPickMarker); kmapPickMarker = null; }
            if (hasValidOrderLocation()) {
                const ll = L.latLng(orderLatitude, orderLongitude);
                kmapPickMap.setView(ll, KMAP.pointZoom, { animate: false });
            } else {
                kmapPickMap.setView(KMAP.center, KMAP.zoom, { animate: false });
            }
            const c = kmapPickMap.getCenter();
            kmapPick = { lat: Number(c.lat.toFixed(6)), lng: Number(c.lng.toFixed(6)), addr: "" };
            kmapConfirmBtn.disabled = false;
            kmapCoordsEl.textContent = `Koordinatalar: ${kmapPick.lat}, ${kmapPick.lng}`;
            kmapAddrEl.textContent = "Xaritani suring — pin markazda turadi.";
        }).catch(() => {
            kmapAddrEl.textContent = "Xarita yuklanmadi. Internetni tekshiring yoki \"Turgan joyimni aniqlash\" tugmasidan foydalaning.";
        });
    }
    let kmapSearchSeq = 0;
    function kmapRunSearch() {
        const q = kmapSearchInput.value.trim();
        if (q.length < 3) {
            kmapAddrEl.textContent = "Qidirish uchun kamida 3 ta belgi kiriting.";
            return;
        }
        if (!kmapPickMap) {
            kmapAddrEl.textContent = "Xarita hali yuklanmoqda, biroz kuting.";
            return;
        }
        const seq = ++kmapSearchSeq;
        kmapResultsEl.hidden = true;
        kmapResultsEl.textContent = "";
        kmapAddrEl.textContent = "Qidirilmoqda...";
        kmapSearchBtn.disabled = true;
        kmapSearch(q).then(list => {
            if (seq !== kmapSearchSeq) return;
            if (!list.length) {
                kmapAddrEl.textContent = "Hech narsa topilmadi. Boshqacha yozib ko'ring yoki xaritadan belgilang.";
                return;
            }
            list.forEach(r => {
                const b = document.createElement("button");
                b.type = "button";
                b.className = "kmap-result";
                b.textContent = r.label;
                b.addEventListener("click", () => kmapChooseResult(r));
                kmapResultsEl.appendChild(b);
            });
            kmapResultsEl.hidden = false;
            kmapAddrEl.textContent = "Natijalardan birini tanlang.";
        }).catch(() => {
            if (seq === kmapSearchSeq) kmapAddrEl.textContent = "Qidiruv ishlamadi. Internetni tekshiring yoki xaritadan belgilang.";
        }).finally(() => {
            kmapSearchBtn.disabled = false;
        });
    }
    function kmapChooseResult(r) {
        kmapResultsEl.hidden = true;
        // topilgan manzilni keshga yozamiz: ortiqcha so'rov ketmaydi va formaga aynan shu manzil tushadi
        kmapGeoCache.set(r.lat.toFixed(5) + "," + r.lng.toFixed(5), Promise.resolve(r.addr));
        const ll = window.L.latLng(r.lat, r.lng);
        kmapPickMap.setView(ll, KMAP.pointZoom, { animate: false });
        kmapPlacePick(ll);
    }
    function kmapClosePicker() {
        kmapSearchSeq++;
        kmapResultsEl.hidden = true;
        clearTimeout(kmapPickTimer);
        kmapPickSeq++;
        kmapModal.classList.remove("open");
        kmapModal.setAttribute("aria-hidden", "true");
    }
    if (kmapOpenBtn) kmapOpenBtn.addEventListener("click", kmapOpenPicker);
    if (kmapModal) {
        $("#kmapClose").addEventListener("click", kmapClosePicker);
        $("#kmapCancel").addEventListener("click", kmapClosePicker);
        kmapModal.addEventListener("click", e => {
            if (e.target === kmapModal) kmapClosePicker();
        });
        document.addEventListener("keydown", e => {
            if (e.key === "Escape" && kmapModal.classList.contains("open")) kmapClosePicker();
        });
        kmapSearchBtn.addEventListener("click", kmapRunSearch);
        kmapSearchInput.addEventListener("keydown", e => {
            if (e.key === "Enter") {
                e.preventDefault();
                kmapRunSearch();
            }
        });
        kmapConfirmBtn.addEventListener("click", () => {
            if (!kmapPick) return;
            const p = kmapPick;
            kmapClosePicker();
            kmapSetLocation(p.lat, p.lng, "map");   // avvalgi GPS koordinatalari shu yerda almashtiriladi
            toast("Joy tanlandi");
        });
    }

    // Xaritadagi GPS tugmasi: foydalanuvchining hozirgi joyini pin bilan ko'rsatadi.
    if (kmapGpsBtn) {
        kmapGpsBtn.addEventListener("click", () => {
            if (!navigator.geolocation) {
                toast("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi");
                return;
            }
            if (!kmapPickMap || !window.L) {
                toast("Xarita hali yuklanmoqda. Biroz kuting.");
                return;
            }
            kmapGpsBtn.disabled = true;
            navigator.geolocation.getCurrentPosition(position => {
                const point = window.L.latLng(position.coords.latitude, position.coords.longitude);
                kmapPickMap.setView(point, KMAP.pointZoom, { animate: false });
                kmapPlacePick(point);
                kmapGpsBtn.disabled = false;
            }, error => {
                toast(error.code === 1
                    ? "Joylashuvga ruxsat berilmadi. Brauzer sozlamasidan ruxsat bering."
                    : "Joylashuvni aniqlab bo'lmadi. Xaritadan joyni belgilang.");
                kmapGpsBtn.disabled = false;
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        });
    }

    /* "Olib ketish" tanlansa xarita holati tozalanadi (koordinatalarni o'zi mavjud kod null qiladi) */
    $$("[data-delivery]").forEach(btn => btn.addEventListener("click", () => {
        if (btn.dataset.delivery !== "pickup") return;
        kmapSeq++;
        kmapAddrPending = false;
        kmapAddrEdited = false;
        if (kmapPreviewEl) kmapPreviewEl.hidden = true;
        if (ofMapLink) ofMapLink.hidden = true;
    }));

    $$("[data-delivery]").forEach(btn => btn.addEventListener("click", () => {
        deliveryMode = btn.dataset.delivery;
        $$("[data-delivery]").forEach(b => b.classList.toggle("active", b === btn));
        $("#ofAddrWrap").hidden = deliveryMode === "pickup";
        if (deliveryMode === "pickup") {
            orderLatitude = null;
            orderLongitude = null;
        } else if (orderLatitude === null && ofGetLocation) {
            ofGetLocation.disabled = false;
            ofGetLocation.innerHTML = "📍 Turgan joyimni aniqlash";
            if (ofLocationStatus) ofLocationStatus.textContent = "Turgan joyingizni aniqlang yoki xaritadan yetkazib berish joyini tanlang.";
        }
        renderOrderSummary();
    }));
    /* To'lov turi #ofPayRow orqali boshqariladi */

    $("#ofSubmit").addEventListener("click", async () => {
        if ($("#ofSubmit").disabled) return;
        const name = ofName.value.trim();
        const phone = ofPhone.value.trim();
        const addr = ofAddr.value.trim();

        if (name.length < 2) {
            toast("Ismingizni kiriting");
            ofName.focus();
            return;
        }
        if (phone.replace(/\D/g, "").length < 7) {
            toast("Telefon raqamini kiriting");
            ofPhone.focus();
            return;
        }
        if (deliveryMode === "delivery" && addr.length < 4) {
            toast("Manzilni kiriting");
            ofAddr.focus();
            return;
        }
        if (deliveryMode === "delivery" && !hasValidOrderLocation()) {
            toast("Avval 'Turgan joyimni aniqlash' tugmasini bosing yoki xaritadan joy tanlang");
            return;
        }
        if (deliveryMode === "delivery" && kmapAddrPending) {
            toast("Manzil aniqlanmoqda, bir soniya kuting");
            return;
        }
        if (!cart.length) {
            toast("Savatingiz bo'sh");
            return;
        }

        const items = cart.map(i => {
            const p = find(i.id);
            if (!p) return null;
            return {
                name: p.name,
                price: Number(priceOf(p)),
                quantity: Number(i.quantity)
            };
        }).filter(Boolean);

        if (!items.length) {
            toast("Savatchadagi mahsulotlar topilmadi");
            return;
        }

        const itemsSubtotal = items.reduce((s, it) => s + (it.price * it.quantity), 0);
        if (PROMO.minOrder > 0 && itemsSubtotal < PROMO.minOrder) {
            const diff = PROMO.minOrder - itemsSubtotal;
            toast(tr("Minimal buyurtma:") + " " + fmt(PROMO.minOrder));
            return;
        }

        const button = $("#ofSubmit");
        const oldButtonText = button.textContent;
        button.disabled = true;
        button.textContent = "Yuborilmoqda...";

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]');
            if (!csrf) throw new Error("CSRF token topilmadi. Sahifani yangilang.");

            console.log("PAYMENT METHOD:", payMode);

            const response = await fetch("/orders", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrf.content
                },
                body: JSON.stringify({
                    customer_name: name,
                    customer_phone: phone,
                    address: deliveryMode === "delivery" ? addr : null,
                    latitude: deliveryMode === "delivery" ? orderLatitude : null,
                    longitude: deliveryMode === "delivery" ? orderLongitude : null,
                    note: (typeof window.__kulchaComposeNote === "function" ? window.__kulchaComposeNote(ofNote.value) : ofNote.value.trim()),
                    delivery_type: deliveryMode,
                    payment_method: payMode,
                    website: (document.getElementById("ofWebsite")?.value || ""),
                    items: items
                })
            });

            const result = await response.json().catch(() => ({}));
            if (response.status === 401 && result.auth_required) {
                redirectToRegisterForCheckout();
                return;
            }
            if (!response.ok) {
                const firstError = result.errors
                    ? Object.values(result.errors).flat()[0]
                    : null;
                throw new Error(firstError || result.message || "Buyurtma yuborilmadi");
            }
            if (!result.success || !result.order_number) {
                throw new Error(result.message || "Serverdan noto'g'ri javob keldi");
            }

            const subtotal = items.reduce((sum, item) => sum + item.price * item.quantity, 0);
            const delivery = deliveryMode === "delivery" && subtotal < PROMO.freeDeliveryFrom
                ? PROMO.deliveryFee
                : 0;
            const total = Number(result.total ?? (subtotal + delivery));

            // Muvaffaqiyatli saqlangandan keyingina tasdiqlash oynasini ko'rsatamiz.
            $("#ofCode").textContent = result.order_number;
            const trackEl = $("#ofTrackLink");
            if (trackEl) trackEl.href = "/buyurtma-holati?code=" + encodeURIComponent(result.order_number);
            const tgEl = $("#ofTelegramLink");
            if (tgEl) tgEl.href = "/buyurtma-bot?code=" + encodeURIComponent(result.order_number);
            const doneBox = $("#ofDoneSummary");
            if (doneBox) {
                doneBox.innerHTML = items.map(item =>
                    `<div class="dl"><span>${item.name} × ${item.quantity}</span><b>${fmt(item.price * item.quantity)}</b></div>`
                ).join("") +
                (delivery > 0 ? `<div class="dl"><span>Yetkazish</span><b>${fmt(delivery)}</b></div>` : "") +
                `<div class="dl"><span>To'lov</span><b>${payMode === "payme" ? "Payme" : payMode === "click" ? "Click" : "Naqd"}</b></div>` +
                `<div class="dl" style="border-top:1px dashed var(--border);padding-top:6px"><span>Jami</span><b>${fmt(total)}</b></div>`;
            }

            orderFormView.hidden = true;
            orderDoneView.hidden = false;

            cart = [];
            save();
            renderCart();
            $("#cartPanel").classList.remove("open");
            $("#overlay").classList.remove("open");
            document.body.style.overflow = "hidden";

        } catch (error) {
            toast(error.message || "Internet yoki server bilan bog'liq xatolik");
        } finally {
            button.disabled = false;
            button.textContent = oldButtonText;
        }
    });



/* PROFIL (tahrirlash oynasi) */
(() => {
  const openButtons = document.querySelectorAll('[data-profile-open]');
  const modal = document.getElementById('profileModal');
  if (!openButtons.length || !modal) return;
  const form = document.getElementById('profileForm');
  const message = document.getElementById('profileFormMessage');
  const saveButton = document.getElementById('profileSaveBtn');
  const photoInput = document.getElementById('profilePhotoInput');
  const preview = document.getElementById('profilePreview');

  const openModal = () => { modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; };
  const closeModal = () => { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; };

  openButtons.forEach(b => b.addEventListener('click', e => { e.preventDefault(); openModal(); }));
  modal.querySelectorAll('[data-profile-close]').forEach(el => el.addEventListener('click', closeModal));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal(); });

  if (photoInput && preview) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files && photoInput.files[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) { message.textContent = 'Iltimos, rasm faylini tanlang.'; photoInput.value = ''; return; }
      preview.src = URL.createObjectURL(file);
      preview.classList.remove('is-empty');
    });
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    message.textContent = ''; message.classList.remove('success');
    saveButton.disabled = true; saveButton.textContent = 'Saqlanmoqda...';
    const data = new FormData(form);
    data.append('_method', 'PATCH');
    try {
      const response = await fetch(@json(route('profile.update')), {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: data
      });
      const result = await response.json();
      if (!response.ok) {
        const errors = result.errors ? Object.values(result.errors).flat() : [];
        throw new Error(errors[0] || result.message || 'Saqlashda xatolik yuz berdi.');
      }
      message.textContent = result.message || 'Profil saqlandi.';
      message.classList.add('success');
      if (preview && result.user && result.user.profile_photo_url) {
        preview.src = result.user.profile_photo_url;
        preview.classList.remove('is-empty');
      }
      const avatarButton = document.getElementById('profileOpen');
      if (avatarButton && result.user) {
        if (result.user.name) { avatarButton.setAttribute('aria-label', result.user.name); avatarButton.setAttribute('title', result.user.name); }
        if (result.user.profile_photo_url) {
          const img = document.createElement('img');
          img.src = result.user.profile_photo_url; img.alt = 'Profil rasmi';
          avatarButton.replaceChildren(img);
        }
      }
    } catch (error) {
      message.textContent = error.message || 'Internet yoki server bilan bog‘liq xatolik.';
    } finally {
      saveButton.disabled = false; saveButton.textContent = 'O‘zgarishlarni saqlash';
    }
  });
})();

/* INIT */
try { renderCats(); if (menuMode !== "categories") renderProducts(); renderCart(); } catch (e) { console.error(e); }
document.querySelectorAll("#catList img").forEach(img => img.addEventListener("error", () => { img.style.display = "none"; }, { once: true }));
</script>

<script>
(function () {
  const __origText = new WeakMap();
  function translateDOM(root) {
    root = root || document.body;
    if (!root || !document.createTreeWalker) return;
    const dict = I18N_CAT[currentLang] || null;
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        const p = node.parentElement;
        if (!p || p.tagName === "SCRIPT" || p.tagName === "STYLE") return NodeFilter.FILTER_REJECT;
        return node.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      }
    });
    let node;
    while ((node = walker.nextNode())) {
      if (!__origText.has(node)) __origText.set(node, node.nodeValue);
      const base = __origText.get(node);
      const key = base.trim();
      const t = dict && dict[key];
      const next = t ? base.replace(key, t) : base;
      if (node.nodeValue !== next) node.nodeValue = next;
    }
  }

  const setLang = (code, save) => {
    currentLang = (code === "ru" || code === "en") ? code : "uz";
    document.querySelectorAll("[data-lang-pill]").forEach(btn => {
      const on = btn.dataset.langPill === currentLang;
      btn.classList.toggle("active", on);
      btn.setAttribute("aria-pressed", String(on));
    });
    document.documentElement.lang = currentLang;
    if (save) try { sessionStorage.setItem("kulcha-session-lang", currentLang); } catch(e) {}
    translateDOM(document.body);
    if (typeof updateSamiHero === "function") updateSamiHero();
    if (typeof renderSamiShowcase === "function") renderSamiShowcase(false);
    if (typeof renderCats === "function") renderCats();
    if (typeof renderProducts === "function" && menuMode !== "categories") renderProducts(true);
    if (typeof renderCart === "function") renderCart();
  };
  window.setLang = setLang;
  setLang(currentLang, false);

  // +998 avtomatik telefon formatlash
  function fmtUzPhone(val) {
    let d = String(val || "").replace(/\D/g, "");
    if (d.startsWith("998")) d = d.slice(3);
    d = d.slice(0, 9);
    let out = "+998";
    if (d.length > 0) out += " " + d.slice(0, 2);
    if (d.length > 2) out += " " + d.slice(2, 5);
    if (d.length > 5) out += " " + d.slice(5, 7);
    if (d.length > 7) out += " " + d.slice(7, 9);
    return d.length ? out : "+998 ";
  }
  document.querySelectorAll('#ofPhone, #profileModal input[name="phone"]').forEach(inp => {
    if (!inp.value || !inp.value.trim().startsWith("+998")) inp.value = fmtUzPhone(inp.value);
    const moveCaret = (toEnd) => {
      setTimeout(() => {
        if (document.activeElement !== inp) return;
        const v = inp.value || "";
        if (v === "+998" || v === "+998 ") { if (v !== "+998 ") inp.value = "+998 "; inp.setSelectionRange(5, 5); }
        else if (toEnd) { inp.setSelectionRange(v.length, v.length); }
        else if (v.startsWith("+998 ") && inp.selectionStart === inp.selectionEnd && inp.selectionStart < 5) { inp.setSelectionRange(5, 5); }
      }, 0);
    };
    inp.addEventListener("focus", () => { if (!inp.value.trim().startsWith("+998")) inp.value = "+998 "; moveCaret(inp.value.trim() === "+998"); });
    inp.addEventListener("click", () => moveCaret(false));
    inp.addEventListener("keydown", (e) => { if (e.key === "Backspace" && inp.value.startsWith("+998 ") && inp.selectionStart <= 5 && inp.selectionEnd <= 5) e.preventDefault(); });
    inp.addEventListener("input", () => { inp.value = fmtUzPhone(inp.value); });
  });
})();


</script>

<script>
(function () {
  document.addEventListener("click", function (e) {
    const a = e.target.closest("a[href]");
    if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    const href = a.getAttribute("href") || "";
    if (/^\/#(gallery|promo|about|contact)$/.test(href)) {
      e.preventDefault();
      try { sessionStorage.setItem("kulcha-scroll-target", href.slice(1)); } catch (_) {}
      window.location.href = "/";
    }
  });
})();

    // Oldindan buyurtma (sana va vaqt tanlash)
    (function () {
        const timingRow = document.getElementById("ofTimingRow");
        const preWrap = document.getElementById("ofPreorderWrap");
        const preDate = document.getElementById("ofPreDate");
        if (!timingRow || !preWrap) return;
        const pad2 = n => String(n).padStart(2, "0");
        const now = new Date();
        const todayStr = `${now.getFullYear()}-${pad2(now.getMonth() + 1)}-${pad2(now.getDate())}`;
        const tmr = new Date(now.getTime() + 86400000);
        const tmrStr = `${tmr.getFullYear()}-${pad2(tmr.getMonth() + 1)}-${pad2(tmr.getDate())}`;
        if (preDate) {
            preDate.min = todayStr;
            if (!preDate.value) preDate.value = tmrStr;
        }
        window.__kulchaTimingMode = "now";
        timingRow.addEventListener("click", e => {
            const btn = e.target.closest("[data-timing]");
            if (!btn) return;
            window.__kulchaTimingMode = btn.dataset.timing;
            timingRow.querySelectorAll("[data-timing]").forEach(b => b.classList.toggle("active", b === btn));
            preWrap.hidden = window.__kulchaTimingMode !== "preorder";
        });
        window.__kulchaComposeNote = function (rawNote) {
            const clean = String(rawNote || "").trim();
            if (window.__kulchaTimingMode !== "preorder") return clean;
            const dVal = (document.getElementById("ofPreDate")?.value || "").trim();
            const tVal = (document.getElementById("ofPreTime")?.value || "18:00").trim();
            if (!dVal) return clean;
            const parts = dVal.split("-");
            const niceDate = parts.length === 3 ? `${parts[2]}.${parts[1]}.${parts[0]}` : dVal;
            const prefix = `[Oldindan buyurtma: ${niceDate} · ${tVal}]`;
            return clean ? `${prefix} ${clean}` : prefix;
        };
    })();


  document.getElementById("profileOpen")?.addEventListener("click", function (e) {
    e.preventDefault();
    window.location.href = "/#profile";
  });

</script>
@include('partials.anti-inspect')
</body>
</html>