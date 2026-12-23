<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light only">
<script>document.documentElement.dataset.theme="light";try{localStorage.removeItem("kulcha-theme");}catch(e){}</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $product['name'] }} — Kulcha</title>
@php
    $shareImage = trim((string) ($product['image'] ?? ''));
    if ($shareImage !== '' && ! preg_match('#^https?://#i', $shareImage)) {
        $shareImage = asset(ltrim($shareImage, '/'));
    }
    if ($shareImage === '') {
        $shareImage = asset('assets/images/og-kulcha.jpg').'?v=2';
    }
@endphp
<meta property="og:title" content="{{ $product['name'] }} — Kulcha">
<meta property="og:description" content="Tandirdan yangi uzilgan kulcha, somsa, kruassan va pitsa. Onlayn buyurtma — Jizzax bo'ylab yetkazib berish.">
<meta property="og:type" content="product">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $shareImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ $shareImage }}">
<link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
<link rel="preload" as="image" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{color-scheme:light only;--yellow:#F5A31A;--gold:#F5B52E;--brown:#5A2610;--red:#8E1B12;--bg:#FFF6E5;--text:#482512;--muted:#795C49;
--surface:rgba(255,255,255,.78);--surface-strong:rgba(255,255,255,.96);--border:rgba(90,38,16,.12);--shadow:0 12px 40px rgba(90,38,16,.09);
--chip:rgba(245,163,26,.14);--h:76px}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);line-height:1.65;overflow-x:clip}
button{font-family:inherit;color:inherit;cursor:pointer}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
:focus-visible{outline:3px solid var(--yellow);outline-offset:3px}

/* HEADER */
header{position:sticky;top:0;z-index:1000}
.navbar{height:var(--h);padding:0 clamp(14px,2.2vw,30px);background:linear-gradient(180deg,rgba(255,255,255,.16),rgba(255,255,255,.05)),rgba(20,12,8,.5);-webkit-backdrop-filter:blur(24px) saturate(170%);backdrop-filter:blur(24px) saturate(170%);border-bottom:1px solid rgba(255,255,255,.28);box-shadow:0 10px 34px rgba(25,10,4,.28),inset 0 1px 0 rgba(255,255,255,.35);display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;position:relative}
.navbar::before{content:"";position:absolute;left:0;right:0;top:0;height:2px;opacity:.8;background:linear-gradient(90deg,transparent,var(--yellow),#fff0b0,var(--yellow),transparent)}
.nav-left{display:flex;align-items:center;gap:8px;min-width:0}
.brand{display:flex;width:42px;height:42px;flex:0 0 42px}
.brand img{width:42px;height:42px;object-fit:contain;filter:drop-shadow(0 4px 8px rgba(231,140,8,.35))}
.brand-title{color:#fff;font-family:'Arial Black',Arial,sans-serif;font-size:clamp(25px,2.2vw,31px);font-weight:900;line-height:1;letter-spacing:-.8px;white-space:nowrap;text-shadow:0 2px 10px rgba(0,0,0,.4)}
.nav-links{list-style:none;display:flex;gap:clamp(16px,2.2vw,36px);justify-self:center}
.nav-links a{position:relative;display:inline-flex;align-items:center;min-height:44px;padding:7px 0;font-size:16.5px;font-weight:700;white-space:nowrap;color:#fff;text-shadow:0 1px 8px rgba(35,15,6,.55);transition:color .25s}
.nav-links a:hover,.nav-links a.active{color:#FFD27A}
.nav-actions{justify-self:end;display:flex;align-items:center;gap:9px}
.icon-button{position:relative;width:46px;height:46px;min-width:46px;border:0;border-radius:50%;background:transparent;color:#fff;display:grid;place-items:center;transition:transform .25s}
.icon-button:hover{transform:translateY(-3px)}
.icon-button svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;color:#fff;filter:drop-shadow(0 2px 5px rgba(30,12,5,.65))}
.cart-count{position:absolute;top:0;right:-2px;min-width:17px;height:17px;padding:0 4px;border-radius:999px;background:var(--yellow);color:#3b2205;font-size:9px;line-height:1;font-weight:900;display:grid;place-items:center;box-shadow:0 0 0 2px rgba(30,12,5,.55)}
.cart-count[hidden]{display:none!important}
#cartBtn svg{color:var(--yellow)}
.lang-wrap{position:relative;display:flex;align-items:center}
.lang-menu{position:absolute;top:calc(100% + 12px);right:0;z-index:1200;width:min(240px,calc(100vw - 32px));padding:9px;background:#F5F2EC;border:1px solid rgba(90,38,16,.08);border-radius:22px;box-shadow:0 30px 60px -32px rgba(60,30,10,.55);opacity:0;visibility:hidden;transform:translateY(-8px) scale(.97);transform-origin:top right;transition:opacity .22s ease,transform .22s ease,visibility .22s}
.lang-menu.open{opacity:1;visibility:visible;transform:none}
.lang-item{display:block;width:100%;padding:13px 18px;border:0;border-radius:999px;background:transparent;color:#241F19;font-size:15px;font-weight:600;text-align:left}
.lang-item:hover,.lang-item.active{background:#fff;font-weight:700}

/* DETAIL PAGE */
.pd-page{width:min(1440px,calc(100% - 48px));margin:0 auto;padding:28px 0 80px;animation:pdIn .25s ease both}
@keyframes pdIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.pd-crumbs{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:26px}
.pd-crumb{display:inline-flex;align-items:center;padding:10px 18px;border-radius:14px;background:rgba(255,255,255,.72);border:0;font-size:15px;font-weight:600;color:#78716C;transition:background .2s,color .2s}
.pd-crumb:hover{background:#fff;color:#1C1917}
.pd-crumb.current{background:rgba(255,255,255,.88);color:#1C1917;font-weight:700}

.pd-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(28px,4.5vw,64px);align-items:start}
.pd-media{position:relative;background:#fff;border:1px solid var(--border);border-radius:26px;padding:0;box-shadow:var(--shadow);aspect-ratio:1/1;overflow:hidden}
.pd-media img{width:100%;height:100%;object-fit:cover;display:block}
.pd-sale{position:absolute;top:18px;right:18px;background:var(--red);color:#fff;font-weight:900;font-size:13px;padding:6px 13px;border-radius:999px}

.pd-info{padding-top:8px}
.pd-info h1{font-size:clamp(28px,3.6vw,42px);font-weight:900;line-height:1.15;color:var(--text);margin-bottom:16px}
.pd-desc{font-size:16.5px;line-height:1.7;color:var(--muted);margin-bottom:24px;white-space:pre-line}
.pd-price-wrap{display:flex;align-items:baseline;gap:14px;flex-wrap:wrap;margin-bottom:26px}
.pd-price{font-size:clamp(26px,3vw,34px);font-weight:900;color:var(--text)}
.pd-old{font-size:18px;font-weight:700;color:var(--muted)}

.pd-actions{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.pd-qty{display:inline-flex;align-items:center;gap:14px;background:var(--surface-strong);border:1px solid var(--border);padding:8px 12px;border-radius:999px}
.pd-qty button{width:34px;height:34px;border:0;border-radius:50%;background:var(--chip);font-size:19px;font-weight:900;transition:background .2s}
.pd-qty button:hover{background:var(--yellow)}
.pd-qty span{min-width:22px;text-align:center;font-size:17px;font-weight:900}
.pd-add{flex:1;min-width:210px;max-width:300px;height:52px;padding:0 26px;border:0;border-radius:999px;background:linear-gradient(135deg,var(--gold),var(--yellow));color:#48200A;font-size:16px;font-weight:900;box-shadow:0 10px 24px rgba(245,163,26,.3);transition:transform .25s,box-shadow .25s}
.pd-add:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(245,163,26,.4)}
.pd-back{display:inline-flex;align-items:center;gap:6px;margin-top:22px;font-size:14px;font-weight:800;color:var(--muted)}
.pd-back:hover{color:var(--text)}

/* CART PANEL */
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);z-index:1500;opacity:0;pointer-events:none;transition:opacity .4s}
.overlay.open{opacity:1;pointer-events:auto}
.cart-panel{position:fixed;top:0;right:0;width:100%;max-width:420px;height:100vh;background:var(--bg);z-index:1600;transform:translateX(100%);transition:transform .45s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;box-shadow:-10px 0 40px rgba(0,0,0,.2);border-left:1px solid var(--border)}
.cart-panel.open{transform:none}
.cart-header{display:flex;justify-content:space-between;align-items:center;padding:22px 24px;border-bottom:1px solid var(--border)}
.cart-header h3{font-size:1.35rem}
.cart-close{width:40px;height:40px;border:0;border-radius:50%;background:var(--surface-strong);font-size:1.4rem}
.cart-items{flex:1;overflow-y:auto;padding:12px 24px}
.cart-empty{text-align:center;padding:60px 20px;color:var(--muted)}
.cart-item{display:flex;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);align-items:center}
.cart-item-img{width:62px;height:62px;border-radius:12px;overflow:hidden;flex-shrink:0;background:#fff}
.cart-item-img img{width:100%;height:100%;object-fit:contain}
.cart-item-info{flex:1}
.cart-item-info h4{font-size:1rem}
.cart-item-price{font-size:.9rem;font-weight:800;color:var(--red)}
.cart-item-qty{display:flex;align-items:center;gap:6px}
.cart-item-qty button{width:26px;height:26px;border-radius:50%;background:var(--surface-strong);border:1px solid var(--border)}
.cart-item-remove{background:none;border:0;color:var(--muted);padding:4px}
.cart-footer{padding:22px 24px;border-top:1px solid var(--border)}
.cart-total{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;font-weight:700}
.cart-total span:last-child{font-size:1.4rem;font-weight:900;color:var(--red)}
.checkout{width:100%;padding:15px;border:0;border-radius:50px;background:linear-gradient(135deg,var(--yellow),var(--gold));color:var(--brown);font-weight:800;font-size:1.05rem;display:block;text-align:center}

.toasts{position:fixed;z-index:3000;top:calc(var(--h) + 12px);left:50%;right:auto;transform:translateX(-50%);display:flex;justify-content:center;width:auto;max-width:min(320px,calc(100vw - 28px));pointer-events:none}
.toast{background:rgba(38,24,16,.93);color:#FFF9F0;-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.14);border-radius:999px;padding:8px 15px;box-shadow:0 10px 26px -10px rgba(0,0,0,.48);font-size:12.5px;font-weight:700;line-height:1.3;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;animation:t-in .2s ease forwards}
.toast.out{animation:t-out .18s ease forwards}
@keyframes t-in{from{opacity:0;transform:translateY(8px) scale(.96)}to{opacity:1;transform:none}}
@keyframes t-out{to{opacity:0;transform:translateY(-6px) scale(.96)}}

.mob-nav{display:none}
@media(max-width:900px){
  :root{--h:64px}
  .toasts{top:auto;bottom:calc(82px + env(safe-area-inset-bottom));left:50%;right:auto;transform:translateX(-50%)}
  .navbar{grid-template-columns:1fr auto;height:64px;padding:0 12px}
  .nav-links{display:none!important}
  .brand,.brand img{width:38px;height:38px;flex-basis:38px}
  .brand-title{font-size:24px}
  body{padding-bottom:calc(74px + env(safe-area-inset-bottom))}
  .pd-page{width:calc(100% - 24px);padding:16px 0 84px}
  .pd-grid{grid-template-columns:1fr;gap:20px}
  .pd-media{border-radius:22px;padding:14px}
  .mob-nav{position:fixed;left:14px;right:14px;bottom:calc(10px + env(safe-area-inset-bottom));z-index:900;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));align-items:center;gap:4px;padding:6px 8px;background:rgba(255,253,249,.88);-webkit-backdrop-filter:blur(24px) saturate(190%);backdrop-filter:blur(24px) saturate(190%);border:1px solid rgba(90,38,16,.09);border-radius:26px;box-shadow:0 14px 36px -12px rgba(48,24,10,.22),0 2px 6px rgba(48,24,10,.06),inset 0 1px 0 rgba(255,255,255,.92)}
  .mob-nav a{display:grid;justify-items:center;gap:3px;padding:6px 2px;border-radius:18px;color:#7A685A;font-size:10px;font-weight:700;letter-spacing:-.01em;transition:color .2s,background .2s,transform .15s}
  .mob-nav a:active{transform:scale(.93)}
  .mob-nav a.active{color:#9A4809;background:rgba(245,163,26,.15);font-weight:800}
  .mob-nav a svg{width:19px;height:19px;fill:none;stroke:currentColor}
  .mob-cart{position:relative;margin-top:0;width:48px;height:42px;justify-self:center;border:0;border-radius:16px;background:linear-gradient(145deg,#F8BC45 0%,#E78D10 100%);color:#3D1E08;display:grid;place-items:center;box-shadow:0 8px 18px -6px rgba(231,141,16,.55),inset 0 1px 0 rgba(255,255,255,.45);transition:transform .15s}
  .mob-cart:active{transform:scale(.92)}
  .mob-cart svg{width:20px;height:20px;fill:none;stroke:currentColor}
  .mob-cart-count{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:#8E1B12;color:#fff;font-size:9.5px;font-weight:900;display:grid;place-items:center;box-shadow:0 0 0 2px #FFFDF9}
  .mob-cart-count[hidden]{display:none!important}
}
</style>
</head>
<body>

<header>
  <nav class="navbar" aria-label="Asosiy navigatsiya">
    <div class="nav-left">
      <a href="/" class="brand" aria-label="Kulcha bosh sahifa"><img src="{{ asset('assets/images/kulcha-logo.png') }}?v=4" alt="Kulcha" width="42" height="42" decoding="sync" fetchpriority="high"></a>
      <a href="/" class="brand-title">Kulcha</a>
    </div>
    <ul class="nav-links">
      <li><a href="/">Bosh sahifa</a></li>
      <li><a href="/mahsulotlar" class="active">Mahsulotlar</a></li>
      <li><a href="/#gallery">Galereya</a></li>
      <li><a href="/#about">Biz haqimizda</a></li>
      <li><a href="/#contact">Aloqa</a></li>
    </ul>
    <div class="nav-actions">
      <div class="lang-wrap">
        <button class="icon-button" id="langToggle" type="button" aria-label="Tilni tanlash" aria-expanded="false">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3.2 12h17.6M12 3c2.4 2.5 3.7 5.6 3.7 9s-1.3 6.5-3.7 9c-2.4-2.5-3.7-5.6-3.7-9S9.6 5.5 12 3Z"/></svg>
        </button>
        <div class="lang-menu" id="langMenu" role="menu">
          <button type="button" class="lang-item" data-lang="ru" role="menuitem">Русский</button>
          <button type="button" class="lang-item active" data-lang="uz" role="menuitem">O'zbekcha</button>
          <button type="button" class="lang-item" data-lang="en" role="menuitem">English</button>
        </div>
      </div>
      <button type="button" class="icon-button" id="cartBtn" aria-label="Savatni ochish">
        <svg viewBox="0 0 24 24"><path d="M3 3h2l2.4 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/><circle cx="10" cy="21" r="1"/><circle cx="19" cy="21" r="1"/></svg>
        <span class="cart-count" id="navCartCount" hidden>0</span>
      </button>
    </div>
  </nav>
</header>

<main class="pd-page">
  <nav class="pd-crumbs" aria-label="Sahifa yo'li">
    <a class="pd-crumb" href="/" data-t="Bosh sahifa">Bosh sahifa</a>
    <a class="pd-crumb" href="/mahsulotlar{{ $product['cat'] ? '#' . $product['cat'] : '' }}" data-t="Katalog">Katalog</a>
    <span class="pd-crumb current" id="pdCrumbName">{{ $product['name'] }}</span>
  </nav>

  <section class="pd-grid">
    <div class="pd-media">
      <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" id="pdImg">
      <span class="pd-sale" id="pdSale" hidden></span>
    </div>
    <div class="pd-info">
      <h1 id="pdTitle">{{ $product['name'] }}</h1>
      <p class="pd-desc" id="pdDesc">{{ $product['description'] }}</p>
      <div class="pd-price-wrap">
        <span class="pd-price" id="pdPrice">{{ number_format($product['price'], 0, '.', ' ') }} so'm</span>
        <s class="pd-old" id="pdOld" hidden></s>
      </div>
      <div class="pd-actions">
        <div class="pd-qty">
          <button type="button" id="pdDec" aria-label="Kamaytirish">−</button>
          <span id="pdQty">1</span>
          <button type="button" id="pdInc" aria-label="Ko'paytirish">+</button>
        </div>
        <button type="button" class="pd-add" id="pdAdd" data-t="Savatga qo'shish">Savatga qo'shish</button>
      </div>
      <a class="pd-back" href="/mahsulotlar{{ $product['cat'] ? '#' . $product['cat'] : '' }}">← <span data-t="Katalogga qaytish">Katalogga qaytish</span></a>
    </div>
  </section>
</main>

@auth
<nav class="mob-nav" aria-label="Mobil menyu">
  <a href="/"><svg viewBox="0 0 24 24" stroke-width="1.8"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg><span>Asosiy</span></a>
  <a href="/mahsulotlar" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m4.6 13.11 5.79-3.21c1.89-1.05 4.79 1.78 3.71 3.71l-3.22 5.81C8.8 23.16.79 15.23 4.6 13.11Z"/><path d="m10.5 9.5-1-2.29C9.2 6.48 8.8 6 8 6H4.5C2.79 6 2 6.5 2 8.5a7.71 7.71 0 0 0 2 4.83"/><path d="M8 6c0-1.55.24-4-2-4-2 0-2.5 2.17-2.5 4"/><path d="m14.5 13.5 2.29 1c.73.3 1.21.7 1.21 1.5v3.5c0 1.71-.5 2.5-2.5 2.5a7.71 7.71 0 0 1-4.83-2"/><path d="M18 16c1.55 0 4-.24 4 2 0 2-2.17 2.5-4 2.5"/></svg><span>Katalog</span></a>
  <button class="mob-cart" id="mobCartBtn" type="button" aria-label="Savatni ochish"><svg viewBox="0 0 24 24" stroke-width="1.9"><path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="mob-cart-count" id="mobCartCount" hidden>0</span></button>
  <a href="/#promo"><svg viewBox="0 0 24 24" stroke-width="1.8"><path d="M20.6 13.4 12 22l-9-9V4h9l8.6 8.6a1.2 1.2 0 0 1 0 1.8Z"/><circle cx="7.5" cy="7.5" r="1.3"/></svg><span>Chegirmalar</span></a>
  @if(auth()->user()->is_admin)
    <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg><span>Admin</span></a>
  @elseif(auth()->user()->is_courier)
    <a href="{{ route('courier.dashboard') }}"><svg viewBox="0 0 24 24" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg><span>Kuryer</span></a>
  @else
    <a href="/#profile"><svg viewBox="0 0 24 24" stroke-width="1.8"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg><span>Profil</span></a>
  @endif
</nav>
@endauth

<div class="overlay" id="overlay"></div>
<aside class="cart-panel" id="cartPanel" aria-label="Savat" aria-hidden="true">
  <div class="cart-header"><h3 data-t="Savat">Savat</h3><button class="cart-close" id="cartClose" aria-label="Yopish">×</button></div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-footer">
    <div class="cart-total"><span data-t="Jami:">Jami:</span><span id="cartTotal">0 so'm</span></div>
    <a class="checkout" href="/mahsulotlar{{ $product['cat'] ? '#' . $product['cat'] : '' }}" data-t="Katalogga o'tish">Katalogga o'tish</a>
  </div>
</aside>
<div class="toasts" id="toasts"></div>

<script>
"use strict";
const PRODUCT = @js($product);
const ALL_PRODUCTS = @js($allProducts ?? [$product]);
const CART_KEY = "kulcha-cart";
const I18N = {
  ru: {
    "Bosh sahifa": "Главная", "Mahsulotlar": "Продукция", "Galereya": "Галерея", "Biz haqimizda": "О нас", "Aloqa": "Контакты",
    "Katalog": "Каталог", "Savatga qo'shish": "В корзину", "Katalogga qaytish": "Вернуться в каталог",
    "Savat": "Корзина", "Jami:": "Итого:", "Katalogga o'tish": "Перейти в каталог", "Savatga qo'shildi!": "добавлен в корзину!"
  },
  en: {
    "Bosh sahifa": "Home", "Mahsulotlar": "Products", "Galereya": "Gallery", "Biz haqimizda": "About us", "Aloqa": "Contact",
    "Katalog": "Catalog", "Savatga qo'shish": "Add to cart", "Katalogga qaytish": "Back to catalog",
    "Savat": "Cart", "Jami:": "Total:", "Katalogga o'tish": "Go to catalog", "Savatga qo'shildi!": "added to cart!"
  }
};
let lang = "uz";
try { localStorage.removeItem("kulcha-lang"); const sl = sessionStorage.getItem("kulcha-session-lang"); if (sl === "ru" || sl === "en") lang = sl; } catch (e) {}
const t = s => (I18N[lang] && I18N[lang][s]) || s;
const locOf = (obj, f) => (lang === "ru" ? obj[f + "_ru"] : lang === "en" ? obj[f + "_en"] : obj[f]) || obj[f] || "";
const loc = f => locOf(PRODUCT, f);
const fmt = n => new Intl.NumberFormat("uz-UZ").format(n) + " so'm";
function isPromoWindow() {
  const now = new Date();
  const m = (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
  return m >= 18 * 60 && m < 24 * 60;
}
const hasSaleOf = p => isPromoWindow() && Number(p.promo_price) > 0 && Number(p.promo_price) < Number(p.price);
const priceOfItem = p => hasSaleOf(p) ? Number(p.promo_price) : Number(p.price);
const hasSale = () => hasSaleOf(PRODUCT);
const priceOf = () => priceOfItem(PRODUCT);
function renderPrice() {
  const saleEl = document.getElementById("pdSale");
  const priceEl = document.getElementById("pdPrice");
  const oldEl = document.getElementById("pdOld");
  if (hasSale()) {
    const pct = Math.max(1, Math.round((1 - PRODUCT.promo_price / PRODUCT.price) * 100));
    if (saleEl) { saleEl.textContent = "−" + pct + "%"; saleEl.hidden = false; }
    if (priceEl) priceEl.textContent = fmt(PRODUCT.promo_price);
    if (oldEl) { oldEl.textContent = fmt(PRODUCT.price); oldEl.hidden = false; }
  } else {
    if (saleEl) saleEl.hidden = true;
    if (priceEl) priceEl.textContent = fmt(PRODUCT.price);
    if (oldEl) oldEl.hidden = true;
  }
}
renderPrice();
setInterval(renderPrice, 10000);

function applyLang(l, save) {
  lang = (l === "ru" || l === "en") ? l : "uz";
  if (save) try { sessionStorage.setItem("kulcha-session-lang", lang); } catch (e) {}
  document.documentElement.lang = lang;
  document.querySelectorAll("[data-t]").forEach(el => { el.textContent = t(el.dataset.t); });
  document.getElementById("pdTitle").textContent = loc("name");
  document.getElementById("pdCrumbName").textContent = loc("name");
  document.getElementById("pdDesc").textContent = loc("description") || (lang === "ru" ? "Свежий торт от Kulcha, приготовленный из натуральных ингредиентов." : lang === "en" ? "Freshly baked Kulcha cake made with natural ingredients." : "Kulcha qandolatchilaridan tabiiy masalliqlardan tayyorlangan yangi tort.");
  document.querySelectorAll(".lang-item").forEach(b => b.classList.toggle("active", b.dataset.lang === lang));
}

const langToggle = document.getElementById("langToggle"), langMenu = document.getElementById("langMenu");
langToggle.addEventListener("click", e => { e.stopPropagation(); langMenu.classList.toggle("open"); });
document.querySelectorAll(".lang-item").forEach(b => b.addEventListener("click", () => { applyLang(b.dataset.lang, true); langMenu.classList.remove("open"); }));
document.addEventListener("click", () => langMenu.classList.remove("open"));
applyLang(lang, false);

let qty = 1;
const qtyEl = document.getElementById("pdQty");
document.getElementById("pdDec").addEventListener("click", () => { qty = Math.max(1, qty - 1); qtyEl.textContent = qty; });
document.getElementById("pdInc").addEventListener("click", () => { qty = Math.min(99, qty + 1); qtyEl.textContent = qty; });

function getCart() {
  try {
    const a = JSON.parse(localStorage.getItem(CART_KEY) || "[]");
    if (!Array.isArray(a)) return [];
    return a.map(i => ({ id: Number(i.id) >= 100000 ? Number(i.id) - 100000 : Number(i.id), quantity: Number(i.quantity) || 0 })).filter(i => i.id > 0 && i.quantity > 0);
  } catch (e) { return []; }
}
function saveCart(c) { try { localStorage.setItem(CART_KEY, JSON.stringify(c)); } catch (e) {} }
function renderCartBadges() {
  const c = getCart();
  const count = c.reduce((s, i) => s + (Number(i.quantity) || 0), 0);
  ["navCartCount", "mobCartCount"].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = count;
    el.hidden = count === 0;
  });
}
let _toastTimer = null;
function toast(msg) {
  const box = document.getElementById("toasts");
  if (!box) return;
  clearTimeout(_toastTimer);
  box.innerHTML = "";
  const el = document.createElement("div");
  el.className = "toast";
  el.textContent = msg;
  box.appendChild(el);
  _toastTimer = setTimeout(() => {
    el.classList.add("out");
    setTimeout(() => { if (el.parentNode) el.remove(); }, 200);
  }, 1700);
}
document.getElementById("pdAdd").addEventListener("click", () => {
  const c = getCart();
  const ex = c.find(i => Number(i.id) === PRODUCT.id);
  if (ex) ex.quantity = Math.min(99, Number(ex.quantity) + qty);
  else c.push({ id: PRODUCT.id, quantity: qty });
  saveCart(c);
  renderCartBadges();
  toast(`${loc("name")} ${t("Savatga qo'shildi!")}`);
});
renderCartBadges();

const panel = document.getElementById("cartPanel"), overlay = document.getElementById("overlay");
const itemsEl = document.getElementById("cartItems");
function renderCartDrawer() {
  const c = getCart();
  const totalRow = document.querySelector(".cart-total");
  if (totalRow) totalRow.style.display = "flex";
  let sum = 0;
  const rows = c.map(i => {
    const p = ALL_PRODUCTS.find(x => Number(x.id) === Number(i.id));
    if (!p) return "";
    const unit = priceOfItem(p);
    sum += unit * i.quantity;
    return `<div class="cart-item">
      <div class="cart-item-img"><img src="${p.image || ''}" alt=""></div>
      <div class="cart-item-info">
        <h4>${locOf(p, "name")}</h4>
        <div class="cart-item-price">${fmt(unit)}</div>
      </div>
      <div class="cart-item-qty">
        <button type="button" data-c="dec" data-id="${p.id}">−</button>
        <span>${i.quantity}</span>
        <button type="button" data-c="inc" data-id="${p.id}">+</button>
      </div>
      <button type="button" class="cart-item-remove" data-c="rm" data-id="${p.id}" aria-label="O'chirish">×</button>
    </div>`;
  }).filter(Boolean);
  itemsEl.innerHTML = rows.length ? rows.join("") : `<div class="cart-empty">Savat hozircha bo'sh</div>`;
  document.getElementById("cartTotal").textContent = fmt(sum);
  renderCartBadges();
}
itemsEl.addEventListener("click", e => {
  const b = e.target.closest("[data-c]");
  if (!b) return;
  const id = Number(b.dataset.id);
  let c = getCart();
  const item = c.find(i => Number(i.id) === id);
  if (!item) return;
  if (b.dataset.c === "rm") c = c.filter(i => Number(i.id) !== id);
  if (b.dataset.c === "inc") item.quantity = Math.min(99, item.quantity + 1);
  if (b.dataset.c === "dec") {
    if (item.quantity <= 1) c = c.filter(i => Number(i.id) !== id);
    else item.quantity -= 1;
  }
  saveCart(c);
  renderCartDrawer();
});
const openCart = () => {
  renderCartDrawer();
  panel.classList.add("open"); overlay.classList.add("open");
};
const closeCart = () => {
  panel.classList.remove("open"); overlay.classList.remove("open");
  panel.style.transition = ""; panel.style.transform = "";
};
document.getElementById("cartBtn").addEventListener("click", openCart);
document.getElementById("mobCartBtn")?.addEventListener("click", openCart);
document.getElementById("cartClose").addEventListener("click", closeCart);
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
</script>
@include('partials.anti-inspect')
</body>
</html>
