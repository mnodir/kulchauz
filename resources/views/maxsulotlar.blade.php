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
<link rel="preload" as="image" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
<link rel="prefetch" href="/">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet"></noscript>
<style>

:root{color-scheme:light only;--yellow:#F5A31A;--gold:#F5B52E;--brown:#5A2610;--red:#8E1B12;--bg:#FFF6E5;--text:#482512;--muted:#795C49;
--surface:rgba(255,255,255,.72);--surface-strong:rgba(255,255,255,.92);--border:rgba(90,38,16,.12);--shadow:0 12px 40px rgba(90,38,16,.09);
--header-bg:#5A2610;--chip:rgba(245,163,26,.14);--h:76px}
[data-theme="dark"]{color-scheme:dark;--bg:#1A0D07;--text:#FFF1D9;--muted:#D1BDA8;--surface:rgba(65,35,23,.76);--surface-strong:rgba(75,39,24,.94);
--border:rgba(255,181,46,.19);--shadow:0 15px 45px rgba(0,0,0,.4);--header-bg:#28150D}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);line-height:1.65;overflow-x:clip;transition:background .4s,color .4s}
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
  html,body{width:100%;max-width:100%;overflow-x:clip}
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

body.page-leaving { opacity: 1; }
main.page { animation: none; }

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
      <a href="/" class="brand" aria-label="Kulcha bosh sahifa"><img id="logo" src="/assets/images/kulcha-logo.png?v=4" alt="Kulcha logotipi" width="54" height="54" decoding="sync" fetchpriority="high"></a>
      <span class="brand-title">Kulcha</span>
    </div>
    <ul class="nav-links" id="navLinks">
      <li><a href="/">Bosh sahifa</a></li>
      <li><a href="/mahsulotlar" data-nav-catalog class="{{ ($initialMode ?? '') === 'promo' ? '' : 'active' }}">Mahsulotlar</a></li>
      <li><a href="/#promo">Chegirmalar</a></li>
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
    <a href="/#promo" aria-label="Chegirmalar">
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
                    <div id="ofBranchWrap" class="of-row" hidden>
                        <button type="button" class="of-opt active" data-branch="oratepalik">O‘ratepalik</button>
                        <button type="button" class="of-opt" data-branch="orom_bozor">Orom bozor</button>
                    </div>
                    <div id="ofAddrWrap" class="of-location-wrap">
                        @include('partials.checkout-addresses')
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
                        <button type="button" class="of-opt" data-pay="click">QR (borganda)</button>
                    </div>
                    <div class="of-card" id="ofPayNote">Buyurtma yetkazib berilganda tanlangan usulda to‘lov qilasiz. Oldindan to‘lash shart emas.</div>
                    @include('partials.checkout-discounts')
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
const LOGO_SRC = "/assets/images/kulcha-logo.png?v=4";
if (!document.getElementById("logo").getAttribute("src")) document.getElementById("logo").src = LOGO_SRC;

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
const SETS = @js($sets ?? []);
if (SETS.length) {
  CATEGORIES.unshift({
    id: "sets",
    name: "To‘plamlar",
    name_ru: "Наборы",
    name_en: "Sets",
    image: SETS[0].image || ""
  });
  SETS.forEach(set => {
    PRODUCTS.push({
      id: Number(set.cart_id),
      setId: Number(set.id),
      cat: "sets",
      name: String(set.name || ""),
      name_ru: String(set.name_ru || set.name || ""),
      name_en: String(set.name_en || set.name || ""),
      description: String(set.description || ""),
      description_ru: String(set.description_ru || set.description || ""),
      description_en: String(set.description_en || set.description || ""),
      price: Number(set.price || 0),
      image: String(set.image || ""),
      label: "To‘plam",
      promoPrice: 0
    });
  });
}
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
      if (!Number.isFinite(id) || id === 0 || !PRODUCTS.some(p => p.id === id) || !Number.isInteger(qty) || qty <= 0) return;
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
  panel.style.transition = ""; panel.style.transform = "";
  document.body.style.overflow = ""; cartBtn.focus();
}
cartBtn.addEventListener("click", openCart);
$("#cartClose").addEventListener("click", closeCart);
overlay.addEventListener("click", closeCart);
(function () {
  let startX = 0, startY = 0, dx = 0, tracking = false, dragging = false;
  const reset = () => { tracking = false; dragging = false; dx = 0; panel.style.transition = ""; panel.style.transform = ""; };
  panel.addEventListener("touchstart", e => {
    if (!panel.classList.contains("open")) return;
    startX = e.touches[0].clientX; startY = e.touches[0].clientY; dx = 0; tracking = true; dragging = false;
  }, { passive: true });
  panel.addEventListener("touchmove", e => {
    if (!tracking) return;
    const mx = e.touches[0].clientX - startX;
    const my = e.touches[0].clientY - startY;
    if (!dragging) {
      if (Math.abs(mx) < 10 && Math.abs(my) < 10) return;
      if (Math.abs(my) > Math.abs(mx) || mx < 0) { tracking = false; return; }
      dragging = true;
      panel.style.transition = "none";
    }
    dx = Math.max(0, mx);
    panel.style.transform = "translateX(" + dx + "px)";
    if (e.cancelable) e.preventDefault();
  }, { passive: false });
  const endDrag = () => {
    if (!dragging) { tracking = false; return; }
    const shouldClose = dx > 72;
    reset();
    if (shouldClose) closeCart();
  };
  panel.addEventListener("touchend", endDrag);
  panel.addEventListener("touchcancel", endDrag);
  panel.addEventListener("pointerdown", e => {
    if (e.pointerType === "touch" || !panel.classList.contains("open")) return;
    startX = e.clientX; startY = e.clientY; dx = 0; tracking = true; dragging = false;
  });
  panel.addEventListener("pointermove", e => {
    if (e.pointerType === "touch" || !tracking) return;
    const mx = e.clientX - startX;
    const my = e.clientY - startY;
    if (!dragging) {
      if (Math.abs(mx) < 10 && Math.abs(my) < 10) return;
      if (Math.abs(my) > Math.abs(mx) || mx < 0) { tracking = false; return; }
      dragging = true;
      panel.style.transition = "none";
    }
    dx = Math.max(0, mx);
    panel.style.transform = "translateX(" + dx + "px)";
  });
  panel.addEventListener("pointerup", e => { if (e.pointerType !== "touch") endDrag(); });
})();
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
    window.__kulchaPickupBranch = "oratepalik";
    $$("#ofBranchWrap [data-branch]").forEach(btn => {
        btn.addEventListener("click", () => {
            window.__kulchaPickupBranch = btn.dataset.branch || "oratepalik";
            $$("#ofBranchWrap [data-branch]").forEach(b => b.classList.toggle("active", b === btn));
        });
    });
    $$("#ofPayRow [data-pay]").forEach(btn => {
        btn.addEventListener("click", () => {
            payMode = btn.dataset.pay || "cash";
            $$("#ofPayRow [data-pay]").forEach(b => b.classList.toggle("active", b === btn));
            const noteEl = $("#ofPayNote");
            if (noteEl) {
                noteEl.textContent = payMode === "click"
                    ? "Kuryer yetkazib berganda QR-kodni ko‘rsatadi. Oldindan to‘lash shart emas."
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
        const discount = window.kulchaDiscount ? window.kulchaDiscount.render(sub, fmt, renderOrderSummary) : { html: "", total: 0 };
        if (ofSummary) {
            ofSummary.innerHTML = cart.map(i => {
                const p = find(i.id);
                return p ? `<div class="of-line"><span>${p.name} × ${i.quantity}</span><b>${fmt(priceOf(p) * i.quantity)}</b></div>` : "";
            }).join("") +
                `<div class="of-line"><span>${tr("Mahsulotlar")}</span><b>${fmt(sub)}</b></div>` +
                discount.html +
                (fee > 0 ? `<div class="of-line"><span>Yetkazib berish</span><b>${fmt(fee)}</b></div>` : "");
        }
        if (ofTotal)
            ofTotal.textContent = fmt(sub - discount.total + fee);
    }
    const KULCHA_IS_AUTH = @json(auth()->check());
    const KULCHA_LOGIN_URL = @json(route('login'));
    function redirectToLoginForCheckout() {
        toast("Buyurtma berish uchun hisobingizga kiring");
        const ret = encodeURIComponent(window.location.pathname || '/mahsulotlar');
        window.location.href = KULCHA_LOGIN_URL + "?checkout=1&return_to=" + ret;
    }
    function openOrderModal() {
        if (!cart.length) {
            toast(tz().empty);
            return;
        }
        if (!KULCHA_IS_AUTH) {
            redirectToLoginForCheckout();
            return;
        }
        orderFormView.hidden = false;
        orderDoneView.hidden = true;
        renderOrderSummary();
        orderModal.classList.add("open");
        orderModal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        if (window.kulchaAddresses && deliveryMode === "delivery") window.kulchaAddresses.opened();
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
        if (window.kulchaAddresses) window.kulchaAddresses.clear();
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
    if (window.kulchaAddresses) {
        window.kulchaAddresses.connect({
            read: () => (orderLatitude !== null && orderLongitude !== null && !kmapAddrPending && ofAddr.value.trim().length >= 4)
                ? { address: ofAddr.value.trim(), latitude: orderLatitude, longitude: orderLongitude } : null,
            apply: (a, status) => {
                kmapSeq++;
                orderLatitude = kmapRound(Number(a.latitude));
                orderLongitude = kmapRound(Number(a.longitude));
                kmapAddrPending = false;
                kmapAddrEdited = true;
                ofAddr.value = a.address;
                if (ofMapLink) {
                    ofMapLink.href = `https://www.google.com/maps?q=${orderLatitude},${orderLongitude}`;
                    ofMapLink.hidden = false;
                }
                $("#ofAddrWrap").classList.remove("of-invalid");
                kmapStatus(status);
                kmapShowPreview();
            }
        });
        ofAddr.addEventListener("input", () => window.kulchaAddresses.clear());
    }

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
        const branchWrap = $("#ofBranchWrap");
        if (branchWrap) branchWrap.hidden = deliveryMode !== "pickup";
        if (deliveryMode === "pickup") {
            orderLatitude = null;
            orderLongitude = null;
            if (window.kulchaAddresses) window.kulchaAddresses.clear();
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
                quantity: Number(i.quantity),
                product_id: p.setId ? null : p.id,
                set_id: p.setId || null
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
                    note: ofNote.value.trim(),
                    scheduled_at: (typeof window.__kulchaScheduledAt === "function" ? window.__kulchaScheduledAt() : null),
                    delivery_type: deliveryMode,
                    pickup_branch: deliveryMode === "pickup" ? (window.__kulchaPickupBranch || "oratepalik") : null,
                    payment_method: payMode,
                    ...(window.kulchaDiscount ? window.kulchaDiscount.payload() : {}),
                    website: (document.getElementById("ofWebsite")?.value || ""),
                    items: items
                })
            });

            const result = await response.json().catch(() => ({}));
            if (response.status === 401 && result.auth_required) {
                redirectToLoginForCheckout();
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
                (window.kulchaDiscount ? window.kulchaDiscount.done(result, fmt) : "") +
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
  const warm = href => {
    if (!href) return;
    try {
      const link = document.createElement("link");
      link.rel = "prefetch";
      link.href = href;
      document.head.appendChild(link);
    } catch (_) {}
  };
  warm("/");
  warm("/#promo");
  warm("/#profile");
  document.addEventListener("pointerdown", e => {
    const a = e.target.closest("a[href]");
    if (a) warm(a.getAttribute("href"));
  }, { passive: true });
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
            const last = new Date(now.getTime() + 58 * 86400000);
            preDate.max = `${last.getFullYear()}-${pad2(last.getMonth() + 1)}-${pad2(last.getDate())}`;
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
        window.__kulchaScheduledAt = function () {
            if (window.__kulchaTimingMode !== "preorder") return null;
            const dVal = (document.getElementById("ofPreDate")?.value || "").trim();
            const tVal = (document.getElementById("ofPreTime")?.value || "18:00").trim();
            return dVal ? `${dVal} ${tVal}` : null;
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