<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <script>(function(){var n=performance.getEntriesByType&&performance.getEntriesByType("navigation")[0];var isReload=(n&&n.type==="reload")||(performance.navigation&&performance.navigation.type===1);var instantTop=function(){var h=document.documentElement;var prev=h.style.scrollBehavior;h.style.scrollBehavior="auto";window.scrollTo(0,0);h.scrollTop=0;if(document.body)document.body.scrollTop=0;setTimeout(function(){h.style.scrollBehavior=prev;},60);};if(isReload){if(location.hash&&location.hash!=="#profile"&&location.hash!=="#orders"&&history.replaceState){history.replaceState(null,"",location.pathname+location.search);}if("scrollRestoration"in history)history.scrollRestoration="manual";instantTop();document.addEventListener("DOMContentLoaded",instantTop,{once:true});window.addEventListener("load",function(){instantTop();setTimeout(instantTop,50);},{once:true});window.addEventListener("pageshow",instantTop,{once:true});}else if("scrollRestoration"in history&&(!location.hash||location.hash==="#home")){history.scrollRestoration="manual";instantTop();document.addEventListener("DOMContentLoaded",instantTop,{once:true});}})();</script>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FFF6E5">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Kulcha">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="description" content="Kulcha — Jizzaxning mazali milliy kulchalari. Tandirdan yangi uzilgan, mehr bilan tayyorlangan non mahsulotlari.">
    <title>Kulcha — Jizzaxning haqiqiy ta'mi</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
    <meta property="og:title" content="Kulcha — Jizzaxning milliy ta'mi">
    <meta property="og:description" content="Tandirdan yangi uzilgan kulcha, somsa, kruassan va pitsa. Onlayn buyurtma — Jizzax bo'ylab yetkazib berish.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/images/og-kulcha.jpg') }}?v=2">
    <meta property="og:image:secure_url" content="{{ asset('assets/images/og-kulcha.jpg') }}?v=2">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Kulcha by Deya do‘koni">
    <meta property="og:locale" content="uz_UZ">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('assets/images/og-kulcha.jpg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900;1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Leaflet xarita kutubxonasi faqat xarita ochilganda yuklanadi. -->
    <style>

    /* ===== 01. ROOT ===== */
    :root {
        color-scheme: light only;
        --brand-yellow: #F5A31A;
        --brand-gold: #F5B52E;
        --brand-brown: #5A2610;
        --brand-red: #8E1B12;
        --bg: #FFF6E5;
        --text: #482512;
        --text-muted: #795C49;
        --surface: rgba(255, 255, 255, .68);
        --surface-strong: rgba(255, 255, 255, .88);
        --border: rgba(90, 38, 16, .12);
        --shadow: 0 12px 40px rgba(90, 38, 16, .09);
        --glow: 0 0 25px rgba(245, 163, 26, .2);
        --footer-text: #FFF6E5;
        --radius: 22px;
        --container: 1200px;
        --pad: clamp(16px, 5vw, 80px);
        --header-h: 82px;
        --header-bg: #fff;
        --chip: #F6F1EA
    }

    [data-theme="dark"] {
        color-scheme: dark;
        --bg: #1A0D07;
        --text: #FFF1D9;
        --text-muted: #D1BDA8;
        --surface: rgba(65, 35, 23, .76);
        --surface-strong: rgba(75, 39, 24, .94);
        --border: rgba(255, 181, 46, .19);
        --shadow: 0 15px 45px rgba(0, 0, 0, .4);
        --glow: 0 0 30px rgba(255, 166, 24, .28);
        --footer-text: #FFF1D9;
        --header-bg: #28150D;
        --chip: #3A2016
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box
    }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 100px
    }

    body {
        font-family: 'Nunito', sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: clip;
        line-height: 1.65;
        transition: background .4s, color .4s
    }

    body, button, input {
        font-family: 'Nunito', sans-serif
    }

    button, a {
        -webkit-tap-highlight-color: transparent
    }

    button {
        color: inherit;
        cursor: pointer
    }

    a {
        color: inherit;
        text-decoration: none
    }

    button:focus-visible, a:focus-visible, input:focus-visible {
        outline: 3px solid var(--brand-yellow);
        outline-offset: 4px
    }

    img {
        display: block;
        max-width: 100%
    }

    section {
        scroll-margin-top: 110px
    }

    .container {
        width: min(var(--container), calc(100% - 40px));
        margin-inline: auto
    }

    .section {
        padding: 100px 0;
        position: relative
    }

    .section-heading {
        text-align: center;
        margin-bottom: 48px
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--brand-red);
        background: rgba(245, 163, 26, .14);
        padding: 7px 16px;
        border-radius: 50px;
        font-weight: 900;
        font-size: 13px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 15px
    }

    [data-theme="dark"] .eyebrow {
        color: var(--brand-gold)
    }

    .section-heading h2 {
        font-size: clamp(30px, 5vw, 46px);
        font-weight: 1000;
        line-height: 1.2;
        margin-bottom: 12px
    }

    .section-heading p {
        color: var(--text-muted);
        max-width: 580px;
        margin: auto;
        font-size: 16px
    }/* ===== 02. BACKGROUND ===== */

    .ambient {
        position: fixed;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
        z-index: -1
    }

    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(45px);
        opacity: .16;
        animation: float 20s ease-in-out infinite alternate
    }

    .orb.one {
        width: 350px;
        height: 350px;
        background: var(--brand-yellow);
        top: 5%;
        left: -150px
    }

    .orb.two {
        width: 400px;
        height: 400px;
        background: #E77A24;
        right: -200px;
        top: 40%;
        animation-delay: -4s
    }

    .orb.three {
        width: 280px;
        height: 280px;
        background: #D84B19;
        bottom: -100px;
        left: 30%;
        animation-delay: -7s
    }

    [data-theme="dark"] .orb {
        opacity: .15;
        filter: blur(55px)
    }

    @keyframes float {
        to {
            transform: translate(45px, -55px) scale(1.15)
        }
    }/* ===== 03. HEADER (to'liq kenglik) ===== */

    header {
        position: sticky;
        top: 0;
        z-index: 1000;
        width: 100%
    }

    .navbar {
        position: relative;
        width: 100%;
        height: var(--header-h);
        padding: 0 var(--pad);
        border-radius: 0 0 32px 32px;
        background: var(--header-bg);
        box-shadow: 0 8px 30px rgba(90, 38, 16, .1);
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 20px
    }

    .nav-left {
        display: flex;
        align-items: center;
        gap: 16px
    }

    .brand {
        display: flex;
        align-items: center
    }

    .brand-badge {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--brand-brown);
        display: grid;
        place-items: center;
        box-shadow: 0 4px 14px rgba(90, 38, 16, .25)
    }

    .brand-logo {
        width: 40px;
        height: 40px;
        color: var(--brand-gold);
        flex-shrink: 0
    }

    .loc-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 34px;
        min-width: 190px;
        padding: 0 20px;
        height: 56px;
        border-radius: 18px;
        background: var(--chip);
        font-weight: 800;
        font-size: 16px
    }

    .nav-links {
        justify-self: center;
        display: flex;
        align-items: center;
        gap: 34px;
        list-style: none
    }

    .nav-links a {
        font-size: 16px;
        font-weight: 700;
        padding: 8px 0;
        transition: color .3s
    }

    .nav-links a:hover, .nav-links a.active {
        color: var(--brand-red)
    }

    [data-theme="dark"] .nav-links a:hover, [data-theme="dark"] .nav-links a.active {
        color: var(--brand-gold)
    }

    .nav-actions {
        justify-self: end;
        display: flex;
        align-items: center;
        gap: 12px
    }

    .icon-button {
        width: 54px;
        height: 54px;
        border: 0;
        border-radius: 50%;
        background: var(--chip);
        display: grid;
        place-items: center;
        font-size: 21px;
        transition: .3s
    }

    .icon-button:hover {
        background: rgba(245, 163, 26, .3);
        transform: translateY(-2px)
    }

    .theme-toggle {
        position: relative
    }

    .theme-toggle .sun, .theme-toggle .moon {
        position: absolute;
        transition: transform .4s, opacity .3s
    }

    .theme-toggle .moon {
        opacity: 0;
        transform: rotate(-80deg) scale(.4)
    }

    [data-theme="dark"] .theme-toggle .sun {
        opacity: 0;
        transform: rotate(80deg) scale(.4)
    }

    [data-theme="dark"] .theme-toggle .moon {
        opacity: 1;
        transform: none
    }

    .cart-nav {
        position: relative
    }

    .cart-count {
        position: absolute;
        top: -4px;
        right: -4px;
        width: 22px;
        height: 22px;
        background: var(--brand-red);
        color: #fff;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 11px;
        font-weight: 900
    }

    .cart-count[hidden] {
        display: none !important
    }

    .hamburger {
        display: none
    }

    .brand-logo-img {
        width: 68px;
        height: 68px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(231, 140, 8, .35));
        transition: transform .5s cubic-bezier(.2, .7, .2, 1)
    }

    .brand:hover .brand-logo-img {
        transform: rotate(25deg) scale(1.08)
    }

    .footer-logo-img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        margin: 0 auto 8px;
        filter: drop-shadow(0 0 14px rgba(245, 163, 26, .7));
        animation: logoFloat 4s ease-in-out infinite alternate
    }

    @keyframes logoFloat {
        to {
            transform: translateY(-6px) rotate(6deg)
        }
    }

    @media (max-width: 600px) {
        .brand-logo-img {
            width: 52px;
            height: 52px
        }
    }/* ===== PREMIUM ANIMATED HEADER ===== */

    header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        width: 100%;
        isolation: auto
    }

    .navbar {
        border-radius: 0 !important;
        overflow: visible;
        box-shadow: 0 8px 28px rgba(90, 38, 16, .10);
        transition: height .35s ease, background .35s ease, box-shadow .35s ease
    }

    .navbar::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 2px;
        pointer-events: none;
        background: linear-gradient(90deg, transparent, var(--brand-yellow), #fff0b0, var(--brand-yellow), transparent);
        background-size: 220% 100%;
        animation: headerShimmer 5s linear infinite
    }

    .navbar.is-scrolled {
        box-shadow: 0 12px 32px rgba(55, 25, 8, .16)
    }

    .navbar::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(245, 163, 26, .45), transparent);
        pointer-events: none
    }

    @keyframes headerShimmer {
        0% {
            background-position:200% 0
        }

        100% {
            background-position: -20% 0
        }
    }

    .brand-logo-img {
        animation: brandEnter .8s cubic-bezier(.2, .8, .2, 1) both
    }

    @keyframes brandEnter {
        from {
            opacity: 0;
            transform:translateY(-12px) rotate(-12deg) scale(.85)
        }

        to {
            opacity: 1;
            transform: translateY(0) rotate(0) scale(1)
        }
    }

    .loc-pill {
        transition: transform .3s ease, background .3s ease, box-shadow .3s ease;
        border: 1px solid transparent
    }

    .loc-pill:hover {
        transform: translateY(-2px);
        background: rgba(245, 163, 26, .13);
        box-shadow: 0 7px 18px rgba(90, 38, 16, .08)
    }

    .nav-links {
        gap: clamp(16px, 2.2vw, 34px)
    }

    .nav-links a {
        position: relative;
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        transition: color .25s ease, transform .25s ease
    }

    .nav-links a::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 3px;
        height: 2px;
        border-radius: 0;
        background: linear-gradient(90deg, var(--brand-yellow), var(--brand-red));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .3s cubic-bezier(.2, .7, .2, 1)
    }

    .nav-links a:hover {
        transform: translateY(-2px)
    }

    .nav-links a:hover::after, .nav-links a.active::after {
        transform: scaleX(1)
    }

    .icon-button {
        position: relative;
        overflow: hidden;
        border-radius: 0 !important;
        border: 1px solid var(--border);
        background: var(--chip);
        transition: transform .28s cubic-bezier(.2, .7, .2, 1), background .28s ease, border-color .28s ease, box-shadow .28s ease
    }

    .icon-button::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(245, 163, 26, .24), transparent 65%);
        opacity: 0;
        transition: opacity .25s ease
    }

    .icon-button:hover {
        transform: translateY(-3px);
        border-color: rgba(245, 163, 26, .55);
        background: var(--surface-strong);
        box-shadow: 0 7px 18px rgba(90, 38, 16, .10)
    }

    .icon-button:hover::before {
        opacity: 1
    }

    .icon-button:active {
        transform: translateY(0) scale(.94)
    }

    .icon-button svg {
        position: relative;
        z-index: 1;
        width: 21px;
        height: 21px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        transition: transform .35s cubic-bezier(.2, .7, .2, 1), color .25s ease
    }

    .icon-button:hover svg {
        transform: scale(1.1) rotate(-5deg);
        color: var(--brand-red)
    }

    [data-theme="dark"] .icon-button:hover svg {
        color: var(--brand-gold)
    }

    .theme-toggle .sun, .theme-toggle .moon {
        display: grid;
        place-items: center;
        inset: 0
    }

    .theme-toggle .sun svg, .theme-toggle .moon svg {
        width: 21px;
        height: 21px
    }

    .cart-count {
        min-width: 17px !important;
        width: auto !important;
        height: 17px !important;
        padding: 0 4px !important;
        border-radius: 999px !important;
        background: #F5A31A !important;
        color: #3b2205 !important;
        font-size: 9px !important;
        line-height: 1;
        box-shadow: 0 0 0 2px var(--header-bg);
        animation: countPop .35s ease both
    }

    @keyframes countPop {
        0% {
            transform:scale(.5)
        }

        70% {
            transform:scale(1.15)
        }

        100% {
            transform: scale(1)
        }
    }

    .hamburger {
        border-radius: 0 !important
    }

    .hamburger svg {
        transition: transform .3s ease
    }

    .hamburger[aria-expanded="true"] svg {
        transform: rotate(90deg)
    }

    @media (max-width: 900px) {
        .nav-links {
            border-radius: 0 !important;
            border: 1px solid var(--border);
            left: 0;
            right: 0;
            top: 100%;
            padding: 12px 20px;
            box-shadow:0 18px 30px rgba(40, 20, 8, .14)
        }

        .nav-links a {
            width: 100%;
            border-bottom:1px solid var(--border)
        }

        .nav-links li:last-child a {
            border-bottom:0
        }

        .nav-links a::after {
            bottom: 0;
            right: auto;
            width: 38px
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .navbar::before, .brand-logo-img {
            animation: none !important
        }
    }/* ===== 04. BUTTONS ===== */

    .btn {
        border: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding: 13px 25px;
        border-radius: 50px;
        font-weight: 1000;
        font-size: 15px;
        transition: transform .3s, box-shadow .3s
    }

    .btn-primary {
        color: #48200A;
        background: linear-gradient(120deg, #F5B52E, #F5A31A, #F18B12);
        box-shadow: 0 8px 24px rgba(245, 163, 26, .28);
        position: relative;
        overflow: hidden
    }

    .btn-primary::before {
        content: "";
        position: absolute;
        inset: 0;
        transform: translateX(-120%) skewX(-25deg);
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .45), transparent);
        transition: transform .65s
    }

    .btn-primary:hover::before {
        transform: translateX(120%) skewX(-25deg)
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(245, 163, 26, .4)
    }/* ===== 05. HERO (butun ekran) ===== */

    .hero-screen {
        position: relative;
        z-index: 1;
        height: calc(100svh - var(--header-h) + 32px);
        min-height: 560px;
        margin-top: -32px
    }

    .hs {
        position: relative;
        height: 100%;
        width: 100%;
        overflow: hidden;
        background: #160c07;
        isolation: isolate;
        --delay: 6000ms
    }

    .hs-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1.1s ease, visibility 1.1s;
        overflow: hidden
    }

    .hs-slide.active {
        opacity: 1;
        visibility: visible;
        z-index: 1
    }

    .hs-bg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.15)
    }

    .hs-slide.active .hs-bg {
        transform: scale(1);
        transition: transform 7s cubic-bezier(.2, .6, .2, 1)
    }

    .hs-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(35, 15, 6, .65), rgba(35, 15, 6, .25) 55%, transparent 85%), linear-gradient(0deg, rgba(35, 15, 6, .5), transparent 45%)
    }

    .hs-text {
        position: absolute;
        z-index: 2;
        left: var(--pad);
        top: 50%;
        transform: translateY(-45%);
        width: min(680px, 88%);
        color: #fff
    }

    .hs-text h1 {
        font-size: clamp(34px, 5.4vw, 70px);
        font-weight: 1000;
        line-height: 1.08;
        margin-bottom: 18px;
        text-shadow: 0 4px 24px rgba(0, 0, 0, .3)
    }

    .hs-text p {
        font-size: clamp(14px, 1.6vw, 19px);
        font-weight: 700;
        max-width: 540px;
        color: #FFF5E6
    }

    .hs-text h1, .hs-text p {
        opacity: 0;
        transform: translateY(12px);
        filter: blur(2px)
    }

    .hs-slide.active .hs-text h1 {
        animation: hsUp .28s .03s ease-out forwards
    }

    .hs-slide.active .hs-text p {
        animation: hsUp .28s .08s ease-out forwards
    }

    @keyframes hsUp {
        to {
            opacity: 1;
            transform: none;
            filter: blur(0)
        }
    }

    .hs-controls {
        position: absolute;
        z-index: 5;
        left: var(--pad);
        bottom: 56px;
        display: flex;
        gap: 12px
    }

    .hs-arrow, .hs-more {
        border: 0;
        background: #FFF8F0;
        color: var(--brand-brown);
        height: 50px;
        border-radius: 16px;
        font-weight: 900;
        font-size: 15px;
        display: grid;
        place-items: center;
        transition: transform .3s, background .3s
    }

    .hs-arrow {
        width: 50px;
        font-size: 22px
    }

    .hs-more {
        padding: 0 80px
    }

    .hs-arrow:hover, .hs-more:hover {
        background: var(--brand-yellow);
        transform: translateY(-3px)
    }

    .hs-more.swap {
        animation: hsSwap .5s ease
    }

    @keyframes hsSwap {
        from {
            opacity: 0;
            transform:translateY(10px)
        }

        to {
            opacity: 1;
            transform: none
        }
    }

    .hs-thumbs {
        position: absolute;
        z-index: 5;
        right: var(--pad);
        bottom: 56px;
        display: flex;
        gap: 14px
    }

    .hs-thumb {
        position: relative;
        width: 88px;
        height: 88px;
        padding: 0;
        border: 2px solid transparent;
        border-radius: 24px;
        overflow: hidden;
        background: #F5A31A;
        opacity: .8;
        transition: transform .4s, opacity .4s, border-color .4s
    }

    .hs-thumb img,
    .hs-thumb video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none
    }

    .hs-thumb:hover {
        transform: translateY(-4px);
        opacity: 1
    }

    .hs-thumb.active {
        border-color: #fff;
        opacity: 1;
        transform: scale(1.06)
    }

    .hs-thumb.active::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 4px;
        background: var(--brand-yellow);
        animation: hsBar var(--delay) linear forwards
    }

    @keyframes hsBar {
        from {
            width:0
        }

        to {
            width: 100%
        }
    }/* ===== 06. INTRO ===== */

    .intro {
        padding: 70px 0 20px
    }

    .intro-card {
        background: var(--surface);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 35px;
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 35px;
        align-items: center;
        box-shadow: var(--shadow)
    }

    .intro-card h2 {
        font-size: clamp(26px, 4vw, 38px);
        font-weight: 1000;
        line-height: 1.2;
        margin-bottom: 15px
    }

    .intro-card p {
        color: var(--text-muted)
    }

    .intro-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px
    }

    .stat {
        background: rgba(245, 163, 26, .12);
        border: 1px solid var(--border);
        border-radius: 17px;
        padding: 20px
    }

    .stat strong {
        display: block;
        color: var(--brand-red);
        font-size: 27px;
        font-weight: 1000
    }

    [data-theme="dark"] .stat strong {
        color: var(--brand-gold)
    }

    .stat span {
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 800
    }/* ===== 07. CATALOG ===== */

    .catalog-tools {
        max-width: 480px;
        margin: 0 auto 35px;
        position: relative
    }

    .search-input {
        width: 100%;
        padding: 16px 22px 16px 52px;
        border: 1px solid var(--border);
        border-radius: 50px;
        background: var(--surface);
        color: var(--text);
        font-size: 15px;
        font-weight: 700;
        outline: none;
        transition: .3s
    }

    .search-input:focus {
        border-color: var(--brand-yellow);
        box-shadow: var(--glow)
    }

    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 19px
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px
    }

    .product-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform .4s, box-shadow .4s
    }

    .product-card:hover {
        transform: translateY(-9px);
        box-shadow: var(--glow), var(--shadow)
    }

    .product-image {
        height: 240px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #F5A31A, #8E1B12)
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s
    }

    .product-card:hover .product-image img {
        transform: scale(1.08)
    }

    .product-label {
        position: absolute;
        top: 14px;
        left: 14px;
        background: var(--brand-yellow);
        color: var(--brand-brown);
        font-weight: 1000;
        font-size: 11px;
        padding: 6px 12px;
        border-radius: 30px
    }

    .product-body {
        padding: 22px
    }

    .product-body h3 {
        font-size: 21px;
        font-weight: 1000;
        margin-bottom: 7px
    }

    .product-body p {
        color: var(--text-muted);
        font-size: 14px;
        min-height: 45px;
        margin-bottom: 15px
    }

    .product-price {
        font-size: 21px;
        font-weight: 1000;
        color: var(--brand-red)
    }

    [data-theme="dark"] .product-price {
        color: var(--brand-gold)
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 15px
    }

    .quantity {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(245, 163, 26, .12);
        padding: 5px;
        border-radius: 50px
    }

    .quantity button {
        width: 29px;
        height: 29px;
        border: 0;
        border-radius: 50%;
        background: var(--surface-strong);
        font-size: 17px;
        font-weight: 900
    }

    .quantity span {
        min-width: 15px;
        text-align: center;
        font-weight: 1000
    }

    .add-cart {
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #F5B52E, #F5A31A);
        color: #48200A;
        font-size: 22px;
        font-weight: 900;
        transition: .3s
    }

    .add-cart:hover {
        transform: rotate(90deg) scale(1.08);
        box-shadow: var(--glow)
    }

    .empty-products {
        grid-column: 1/-1;
        text-align: center;
        padding: 50px 20px;
        color: var(--text-muted);
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        font-weight: 800
    }/* ===== 08. GALLERY ===== */

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: 190px;
        gap: 15px
    }

    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        cursor: pointer;
        background: linear-gradient(135deg, #F5A31A, #8E1B12)
    }

    .gallery-item:nth-child(1), .gallery-item:nth-child(5) {
        grid-row: span 2
    }

    .gallery-item:nth-child(3) {
        grid-column: span 2
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s
    }

    .gallery-item:hover img {
        transform: scale(1.1)
    }

    .gallery-item::after {
        content: "Ko'rish ↗";position:absolute;inset:0;display:grid;place-items:center;color:#fff;font-weight:1000;background:rgba(30,12,5,.4);opacity:0;transition:.3s}
          .gallery-item:hover::after{opacity:1}

          /* ===== 09. LIGHTBOX ===== */

          /* ===== 10. ABOUT (Kulcha Editorial Story) ===== */
          .story-section{padding:clamp(68px,8vw,112px) 0}
          .story-grid{display:grid;grid-template-columns:minmax(0,1.02fr) minmax(0,.98fr);gap:clamp(42px,6.5vw,92px);align-items:center}
          .story-visual{position:relative;padding:24px 36px 86px 26px}
          .story-main-frame{position:relative;overflow:hidden;border-radius:6px;aspect-ratio:4/3.65;background:#E8DFD1;box-shadow:0 26px 60px -34px rgba(56,28,12,.38)}
          .story-main-frame img{width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.7,.2,1)}
          .story-visual:hover .story-main-frame img{transform:scale(1.03)}
          .story-seal{position:absolute;top:0;left:0;z-index:3;width:124px;padding:14px 10px 12px;background:#FBF7F0;
            border:1px solid rgba(90,38,16,.14);box-shadow:0 16px 32px -18px rgba(48,24,10,.34);transform:rotate(-7deg);
            display:flex;flex-direction:column;align-items:center;gap:7px;text-align:center;color:#5A2610}
          .story-seal svg{width:30px;height:30px;color:#8E1B12}
          .story-seal span{font-family:'DM Sans','Nunito',sans-serif;font-size:8.5px;font-weight:700;letter-spacing:.15em;line-height:1.45;text-transform:uppercase;color:#6E4B3A}
          .story-small{position:absolute;right:0;bottom:8px;z-index:3;width:43%;max-width:240px;aspect-ratio:4/4.3;
            padding:9px;background:#FFFDF9;box-shadow:0 24px 48px -20px rgba(40,18,8,.42);transform:rotate(5deg);
            transition:transform .45s cubic-bezier(.2,.7,.2,1)}
          .story-visual:hover .story-small{transform:rotate(3deg) translateY(-4px)}
          .story-small img{width:100%;height:100%;object-fit:cover}
          .story-caption{position:absolute;left:24px;bottom:14px;max-width:48%;line-height:1.35;font-family:'Playfair Display',Georgia,serif;font-style:italic;
            font-size:clamp(14px,1.25vw,16.5px);color:#8C6E5A;transform:rotate(-3.5deg);letter-spacing:.01em}
          .story-copy{min-width:0;max-width:520px}
          .story-eyebrow{display:inline-block;font-family:'DM Sans','Nunito',sans-serif;font-size:11.5px;font-weight:700;
            letter-spacing:.22em;text-transform:uppercase;color:#8E1B12;margin-bottom:20px}
          .story-copy h2{font-family:'Playfair Display',Georgia,serif;font-weight:500;font-size:clamp(36px,4.5vw,56px);
            line-height:1.08;letter-spacing:-.02em;color:#2E1B12;margin-bottom:26px}
          .story-copy h2 em{display:block;font-style:italic;color:#8E1B12;font-weight:500}
          .story-copy p{font-family:'DM Sans','Nunito',sans-serif;font-size:15.5px;line-height:1.82;color:#6D5B4E;margin-bottom:18px;font-weight:400}
          .story-signature{display:flex;align-items:center;gap:22px;margin-top:34px;padding-top:22px;border-top:1px solid rgba(90,38,16,.1)}
          .story-signature>span{font-size:13px;color:#8C7666;font-weight:500}
          .story-brand{display:inline-flex;flex-direction:column;align-items:center;line-height:1}
          .story-brand-name{font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:32px;font-weight:500;color:#7C2D12;letter-spacing:-.02em}
          .story-brand-sub{font-family:'DM Sans','Nunito',sans-serif;font-size:8.5px;font-weight:700;letter-spacing:.26em;color:#9A7F6E;margin-top:3px;text-transform:uppercase}
          @media (max-width:900px){
            .story-grid{grid-template-columns:1fr;gap:34px}
            .story-visual{padding:16px 14px 56px 14px;max-width:520px;margin-inline:auto;width:100%}
            .story-seal{width:96px;padding:11px 8px 9px;top:-4px;left:2px}
            .story-seal svg{width:24px;height:24px}
            .story-seal span{font-size:7.5px}
            .story-small{width:42%;right:2px;bottom:4px;padding:6px}
            .story-caption{left:14px;bottom:10px;font-size:15px}
            .story-copy{max-width:none}
          }
          .kulcha-atmo{display:grid;grid-template-columns:1fr 1fr;min-height:clamp(440px,52vh,540px);height:auto;background:#4D2117;color:#F8EFE4;overflow:hidden}
          .kulcha-atmo-photo{position:relative;min-height:100%;height:100%;overflow:hidden;background:#2C120B}
          .kulcha-atmo-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .9s cubic-bezier(.2,.7,.2,1)}
          .kulcha-atmo:hover .kulcha-atmo-photo img{transform:scale(1.035)}
          .kulcha-atmo-copy{position:relative;display:flex;flex-direction:column;justify-content:center;padding:clamp(32px,4vw,56px) clamp(28px,4.5vw,68px)}
          .kulcha-atmo-ornament{position:absolute;top:22px;right:24px;width:36px;height:36px;color:rgba(248,225,190,.42);pointer-events:none}
          .kulcha-atmo-eyebrow{font-family:'DM Sans','Nunito',sans-serif;font-size:10.5px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:rgba(248,225,190,.72);margin-bottom:14px}
          .kulcha-atmo-copy h2{font-family:'Playfair Display',Georgia,serif;font-weight:500;font-size:clamp(30px,3.6vw,46px);line-height:1.08;letter-spacing:-.02em;color:#FFF9F0;margin-bottom:16px}
          .kulcha-atmo-copy h2 em{display:block;font-style:italic;color:#F3DFC1;font-weight:400}
          .kulcha-atmo-copy p{max-width:420px;font-family:'DM Sans','Nunito',sans-serif;font-size:14.5px;line-height:1.7;color:rgba(248,239,228,.76);margin-bottom:24px}
          .kulcha-atmo-btn{display:inline-flex;align-items:center;gap:10px;align-self:flex-start;padding:12px 24px;border:1px solid rgba(248,225,190,.36);color:#FFF9F0;font-family:'DM Sans','Nunito',sans-serif;font-size:13px;font-weight:600;letter-spacing:.02em;transition:background .25s,border-color .25s,transform .2s}
          .kulcha-atmo-btn:hover{background:rgba(248,225,190,.12);border-color:rgba(248,225,190,.7);transform:translateY(-2px)}
          .kulcha-atmo-btn svg{width:14px;height:14px}
          .kulcha-atmo-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:clamp(24px,3.5vw,42px);padding-top:14px;border-top:1px solid rgba(248,225,190,.16);font-family:'DM Sans','Nunito',sans-serif;font-size:9.5px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:rgba(248,225,190,.55)}
          @media (max-width:900px){
            .kulcha-atmo{grid-template-columns:1fr;height:auto}
            .kulcha-atmo-photo{aspect-ratio:4/3}
            .kulcha-atmo-copy{padding:32px 20px 28px}
            .kulcha-atmo-ornament{width:30px;height:30px;top:16px;right:16px}
            .kulcha-atmo-foot{margin-top:26px;font-size:9px}
          }
          .kulcha-showcase{padding:clamp(48px,6vw,84px) 0 clamp(32px,4.5vw,60px)}
          .ks-grid{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);gap:clamp(32px,5vw,76px);align-items:center}
          .ks-copy{min-width:0}
          .ks-eyebrow{display:inline-flex;align-items:center;gap:8px;font-family:'DM Sans','Nunito',sans-serif;font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#8E1B12;margin-bottom:22px}
          .ks-eyebrow::before{content:"";width:6px;height:6px;border-radius:50%;background:#8E1B12;flex:none}
          .ks-copy h2{font-family:'Playfair Display',Georgia,serif;font-weight:500;font-size:clamp(38px,5vw,64px);line-height:1.04;letter-spacing:-.025em;color:#2E1B12;margin-bottom:22px}
          .ks-copy h2 em{display:block;font-style:italic;color:#8E1B12;font-weight:400}
          .ks-copy p{max-width:440px;font-family:'DM Sans','Nunito',sans-serif;font-size:15px;line-height:1.78;color:#6D5B4E;margin-bottom:12px}
          .ks-copy .ks-sub{font-weight:600;color:#482512;margin-bottom:28px}
          .ks-actions{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
          .ks-btn-primary{display:inline-flex;align-items:center;gap:12px;padding:15px 28px;background:#4D2117;color:#FFF9F0;font-family:'DM Sans','Nunito',sans-serif;font-size:13.5px;font-weight:700;letter-spacing:.02em;transition:background .25s,transform .2s}
          .ks-btn-primary:hover{background:#3A1710;transform:translateY(-2px)}
          .ks-btn-link{display:inline-flex;align-items:center;gap:8px;font-family:'DM Sans','Nunito',sans-serif;font-size:13.5px;font-weight:700;color:#4D2117;padding:8px 2px;border-bottom:1px solid rgba(77,33,23,.28);transition:border-color .2s,color .2s}
          .ks-btn-link:hover{color:#8E1B12;border-color:#8E1B12}
          .ks-visual{position:relative;min-width:0}
          .ks-arch{position:relative;overflow:hidden;border-radius:220px 14px 14px 14px;aspect-ratio:4/3.55;background:#26130B;box-shadow:0 28px 60px -34px rgba(56,28,12,.42);isolation:isolate}
          .ks-track{display:flex;width:100%;height:100%;transition:transform 1.05s cubic-bezier(.19,1,.22,1);will-change:transform}
          .ks-arch .ks-track img{
            flex:0 0 100%;width:100%;height:100%;object-fit:cover;display:block;
            transform:scale(1.12);
            filter:brightness(.86) blur(2.5px);
            transition:transform 1.3s cubic-bezier(.19,1,.22,1),filter 1.0s cubic-bezier(.19,1,.22,1);
          }
          .ks-arch .ks-track img.is-active{
            transform:scale(1);
            filter:brightness(1) blur(0);
          }
          .ks-arch:hover .ks-track img.is-active{transform:scale(1.035);transition-duration:.85s}
          .ks-arch-grad{position:absolute;inset:0;z-index:1;background:linear-gradient(180deg,transparent 56%,rgba(28,12,6,.58) 100%);pointer-events:none}
          .ks-num b{display:inline-block;transition:transform .32s cubic-bezier(.19,1,.22,1),opacity .26s ease}
          .ks-num b.roll-out-up{transform:translate3d(0,-9px,0);opacity:0}
          .ks-num b.roll-out-down{transform:translate3d(0,9px,0);opacity:0}
          .ks-tabs{position:relative}
          .ks-tabs button{position:relative;border-bottom-color:transparent!important;transition:color .35s ease}
          .ks-tab-line{
            position:absolute;left:0;bottom:0;height:1.8px;border-radius:2px;background:#4D2117;
            pointer-events:none;
            transition:transform .58s cubic-bezier(.19,1,.22,1),width .58s cubic-bezier(.19,1,.22,1);
          }
          .ks-badge{transition:transform .75s cubic-bezier(.19,1,.22,1),box-shadow .5s ease}
          .ks-badge.is-nudged{transform:rotate(-1deg) scale(1.04)}
          .ks-arrows button{transition:background .28s ease,color .28s ease,transform .28s cubic-bezier(.19,1,.22,1),border-color .28s ease}
          .ks-arrows button:active{transform:scale(.9)}
          .ks-arch-brand{position:absolute;left:34px;bottom:22px;z-index:2;color:#FFF9F0;line-height:1}
          .ks-arch-brand strong{display:block;font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:clamp(28px,3.2vw,42px);font-weight:500;letter-spacing:-.02em}
          .ks-arch-brand small{display:block;font-family:'DM Sans','Nunito',sans-serif;font-size:9px;font-weight:700;letter-spacing:.28em;opacity:.85;margin-top:4px}
          .ks-badge{position:absolute;left:-34px;bottom:146px;z-index:3;width:96px;height:96px;border-radius:50%;background:#FAF4EA;border:1px solid rgba(90,38,16,.14);box-shadow:0 16px 32px -14px rgba(48,24,10,.32);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;text-align:center;color:#5A2610;transform:rotate(-8deg)}
          .ks-badge span{font-family:'DM Sans','Nunito',sans-serif;font-size:7.5px;font-weight:800;letter-spacing:.14em;line-height:1.3;text-transform:uppercase;color:#7A5B47}
          .ks-badge svg{width:16px;height:16px;color:#8E1B12}
          .ks-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid rgba(90,38,16,.12)}
          .ks-num{font-family:'DM Sans','Nunito',sans-serif;font-size:12px;font-weight:800;color:#482512;letter-spacing:.06em}
          .ks-num span{color:#9C8778;font-weight:600}
          .ks-tabs{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
          .ks-tabs button{border:0;background:transparent;padding:4px 0;font-family:'DM Sans','Nunito',sans-serif;font-size:12.5px;font-weight:700;color:#9C8778;border-bottom:1.5px solid transparent;transition:color .2s,border-color .2s}
          .ks-tabs button.active{color:#4D2117;border-bottom-color:#4D2117}
          .ks-arrows{display:flex;align-items:center;gap:6px}
          .ks-arrows button{width:32px;height:32px;border-radius:50%;border:1px solid rgba(90,38,16,.14);background:transparent;color:#4D2117;display:grid;place-items:center;font-size:16px;transition:background .2s,color .2s}
          .ks-arrows button:hover{background:#4D2117;color:#FFF9F0}
          @media (max-width:900px){
            .ks-grid{grid-template-columns:1fr;gap:28px}
            .ks-arch{border-radius:120px 14px 14px 14px;aspect-ratio:4/3.3}
            .ks-arch-brand{left:22px;bottom:18px}
            .ks-badge{left:10px;bottom:118px;width:78px;height:78px}
            .ks-badge span{font-size:6.5px}
            .ks-tabs{gap:10px}
          }
          .findus-ed{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(32px,6vw,96px);align-items:center;margin-bottom:clamp(34px,4.5vw,56px)}
          .findus-ed-eyebrow{display:inline-block;font-family:'DM Sans','Nunito',sans-serif;font-size:11px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:#8E1B12;margin-bottom:18px}
          .findus-ed-title{font-family:'Playfair Display',Georgia,serif;font-weight:500;font-size:clamp(38px,5vw,64px);line-height:1.04;letter-spacing:-.025em;color:#2E1B12;margin-bottom:20px}
          .findus-ed-sub{max-width:420px;font-family:'DM Sans','Nunito',sans-serif;font-size:15px;line-height:1.75;color:#6D5B4E;margin-bottom:28px}
          .findus-ed-actions{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
          .findus-ed-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 26px;font-family:'DM Sans','Nunito',sans-serif;font-size:13.5px;font-weight:700;transition:background .2s,border-color .2s,transform .2s}
          .findus-ed-btn.primary{background:#4D2117;color:#FFF9F0}
          .findus-ed-btn.primary:hover{background:#3A1710;transform:translateY(-2px)}
          .findus-ed-btn.outline{border:1px solid rgba(77,33,23,.28);color:#4D2117;background:transparent}
          .findus-ed-btn.outline:hover{background:rgba(77,33,23,.06);border-color:#4D2117;transform:translateY(-2px)}
          .findus-ed-details{display:grid;gap:28px}
          .findus-ed-item{display:flex;align-items:flex-start;gap:16px}
          .findus-ed-item svg{width:20px;height:20px;flex:0 0 20px;color:#8C6E5A;margin-top:2px}
          .findus-ed-label{display:block;font-family:'DM Sans','Nunito',sans-serif;font-size:10.5px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#8C6E5A;margin-bottom:5px}
          .findus-ed-val{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-family:'DM Sans','Nunito',sans-serif;font-size:17px;font-weight:600;color:#2E1B12;line-height:1.35}
          .findus-ed-val a{color:#2E1B12;transition:color .2s}
          .findus-ed-val a:hover{color:#8E1B12}
          .findus-ed-note{display:block;font-size:13.5px;color:#8C7666;margin-top:4px;font-weight:500}
          .findus-inner.is-editorial{display:block}
          .findus-inner.is-editorial .findus-map{width:100%;aspect-ratio:16/6.6;min-height:360px}
          @media (max-width:900px){
            .findus-ed{grid-template-columns:1fr;gap:28px;margin-bottom:28px}
            .findus-inner.is-editorial .findus-map{aspect-ratio:4/3.6;min-height:300px}
          }
          /* Minimalist feature strip, promo & footer */
          .kulcha-strip{border-top:1px solid rgba(90,38,16,.1);border-bottom:1px solid rgba(90,38,16,.1);background:rgba(255,252,246,.55);padding:18px 0}
          .kulcha-strip-inner{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap}
          .kulcha-strip-item{display:inline-flex;align-items:center;gap:10px;font-family:'DM Sans','Nunito',sans-serif;font-size:13.5px;font-weight:600;color:#4D2117;letter-spacing:.01em}
          .kulcha-strip-item svg{width:19px;height:19px;color:#8E1B12;flex:none}
          .kulcha-strip-star{color:rgba(142,27,18,.35);font-size:12px}
          @media(max-width:760px){.kulcha-strip-inner{justify-content:center;gap:12px 18px}.kulcha-strip-star{display:none}.kulcha-strip-item{font-size:12.5px}}
          .promo-banner{background:#4D2117!important;color:#FFF9F0!important;border:1px solid rgba(243,223,193,.18)!important;border-radius:20px!important;box-shadow:0 20px 44px -32px rgba(40,16,8,.55)!important}
          .promo-eyebrow{background:rgba(243,223,193,.14)!important;color:#F3DFC1!important;letter-spacing:.2em!important;font-size:10.5px!important}
          .promo-banner h2{font-family:'Playfair Display',Georgia,serif!important;font-weight:500!important;letter-spacing:-.015em!important}
          .promo-banner p{color:rgba(248,239,228,.75)!important}
          .promo-pct{background:rgba(243,223,193,.12)!important;border:1px solid rgba(243,223,193,.24)!important;color:#F3DFC1!important;font-family:'Playfair Display',Georgia,serif!important;font-weight:500!important}
          .promo-timer{background:rgba(255,255,255,.08)!important;border:1px solid rgba(243,223,193,.22)!important;color:#FFF9F0!important}
          .footer.is-minimal{background:#3A180F!important;color:#F8EFE4!important;margin-top:0!important;padding:56px 0 32px!important}
          .footer.is-minimal .footer-wave{display:none!important}
          .fmin-top{display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;padding-bottom:32px;border-bottom:1px solid rgba(243,223,193,.14)}
          .fmin-brand{display:inline-flex;flex-direction:column;line-height:1}
          .fmin-brand strong{font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:34px;font-weight:500;color:#FFF9F0}
          .fmin-brand small{font-family:'DM Sans','Nunito',sans-serif;font-size:9px;font-weight:700;letter-spacing:.28em;color:rgba(243,223,193,.62);margin-top:4px}
          .fmin-tagline{font-family:'Playfair Display',Georgia,serif;font-style:italic;font-size:18px;color:rgba(248,239,228,.78)}
          .fmin-social{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
          .fmin-social a{display:inline-flex;align-items:center;gap:8px;padding:9px 15px;border:1px solid rgba(243,223,193,.22);border-radius:999px;color:#FFF9F0;font-size:13px;font-weight:600;transition:background .2s,border-color .2s}
          .fmin-social a:hover{background:rgba(243,223,193,.12);border-color:rgba(243,223,193,.55)}
          .fmin-bottom{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-top:22px;font-size:12.5px;color:rgba(248,239,228,.62)}
          .fmin-bottom>span{line-height:1.45}
          .fmin-links{display:flex;align-items:center;gap:18px;flex-wrap:wrap}
          .fmin-links a{color:rgba(248,239,228,.72);transition:color .2s}
          .fmin-links a:hover{color:#F3DFC1}
          .footer.is-minimal .back-top{background:transparent;border:1px solid rgba(243,223,193,.24);color:#FFF9F0;padding:8px 15px;border-radius:999px;font-size:12px;font-weight:600}
          .footer.is-minimal .back-top:hover{background:rgba(243,223,193,.12)}
          /* Minimalist Gallery (rectangular editorial frames) & Profile overrides */
          #gallery .section-heading h2{font-family:'Playfair Display',Georgia,serif;font-weight:500;letter-spacing:-.02em;color:#2E1B12}
          #gallery .section-heading .eyebrow{background:transparent;padding:0;font-size:11px;letter-spacing:.22em;color:#8E1B12;margin-bottom:12px}
          #gallery .gallery-grid{gap:16px!important}
          #gallery .gallery-item,#gallery .gallery-item:nth-child(1),#gallery .gallery-item:nth-child(3),#gallery .gallery-item:nth-child(5){padding:0!important;background:transparent!important;border-radius:6px!important;box-shadow:none!important;border:0!important;transition:transform .3s ease!important}
          #gallery .gallery-item:hover{transform:translateY(-2px)!important;box-shadow:none!important}
          #gallery .gallery-item img{border-radius:0!important}
          #gallery .gallery-item::after{inset:0!important;opacity:0!important;background:rgba(46,27,18,.14)!important;transition:opacity .3s ease!important}
          #gallery .gallery-item:hover::after{opacity:1!important}
          @media(max-width:900px){
            #profile .prof-head h2{font-family:'Playfair Display',Georgia,serif;font-weight:500;font-size:30px;color:#2E1B12}
            #profile .prof-pill{background:rgba(255,252,247,.8);border:1px solid rgba(90,38,16,.12);color:#6D5B4E;font-size:10.5px;letter-spacing:.14em;text-transform:uppercase;padding:6px 12px}
          }
          .about-point p{margin:0;color:var(--text)}

          /* ===== 11. CART ===== */
          .cart-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);z-index:1500;opacity:0;pointer-events:none;transition:opacity .4s}
          .cart-overlay.open{opacity:1;pointer-events:auto}
          .cart-panel{position:fixed;top:0;right:0;width:100%;max-width:420px;height:100vh;background:var(--bg);z-index:1600;transform:translateX(100%);transition:transform .5s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;box-shadow:-10px 0 40px rgba(0,0,0,.2);border-left:1px solid var(--border)}
          .cart-panel.open{transform:none}
          .cart-header{display:flex;justify-content:space-between;align-items:center;padding:24px;border-bottom:1px solid var(--border)}
          .cart-header h3{font-size:1.4rem}
          .cart-close{width:40px;height:40px;border:0;border-radius:50%;background:var(--surface-strong);display:flex;align-items:center;justify-content:center;font-size:1.4rem;transition:.3s}
          .cart-close:hover{background:var(--brand-yellow);color:var(--brand-brown);transform:rotate(90deg)}
          .cart-items{flex:1;overflow-y:auto;padding:16px 24px}
          .cart-empty{text-align:center;padding:60px 20px;color:var(--text-muted)}
          .empty-icon{font-size:60px;opacity:.5;margin-bottom:10px}
          .cart-item{display:flex;gap:12px;padding:16px 0;border-bottom:1px solid var(--border);align-items:center}
          .cart-item-img{width:64px;height:64px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,var(--brand-yellow),var(--brand-gold))}
          .cart-item-img img{width:100%;height:100%;object-fit:cover}
          .cart-item-info{flex:1}
          .cart-item-info h4{font-size:1rem;margin-bottom:4px}
          .cart-item-price{font-size:.9rem;color:var(--brand-red);font-weight:800}
          [data-theme="dark"] .cart-item-price{color:var(--brand-gold)}
          .cart-item-qty{display:flex;align-items:center;gap:6px}
          .cart-item-qty button{width:26px;height:26px;border-radius:50%;background:var(--surface-strong);border:1px solid var(--border);font-size:.9rem;display:flex;align-items:center;justify-content:center;transition:.2s}
          .cart-item-qty button:hover{background:var(--brand-yellow);color:var(--brand-brown);transform:scale(1.1)}
          .cart-item-remove{background:none;border:0;color:var(--text-muted);padding:4px;transition:.2s}
          .cart-item-remove:hover{color:#e74c3c;transform:scale(1.2) rotate(10deg)}
          .cart-footer{padding:24px;border-top:1px solid var(--border)}
          .cart-total{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;font-size:1.1rem;font-weight:700}
          .cart-total span:last-child{font-size:1.5rem;font-weight:1000;color:var(--brand-red)}
          [data-theme="dark"] .cart-total span:last-child{color:var(--brand-gold)}
          .btn-checkout{width:100%;padding:16px;border:0;border-radius:50px;background:linear-gradient(135deg,var(--brand-yellow),var(--brand-gold));color:var(--brand-brown);font-weight:800;font-size:1.05rem;transition:.3s;box-shadow:0 4px 20px rgba(245,163,26,.4)}
          .btn-checkout:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(245,163,26,.6)}
          .btn-checkout:disabled{opacity:.5;cursor:not-allowed;transform:none}

          /* ===== 12. BIZNI TOPING (aloqa + Yandex xarita) ===== */
          .findus{
            --f-bg:#F1EDE7;--f-card:#FFFFFF;--f-ink:#131110;--f-muted:#7C756B;--f-chip:#E4DFD6;
            --f-accent:#6E7361;--f-open:#2F7A3D;--f-open-bg:#E3F0E0;--f-hair:rgba(19,17,16,.055);
            position:relative;padding:clamp(54px,6.5vw,92px) 0;background:var(--f-bg);color:var(--f-ink);
            isolation:isolate;overflow:hidden;
          }
          [data-theme="dark"] .findus{
            --f-bg:#161210;--f-card:#221C18;--f-ink:#F5EEE5;--f-muted:#ADA195;--f-chip:#2C2621;
            --f-accent:#8A8E78;--f-open:#8FD79B;--f-open-bg:rgba(96,170,107,.16);--f-hair:rgba(245,238,229,.06);
          }
          .findus-inner{width:min(1280px,calc(100% - 40px));margin-inline:auto;display:grid;grid-template-columns:minmax(0,.88fr) minmax(0,1.12fr);gap:clamp(26px,4.2vw,56px);align-items:start}
          .findus-info{min-width:0;padding-top:clamp(0px,2.2vw,26px)}
          .findus-title{font-family:'DM Sans','Nunito',sans-serif;font-weight:700;font-size:clamp(44px,6.1vw,82px);line-height:.98;letter-spacing:-.048em;color:var(--f-ink)}
          .findus-chip{display:inline-flex;align-items:center;margin-top:clamp(20px,2.2vw,30px);padding:8px 15px;border-radius:999px;background:var(--f-chip);color:var(--f-muted);font-size:11.5px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
          .findus-address{margin-top:20px;font-family:'DM Sans','Nunito',sans-serif;font-size:clamp(23px,2.7vw,34px);font-weight:500;line-height:1.2;letter-spacing:-.03em;color:var(--f-ink)}
          .findus-cards{display:grid;gap:12px;margin-top:clamp(26px,3vw,40px)}
          .findus-card{
            display:flex;align-items:center;gap:16px;min-height:74px;padding:12px 18px;background:var(--f-card);
            border:1px solid var(--f-hair);border-radius:20px;color:var(--f-ink);text-align:left;
            box-shadow:0 1px 2px rgba(45,32,18,.04),0 12px 26px -24px rgba(45,32,18,.55);
            transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s;
          }

          .findus-social-actions{display:flex;align-items:center;gap:12px;margin-top:12px}
          .findus-social-actions .findus-card{flex:1;min-width:0;min-height:68px;padding:10px 14px;border-radius:18px}
          .findus-social-actions .findus-icon{width:44px;height:44px;flex-basis:44px;border-radius:13px}
          .findus-social-actions .findus-value{font-size:14px}
          @media(max-width:560px){
            .findus-social-actions{gap:9px}
            .findus-social-actions .findus-card{gap:9px;padding:9px;min-height:62px}
            .findus-social-actions .findus-icon{width:38px;height:38px;flex-basis:38px}
            .findus-social-actions .findus-label{font-size:11px}
            .findus-social-actions .findus-value{font-size:12px}
          }
          .findus-card.link:hover{transform:translateY(-3px);box-shadow:0 2px 4px rgba(45,32,18,.05),0 20px 34px -22px rgba(45,32,18,.45)}
          .findus-icon{flex:0 0 48px;width:48px;height:48px;border-radius:14px;background:#121110;color:#fff;display:grid;place-items:center}
          [data-theme="dark"] .findus-icon{background:#0C0A09;color:#F5EEE5}
          .findus-icon svg{width:21px;height:21px}
          .findus-dot{width:11px;height:11px;border-radius:50%;background:#46B45F;box-shadow:0 0 0 4px rgba(70,180,95,.22);transition:background .3s,box-shadow .3s}
          .findus.is-closed .findus-dot{background:#E5484D;box-shadow:0 0 0 4px rgba(229,72,77,.22);animation:dotBlink 1.6s ease-in-out infinite}
          @keyframes dotBlink{0%,100%{box-shadow:0 0 0 4px rgba(229,72,77,.18);opacity:.72}50%{box-shadow:0 0 0 8px rgba(229,72,77,.04);opacity:1}}
          .findus-card-body{display:flex;flex-direction:column;gap:2px;min-width:0}
          .findus-label{font-size:12.5px;font-weight:700;color:var(--f-muted)}
          .findus-value{font-size:15.5px;font-weight:800;letter-spacing:-.01em;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
          .findus-badge{flex:0 0 auto;margin-left:auto;padding:7px 13px;border-radius:999px;background:var(--f-open-bg);color:var(--f-open);font-size:12px;font-weight:800;white-space:nowrap;transition:background .3s,color .3s}
          .findus.is-closed .findus-badge{background:rgba(229,72,77,.16);color:#FF8E93}
          .findus-arrow{flex:0 0 auto;margin-left:auto;color:var(--f-ink);opacity:.4;transition:transform .3s,opacity .3s}
          .findus-arrow svg{display:block;width:16px;height:16px}
          .findus-card.link:hover .findus-arrow{opacity:.95;transform:translate(2px,-2px)}

          .findus-map{position:relative;aspect-ratio:650/426;min-height:0;border-radius:28px;overflow:hidden;background:#E6E1D8;isolation:isolate;box-shadow:0 40px 80px -55px rgba(40,28,16,.6)}
          [data-theme="dark"] .findus-map{background:#1E1A16;box-shadow:0 40px 80px -55px rgba(0,0,0,.9)}
          .findus-tabs{position:absolute;z-index:4;left:16px;top:16px;display:flex;flex-wrap:wrap;gap:7px;max-width:calc(100% - 32px)}
          .findus-tab{appearance:none;border:1px solid rgba(19,17,16,.07);background:rgba(255,255,255,.88);-webkit-backdrop-filter:blur(9px);backdrop-filter:blur(9px);color:#2C2822;font-family:inherit;font-size:11.5px;font-weight:800;line-height:1;padding:8px 13px;border-radius:999px;box-shadow:0 8px 18px -12px rgba(30,22,10,.55);transition:background .25s,color .25s,border-color .25s,transform .25s}
          .findus-tab:hover{transform:translateY(-1px)}
          .findus-tab.active{background:#131110;color:#fff;border-color:#131110}
          [data-theme="dark"] .findus-tab{background:rgba(30,25,20,.85);color:#EEE4D8;border-color:rgba(255,255,255,.12)}
          [data-theme="dark"] .findus-tab.active{background:#F5EEE5;color:#131110;border-color:#F5EEE5}
                    .findus-map-frame{position:absolute;inset:0;width:100%;height:100%;border:0;display:block;background:#EAE6DE;filter:saturate(.98)}
          [data-theme="dark"] .findus-map-frame{filter:brightness(.86) saturate(.9)}
.findus-canvas{position:absolute;inset:0;display:block;background:#EAE6DE}
          .findus-map-img{width:100%;height:100%;object-fit:cover;object-position:center top;filter:saturate(.94) contrast(1.02);transition:transform .9s cubic-bezier(.2,.7,.2,1),opacity .3s ease}
          .findus-credit{position:absolute;right:12px;bottom:12px;z-index:2;padding:3px 8px;border-radius:7px;background:rgba(255,255,255,.72);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);color:#4E483F;font-size:10px;font-weight:800;letter-spacing:.01em;pointer-events:none}
          [data-theme="dark"] .findus-credit{background:rgba(20,17,14,.6);color:#E7DED3}
          [data-theme="dark"] .findus-map-img{filter:brightness(.7) saturate(.8) contrast(1.05)}
          .findus-canvas:hover .findus-map-img{transform:scale(1.035)}
          .findus-map-img.swapping{opacity:.3}
          .findus-pin{position:absolute;left:50%;top:44%;transform:translate(-50%,-50%);z-index:2;display:flex;flex-direction:column;align-items:center;gap:9px;pointer-events:none}
          .findus-pin-inner{width:clamp(64px,8.6vw,86px);height:clamp(64px,8.6vw,86px);border-radius:50%;background:linear-gradient(145deg,#8C401D,#4A1E0B);border:3px solid rgba(255,255,255,.75);display:grid;place-items:center;box-shadow:0 14px 30px -8px rgba(30,25,15,.55),inset 0 0 0 2px rgba(245,179,46,.4),0 0 0 7px rgba(255,255,255,.18);animation:findusPulse 3.4s ease-in-out infinite}
          .findus-pin-inner img{width:64%;height:64%;object-fit:contain;filter:drop-shadow(0 2px 4px rgba(0,0,0,.25))}
          .findus-pin b{display:inline-block;padding:3px 9px;border-radius:7px;background:rgba(255,255,255,.93);color:#2A2620;font-size:10.5px;font-weight:800;letter-spacing:.02em;box-shadow:0 5px 14px rgba(30,25,15,.18)}
          @keyframes findusPulse{
            0%,100%{box-shadow:0 14px 30px -8px rgba(30,25,15,.55),0 0 0 7px rgba(255,255,255,.2)}
            50%{box-shadow:0 14px 30px -8px rgba(30,25,15,.55),0 0 0 15px rgba(255,255,255,0)}
          }
          .findus-map-card{position:absolute;z-index:3;left:16px;bottom:32px;display:flex;align-items:center;gap:14px;padding:12px;width:min(84%,470px);background:var(--f-card);border-radius:22px;box-shadow:0 24px 50px -26px rgba(30,22,10,.55)}
          .findus-map-logo{flex:0 0 54px;width:54px;height:54px;border-radius:15px;background:linear-gradient(145deg,#8C401D,#4A1E0B);display:grid;place-items:center;box-shadow:inset 0 0 0 1.5px rgba(245,179,46,.35)}
          .findus-map-logo img{width:64%;height:64%;object-fit:contain}
          .findus-map-text{min-width:0;display:flex;flex-direction:column;gap:1px}
          .findus-map-name{font-size:16px;font-weight:800;letter-spacing:-.01em;line-height:1.25}
          .findus-map-addr{font-size:12.5px;font-weight:700;color:var(--f-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
          .findus-map-btn{flex:0 0 auto;margin-left:auto;display:inline-flex;align-items:center;gap:8px;padding:13px 18px;border-radius:14px;background:#131110;color:#fff;font-size:13.5px;font-weight:800;white-space:nowrap;transition:transform .3s,background .3s}
          .findus-map-btn svg{width:14px;height:14px}
          .findus-map-btn:hover{background:#000;transform:translateY(-2px)}
          [data-theme="dark"] .findus-map-btn{background:#F5EEE5;color:#131110}
          [data-theme="dark"] .findus-map-btn:hover{background:#fff}

          @media(max-width:980px){
            .findus-inner{grid-template-columns:1fr;gap:32px}
            .findus-title{font-size:clamp(42px,9vw,62px)}
            .findus-address{font-size:clamp(24px,5vw,32px)}
            .findus-map{border-radius:24px}
          }
          @media(max-width:560px){
            .findus{padding:48px 0}
            .findus-card{padding:11px 14px;gap:13px;min-height:70px;border-radius:17px}
            .findus-icon{flex-basis:44px;width:44px;height:44px;border-radius:13px}
            .findus-value{font-size:14.5px}
            .findus-map{display:flex;flex-direction:column;gap:10px;aspect-ratio:auto;min-height:0;background:none;border-radius:0;box-shadow:none;overflow:visible}
            .findus-canvas{position:relative;inset:auto;aspect-ratio:650/426;border-radius:18px;overflow:hidden;box-shadow:0 18px 40px -30px rgba(40,28,16,.6)}
            .findus-map-card{position:static;width:auto;padding:10px;gap:10px;border-radius:16px;box-shadow:0 14px 30px -26px rgba(30,22,10,.5)}
            .findus-map-logo{flex-basis:44px;width:44px;height:44px;border-radius:12px}
            .findus-map-name{font-size:14.5px}
            .findus-map-addr{font-size:11.5px}
            .findus-map-btn{padding:11px 13px;font-size:12px;border-radius:12px;gap:6px}
            .findus-pin{top:42%}
            .findus-tabs{left:10px;top:10px;gap:6px}
            .findus-tab{padding:6px 10px;font-size:10.5px}
          }


          /* ===== 12b. TIL TANLASH ===== */
          .lang-wrap{position:relative;display:flex;align-items:center}
          .lang-menu{position:absolute;top:calc(100% + 12px);right:0;z-index:1200;width:min(252px,calc(100vw - 32px));padding:9px;
            background:#F5F2EC;border:1px solid rgba(90,38,16,.08);border-radius:22px;
            box-shadow:0 30px 60px -32px rgba(60,30,10,.55),0 2px 10px rgba(60,30,10,.05);
            opacity:0;visibility:hidden;transform:translateY(-8px) scale(.97);transform-origin:top right;
            transition:opacity .22s ease,transform .22s ease,visibility .22s}
          .lang-menu.open{opacity:1;visibility:visible;transform:none}
          .lang-item{display:block;width:100%;padding:14px 20px;border:0;border-radius:999px;background:transparent;
            color:#241F19;font-family:inherit;font-size:16px;font-weight:600;line-height:1.2;text-align:left;cursor:pointer;
            transition:background .2s ease,color .2s ease}
          .lang-item:hover,.lang-item:focus-visible{background:#fff;outline:none}
          .lang-item.active{background:#fff;font-weight:700;box-shadow:0 8px 20px -16px rgba(60,30,10,.6)}
          [data-theme="dark"] .lang-menu{background:#291B11;border-color:rgba(245,181,46,.16)}
          [data-theme="dark"] .lang-item{color:#F6EEDF}
          [data-theme="dark"] .lang-item:hover,[data-theme="dark"] .lang-item:focus-visible,[data-theme="dark"] .lang-item.active{background:#3B2515}
          @media(max-width:600px){.lang-item{padding:12px 16px;font-size:15px}.lang-menu{width:min(232px,calc(100vw - 24px))}}

          
          .footer-heading-icon{width:19px;height:19px;display:inline-block;vertical-align:-4px;margin-right:8px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
/* ===== 13. FOOTER ===== */
          .footer{position:relative;margin-top:100px;padding:0 0 25px;background:linear-gradient(135deg,rgba(142,27,18,.97),rgba(90,38,16,.99) 50%,#32140A),#5A2610;color:var(--footer-text);isolation:isolate}
          .footer::before{content:"";position:absolute;inset:0;z-index:-1;opacity:.17;background-image:linear-gradient(rgba(245,181,46,.35) 1px,transparent 1px),linear-gradient(90deg,rgba(245,181,46,.35) 1px,transparent 1px);background-size:45px 45px}
          .footer-wave{position:absolute;left:0;right:0;top:-1px;width:100%;height:100px;transform:translateY(-98%);color:var(--brand-red)}
          [data-theme="dark"] .footer-wave{color:#250F09}
          .footer-inner{padding-top:35px}
          .footer-brand{text-align:center;margin-bottom:45px}
          .footer-logo{width:100px;height:100px;color:var(--brand-gold);margin:0 auto 8px;filter:drop-shadow(0 0 10px #F5A31A) drop-shadow(0 0 25px rgba(245,163,26,.6));animation:neon 3s ease-in-out infinite alternate}
          @keyframes neon{from{filter:drop-shadow(0 0 7px #F5A31A)}to{filter:drop-shadow(0 0 18px #F5A31A) drop-shadow(0 0 35px #F5A31A)}}
          .footer-brand h2{font-size:48px;font-weight:1000;color:#fff;text-shadow:0 0 12px #F5A31A,0 0 30px rgba(245,163,26,.6)}
          .footer-brand p{color:#F9D8A8;font-size:14px}
          .footer-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
          .footer-column{background:rgba(30,12,5,.28);backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.14);border-radius:20px;padding:23px}
          .footer-column h3{font-size:17px;font-weight:1000;margin-bottom:17px;color:var(--brand-gold)}
          .footer-column p,.footer-column a{font-size:13px;color:#F9E5CD;display:block;margin-bottom:10px;transition:.3s;overflow-wrap:anywhere}
          .footer-column a:hover{color:var(--brand-gold);transform:translateX(4px)}
          .social-links{display:flex;flex-wrap:wrap;gap:10px}
          .social-links a{width:43px;height:43px;border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.08);display:grid;place-items:center;border-radius:13px;font-size:20px;transition:transform .25s ease,background .25s ease,border-color .25s ease,color .25s ease,box-shadow .25s ease;margin:0}
          .social-links a:hover{transform:translateY(-2px);background:rgba(245,181,46,.16);border-color:var(--brand-gold);color:var(--brand-gold);box-shadow:0 8px 20px rgba(245,181,46,.18)}
          .footer-bottom{display:flex;justify-content:space-between;align-items:center;gap:15px;border-top:1px solid rgba(255,255,255,.2);margin-top:30px;padding-top:20px;color:#F9D8A8;font-size:13px}
          .back-top{border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.1);color:#fff;padding:10px 17px;border-radius:50px;font-weight:900;transition:.3s}
          .back-top:hover{background:var(--brand-yellow);color:var(--brand-brown)}

          /* ===== 14. TOAST (ixcham bitta bildirishnoma) ===== */
          .toast-container{position:fixed;z-index:3600;top:106px;left:50%;right:auto;transform:translateX(-50%);display:flex;justify-content:center;width:auto;max-width:min(320px,calc(100vw - 28px));pointer-events:none}
          .toast{max-width:calc(100vw - 32px);white-space:normal;text-align:center;background:rgba(38,24,16,.93);color:#FFF9F0;-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.14);border-radius:999px;padding:8px 15px;box-shadow:0 10px 26px -10px rgba(0,0,0,.48);font-size:12.5px;font-weight:700;line-height:1.3;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;animation:toastIn .2s ease forwards}
          .toast.removing{animation:toastOut .18s ease forwards}
          @keyframes toastIn{from{opacity:0;transform:translateY(8px) scale(.96)}to{opacity:1;transform:none}}
          @keyframes toastOut{to{opacity:0;transform:translateY(-6px) scale(.96)}}

          /* ===== 15. REVEAL: sekin, vazmin va aynan bo'limga yetganda ochiladigan animatsiya ===== */
          html.js-reveal-ready .reveal{opacity:0;transform:translateY(46px);transition:opacity 1.45s cubic-bezier(.16,1,.3,1),transform 1.45s cubic-bezier(.16,1,.3,1)}
          html.js-reveal-ready .ks-copy.reveal,html.js-reveal-ready .story-visual.reveal,html.js-reveal-ready .kulcha-atmo-photo.reveal,html.js-reveal-ready .findus-ed.reveal,html.js-reveal-ready .about-image.reveal,html.js-reveal-ready .findus-info.reveal{transform:translateY(30px) translateX(-28px)}
          html.js-reveal-ready .ks-visual.reveal,html.js-reveal-ready .story-copy.reveal,html.js-reveal-ready .kulcha-atmo-copy.reveal,html.js-reveal-ready .findus-map.reveal,html.js-reveal-ready .about-content.reveal{transform:translateY(30px) translateX(28px);transition-delay:.16s}
          html.js-reveal-ready .ks-visual.reveal{transform:translateY(32px) translateX(28px) scale(.96)}
          html.js-reveal-ready .reveal.visible,html.js-reveal-ready .ks-copy.reveal.visible,html.js-reveal-ready .ks-visual.reveal.visible,html.js-reveal-ready .story-visual.reveal.visible,html.js-reveal-ready .story-copy.reveal.visible,html.js-reveal-ready .kulcha-atmo-photo.reveal.visible,html.js-reveal-ready .kulcha-atmo-copy.reveal.visible,html.js-reveal-ready .findus-ed.reveal.visible,html.js-reveal-ready .findus-map.reveal.visible,html.js-reveal-ready .about-image.reveal.visible,html.js-reveal-ready .about-content.reveal.visible,html.js-reveal-ready .findus-info.reveal.visible{opacity:1;transform:none}
          html.js-reveal-ready .ks-copy.reveal > *,html.js-reveal-ready .story-copy.reveal > *,html.js-reveal-ready .findus-ed.reveal .findus-card{opacity:0;transform:translateY(22px);transition:opacity 1.25s cubic-bezier(.16,1,.3,1),transform 1.25s cubic-bezier(.16,1,.3,1)}
          html.js-reveal-ready .ks-copy.reveal.visible > *,html.js-reveal-ready .story-copy.reveal.visible > *,html.js-reveal-ready .findus-ed.reveal.visible .findus-card{opacity:1;transform:none}
          html.js-reveal-ready .ks-copy.reveal.visible > *:nth-child(2),html.js-reveal-ready .story-copy.reveal.visible > *:nth-child(2),html.js-reveal-ready .findus-ed.reveal.visible .findus-card:nth-child(2){transition-delay:.14s}
          html.js-reveal-ready .ks-copy.reveal.visible > *:nth-child(3),html.js-reveal-ready .story-copy.reveal.visible > *:nth-child(3),html.js-reveal-ready .findus-ed.reveal.visible .findus-card:nth-child(3){transition-delay:.28s}
          html.js-reveal-ready .ks-copy.reveal.visible > *:nth-child(4),html.js-reveal-ready .story-copy.reveal.visible > *:nth-child(4),html.js-reveal-ready .findus-ed.reveal.visible .findus-card:nth-child(4){transition-delay:.42s}
          html.js-reveal-ready .ks-copy.reveal.visible > *:nth-child(5),html.js-reveal-ready .story-copy.reveal.visible > *:nth-child(5){transition-delay:.56s}
          /* ===== GALEREYA: Apple TV+ uslubida 3D ochilish + jonli magnit 3D egilish (tiniq, 60/120fps GPU) ===== */
          .gallery-grid{perspective:1200px}
          html.js-reveal-ready .gallery-grid.reveal{opacity:1;transform:none}
          html.js-reveal-ready .gallery-grid.reveal .gallery-item{
            position:relative;
            opacity:0;
            transform-style:preserve-3d;
            transform:rotateX(11deg) translate3d(0,44px,0) scale(.94);
            transition:opacity .95s cubic-bezier(.19,1,.22,1),transform 1.05s cubic-bezier(.19,1,.22,1),box-shadow .5s cubic-bezier(.19,1,.22,1);
          }
          html.js-reveal-ready .gallery-grid.reveal .gallery-item img{
            transform:scale(1.07);
            transition:transform 1.1s cubic-bezier(.19,1,.22,1);
          }
          .gallery-grid .gallery-item::after{
            content:"";
            position:absolute;
            inset:0;
            border-radius:inherit;
            pointer-events:none;
            background:radial-gradient(320px circle at var(--gx,50%) var(--gy,50%),rgba(255,244,222,.26),transparent 62%);
            opacity:0;
            transition:opacity .38s ease;
          }
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item{
            opacity:1;
            transform:rotateX(0deg) rotateY(0deg) translate3d(0,0,0) scale(1);
          }
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item img{
            transform:scale(1);
          }
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(2),html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(2) img{transition-delay:.09s}
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(3),html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(3) img{transition-delay:.18s}
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(4),html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(4) img{transition-delay:.27s}
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(5),html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(5) img{transition-delay:.36s}
          html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(6),html.js-reveal-ready .gallery-grid.reveal.visible .gallery-item:nth-child(6) img{transition-delay:.45s}
          @media (hover:hover){
            .gallery-grid.reveal.visible .gallery-item.is-tilting{
              transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg)) translate3d(0,-6px,0) scale(1.015);
              box-shadow:0 26px 52px -22px rgba(48,22,8,.42),0 0 0 1px rgba(245,181,46,.28);
              transition:transform .16s ease-out,box-shadow .35s ease;
              transition-delay:0s !important;
              z-index:2;
            }
            .gallery-grid.reveal.visible .gallery-item.is-tilting::after{opacity:1}
            .gallery-grid.reveal.visible .gallery-item.is-tilting img{
              transform:scale(1.065);
              transition:transform .65s cubic-bezier(.19,1,.22,1);
              transition-delay:0s !important;
            }
          }
          /* ===== CHEGIRMALAR (#promo): 20-yillik senior e-commerce animatsiya (60/120fps GPU) ===== */
          .promo-sec .promo-banner{
            position:relative;
            isolation:isolate;
            transition:transform .7s cubic-bezier(.19,1,.22,1),box-shadow .6s ease;
          }
          .promo-sec .promo-banner::after{
            content:"";
            position:absolute;
            inset:0;
            border-radius:inherit;
            pointer-events:none;
            z-index:1;
            background:radial-gradient(460px circle at var(--mx,78%) var(--my,35%),rgba(245,181,46,.18),transparent 64%);
            opacity:0;
            transition:opacity .45s ease;
          }
          .promo-sec .promo-banner:hover::after{opacity:1}
          .promo-sec .promo-pct{
            position:relative;
            overflow:hidden;
            transition:transform .55s cubic-bezier(.19,1,.22,1),border-color .4s ease;
          }
          .promo-sec .promo-pct::after{
            content:"";
            position:absolute;
            inset:0;
            pointer-events:none;
            background:linear-gradient(115deg,transparent 30%,rgba(255,244,218,.26) 50%,transparent 70%);
            transform:translate3d(-130%,0,0);
            animation:promoPctSheen 5.6s cubic-bezier(.19,1,.22,1) infinite;
          }
          .promo-sec .promo-banner:hover .promo-pct{transform:scale(1.035);border-color:rgba(245,181,46,.42)}
          @keyframes promoPctSheen{
            0%,62%{transform:translate3d(-130%,0,0)}
            100%{transform:translate3d(130%,0,0)}
          }
          .promo-sec .promo-timer.is-on{
            box-shadow:0 0 0 1px rgba(245,181,46,.28),0 8px 22px -12px rgba(245,163,26,.45);
          }

          html.js-reveal-ready .promo-grid.reveal{opacity:1;transform:none}
          html.js-reveal-ready .promo-grid.reveal .product-card{
            position:relative;
            opacity:0;
            transform:translate3d(0,42px,0) scale(.96);
            transition:opacity 1.05s cubic-bezier(.19,1,.22,1),transform 1.15s cubic-bezier(.19,1,.22,1),box-shadow .55s cubic-bezier(.19,1,.22,1),border-color .45s ease;
          }
          html.js-reveal-ready .promo-grid.reveal .product-card .product-image img{
            transform:scale(1.09) translate3d(0,10px,0);
            transition:transform 1.2s cubic-bezier(.19,1,.22,1),filter .5s ease;
          }
          html.js-reveal-ready .promo-grid.reveal.visible .product-card{
            opacity:1;
            transform:translate3d(0,0,0) scale(1);
          }
          html.js-reveal-ready .promo-grid.reveal.visible .product-card .product-image img{
            transform:scale(1) translate3d(0,0,0);
          }
          html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(2),html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(2) .product-image img{transition-delay:.10s}
          html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(3),html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(3) .product-image img{transition-delay:.20s}
          html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(4),html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(4) .product-image img{transition-delay:.30s}
          html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(5),html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(5) .product-image img{transition-delay:.40s}
          html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(6),html.js-reveal-ready .promo-grid.reveal.visible .product-card:nth-child(6) .product-image img{transition-delay:.50s}

          #promoGrid .product-card::after{
            content:"";
            position:absolute;
            inset:0;
            border-radius:inherit;
            pointer-events:none;
            background:radial-gradient(280px circle at var(--cx,50%) var(--cy,28%),rgba(245,163,26,.11),transparent 62%);
            opacity:0;
            transition:opacity .4s ease;
          }
          #promoGrid .product-card .sale-flag{
            overflow:hidden;
            transition:transform .45s cubic-bezier(.19,1,.22,1),box-shadow .45s ease;
          }
          #promoGrid .product-card .add-cart{
            transition:transform .38s cubic-bezier(.19,1,.22,1),box-shadow .38s ease,background .28s ease;
          }
          #promoGrid .product-card .add-cart:active{
            transform:scale(.9) !important;
          }
          @media (hover:hover){
            #promoGrid.reveal.visible .product-card:hover{
              transform:translate3d(0,-8px,0) scale(1.008);
              box-shadow:0 28px 54px -26px rgba(77,33,23,.28),0 0 0 1px rgba(245,163,26,.34);
              transition-delay:0s !important;
            }
            #promoGrid.reveal.visible .product-card:hover::after{opacity:1}
            #promoGrid.reveal.visible .product-card:hover .product-image img{
              transform:translate3d(0,-6px,0) scale(1.065) rotate(-1.6deg);
              transition-duration:.7s;
              transition-delay:0s !important;
              filter:drop-shadow(0 16px 18px rgba(72,34,14,.16));
            }
            #promoGrid.reveal.visible .product-card:hover .sale-flag{
              transform:scale(1.06) translate3d(0,-1px,0);
              box-shadow:0 8px 18px -6px rgba(142,27,18,.48);
            }
            #promoGrid.reveal.visible .product-card:hover .add-cart{
              transform:scale(1.09);
              box-shadow:0 10px 22px -8px rgba(245,163,26,.65);
            }
          }

          /* ===== 16. RESPONSIVE ===== */
          @media (max-width:1000px){.products-grid,.footer-grid{grid-template-columns:repeat(2,1fr)}.nav-links{gap:20px}}
          @media (max-width:900px){
          .navbar{grid-template-columns:1fr auto}
          .hamburger{display:grid}
          .loc-pill{display:none}
          .nav-links{position:absolute;top:calc(100% + 8px);left:12px;right:12px;flex-direction:column;align-items:stretch;gap:4px;padding:14px;background:var(--header-bg);border-radius:22px;box-shadow:var(--shadow);opacity:0;visibility:hidden;transform:translateY(-10px);transition:.3s}
          .nav-links.open{opacity:1;visibility:visible;transform:none}
          .nav-links a{display:block;padding:12px 14px}
          }
          @media (max-width:760px){
          .intro-card,.about-grid,.findus-inner{grid-template-columns:1fr}
          .about-image.reveal,.about-content.reveal,.findus-info.reveal,.findus-map.reveal{opacity:1!important;transform:none!important}
          .findus-map-card{left:12px;right:12px;bottom:14px;width:auto}
          .intro-card{padding:25px}
          .about-image{height:320px}
          .gallery-grid{grid-template-columns:repeat(2,1fr);grid-auto-rows:160px}
          .gallery-item:nth-child(3){grid-column:auto}
          .section{padding:75px 0}
          .footer{margin-top:75px}
          }
          @media (max-width:600px){
          :root{--header-h:76px}
          .brand-badge{width:50px;height:50px}
          .brand-logo{width:32px;height:32px}
          .icon-button{width:44px;height:44px;font-size:18px}
          .nav-actions{gap:8px}
          .call-btn{display:none}
          .hs-controls{bottom:112px}
          .hs-more{padding:0 30px}
          .hs-thumbs{left:var(--pad);right:auto;bottom:28px}
          .hs-thumb{width:62px;height:62px;border-radius:16px}
          }
          @media (max-width:480px){
          .container{width:calc(100% - 28px)}
          .section-heading{margin-bottom:30px}
          .products-grid,.footer-grid{grid-template-columns:1fr;gap:18px}
          .product-image{height:230px}
          .intro-card{padding:22px}
          .stat{padding:15px}.stat strong{font-size:23px}
          .footer-bottom{flex-direction:column;text-align:center}
          .footer-brand h2{font-size:40px}
          }

          /* ===== 17. REDUCED MOTION ===== */
          @media (prefers-reduced-motion:reduce){
          *,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}
          .reveal,.hs-text h1,.hs-text p{opacity:1;transform:none;filter:none}
          }


          /* ===== HEADER TRANSPARENT + HERO MATN JOYLASHUVI ===== */
          /* Header foni olib tashlanadi va birinchi ekran rasmi ostida davom etadi. */
          header{
            position:sticky;
            top:0;
            margin-bottom:calc(-1 * var(--header-h));
            background:transparent;
          }
          .navbar{
            background:transparent!important;
            box-shadow:none!important;
            backdrop-filter:none;
            -webkit-backdrop-filter:none;
          }
          .navbar::after{opacity:0}
          .navbar::before{opacity:.8}
          .navbar.is-scrolled{
            background:rgba(40,21,13,.12)!important;
            box-shadow:none!important;
          }
          .nav-links a{
            color:#fff;
            text-shadow:0 1px 8px rgba(35,15,6,.55);
          }
          .nav-links a:hover,.nav-links a.active{color:#FFD27A}
          [data-theme="dark"] .nav-links a:hover,
          [data-theme="dark"] .nav-links a.active{color:#FFD27A}

          /* Hero rasm header tagidan boshlanadi va to'liq ko'rinadi. */
          .hero-screen{
            height:100svh;
            min-height:560px;
            margin-top:0;
          }

          /* "Dasturxoningizga fayz ulashing" matni ikkinchi slaydda past-o'ngda. */
          .hs-slide:nth-child(3) .hs-text{
            top:auto;
            left:auto;
            right:var(--pad);
            bottom:clamp(155px,18vh,205px);
            width:min(590px,58%);
            transform:none;
            text-align:right;
          }
          .hs-slide:nth-child(3) .hs-text p{
            margin-left:auto;
          }
          @media(max-width:900px){
            .nav-links{
              background:rgba(40,21,13,.94)!important;
              backdrop-filter:blur(16px);
            }
          }
          @media(max-width:600px){
            .hero-screen{height:100svh;min-height:600px}
            .hs-slide:nth-child(3) .hs-text{
              right:20px;
              bottom:175px;
              width:calc(100% - 40px);
              text-align:right;
            }
          }
          @media(prefers-reduced-motion:reduce){
            .navbar::before{animation:none!important}
          }



          /* ===== LOGO VA KULCHA YOZUVI BIR XIL O'LCHAMDA ===== */
          .nav-left{
            display:flex;
            align-items:center;
            gap:10px;
          }
          .nav-left .brand{
            display:flex;
            align-items:center;
            justify-content:center;
            flex:0 0 54px;
            width:54px;
            height:54px;
          }
          .nav-left .brand-logo-img{
            display:block;
            width:54px;
            height:54px;
            object-fit:contain;
          }

          .nav-left .brand-title{
            margin:0;
            padding:0;
            color:#fff;
            font-family:'Arial Black',Arial,sans-serif;
            font-size:48px;
            font-weight:900;
            line-height:1;
            letter-spacing:-1.5px;
            white-space:nowrap;
          }
          @media(max-width:600px){
            .nav-left{gap:8px}
            .nav-left .brand,.nav-left .brand-logo-img{width:44px;height:44px}
            .nav-left .brand{flex-basis:44px}
            .nav-left .brand-title{font-size:38px;letter-spacing:-1px}
          }

          /* Header ikonkalari: shaffof va ramkasiz */
          .call-btn,
          .theme-toggle,
          .cart-nav,
          .lang-toggle,
          .call-btn:hover,
          .theme-toggle:hover,
          .cart-nav:hover,
          .lang-toggle:hover,
          .call-btn:active,
          .theme-toggle:active,
          .cart-nav:active,
          .lang-toggle:active{
            background:transparent!important;
            border:0!important;
            box-shadow:none!important;
          }
          .call-btn::before,
          .theme-toggle::before,
          .cart-nav::before,
          .lang-toggle::before{display:none!important}
          .call-btn:hover svg,
          .theme-toggle:hover svg,
          .cart-nav:hover svg,
          .lang-toggle:hover svg{color:inherit!important}
          
          /* Glass header: sahifani pastga aylantirganda */
          .navbar.is-scrolled{
            background:rgba(54,25,13,.58)!important;
            -webkit-backdrop-filter:blur(20px) saturate(135%);
            backdrop-filter:blur(20px) saturate(135%);
            border-bottom:1px solid rgba(255,255,255,.16);
            box-shadow:0 12px 32px rgba(25,10,4,.22)!important;
          }
          [data-theme="dark"] .navbar.is-scrolled{
            background:rgba(25,15,11,.58)!important;
          }
          .social-links a svg{display:block;width:23px;height:23px}
        
  /* Xarita logotipi: yonib-o'chib turadigan glow */
  @keyframes findusLogoGlow {
    0%, 100% { filter: drop-shadow(0 0 2px rgba(245,163,26,.30)) drop-shadow(0 0 6px rgba(245,140,20,.20)) brightness(.9); }
    50%      { filter: drop-shadow(0 0 7px rgba(255,196,70,.95)) drop-shadow(0 0 18px rgba(245,140,20,.75)) brightness(1.15); }
  }
  @keyframes findusPinGlow {
    0%, 100% { box-shadow: 0 14px 30px -8px rgba(30,25,15,.55), inset 0 0 0 2px rgba(245,179,46,.35), 0 0 0 7px rgba(255,255,255,.18); }
    50%      { box-shadow: 0 14px 30px -8px rgba(30,25,15,.55), inset 0 0 0 2px rgba(245,179,46,.85), 0 0 0 7px rgba(255,255,255,.14), 0 0 26px 6px rgba(245,163,26,.45); }
  }
  @keyframes findusTileGlow {
    0%, 100% { box-shadow: inset 0 0 0 1.5px rgba(245,179,46,.35); }
    50%      { box-shadow: inset 0 0 0 1.5px rgba(245,179,46,.85), 0 0 18px rgba(245,163,26,.4); }
  }
  .findus-pin-inner { animation: findusPulse 3.4s ease-in-out infinite, findusPinGlow 2.8s ease-in-out infinite; }
  .findus-pin-inner img, .findus-map-logo img { animation: findusLogoGlow 2.8s ease-in-out infinite; }
  .findus-map-logo { animation: findusTileGlow 2.8s ease-in-out infinite; }
  @media (prefers-reduced-motion: reduce) {
    .findus-pin-inner, .findus-pin-inner img, .findus-map-logo, .findus-map-logo img { animation: none !important; }
  }

    /* ===== AKSIYA / KATEGORIYA / BUYURTMA / ADMIN ===== */
    .promo-sec{padding-top:10px}
    #promo[hidden]{display:none}
    .promo-banner{position:relative;overflow:hidden;border-radius:26px;padding:clamp(22px,3vw,36px);
        background:linear-gradient(120deg,#8E1B12,#C2410C 55%,#F5A31A);color:#fff;
        display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;
        box-shadow:0 26px 60px -34px rgba(120,40,10,.85)}
    .promo-eyebrow{display:inline-block;padding:6px 14px;border-radius:999px;background:rgba(255,255,255,.2);
        font-size:12px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;margin-bottom:12px}
    .promo-banner h2{font-size:clamp(22px,3vw,34px);font-weight:1000;line-height:1.15;max-width:560px}
    .promo-banner p{opacity:.92;font-weight:700;font-size:14px;margin-top:8px}
    .promo-side{display:flex;flex-direction:column;align-items:flex-end;gap:10px}
    .promo-pct{font-size:clamp(34px,5vw,54px);font-weight:1000;line-height:1;padding:10px 18px;border-radius:18px;
        background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.35)}
    .promo-timer{font-weight:900;font-size:15px;padding:9px 16px;border-radius:999px;background:rgba(0,0,0,.28)}
    .promo-timer.is-on{background:#fff;color:#8E1B12}
    .cat-chips{display:flex;gap:10px;overflow-x:auto;padding:4px 2px 14px;margin:4px 0 8px;scrollbar-width:none}
    .cat-chips::-webkit-scrollbar{display:none}
    .cat-chip{flex:0 0 auto;display:flex;align-items:center;gap:10px;padding:8px 18px 8px 8px;border-radius:999px;
        background:var(--surface);border:1px solid var(--border);font-weight:800;font-size:14px;white-space:nowrap;
        transition:transform .25s,border-color .25s,box-shadow .25s}
    .cat-chip:hover{transform:translateY(-2px);border-color:var(--brand-yellow);box-shadow:0 10px 24px -18px rgba(90,38,16,.8)}
    .cat-chip img{width:42px;height:42px;border-radius:50%;object-fit:cover}
    .cat-chip-icon{width:42px;height:42px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;
        background:var(--brand-yellow);color:var(--brand-red)}
    .cat-chip-icon .ic{width:22px;height:22px}
    .cat-head{display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin:30px 0 16px}
    .cat-head h3{font-size:clamp(21px,2.5vw,28px);font-weight:1000}
    .cat-head span{color:var(--text-muted);font-weight:800;font-size:13px}
    .sale-flag{position:absolute;top:12px;right:12px;background:#8E1B12;color:#fff;font-size:14px;font-weight:1000;
        padding:5px 9px;border-radius:9px;box-shadow:0 8px 18px -8px rgba(0,0,0,.7)}
    .product-price.sale-price{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
    .sale-price s{font-size:24px;line-height:1.1;font-weight:1000;color:var(--text);opacity:.9;text-decoration-thickness:2.5px;text-decoration-color:var(--brand-red)}
    [data-theme="dark"] .sale-price s{text-decoration-color:var(--brand-gold)}
    .sale-price b{font-size:15px;font-weight:800;color:var(--brand-red);opacity:.95}
    [data-theme="dark"] .sale-price b{color:var(--brand-gold)}
    .sale-badge{background:rgba(142,27,18,.12);color:var(--brand-red);font-size:13px;font-weight:1000;padding:3px 9px;border-radius:7px}
    [data-theme="dark"] .sale-badge{background:rgba(245,181,46,.16);color:var(--brand-gold)}
    .promo-grid{margin-top:18px}

    .order-modal{position:fixed;inset:0;z-index:3200;display:none;padding:18px;overflow:auto;
        background:rgba(25,12,5,.62);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
    .order-modal.open{display:grid;place-items:center}
    .order-card{position:relative;width:min(560px,calc(100vw - 20px));max-width:100%;max-height:92dvh;overflow:auto;box-sizing:border-box;padding:26px;
        background:var(--bg);border:1px solid var(--border);border-radius:24px;box-shadow:0 40px 90px -40px rgba(0,0,0,.7)}
    .order-card h3{font-size:22px;font-weight:1000;margin-bottom:16px;padding-right:38px}
    .order-close{position:absolute;top:14px;right:14px;width:38px;height:38px;border:0;border-radius:50%;
        background:var(--chip);font-size:20px;line-height:1;cursor:pointer;color:var(--text)}
    .order-form{display:grid;gap:12px}
    .of-field{display:grid;gap:6px;font-size:12.5px;font-weight:800;color:var(--text-muted)}
    .of-field input{width:100%;padding:12px 14px;border-radius:14px;border:1px solid var(--border);
        background:var(--surface-strong);color:var(--text);font-family:inherit;font-size:15px;font-weight:700}
    .of-row{display:flex;gap:8px;flex-wrap:wrap}
    .of-location-wrap{display:grid;gap:8px}
    .of-location-btn{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:14px;background:var(--surface);color:var(--text);font-family:inherit;font-size:13px;font-weight:800;cursor:pointer}
    .of-location-btn:disabled{opacity:.6;cursor:wait}
    .of-location-status{font-size:12px;color:var(--text-muted);line-height:1.5}
    .of-map-link{font-size:12px;font-weight:800;color:var(--brand-red);text-decoration:underline}
    .of-opt{flex:1;min-width:130px;padding:11px 12px;border-radius:14px;border:1px solid var(--border);
        background:var(--surface);font-family:inherit;font-weight:900;font-size:13px;color:var(--text);cursor:pointer;transition:.25s}
    .of-opt.active{background:var(--brand-yellow);color:#3b2205;border-color:transparent}
    .of-summary{display:grid;gap:6px;padding:12px;border-radius:14px;background:var(--surface);border:1px dashed var(--border);font-size:13px}
    .of-line{display:flex;justify-content:space-between;gap:12px}
    .of-total{display:flex;justify-content:space-between;align-items:center;font-weight:1000;font-size:16px;margin-top:4px}
    .of-total b{font-size:20px;color:var(--brand-red)}
    [data-theme="dark"] .of-total b{color:var(--brand-gold)}
    .of-card{padding:12px;border-radius:14px;background:rgba(245,163,26,.14);font-size:13px;line-height:1.6}
    .of-card b{font-size:16px;letter-spacing:.07em}
    .order-done{display:grid;gap:10px;justify-items:center;text-align:center;padding:14px 0}
    .order-done .big{font-size:48px;line-height:1}

    .admin-sec[hidden]{display:none}
    .admin-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
    .admin-head h2{font-size:clamp(24px,3vw,34px);font-weight:1000}
    .admin-empty{padding:30px;text-align:center;color:var(--text-muted);font-weight:800}
    .admin-order{border:1px solid var(--border);border-radius:18px;padding:16px;background:var(--surface);margin-bottom:12px;display:grid;gap:10px}
    .ao-top{display:flex;gap:10px;align-items:center;flex-wrap:wrap;font-size:13px;color:var(--text-muted)}
    .ao-top b{font-size:16px;color:var(--text)}
    .ao-status{margin-left:auto;padding:4px 10px;border-radius:999px;background:rgba(245,163,26,.24);color:#8E1B12;font-weight:900}
    .admin-order.delivered .ao-status{background:rgba(46,160,67,.18);color:#2E7A3D}
    .admin-order.canceled .ao-status{background:rgba(150,150,150,.22);color:#7A736A}
    .ao-body{display:grid;grid-template-columns:1fr 1.1fr;gap:14px}
    .ao-customer{display:grid;gap:3px;font-size:13px;font-weight:700}
    .ao-customer a{color:var(--brand-red);font-weight:900}
    [data-theme="dark"] .ao-customer a{color:var(--brand-gold)}
    .ao-items{list-style:none;font-size:13px;font-weight:700;display:grid;gap:3px}
    .ao-foot{display:flex;gap:14px;align-items:center;flex-wrap:wrap;border-top:1px dashed var(--border);padding-top:10px;font-size:13px}
    .ao-foot b{font-size:17px;color:var(--brand-red)}
    .ao-actions{margin-left:auto;display:flex;gap:6px;flex-wrap:wrap}
    .ao-actions button{border:1px solid var(--border);background:var(--surface-strong);color:var(--text);
        border-radius:9px;padding:7px 11px;font-size:12px;font-weight:900;cursor:pointer;transition:.2s}
    .ao-actions button:hover{background:var(--brand-yellow);color:#3b2205;border-color:transparent}
    @media(max-width:700px){.ao-body{grid-template-columns:1fr}.promo-side{align-items:flex-start}}

    @media(max-width:700px){
        .promo-banner{padding:20px;border-radius:22px;gap:14px}
        .promo-banner h2{font-size:21px}
        .promo-banner p{font-size:13px}
        .promo-side{flex-direction:row;align-items:center;justify-content:space-between;width:100%;gap:10px}
        .promo-pct{font-size:30px;padding:8px 14px;border-radius:14px}
        .promo-timer{font-size:12.5px;padding:8px 12px;margin-left:auto}
        .order-card{padding:20px;border-radius:20px;max-height:94vh}
        .order-card h3{font-size:19px}
        .of-opt{min-width:0;padding:10px 8px;font-size:12px}
        .cat-chips{padding-right:24px}
        .admin-head{flex-wrap:wrap}
    }
    @media(max-width:400px){
        .promo-banner h2{font-size:19px}
        .promo-pct{font-size:26px;padding:6px 11px}
        .promo-timer{font-size:11.5px}
        .of-total b{font-size:18px}
    }
    .sale-soon{display:inline-block;margin-top:6px;font-size:12px;font-weight:900;color:var(--brand-red);opacity:.85}
    [data-theme="dark"] .sale-soon{color:var(--brand-gold)}
    /* Header ikonkalari: har qanday fonda ko'rinadigan oq rang */
    .navbar .icon-button svg,
    .navbar .icon-button .sun svg,
    .navbar .icon-button .moon svg{color:#fff!important;filter:drop-shadow(0 2px 5px rgba(30,12,5,.65)) drop-shadow(0 0 1px rgba(30,12,5,.5))}
    .navbar .icon-button:hover svg{color:#fff!important}
    .navbar #cartBtn svg{color:#F5A31A!important;filter:drop-shadow(0 2px 5px rgba(30,12,5,.65))}
    .navbar .cart-count{background:#F5A31A!important;color:#3b2205!important;border-radius:999px!important;min-width:17px!important;width:auto!important;height:17px!important;padding:0 4px!important;font-size:9px!important;box-shadow:0 0 0 2px rgba(30,12,5,.55)!important}

    /* ===== MOBIL: 2 ustunli katalog ===== */
    @media(max-width:600px){
        .section-heading h2{font-size:24px}
        .section-heading p{font-size:13px}
        .hs-text h1{font-size:26px}
        .hs-text p{font-size:13px}
        .cat-chips{gap:8px;padding-bottom:10px}
        .cat-chip{padding:5px 12px 5px 5px;font-size:12px;gap:7px}
        .cat-chip img{width:30px;height:30px}
        .cat-chip-icon{width:30px;height:30px}
        .cat-chip-icon .ic{width:18px;height:18px}
        .cat-head{margin:22px 0 10px}
        .cat-head h3{font-size:18px}
        .cat-head span{font-size:11px}
        #catalogSections .products-grid,
        #promoGrid.products-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
        .product-card{border-radius:16px}
        .product-image{height:118px!important}
        .product-body{padding:10px!important}
        .product-body h3{font-size:13.5px!important;line-height:1.25;margin-bottom:4px}
        .product-body p{font-size:11px!important;line-height:1.35;margin-bottom:6px!important;min-height:0!important;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .product-footer{margin-top:8px!important}
        .product-price{font-size:14px!important}
        .sale-price s{font-size:15px}
        .sale-price b{font-size:11.5px}
        .sale-badge{font-size:10px;padding:2px 6px}
        .sale-soon{font-size:10px;margin-top:2px}
        .product-footer{gap:6px}
        .quantity{gap:4px;padding:3px!important}
        .quantity button{width:26px;height:26px;font-size:14px}
        .add-cart{width:32px;height:32px;font-size:16px}
        .product-label{font-size:10px;padding:3px 8px}
        .sale-flag{font-size:11px;padding:3px 7px;top:8px;right:8px}
    }

    /* ===== MOBIL: pastki menyu, hamburger yo'q ===== */
    .mob-nav{display:none}
    @media(max-width:900px){
        .hamburger{display:none!important}
        body{padding-bottom:calc(82px + env(safe-area-inset-bottom))}
        .mob-nav{position:fixed;left:14px;right:14px;bottom:calc(10px + env(safe-area-inset-bottom));z-index:900;
            display:grid;grid-template-columns:repeat(5,minmax(0,1fr));align-items:center;gap:4px;padding:6px 8px;
            background:rgba(255,253,249,.88);-webkit-backdrop-filter:blur(24px) saturate(190%);backdrop-filter:blur(24px) saturate(190%);
            border:1px solid rgba(90,38,16,.09);border-radius:26px;
            box-shadow:0 14px 36px -12px rgba(48,24,10,.22),0 2px 6px rgba(48,24,10,.06),inset 0 1px 0 rgba(255,255,255,.92)}
        .mob-nav a,.mob-nav .mob-profile{display:grid;justify-items:center;gap:3px;padding:7px 2px;border-radius:18px;color:#7A685A;
            font-size:10px;font-weight:700;letter-spacing:-.01em;transition:color .2s,background .2s,transform .15s}
        .mob-nav a:active,.mob-nav .mob-profile:active{transform:scale(.93)}
        .mob-nav a svg,.mob-nav .mob-profile svg{width:20px;height:20px}
        .mob-nav a.active{color:#9A4809;background:rgba(245,163,26,.15);font-weight:800}
        [data-theme="dark"] .mob-nav{background:rgba(36,27,22,.88);border-color:rgba(255,255,255,.1);box-shadow:0 14px 36px -12px rgba(0,0,0,.55)}
        [data-theme="dark"] .mob-nav a,[data-theme="dark"] .mob-nav .mob-profile{color:rgba(255,241,217,.65)}
        [data-theme="dark"] .mob-nav a.active{color:#F7C15A;background:rgba(245,163,26,.16)}
        .mob-cart{position:relative;margin-top:0;width:48px;height:42px;justify-self:center;border:0;border-radius:16px;
            background:linear-gradient(145deg,#F8BC45 0%,#E78D10 100%);color:#3D1E08;display:grid;place-items:center;
            box-shadow:0 8px 18px -6px rgba(231,141,16,.55),inset 0 1px 0 rgba(255,255,255,.45);transition:transform .15s,box-shadow .2s}
        .mob-cart:active{transform:scale(.92)}
        .mob-cart svg{width:21px;height:21px}
        .mob-cart-count{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;padding:0 5px;border-radius:999px;
            background:#8E1B12;color:#fff;font-size:9.5px;font-weight:900;display:grid;place-items:center;box-shadow:0 0 0 2px #FFFDF9}
        .mob-cart-count[hidden]{display:none}
        .toast-container{top:auto;bottom:calc(82px + env(safe-area-inset-bottom));left:50%;right:auto;transform:translateX(-50%)}
    }

    /* ===== MOBIL: qisqaroq hero, markaziy savat, bo'sh savat ===== */
    @media(max-width:600px){
        .hero-screen{height:76svh!important;min-height:430px!important}
        .hs-text h1{font-size:24px}
        .hs-text p{font-size:12.5px}
        .hs-controls{bottom:96px}
        .hs-thumb{width:54px;height:54px}
        .cart-empty{display:grid;justify-items:center;gap:6px;padding:34px 18px}
        .cart-empty .empty-art{width:132px;height:132px;border-radius:50%;display:grid;place-items:center;font-size:56px;
            background:radial-gradient(circle at 35% 30%,rgba(245,181,46,.35),rgba(245,163,26,.08) 70%);margin-bottom:6px}
        .cart-empty h4{font-size:18px;font-weight:1000;color:var(--text)}
        .cart-empty p{font-size:13px;line-height:1.5;color:var(--text-muted);max-width:260px;margin:0 auto}
        .cart-empty .btn{margin-top:14px;width:100%;max-width:280px}
    }

    /* ===== TUN/KUN IKONKASI TO'G'RILANDI ===== */
    .theme-toggle .sun{opacity:0!important;transform:rotate(-80deg) scale(.4)!important}
    .theme-toggle .moon{opacity:1!important;transform:none!important}
    [data-theme="dark"] .theme-toggle .sun{opacity:1!important;transform:none!important}
    [data-theme="dark"] .theme-toggle .moon{opacity:0!important;transform:rotate(80deg) scale(.4)!important}

    /* ===== MOBIL: kichik sarlavha, butun rasm, sahifalar ===== */
    @media(max-width:900px){
        :root{--header-h:64px}
        .navbar{height:64px;padding:0 14px}
        .nav-left{gap:8px}
        .nav-left .brand,.nav-left .brand-logo-img{width:42px;height:42px}
        .nav-left .brand{flex-basis:42px}
        .nav-left .brand-title{font-size:30px!important;letter-spacing:-.5px}
        .nav-actions{gap:6px}
        .icon-button{width:40px!important;height:40px!important}
        .icon-button svg{width:19px!important;height:19px!important}

        .hero-screen{height:auto!important;min-height:0!important}
        .hs{aspect-ratio:4/3;height:auto}
        .hs-bg:not(.hs-video){object-fit:cover!important;object-position:center 40%;background:#2a1409}
        .hs-slide::after{background:linear-gradient(0deg,rgba(35,15,6,.55),transparent 55%)}
        .hero-screen{background:#1e0f07!important}
        .hs{background:#1e0f07!important}
        .hs-text{top:auto!important;bottom:148px;left:20px;transform:none!important;width:calc(100% - 40px);padding-right:10px}
        .hs-text h1{text-shadow:0 2px 12px rgba(0,0,0,.55)}
        .hs-text p{text-shadow:0 1px 8px rgba(0,0,0,.5)}
        .hs-text h1{font-size:19px;line-height:1.15;margin-bottom:6px}
        .hs-text p{font-size:11.5px;line-height:1.35;max-width:100%}
        .hs-controls{bottom:88px;left:18px;gap:8px}
        .hs-arrow{width:44px!important;height:44px!important;font-size:18px!important;border-radius:14px!important}
        .hs-thumbs{bottom:12px;left:50%}
        .hs-thumb{width:clamp(34px,9.4vw,40px);height:clamp(34px,9.4vw,40px);border-radius:10px}
        body.solid-header main{padding-top:64px}
        body.solid-header .navbar{background:#241309!important;box-shadow:0 10px 26px rgba(0,0,0,.4)!important;-webkit-backdrop-filter:none;backdrop-filter:none}
        body.solid-header .navbar::before{opacity:.5}

        body.app-mode .app-hidden{display:none!important}
        .cart-panel{padding-bottom:calc(88px + env(safe-area-inset-bottom))}
        .cart-footer{padding-bottom:14px}
        @keyframes pageIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
        body.app-mode main > section:not(.app-hidden){animation:pageIn .14s ease both}
    }
    .admin-cloud{margin-left:12px;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:900;background:rgba(150,138,124,.18);color:var(--text-muted)}
    .admin-cloud.on{background:rgba(46,160,67,.16);color:#2E7A3D}
    #orderDoneView h3{padding-right:0!important;text-align:center}
    .order-done{display:grid;justify-items:center;text-align:center;gap:10px;padding:8px 4px}
    .order-done .done-art{width:84px;height:84px;border-radius:50%;display:grid;place-items:center;font-size:38px;
        background:radial-gradient(circle at 35% 30%,rgba(70,180,95,.28),rgba(70,180,95,.06) 70%)}
    .order-done h3{font-size:22px;line-height:1.25}
    .done-code{display:inline-block;padding:7px 16px;border-radius:999px;background:var(--chip);font-size:14px;font-weight:800;color:var(--text-muted)}
    .done-code b{color:var(--text);letter-spacing:.06em}
    .done-box{width:100%;margin-top:6px;padding:14px;border-radius:16px;background:var(--surface);border:1px dashed var(--border);display:grid;gap:6px;font-size:13px;text-align:left}
    .done-box .dl{display:flex;justify-content:space-between;gap:12px}
    .done-box .dl b{font-weight:900}
    .done-note{font-size:12.5px;color:var(--text-muted);max-width:280px;margin:2px auto 0}
    .done-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-top:8px;width:100%}
    .done-actions .btn{flex:1;min-width:140px}
    .done-again{background:var(--chip);color:var(--text);font-weight:900}
    .only-app{display:none!important}
    @media(max-width:900px){
        body.app-mode .only-app:not(.app-hidden){display:block!important}
        .prof-head{display:flex;align-items:center;gap:10px;justify-content:space-between;margin:6px 0 16px}
        .prof-head h2{font-size:24px;font-weight:1000;letter-spacing:-.02em}
        .prof-pill{padding:6px 12px;border-radius:999px;background:rgba(245,163,26,.14);font-size:12px;font-weight:800;color:#9A4809}
        .prof-back{width:38px;height:38px;border:0;border-radius:50%;background:var(--chip);font-size:18px;color:var(--text)}
        .prof-head .prof-back+h2{margin-right:auto}
        .prof-hero{position:relative;overflow:hidden;padding:20px;border-radius:24px;margin-bottom:14px;
            background:linear-gradient(135deg,#3E1A0A 0%,#6E2D12 58%,#B5601A 100%);color:#FFF8EE;
            box-shadow:0 16px 34px -16px rgba(62,26,10,.55)}
        .prof-hero::before{content:"";position:absolute;top:-40px;right:-30px;width:150px;height:150px;border-radius:50%;
            background:radial-gradient(circle,rgba(248,188,69,.32),transparent 70%);pointer-events:none}
        .prof-user{position:relative;display:flex;align-items:center;gap:14px}
        .prof-avatar{width:56px;height:56px;border-radius:50%;flex:0 0 56px;overflow:hidden;display:grid;place-items:center;
            background:linear-gradient(145deg,#F8BC45,#E78D10);color:#3E1A0A;font-size:22px;font-weight:1000;
            border:2px solid rgba(255,255,255,.35);box-shadow:0 8px 18px rgba(0,0,0,.22)}
        .prof-avatar img{width:100%;height:100%;object-fit:cover}
        .prof-user-meta{min-width:0;flex:1}
        .prof-user-meta h3{font-size:18px;font-weight:900;line-height:1.2;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .prof-user-meta p{font-size:12.5px;color:rgba(255,243,224,.78);margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .prof-edit-chip{flex:0 0 auto;padding:8px 13px;border-radius:999px;border:1px solid rgba(255,255,255,.26);
            background:rgba(255,255,255,.14);backdrop-filter:blur(8px);color:#fff;font-size:12px;font-weight:800}
        .prof-guest-title{font-size:18px;font-weight:900;color:#fff;line-height:1.25}
        .prof-guest-sub{font-size:12.5px;color:rgba(255,243,224,.8);margin-top:4px;line-height:1.45}
        .prof-guest-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:15px}
        .prof-guest-btn{display:flex;align-items:center;justify-content:center;height:42px;border-radius:14px;font-size:13.5px;font-weight:800}
        .prof-guest-btn.primary{background:linear-gradient(135deg,#F8BC45,#F09A16);color:#3E1A0A;box-shadow:0 8px 18px -8px rgba(245,163,26,.7)}
        .prof-guest-btn.ghost{background:rgba(255,255,255,.14);color:#fff;border:1px solid rgba(255,255,255,.26)}
        .prof-quick{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
        .prof-qcard{display:flex;align-items:center;gap:11px;padding:13px 14px;border-radius:18px;background:#fff;
            border:1px solid rgba(90,38,16,.08);box-shadow:0 10px 24px -16px rgba(62,26,10,.22);color:var(--text);transition:transform .15s}
        .prof-qcard:active{transform:scale(.97)}
        .prof-qic{width:40px;height:40px;border-radius:13px;flex:0 0 40px;display:grid;place-items:center}
        .prof-qic.amber{background:rgba(245,163,26,.16);color:#B45309}
        .prof-qic.blue{background:rgba(34,158,217,.14);color:#0284C7}
        .prof-qcard strong{display:block;font-size:13.5px;font-weight:900;line-height:1.2}
        .prof-qcard small{display:block;font-size:11px;color:var(--text-muted);font-weight:700;margin-top:2px}
        .prof-section-lbl{font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);margin:0 0 8px 6px}
        .prof-list{display:grid;background:#fff;border:1px solid rgba(90,38,16,.08);border-radius:22px;overflow:hidden;
            box-shadow:0 12px 28px -16px rgba(62,26,10,.18)}
        .prof-row{display:flex;align-items:center;gap:13px;padding:14px 16px;background:transparent;border:0;
            border-bottom:1px solid rgba(90,38,16,.06);font-family:inherit;color:var(--text);text-align:left;width:100%;transition:background .15s}
        .prof-row:last-child{border-bottom:0}
        .prof-row:active{background:rgba(245,163,26,.09)}
        .pr-ic{width:38px;height:38px;border-radius:12px;flex:0 0 38px;background:rgba(245,163,26,.13);color:#9A4809;display:grid;place-items:center}
        .pr-ic.green{background:rgba(34,197,94,.13);color:#15803D}
        .pr-ic.rose{background:rgba(225,29,72,.11);color:#BE123C}
        .pr-ic.slate{background:rgba(71,85,105,.12);color:#334155}
        .pr-text{min-width:0;flex:1}
        .pr-text strong{display:block;font-size:14.5px;font-weight:800;line-height:1.25;color:var(--text)}
        .pr-text small{display:block;font-size:11.5px;font-weight:600;color:var(--text-muted);margin-top:1px}
        .pr-ar{margin-left:auto;color:#B5A495;font-size:20px;line-height:1}
        .prof-logout-bar{margin-top:14px}
        .prof-logout-bar button{width:100%;height:46px;border-radius:16px;border:1px solid rgba(185,28,28,.16);
            background:rgba(220,38,38,.07);color:#B91C1C;font-size:14px;font-weight:800;display:flex;align-items:center;justify-content:center;gap:8px}
        .ord-tabs{display:flex;gap:6px;padding:5px;background:var(--chip);border-radius:999px;margin-bottom:16px}
        .ord-tabs button{flex:1;border:0;background:transparent;padding:11px 0;border-radius:999px;font-family:inherit;font-size:14px;font-weight:900;color:var(--text-muted)}
        .ord-tabs button.active{background:#fff;color:var(--brand-red);box-shadow:0 6px 16px -12px rgba(60,30,10,.6)}
        [data-theme="dark"] .ord-tabs button.active{background:var(--surface-strong);color:var(--brand-gold)}
        .orders-list{display:grid;gap:10px}
        .ord-card{padding:14px;border-radius:16px;background:var(--surface);border:1px solid var(--border);display:grid;gap:6px}
        .ord-top{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:var(--text-muted);font-weight:800}
        .ord-top b{color:var(--text);font-size:15px}
        .ord-items{font-size:13px;color:var(--text-muted);font-weight:700}
        .ord-foot{display:flex;justify-content:space-between;font-weight:900}
        .ord-empty{display:grid;justify-items:center;gap:8px;text-align:center;padding:44px 10px;color:var(--text-muted)}
        .ord-empty .big{font-size:52px}
        .ord-empty b{color:var(--text);font-size:16px;font-weight:1000}
    }
    .ord-again{margin-top:4px;border:1px dashed var(--border);background:transparent;color:var(--brand-red);font-family:inherit;font-weight:900;font-size:12.5px;padding:9px;border-radius:12px}
    [data-theme="dark"] .ord-again{color:var(--brand-gold)}
    .admin-products{margin:10px 0 30px;padding:16px;border:1px solid var(--border);border-radius:18px;background:var(--surface)}
    .ap-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px}
    .ap-head h3{font-size:18px;font-weight:1000}
    .ap-list{display:grid;gap:8px}
    .ap-item{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:var(--surface-strong);font-size:13px;font-weight:800}
    .ap-item img{width:38px;height:38px;border-radius:9px;object-fit:cover}
    .ap-item .ap-price{margin-left:auto;color:var(--brand-red);font-weight:900}
    .ap-item button{border:1px solid var(--border);background:transparent;border-radius:8px;padding:5px 9px;font-size:12px;font-weight:900;color:var(--text);cursor:pointer}
    .ap-form[hidden]{display:none!important}
    .ap-form{display:grid;gap:8px;margin-top:12px;padding-top:12px;border-top:1px dashed var(--border)}
    .ap-form input,.ap-form select{padding:11px 13px;border-radius:12px;border:1px solid var(--border);background:var(--surface-strong);color:var(--text);font-family:inherit;font-size:14px;font-weight:700}
    .ap-check{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:var(--text-muted)}
    .ap-actions{display:flex;gap:8px}
/* ============================================================
   KULCHA HEADER — TO'LIQ TUZATISH (sticky + fon + ikonkalar)
   Bu blokni CSS faylining ENG OXIRIGA qo'ying.
   ============================================================ */

/* --- 1. Sticky'ni buzadigan overflow tuzatiladi --- */
html, body{
    overflow-x: clip;
}

/* --- 2. Header sticky + asl joyida --- */
header{
    position: sticky;
    top: 0;
    z-index: 1000;
    width: 100%;
    margin-bottom: calc(-1 * var(--header-h));
    background: transparent;
}

/* --- 3. Navbar foni: scroll bo'lmaganda shaffof --- */
.navbar{
    background: transparent !important;
    box-shadow: none !important;
    -webkit-backdrop-filter: none;
    backdrop-filter: none;
}
.navbar::after{ opacity: 0; }
.navbar::before{ opacity: .8; }

/* Scroll qilganda chiroyli glass (xiralashgan shisha) effekt */
.navbar.is-scrolled{
    background: rgba(44,20,10,.46) !important;
    -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
    backdrop-filter: blur(22px) saturate(160%) !important;
    border-bottom: 1px solid rgba(255,255,255,.18);
    box-shadow: 0 12px 32px rgba(25,10,4,.22) !important;
}
.navbar.is-scrolled::before{ opacity: 0 !important; }
[data-theme="dark"] .navbar.is-scrolled{
    background: rgba(25,15,11,.48) !important;
}

/* --- 4. IKONKALAR: shaffof, ramkasiz, oq rang, ko'rinadigan --- */
.navbar .icon-button,
.navbar .icon-button:hover,
.navbar .icon-button:active{
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}
.navbar .icon-button::before{ display: none !important; }

/* Ikonka SVG — har qanday fonda oq va ko'rinadigan */
.navbar .icon-button svg,
.navbar .icon-button .sun svg,
.navbar .icon-button .moon svg{
    color: #fff !important;
    stroke: currentColor;
    filter: drop-shadow(0 2px 5px rgba(30,12,5,.65)) drop-shadow(0 0 1px rgba(30,12,5,.5));
    opacity: 1 !important;
    visibility: visible !important;
}
.navbar .icon-button:hover svg{
    color: #fff !important;
}

/* Savat raqami */
.navbar .cart-count{
    background:#F5A31A!important;
    box-shadow: 0 0 0 2px rgba(30,12,5,.55) !important;
    color: #3b2205 !important;
    border-radius:999px!important;
    min-width:17px!important;
    width:auto!important;
    height:17px!important;
    padding:0 4px!important;
    font-size:9px!important;
}

/* --- 5. Tun/kun ikonkasi to'g'ri ko'rinishi --- */
.theme-toggle .sun{
    opacity: 0 !important;
    transform: rotate(-80deg) scale(.4) !important;
}
.theme-toggle .moon{
    opacity: 1 !important;
    transform: none !important;
}
[data-theme="dark"] .theme-toggle .sun{
    opacity: 1 !important;
    transform: none !important;
}
[data-theme="dark"] .theme-toggle .moon{
    opacity: 0 !important;
    transform: rotate(80deg) scale(.4) !important;
}

/* --- 6. Hero header ostidan boshlanishi (ko'rinish o'zgarmaydi) --- */
.hero-screen{ margin-top: 0; }

/* --- 7. Sticky uchun main/section overflow tozalash --- */
main{ overflow: visible; }
main > section{ overflow: visible; }

/* --- 8. Mobil ekranlarda sticky + fon saqlanadi --- */
@media (max-width: 900px){
    header{
        position: sticky;
        top: 0;
        margin-bottom: calc(-1 * 64px);
    }
    .navbar{
        background: transparent !important;
        box-shadow: none !important;
    }
    .navbar.is-scrolled,
    body.solid-header .navbar{
        background: rgba(44,20,10,.46) !important;
        -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
        backdrop-filter: blur(22px) saturate(160%) !important;
    }
    [data-theme="dark"] .navbar.is-scrolled,
    [data-theme="dark"] body.solid-header .navbar{
        background: rgba(25,15,11,.58) !important;
    }
    .hero-screen{ margin-top: 0; }

    /* Mobil ikonkalar o'lchami va ko'rinishi */
    .navbar .icon-button{
        width: 40px !important;
        height: 40px !important;
    }
    .navbar .icon-button svg{
        width: 19px !important;
        height: 19px !important;
        color: #fff !important;
    }
}

/* --- 9. iOS Safari sticky --- */
@supports (-webkit-touch-callout: none){
    header{
        position: -webkit-sticky;
        position: sticky;
    }
}


    .hs-video{width:100%;height:100%;object-fit:cover;background:#160c07;display:block}
    .hs-slide[data-video]{background:#160c07}
    .hs-slide[data-video]::after{display:none}

    /* ===== HEADER: ixcham va muvozanatli ko'rinish ===== */
    .navbar{
        gap:12px!important;
        padding-left:clamp(14px,2.2vw,30px)!important;
        padding-right:clamp(14px,2.2vw,30px)!important;
    }
    .nav-left{gap:8px!important;min-width:0}
    .nav-left .brand,
    .nav-left .brand-logo-img{
        width:42px!important;
        height:42px!important;
        flex-basis:42px!important;
    }
    .nav-left .brand-title{
        font-size:clamp(25px,2.2vw,31px)!important;
        line-height:1!important;
        letter-spacing:-.8px!important;
    }
    .nav-links{gap:clamp(12px,1.55vw,22px)!important}
    .nav-links a{
        font-size:13px!important;
        font-weight:650!important;
        padding:7px 0!important;
        white-space:nowrap;
    }
    .nav-actions{gap:7px!important}
    .navbar .icon-button{
        width:39px!important;
        height:39px!important;
        min-width:39px!important;
        font-size:16px!important;
        border-radius:50%;
    }
    .navbar .icon-button svg{
        width:18px!important;
        height:18px!important;
        stroke-width:1.8;
    }
    @media(max-width:1100px){
        .nav-links{gap:10px!important}
        .nav-links a{font-size:12px!important}
        .nav-actions{gap:5px!important}
        .navbar .icon-button{width:35px!important;height:35px!important;min-width:35px!important}
        .navbar .icon-button svg{width:17px!important;height:17px!important}
    }
    @media(max-width:900px){
        .nav-left .brand,.nav-left .brand-logo-img{
            width:39px!important;height:39px!important;flex-basis:39px!important;
        }
        .nav-left .brand-title{font-size:27px!important}
        .navbar .icon-button{width:35px!important;height:35px!important;min-width:35px!important}
    }
    @media(max-width:600px){
        .nav-left{gap:6px!important}
        .nav-left .brand,.nav-left .brand-logo-img{
            width:35px!important;height:35px!important;flex-basis:35px!important;
        }
        .nav-left .brand-title{font-size:24px!important;letter-spacing:-.6px!important}
        .nav-actions{gap:4px!important}
        .navbar .icon-button{width:32px!important;height:32px!important;min-width:32px!important}
        .navbar .icon-button svg{width:16px!important;height:16px!important}
    }



/* PROFIL TAHRIRLASH MODALI */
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
@media(max-width:480px){.profile-card{padding:20px 18px;border-radius:18px}.profile-card h2{font-size:18.5px}}
    .profile-logout-form{margin-top:18px;padding-top:16px;border-top:1px solid rgba(90,38,16,.1)}
    .profile-logout-btn{
        width:100%; min-height:44px; padding:10px 16px; display:flex; align-items:center; justify-content:center;
        gap:8px; border:1px solid rgba(142,27,18,.2); border-radius:12px;
        background:transparent; color:#8E1B12; font:600 13.5px inherit; letter-spacing:.01em;
        cursor:pointer; transition:background .2s ease,border-color .2s ease,color .2s ease;
    }
    .profile-logout-btn svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .profile-logout-btn:hover{background:rgba(142,27,18,.07);border-color:rgba(142,27,18,.38)}



    /* Headerdagi profil rasmi */
    .navbar .profile-header-avatar{
        padding:0!important;
        overflow:hidden;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:50%!important;
    }
    .navbar .profile-header-avatar img{
        display:block;
        width:100%;
        height:100%;
        object-fit:cover;
        border-radius:50%;
    }
    .navbar .profile-header-avatar span{
        font-size:17px;
        line-height:1;
    }
\n

    /* Profil rasmi yo'q paytdagi neytral ikonka */
    .navbar .profile-header-avatar .profile-placeholder-icon{
        width:18px!important;
        height:18px!important;
        display:block;
        fill:none!important;
        stroke:currentColor!important;
        stroke-width:1.7;
        stroke-linecap:round;
        stroke-linejoin:round;
        opacity:.78;
    }
\n
    @media(max-width:900px){
        .navbar .profile-header-avatar{display:none!important}
    }
    .mob-nav .mob-profile{
        appearance:none;-webkit-appearance:none;
        border:0;background:transparent;cursor:pointer;
        display:grid;justify-items:center;align-content:center;gap:3px;
        padding:6px 2px;border-radius:18px;
        color:#7A685A;
        font:inherit;font-size:10px;font-weight:700;letter-spacing:-.01em;
        transition:color .2s,background .2s;
    }
    .mob-nav .mob-profile svg,
    .mob-nav .mob-profile img{
        width:21px;height:21px;
    }
    .mob-nav .mob-profile img{
        display:block;object-fit:cover;border-radius:50%;
        border:1.5px solid currentColor;
    }
    .mob-nav .mob-profile.active{color:#F5A31A;background:rgba(245,163,26,.12)}
    .mob-nav .mob-profile .profile-placeholder-icon{
        fill:none;stroke:currentColor;stroke-width:1.8;
        stroke-linecap:round;stroke-linejoin:round;
    }
    @media(max-width:600px){
        .mob-nav .mob-profile{font-size:10.5px}
    }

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
    .ic{width:1.15em;height:1.15em;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;vertical-align:-.2em;flex:none}
    h3 > .ic{margin-right:8px}
    .about-point span .ic,.pr-ic .ic{width:18px;height:18px;vertical-align:middle}
    .of-location-btn .ic{margin-right:6px}
    .cat-head h3{display:flex;align-items:center}
    .cat-head h3 .ic{width:1.05em;height:1.05em}
    .cart-empty .empty-art .ic{width:56px;height:56px;stroke-width:1.6}
    .order-done .done-art .ic{width:40px;height:40px;stroke:#46b45f}
    .ord-empty .big .ic,.order-done .big .ic{width:1em;height:1em;stroke-width:1.6}
    .empty-products .ic{width:1.1em;height:1.1em}

        /* Shared header and gallery finish */
        @media(min-width:1101px){
            .navbar .nav-links a{font-size:16px!important}
            .navbar .nav-left .brand-title{font-size:clamp(34px,3vw,42px)!important;letter-spacing:-1px!important}
        }
        @media(min-width:901px) and (max-width:1100px){
            .navbar .nav-links{gap:8px!important}
            .navbar .nav-links a{font-size:13px!important}
        }
        .gallery-grid{grid-template-columns:repeat(3,minmax(0,1fr));grid-auto-rows:clamp(190px,22vw,260px);gap:18px}
        .gallery-item,.gallery-item:nth-child(1),.gallery-item:nth-child(3),.gallery-item:nth-child(5){grid-column:auto;grid-row:auto;border-radius:20px}
        .gallery-item{box-shadow:0 14px 32px rgba(66,31,13,.12);transition:transform .35s,box-shadow .35s}
        .gallery-item:hover{transform:translateY(-4px);box-shadow:0 20px 42px rgba(66,31,13,.2)}
        .gallery-item img{transition:transform .7s cubic-bezier(.2,.7,.2,1),filter .5s}
        .gallery-item:hover img{transform:scale(1.055);filter:saturate(1.08)}
        .gallery-item::after{content:"";opacity:.9;background:linear-gradient(0deg,rgba(30,12,5,.76),rgba(30,12,5,.04) 62%,transparent)}
        .gallery-caption{position:absolute;z-index:1;left:17px;right:17px;bottom:15px;display:flex;align-items:center;justify-content:space-between;gap:8px;color:#fff;font-size:15px;font-weight:900;text-shadow:0 2px 8px rgba(0,0,0,.28)}
        .gallery-caption small{flex:none;padding:5px 9px;border:1px solid rgba(255,255,255,.34);border-radius:999px;background:rgba(255,255,255,.14);font-size:10px;font-weight:800;letter-spacing:.03em;backdrop-filter:blur(8px)}
        .hs-thumbs{right:var(--pad);bottom:38px;gap:10px;padding:7px;border:1px solid rgba(255,255,255,.2);border-radius:20px;background:rgba(36,16,8,.32);backdrop-filter:blur(12px)}
        .hs-thumb{width:76px;height:76px;flex:none;border:2px solid rgba(255,255,255,.12);border-radius:18px;box-shadow:0 7px 16px rgba(0,0,0,.18);animation:hsThumbEnter .55s both;animation-delay:calc(var(--thumb-index,0)*55ms)}
        .hs-thumb:nth-child(2){--thumb-index:1}.hs-thumb:nth-child(3){--thumb-index:2}.hs-thumb:nth-child(4){--thumb-index:3}.hs-thumb:nth-child(5){--thumb-index:4}.hs-thumb:nth-child(6){--thumb-index:5}
        .hs-thumb.active{transform:translateY(-3px) scale(1.035);border-color:#fff;box-shadow:0 9px 22px rgba(0,0,0,.26),0 0 0 2px rgba(245,163,26,.48)}
        .hs-thumb.active::after{height:3px;border-radius:0 0 14px 14px;box-shadow:0 0 12px rgba(245,163,26,.9)}
        @keyframes hsThumbEnter{from{opacity:0;transform:translateY(8px) scale(.94)}to{opacity:.82;transform:none}}
        @media(max-width:900px){
            .gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:clamp(140px,39vw,210px);gap:12px}
            .gallery-caption{left:10px;right:10px;bottom:10px;font-size:12px;gap:5px}
            .gallery-caption small{padding:4px 6px;font-size:9px}
            .hs-thumbs{left:50%;right:auto;bottom:12px;transform:translateX(-50%);width:max-content;max-width:calc(100% - 28px);justify-content:center;gap:6px;padding:5px 7px;border-radius:15px}
            .hs-thumb{width:clamp(34px,9.4vw,40px);height:clamp(34px,9.4vw,40px);border-radius:10px}
            .hs-thumb.active{transform:translateY(-2px) scale(1.04)}
        }
        @media(prefers-reduced-motion:reduce){.hs-thumb{animation:none;opacity:.82}.gallery-item,.gallery-item img{transition:none}}

        /* Hero slider: animated image entrance, centered thumbnails and full video frame. */
        .hs-slide:not(.active) .hs-bg:not(.hs-video){transform:scale(1.12)}
        .hs-slide.active .hs-bg:not(.hs-video){animation:hsKenBurns var(--delay) cubic-bezier(.2,.6,.2,1) both}
        @keyframes hsKenBurns{from{transform:scale(1.12)}to{transform:scale(1)}}
        .hs-video{object-fit:cover!important;object-position:center;background:#160c07}
        .hs-controls{bottom:106px;left:var(--pad);gap:10px}
        .hs-arrow{width:48px;height:48px;border-radius:15px;font-size:20px}
        .hs-thumbs{left:50%;right:auto;bottom:22px;transform:translateX(-50%);gap:8px;padding:6px 8px}
        .hs-thumb{width:64px;height:64px;border-radius:15px}
        .hs-thumb.active{transform:translateY(-3px) scale(1.04)}
        .hs-thumb.active::after{animation-duration:var(--slide-duration,var(--delay))}
        .gallery-item{cursor:pointer}
        /* #about bo'limiga galereyadan tushganda sal tezroq va silliq ochilish */
        html.js-reveal-ready #about .story-visual.reveal,
        html.js-reveal-ready #about .story-copy.reveal{transition-duration:.75s!important}
        html.js-reveal-ready #about .story-copy.reveal > *{transition-duration:.65s!important}
        
        /* ===== SENIOR LUXURY FULL-PAGE PROFILE & ORDERS (DESKTOP + MOBILE) ===== */
        .prof-desk-backdrop{display:none!important}
        .prof-desk-back{
            display:none;
            align-items:center;
            gap:6px;
            height:38px;
            padding:0 15px;
            border-radius:999px;
            border:1px solid rgba(90,38,16,.16);
            background:#fff;
            color:#3a1e10;
            font-size:13px;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 4px 14px -6px rgba(42,18,8,.16);
            transition:transform .24s cubic-bezier(.22,1,.36,1),background .2s ease,color .2s ease,border-color .2s ease;
        }
        .prof-desk-back:hover{background:#3a1e10;border-color:#3a1e10;color:#fff8ee;transform:translateX(-2px)}
        @keyframes profPageIn{from{opacity:0;transform:translate3d(0,18px,0)}to{opacity:1;transform:translate3d(0,0,0)}}

        /* Shared luxury styling for #profile & #orders (works on ALL screen sizes!) */
        #profile .prof-head,#orders .orders-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-bottom:22px;
        }
        #profile .prof-head h2,#orders .orders-head h2{
            margin:0;
            font-family:"Playfair Display",Georgia,serif!important;
            font-size:clamp(26px,3.2vw,36px)!important;
            font-weight:600!important;
            color:#26160D!important;
            letter-spacing:-.015em;
        }
        #profile .prof-pill{
            padding:6px 13px;
            border-radius:999px;
            border:1px solid rgba(90,38,16,.16);
            background:rgba(255,255,255,.78);
            color:#6D5342;
            font-size:11px;
            font-weight:700;
            letter-spacing:.12em;
            text-transform:uppercase;
        }
        #profile .prof-hero{
            position:relative;
            overflow:hidden;
            padding:24px!important;
            margin-bottom:18px;
            border-radius:24px!important;
            background:
                radial-gradient(360px circle at 92% 10%, rgba(245,195,112,.22), transparent 60%),
                linear-gradient(135deg,#3A170E 0%,#5A2517 58%,#41190F 100%)!important;
            color:#FFF8EE!important;
            border:1px solid rgba(255,222,170,.16)!important;
            box-shadow:0 22px 48px -20px rgba(42,16,8,.48)!important;
            animation:profPageIn .5s cubic-bezier(.16,1,.3,1) both;
        }
        #profile .prof-user{
            display:flex;
            align-items:center;
            gap:16px;
        }
        #profile .prof-avatar{
            width:62px!important;
            height:62px!important;
            border-radius:50%!important;
            flex:none;
            overflow:hidden;
            display:grid;
            place-items:center;
            background:linear-gradient(135deg,#F7DFBA,#E5B567)!important;
            color:#341509!important;
            font-family:"Playfair Display",Georgia,serif;
            font-size:24px;
            font-weight:700;
            border:2px solid rgba(255,235,198,.55)!important;
            box-shadow:0 10px 24px -8px rgba(0,0,0,.35)!important;
        }
        #profile .prof-avatar img{width:100%;height:100%;object-fit:cover;display:block}
        #profile .prof-user-meta{min-width:0;flex:1}
        #profile .prof-user-meta h3{
            margin:0 0 3px;
            font-family:"Playfair Display",Georgia,serif;
            font-size:22px;
            font-weight:600;
            color:#FFF9F0;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        #profile .prof-user-meta p{
            margin:0;
            font-size:13.5px;
            color:rgba(255,240,218,.74);
            font-variant-numeric:tabular-nums;
        }
        #profile .prof-edit-chip{
            flex:none;
            padding:9px 16px!important;
            border-radius:999px!important;
            border:1px solid rgba(255,228,185,.34)!important;
            background:rgba(255,244,225,.12)!important;
            color:#FFF6E8!important;
            font-size:12.5px!important;
            font-weight:700!important;
            text-decoration:none;
            cursor:pointer;
            backdrop-filter:blur(8px);
            -webkit-backdrop-filter:blur(8px);
            transition:background .22s ease,color .22s ease,transform .22s ease,border-color .22s ease;
        }
        #profile .prof-edit-chip:hover{
            background:#F5CA7A!important;
            border-color:#F5CA7A!important;
            color:#2B1308!important;
            transform:translateY(-1px);
        }
        #profile .prof-guest-title{font-family:"Playfair Display",Georgia,serif;font-size:22px;font-weight:600;margin-bottom:6px;color:#FFF8EE}
        #profile .prof-guest-sub{font-size:13.5px;color:rgba(255,240,218,.76);margin:0 0 16px;line-height:1.5}
        #profile .prof-guest-actions{display:flex;gap:10px;flex-wrap:wrap}
        #profile .prof-guest-btn{padding:10px 18px;border-radius:12px!important;font-size:13.5px!important;font-weight:700;text-decoration:none;transition:transform .22s ease}
        #profile .prof-guest-btn.primary{background:#F5CA7A!important;color:#2B1308!important}
        #profile .prof-guest-btn.ghost{border:1px solid rgba(255,228,185,.38)!important;color:#FFF8EE!important}

        /* Quick 2-column action cards */
        #profile .prof-quick{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:14px;
            margin-bottom:20px;
            animation:profPageIn .55s .06s cubic-bezier(.16,1,.3,1) both;
        }
        #profile .prof-qcard{
            display:flex;
            align-items:center;
            gap:14px;
            padding:16px 18px!important;
            border-radius:20px!important;
            background:#FFFFFF!important;
            border:1px solid rgba(107,74,50,.12)!important;
            box-shadow:0 12px 30px -16px rgba(45,24,12,.14)!important;
            text-decoration:none;
            color:#26160D;
            transition:transform .28s cubic-bezier(.22,1,.36,1),box-shadow .28s ease,border-color .24s ease;
        }
        #profile .prof-qcard:hover{
            transform:translateY(-3px);
            border-color:rgba(200,146,59,.42)!important;
            box-shadow:0 20px 38px -18px rgba(45,24,12,.22)!important;
        }
        #profile .prof-qic{
            width:46px!important;
            height:46px!important;
            border-radius:14px!important;
            flex:none;
            display:grid;
            place-items:center;
            background:#F7EBD3!important;
            color:#7A4414!important;
            transition:transform .28s cubic-bezier(.22,1,.36,1);
        }
        #profile .prof-qic.blue{background:#E8F2FC!important;color:#1D5FA7!important}
        #profile .prof-qcard:hover .prof-qic{transform:scale(1.07)}
        #profile .prof-qic svg{width:21px;height:21px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
        #profile .prof-qcard b,#profile .prof-qcard strong{display:block;font-size:15px;font-weight:700;color:#26160D}
        #profile .prof-qcard span:not(.prof-qic){display:block;font-size:12.5px;color:#7D6A5B;margin-top:2px}

        /* Grouped Settings List */
        #profile .prof-sec-title{
            font-size:11.5px;
            font-weight:800;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:#8A7463;
            margin:0 0 10px 4px;
        }
        #profile .prof-list{
            border-radius:22px!important;
            background:#FFFFFF!important;
            border:1px solid rgba(107,74,50,.12)!important;
            box-shadow:0 14px 34px -16px rgba(45,24,12,.13)!important;
            overflow:hidden;
            margin-bottom:18px;
            animation:profPageIn .58s .12s cubic-bezier(.16,1,.3,1) both;
        }
        #profile .prof-row{
            width:100%;
            display:flex;
            align-items:center;
            gap:14px;
            padding:15px 18px!important;
            border:0;
            border-bottom:1px solid rgba(107,74,50,.08);
            background:transparent;
            text-align:left;
            text-decoration:none;
            color:#26160D;
            cursor:pointer;
            transition:background .2s ease;
        }
        #profile .prof-row:last-child{border-bottom:0}
        #profile .prof-row:hover{background:rgba(200,146,59,.07)}
        #profile .pr-ic{
            width:42px!important;
            height:42px!important;
            border-radius:13px!important;
            flex:none;
            display:grid;
            place-items:center;
            background:#F6EFE4!important;
            color:#4D2117!important;
        }
        #profile .pr-ic svg{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
        #profile .pr-txt{min-width:0;flex:1}
        #profile .pr-txt b,#profile .pr-txt strong{display:block;font-size:14.5px;font-weight:700;color:#26160D}
        #profile .pr-txt span{display:block;font-size:12.5px;color:#7D6A5B;margin-top:2px}
        #profile .pr-arr{
            color:#9E8A7A;
            font-size:19px;
            line-height:1;
            transition:transform .24s cubic-bezier(.22,1,.36,1),color .2s ease;
        }
        #profile .prof-row:hover .pr-arr{transform:translateX(4px);color:#4D2117}

        /* Sign-out bar */
        #profile .prof-logout-bar{animation:profPageIn .6s .18s cubic-bezier(.16,1,.3,1) both}
        #profile .prof-logout-bar button{
            width:100%;
            height:48px;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            border-radius:16px!important;
            border:1px solid rgba(142,27,18,.24)!important;
            background:rgba(142,27,18,.04)!important;
            color:#9B241A!important;
            font-size:14px;
            font-weight:700;
            cursor:pointer;
            transition:background .22s ease,color .22s ease,border-color .22s ease,transform .2s ease;
        }
        #profile .prof-logout-bar button:hover{
            background:#9B241A!important;
            border-color:#9B241A!important;
            color:#fff!important;
            transform:translateY(-1px);
        }

        /* Orders Full Page (#orders) */
        #orders .ord-back{
            display:inline-flex;align-items:center;gap:6px;height:38px;padding:0 14px;border-radius:999px;
            border:1px solid rgba(90,38,16,.16);background:#fff;color:#3a1e10;font-size:13px;font-weight:700;cursor:pointer;
            transition:background .2s ease,color .2s ease,transform .2s ease;
        }
        #orders .ord-back:hover{background:#3a1e10;color:#fff;transform:translateX(-2px)}
        #orders .ord-tabs{
            display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:5px;border-radius:16px;
            background:rgba(77,33,23,.07);margin-bottom:18px;
        }
        #orders .ord-tabs button{
            height:40px;border:0;border-radius:12px;background:transparent;color:#5A3B28;font-size:13.5px;font-weight:700;cursor:pointer;
            transition:background .24s ease,color .24s ease,box-shadow .24s ease;
        }
        #orders .ord-tabs button.active{
            background:linear-gradient(135deg,#4D2117,#752C1B);color:#FFF8EE;
            box-shadow:0 8px 18px -8px rgba(77,33,23,.48);
        }
        #orders .ord-card,#orders .ord-empty{
            padding:20px;border-radius:20px;background:#fff;border:1px solid rgba(107,74,50,.12);
            box-shadow:0 12px 30px -16px rgba(45,24,12,.14);margin-bottom:14px;
        }
        #orders .ord-empty{text-align:center;padding:42px 24px}
        #orders .ord-empty .big{width:54px;height:54px;margin:0 auto 14px;border-radius:16px;background:#F7EBD3;color:#7A4414;display:grid;place-items:center}
        #orders .ord-empty .big svg{width:26px;height:26px;fill:none;stroke:currentColor;stroke-width:1.8}
        #orders .ord-empty b{display:block;font-size:16px;color:#26160D;margin-bottom:6px}
        #orders .ord-empty span{font-size:13.5px;color:#7D6A5B}
        #orders .ord-top,#orders .ord-foot{display:flex;justify-content:space-between;align-items:center;gap:10px}
        #orders .ord-items{margin:10px 0;font-size:13.5px;color:#5A4537}
        #orders .ord-again{margin-top:12px;width:100%;height:40px;border:0;border-radius:12px;background:#F7EBD3;color:#4D2117;font-weight:700;cursor:pointer}

        @media (min-width:901px){
            body.desk-prof-open main > section:not(#profile),
            body.desk-prof-open .footer,
            body.desk-orders-open main > section:not(#orders),
            body.desk-orders-open .footer{
                display:none!important;
            }
            body.desk-prof-open header,
            body.desk-orders-open header{
                background:rgba(44,22,12,.92)!important;
                backdrop-filter:blur(14px)!important;
                -webkit-backdrop-filter:blur(14px)!important;
            }
            body.desk-prof-open,
            body.desk-orders-open{
                background:
                    radial-gradient(880px 520px at 14% 0%, rgba(212,163,83,.14), transparent 58%),
                    radial-gradient(700px 440px at 90% 10%, rgba(142,42,30,.06), transparent 55%),
                    #FAF6EE!important;
            }
            body.desk-prof-open #profile,
            body.desk-orders-open #orders{
                display:block!important;
                max-width:660px!important;
                min-height:calc(100vh - 78px)!important;
                margin:0 auto!important;
                padding:112px 24px 72px!important;
            }
            body.desk-prof-open #profile .prof-desk-back{display:inline-flex!important}
            .profile-modal{z-index:2100!important}
        }

        /* ===== SENIOR EDITORIAL EXPANDING CINEMA GALLERY ===== */
        #gallery .gallery-stage{position:relative;margin-top:6px}
        #gallery .gallery-grid{
            display:flex!important;
            gap:14px!important;
            height:clamp(400px,54vh,520px)!important;
            grid-template-columns:none!important;
            grid-auto-rows:auto!important;
            perspective:none!important;
        }
        #gallery .gallery-item,
        #gallery .gallery-item:nth-child(1),
        #gallery .gallery-item:nth-child(3),
        #gallery .gallery-item:nth-child(5){
            position:relative!important;
            flex:0.72 1 0%!important;
            min-width:0!important;
            height:100%!important;
            border-radius:24px!important;
            overflow:hidden!important;
            cursor:pointer!important;
            box-shadow:0 12px 30px -12px rgba(56,24,10,.18)!important;
            transform:translate3d(0,0,0)!important;
            transition:
                flex 1.18s cubic-bezier(.25,.9,.3,1),
                box-shadow .95s cubic-bezier(.25,.9,.3,1),
                transform .85s cubic-bezier(.25,.9,.3,1)!important;
            will-change:flex,transform!important;
            isolation:isolate;
        }
        #gallery .gallery-item.is-active{
            flex:3.9 1 0%!important;
            box-shadow:0 28px 60px -18px rgba(56,24,10,.34)!important;
        }
        #gallery .gallery-item:hover{
            transform:translate3d(0,-3px,0)!important;
        }
        #gallery .gallery-item img{
            width:100%!important;
            height:100%!important;
            object-fit:cover!important;
            border-radius:0!important;
            filter:none!important;
            transform:scale(1.06)!important;
            transition:transform 1.45s cubic-bezier(.22,1,.36,1)!important;
        }
        #gallery .gallery-item.is-active img{
            transform:scale(1.0)!important;
            animation:gKenBurns 7.5s ease-in-out infinite alternate;
        }
        @keyframes gKenBurns{
            0%{transform:scale(1.0) translate3d(0,0,0)}
            100%{transform:scale(1.055) translate3d(-0.8%,-0.6%,0)}
        }
        /* Subtle warm bottom vignette + cursor sheen (no blur, no sibling dimming) */
        #gallery .gallery-item::after{
            content:""!important;
            position:absolute!important;
            inset:0!important;
            pointer-events:none!important;
            opacity:1!important;
            background:
                radial-gradient(360px circle at var(--gx,50%) var(--gy,35%), rgba(255,235,200,.20), transparent 62%),
                linear-gradient(180deg, rgba(24,10,4,.06) 0%, rgba(24,10,4,0) 44%, rgba(24,10,4,.58) 100%)!important;
            transition:opacity .45s ease!important;
        }
        /* Scroll-in choreographed wave */
        html.js-reveal-ready #gallery .gallery-stage.reveal{opacity:1;transform:none}
        html.js-reveal-ready #gallery .gallery-stage.reveal .gallery-item{
            opacity:0!important;
            transform:translate3d(0,46px,0) scale(.95)!important;
            transition:
                opacity .85s cubic-bezier(.16,1,.3,1),
                transform .92s cubic-bezier(.16,1,.3,1),
                flex 1.18s cubic-bezier(.25,.9,.3,1),
                box-shadow .95s cubic-bezier(.25,.9,.3,1)!important;
        }
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item{
            opacity:1!important;
            transform:translate3d(0,0,0) scale(1)!important;
        }
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item:nth-child(2){transition-delay:.07s,.07s,0s,0s!important}
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item:nth-child(3){transition-delay:.14s,.14s,0s,0s!important}
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item:nth-child(4){transition-delay:.21s,.21s,0s,0s!important}
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item:nth-child(5){transition-delay:.28s,.28s,0s,0s!important}
        html.js-reveal-ready #gallery .gallery-stage.reveal.visible .gallery-item:nth-child(6){transition-delay:.35s,.35s,0s,0s!important}

        /* Index badge */
        #gallery .g-idx{
            position:absolute;
            top:16px;
            left:16px;
            z-index:2;
            padding:5px 11px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
            letter-spacing:.08em;
            font-variant-numeric:tabular-nums;
            color:#fff;
            background:rgba(30,14,7,.42);
            border:1px solid rgba(255,255,255,.24);
            backdrop-filter:blur(10px);
            -webkit-backdrop-filter:blur(10px);
            transition:background .4s ease,border-color .4s ease,color .4s ease,transform .45s cubic-bezier(.22,1,.36,1);
        }
        #gallery .gallery-item.is-active .g-idx{
            background:rgba(255,210,122,.92);
            border-color:rgba(255,235,180,.95);
            color:#2b1408;
            transform:scale(1.04);
        }

        /* Frosted editorial caption bar inside expanded panel */
        #gallery .g-overlay{
            position:absolute;
            left:18px;
            right:18px;
            bottom:18px;
            z-index:2;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            padding:12px 16px;
            border-radius:16px;
            background:rgba(28,13,6,.46);
            border:1px solid rgba(255,255,255,.18);
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            opacity:0;
            transform:translate3d(0,16px,0);
            pointer-events:none;
            transition:opacity .65s cubic-bezier(.22,1,.36,1),transform .78s cubic-bezier(.22,1,.36,1);
        }
        #gallery .gallery-item.is-active .g-overlay{
            opacity:1;
            transform:translate3d(0,0,0);
            transition-delay:.28s;
        }
        #gallery .g-title{
            color:#fff;
            font-size:15px;
            font-weight:600;
            letter-spacing:-.01em;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        #gallery .g-zoom{
            flex:none;
            width:34px;
            height:34px;
            border-radius:999px;
            display:grid;
            place-items:center;
            color:#2b1408;
            background:rgba(255,214,132,.95);
            box-shadow:0 6px 16px rgba(0,0,0,.22);
            transition:transform .35s cubic-bezier(.22,1,.36,1);
        }
        #gallery .gallery-item.is-active:hover .g-zoom{
            transform:scale(1.09) rotate(4deg);
        }

        /* Bottom cinema control bar */
        #gallery .gallery-bar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            margin-top:20px;
            padding:0 4px;
        }
        #gallery .g-counter{
            display:inline-flex;
            align-items:baseline;
            gap:5px;
            font-variant-numeric:tabular-nums;
            font-weight:700;
            color:var(--ink,#3a1e10);
        }
        #gallery .g-cur{
            font-size:20px;
            color:#b43a24;
            transition:transform .28s ease;
        }
        [data-theme="dark"] #gallery .g-cur{color:#ffd27a}
        #gallery .g-sep,#gallery .g-tot{
            font-size:13px;
            opacity:.55;
        }
        #gallery .g-dots{
            display:flex;
            align-items:center;
            gap:8px;
            flex:1;
            max-width:340px;
            justify-content:center;
        }
        #gallery .g-dot{
            position:relative;
            height:5px;
            width:22px;
            padding:0;
            border:0;
            border-radius:999px;
            background:rgba(92,48,26,.18);
            cursor:pointer;
            overflow:hidden;
            transition:width .85s cubic-bezier(.25,.9,.3,1),background .4s ease;
        }
        [data-theme="dark"] #gallery .g-dot{background:rgba(255,228,185,.2)}
        #gallery .g-dot.is-active{
            width:54px;
            background:rgba(180,58,36,.22);
        }
        [data-theme="dark"] #gallery .g-dot.is-active{background:rgba(255,210,122,.22)}
        #gallery .g-dot-fill{
            position:absolute;
            inset:0;
            border-radius:inherit;
            background:linear-gradient(90deg,#c84b2c,#f0a542);
            transform:scaleX(0);
            transform-origin:left center;
        }
        #gallery .g-dot.is-active .g-dot-fill{
            animation:gDotFill 5.6s linear forwards;
        }
        #gallery .gallery-stage.is-paused .g-dot.is-active .g-dot-fill{
            animation-play-state:paused;
        }
        @keyframes gDotFill{
            from{transform:scaleX(0)}
            to{transform:scaleX(1)}
        }
        #gallery .g-nav{
            display:flex;
            align-items:center;
            gap:10px;
        }
        #gallery .g-arrow{
            width:42px;
            height:42px;
            border-radius:999px;
            border:1px solid rgba(92,48,26,.18);
            background:rgba(255,250,242,.85);
            color:#3a1e10;
            display:grid;
            place-items:center;
            cursor:pointer;
            transition:transform .32s cubic-bezier(.22,1,.36,1),background .28s ease,border-color .28s ease,color .28s ease;
        }
        #gallery .g-arrow:hover{
            transform:scale(1.08);
            background:#3a1e10;
            border-color:#3a1e10;
            color:#fff6e8;
        }
        [data-theme="dark"] #gallery .g-arrow{
            background:rgba(48,24,14,.85);
            border-color:rgba(255,220,170,.22);
            color:#fff0d8;
        }
        [data-theme="dark"] #gallery .g-arrow:hover{
            background:#ffd27a;
            border-color:#ffd27a;
            color:#2b1408;
        }

        /* Mobile & Tablet: silky horizontal snap carousel */
        @media (max-width:860px){
            #gallery .gallery-grid{
                height:auto!important;
                gap:12px!important;
                overflow-x:auto!important;
                scroll-snap-type:x mandatory!important;
                -webkit-overflow-scrolling:touch;
                padding:4px 4px 12px!important;
                scrollbar-width:none;
            }
            #gallery .gallery-grid::-webkit-scrollbar{display:none}
            #gallery .gallery-item,
            #gallery .gallery-item:nth-child(1),
            #gallery .gallery-item:nth-child(3),
            #gallery .gallery-item:nth-child(5),
            #gallery .gallery-item.is-active{
                flex:0 0 82%!important;
                height:clamp(300px,72vw,390px)!important;
                scroll-snap-align:center;
                border-radius:22px!important;
            }
            #gallery .gallery-item .g-overlay{
                opacity:1;
                transform:none;
                padding:10px 13px;
            }
            #gallery .g-title{font-size:13.5px}
            #gallery .g-dots{max-width:180px}
        }
        @media (prefers-reduced-motion:reduce){
            #gallery .gallery-item.is-active img{animation:none!important}
            #gallery .g-dot.is-active .g-dot-fill{animation:none!important;transform:scaleX(1)}
        }
        .profile-register-cta{display:flex;align-items:center;justify-content:center;min-height:48px;margin:0 0 16px;padding:11px 18px;border-radius:14px;background:linear-gradient(120deg,#F5B52E,#F5A31A);color:#48200A;font-size:15px;font-weight:900;box-shadow:0 8px 22px rgba(245,163,26,.22)}
        .profile-register-cta:hover{transform:translateY(-2px)}
        @media(max-width:900px){
            .hs-controls{bottom:88px;left:18px}
            .hs-arrow{width:44px;height:44px;border-radius:14px}
            .hs-thumbs{bottom:12px}
            .hs-thumb{width:clamp(34px,9.4vw,40px);height:clamp(34px,9.4vw,40px)}
        }
        @media(max-width:600px){
            .hero-screen{height:clamp(320px,50svh,450px)!important;min-height:320px!important;max-height:450px}
            .hs{height:100%;aspect-ratio:auto}
            .hs-text{bottom:148px}
            .hs-controls{bottom:88px}
            .hs-thumbs{bottom:12px}
        }
        @media(prefers-reduced-motion:reduce){.hs-slide.active .hs-bg:not(.hs-video){animation:none;transform:none}}

        /* Keep the mobile header and bottom navigation compact on every page. */
        @media(max-width:900px){
            body.profile-page-open header{display:none!important}
            body.profile-page-open main{padding-top:0!important}
            body.profile-page-open #profile,body.profile-page-open #orders{padding-top:calc(14px + env(safe-area-inset-top))}
            :root{--header-h:64px}
            header{margin-bottom:-64px!important}
            .navbar{height:64px!important;padding:0 12px!important;gap:6px!important}
            .nav-left{gap:6px!important}
            .nav-left .brand,.nav-left .brand-logo-img{width:40px!important;height:40px!important;flex-basis:40px!important}
            .nav-left .brand-title{font-size:26px!important;line-height:1!important;letter-spacing:-.7px!important;font-family:'Arial Black',Arial,sans-serif!important}
            .nav-actions{gap:3px!important;flex-shrink:0}
            .navbar .icon-button{width:34px!important;height:34px!important;min-width:34px!important;padding:0!important}
            .navbar .icon-button svg{width:17px!important;height:17px!important}
            body{padding-bottom:calc(78px + env(safe-area-inset-bottom))!important}
            .mob-nav{left:14px!important;right:14px!important;bottom:calc(10px + env(safe-area-inset-bottom))!important;
                grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:4px!important;padding:6px 8px!important;border-radius:26px!important}
            .mob-nav a,.mob-nav .mob-profile{gap:3px!important;padding:6px 2px!important;font-size:10px!important;line-height:1.1!important;border-radius:18px!important}
            .mob-nav a svg,.mob-nav .mob-profile svg,.mob-nav .mob-profile img{width:19px!important;height:19px!important}
            .mob-cart{width:48px!important;height:42px!important;margin-top:0!important;border-radius:16px!important;box-shadow:0 8px 18px -6px rgba(231,141,16,.55),inset 0 1px 0 rgba(255,255,255,.45)!important}
            .mob-cart svg{width:20px!important;height:20px!important}
            .mob-cart-count{min-width:18px!important;height:18px!important;font-size:9.5px!important}
            .hs-thumbs{gap:5px!important;padding:4px 6px!important}
            .hs-thumb.active{transform:translateY(-2px) scale(1.1)!important;outline:2px solid #F5A31A;outline-offset:1px;z-index:3}
        }
        @media(max-width:360px){
            .navbar{padding:0 10px!important;gap:5px!important}
            .nav-left{gap:4px!important}
            .nav-left .brand,.nav-left .brand-logo-img{width:36px!important;height:36px!important;flex-basis:36px!important}
            .nav-left .brand-title{font-size:23px!important;letter-spacing:-.6px!important}
            .nav-actions{gap:2px!important}
            .navbar .icon-button{width:30px!important;height:30px!important;min-width:30px!important}
            .navbar .icon-button svg{width:15px!important;height:15px!important}
        }

        /* Three visible thumbnails, with a seamless looping carousel. */
        .hs-thumbs{
            --thumb-size:64px;
            --thumb-gap:10px;
            display:block!important;
            padding:2px;
            width:calc(var(--thumb-size) + var(--thumb-size) + var(--thumb-size) + var(--thumb-gap) + var(--thumb-gap) + 4px);
            overflow:visible;
            border:0!important;
            border-radius:0!important;
            background:transparent!important;
            box-shadow:none!important;
            -webkit-backdrop-filter:none!important;
            backdrop-filter:none!important;
        }
        .hs-thumb-window{
            width:calc(var(--thumb-size) + var(--thumb-size) + var(--thumb-size) + var(--thumb-gap) + var(--thumb-gap));
            overflow:hidden;
            border-radius:12px;
        }
        .hs-thumb-track{
            display:flex;
            flex-flow:row nowrap;
            gap:var(--thumb-gap);
            width:max-content;
            transition:transform .36s cubic-bezier(.22,.5,.3,1);
            will-change:transform;
        }
        .hs-thumb-window{display:block;max-width:100%;overflow:hidden;padding:4px 0}
        .hs-thumb-track .hs-thumb{display:block;min-width:var(--thumb-size);max-width:var(--thumb-size);white-space:nowrap;cursor:pointer}
        .hs-thumb-track .hs-thumb{width:var(--thumb-size)!important;height:var(--thumb-size)!important;flex:0 0 var(--thumb-size)!important;border-radius:12px!important;box-shadow:none!important;animation:none!important}
        .hs-thumb-track .hs-thumb.active{transform:scale(1.025)!important;border-color:var(--brand-yellow)!important;outline:0!important;z-index:2}
        @keyframes hsCircleReveal{from{clip-path:circle(0% at var(--rx,50%) var(--ry,50%))}to{clip-path:circle(150% at var(--rx,50%) var(--ry,50%))}}
        @keyframes hsCircleClose{from{clip-path:circle(85% at var(--rx,50%) var(--ry,50%))}to{clip-path:circle(0% at var(--rx,50%) var(--ry,50%))}}
        @keyframes hsSlideInLeft{from{opacity:0;transform:translate3d(-56px,0,0)}to{opacity:1;transform:translate3d(0,0,0)}}
        @keyframes hsSlideInRight{from{opacity:0;transform:translate3d(56px,0,0)}to{opacity:1;transform:translate3d(0,0,0)}}
        .hs-slide{transition:opacity .45s ease,visibility .45s}
        .hs-slide.prev-slide{opacity:1;visibility:visible;z-index:1;transition:none}
        .hs-slide.prev-slide.hs-close{z-index:3;will-change:clip-path;transform:translateZ(0)!important;animation:hsCircleClose .78s cubic-bezier(.32,.05,.25,1) both!important}
        .hs-slide.active{z-index:2;animation:none!important;transform:none!important}
        .hs-slide.active.hs-under{opacity:1;visibility:visible;transition:none}
        .hs-slide.active.hs-reveal{opacity:1;visibility:visible;transition:none;will-change:clip-path;transform:translateZ(0)!important;animation:hsCircleReveal 2.4s cubic-bezier(.25,.6,.35,1) both!important}
        .hs-slide .hs-bg:not(.hs-video){transform:scale(1.035);transition:transform .75s ease}
        .hs-slide.active .hs-bg:not(.hs-video){transform:scale(1)!important;animation:none!important}
        .hs-slide[data-video]::before{display:none!important}
        .hs-video{position:relative;z-index:1;object-fit:cover!important;object-position:center;background:#160c07!important}
        .hs-text h1,.hs-text p{opacity:0;filter:none;transform:translate3d(-56px,0,0)}
        .hs-slide:nth-child(3) .hs-text h1,.hs-slide:nth-child(3) .hs-text p{transform:translate3d(56px,0,0)}
        .hs-slide.active .hs-text h1{animation:hsSlideInLeft .75s cubic-bezier(.22,.61,.36,1) .38s both!important}
        .hs-slide.active .hs-text p{animation:hsSlideInLeft .75s cubic-bezier(.22,.61,.36,1) .54s both!important}
        .hs-slide.active:nth-child(3) .hs-text h1{animation:hsSlideInRight .75s cubic-bezier(.22,.61,.36,1) .38s both!important}
        .hs-slide.active:nth-child(3) .hs-text p{animation:hsSlideInRight .75s cubic-bezier(.22,.61,.36,1) .54s both!important}
        @media(max-width:900px){
            .hs-thumbs{
                --thumb-size:clamp(48px,13vw,56px);
                --thumb-gap:7px;
                padding:2px;
                width:calc(var(--thumb-size) + var(--thumb-size) + var(--thumb-size) + var(--thumb-gap) + var(--thumb-gap) + 4px);
            }
        }
        @media(max-width:600px){
            .hero-screen{height:clamp(320px,50svh,450px)!important;min-height:320px!important;max-height:450px}
            .hs-text{bottom:128px}
            .hs-controls{bottom:82px}
            .hs-thumbs{bottom:10px}
        }
        @media(max-width:380px){
            .hs-thumbs{
                --thumb-size:clamp(46px,12.5vw,50px);
                --thumb-gap:6px;
                width:calc(var(--thumb-size) + var(--thumb-size) + var(--thumb-size) + var(--thumb-gap) + var(--thumb-gap) + 4px);
            }
        }
        @media(prefers-reduced-motion:reduce){
            .hs-thumb-track,.hs-slide.active,.hs-slide .hs-bg{transition:none!important;animation:none!important}
        }
        .mobile-order-setup{display:none}
        .of-pickup-branch{margin:-2px 0 14px;padding:12px 14px;border:1px solid rgba(180,124,34,.28);border-radius:14px;background:rgba(245,181,46,.11);color:var(--text);font-size:14px;line-height:1.45}
        .of-pickup-branch[hidden]{display:none}
        .of-pickup-chooser{margin:-2px 0 14px}
        .of-pickup-chooser[hidden]{display:none}
        .of-pickup-chooser select{width:100%;padding:12px 14px;border:1px solid var(--border);border-radius:14px;background:var(--surface-strong);color:var(--text);font-family:inherit;font-size:15px;font-weight:700}
        @media(max-width:600px){
            .mobile-order-setup{display:block!important;padding:14px 14px 18px;background:transparent!important;border-bottom-color:transparent!important}
            .mobile-order-card{width:min(100%,560px);margin:0 auto;padding:16px;border:1px solid var(--border);border-radius:22px;background:var(--surface-strong);box-shadow:var(--shadow)}
            .mobile-order-card h2{margin:0 0 12px;color:var(--text);font-size:20px;line-height:1.2;font-weight:1000}
            .mobile-order-methods{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:repeat(2,80px);gap:8px}
            .mobile-order-method{position:relative;display:flex;align-items:flex-start;min-height:0;padding:12px 11px;border:1px solid rgba(123,82,42,.14);border-radius:18px;overflow:hidden;background:linear-gradient(140deg,#fff5df,#f3dfba);color:#482512;font-family:inherit;font-size:13px;font-weight:900;line-height:1.2;text-align:left;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent;box-shadow:0 5px 16px rgba(90,38,16,.05);isolation:isolate}
            .mobile-order-method[data-mobile-order-mode="delivery"]{grid-column:2;grid-row:1 / span 2}
            .mobile-order-method[data-mobile-order-mode="pickup"]{grid-column:1;grid-row:1}
            .mobile-order-method[data-mobile-order-mode="preorder"]{grid-column:1;grid-row:2}
            .mobile-order-method.active{border-color:#eda51f;background:linear-gradient(140deg,#ffedc4,#efcf8d);box-shadow:0 7px 20px rgba(195,133,27,.16)}
            .mobile-order-label{position:relative;z-index:2;max-width:76%;pointer-events:none}
            .mobile-order-method::after{content:"›";position:absolute;left:10px;bottom:8px;z-index:2;width:22px;height:22px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.9);color:#6d4324;font-size:20px;line-height:1;pointer-events:none}
            .mobile-order-art{position:absolute;right:-4px;bottom:-7px;z-index:1;width:58px;height:58px;opacity:.92;filter:drop-shadow(0 4px 5px rgba(87,52,24,.12));pointer-events:none}
            .mobile-order-art-scooter{right:4px;bottom:3px;width:clamp(126px,39vw,158px);height:104px;object-fit:contain}
            .mobile-order-art-clock{width:58px;height:58px}
            .mobile-pickup-branches{margin-top:18px}
            .mobile-pickup-branches[hidden]{display:none}
            .mobile-pickup-branches>p{margin:0 0 10px;color:var(--muted);font-size:14px;font-weight:900}
            .mobile-branch-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
            .mobile-branch-option{min-height:68px;padding:12px 10px;border:1px solid var(--border);border-radius:16px;background:var(--surface);color:var(--text);font-family:inherit;font-size:13px;font-weight:800;line-height:1.3;text-align:left;cursor:pointer}
            .mobile-branch-option.active{border-color:#d99a23;background:rgba(245,181,46,.18);box-shadow:inset 0 0 0 1px rgba(217,154,35,.2)}
            .mobile-order-next{width:100%;margin-top:12px;min-height:44px;text-align:center}
            .mobile-order-next[aria-disabled="true"]{opacity:.48;pointer-events:none}
        }
        @media(max-width:380px){.mobile-order-card{padding:14px}.mobile-order-method{font-size:11.5px}.mobile-branch-option{font-size:12px}}

        .home-cat-all{display:inline-flex;align-items:center;gap:8px;margin-top:12px;padding:9px 16px;border:1px solid var(--border);border-radius:999px;background:var(--surface-strong);color:var(--text);font-size:13px;font-weight:900;transition:transform .2s,border-color .2s,background .2s}
        .home-cat-all:hover{transform:translateY(-2px);border-color:rgba(245,163,26,.55);background:var(--chip)}
        .promo-grid .home-cat-all{grid-column:1/-1;justify-self:center}
        .cart-empty{gap:13px!important;padding:42px 20px 48px!important}
        .cart-empty h4{margin:0 0 2px;max-width:310px;line-height:1.3}
        .cart-empty p{max-width:300px!important;line-height:1.6!important}
        .cart-empty .btn{margin-top:5px!important}
        [data-theme="dark"] .promo-banner{background:linear-gradient(120deg,#59231B,#713418 55%,#895114);color:#FFF8ED;box-shadow:0 24px 56px -34px rgba(0,0,0,.72)}
        [data-theme="dark"] .promo-timer.is-on{background:#FFF1D9;color:#542214}
        [data-theme="dark"] .mob-nav a{color:rgba(255,241,217,.84)}
        @media(max-width:600px){
            [data-theme="dark"] .mobile-order-card{background:#281D16;border-color:rgba(255,204,112,.24);box-shadow:0 12px 30px rgba(0,0,0,.28)}
            [data-theme="dark"] .mobile-order-method{background:linear-gradient(140deg,#3B2D24,#2D211A);border-color:rgba(255,224,176,.2);color:#FFF3DF;box-shadow:0 5px 16px rgba(0,0,0,.2)}
            [data-theme="dark"] .mobile-order-method.active{background:linear-gradient(140deg,#73552C,#533919);border-color:#F5B52E;box-shadow:0 7px 20px rgba(0,0,0,.32)}
            [data-theme="dark"] .mobile-order-method::after{background:#FFF3DF;color:#492711}
            [data-theme="dark"] .mobile-order-art{filter:brightness(1.18) drop-shadow(0 4px 5px rgba(0,0,0,.22))}
            [data-theme="dark"] .mobile-branch-option{background:#34251B;border-color:rgba(255,224,176,.2);color:#FFF3DF}
            [data-theme="dark"] .mobile-branch-option.active{background:rgba(245,181,46,.2);border-color:#F5B52E}
            [data-theme="dark"] .mobile-order-next{background:linear-gradient(135deg,#F5A31A,#FBC45E);color:#3B2205}
        }
        @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}

/* Functionality-specific styles retained from the working welcome file */
.lightbox{position:fixed;inset:0;z-index:2000;display:none;place-items:center;background:rgba(12,5,2,.94);backdrop-filter:blur(15px);padding:50px 65px}
.lightbox.open{display:grid}
.lightbox img{max-width:100%;max-height:85vh;object-fit:contain;border-radius:15px}
.lightbox button{position:absolute;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.12);color:#fff;width:46px;height:46px;border-radius:50%;font-size:23px}
.lightbox-close{top:20px;right:20px}
.lightbox-prev{left:20px;top:50%}
.lightbox-next{right:20px;top:50%}
@media(max-width:700px){.lightbox{padding:45px 15px}.lightbox-prev{left:8px}.lightbox-next{right:8px}}

/* ===== BUYURTMA: majburiy maydonlar, xarita tugmasi, to'lov ===== */
.toast-container{z-index:3600}
.of-location-wrap[hidden]{display:none}
.of-error{display:none;color:#e5484d;font-size:12.5px;font-weight:900;line-height:1.4}
.of-invalid>.of-error{display:block}
.of-field.of-invalid input,
.of-location-wrap.of-invalid .of-location-btn,
.of-location-wrap.of-invalid #ofAddr{border-color:#e5484d;box-shadow:0 0 0 3px rgba(229,72,77,.16)}
.of-location-btn.is-set{border-color:#46b45f;background:rgba(70,180,95,.12)}
.of-static{display:block;text-align:center;cursor:default}
#ofPayNote{margin-top:-2px}
.kmap-empty{padding:10px 12px;font-size:13px;font-weight:700;color:var(--text-muted)}
.kmap-search .kmap-gps{flex:0 0 auto;width:40px;height:40px;padding:0;display:grid;place-items:center}

/* Smooth page transition & #gallery scroll offset */
body.page-leaving { opacity: 0; transition: opacity .08s ease; }
@keyframes kulchaFadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }
#gallery { scroll-margin-top: 50px !important; padding-top: 0 !important; }
#gallery .section-heading { margin-bottom: 22px !important; }
@media (max-width: 900px) { #gallery { scroll-margin-top: 48px !important; padding-top: 0 !important; } }

/* Compact Kulcha map pin with pulsing signal */
.findus-pin {
    left: 50% !important;
    top: 47% !important;
    transform: translate(-50%, -100%) !important;
    gap: 0 !important;
}
.findus-pin-inner {
    width: 58px !important;
    height: 58px !important;
    border: 3.5px solid #fff !important;
    background: linear-gradient(145deg, #8C401D, #4A1E0B) !important;
    box-shadow: 0 8px 22px rgba(30, 20, 10, .34) !important;
    animation: none !important;
    position: relative;
    z-index: 2;
}
.findus-pin-inner img {
    width: 70% !important;
    height: 70% !important;
    animation: none !important;
}
.findus-pin-stem {
    width: 3px;
    height: 13px;
    background: rgba(255, 255, 255, .95);
    box-shadow: 0 1px 4px rgba(0, 0, 0, .25);
    z-index: 2;
}
.findus-pin-dot {
    position: relative;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #131110;
    border: 2.5px solid #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .35);
    z-index: 2;
}
.findus-pin-dot::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 50%;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: rgba(19, 17, 16, .34);
    border: 0;
    transform: translate(-50%, -50%) scale(1);
    animation: findusSignal 3s cubic-bezier(.22, .61, .36, 1) infinite;
    pointer-events: none;
}
.findus-pin-dot::after {
    display: none;
}
@keyframes findusSignal {
    0%   { transform: translate(-50%, -50%) scale(1); opacity: .92; }
    65%  { opacity: .42; }
    100% { transform: translate(-50%, -50%) scale(4.8); opacity: 0; }
}
.findus-map-logo { animation: findusTileGlow 3s ease-in-out infinite !important; }
.findus-map-logo img { animation: findusLogoGlow 3s ease-in-out infinite !important; }


.findus-canvas .leaflet-tile { max-width: none !important; max-height: none !important; }
.findus-canvas .leaflet-control-attribution { font-size: 10px !important; background: rgba(255,255,255,.72) !important; }
.findus-leaflet-pin { background: none !important; border: 0 !important; overflow: visible !important; }
.findus-leaflet-pin .findus-pin {
    position: relative !important;
    left: auto !important;
    top: auto !important;
    transform: none !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 0 !important;
}

#promoGrid .product-image {
  background: #fff !important;
}
#promoGrid .product-image img {
  object-fit: contain !important;
  padding: 8px;
}
@media (max-width: 600px) {
  #promoGrid .product-image {
    height: auto !important;
    aspect-ratio: 4 / 3;
  }
  #promoGrid .product-image img {
    padding: 6px;
  }
}

/* ===== SAHIFALARARO SILLIQ O'TISH (View Transitions) ===== */
@view-transition { navigation: auto; }
::view-transition-old(root),
::view-transition-new(root) {
  animation-duration: .34s;
  animation-timing-function: cubic-bezier(.22, 1, .36, 1);
}

/* ===== HEADER: silliq Safari/Chrome scroll + shisha hiralashishi ===== */
header {
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  right: 0 !important;
  width: 100% !important;
  z-index: 1000 !important;
  margin-bottom: 0 !important;
  isolation: auto !important;
  background: transparent !important;
  -webkit-transform: translate3d(0, 0, 0);
  transform: translate3d(0, 0, 0);
}
.navbar {
  height: 78px !important;
  min-height: 0 !important;
  padding-top: 0 !important;
  padding-bottom: 0 !important;
  transition: background-color .35s ease, box-shadow .35s ease, border-color .35s ease !important;
}
.nav-left .brand,
.nav-left .brand-logo-img {
  width: 42px !important;
  height: 42px !important;
  flex-basis: 42px !important;
}
.nav-left .brand-title {
  font-size: clamp(26px, 2.2vw, 31px) !important;
  line-height: 1 !important;
}
.navbar.is-scrolled,
body.solid-header .navbar {
  background: rgba(40, 18, 9, .54) !important;
  -webkit-backdrop-filter: blur(18px) saturate(165%) !important;
  backdrop-filter: blur(18px) saturate(165%) !important;
  border-bottom: 1px solid rgba(255, 255, 255, .18) !important;
  box-shadow: 0 10px 28px rgba(25, 10, 4, .22) !important;
}
.lang-menu {
  z-index: 2200 !important;
}
@media (max-width: 900px) {
  .navbar,
  .navbar.is-scrolled,
  body.solid-header .navbar {
    height: 64px !important;
  }
}
.navbar.is-scrolled::before {
  opacity: 0 !important;
}

#ofPreorderWrap[hidden]{display:none!important}

/* Hero media controls: full thumbnail corners, no stuck yellow press state. */
.hs-arrow{
    -webkit-tap-highlight-color:transparent;
    touch-action:manipulation;
    background:#FFF8F0!important;
    color:#5A2610!important;
    box-shadow:0 8px 18px rgba(28,12,5,.18);
}
.hs-arrow:hover,
.hs-arrow:focus,
.hs-arrow:active{
    background:#FFF8F0!important;
    color:#5A2610!important;
    transform:none;
}
.hs-arrow:focus{outline:none}
.hs-arrow:focus-visible{outline:2px solid #FFF8F0;outline-offset:3px}
@media (hover:hover) and (pointer:fine){
    .hs-arrow:hover{background:#FFFDF9!important;transform:translateY(-1px)}
}
.hs-arrow:active{transform:scale(.96)}
.hs-thumbs{
    width:max-content!important;
    max-width:calc(100% - 24px)!important;
    padding:0!important;
    overflow:visible!important;
}
.hs-thumb-window{
    width:calc((var(--thumb-size) * 3) + (var(--thumb-gap) * 2) + 12px)!important;
    max-width:none!important;
    padding:6px!important;
    overflow:hidden!important;
    border-radius:16px;
}
.hs-thumb-track .hs-thumb{
    border-radius:12px!important;
    border:2px solid rgba(255,248,240,.55)!important;
    background:#2A1409!important;
}
.hs-thumb-track .hs-thumb.active{
    transform:none!important;
    border-color:#FFF8F0!important;
    box-shadow:0 0 0 2px rgba(245,163,26,.9)!important;
}
@media (max-width:760px){
    #kulchaShowcase.section.kulcha-showcase{
        padding-top:26px;
        padding-bottom:44px;
    }
}
@media (max-width:600px){
    .hero-screen .hs-text,
    .hero-screen .hs-slide:nth-child(3) .hs-text{
        bottom:96px;
    }
}
#heroSlider{touch-action:pan-y}
@media (max-width:900px){
    body{padding-bottom:0!important}
    body:has(.mob-nav) .footer.is-minimal{
        padding-bottom:calc(92px + env(safe-area-inset-bottom))!important;
    }
}
#profile .prof-hero{
    padding:22px 20px 20px!important;
    border-radius:28px!important;
    background:
        radial-gradient(280px circle at 100% 0%, rgba(245,202,122,.28), transparent 58%),
        linear-gradient(145deg,#2C120C 0%,#5A2716 52%,#7A3A16 100%)!important;
    box-shadow:0 24px 46px -24px rgba(42,16,8,.62)!important;
}
#profile .prof-hero::before{
    display:block!important;
    width:180px;
    height:180px;
    background:radial-gradient(circle,rgba(248,210,140,.28),transparent 68%);
}
#profile .prof-user{align-items:center;gap:12px}
#profile .prof-user-meta{min-width:0;flex:1 1 auto}
#profile .prof-avatar-wrap{
    flex:0 0 auto;
    padding:3px;
    border-radius:50%;
    background:linear-gradient(145deg,#F8E2B0,#C8892E 55%,#F6D48A);
    box-shadow:0 12px 24px -12px rgba(0,0,0,.55);
}
#profile .prof-avatar{
    width:68px!important;
    height:68px!important;
    border:0!important;
    background:linear-gradient(160deg,#FFF6E4,#E7C27A)!important;
    color:#3A180C!important;
    font-family:"Playfair Display",Georgia,serif!important;
    font-size:28px!important;
    font-weight:600!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.7)!important;
}
#profile .prof-kicker{
    display:inline-flex;
    margin:0 0 6px;
    padding:3px 8px;
    border-radius:999px;
    background:rgba(245,202,122,.16);
    color:#F6D48A;
    font-size:10px;
    font-weight:800;
    letter-spacing:.16em;
    text-transform:uppercase;
}
#profile .prof-user-meta h3{
    font-family:"Playfair Display",Georgia,serif!important;
    font-size:24px!important;
    font-weight:600!important;
    letter-spacing:-.03em;
    line-height:1.08;
    color:#FFF9F1!important;
    white-space:normal!important;
    overflow:visible!important;
    text-overflow:unset!important;
}
#profile .prof-user-meta p{
    margin-top:6px!important;
    font-size:13px!important;
    letter-spacing:.03em;
    color:rgba(255,241,220,.78)!important;
    font-variant-numeric:tabular-nums;
}
#profile .prof-edit-chip{
    flex:0 0 auto;
    border-radius:999px!important;
    background:rgba(255,246,230,.14)!important;
    border:1px solid rgba(246,212,138,.4)!important;
    color:#FFF6E8!important;
    font-weight:700!important;
    padding:8px 12px!important;
}
#profile .prof-guest-title{
    font-family:"Playfair Display",Georgia,serif!important;
    font-size:28px!important;
    font-weight:600!important;
    letter-spacing:-.03em;
    line-height:1.05;
}
#profile .prof-quick{
    grid-template-columns:1fr!important;
    gap:12px!important;
}
#profile .prof-qcard{
    align-items:center;
    gap:14px;
    padding:16px 16px!important;
    border-radius:22px!important;
    background:linear-gradient(180deg,#FFFFFF,#FFF9F2)!important;
    border:1px solid rgba(107,74,50,.1)!important;
    box-shadow:0 16px 32px -22px rgba(45,24,12,.28)!important;
}
#profile .prof-qcopy{min-width:0;flex:1}
#profile .prof-qcard strong,
#profile .prof-qcopy strong{
    display:block;
    font-family:"Playfair Display",Georgia,serif!important;
    font-size:22px!important;
    font-weight:600!important;
    letter-spacing:-.02em;
    line-height:1.05;
    color:#2A160E!important;
}
#profile .prof-qcard small,
#profile .prof-qcopy small{
    display:block;
    margin-top:4px;
    font-size:13px!important;
    font-weight:600;
    color:#7A6556!important;
    line-height:1.35;
}
#profile .prof-qic{
    width:54px!important;
    height:54px!important;
    border-radius:18px!important;
    background:linear-gradient(160deg,#FFF4DE,#F0D3A2)!important;
    color:#6A3412!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.7);
}
#profile .prof-qcard-tg{
    background:linear-gradient(135deg,#F3FBFF 0%,#FFFFFF 58%,#F7FCFF 100%)!important;
    border-color:rgba(34,158,217,.2)!important;
}
#profile .prof-qic.prof-tg-logo,
#profile .prof-qic.blue.prof-tg-logo{
    width:58px!important;
    height:58px!important;
    border-radius:20px!important;
    background:linear-gradient(160deg,#4EC3F7 0%,#1E96D4 55%,#1277B0 100%)!important;
    color:#fff!important;
    box-shadow:0 14px 24px -12px rgba(18,119,176,.85), inset 0 1px 0 rgba(255,255,255,.35);
}
#profile .prof-qic svg{width:24px!important;height:24px!important}
#profile .prof-tg-logo svg{
    width:30px!important;
    height:30px!important;
    fill:#fff!important;
    stroke:none!important;
}
#profile .prof-qcard-tg em{
    display:inline-flex;
    margin-top:7px;
    padding:3px 8px;
    border-radius:999px;
    background:rgba(30,150,212,.1);
    color:#1478AE;
    font-style:normal;
    font-size:12px;
    font-weight:800;
    letter-spacing:.01em;
}
#profile .prof-section-lbl{
    margin:8px 0 10px 4px;
    font-family:"Playfair Display",Georgia,serif;
    font-size:18px!important;
    font-weight:600!important;
    letter-spacing:-.01em!important;
    text-transform:none!important;
    color:#3A2418!important;
}
#profile .prof-list{
    border-radius:24px!important;
    background:#fff!important;
    box-shadow:0 16px 34px -24px rgba(45,24,12,.28)!important;
}
#profile .prof-row{padding:16px 16px!important}
#profile .pr-ic{
    width:46px!important;
    height:46px!important;
    border-radius:15px!important;
    background:#F7EFE4!important;
}
#profile .pr-text strong{
    font-family:"DM Sans","Nunito",sans-serif;
    font-size:16px!important;
    font-weight:750;
    letter-spacing:-.015em;
    color:#24140E!important;
}
#profile .pr-text small{
    font-size:12.5px!important;
    line-height:1.4;
    color:#7A6556!important;
}
#profile .pr-ar{
    width:28px;
    height:28px;
    border-radius:50%;
    display:grid;
    place-items:center;
    background:#F7F1E8;
    color:#8A6A52;
    font-size:18px;
}
</style>
</head>
<body>

    <div class="ambient" aria-hidden="true">
        <div class="orb one"></div>
        <div class="orb two"></div>
        <div class="orb three"></div>
    </div>

    <!-- HEADER -->
    <header>
        <nav class="navbar" id="navbar" aria-label="Asosiy navigatsiya">
            <div class="nav-left">
                <a href="/" class="brand" aria-label="Kulcha bosh sahifa">
                    <img class="logo-img brand-logo-img" alt="Kulcha logotipi" width="64" height="64">
                </a>
                <h1 style="font-size: 40px; font-family: 'Arial Black', sans-serif; color: #fff; -webkit-text-fill-color: #fff; background: none; text-shadow: 0 2px 10px rgba(0,0,0,0.4);" class="brand-title">Kulcha</h1>
            </div>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="/" class="active">Bosh sahifa</a>
                </li>
                <li>
                    <a href="/mahsulotlar">Mahsulotlar</a>
                </li>
                <li>
                    <a href="#promo">Chegirmalar</a>
                </li>
                <li>
                    <a href="#gallery">Galereya</a>
                </li>
                <li>
                    <a href="#about">Biz haqimizda</a>
                </li>
                <li>
                    <a href="#contact">Aloqa</a>
                </li>
            </ul>

            <div class="nav-actions">
                @guest
                    <a class="icon-button login-btn" href="{{ route('login') }}"
                       aria-label="Kirish" title="Kirish">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                        </svg>
                    </a>
                @endguest

                @auth
                    @if(auth()->user()->is_admin)
                        <a class="icon-button" href="{{ route('dashboard') }}"
                           title="Admin panel" aria-label="Admin panel">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
                        </a>
                    @else
                        <button class="icon-button profile-header-avatar" id="profileOpen"
                                type="button" title="Mening akkauntim"
                                aria-label="Mening akkauntim">
                            @if(auth()->user()->profile_photo)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                     alt="Profil rasmi">
                            @else
                                <svg class="profile-placeholder-icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21v-1a8 8 0 0 1 16 0v1"></path>
                                </svg>
                            @endif
                        </button>
                    @endif
                @endauth
                <div class="lang-wrap">
                    <button class="icon-button lang-toggle" id="langToggle" type="button" aria-label="Tilni tanlash" aria-haspopup="true" aria-expanded="false" title="Til">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M3.2 12h17.6M12 3c2.4 2.5 3.7 5.6 3.7 9s-1.3 6.5-3.7 9c-2.4-2.5-3.7-5.6-3.7-9S9.6 5.5 12 3Z"/>
                        </svg>
                    </button>
                    <div class="lang-menu" id="langMenu" role="menu" aria-label="Til tanlash">
                        <button type="button" class="lang-item" data-lang="ru" role="menuitem" lang="ru">Русский</button>
                        <button type="button" class="lang-item active" data-lang="uz" role="menuitem" lang="uz" aria-current="true">O'zbekcha</button>
                        <button type="button" class="lang-item" data-lang="en" role="menuitem" lang="en">English</button>
                    </div>
                </div>

                <button type="button" class="icon-button cart-nav" id="cartBtn" aria-label="Savatni ochish" aria-controls="cartPanel" aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 3h2l2.4 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                        <circle cx="10" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                    </svg>
                    <span class="cart-count" id="navCartCount" hidden>0</span>
                </button>
                <button class="icon-button hamburger" id="hamburger" aria-label="Menyuni ochish" aria-expanded="false" title="Menyu">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <main>

        <!-- HERO: images/slide1.jpg, slide2.jpg, slide3.jpg (kamida 1920x1080) -->
        <section class="hero-screen" id="home">
            @php
                $heroSlides = \App\Http\Controllers\OrderController::heroSlides();
                $galleryImages = \App\Http\Controllers\OrderController::galleryImages();
            @endphp
            <div class="hs" id="heroSlider">
                @foreach($heroSlides as $sIdx => $slide)
                    @if($slide['type'] === 'video')
                        @php
                            $videoSrc = asset($slide['src']);
                        @endphp
                        <article class="hs-slide{{ $sIdx === 0 ? ' active' : '' }}" data-video>
                            <video class="hs-bg hs-video" poster="{{ asset($slide['thumb']) }}" @if($sIdx === 0) src="{{ $videoSrc }}" autoplay preload="metadata" @else data-src="{{ $videoSrc }}" preload="none" @endif playsinline webkit-playsinline muted></video>
                            @if(!empty($slide['title']) || !empty($slide['subtitle']))
                                <div class="hs-text">
                                    @if(!empty($slide['title']))<h1>{{ $slide['title'] }}</h1>@endif
                                    @if(!empty($slide['subtitle']))<p>{{ $slide['subtitle'] }}</p>@endif
                                </div>
                            @endif
                        </article>
                    @else
                        <article class="hs-slide{{ $sIdx === 0 ? ' active' : '' }}" data-cta="{{ $slide['cta'] ?? 'Batafsil' }}" data-href="{{ $slide['href'] ?? '#promo' }}">
                            <img class="hs-bg" src="{{ asset($slide['src']) }}" alt="{{ $slide['title'] ?: 'Kulcha' }}" @if($sIdx > 0) loading="lazy" @endif decoding="async">
                            @if(!empty($slide['title']) || !empty($slide['subtitle']))
                                <div class="hs-text">
                                    @if(!empty($slide['title']))<h1>{{ $slide['title'] }}</h1>@endif
                                    @if(!empty($slide['subtitle']))<p>{{ $slide['subtitle'] }}</p>@endif
                                </div>
                            @endif
                        </article>
                    @endif
                @endforeach

                <div class="hs-thumbs" aria-label="Slaydlar">
                    <div class="hs-thumb-window">
                        <div class="hs-thumb-track">
                            @foreach($heroSlides as $sIdx => $slide)
                                <button class="hs-thumb{{ $sIdx === 0 ? ' active' : '' }}" type="button" aria-label="{{ $sIdx + 1 }}-slayd — {{ $slide['type'] === 'video' ? 'video' : 'rasm' }}">
                                    <img src="{{ asset($slide['thumb']) }}" alt="">
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- KULCHA SHOWCASE -->
        <section class="section container kulcha-showcase" id="kulchaShowcase">
            <div class="ks-grid">
                <div class="ks-copy reveal">
                    <span class="ks-eyebrow">KAFE. QANDOLAT. SIZNING MASKANINGIZ.</span>
                    <h2>
                        Hayot mazaliroq,
                        shoshilmay
                        <em>yashaganda.</em>
                    </h2>
                    <p>Issiq kulchaning xushbo‘y ifori. Yangi pishiriqning qarsillashi. Davom ettirgimiz keladigan samimiy suhbat.</p>
                    <p class="ks-sub">Kichik quvonchlaringiz — Kulcha by Deya’da.</p>
                    <div class="ks-actions">
                        <a class="ks-btn-primary" href="/mahsulotlar">
                            Menyuni ko‘rish
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                        </a>
                        <a class="ks-btn-link" href="#contact">
                            Biz bilan bog‘lanish
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                        </a>
                    </div>
                </div>
                <div class="ks-visual reveal">
                    <div class="ks-arch">
                        <div class="ks-track" id="ksTrack">
                            <img src="assets/images/galery1.jpg" alt="Kulcha by Deya muhiti" loading="lazy">
                            <img src="assets/images/gallery2.jpg" alt="Yangi pishiriqlar" loading="lazy">
                            <img src="assets/images/gallery3.jpg" alt="Kulcha shirinliklari" loading="lazy">
                        </div>
                        <div class="ks-arch-grad"></div>
                        <div class="ks-arch-brand">
                            <strong>Kulcha</strong>
                            <small>BY DEYA</small>
                        </div>
                    </div>
                    <div class="ks-badge" aria-hidden="true">
                        <span>YAXSHI KUNLAR</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        <span>KULCHA BILAN</span>
                    </div>
                    <div class="ks-bar">
                        <div class="ks-num"><b id="ksNum">01</b> <span>/ 03</span></div>
                        <div class="ks-tabs" role="tablist" aria-label="Kulcha rasmlari">
                            <button type="button" class="active" data-ks="0">Muhit</button>
                            <button type="button" data-ks="1">Pishiriqlar</button>
                            <button type="button" data-ks="2">Shirinliklar</button>
                        </div>
                        <div class="ks-arrows">
                            <button type="button" id="ksPrev" aria-label="Oldingi rasm">‹</button>
                            <button type="button" id="ksNext" aria-label="Keyingi rasm">›</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- XUSUSIYATLAR TASMASI -->
        <section class="kulcha-strip" id="kulchaStrip">
            <div class="container kulcha-strip-inner">
                <span class="kulcha-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 13c0-5 3-8 8-8s8 3 8 8v5H4z"/><path d="M8 9v2m4-4v3m4-1v2"/></svg>
                    Issiq kulcha
                </span>
                <span class="kulcha-strip-star" aria-hidden="true">✳</span>
                <span class="kulcha-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4.6 13.11 5.79-3.21c1.89-1.05 4.79 1.78 3.71 3.71l-3.22 5.81C8.8 23.16.79 15.23 4.6 13.11Z"/><path d="m10.5 9.5-1-2.29C9.2 6.48 8.8 6 8 6H4.5C2.79 6 2 6.5 2 8.5a7.71 7.71 0 0 0 2 4.83"/></svg>
                    Yangi pishiriqlar
                </span>
                <span class="kulcha-strip-star" aria-hidden="true">✳</span>
                <span class="kulcha-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    Deya shirinliklari
                </span>
                <span class="kulcha-strip-star" aria-hidden="true">✳</span>
                <span class="kulcha-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7.5" cy="19" r="1.5"/><circle cx="18" cy="19" r="1.5"/></svg>
                    Tez yetkazib berish
                </span>
            </div>
        </section>

        <!-- CATALOG -->
        <!-- AKSIYALAR -->
        <section class="section container promo-sec" id="promo">
            <div class="promo-banner reveal">
                @include('partials.promo-snow')
                <div class="promo-main">
                    <span class="promo-eyebrow">Chegirma</span>
                    <h2>Har kuni 18:00 — 00:00 gacha <span id="promoTitlePct">−20%</span></h2>
                    <p>Belgilangan mahsulotlarga chegirma. Narxlar avtomatik hisoblanadi.</p>
                </div>
                <div class="promo-side">
                    <span class="promo-pct" id="promoPct">−20%</span>
                    <span class="promo-timer" id="promoTimer">Tugashiga 00:00:00</span>
                </div>
            </div>
            <div class="products-grid promo-grid reveal" id="promoGrid"></div>
        </section>

        <!-- GALLERY: images/gallery1.jpg ... gallery6.jpg -->
        <section class="section container" id="gallery">
            <div class="section-heading reveal">
                <span class="eyebrow">Bizning olam</span>
                <h2>Kulcha galereyasi</h2>
                <p>Mahsulotlarimiz, do'konimiz va mazali lahzalarimiz.</p>
            </div>
            <div class="gallery-stage reveal" id="galleryStage">
                <div class="gallery-grid" id="galleryGrid">
                    @foreach($galleryImages as $gIdx => $gImg)
                        <div class="gallery-item{{ $gIdx === 0 ? ' is-active' : '' }}" data-g-index="{{ $gIdx }}" tabindex="0" role="button" aria-label="{{ $gImg['alt'] }}">
                            <img src="{{ asset($gImg['src']) }}" alt="{{ $gImg['alt'] }}" loading="lazy">
                            <div class="g-overlay">
                                <span class="g-title">{{ $gImg['alt'] }}</span>
                                <span class="g-zoom" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="gallery-bar" id="galleryBar">
                    <div class="g-counter" aria-live="polite">
                        <span class="g-cur" id="galleryCur">01</span>
                        <span class="g-sep">/</span>
                        <span class="g-tot">{{ str_pad(count($galleryImages), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="g-dots" id="galleryDots" role="tablist" aria-label="Galereya slaydlari">
                        @foreach($galleryImages as $gIdx => $gImg)
                            <button type="button" class="g-dot{{ $gIdx === 0 ? ' is-active' : '' }}" data-g-dot="{{ $gIdx }}" aria-label="{{ $gIdx + 1 }}"><span class="g-dot-fill"></span></button>
                        @endforeach
                    </div>
                    <div class="g-nav">
                        <button type="button" class="g-arrow" id="galleryPrevBtn" aria-label="Oldingi rasm">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" class="g-arrow" id="galleryNextBtn" aria-label="Keyingi rasm">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ABOUT / STORY -->
        <section class="section container story-section" id="about">
            <div class="story-grid">
                <div class="story-visual reveal">
                    <div class="story-seal" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v10M7 12h10M8.5 8.5l7 7M15.5 8.5l-7 7"/>
                        </svg>
                        <span>MEHR BILAN<br>PISHIRILGAN</span>
                    </div>
                    <div class="story-main-frame">
                        <img src="assets/images/gallery2.jpg" alt="Kulcha vitrinasi va yangi pishiriqlar" loading="lazy">
                    </div>
                    <div class="story-small">
                        <img src="assets/images/gallery3.jpg" alt="Kulcha shirinliklari va tortlari" loading="lazy">
                    </div>
                    <span class="story-caption">har kuni yangi, mehr bilan tayyorlangan.</span>
                </div>
                <div class="story-copy reveal">
                    <span class="story-eyebrow">YAQINROQ TANISHAMIZ</span>
                    <h2>
                        Shunchaki kafe emas.
                        <em>Ko‘ngilga yaqin maskan.</em>
                    </h2>
                    <p>Kulcha’da eng yaxshi lahzalar oddiy narsalardan boshlanishiga ishonamiz. Issiq kulcha, xushbo‘y pishiriqlar, sevimli shirinlik va yaqin insonlar davrasidan.</p>
                    <p>Shu sababli bu yerda shoshilmaslik mumkin. Oilaviy dasturxon uchun yangi non olish, do‘stlar bilan uchrashish yoki bir piyola choy bilan o‘zingizga vaqt ajratish.</p>
                    <div class="story-signature">
                        <span>Har bir detalga mehr bilan,</span>
                        <span class="story-brand">
                            <span class="story-brand-name">Kulcha</span>
                            <span class="story-brand-sub">BY DEYA</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- KULCHA MUHITI -->
        <section class="kulcha-atmo" id="atmosphere">
            <div class="kulcha-atmo-photo reveal">
                <img src="assets/images/galery2.jpg" alt="Kulcha by Deya ichki muhiti va qulay o‘rindiqlar" loading="lazy">
            </div>
            <div class="kulcha-atmo-copy reveal">
                <svg class="kulcha-atmo-ornament" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M12 2v7M12 15v7M2 12h7M15 12h7M4.9 4.9l4.9 4.9M14.2 14.2l4.9 4.9M19.1 4.9l-4.9 4.9M9.8 14.2l-4.9 4.9"/>
                </svg>
                <span class="kulcha-atmo-eyebrow">KULCHA MUHITINI HIS ETING</span>
                <h2>
                    Issiq kulcha uchun keling.
                    <em>Muhit uchun qoling.</em>
                </h2>
                <p>Iliq chiroqlar, yangi pishgan non ifori va oilaviy dasturxon kayfiyati. Faqat yaqinlaringiz bilan tashrif buyurish qoldi.</p>
                <a class="kulcha-atmo-btn" href="/mahsulotlar">
                    Katalogni ko‘rish
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 7h10v10"/>
                        <path d="M7 17 17 7"/>
                    </svg>
                </a>
                <div class="kulcha-atmo-foot">
                    <span>KULCHA BY DEYA</span>
                    <span>QANDOLAT UYI &amp; KAFE · JIZZAX</span>
                </div>
            </div>
        </section>

        <!-- CART PANEL -->
        <div class="cart-overlay" id="cartOverlay" aria-hidden="true"></div>
        <aside class="cart-panel" id="cartPanel" aria-label="Savat" aria-hidden="true">
            <div class="cart-header">
                <h3><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg>Buyurtmalar savati</h3>
                <button class="cart-close" id="cartClose" type="button" aria-label="Savatni yopish">&times;</button>
            </div>
            <div class="cart-items" id="cartItems"></div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span>Jami:</span>
                    <span id="cartTotal">0 so'm</span>
                </div>
                <button class="btn-checkout" id="checkoutBtn" type="button" disabled>Buyurtmani rasmiylashtirish</button>
            </div>
        </aside>

        <!-- BIZNI TOPING: manzil, ish vaqti, aloqa va Yandex xarita -->
        <section class="findus" id="contact">
            @php
                $p1 = $siteSettings['phone_primary'] ?? '+998 55 152 10 10';
                $p1Href = preg_replace('/[^\d+]/', '', $p1);
            @endphp
            <div class="container findus-inner is-editorial">

                <div class="findus-ed reveal">
                    <div>
                        <span class="findus-ed-eyebrow">KULCHA’DA KO‘RISHGUNCHA</span>
                        <h2 class="findus-ed-title">Stolingiz sizni<br>kutmoqda.</h2>
                        <p class="findus-ed-sub">Nonushtaga keling, choyga kirib o‘ting yoki oilaviy dasturxon uchun yangi kulcha olib keting.</p>
                        <div class="findus-ed-actions">
                            <a class="findus-ed-btn primary" href="tel:{{ $p1Href }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                Qo‘ng‘iroq qilish
                            </a>
                            <a class="findus-ed-btn outline" href="#findusMapFrame" onclick="const d=document.getElementById('findusDir');if(d&&d.href){window.open(d.href,'_blank','noopener');return false;}">
                                Yo‘nalishni ko‘rish
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="findus-ed-details">
                        <div class="findus-ed-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                            <div>
                                <span class="findus-ed-label">MANZIL</span>
                                <span class="findus-ed-val">Jizzax, Mustaqillik ko‘chasi</span>
                                <span class="findus-ed-note">Mo‘ljal: O‘ratepalik, Korzinka yonida</span>
                            </div>
                        </div>

                        <div class="findus-ed-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v2M14 2v2M6 2v2M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/></svg>
                            <div>
                                <span class="findus-ed-label">ISH VAQTI</span>
                                <span class="findus-ed-val">
                                    <span id="findusHours">Har kuni, {{ $siteSettings['work_open'] ?? '08:00' }}–{{ $siteSettings['work_close'] ?? '00:00' }}</span>
                                    <span class="findus-badge" id="findusStatus" style="margin-left:0">Hozir ochiq</span>
                                </span>
                            </div>
                        </div>

                        <div class="findus-ed-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <div>
                                <span class="findus-ed-label">BIZ BILAN BOG‘LANING</span>
                                <span class="findus-ed-val"><a href="tel:{{ $p1Href }}">{{ $p1 }}</a></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="findus-map reveal">
                    <div class="findus-tabs" role="tablist" aria-label="Filiallar">
                        <button type="button" class="findus-tab active" data-branch="0" role="tab" aria-selected="true">O'ratepalik filiali</button>
                        <button type="button" class="findus-tab" data-branch="1" role="tab" aria-selected="false">Orom bozor</button>
                    </div>
                    <div class="findus-canvas">
                        <div class="findus-map-frame" id="findusMapFrame" aria-label="Kulcha manzili — Yandex Maps"></div>
                    </div>

                    <div class="findus-map-card">
                        <span class="findus-map-logo" aria-hidden="true">
                            <img class="logo-img" alt="" width="32" height="32">
                        </span>
                        <div class="findus-map-text">
                            <span class="findus-map-name">Kulcha</span>
                            <span class="findus-map-addr" id="findusAddr">O'ratepalik, Jizzax shahri</span>
                        </div>
                        <a class="findus-map-btn" id="findusDir" href="https://yandex.com/maps/?rtext=~40.14000975194962%2C67.83092897956834&rtt=auto&z=17" target="_blank" rel="noopener noreferrer">

                                        Yo'nalish
                                        
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7M9 7h8v8"/>
                            </svg>
                        </a>
                    </div>

                </div>

            </div>
        </section>

        <!-- PROFIL -->
        <div class="prof-desk-backdrop" id="profDeskBackdrop" aria-hidden="true"></div>
        <section class="section container only-app app-hidden" id="profile">
            <div class="prof-head"><div style="display:flex;align-items:center;gap:12px"><button type="button" class="prof-desk-back" id="profDesktopClose" aria-label="Bosh sahifaga qaytish"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Bosh sahifa</span></button><h2>Profil</h2></div><span class="prof-pill">Kulcha · Jizzax</span></div>

            <div class="prof-hero">
                @auth
                    <div class="prof-user">
                        <div class="prof-avatar-wrap">
                            <div class="prof-avatar">
                                @if(auth()->user()->profile_photo)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    {{ strtoupper(mb_substr(auth()->user()->name ?: 'K', 0, 1)) }}
                                @endif
                            </div>
                        </div>
                        <div class="prof-user-meta">
                            <span class="prof-kicker">Kulcha a’zosi</span>
                            <h3>{{ auth()->user()->name }}</h3>
                            <p>{{ auth()->user()->phone ?: auth()->user()->email }}</p>
                        </div>
                        @if(auth()->user()->is_admin)
                            <a class="prof-edit-chip" href="{{ route('dashboard') }}">Admin</a>
                        @else
                            <button class="prof-edit-chip" type="button" data-profile-open>Tahrirlash</button>
                        @endif
                    </div>
                @else
                    <div class="prof-guest-title">Kulcha hisobiga kiring</div>
                    <p class="prof-guest-sub">Buyurtmalarni kuzatish, manzillarni saqlash va chegirmalardan foydalanish uchun</p>
                    <div class="prof-guest-actions">
                        <a class="prof-guest-btn primary" href="{{ route('login') }}">Kirish</a>
                        <a class="prof-guest-btn ghost" href="{{ route('register') }}">Ro‘yxatdan o‘tish</a>
                    </div>
                @endauth
            </div>

            <div class="prof-quick">
                <a class="prof-qcard" href="#orders">
                    <span class="prof-qic amber"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3"/></svg></span>
                    <span class="prof-qcopy"><strong>Buyurtmalar</strong><small>Tarix va holat</small></span>
                </a>
                <a class="prof-qcard prof-qcard-tg" href="{{ route('orders.telegram') }}" target="_blank" rel="noopener noreferrer">
                    <span class="prof-qic blue prof-tg-logo" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M21.8 4.2 18.7 19.1c-.23 1.05-.84 1.3-1.7.81l-4.7-3.46-2.27 2.18c-.25.25-.46.46-.94.46l.34-4.78 8.7-7.86c.38-.34-.08-.52-.59-.19L6.98 12.7 2.4 11.27c-1-.31-1.02-.99.21-1.47L20.2 3.5c.83-.3 1.56.2 1.6.7Z"/></svg></span>
                    <span class="prof-qcopy"><strong>Telegram</strong><small>Buyurtmani shu yerda kuzating</small><em>@kulchauz_bot</em></span>
                </a>
            </div>

            <div class="prof-section-lbl">Sozlamalar va yordam</div>
            <div class="prof-list">
                @auth
                    @if(auth()->user()->is_admin)
                        <a class="prof-row" href="{{ route('dashboard') }}"><span class="pr-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg></span><span class="pr-text"><strong>Shaxsiy ma’lumotlar</strong><small>Admin panelni ochish</small></span><span class="pr-ar">›</span></a>
                    @else
                        <button class="prof-row" type="button" data-profile-open><span class="pr-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg></span><span class="pr-text"><strong>Shaxsiy ma’lumotlar</strong><small>Ism, telefon va profil rasmi</small></span><span class="pr-ar">›</span></button>
                    @endif
                @else
                    <a class="prof-row" href="{{ route('login') }}"><span class="pr-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg></span><span class="pr-text"><strong>Shaxsiy ma’lumotlar</strong><small>Hisobga kirish yoki ro‘yxatdan o‘tish</small></span><span class="pr-ar">›</span></a>
                @endauth
                <button class="prof-row" type="button" data-addresses-open><span class="pr-ic rose"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span class="pr-text"><strong>Mening manzillarim</strong><small>Saqlangan yetkazib berish manzillari</small></span><span class="pr-ar">›</span></button>
                <a class="prof-row" href="#contact"><span class="pr-ic green"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 18a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 3.2 2 2 0 0 1 4.1 1h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/></svg></span><span class="pr-text"><strong>Biz bilan bog‘lanish</strong><small>Filiallar, xarita va telefon</small></span><span class="pr-ar">›</span></a>
                <button class="prof-row" type="button" data-info-open><span class="pr-ic slate"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg></span><span class="pr-text"><strong>Ma’lumot</strong><small>Ish vaqti va yetkazib berish shartlari</small></span><span class="pr-ar">›</span></button>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="prof-logout-bar">
                    @csrf
                    <button type="submit">Hisobdan chiqish</button>
                </form>
            @endauth
        </section>

        <!-- MENING BUYURTMALARIM -->
        <section class="section container only-app app-hidden" id="orders">
            <div class="prof-head"><button class="prof-back" type="button" id="ordersBack">←</button><h2>Mening buyurtmalarim</h2></div>
            <div class="ord-tabs">
                <button type="button" class="active" data-otab="active">Faol</button>
                <button type="button" data-otab="done">Yakunlangan</button>
            </div>
            <div id="ordersList" class="orders-list"></div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer is-minimal">
        <div class="container">
            <div class="fmin-top">
                <div style="display:inline-flex;align-items:center;gap:14px">
                    @include('partials.kulcha-3d-logo')
                    <a href="#home" class="fmin-brand" aria-label="Kulcha by Deya">
                        <strong>Kulcha</strong>
                        <small>BY DEYA</small>
                    </a>
                </div>
                <p class="fmin-tagline">Kichik quvonchlar. Har kuni.</p>
                <div class="fmin-social">
                    <a href="tel:{{ $p1Href }}">{{ $p1 }}</a>
                    <a href="https://www.instagram.com/kulcha_uzb/" target="_blank" rel="noopener noreferrer">@kulcha_uzb</a>
                    <a href="{{ route('orders.telegram') }}" target="_blank" rel="noopener noreferrer">@kulchauz_bot</a>
                </div>
            </div>
            <div class="fmin-bottom">
                <span>© <span id="currentYear">2026</span> Kulcha by Deya · <span>Barcha huquqlar himoyalangan</span></span>
                <div class="fmin-links">
                    <a href="/mahsulotlar">Mahsulotlar</a>
                    <a href="#gallery">Galereya</a>
                    <a href="#about">Biz haqimizda</a>
                    <a href="#contact">Aloqa</a>
                    <a href="{{ route('orders.track') }}">Buyurtma holati</a>
                </div>
                <button class="back-top" id="backTop">↑ Tepaga</button>
            </div>
        </div>
    </footer>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Galereya rasmi">
        <button class="lightbox-close" id="lightboxClose" aria-label="Yopish">×</button>
        <button class="lightbox-prev" id="lightboxPrev" aria-label="Oldingi rasm">‹</button>
        <img id="lightboxImage" alt="Galereya rasmi">
        <button class="lightbox-next" id="lightboxNext" aria-label="Keyingi rasm">›</button>
    </div>

    <div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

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
                        <button type="button" class="of-location-btn" id="ofPickMap"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Xaritadan joyni belgilash</button>
                        <div class="kmap-preview" id="ofMapPreview" hidden></div>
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
                <input id="kmapSearchInput" type="search" placeholder="Ko'cha, mo'ljal yoki joy nomi..." autocomplete="off">
                <button type="button" class="kmap-search-btn" id="kmapSearchBtn">Qidirish</button>
                <button type="button" class="kmap-search-btn kmap-gps" id="kmapGps" title="Mening joylashuvim" aria-label="Mening joylashuvim"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></button>
            </div>
            <div class="kmap-results" id="kmapResults" hidden></div>
            <div class="kmap-map" id="kmapMap"></div>
            <div class="kmap-info">
                <div class="kmap-addr" id="kmapAddr">Xaritada joyni bosing yoki pinni suring.</div>
                <small>Pinni aniq uyingiz oldiga qo'ying.</small>
            </div>
            <div class="kmap-actions">
                <button type="button" class="btn kmap-cancel" id="kmapCancel">Bekor qilish</button>
                <button type="button" class="btn btn-primary" id="kmapConfirm" disabled>Shu joyni tanlash</button>
            </div>
        </div>
    </div>

    <!-- MOBIL PASTKI MENYU (faqat ro'yxatdan o'tgan mijozlarga) -->
    @auth
    <nav class="mob-nav" id="mobNav" aria-label="Mobil menyu">
        <a href="#home" class="active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg><span>Asosiy</span></a>
        <a href="/mahsulotlar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m4.6 13.11 5.79-3.21c1.89-1.05 4.79 1.78 3.71 3.71l-3.22 5.81C8.8 23.16.79 15.23 4.6 13.11Z"/><path d="m10.5 9.5-1-2.29C9.2 6.48 8.8 6 8 6H4.5C2.79 6 2 6.5 2 8.5a7.71 7.71 0 0 0 2 4.83"/><path d="M8 6c0-1.55.24-4-2-4-2 0-2.5 2.17-2.5 4"/><path d="m14.5 13.5 2.29 1c.73.3 1.21.7 1.21 1.5v3.5c0 1.71-.5 2.5-2.5 2.5a7.71 7.71 0 0 1-4.83-2"/><path d="M18 16c1.55 0 4-.24 4 2 0 2-2.17 2.5-4 2.5"/></svg><span>Katalog</span></a>
        <button class="mob-cart" id="mobCartBtn" type="button" aria-label="Savatni ochish">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            <span class="mob-cart-count" id="mobCartCount" hidden>0</span>
        </button>
        <a href="#promo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 12 22l-9-9V4h9l8.6 8.6a1.2 1.2 0 0 1 0 1.8Z"/><circle cx="7.5" cy="7.5" r="1.3"/></svg><span>Chegirmalar</span></a>
        @if(auth()->user()->is_admin)
            <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg><span>Admin</span></a>
        @elseif(auth()->user()->is_courier)
            <a href="{{ route('courier.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg><span>Kuryer</span></a>
        @else
            <a href="#profile" aria-label="Profil">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c0-3.6 3.4-5.6 7.5-5.6s7.5 2 7.5 5.6"/></svg>
                <span>Profil</span>
            </a>
        @endif
    </nav>
    @endauth

@php
    $dbPromos = collect($dbPromos ?? $promoProducts ?? $promos ?? [])->map(function ($d) {
            $d = (object) (is_array($d) ? $d : ((is_object($d) && method_exists($d, 'toArray')) ? $d->toArray() : (array) $d));
            $img = $d->image ?? '';
            if ($img && !preg_match('#^(https?:)?//|^/|^(images|assets)/#', $img)) {
                $img = asset('storage/' . ltrim($img, '/'));
            }
            return [
                'id'             => $d->id ?? 0,
                'name'           => $d->name ?? '',
                'name_ru'        => $d->name_ru ?? ($d->name ?? ''),
                'name_en'        => $d->name_en ?? ($d->name ?? ''),
                'description'    => $d->description ?? '',
                'description_ru' => $d->description_ru ?? ($d->description ?? ''),
                'description_en' => $d->description_en ?? ($d->description ?? ''),
                'price'          => $d->price ?? 0,
                'promo_price'    => $d->promo_price ?? 0,
                'image'          => $img ?: 'images/pizza1.jpg',
                'category'       => $d->category ?? 'Aksiya',
                'category_ru'    => $d->category_ru ?? ($d->category ?? 'Акция'),
                'category_en'    => $d->category_en ?? ($d->category ?? 'Promo'),
            ];
        })->values();
@endphp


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
                    <button type="submit" class="profile-logout-btn">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Hisobdan chiqish
                    </button>
                </form>
            </section>
        </div>
    @endunless
@endauth

<!-- MENING MANZILLARIM MODALI -->
<div class="profile-modal" id="addressesModal" aria-hidden="true">
    <div class="profile-modal__backdrop" data-addresses-close></div>
    <section class="profile-card" role="dialog" aria-modal="true" aria-labelledby="addressesModalTitle">
        <button class="profile-card__close" type="button" data-addresses-close aria-label="Yopish">&times;</button>
        <h2 id="addressesModalTitle">Mening manzillarim</h2>
        <p class="profile-card__subtitle">Saqlangan manzillar buyurtma berishda avtomatik to‘ldiriladi</p>

        <div id="savedAddressesList" style="display:grid;gap:8px;margin-bottom:14px"></div>

        <form id="addAddressForm" style="display:grid;gap:10px">
            <label class="profile-field">
                <span>Manzil nomi</span>
                <input type="text" id="addrLabelInput" placeholder="Masalan: Uy yoki Ishxona" maxlength="60" required>
            </label>
            <label class="profile-field">
                <span>To‘liq manzil</span>
                <input type="text" id="addrTextInput" placeholder="Masalan: Jizzax, Mustaqillik ko‘chasi, 12-uy" maxlength="255" required>
            </label>
            <button class="profile-save-btn" type="submit">Manzilni saqlash</button>
        </form>
    </section>
</div>

<!-- MA'LUMOT MODALI -->
@php
    $infoPhone1 = $siteSettings['phone_primary'] ?? '+998 55 152 10 10';
    $infoPhone1Href = preg_replace('/[^\d+]/', '', $infoPhone1);
    $infoMinOrder = number_format((int) ($siteSettings['min_order_amount'] ?? 30000), 0, '.', ' ');
    $infoFreeDel = number_format((int) ($siteSettings['free_delivery_from'] ?? 200000), 0, '.', ' ');
@endphp
<div class="profile-modal" id="infoModal" aria-hidden="true">
    <div class="profile-modal__backdrop" data-info-close></div>
    <section class="profile-card" role="dialog" aria-modal="true" aria-labelledby="infoModalTitle">
        <button class="profile-card__close" type="button" data-info-close aria-label="Yopish">&times;</button>
        <h2 id="infoModalTitle">Kulcha haqida ma’lumot</h2>
        <p class="profile-card__subtitle">Ish vaqti, filiallar va yetkazib berish shartlari</p>

        <div style="display:grid;gap:10px;font-size:14px;color:var(--text)">
            <div style="padding:12px 14px;border-radius:14px;background:rgba(245,163,26,.09);border:1px solid rgba(90,38,16,.08)">
                <div style="font-size:12px;color:var(--text-muted);font-weight:700">Ish vaqti</div>
                <div style="font-weight:800;margin-top:2px">Har kuni · 08:00 — 00:00</div>
            </div>
            <div style="padding:12px 14px;border-radius:14px;background:rgba(245,163,26,.09);border:1px solid rgba(90,38,16,.08)">
                <div style="font-size:12px;color:var(--text-muted);font-weight:700">Filiallar (Jizzax shahri)</div>
                <div style="font-weight:800;margin-top:2px">1. O‘ratepalik filiali (Mustaqillik ko‘chasi · Mo‘ljal: O‘ratepalik, Korzinka yonida)</div>
                <div style="font-weight:800;margin-top:2px">2. Orom bozor filiali</div>
            </div>
            <div style="padding:12px 14px;border-radius:14px;background:rgba(245,163,26,.09);border:1px solid rgba(90,38,16,.08)">
                <div style="font-size:12px;color:var(--text-muted);font-weight:700">Yetkazib berish shartlari</div>
                <div style="font-weight:700;margin-top:2px">Minimal buyurtma: <strong>{{ $infoMinOrder }} so‘m</strong></div>
                <div style="font-weight:700;margin-top:2px"><strong>{{ $infoFreeDel }} so‘m</strong> dan yuqori buyurtmalarga bepul</div>
            </div>
            <div style="padding:12px 14px;border-radius:14px;background:rgba(245,163,26,.09);border:1px solid rgba(90,38,16,.08);display:grid;gap:6px">
                <div style="font-size:12px;color:var(--text-muted);font-weight:700">Bog‘lanish</div>
                <a href="tel:{{ $infoPhone1Href }}" style="font-weight:800;color:var(--text)">📞 {{ $infoPhone1 }}</a>
                <a href="https://www.instagram.com/kulcha_uzb/" target="_blank" rel="noopener noreferrer" style="font-weight:800;color:#9A4809">Instagram: @kulcha_uzb</a>
                <a href="{{ route('orders.telegram') }}" target="_blank" rel="noopener noreferrer" style="font-weight:800;color:#0284c7">Telegram bot: @kulchauz_bot</a>
            </div>
        </div>
    </section>
</div>



<script>
    "use strict";

    const LOGO_SRC = "data:image/png;base64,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";
    document.querySelectorAll(".logo-img").forEach(i => {
        i.src = LOGO_SRC;
    });

    /* 01. CONFIG */
    const PUSH = {
        oneSignalAppId: ""   // onesignal.com -> New App (Web) -> App ID
    };

    const BACKEND = {
        supabaseUrl: "https://fpohkysktekzjwvgkvci.supabase.co",
        supabaseAnonKey: "sb_publishable_sgOEN1yZ6uboqTPAlBjYrQ_MFrnXs_3"
    };

    const SYNC = {
        get on() { return !!(BACKEND.supabaseUrl && BACKEND.supabaseAnonKey); },
        headers() {
            return {
                "apikey": BACKEND.supabaseAnonKey,
                "Authorization": "Bearer " + BACKEND.supabaseAnonKey,
                "Content-Type": "application/json",
                "Prefer": "return=representation"
            };
        },
        rowToOrder(r) {
            return {
                code: r.code,
                date: r.created_at,
                customer: r.customer,
                items: r.items,
                subtotal: r.subtotal,
                delivery: r.delivery,
                total: r.total,
                status: r.status
            };
        },
        async list() {
            if (!this.on) throw new Error("off");
            const res = await fetch(BACKEND.supabaseUrl + "/rest/v1/orders?select=*&order=created_at.desc&limit=200", { headers: this.headers() });
            if (!res.ok) throw new Error("list " + res.status);
            return (await res.json()).map(r => this.rowToOrder(r));
        },
        async save(o) {
            if (!this.on) return false;
            const body = {
                code: o.code, customer: o.customer, items: o.items,
                subtotal: o.subtotal, delivery: o.delivery, total: o.total, status: o.status
            };
            const res = await fetch(BACKEND.supabaseUrl + "/rest/v1/orders", { method: "POST", headers: this.headers(), body: JSON.stringify(body) });
            return res.ok;
        },
        async setStatus(code, status) {
            if (!this.on) return false;
            const res = await fetch(BACKEND.supabaseUrl + "/rest/v1/orders?code=eq." + encodeURIComponent(code), {
                method: "PATCH", headers: this.headers(), body: JSON.stringify({ status })
            });
            return res.ok;
        }
    };

    const CONFIG = {
        telegramBot: "kulchauz_bot",
        phone: "{{ preg_replace('/[^\d+]/', '', $siteSettings['phone_primary'] ?? '+998551521010') }}",
        storageTheme: "kulcha-theme",
        storageCart: "kulcha-cart"
    };

    /* 00. TARJIMALAR (uz / ru / en) */
    let currentLang = "uz";
    const PAGE_TITLES = {
        uz: "Kulcha — Jizzaxning haqiqiy ta'mi",
        ru: "Kulcha — настоящий вкус Джизака",
        en: "Kulcha — the real taste of Jizzax"
    };
    const CURRENCY = {
        uz: ["uz-UZ", " so'm"],
        ru: ["ru-RU", " сум"],
        en: ["en-US", " so'm"]
    };
    const I18N = {
        ru: {
            "KAFE. QANDOLAT. SIZNING MASKANINGIZ.": "КАФЕ. КОНДИТЕРСКАЯ. ВАШЕ МЕСТО.",
            "Hayot mazaliroq,": "Жизнь вкуснее,",
            "Hayot mazaliroq, shoshilmay": "Жизнь вкуснее, когда живёшь",
            "shoshilmay": "когда живёшь",
            "yashaganda.": "не спеша.",
            "Issiq kulchaning xushbo'y ifori. Yangi pishiriqning qarsillashi. Davom ettirgimiz keladigan samimiy suhbat.": "Аромат горячей кульчи. Хруст свежей выпечки. Тёплые беседы, которые хочется продолжать.",
            "Issiq kulchaning xushbo'y ifori. Yangi pishiriqning qarsillashi. Davom ettirgimiz keladigan samimiy suhbatlar.": "Аромат горячей кульчи. Хруст свежей выпечки. Тёплые беседы, которые хочется продолжать.",
            "Kichik quvonchlaringiz — Kulcha by Deya'da.": "Ваши маленькие радости — в Kulcha by Deya.",
            "MEHR BILAN": "С ЛЮБОВЬЮ",
            "PISHIRILGAN": "ИСПЕЧЕНО",
            "har kuni yangi, mehr bilan tayyorlangan.": "каждый день свежая, приготовленная с любовью.",
            "YAQINROQ TANISHAMIZ": "ПОЗНАКОМИМСЯ БЛИЖЕ",
            "Shunchaki kafe emas.": "Не просто кафе.",
            "Ko'ngilga yaqin maskan.": "Место для души.",
            "Kulcha'da eng yaxshi lahzalar oddiy narsalardan boshlanishiga ishonamiz. Issiq kulcha, xushbo'y pishiriqlar, sevimli shirinlik va yaqin insonlar davrasidan.": "В Kulcha мы верим, что лучшие моменты начинаются с простых вещей: горячей кульчи, ароматной выпечки, любимых сладостей и круга близких.",
            "Shu sababli bu yerda shoshilmaslik mumkin. Oilaviy dasturxon uchun yangi non olish, do'stlar bilan uchrashish yoki bir piyola choy bilan o'zingizga vaqt ajratish.": "Поэтому здесь можно не спешить — взять свежую выпечку к семейному столу, встретиться с друзьями или провести время за чашкой чая.",
            "Har bir detalga mehr bilan,": "С любовью к каждой детали,",
            "KULCHA MUHITINI HIS ETING": "ПОЧУВСТВУЙТЕ АТМОСФЕРУ KULCHA",
            "Issiq kulcha uchun keling.": "Приходите за горячей кульчой.",
            "Muhit uchun qoling.": "Оставайтесь ради атмосферы.",
            "Iliq chiroqlar, yangi pishgan non ifori va oilaviy dasturxon kayfiyati. Faqat yaqinlaringiz bilan tashrif buyurish qoldi.": "Тёплый свет, аромат свежей выпечки и уют семейного стола. Остаётся только прийти с близкими.",
            "Katalogni ko'rish": "Смотреть каталог",
            "KULCHA'DA KO'RISHGUNCHA": "ДО ВСТРЕЧИ В KULCHA",
            "Stolingiz sizni": "Ваш столик вас",
            "kutmoqda.": "ждёт.",
            "Nonushtaga keling, choyga kirib o'ting yoki oilaviy dasturxon uchun yangi kulcha olib keting.": "Заходите на завтрак, загляните на чай или возьмите свежую кульчу к семейному столу.",
            "Yo'nalishni ko'rish": "Показать маршрут",
            "MANZIL": "АДРЕС",
            "ISH VAQTI": "ВРЕМЯ РАБОТЫ",
            "Kichik quvonchlar. Har kuni.": "Маленькие радости. Каждый день.",
            "Har kuni 08:00 — 23:00": "Ежедневно 08:00 — 23:00",
            "Menyuni ko'rish": "Смотреть меню",
            "Biz bilan bog'lanish": "Связаться с нами",
            "YAXSHI KUNLAR": "ХОРОШИЕ ДНИ",
            "KULCHA BILAN": "С KULCHA",
            "Muhit": "Атмосфера",
            "Pishiriqlar": "Выпечка",
            "Shirinliklar": "Сладости",
            "Issiq kulcha": "Горячая кульча",
            "Yangi pishiriqlar": "Свежая выпечка",
            "Deya shirinliklari": "Сладости Deya",
            "Tez yetkazib berish": "Быстрая доставка",
            "Asosiy": "Главная",
            "Katalog": "Каталог",
            "Profil": "Профиль",
            "Kirish": "Войти",
            "Ro'yxatdan o'tish": "Регистрация",
            "Naqd (borganda)": "Наличными",
            "Karta (borganda)": "Картой",
            "Click (borganda)": "Click",
            "Bosh sahifa": "Главная",
            "Mahsulotlar": "Продукция",
            "Galereya": "Галерея",
            "Chegirmalar": "Скидки",
            "Chegirma": "Скидка",
            "Aksiya": "Акция",
            "Har kuni 18:00 — 00:00 gacha": "Ежедневно с 18:00 до 00:00",
            "Belgilangan mahsulotlarga chegirma. Narxlar avtomatik hisoblanadi.": "Скидка на выбранные товары. Цены считаются автоматически.",
            "Biz haqimizda": "О нас",
            "Aloqa": "Контакты",
            "Tandirdan yangi uzilgan kulcha": "Кульча прямо из тандыра",
            "Har bir kulchada mehr, an'ana va unutilmas ta'm mujassam.": "В каждой кульче — забота, традиции и незабываемый вкус.",
            "Dasturxoningizga fayz ulashing": "Поделитесь теплом с вашим столом",
            "Sevimli non mahsulotlaringizni bir joydan tanlang.": "Выберите любимую выпечку в одном месте.",
            "Haqiqiy ta'mni biz bilan kashf eting": "Откройте настоящий вкус вместе с нами",
            "Sevimli kulchangiz endi yanada yaqin!": "Ваша любимая кульча теперь ещё ближе!",
            "Bizning mahsulotlar": "Наша продукция",
            "Sevimli kulchangizni tanlang": "Выберите любимую кульчу",
            "Mahsulotlarni ko'ring, miqdorini belgilang va savatga qo'shing.": "Смотрите товары, выбирайте количество и добавляйте в корзину.",
            "Mahsulot nomini qidiring...": "Введите название продукта...",
            "Bizning olam": "Наш мир",
            "Kulcha galereyasi": "Галерея Kulcha",
            "Mahsulotlarimiz, do'konimiz va mazali lahzalarimiz.": "Наша продукция, магазин и вкусные моменты.",
            "Tandirda pishgan kulcha": "Кульча из тандыра",
            "Kulcha mahsulotlari": "Продукция Kulcha",
            "Yangi pishirilgan nonlar": "Свежеиспечённый хлеб",
            "Kulcha do'koni": "Магазин Kulcha",
            "Kulcha do‘koni": "Магазин Kulcha",
            "Kulcha brendi": "Бренд Kulcha",
            "savatga qo'shildi!": "добавлено в корзину!",
            "savatdan o'chirildi.": "удалено из корзины.",
            "Xarita yuklanmadi. Internetni tekshirib, qayta urinib ko'ring.": "Карта не загрузилась. Проверьте интернет и попробуйте снова.",
            "Kamida 3 ta harf kiriting": "Введите минимум 3 символа",
            "Joylashuvga ruxsat berilmadi": "Доступ к геолокации запрещён",
            "Joylashuvni aniqlab bo'lmadi": "Не удалось определить местоположение",
            "Saqlandi": "Сохранено",
            "Asosiy manzil tanlandi": "Основной адрес выбран",
            "Manzil saqlandi": "Адрес сохранён",
            "Parol xato": "Неверный пароль",
            "Nom va narxni kiriting": "Введите название и цену",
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
            "Hozir": "Сейчас",
            "Oldindan buyurtma": "Предзаказ",
            "Yetkazib berish sanasi": "Дата доставки",
            "Vaqti": "Время",
            "Tortlar va bayram buyurtmalari uchun qulay sana hamda vaqtni belgilang.": "Выберите удобную дату и время для тортов и праздничных заказов.",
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
            "Menejer:": "Менеджер:",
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
            "Kulcha haqida": "О Kulcha",
            "Milliy an'analar, zamonaviy xizmat": "Национальные традиции, современный сервис",
            "Kulcha — Jizzax shahrida faoliyat yurituvchi milliy non va kulcha brendi. Biz o'zbek dasturxonining ajralmas qismi bo'lgan non mahsulotlarini qadrlaymiz.": "Kulcha — национальный бренд хлеба и кульчи в городе Джизак. Мы ценим хлеб — неотъемлемую часть узбекского дастархана.",
            "Biz uchun Kulcha shunchaki mahsulot emas. U — mehmondo'stlik, oilaviy iliqlik va milliy qadriyatlar ramzi.": "Для нас Kulcha — не просто продукт. Это символ гостеприимства, семейного тепла и национальных ценностей.",
            "Milliy non mahsulotlari": "Национальная выпечка",
            "Brend qadriyatlari va an'analar": "Ценности и традиции бренда",
            "Buyurtma va yetkazib berish xizmati": "Заказ и доставка",
            "Biz bilan bog'lanish →": "Связаться с нами →",
            "Buyurtmalar savati": "Корзина заказов",
            "Jami:": "Итого:",
            "Buyurtmani rasmiylashtirish": "Оформить заказ",
            "Savat hozircha bo'sh": "Корзина пока пуста",
            "Katalogdan mahsulot tanlang": "Выберите товар из каталога",
            "Bizni toping.": "Как нас найти",
            "Jizzax": "Джизак",
            "Mustaqillik ko'chasi": "улица Мустакиллик",
            "Ish vaqti": "Режим работы",
            "Har kuni · 10:00 — 22:00": "Ежедневно · 10:00 — 22:00",
            "Hozir ochiq": "Сейчас открыто",
            "Hozir yopiq": "Сейчас закрыто",
            "Qo'ng'iroq qilish": "Позвонить",
            "Instagram'da kuzatish": "Мы в Instagram",
            "Orom bozor": "Ором базар",
            "O'ratepalik filiali": "Филиал Оратепалик",
            "O'ratepalik": "Оратепалик",
            "Mustaqillik ko'chasi, Orom bozor": "улица Мустакиллик, Ором базар",
            "O'ratepalik, Jizzax shahri": "Оратепалик, г. Джизак",
            "Yo'nalish": "Маршрут",
            "Jizzaxning milliy ta'mi. Har bir luqmada mehr!": "Национальный вкус Джизака. Забота в каждом кусочке!",
            "Brend haqida": "О бренде",
            "Kulcha — Jizzaxning milliy non va kulcha brendi. Milliy qadriyatlar va mazali ta'm birlashgan manzil.": "Kulcha — национальный бренд хлеба и кульчи Джизака. Здесь объединяются национальные ценности и отличный вкус.",
            "Tezkor havolalar": "Быстрые ссылки",
            "Aloqa": "Контакты",
            "Jizzax shahri, Mustaqillik ko'chasi": "г. Джизак, улица Мустакиллик",
            "Ijtimoiy tarmoqlar": "Соцсети",
            "Kulcha. Barcha huquqlar himoyalangan.": "Kulcha. Все права защищены.",
            "↑ Tepaga qaytish": "↑ Наверх",
            "↑ Tepaga": "↑ Наверх",
            "Buyurtma holati": "Статус заказа",
            "Kulcha by Deya · Jizzax": "Kulcha by Deya · Джизак",
            "Barcha huquqlar himoyalangan": "Все права защищены",
            "Kichik quvonchlar. Har kuni.": "Маленькие радости. Каждый день.",
            "An'anaviy kulcha": "Традиционная кульча",
            "Milliy uslubdagi mazali kulcha.": "Вкусная кульча в национальном стиле.",
            "Mashhur": "Популярное",
            "Sariyog'li kulcha": "Кульча со сливочным маслом",
            "Yumshoq va xushbo'y kulcha.": "Мягкая и ароматная кульча.",
            "Tavsiya": "Рекомендуем",
            "Katta oilaviy kulcha": "Большая семейная кульча",
            "Oilaviy dasturxon uchun.": "Для семейного стола.",
            "Oilaviy": "Семейное",
            "Milliy non": "Национальный хлеб",
            "An'anaviy usulda tayyorlangan non.": "Хлеб, приготовленный традиционным способом.",
            "Milliy": "Национальное",
            "Maxsus kulcha": "Особая кульча",
            "O'zgacha ko'rinish va mazali ta'm.": "Необычный вид и отличный вкус.",
            "Maxsus": "Особое",
            "Oilaviy to'plam": "Семейный набор",
            "Dasturxoningiz uchun mahsulotlar to'plami.": "Набор продуктов для вашего стола.",
            "To'plam": "Набор"
        },
        en: {
            "Bosh sahifa": "Home",
            "Mahsulotlar": "Products",
            "Galereya": "Gallery",
            "Chegirmalar": "Discounts",
            "Chegirma": "Discount",
            "Aksiya": "Promo",
            "Har kuni 18:00 — 00:00 gacha": "Every day 18:00 — 00:00",
            "Belgilangan mahsulotlarga chegirma. Narxlar avtomatik hisoblanadi.": "Discount on selected products. Prices are calculated automatically.",
            "Biz haqimizda": "About us",
            "Aloqa": "Contact",
            "Tandirdan yangi uzilgan kulcha": "Fresh from the tandoor",
            "Har bir kulchada mehr, an'ana va unutilmas ta'm mujassam.": "Every kulcha carries care, tradition and an unforgettable taste.",
            "Dasturxoningizga fayz ulashing": "Bring warmth to your table",
            "Sevimli non mahsulotlaringizni bir joydan tanlang.": "Choose your favourite bakes in one place.",
            "Haqiqiy ta'mni biz bilan kashf eting": "Discover the real taste with us",
            "Sevimli kulchangiz endi yanada yaqin!": "Your favourite kulcha is now even closer!",
            "Bizning mahsulotlar": "Our products",
            "Sevimli kulchangizni tanlang": "Choose your favourite kulcha",
            "Mahsulotlarni ko'ring, miqdorini belgilang va savatga qo'shing.": "Browse products, set the quantity and add to cart.",
            "Mahsulot nomini qidiring...": "Search by product name...",
            "Bizning olam": "Our world",
            "Kulcha galereyasi": "Kulcha gallery",
            "Mahsulotlarimiz, do'konimiz va mazali lahzalarimiz.": "Our products, our store and delicious moments.",
            "Tandirda pishgan kulcha": "Tandoor-baked kulcha",
            "Kulcha mahsulotlari": "Kulcha products",
            "Yangi pishirilgan nonlar": "Freshly baked breads",
            "Kulcha do'koni": "Kulcha store",
            "Kulcha do‘koni": "Kulcha store",
            "Kulcha brendi": "Kulcha brand",
            "savatga qo'shildi!": "added to cart!",
            "savatdan o'chirildi.": "removed from cart.",
            "Xarita yuklanmadi. Internetni tekshirib, qayta urinib ko'ring.": "Map failed to load. Check your internet and try again.",
            "Kamida 3 ta harf kiriting": "Enter at least 3 characters",
            "Joylashuvga ruxsat berilmadi": "Location permission denied",
            "Joylashuvni aniqlab bo'lmadi": "Could not determine location",
            "Saqlandi": "Saved",
            "Asosiy manzil tanlandi": "Primary address selected",
            "Manzil saqlandi": "Address saved",
            "Parol xato": "Wrong password",
            "Nom va narxni kiriting": "Enter name and price",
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
            "Hozir": "Now",
            "Oldindan buyurtma": "Pre-order",
            "Yetkazib berish sanasi": "Delivery date",
            "Vaqti": "Time",
            "Tortlar va bayram buyurtmalari uchun qulay sana hamda vaqtni belgilang.": "Choose a convenient date and time for cakes and celebration orders.",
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
            "Menejer:": "Manager:",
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
            "Kulcha haqida": "About Kulcha",
            "Milliy an'analar, zamonaviy xizmat": "National traditions, modern service",
            "Kulcha — Jizzax shahrida faoliyat yurituvchi milliy non va kulcha brendi. Biz o'zbek dasturxonining ajralmas qismi bo'lgan non mahsulotlarini qadrlaymiz.": "Kulcha is a national bread and kulcha brand in Jizzax. We value bread — an inseparable part of the Uzbek dastarkhan.",
            "Biz uchun Kulcha shunchaki mahsulot emas. U — mehmondo'stlik, oilaviy iliqlik va milliy qadriyatlar ramzi.": "For us Kulcha is more than a product. It is a symbol of hospitality, family warmth and national values.",
            "Milliy non mahsulotlari": "National breads",
            "Brend qadriyatlari va an'analar": "Brand values and traditions",
            "Buyurtma va yetkazib berish xizmati": "Ordering and delivery",
            "Biz bilan bog'lanish →": "Contact us →",
            "Buyurtmalar savati": "Order cart",
            "Jami:": "Total:",
            "Buyurtmani rasmiylashtirish": "Place an order",
            "Savat hozircha bo'sh": "Your cart is empty",
            "Katalogdan mahsulot tanlang": "Choose a product from the catalog",
            "Bizni toping.": "Find us",
            "Jizzax": "Jizzax",
            "Mustaqillik ko'chasi": "Mustaqillik street",
            "Ish vaqti": "Working hours",
            "Har kuni · 10:00 — 22:00": "Daily · 10:00 — 22:00",
            "Hozir ochiq": "Open now",
            "Hozir yopiq": "Closed now",
            "Qo'ng'iroq qilish": "Call us",
            "Instagram'da kuzatish": "Follow on Instagram",
            "Orom bozor": "Orom bozor",
            "O'ratepalik filiali": "O'ratepalik branch",
            "O'ratepalik": "O'ratepalik",
            "Mustaqillik ko'chasi, Orom bozor": "Mustaqillik street, Orom bozor",
            "O'ratepalik, Jizzax shahri": "O'ratepalik, Jizzax",
            "Yo'nalish": "Directions",
            "Jizzaxning milliy ta'mi. Har bir luqmada mehr!": "The national taste of Jizzax. Care in every bite!",
            "Brend haqida": "About the brand",
            "Kulcha — Jizzaxning milliy non va kulcha brendi. Milliy qadriyatlar va mazali ta'm birlashgan manzil.": "Kulcha is Jizzax's national bread and kulcha brand, where national values meet great taste.",
            "Tezkor havolalar": "Quick links",
            "Aloqa": "Contact",
            "Jizzax shahri, Mustaqillik ko'chasi": "Jizzax, Mustaqillik street",
            "Ijtimoiy tarmoqlar": "Social",
            "Kulcha. Barcha huquqlar himoyalangan.": "Kulcha. All rights reserved.",
            "↑ Tepaga qaytish": "↑ Back to top",
            "↑ Tepaga": "↑ Top",
            "Buyurtma holati": "Order status",
            "Kulcha by Deya · Jizzax": "Kulcha by Deya · Jizzakh",
            "Barcha huquqlar himoyalangan": "All rights reserved",
            "Kichik quvonchlar. Har kuni.": "Little joys. Every day.",
            "An'anaviy kulcha": "Traditional kulcha",
            "Milliy uslubdagi mazali kulcha.": "Tasty kulcha in the national style.",
            "Mashhur": "Popular",
            "Sariyog'li kulcha": "Butter kulcha",
            "Yumshoq va xushbo'y kulcha.": "Soft and aromatic kulcha.",
            "Tavsiya": "Recommended",
            "Katta oilaviy kulcha": "Large family kulcha",
            "Oilaviy dasturxon uchun.": "For the family table.",
            "Oilaviy": "Family",
            "Milliy non": "National bread",
            "An'anaviy usulda tayyorlangan non.": "Bread made the traditional way.",
            "Milliy": "National",
            "Maxsus kulcha": "Special kulcha",
            "O'zgacha ko'rinish va mazali ta'm.": "A unique look and great taste.",
            "Maxsus": "Special",
            "Oilaviy to'plam": "Family set",
            "Dasturxoningiz uchun mahsulotlar to'plami.": "A set of products for your table.",
            "To'plam": "Set"
        }
    };

    const TOASTS = {
        uz: {
            added: n => `${n} savatga qo'shildi!`,
            removed: n => `${n} savatdan o'chirildi.`,
            empty: "Avval savatga mahsulot qo'shing!",
            telegram: "Telegram orqali buyurtma yuborish oynasi ochildi."
        },
        ru: {
            added: n => `${n} добавлен в корзину!`,
            removed: n => `${n} удалён из корзины.`,
            empty: "Сначала добавьте товар в корзину!",
            telegram: "Открыто окно отправки заказа в Telegram."
        },
        en: {
            added: n => `${n} added to cart!`,
            removed: n => `${n} removed from the cart.`,
            empty: "Add a product to the cart first!",
            telegram: "Telegram order window opened."
        }
    };
    const tz = () => TOASTS[currentLang] || TOASTS.uz;

    const HOURS_TXT = {
        uz: (a, b) => `Har kuni · ${a} — ${b}`,
        ru: (a, b) => `Ежедневно · ${a} — ${b}`,
        en: (a, b) => `Daily · ${a} — ${b}`
    };
    const hoursText = f => (HOURS_TXT[currentLang] || HOURS_TXT.uz)(f.hours[0], f.hours[1]);

    function tr(str) {
        const dict = I18N[currentLang];
        return (dict && dict[str]) || str;
    }

    const __origText = new WeakMap();
    const __origAttr = new WeakMap();
    let __didTranslate = false;

    const EXTRA_EN_I18N = {
        "KAFE. QANDOLAT. SIZNING MASKANINGIZ.": "CAFE. BAKERY. YOUR PLACE.",
        "Hayot mazaliroq,": "Life tastes better,",
        "Hayot mazaliroq, shoshilmay": "Life tastes better, when lived",
        "shoshilmay": "when lived",
        "yashaganda.": "unhurriedly.",
        "Issiq kulchaning xushbo'y ifori. Yangi pishiriqning qarsillashi. Davom ettirgimiz keladigan samimiy suhbat.": "The warm aroma of fresh kulcha. The crisp of baked pastry. Heartfelt conversations you want to linger over.",
        "Issiq kulchaning xushbo'y ifori. Yangi pishiriqning qarsillashi. Davom ettirgimiz keladigan samimiy suhbatlar.": "The warm aroma of fresh kulcha. The crisp of baked pastry. Heartfelt conversations you want to linger over.",
        "Kichik quvonchlaringiz — Kulcha by Deya'da.": "Your little joys — at Kulcha by Deya.",
        "MEHR BILAN": "BAKED WITH",
        "PISHIRILGAN": "LOVE",
        "har kuni yangi, mehr bilan tayyorlangan.": "fresh every day, crafted with love.",
        "YAQINROQ TANISHAMIZ": "GET TO KNOW US",
        "Shunchaki kafe emas.": "More than just a cafe.",
        "Ko'ngilga yaqin maskan.": "A place close to the heart.",
        "Kulcha'da eng yaxshi lahzalar oddiy narsalardan boshlanishiga ishonamiz. Issiq kulcha, xushbo'y pishiriqlar, sevimli shirinlik va yaqin insonlar davrasidan.": "At Kulcha, we believe the best moments start with simple things: warm kulcha, fragrant pastries, favorite sweets, and loved ones.",
        "Shu sababli bu yerda shoshilmaslik mumkin. Oilaviy dasturxon uchun yangi non olish, do'stlar bilan uchrashish yoki bir piyola choy bilan o'zingizga vaqt ajratish.": "That's why you never have to rush here — pick up fresh bread for your family table, meet friends, or enjoy a quiet cup of tea.",
        "Har bir detalga mehr bilan,": "With love in every detail,",
        "KULCHA MUHITINI HIS ETING": "FEEL THE KULCHA ATMOSPHERE",
        "Issiq kulcha uchun keling.": "Come for the warm kulcha.",
        "Muhit uchun qoling.": "Stay for the atmosphere.",
        "Iliq chiroqlar, yangi pishgan non ifori va oilaviy dasturxon kayfiyati. Faqat yaqinlaringiz bilan tashrif buyurish qoldi.": "Warm lights, the aroma of fresh pastry, and a cozy family mood. All that's left is to visit with your loved ones.",
        "Katalogni ko'rish": "View Catalog",
        "KULCHA'DA KO'RISHGUNCHA": "SEE YOU AT KULCHA",
        "Stolingiz sizni": "Your table is",
        "kutmoqda.": "waiting for you.",
        "Nonushtaga keling, choyga kirib o'ting yoki oilaviy dasturxon uchun yangi kulcha olib keting.": "Drop by for breakfast, stop in for tea, or take fresh kulcha home for the family table.",
        "Yo'nalishni ko'rish": "Get Directions",
        "MANZIL": "ADDRESS",
        "ISH VAQTI": "OPENING HOURS",
        "Kichik quvonchlar. Har kuni.": "Little joys. Every day.",
        "Har kuni 08:00 — 23:00": "Daily 08:00 — 23:00",
        "Menyuni ko'rish": "View Menu",
        "Biz bilan bog'lanish": "Contact Us",
        "YAXSHI KUNLAR": "GOOD DAYS",
        "KULCHA BILAN": "WITH KULCHA",
        "Muhit": "Atmosphere",
        "Pishiriqlar": "Pastries",
        "Shirinliklar": "Sweets",
        "Issiq kulcha": "Hot Kulcha",
        "Yangi pishiriqlar": "Fresh Pastries",
        "Deya shirinliklari": "Deya Sweets",
        "Tez yetkazib berish": "Fast Delivery",
        "Asosiy": "Home",
        "Katalog": "Catalog",
        "Profil": "Profile",
        "Kirish": "Log in",
        "Ro'yxatdan o'tish": "Sign up",
        "Naqd (borganda)": "Cash",
        "Karta (borganda)": "Card",
        "Click (borganda)": "Click"
    };
    if (I18N.en) Object.assign(I18N.en, EXTRA_EN_I18N);
    function normI18nKey(s) {
        return String(s || "").replace(/[\u2018\u2019\u02BB\u02BC`]/g, "'").replace(/\s+/g, " ").trim();
    }
    function translateDOM(root) {
        root = root || document.body;
        if (!root || !document.createTreeWalker)
            return;
        const dict = I18N[currentLang] || null;
        if (!dict && !__didTranslate) return;
        if (dict) __didTranslate = true;
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                const p = node.parentElement;
                if (!p)
                    return NodeFilter.FILTER_REJECT;
                if (p.tagName === "SCRIPT" || p.tagName === "STYLE")
                    return NodeFilter.FILTER_REJECT;
                return node.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
            }
        });
        let node;
        while ((node = walker.nextNode())) {
            if (!__origText.has(node))
                __origText.set(node, node.nodeValue);
            const base = __origText.get(node);
            const key = base.trim();
            const norm = normI18nKey(key);
            const t = dict && (dict[key] || dict[norm]);
            const next = t ? base.replace(key, t) : base;
            if (node.nodeValue !== next)
                node.nodeValue = next;
        }
        root.querySelectorAll("[placeholder],[title],[aria-label],[alt]").forEach(el => {
            let store = __origAttr.get(el);
            if (!store) {
                store = {};
                __origAttr.set(el, store);
            }
            ["placeholder", "title", "aria-label", "alt"].forEach(attr => {
                if (!el.hasAttribute(attr))
                    return;
                if (!(attr in store))
                    store[attr] = el.getAttribute(attr);
                const base = store[attr];
                if (!base)
                    return;
                const trimmed = base.trim();
                const t = dict && (dict[trimmed] || dict[normI18nKey(trimmed)]);
                const next = t ? base.replace(trimmed, t) : base;
                if (el.getAttribute(attr) !== next)
                    el.setAttribute(attr, next);
            });
        });
    }

    /* 02. PRODUCTS (narxlarni shu yerda yangilang) */
    const CATEGORIES = [
    { id: "pizza", name: "Pitsa", icon: '<svg class="ic" viewBox="0 0 24 24"><path d="M3 5a19 19 0 0 1 18 0L12 22z"/><circle cx="9" cy="10" r="1"/><circle cx="14" cy="8" r="1"/><circle cx="13" cy="15" r="1"/></svg>', img: "images/pizza1.jpg" },
    { id: "somsa", name: "Somsa", icon: '<svg class="ic" viewBox="0 0 24 24"><path d="m3 17 9-13 9 13-9 4z"/><path d="m8 14 4 2 4-2"/></svg>', img: "images/somsa2.jpg" },
    { id: "kruassan", name: "Kruassan", icon: '<svg class="ic" viewBox="0 0 24 24"><path d="M3 16c1-7 5-11 9-11s8 4 9 11l-5 4-4-3-4 3z"/><path d="m7 9 3 8m7-8-3 8"/></svg>', img: "images/product2.jpg" },
    { id: "bulochka", name: "Bulochkalar", icon: '<svg class="ic" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="9" ry="7"/><ellipse cx="12" cy="12" rx="3" ry="2"/><path d="M6 8 8 6m8 0 2 2"/></svg>', img: "images/product1.jpg" },
    { id: "non", name: "Non va kulcha", icon: '<svg class="ic" viewBox="0 0 24 24"><path d="M4 13c0-5 3-8 8-8s8 3 8 8v5H4z"/><path d="M8 9v2m4-4v3m4-1v2"/></svg>', img: "images/product4.jpg" },
    { id: "promo-db", name: "Chegirmadagi mahsulotlar", icon: '<svg class="ic" viewBox="0 0 24 24"><path d="M12 22a7 7 0 0 0 7-7c0-4-3-6-3-10-2 2-3 4-3 6-2-1-3-3-3-5-3 3-5 6-5 9a7 7 0 0 0 7 7Z"/><path d="M12 22a3 3 0 0 0 3-3c0-2-2-3-2-5-2 2-4 3-4 5a3 3 0 0 0 3 3Z"/></svg>' }
];
    const PROMO = { percent: 20, fromHour: 18, endHour: 24, minOrder: {{ (int) ($siteSettings['min_order_amount'] ?? 30000) }}, deliveryFee: {{ (int) ($siteSettings['delivery_fee'] ?? 0) }}, freeDeliveryFrom: {{ (int) ($siteSettings['free_delivery_from'] ?? 200000) }} };
    const DB_PRODUCTS = @json($dbProducts ?? []);
    const DB_PROMOS = @json($dbPromos);
    const PRODUCTS = [];
    const productMap = new Map();

    DB_PRODUCTS.forEach(d => {
        const id = Number(d.id);
        if (!id) return;
        const item = {
            id,
            cat: d.is_promo ? "promo-db" : String(d.cat || ""),
            name: d.name || "",
            name_ru: d.name_ru || d.name || "",
            name_en: d.name_en || d.name || "",
            description: d.description || "",
            description_ru: d.description_ru || d.description || "",
            description_en: d.description_en || d.description || "",
            price: Number(d.price) || 0,
            image: d.image || "images/pizza1.jpg",
            label: d.category || "Mahsulot",
            label_ru: d.category_ru || d.category || "Товар",
            label_en: d.category_en || d.category || "Product",
            promo: !!(d.is_promo && Number(d.promo_price) > 0),
            promoPrice: Number(d.promo_price) || 0
        };
        productMap.set(id, item);
        PRODUCTS.push(item);
    });

    DB_PROMOS.forEach(d => {
        const id = Number(d.id);
        if (!id) return;
        const existing = productMap.get(id);
        if (existing) {
            existing.promo = true;
            existing.cat = "promo-db";
            existing.promoPrice = Number(d.promo_price) || existing.promoPrice || 0;
            return;
        }
        const item = {
            id,
            cat: "promo-db",
            name: d.name,
            name_ru: d.name_ru || d.name,
            name_en: d.name_en || d.name,
            description: d.description || "",
            description_ru: d.description_ru || d.description || "",
            description_en: d.description_en || d.description || "",
            price: Number(d.price),
            image: d.image,
            label: d.category || "Aksiya",
            label_ru: d.category_ru || d.category || "Акция",
            label_en: d.category_en || d.category || "Promo",
            promo: true,
            promoPrice: Number(d.promo_price) || 0
        };
        productMap.set(id, item);
        PRODUCTS.push(item);
    });

function locField(obj, field) {
    if (!obj) return "";
    if (currentLang === "ru" && obj[field + "_ru"]) return obj[field + "_ru"];
    if (currentLang === "en" && obj[field + "_en"]) return obj[field + "_en"];
    return obj[field] || "";
}

console.log("Barcha mahsulotlar:", PRODUCTS);

    function tashkentMinutes() {
        const now = new Date();
        return (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
    }
    /* Taymer uchun: 18:00–00:00 oynasi */
    function inPromoWindow() {
        const m = tashkentMinutes();
        return m >= PROMO.fromHour * 60 && m < PROMO.endHour * 60;
    }
    /* Chegirma faqat 18:00 — 00:00 (Toshkent vaqti) oralig'ida amal qiladi */
    function isPromoOn() {
        return inPromoWindow();
    }
   function salePrice(p) {
    const promoPrice = Number(p.promoPrice);
    const price = Number(p.price);

    if (promoPrice > 0 && promoPrice < price) {
        return promoPrice;
    }

    return price;
}
    function salePct(p) {
        return Math.max(1, Math.round((1 - salePrice(p) / p.price) * 100));
    }
    function priceOf(p) {
        return p && p.promo && isPromoOn() ? salePrice(p) : (p ? p.price : 0);
    }

    /* 03. UTILITIES */
    const $ = (s, p=document) => p.querySelector(s);
    const $$ = (s, p=document) => [...p.querySelectorAll(s)];
    const formatPrice = n => {
        const conf = CURRENCY[currentLang] || CURRENCY.uz;
        return new Intl.NumberFormat(conf[0]).format(n) + conf[1];
    };

    function safeStorageGet(k) {
        try {
            return localStorage.getItem(k);
        } catch (e) {
            return null;
        }
    }
    function safeStorageSet(k, v) {
        try {
            localStorage.setItem(k, v);
        } catch (e) {}
    }

    let _toastTimer = null;
    function toast(message) {
        const box = $("#toastContainer");
        if (!box) return;
        clearTimeout(_toastTimer);
        box.innerHTML = "";
        const el = document.createElement("div");
        el.className = "toast";
        el.textContent = (I18N[currentLang] && I18N[currentLang][message]) || message;
        box.appendChild(el);
        _toastTimer = setTimeout(() => {
            el.classList.add("removing");
            setTimeout(() => { if (el.parentNode) el.remove(); }, 200);
        }, 1700);
    }

    function imageFallback(img) {
        if (!img || img.id === "lightboxImage" || img.id === "profilePreview" || img.dataset.fallbackApplied === "true")
            return;
        img.dataset.fallbackApplied = "true";
        img.style.opacity = "0";
        img.parentElement.style.background = "linear-gradient(135deg,#F5A31A,#8E1B12,#5A2610)";
    }

    /* 04. IMAGES */
    $$("img").forEach(img => img.addEventListener("error", () => imageFallback(img), {
        once: true
    }));

    /* 05. THEME */
    document.documentElement.dataset.theme = "light";
    try { localStorage.removeItem(CONFIG.storageTheme); } catch (e) {}

    /* 06. NAVBAR */
    const navbar = $("#navbar");
    const syncNavbarScroll = () => {
        if (!navbar) return;
        const y = Math.max(window.scrollY || 0, document.documentElement.scrollTop || 0, document.body.scrollTop || 0);
        navbar.classList.toggle("is-scrolled", y > 12);
    };
    syncNavbarScroll();
    window.addEventListener("scroll", syncNavbarScroll, { passive: true });
    window.addEventListener("load", syncNavbarScroll, { passive: true });
    window.addEventListener("pageshow", syncNavbarScroll, { passive: true });
    window.addEventListener("resize", syncNavbarScroll, { passive: true });
    const hamburger = $("#hamburger");
    const navLinks = $("#navLinks");

    hamburger.addEventListener("click", () => {
        const isOpen = navLinks.classList.toggle("open");
        hamburger.setAttribute("aria-expanded", String(isOpen));
        hamburger.innerHTML = isOpen ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>' : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>';
        hamburger.setAttribute("aria-label", isOpen ? "Menyuni yopish" : "Menyuni ochish");
    });
    $$("#navLinks a").forEach(link => link.addEventListener("click", () => {
        navLinks.classList.remove("open");
        hamburger.setAttribute("aria-expanded", "false");
        hamburger.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>';
        hamburger.setAttribute("aria-label", "Menyuni ochish");
    }));

    const navObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting)
                return;
            $$("#navLinks a").forEach(link =>
            link.classList.toggle("active", link.getAttribute("href") === "#" + entry.target.id));
        });
    }, {
        rootMargin: "-30% 0px -60% 0px"
    });
    $$("main section[id]").forEach(s => navObserver.observe(s));

    /* 07. HERO SLIDER */
    const heroSlides = $$(".hs-slide");
    const heroThumbs = $$(".hs-thumb");
    const heroSlider = $("#heroSlider");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const HERO_DELAY = 6000;
    heroSlider.style.setProperty("--delay", HERO_DELAY + "ms");

    let heroIndex = 0,
        heroTimer = null;

    const heroThumbTrack = $(".hs-thumb-track");
    let heroThumbVirtualIndex = heroThumbs.length;
    let heroThumbGap = 0;
    let heroThumbWidth = 0;
    let heroThumbResetPending = false;

    // Uch nusxa: oxiridan boshiga va boshidan oxiriga silliq o'tish.
    if (heroThumbTrack && heroThumbs.length) {
        const originals = [...heroThumbs];
        originals.forEach((thumb, index) => { thumb.dataset.thumbIndex = String(index); });
        const makeClone = (thumb, index) => {
            const clone = thumb.cloneNode(true);
            clone.classList.remove("active");
            clone.setAttribute("aria-hidden", "true");
            clone.tabIndex = -1;
            clone.dataset.loopClone = String(index);
            clone.dataset.thumbIndex = String(index);
            return clone;
        };
        const before = originals.map(makeClone);
        const after = originals.map(makeClone);
        heroThumbTrack.replaceChildren(...before, ...originals, ...after);
        heroThumbTrack.addEventListener("transitionend", () => {
            if (!heroThumbResetPending) return;
            heroThumbResetPending = false;
            heroThumbTrack.style.transition = "none";
            heroThumbVirtualIndex = heroThumbs.length + heroIndex;
            updateHeroThumbWindow();
            void heroThumbTrack.offsetWidth;
            heroThumbTrack.style.transition = "";
        });
    }

    function updateHeroThumbWindow(instant = false) {
        if (!heroThumbTrack || !heroThumbs.length) return;
        const style = getComputedStyle(heroThumbTrack);
        heroThumbGap = parseFloat(style.columnGap || style.gap) || 0;
        heroThumbWidth = heroThumbs[0].getBoundingClientRect().width;
        if (!heroThumbWidth) return;
        const step = heroThumbWidth + heroThumbGap;
        const offset = Math.max(0, heroThumbVirtualIndex - 1) * step;
        if (instant) {
            heroThumbTrack.style.transition = "none";
            heroThumbTrack.style.transform = `translate3d(${-offset}px,0,0)`;
            void heroThumbTrack.offsetWidth;
            heroThumbTrack.style.transition = "";
        } else {
            heroThumbTrack.style.transform = `translate3d(${-offset}px,0,0)`;
        }
    }

    function stopHeroVideos() {
        heroSlides.forEach(s => {
            const v = s.querySelector("video");
            if (v) v.pause();
        });
    }

    let heroRevealTimer = null;
    function showHero(i, originEl = null) {
        const previousIndex = heroIndex;
        const nextIndex = (i + heroSlides.length) % heroSlides.length;
        if (nextIndex === previousIndex && heroSlides[heroIndex].classList.contains("active")) return;
        const forward = (nextIndex === previousIndex + 1) ||
                        (previousIndex === heroSlides.length - 1 && nextIndex === 0);
        const backward = (nextIndex === previousIndex - 1) ||
                         (previousIndex === 0 && nextIndex === heroSlides.length - 1);

        heroIndex = nextIndex;
        if (heroThumbs.length) {
            if (forward) heroThumbVirtualIndex += 1;
            else if (backward) heroThumbVirtualIndex -= 1;
            else heroThumbVirtualIndex = heroThumbs.length + heroIndex;

            heroThumbs.forEach(t => t.classList.remove("active"));
            heroThumbs[heroIndex].classList.add("active");
            heroThumbResetPending = heroThumbVirtualIndex >= heroThumbs.length * 2 ||
                                    heroThumbVirtualIndex < heroThumbs.length;
            updateHeroThumbWindow();
        }

        const isReverse = !forward && (backward || nextIndex < previousIndex);
        clearTimeout(heroRevealTimer);
        heroSlides.forEach((s, n) => {
            s.classList.remove("prev-slide", "hs-reveal", "hs-close", "hs-under");
            if (n === previousIndex && previousIndex !== heroIndex) s.classList.add("prev-slide");
            s.classList.toggle("active", n === heroIndex);
        });

        const nextSlide = heroSlides[heroIndex];
        const prevSlide = heroSlides[previousIndex];
        if (nextSlide && !reducedMotion && previousIndex !== heroIndex) {
            if (isReverse && prevSlide) {
                nextSlide.classList.add("hs-under");
                prevSlide.style.setProperty("--rx", "50%");
                prevSlide.style.setProperty("--ry", "50%");
                void prevSlide.offsetWidth;
                prevSlide.classList.add("hs-close");
            } else {
                nextSlide.style.setProperty("--rx", "50%");
                nextSlide.style.setProperty("--ry", "50%");
                void nextSlide.offsetWidth;
                nextSlide.classList.add("hs-reveal");
            }
            heroRevealTimer = setTimeout(() => {
                heroSlides.forEach((s, n) => {
                    s.classList.remove("prev-slide", "hs-reveal", "hs-close", "hs-under");
                    if (n !== heroIndex) {
                        const v = s.querySelector("video");
                        if (v) v.pause();
                    }
                });
            }, isReverse ? 820 : 2450);
        } else {
            stopHeroVideos();
        }

        const s = heroSlides[heroIndex];
        const video = s.querySelector("video");
        if (video) {
            video.muted = true;
            video.defaultMuted = true;
            video.playsInline = true;
            if (!video.getAttribute("src") && video.dataset.src) {
                video.src = video.dataset.src;
                video.load();
            }
            try { video.currentTime = 0; } catch (_) {}
            requestAnimationFrame(() => video.play().catch(() => {}));
        }
        startHero();
    }

    function startHero() {
        clearTimeout(heroTimer);
        if (reducedMotion || document.hidden)
            return;
        const s = heroSlides[heroIndex];
        const isVideo = s.querySelector("video");
        heroTimer = setTimeout(() => showHero(heroIndex + 1), isVideo ? 120000 : HERO_DELAY);
    }

    if (heroThumbTrack) {
        heroThumbTrack.addEventListener("click", e => {
            const t = e.target.closest(".hs-thumb");
            if (!t) return;
            const idx = Number(t.dataset.thumbIndex);
            if (Number.isInteger(idx)) showHero(idx, t);
        });
    } else {
        heroThumbs.forEach((t, i) => t.addEventListener("click", () => showHero(i, t)));
    }

    heroSlides.forEach(s => {
        const v = s.querySelector("video");
        if (v) v.addEventListener("ended", () => {
            if (s.classList.contains("active")) showHero(heroIndex + 1);
        });
    });

    document.addEventListener("visibilitychange", () => {
        document.hidden ? clearTimeout(heroTimer) : showHero(heroIndex);
    });
    window.addEventListener("resize", () => updateHeroThumbWindow(true), { passive: true });
    requestAnimationFrame(() => updateHeroThumbWindow(true));

    let hsSwipeX = 0;
    let hsSwipeY = 0;
    let hsSwipeOn = false;
    function heroSwipeStart(x, y, target) {
        if (target && target.closest && target.closest(".hs-thumbs, button, a"))
            return;
        hsSwipeOn = true;
        hsSwipeX = x;
        hsSwipeY = y;
    }
    function heroSwipeEnd(x, y) {
        if (!hsSwipeOn)
            return;
        hsSwipeOn = false;
        const dx = x - hsSwipeX;
        const dy = y - hsSwipeY;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.15)
            showHero(heroIndex + (dx < 0 ? 1 : -1));
    }
    heroSlider.addEventListener("touchstart", e => {
        const t = e.changedTouches[0];
        heroSwipeStart(t.clientX, t.clientY, e.target);
    }, { passive: true });
    heroSlider.addEventListener("touchend", e => {
        const t = e.changedTouches[0];
        heroSwipeEnd(t.clientX, t.clientY);
    }, { passive: true });
    heroSlider.addEventListener("touchcancel", () => {
        hsSwipeOn = false;
    }, { passive: true });
    heroSlider.addEventListener("pointerdown", e => {
        if (e.pointerType === "touch")
            return;
        heroSwipeStart(e.clientX, e.clientY, e.target);
    });
    heroSlider.addEventListener("pointerup", e => {
        if (e.pointerType === "touch")
            return;
        heroSwipeEnd(e.clientX, e.clientY);
    });

    document.addEventListener("keydown", e => {
        if (e.target && /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName))
            return;
        if ($("#lightbox").classList.contains("open") || $("#cartPanel").classList.contains("open"))
            return;
        if (e.key === "ArrowRight")
            showHero(heroIndex + 1);
        if (e.key === "ArrowLeft")
            showHero(heroIndex - 1);
    });

    startHero();

    /* 08. CATALOG */
    const catalogRoot = $("#catalogSections");
    const promoGrid = $("#promoGrid");
    const chipsEl = $("#catChips");
    const productSearch = $("#productSearch");
    let selectedQuantities = {};
    let cart = [];

    try {
        const saved = JSON.parse(safeStorageGet(CONFIG.storageCart) || "[]");
        if (Array.isArray(saved)) {
            const byId = new Map();
            saved.forEach(i => {
                const rawId = Number(i && i.id);
                const id = rawId >= 100000 ? rawId - 100000 : rawId;
                const qty = Number(i && i.quantity);
                if (!PRODUCTS.some(p => p.id === id) || !Number.isInteger(qty) || qty <= 0) return;
                byId.set(id, Math.min((byId.get(id) || 0) + qty, 99));
            });
            cart = Array.from(byId.entries()).map(([id, quantity]) => ({ id, quantity }));
            safeStorageSet(CONFIG.storageCart, JSON.stringify(cart));
        }
    } catch (e) {
        cart = [];
    }

    function productCardHTML(product) {
        const on = isPromoOn();
        const sale = on && !!product.promo;
        const quantity = selectedQuantities[product.id] || 1;
        const priceHTML = sale
            ? `<div class="product-price sale-price"><s>${formatPrice(product.price)}</s><b>${formatPrice(salePrice(product))}</b><span class="sale-badge">−${salePct(product)}%</span></div>`
            : `<div class="product-price">${formatPrice(product.price)}</div>${product.promo ? `<span class="sale-soon">18:00 dan −${salePct(product)}%</span>` : ""}`;
        return `<article class="product-card" data-card-id="${product.id}">
                    <div class="product-image">
                      <img src="${product.image}" alt="${product.name}" loading="lazy">
                      <span class="product-label">${tr(locField(product, "label"))}</span>
                      ${sale ? `<span class="sale-flag">−${salePct(product)}%</span>` : ""}
                    </div>
                    <div class="product-body">
                      <h3>${tr(locField(product, "name"))}</h3>
                      <p>${tr(locField(product, "description"))}</p>
                      ${priceHTML}
                      <div class="product-footer">
                        <div class="quantity">
                          <button type="button" data-action="decrease" data-id="${product.id}" aria-label="Miqdorni kamaytirish">−</button>
                          <span>${quantity}</span>
                          <button type="button" data-action="increase" data-id="${product.id}" aria-label="Miqdorni oshirish">+</button>
                        </div>
                        <button class="add-cart" type="button" data-action="add" data-id="${product.id}" aria-label="${product.name} savatga qo'shish">+</button>
                      </div>
                    </div>
                </article>`;
    }

    function renderChips() {
        if (!chipsEl) return;
        chipsEl.innerHTML = CATEGORIES.map(c => `<a class="cat-chip" href="#cat-${c.id}"><img src="${c.img}" alt=""><span>${c.name}</span></a>`).join("");
    }

    function renderPromo() {
        if (!promoGrid) return;
        const promoItems = PRODUCTS.filter(p => p.promo);
        const pctEl = $("#promoPct");
        if (promoItems.length) {
            const pctText = `−${PROMO.percent}%`;
            if (pctEl) pctEl.textContent = pctText;
            const tEl = $("#promoTitlePct");
            if (tEl) tEl.textContent = pctText;
        }
        const promoSec = $("#promo");
        if (promoSec) promoSec.hidden = !promoItems.length;
        promoGrid.innerHTML = promoItems.map(productCardHTML).join("");
        $$("img", promoGrid).forEach(img => img.addEventListener("error", () => imageFallback(img), { once: true }));
        translateDOM(promoGrid);
        updatePromoTimer();
    }

    let lastPromoState = inPromoWindow();
    function updatePromoTimer() {
        const on = inPromoWindow();
        if (on !== lastPromoState) {
            lastPromoState = on;
            renderPromo();
            renderProducts();
            renderCart();
            if (typeof renderOrderSummary === "function") renderOrderSummary();
        }
        const el = $("#promoTimer");
        if (!el) return;
        const now = new Date();
        const mins = tashkentMinutes();
        const sec = now.getUTCSeconds();
        const target = on ? PROMO.endHour * 60 : PROMO.fromHour * 60;
        let diff = target * 60 - (mins * 60 + sec);
        if (diff < 0) diff += 24 * 3600;
        const h = String(Math.floor(diff / 3600)).padStart(2, "0");
        const m = String(Math.floor((diff % 3600) / 60)).padStart(2, "0");
        const sec2 = String(diff % 60).padStart(2, "0");
        const timerLabels = {
            uz: ["Tugashiga ", "Boshlanishiga "],
            ru: ["До конца ", "До начала "],
            en: ["Ends in ", "Starts in "]
        };
        const lbl = timerLabels[currentLang] || timerLabels.uz;
        el.textContent = (on ? lbl[0] : lbl[1]) + `${h}:${m}:${sec2}`;
        el.classList.toggle("is-on", on);
    }

    function renderProducts(search="") {
        const query = search.trim().toLocaleLowerCase("uz");
        const filtered = PRODUCTS.filter(p => (p.name + " " + p.description).toLocaleLowerCase("uz").includes(query));
        let html = "";
        CATEGORIES.forEach(cat => {
            const items = filtered.filter(p => p.cat === cat.id);
            if (!items.length) return;
            html += `<div class="cat-block reveal" id="cat-${cat.id}">
                        <div class="cat-head"><h3>${cat.icon} ${cat.name}</h3><span>${items.length} ta</span></div>
                        <div class="products-grid">${items.map(productCardHTML).join("")}</div>
                    </div>`;
        });
        if (catalogRoot) {
            catalogRoot.innerHTML = html || `<div class="empty-products"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5M8 10h5"/></svg> Hech narsa topilmadi.<br> Boshqa mahsulot nomini qidirib ko'ring.</div>`;
            $$(".cat-block", catalogRoot).forEach(observeReveal);
            $$("img", catalogRoot).forEach(img => img.addEventListener("error", () => imageFallback(img), { once: true }));
            translateDOM(catalogRoot);
        }
        renderPromo();
    }

    renderChips();
    try { renderPromo(); } catch (e) { console.error(e); }
    setInterval(updatePromoTimer, 1000);

    if (productSearch) productSearch.addEventListener("input", e => renderProducts(e.target.value));

    document.addEventListener("click", e => {
        const btn = e.target.closest("[data-action]");
        if (!btn || !btn.closest("#catalogSections, #promoGrid"))
            return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;
        const current = selectedQuantities[id] || 1;
        if (action === "increase" || action === "decrease") {
            selectedQuantities[id] = action === "increase" ? Math.min(current + 1, 99) : Math.max(current - 1, 1);
            const card = btn.closest(".product-card");
            const span = card && card.querySelector(".quantity span");
            if (span)
                span.textContent = selectedQuantities[id];
        }
        if (action === "add")
            addToCart(id, selectedQuantities[id] || 1);
    });

    /* 09. CART */
    const cartItems = $("#cartItems");
    const cartTotal = $("#cartTotal");
    const navCartCount = $("#navCartCount");
    const cartBtn = $("#cartBtn");
    const cartPanel = $("#cartPanel");
    const cartOverlay = $("#cartOverlay");
    const cartClose = $("#cartClose");

    function openCart() {
        cartPanel.classList.add("open");
        cartOverlay.classList.add("open");
        cartPanel.setAttribute("aria-hidden", "false");
        cartOverlay.setAttribute("aria-hidden", "false");
        cartBtn.setAttribute("aria-expanded", "true");
        document.body.style.overflow = "hidden";
        cartClose.focus();
    }
    function closeCart() {
        cartPanel.classList.remove("open");
        cartOverlay.classList.remove("open");
        cartPanel.setAttribute("aria-hidden", "true");
        cartOverlay.setAttribute("aria-hidden", "true");
        cartBtn.setAttribute("aria-expanded", "false");
        document.body.style.overflow = "";
        cartBtn.focus();
    }
    cartBtn.addEventListener("click", openCart);
    cartClose.addEventListener("click", closeCart);
    cartOverlay.addEventListener("click", closeCart);
    document.addEventListener("keydown", e => {
        if (e.key === "Escape" && cartPanel.classList.contains("open"))
            closeCart();
    });

    const saveCart = () => safeStorageSet(CONFIG.storageCart, JSON.stringify(cart));

    function addToCart(id, quantity=1) {
        const product = PRODUCTS.find(p => p.id === id);
        if (!product)
            return;
        const existing = cart.find(i => i.id === id);
        if (existing)
            existing.quantity = Math.min(existing.quantity + quantity, 99);
        else
            cart.push({
                id,
                quantity: Math.min(quantity, 99)
            });
        saveCart();
        renderCart();
    }

    function removeFromCart(id) {
        const product = PRODUCTS.find(p => p.id === id);
        cart = cart.filter(i => i.id !== id);
        saveCart();
        renderCart();
    }

    function updateCartQuantity(id, change) {
        const item = cart.find(i => i.id === id);
        if (!item)
            return;
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(id);
            return;
        }
        item.quantity = Math.min(item.quantity, 99);
        saveCart();
        renderCart();
    }

    function renderCart() {
        cartItems.innerHTML = "";
        const totalCount = cart.reduce((s, i) => s + i.quantity, 0);
        const totalPrice = cart.reduce((s, i) => {
            const p = PRODUCTS.find(x => x.id === i.id);
            return s + (p ? priceOf(p) * i.quantity : 0);
        }, 0);

        navCartCount.textContent = totalCount;
        navCartCount.hidden = totalCount === 0;
        const mobCount = $("#mobCartCount");
        if (mobCount) { mobCount.textContent = totalCount; mobCount.hidden = totalCount === 0; }
        cartTotal.textContent = formatPrice(totalPrice);

        const cartFooter = $(".cart-footer");
        if (cartFooter)
            cartFooter.style.display = cart.length ? "" : "none";
        if (!cart.length) {
            cartItems.innerHTML = `<div class="cart-empty">
                <div class="empty-art"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="21" r="1"/><circle cx="18" cy="21" r="1"/></svg></div>
                <h4>Savatda hozircha hech narsa yo'q</h4>
                <p>Katalogdan sevimli mahsulotingizni tanlang — tandirdan yangi uzilgan kulchalar sizni kutmoqda.</p>
                <button type="button" class="btn btn-primary" id="emptyGoCatalog">Katalogga o'tish</button>
            </div>`;
            $("#checkoutBtn").disabled = true;
            translateDOM(cartItems);
            return;
        }

        $("#checkoutBtn").disabled = false;

        cart.forEach(item => {
            const product = PRODUCTS.find(p => p.id === item.id);
            if (!product)
                return;
            const row = document.createElement("div");
            row.className = "cart-item";
            row.innerHTML = `
                    <div class="cart-item-img"><img src="${product.image}" alt="${product.name}" onerror="this.style.display='none'"></div>
                    <div class="cart-item-info">
                      <h4>${product.name}</h4>
                      <div class="cart-item-price">${formatPrice(priceOf(product))}</div>
                    </div>
                    <div class="cart-item-qty">
                      <button type="button" data-cart-action="decrease" data-id="${item.id}" aria-label="Kamaytirish">−</button>
                      <span>${item.quantity}</span>
                      <button type="button" data-cart-action="increase" data-id="${item.id}" aria-label="Ko'paytirish">+</button>
                    </div>
                    <button type="button" class="cart-item-remove" data-cart-action="remove" data-id="${item.id}" aria-label="${product.name} ni o'chirish">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </button>`;
            cartItems.appendChild(row);
        });
        translateDOM(cartItems);
    }

    const mobCartBtn = $("#mobCartBtn");
    if (mobCartBtn) mobCartBtn.addEventListener("click", () => $("#cartBtn").click());
    cartItems.addEventListener("click", e => {
        if (e.target.closest("#emptyGoCatalog")) {
            $("#cartPanel").classList.remove("open");
            document.querySelector("#cartOverlay").classList.remove("open");
            document.body.style.overflow = "";
            document.querySelector("#promo").scrollIntoView({ behavior: "smooth" });
            return;
        }
        const btn = e.target.closest("[data-cart-action]");
        if (!btn)
            return;
        const id = Number(btn.dataset.id);
        const action = btn.dataset.cartAction;
        if (action === "remove")
            removeFromCart(id);
        if (action === "increase")
            updateCartQuantity(id, 1);
        if (action === "decrease")
            updateCartQuantity(id, -1);
    });

    /* 10. BUYURTMA (saytdan) */
    const orderModal = $("#orderModal");
    const orderFormView = $("#orderFormView");
    const orderDoneView = $("#orderDoneView");
    const ofName = $("#ofName");
    const ofPhone = $("#ofPhone");
    const ofAddr = $("#ofAddr");
    const ofNote = $("#ofNote");
    const ofPickMap = $("#ofPickMap");
    const ofAddrWrap = $("#ofAddrWrap");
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
            const p = PRODUCTS.find(x => x.id === i.id);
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
                const p = PRODUCTS.find(x => x.id === i.id);
                return p ? `<div class="of-line"><span>${p.name} × ${i.quantity}</span><b>${formatPrice(priceOf(p) * i.quantity)}</b></div>` : "";
            }).join("") +
                `<div class="of-line"><span>Mahsulotlar</span><b>${formatPrice(sub)}</b></div>` +
                (fee > 0 ? `<div class="of-line"><span>Yetkazib berish</span><b>${formatPrice(fee)}</b></div>` : "");
        }
        if (ofTotal)
            ofTotal.textContent = formatPrice(sub + fee);
    }
    const KULCHA_IS_AUTH = @json(auth()->check());
    const KULCHA_REGISTER_URL = @json(route('register'));
    function redirectToRegisterForCheckout() {
        toast("Buyurtma berish uchun avval ro‘yxatdan o‘ting");
        const ret = encodeURIComponent(window.location.pathname || '/');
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
            toast(((I18N[currentLang] && I18N[currentLang]["Minimal buyurtma:"]) || "Minimal buyurtma:") + " " + formatPrice(PROMO.minOrder));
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

    /* ===== XARITADAN JOY TANLASH (Leaflet + OpenStreetMap) ===== */
    const KMAP = {
        center: [40.14001, 67.83093],   // Jizzax
        zoom: 15,
        map: null, marker: null,
        preview: null, previewMarker: null,
        lat: null, lng: null, addr: "",
        reqId: 0
    };
    const kmapModal = $("#kmapModal");
    const kmapConfirmBtn = $("#kmapConfirm");
    const kmapAddrEl = $("#kmapAddr");
    const kmapResults = $("#kmapResults");
    const kmapSearchInput = $("#kmapSearchInput");
    const kmapSearchBtn = $("#kmapSearchBtn");
    const kmapGps = $("#kmapGps");
    const kmapTiles = "https://tile.openstreetmap.org/{z}/{x}/{y}.png";
    const kmapAttr = "&copy; OpenStreetMap";
    let leafletLoadPromise = null;

    // Xarita kutubxonasini bosh sahifa yuklanishini sekinlashtirmaslik uchun talab bo'lganda yuklaymiz.
    function loadLeaflet() {
        if (window.L) return Promise.resolve();
        if (leafletLoadPromise) return leafletLoadPromise;

        leafletLoadPromise = new Promise((resolve, reject) => {
            if (!document.getElementById("leaflet-css")) {
                const css = document.createElement("link");
                css.id = "leaflet-css";
                css.rel = "stylesheet";
                css.href = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css";
                document.head.appendChild(css);
            }

            const script = document.createElement("script");
            script.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
            script.async = true;
            script.onload = () => resolve();
            script.onerror = () => {
                leafletLoadPromise = null;
                script.remove();
                reject(new Error("Leaflet yuklanmadi"));
            };
            document.head.appendChild(script);
        });

        return leafletLoadPromise;
    }

    function kmapPinIcon() {
        return L.divIcon({
            className: "kmap-pin",
            html: '<svg width="34" height="44" viewBox="0 0 34 44" aria-hidden="true"><path d="M17 43C17 43 32 27.5 32 16.5 32 8 25.3 1.5 17 1.5S2 8 2 16.5C2 27.5 17 43 17 43Z" fill="#8E1B12" stroke="#fff" stroke-width="2.5"/><circle cx="17" cy="16.5" r="6" fill="#F5A31A"/></svg>',
            iconSize: [34, 44],
            iconAnchor: [17, 43]
        });
    }

    function kmapShortAddress(d) {
        const a = (d && d.address) || {};
        const parts = [
            a.city || a.town || a.village || a.county || "",
            a.suburb || a.neighbourhood || a.quarter || "",
            a.road || a.pedestrian || a.footway || "",
            a.house_number || ""
        ].filter(Boolean);
        const uniq = parts.filter((x, i) => parts.indexOf(x) === i);
        if (uniq.length) return uniq.join(", ");
        return ((d && d.display_name) || "").split(",").slice(0, 3).join(",").trim();
    }

    function kmapEnsureCenterPin() {
        const wrap = $("#kmapMap");
        if (!wrap || wrap.querySelector(".kmap-center-pin")) return;
        const dot = document.createElement("div");
        dot.className = "kmap-center-dot";
        const pin = document.createElement("div");
        pin.className = "kmap-center-pin";
        pin.innerHTML = '<svg width="36" height="44" viewBox="0 0 36 44" fill="none"><path d="M18 2C9.7 2 3 8.7 3 17c0 11.2 15 25 15 25s15-13.8 15-25C33 8.7 26.3 2 18 2Z" fill="#8E1B12" stroke="#FFF9F0" stroke-width="2.5"/><circle cx="18" cy="17" r="5.5" fill="#F5A31A"/></svg>';
        wrap.appendChild(dot);
        wrap.appendChild(pin);
    }
    let kmapMoveDebounce = null;
    async function kmapOpen() {
        try {
            await loadLeaflet();
        } catch (error) {
            toast("Xarita yuklanmadi. Internetni tekshirib, qayta urinib ko'ring.");
            return;
        }
        kmapModal.classList.add("open");
        kmapModal.setAttribute("aria-hidden", "false");
        kmapEnsureCenterPin();
        const centerPin = $("#kmapMap .kmap-center-pin");
        if (!KMAP.map) {
            KMAP.map = L.map("kmapMap").setView(KMAP.center, KMAP.zoom);
            L.tileLayer(kmapTiles, { maxZoom: 19, attribution: kmapAttr }).addTo(KMAP.map);
            KMAP.map.on("click", e => KMAP.map.panTo(e.latlng));
            KMAP.map.on("movestart", () => { if (centerPin) centerPin.classList.add("moving"); });
            KMAP.map.on("moveend", () => {
                if (centerPin) centerPin.classList.remove("moving");
                const c = KMAP.map.getCenter();
                KMAP.lat = c.lat;
                KMAP.lng = c.lng;
                kmapConfirmBtn.disabled = false;
                clearTimeout(kmapMoveDebounce);
                kmapMoveDebounce = setTimeout(() => kmapReverse(c.lat, c.lng), 350);
            });
        }
        setTimeout(() => {
            KMAP.map.invalidateSize();
            if (KMAP.marker) { KMAP.map.removeLayer(KMAP.marker); KMAP.marker = null; }
            if (orderLatitude !== null && orderLongitude !== null) {
                KMAP.map.setView([orderLatitude, orderLongitude], 17, { animate: false });
                KMAP.lat = orderLatitude;
                KMAP.lng = orderLongitude;
                KMAP.addr = ofAddr.value.trim();
                kmapAddrEl.textContent = KMAP.addr || "Tanlangan joy";
                kmapConfirmBtn.disabled = false;
            } else {
                const c = KMAP.map.getCenter();
                KMAP.lat = c.lat;
                KMAP.lng = c.lng;
                kmapConfirmBtn.disabled = false;
                kmapAddrEl.textContent = "Xaritani suring — pin markazda turadi.";
            }
        }, 60);
    }

    function kmapClose() {
        kmapModal.classList.remove("open");
        kmapModal.setAttribute("aria-hidden", "true");
        kmapResults.hidden = true;
    }

    function kmapSetPoint(lat, lng, reverse) {
        KMAP.lat = lat;
        KMAP.lng = lng;
        if (KMAP.map) KMAP.map.setView([lat, lng], Math.max(KMAP.map.getZoom(), 16));
        kmapConfirmBtn.disabled = false;
        if (reverse) kmapReverse(lat, lng);
    }

    async function kmapReverse(lat, lng) {
        const id = ++KMAP.reqId;
        KMAP.addr = "";
        kmapAddrEl.textContent = "Manzil aniqlanmoqda...";
        kmapConfirmBtn.disabled = true;
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&zoom=18&accept-language=uz&lat=${lat}&lon=${lng}`, {
                headers: { "Accept": "application/json" }
            });
            if (!res.ok) throw new Error("reverse " + res.status);
            const data = await res.json();
            if (id !== KMAP.reqId) return;
            KMAP.addr = kmapShortAddress(data);
        } catch (err) {
            if (id !== KMAP.reqId) return;
            KMAP.addr = "";
        }
        kmapAddrEl.textContent = KMAP.addr || `Tanlangan nuqta: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        kmapConfirmBtn.disabled = false;
    }

    async function kmapSearch() {
        const q = kmapSearchInput.value.trim();
        if (q.length < 3) {
            toast("Kamida 3 ta harf kiriting");
            return;
        }
        kmapSearchBtn.disabled = true;
        kmapResults.hidden = false;
        kmapResults.replaceChildren(Object.assign(document.createElement("div"), { className: "kmap-empty", textContent: "Qidirilmoqda..." }));
        try {
            const url = "https://nominatim.openstreetmap.org/search?format=jsonv2&limit=6&addressdetails=1&accept-language=uz&countrycodes=uz&viewbox=67.60,40.30,68.10,39.95&q=" + encodeURIComponent(q);
            const res = await fetch(url, { headers: { "Accept": "application/json" } });
            if (!res.ok) throw new Error("search " + res.status);
            const list = await res.json();
            kmapResults.replaceChildren();
            if (!list.length) {
                kmapResults.appendChild(Object.assign(document.createElement("div"), { className: "kmap-empty", textContent: "Hech narsa topilmadi. Boshqacha yozib ko'ring yoki xaritadan bosing." }));
            }
            list.forEach(r => {
                const lat = Number(r.lat), lng = Number(r.lon);
                if (!isFinite(lat) || !isFinite(lng)) return;
                const label = [r.name, kmapShortAddress(r)].filter(Boolean).filter((x, i, arr) => arr.indexOf(x) === i).join(", ") || r.display_name || "";
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "kmap-result";
                btn.textContent = r.display_name || label;
                btn.addEventListener("click", () => {
                    KMAP.map.setView([lat, lng], 17);
                    kmapSetPoint(lat, lng, false);
                    KMAP.addr = label;
                    kmapAddrEl.textContent = label || `Tanlangan nuqta: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    kmapResults.hidden = true;
                });
                kmapResults.appendChild(btn);
            });
        } catch (err) {
            kmapResults.replaceChildren(Object.assign(document.createElement("div"), { className: "kmap-empty", textContent: "Qidirib bo'lmadi. Internetni tekshiring yoki xaritadan bosing." }));
        } finally {
            kmapSearchBtn.disabled = false;
        }
    }

    function kmapLocate() {
        if (!navigator.geolocation) {
            toast("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi");
            return;
        }
        kmapGps.disabled = true;
        navigator.geolocation.getCurrentPosition(pos => {
            const lat = pos.coords.latitude, lng = pos.coords.longitude;
            KMAP.map.setView([lat, lng], 17);
            kmapSetPoint(lat, lng, true);
            kmapGps.disabled = false;
        }, err => {
            let msg = "Joylashuvni aniqlab bo'lmadi. Xaritadan o'zingiz belgilang.";
            if (err.code === 1) msg = "Joylashuvga ruxsat berilmadi. Xaritadan o'zingiz belgilang.";
            toast(msg);
            kmapGps.disabled = false;
        }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    }

    function kmapRenderPreview() {
        const box = $("#ofMapPreview");
        box.hidden = false;
        const pt = [orderLatitude, orderLongitude];
        if (!KMAP.preview) {
            KMAP.preview = L.map(box, {
                zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false,
                boxZoom: false, keyboard: false, touchZoom: false
            }).setView(pt, 16);
            L.tileLayer(kmapTiles, { maxZoom: 19, attribution: kmapAttr }).addTo(KMAP.preview);
            KMAP.previewMarker = L.marker(pt, { icon: kmapPinIcon(), interactive: false }).addTo(KMAP.preview);
            box.addEventListener("click", kmapOpen);
        } else {
            KMAP.preview.setView(pt, 16);
            KMAP.previewMarker.setLatLng(pt);
        }
        setTimeout(() => KMAP.preview.invalidateSize(), 60);
    }

    function kmapConfirm() {
        if (KMAP.lat === null || KMAP.lng === null) return;
        orderLatitude = Number(KMAP.lat.toFixed(7));
        orderLongitude = Number(KMAP.lng.toFixed(7));
        ofAddr.value = KMAP.addr || `${orderLatitude}, ${orderLongitude}`;
        ofLocationStatus.textContent = "Joy belgilandi. Kerak bo'lsa, manzilga uy/xonadon raqamini qo'shing.";
        ofMapLink.href = `https://www.google.com/maps?q=${orderLatitude},${orderLongitude}`;
        ofMapLink.hidden = false;
        ofPickMap.textContent = "✓ Joy belgilandi (o'zgartirish)";
        ofPickMap.classList.add("is-set");
        ofAddrWrap.classList.remove("of-invalid");
        kmapRenderPreview();
        kmapClose();
    }

    const ofGetLocation = $("#ofGetLocation");
    if (ofGetLocation) ofGetLocation.addEventListener("click", () => {
        if (!navigator.geolocation) { toast("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi"); return; }
        ofGetLocation.disabled = true;
        ofGetLocation.textContent = "Joylashuv aniqlanmoqda...";
        navigator.geolocation.getCurrentPosition(async pos => {
            orderLatitude = Number(pos.coords.latitude.toFixed(7));
            orderLongitude = Number(pos.coords.longitude.toFixed(7));
            KMAP.lat = orderLatitude; KMAP.lng = orderLongitude;
            ofMapLink.href = `https://www.google.com/maps?q=${orderLatitude},${orderLongitude}`;
            ofMapLink.hidden = false;
            ofAddrWrap.classList.remove("of-invalid");
            ofGetLocation.disabled = false;
            ofGetLocation.textContent = "✓ Joylashuv aniqlandi (qayta aniqlash)";
            ofGetLocation.classList.add("is-set");
            ofLocationStatus.textContent = "Joylashuv aniqlandi. Manzil aniqlanmoqda...";
            kmapRenderPreview();
            try {
                const r = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${orderLatitude}&lon=${orderLongitude}&accept-language=uz,ru,en`);
                const d = await r.json();
                const txt = kmapShortAddress(d) || `${orderLatitude}, ${orderLongitude}`;
                KMAP.addr = txt;
                ofAddr.value = txt;
                ofLocationStatus.textContent = "Manzil aniqlandi. Kerak bo'lsa uy/xonadon raqamini qo'shing.";
            } catch (e) {
                ofAddr.value = `${orderLatitude}, ${orderLongitude}`;
                ofLocationStatus.textContent = "Joylashuv saqlandi. Manzilni qo'lda to'ldirishingiz mumkin.";
            }
        }, err => {
            ofGetLocation.disabled = false;
            ofGetLocation.textContent = "Turgan joyimni aniqlash";
            toast(err.code === 1 ? "Joylashuvga ruxsat berilmadi" : "Joylashuvni aniqlab bo'lmadi");
        }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    });
    ofPickMap.addEventListener("click", kmapOpen);
    $("#kmapClose").addEventListener("click", kmapClose);
    $("#kmapCancel").addEventListener("click", kmapClose);
    kmapConfirmBtn.addEventListener("click", kmapConfirm);
    kmapSearchBtn.addEventListener("click", kmapSearch);
    kmapGps.addEventListener("click", kmapLocate);
    kmapSearchInput.addEventListener("keydown", e => {
        if (e.key === "Enter") {
            e.preventDefault();
            kmapSearch();
        }
    });
    kmapModal.addEventListener("click", e => {
        if (e.target === kmapModal) kmapClose();
    });
    document.addEventListener("keydown", e => {
        if (e.key === "Escape" && kmapModal.classList.contains("open")) kmapClose();
    });

    /* ===== Yetkazib berish turi / to'lov ===== */
    const ofPayNote = $("#ofPayNote");
    $$("[data-delivery]").forEach(btn => btn.addEventListener("click", () => {
        deliveryMode = btn.dataset.delivery;
        $$("[data-delivery]").forEach(b => b.classList.toggle("active", b === btn));
        ofAddrWrap.hidden = deliveryMode === "pickup";
        if (ofPayNote) {
            ofPayNote.textContent = deliveryMode === "pickup"
                ? "Buyurtmani olib ketganingizda to'lov qilasiz. Oldindan to'lash shart emas."
                : "Buyurtma yetkazib berilganda to'lov qilasiz. Oldindan to'lash shart emas.";
        }
        if (deliveryMode === "delivery" && KMAP.preview) setTimeout(() => KMAP.preview.invalidateSize(), 60);
        renderOrderSummary();
    }));

    /* ===== Majburiy maydonlar: bo'sh qolsa "Mana shu joyni to'ldirmadingiz" ===== */
    const ofBoxOf = el => el.closest(".of-location-wrap") || el.closest(".of-field");
    [ofName, ofPhone].forEach(el => el.addEventListener("input", () => ofBoxOf(el).classList.remove("of-invalid")));
    ofAddr.addEventListener("input", () => {
        if (orderLatitude !== null && ofAddr.value.trim().length >= 4) ofAddrWrap.classList.remove("of-invalid");
    });

    $("#ofSubmit").addEventListener("click", async () => {
        if ($("#ofSubmit").disabled) return;
        const name = ofName.value.trim();
        const phone = ofPhone.value.trim();
        const addr = ofAddr.value.trim();

        // Hamma majburiy joylar tekshiriladi (izoh majburiy emas)
        $$("#orderFormView .of-invalid").forEach(b => b.classList.remove("of-invalid"));
        const missing = [];
        if (name.length < 2) missing.push(ofName.closest(".of-field"));
        if (phone.replace(/\D/g, "").length < 9) missing.push(ofPhone.closest(".of-field"));
        if (deliveryMode === "delivery" && (orderLatitude === null || orderLongitude === null || addr.length < 4)) missing.push(ofAddrWrap);

        if (missing.length) {
            missing.forEach(b => b.classList.add("of-invalid"));
            const first = missing[0];
            first.scrollIntoView({ behavior: "smooth", block: "center" });
            const target = first === ofAddrWrap ? (orderLatitude === null ? ofPickMap : ofAddr) : first.querySelector("input");
            if (target) target.focus({ preventScroll: true });
            toast("Mana shu joyni to'ldirmadingiz");
            return;
        }
        if (!cart.length) {
            toast("Savatingiz bo'sh");
            return;
        }

        const items = cart.map(i => {
            const p = PRODUCTS.find(x => x.id === i.id);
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
            toast(((I18N[currentLang] && I18N[currentLang]["Minimal buyurtma:"]) || "Minimal buyurtma:") + " " + formatPrice(PROMO.minOrder));
            return;
        }

        const button = $("#ofSubmit");
        const oldButtonText = button.textContent;
        button.disabled = true;
        button.textContent = "Yuborilmoqda...";

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]');
            if (!csrf) throw new Error("CSRF token topilmadi. Sahifani yangilang.");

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
                    `<div class="dl"><span>${item.name} × ${item.quantity}</span><b>${formatPrice(item.price * item.quantity)}</b></div>`
                ).join("") +
                (delivery > 0 ? `<div class="dl"><span>Yetkazish</span><b>${formatPrice(delivery)}</b></div>` : "") +
                `<div class="dl"><span>To'lov</span><b>Borganda to'lanadi</b></div>` +
                `<div class="dl" style="border-top:1px dashed var(--border);padding-top:6px"><span>Jami</span><b>${formatPrice(total)}</b></div>`;
            }

            orderFormView.hidden = true;
            orderDoneView.hidden = false;

            cart = [];
            saveCart();
            renderCart();
            $("#cartPanel").classList.remove("open");
            $("#cartOverlay").classList.remove("open");
            document.body.style.overflow = "hidden";

        } catch (error) {
            toast(error.message || "Internet yoki server bilan bog'liq xatolik");
        } finally {
            button.disabled = false;
            button.textContent = oldButtonText;
        }
    });

    /* 11. LIGHTBOX */
    const galleryItems = $$(".gallery-item");
    const galleryImages = galleryItems.map(i => $("img", i));
    const lightbox = $("#lightbox");
    const lightboxImage = $("#lightboxImage");
    let galleryIndex = 0;

    function showGalleryImage(i) {
        if (!galleryImages.length) return;
        galleryIndex = (i + galleryImages.length) % galleryImages.length;
        lightboxImage.style.opacity = "1";
        lightbox.style.background = "";
        lightboxImage.src = galleryImages[galleryIndex].src;
        lightboxImage.alt = galleryImages[galleryIndex].alt;
    }
    function openLightbox(i) {
        showGalleryImage(i);
        lightbox.classList.add("open");
        document.body.style.overflow = "hidden";
        $("#lightboxClose").focus();
    }
    function closeLightbox() {
        lightbox.classList.remove("open");
        document.body.style.overflow = "";
    }
    galleryItems.forEach((item, i) => item.addEventListener("click", () => openLightbox(i)));
    $("#lightboxClose").addEventListener("click", closeLightbox);
    $("#lightboxPrev").addEventListener("click", () => showGalleryImage(galleryIndex - 1));
    $("#lightboxNext").addEventListener("click", () => showGalleryImage(galleryIndex + 1));
    lightbox.addEventListener("click", e => {
        if (e.target === lightbox)
            closeLightbox();
    });
    document.addEventListener("keydown", e => {
        if (!lightbox.classList.contains("open"))
            return;
        if (e.key === "Escape")
            closeLightbox();
        if (e.key === "ArrowLeft")
            showGalleryImage(galleryIndex - 1);
        if (e.key === "ArrowRight")
            showGalleryImage(galleryIndex + 1);
    });

    /* 12. REVEAL: pastga tushganda silliq chiqish animatsiyasi */
    document.documentElement.classList.add("js-reveal-ready");
    const revealIO = ("IntersectionObserver" in window)
        ? new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06, rootMargin: "0px 0px -8% 0px" })
        : null;
    function observeReveal(el) {
        if (!el) return;
        if (!revealIO) {
            el.classList.add("visible");
            return;
        }
        revealIO.observe(el);
    }
    $$(".reveal").forEach(observeReveal);
    const revealFallback = () => {
        const vh = window.innerHeight || document.documentElement.clientHeight || 800;
        $$(".reveal:not(.visible)").forEach(el => {
            const r = el.getBoundingClientRect();
            if (r.width === 0 && r.height === 0) return;
            if (r.top < vh * 0.92 && r.bottom > 40) el.classList.add("visible");
        });
    };
    requestAnimationFrame(revealFallback);
    window.addEventListener("load", revealFallback, { passive: true });
    window.addEventListener("pageshow", revealFallback, { passive: true });

    /* 15. BIZNI TOPING — filiallar (Yandex xarita) */
    const SITE_WORK_OPEN = @json($siteSettings['work_open'] ?? '08:00');
    const SITE_WORK_CLOSE = @json($siteSettings['work_close'] ?? '00:00');
    const toWorkMins = (t, isClose) => {
        const parts = String(t || '00:00').split(':').map(Number);
        const mins = (parts[0] || 0) * 60 + (parts[1] || 0);
        return (isClose && mins === 0) ? 1440 : mins;
    };
    const FILIALS = [
    {
        label: "O'ratepalik",
        hours: [SITE_WORK_OPEN, SITE_WORK_CLOSE],
        openM: toWorkMins(SITE_WORK_OPEN, false),
        closeM: toWorkMins(SITE_WORK_CLOSE, true),
        addr: "O'ratepalik, Jizzax shahri",
        map: "https://static-maps.yandex.ru/1.x/?ll=67.83092897956834,40.14000975194962&z=17&l=map&size=650,450&lang=uz_UZ",
        embed: "https://yandex.com/map-widget/v1/?ll=67.830929%2C40.140010&z=17&l=map",
        open: "https://yandex.com/maps/?pt=67.830929,40.140010&z=17&l=map",
        dir: "https://yandex.com/maps/?rtext=~40.14000975194962%2C67.83092897956834&rtt=auto&z=17"
    },
    {
        label: "Orom bozor",
        hours: ["07:00", "19:00"],
        openM: 420,
        closeM: 1140,
        addr: "Mustaqillik ko'chasi, Orom bozor",
        map: "https://static-maps.yandex.ru/1.x/?ll=67.830416,40.157492&z=17&l=map&size=650,450&lang=uz_UZ",
        embed: "https://yandex.com/map-widget/v1/?ll=67.830416%2C40.157492&z=17&l=map",
        open: "https://yandex.com/maps/?pt=67.830416,40.157492&z=17&l=map",
        dir: "https://yandex.com/maps/?rtext=~40.15749184982556%2C67.83041629399652&rtt=auto&z=17"
    }
    ];

    let refreshOpenStatus = () => {};
    let activeFilial = 0;
    let applyFilial = () => {};
    (function initFilials() {
        const tabs = $$(".findus-tab");
        const mapFrame = $("#findusMapFrame");
        const addrEl = $("#findusAddr");
        const dirEl = $("#findusDir");
        if (!tabs.length || !mapFrame)
            return;

        const COORDS = [
            [40.14000975194962, 67.83092897956834],
            [40.15749184982556, 67.83041629399652]
        ];
        let fMap = null;
        let fMarker = null;

        function loadFindusLeaflet(cb) {
            if (window.L && window.L.map) return cb(window.L);
            if (!document.querySelector('link[data-kulcha-leaflet]')) {
                const link = document.createElement("link");
                link.rel = "stylesheet";
                link.href = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css";
                link.dataset.kulchaLeaflet = "1";
                document.head.appendChild(link);
            }
            const existing = document.querySelector('script[data-kulcha-leaflet]');
            if (existing) {
                existing.addEventListener("load", () => cb(window.L), { once: true });
                return;
            }
            const s = document.createElement("script");
            s.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
            s.dataset.kulchaLeaflet = "1";
            s.onload = () => cb(window.L);
            document.head.appendChild(s);
        }

        function updateFindusMap(index) {
            const pt = COORDS[index] || COORDS[0];
            loadFindusLeaflet(L => {
                if (!L) return;
                if (!fMap) {
                    fMap = L.map(mapFrame, {
                        crs: L.CRS.EPSG3395,
                        center: pt,
                        zoom: 17,
                        zoomControl: true,
                        scrollWheelZoom: false
                    });
                    const yTile = "https://core-renderer-tiles.maps." + "yandex." + "net/tiles?l=map&x={x}&y={y}&z={z}&scale=2&lang=uz_UZ";
                    L.tileLayer(yTile, {
                        maxZoom: 19,
                        attribution: "© Yandex"
                    }).addTo(fMap);
                    const pinIcon = L.divIcon({
                        className: "findus-leaflet-pin",
                        html: `<div class="findus-pin" aria-hidden="true"><span class="findus-pin-inner"><img src="${LOGO_SRC}" alt="Kulcha"></span><span class="findus-pin-stem"></span><span class="findus-pin-dot"></span></div>`,
                        iconSize: [64, 88],
                        iconAnchor: [32, 82]
                    });
                    fMarker = L.marker(pt, { icon: pinIcon, interactive: false }).addTo(fMap);
                    const cardLogo = $(".findus-map-logo");
                    const cardLogoImg = cardLogo && cardLogo.querySelector("img");
                    if (cardLogo) { cardLogo.style.animation = "none"; void cardLogo.offsetWidth; cardLogo.style.animation = ""; }
                    if (cardLogoImg) { cardLogoImg.style.animation = "none"; void cardLogoImg.offsetWidth; cardLogoImg.offsetWidth; cardLogoImg.style.animation = ""; }
                } else {
                    fMap.setView(pt, 17, { animate: true });
                    if (fMarker) fMarker.setLatLng(pt);
                }
            });
        }

        function setFilial(index, loadMap = true) {
            const f = FILIALS[index];
            if (!f)
                return;
            activeFilial = index;
            tabs.forEach((tab, i) => {
                const on = i === index;
                tab.classList.toggle("active", on);
                tab.setAttribute("aria-selected", on ? "true" : "false");
            });
            if (loadMap) updateFindusMap(index);
            addrEl.textContent = tr(f.addr);
            const hoursEl = $("#findusHours");
            if (hoursEl)
                hoursEl.textContent = hoursText(f);
            refreshOpenStatus();
            dirEl.href = f.dir;
        }

        applyFilial = () => setFilial(activeFilial, !!fMap);
        tabs.forEach((tab, i) => tab.addEventListener("click", () => setFilial(i, true)));
        setFilial(0, false);
        const mapBox = $("#findusMap");
        if (mapBox && "IntersectionObserver" in window) {
            const mapObs = new IntersectionObserver(entries => {
                if (entries.some(e => e.isIntersecting)) {
                    mapObs.disconnect();
                    updateFindusMap(activeFilial);
                }
            }, { rootMargin: "300px" });
            mapObs.observe(mapBox);
        } else {
            updateFindusMap(0);
        }
    })();

    /* 15. BIZNI TOPING — ish vaqti holati (10:00–22:00, Toshkent vaqti) */
    (function initOpenStatus() {
        const badge = $("#findusStatus");
        const section = $("#contact");
        if (!badge || !section)
            return;
        refreshOpenStatus = () => {
            const now = new Date();
            const minutes = (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
            const f = FILIALS[activeFilial] || FILIALS[0];
            const isOpen = f.closeM > f.openM
                ? (minutes >= f.openM && minutes < f.closeM)
                : (minutes >= f.openM || minutes < f.closeM);
            badge.textContent = tr(isOpen ? "Hozir ochiq" : "Hozir yopiq");
            section.classList.toggle("is-closed", !isOpen);
        };
        refreshOpenStatus();
        setInterval(refreshOpenStatus, 60000);
    })();

    /* 16. TIL TANLASH */
    (function initLangSwitcher() {
        const wrap = $(".lang-wrap");
        const toggle = $("#langToggle");
        const menu = $("#langMenu");
        if (!wrap || !toggle || !menu)
            return;
        const items = $$(".lang-item", menu);
        const KEY = "kulcha-session-lang"; try { localStorage.removeItem("kulcha-lang"); } catch (e) {}

        const setLang = (code, save) => {
            currentLang = I18N[code] ? code : "uz";
            items.forEach(item => {
                const on = item.dataset.lang === currentLang;
                item.classList.toggle("active", on);
                if (on)
                    item.setAttribute("aria-current", "true");
                else
                    item.removeAttribute("aria-current");
            });
            document.documentElement.lang = currentLang;
            document.title = PAGE_TITLES[currentLang] || document.title;
            if (save)
                safeStorageSet(KEY, currentLang);

            try { translateDOM(document.body); } catch (e) { console.error(e); }
            try { if (typeof refreshOpenStatus === "function") refreshOpenStatus(); } catch (_) {}
            try { if (typeof applyFilial === "function") applyFilial(); } catch (_) {}
            try { if (typeof renderProducts === "function") renderProducts(typeof productSearch !== "undefined" && productSearch ? productSearch.value : ""); } catch (_) {}
            try { if (typeof renderCart === "function") renderCart(); } catch (_) {}
        };
        const openMenu = () => {
            menu.classList.add("open");
            toggle.setAttribute("aria-expanded", "true");
        };
        const closeMenu = () => {
            menu.classList.remove("open");
            toggle.setAttribute("aria-expanded", "false");
        };

        toggle.addEventListener("click", e => {
            e.stopPropagation();
            if (menu.classList.contains("open"))
                closeMenu();
            else
                openMenu();
        });
        items.forEach(item => item.addEventListener("click", () => {
            setLang(item.dataset.lang, true);
            closeMenu();
            toggle.focus();
        }));
        document.addEventListener("click", e => {
            if (!wrap.contains(e.target))
                closeMenu();
        });
        document.addEventListener("keydown", e => {
            if (e.key === "Escape")
                closeMenu();
        });

        const savedLang = safeStorageGet(KEY);
        setLang(savedLang === "ru" || savedLang === "en" ? savedLang : "uz", false);
    })();

    /* 13. FOOTER */
    $("#currentYear").textContent = new Date().getFullYear();
    $("#backTop").addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: reducedMotion ? "instant" : "smooth"
        });
    });

    /* 14. INIT */
    renderProducts();
    renderCart();
    
    /* 17. BUYURTMALAR (admin panel) */
    const ORDERS_KEY = "kulcha-orders";
    const STATUS_LABEL = { new: "Yangi", accepted: "Qabul qilindi", delivered: "Yetkazildi", canceled: "Bekor" };
    function getOrders() {
        try { return JSON.parse(localStorage.getItem(ORDERS_KEY) || "[]"); } catch (e) { return []; }
    }
    function saveOrders(list) {
        try { localStorage.setItem(ORDERS_KEY, JSON.stringify(list)); } catch (e) {}
    }
    async function renderAdmin() {
        const box = $("#adminOrders");
        if (!box) return;
        let orders = getOrders();
        let cloud = false;
        try {
            if (SYNC.on) { orders = await SYNC.list(); cloud = true; }
        } catch (e) { orders = getOrders(); }
        const badge = $("#adminCloud");
        if (badge) {
            badge.textContent = cloud ? "Bulut: ulangan" : (SYNC.on ? "Bulut: xato (lokal)" : "Lokal xotira");
            badge.className = "admin-cloud " + (cloud ? "on" : "");
        }
        if (!orders.length) {
            box.innerHTML = `<p class="admin-empty">Hozircha buyurtma yo'q.</p>`;
            return;
        }
        box.innerHTML = orders.map(o => `<article class="admin-order ${o.status}">
                <div class="ao-top"><b>#${o.code}</b><span>${new Date(o.date).toLocaleString("uz-UZ")}</span>
                  <span class="ao-status">${STATUS_LABEL[o.status] || o.status}</span></div>
                <div class="ao-body">
                  <div class="ao-customer"><b>${o.customer.name}</b><a href="tel:${o.customer.phone}">${o.customer.phone}</a>
                    <span>${o.customer.address}</span><span>${o.customer.pay === "card" ? "Karta orqali" : "Naqd"}</span>
                    ${o.customer.note ? `<span class="ao-note">${o.customer.note}</span>` : ""}</div>
                  <ul class="ao-items">${o.items.map(i => `<li>${i.name} × ${i.qty} — ${formatPrice(i.price * i.qty)}</li>`).join("")}</ul>
                </div>
                <div class="ao-foot"><span>Yetkazish: ${o.delivery ? formatPrice(o.delivery) : "Bepul"}</span><b>${formatPrice(o.total)}</b>
                  <div class="ao-actions">
                    <button type="button" data-ostatus="accepted" data-code="${o.code}">Qabul</button>
                    <button type="button" data-ostatus="delivered" data-code="${o.code}">Yetkazildi</button>
                    <button type="button" data-ostatus="canceled" data-code="${o.code}">Bekor</button>
                  </div>
                </div>
            </article>`).join("");
    }
    const adminOrdersEl = $("#adminOrders");
    if (adminOrdersEl) adminOrdersEl.addEventListener("click", e => {
        const b = e.target.closest("[data-ostatus]");
        if (!b) return;
        const code = b.dataset.code, st = b.dataset.ostatus;
        saveOrders(getOrders().map(o => o.code === code ? Object.assign({}, o, { status: st }) : o));
        if (SYNC.on) SYNC.setStatus(code, st).catch(() => {});
        renderAdmin();
    });
    const adminRefreshEl = $("#adminRefresh");
    if (adminRefreshEl) adminRefreshEl.addEventListener("click", renderAdmin);
    setInterval(() => {
        const sec = $("#admin");
        if (!sec || sec.hidden) return;
        if (SYNC.on) renderAdmin();
    }, 15000);
    let adminOpen = false;
    function openAdmin() {
        const sec = $("#admin");
        if (!sec) return;
        if (!adminOpen) {
            const pass = prompt("Admin paroli:");
            if (pass !== "kulcha2026") { toast("Parol xato"); return; }
            adminOpen = true;
        }
        sec.hidden = false;
        const mainEl = document.querySelector("main");
        if (mainEl) mainEl.style.display = "none";
        renderAdmin();
        window.scrollTo(0, 0);
    }
    if (location.hash === "#admin") openAdmin();
    window.addEventListener("hashchange", () => { if (location.hash === "#admin") openAdmin(); });

    /* PUSH: OneSignal (App ID qo'yilganda avtomatik ishga tushadi) */
    (function initPush() {
        if (!PUSH.oneSignalAppId) return;
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        const s = document.createElement("script");
        s.src = "https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js";
        s.defer = true;
        document.head.appendChild(s);
        OneSignalDeferred.push(async function (OneSignal) {
            try {
                await OneSignal.init({ appId: PUSH.oneSignalAppId, allowLocalhost: true });
                OneSignal.Slidedown.promptPush();
            } catch (e) {}
        });
    })();

    /* PWA: service worker */


    /* 18. MOBIL PASTKI MENYU */
    (function initMobNav(){
        const nav = $("#mobNav");
        if (!nav) return;
        const links = $$("a", nav);
        const targets = links.map(a => {
            const href = a.getAttribute("href") || "";
            return href.startsWith("#") && href.length > 1 ? document.querySelector(href) : null;
        }).filter(Boolean);
        links.forEach(a => a.addEventListener("click", () => {
            links.forEach(x => x.classList.toggle("active", x === a));
        }));
        if (!("IntersectionObserver" in window) || !targets.length) return;
        const obs = new IntersectionObserver(entries => {
            if (document.body.classList.contains("app-mode")) return;
            entries.forEach(e => {
                if (!e.isIntersecting) return;
                const id = "#" + e.target.id;
                links.forEach(x => x.classList.toggle("active", x.getAttribute("href") === id));
            });
        }, { rootMargin: "-45% 0px -45% 0px" });
        targets.forEach(t => obs.observe(t));
    })();

    /* 19. MOBIL SAHIFALAR (Asosiy / Katalog / Aksiyalar / Aloqa) */
    (function initPages(){
        const nav = $("#mobNav");
        const MAP = {
            home: ["home", "kulchaShowcase", "kulchaStrip", "promo", "gallery", "about", "atmosphere", "contact"],
            catalog: ["promo"],
            promo: ["promo"],
            contact: ["contact"],
            profile: ["profile"],
            orders: ["orders"]
        };
        const sections = $$("main > section");
        const links = nav ? $$("a", nav) : [];

        function isMobile(){ return window.innerWidth <= 900; }

        function show(page, doScroll){
            if (!MAP[page]) page = "home";
            document.body.classList.toggle("app-mode", isMobile());
            if (!isMobile()) {
                sections.forEach(sec => sec.classList.remove("app-hidden"));
                const f2 = document.querySelector(".footer");
                if (f2) f2.classList.remove("app-hidden");
                document.body.classList.remove("solid-header");
                return;
            }
            const keep = MAP[page];
            sections.forEach(sec => {
                sec.classList.toggle("app-hidden", !keep.includes(sec.id));
            });
            if (page === "orders" && window.renderOrdersPage) window.renderOrdersPage();
            const footer = document.querySelector(".footer");
            if (footer) footer.classList.toggle("app-hidden", !(page === "contact" || page === "home"));
            document.body.classList.toggle("solid-header", page !== "home");
            document.body.classList.toggle("profile-page-open", isMobile() && (page === "profile" || page === "orders"));
            if (doScroll) {
                const html = document.documentElement;
                const main = document.querySelector("main");
                const prev = html.style.scrollBehavior;
                if (main) main.style.visibility = "hidden";
                html.style.scrollBehavior = "auto";
                window.scrollTo(0, 0);
                html.style.scrollBehavior = prev;
                requestAnimationFrame(() => {
                    window.scrollTo(0, 0);
                    if (main) main.style.visibility = "";
                });
            }
        }

        document.addEventListener("click", e => {
            const a = e.target.closest('a[href^="#"]');
            if (!a || !isMobile()) return;
            const page = a.getAttribute("href").slice(1);
            if (page === "gallery" || page === "about") {
                e.preventDefault();
                links.forEach(x => x.classList.toggle("active", x.getAttribute("href") === "#home"));
                show("home", false);
                const target = document.getElementById(page);
                if (target) setTimeout(() => target.scrollIntoView({ behavior: "smooth", block: "start" }), 40);
                if (history.replaceState) history.replaceState(null, "", "#" + page);
                return;
            }
            if (!MAP[page]) return;
            e.preventDefault();
            links.forEach(x => x.classList.toggle("active", page === "orders" ? x.getAttribute("href") === "#profile" : x.getAttribute("href") === "#" + page));
            show(page, true);
            if (history.replaceState) history.replaceState(null, "", "#" + page);
        });

        links.forEach(a => {
            const href = a.getAttribute("href") || "";
            if (!href.startsWith("#")) return;
            const page = href.slice(1);
            a.addEventListener("click", e => {
                if (!isMobile()) return;
                e.preventDefault();
                links.forEach(x => x.classList.toggle("active", x === a));
                show(page, true);
                if (history.replaceState) history.replaceState(null, "", "#" + page);
            });
        });

        let lastW = window.innerWidth;
        window.addEventListener("resize", () => {
            if (window.innerWidth === lastW) return;
            lastW = window.innerWidth;
            const active = links.find(x => x.classList.contains("active"));
            show((active && (active.getAttribute("href") || "").replace("#", "")) || "home", false);
        });

        const initHash = (location.hash || "").replace("#", "");
        const startPage = MAP[initHash] ? initHash : "home";
        if (isMobile()) {
            links.forEach(x => x.classList.toggle("active", startPage === "orders" ? x.getAttribute("href") === "#profile" : x.getAttribute("href") === "#" + startPage));
            show(startPage, false);
            if (initHash === "gallery" || initHash === "about") {
                const target = document.getElementById(initHash);
                if (target) setTimeout(() => target.scrollIntoView({ behavior: "smooth", block: "start" }), 80);
            }
        }
    })();

    /* 20. PROFIL / BUYURTMALAR */
    (function initProfile(){
        const list = $("#ordersList");
        if (!list) return;
        let tab = "active";
        const STATUS = { new: "Yangi", accepted: "Qabul qilindi", delivered: "Yetkazildi", canceled: "Bekor qilindi" };

        function renderOrders(){
            const all = getOrders();
            const shown = all.filter(o => tab === "active" ? !["delivered","canceled"].includes(o.status) : ["delivered","canceled"].includes(o.status));
            if (!shown.length) {
                list.innerHTML = `<div class="ord-empty"><div class="big"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h18l-2 13H5zM8 8l4-6 4 6"/></svg></div><b>${tab === "active" ? "Sizda hozircha faol buyurtmalar yo'q." : "Yakunlangan buyurtmalar yo'q."}</b>
                    <span>Katalogdan tanlab buyurtma bering — yangi pishirilgan mahsulotlar sizni kutmoqda.</span></div>`;
                return;
            }
            list.innerHTML = shown.map(o => `<div class="ord-card">
                <div class="ord-top"><b>#${o.code}</b><span>${STATUS[o.status] || o.status}</span></div>
                <div class="ord-items">${o.items.map(i => i.name + " × " + i.qty).join(", ")}</div>
                <div class="ord-foot"><span>${new Date(o.date).toLocaleDateString("uz-UZ")}</span><b>${formatPrice(o.total)}</b></div>
                <button class="ord-again" type="button" data-reorder="${o.code}">Yana buyurtma berish</button>
            </div>`).join("");
        }
        $$("[data-otab]").forEach(btn => btn.addEventListener("click", () => {
            tab = btn.dataset.otab;
            $$("[data-otab]").forEach(b => b.classList.toggle("active", b === btn));
            renderOrders();
        }));
        const back = $("#ordersBack");
        if (back) back.addEventListener("click", () => {
            const p = $('.mob-nav a[href="#profile"]');
            if (p) p.click();
        });
        document.addEventListener("click", e => {
            const soon = e.target.closest("[data-soon]");
            if (soon) toast(soon.dataset.soon + " — tez kunda qo'shiladi");
        });
        window.renderOrdersPage = () => { renderOrders(); };
        setInterval(() => { if (!$("#orders").classList.contains("app-hidden")) renderOrders(); }, 5000);
    })();



    /* 22. QAYTA BUYURTMA */
    document.addEventListener("click", e => {
        const b = e.target.closest("[data-reorder]");
        if (!b) return;
        const code = b.dataset.reorder;
        const o = getOrders().find(x => x.code === code);
        if (!o) return;
        o.items.forEach(it => {
            const p = PRODUCTS.find(x => x.name === it.name);
            if (p) addToCart(p.id, it.qty);
        });
        closeOrderModal();
        const mob = $('.mob-nav a[href="#catalog"]');
        if (mob) mob.click();
    });

    /* 23. ADMIN: MAHSULOT BOSHQARUVI */
    function customProducts(){ try { return JSON.parse(safeStorageGet("kulcha-products") || "[]"); } catch(e){ return []; } }
    function saveCustomProducts(list){ safeStorageSet("kulcha-products", JSON.stringify(list)); }
    customProducts().forEach(p => { if (!PRODUCTS.some(x => x.id === p.id)) PRODUCTS.push(p); });

    (function initAdminProducts(){
        const list = $("#apList");
        if (!list) return;
        const form = $("#apForm");
        const els = { id:$("#apId"), name:$("#apName"), cat:$("#apCat"), price:$("#apPrice"), image:$("#apImage"), desc:$("#apDesc"), promo:$("#apPromo") };
        const CAT_NAME = { pizza:"Pitsa", somsa:"Somsa", kruassan:"Kruassan", bulochka:"Bulochka", non:"Non" };

        function renderList(){
            const custom = customProducts();
            if (!custom.length) { list.innerHTML = `<div style="font-size:13px;color:var(--text-muted);font-weight:700">Qo'shimcha mahsulot yo'q. "+ Yangi mahsulot" bilan qo'shing.</div>`; return; }
            list.innerHTML = custom.map(p => `<div class="ap-item">
                <img src="${p.image}" alt="">
                <span>${p.name}</span>
                <span class="ap-price">${formatPrice(p.price)}</span>
                <button type="button" data-ap-edit="${p.id}">Tahrir</button>
                <button type="button" data-ap-del="${p.id}">O'chir</button>
            </div>`).join("");
        }
        function openForm(p){
            els.id.value = p ? p.id : "";
            els.name.value = p ? p.name : "";
            els.cat.value = p ? p.cat : "pizza";
            els.price.value = p ? p.price : "";
            els.image.value = p ? p.image : "images/pizza1.jpg";
            els.desc.value = p ? (p.description || "") : "";
            els.promo.checked = !!(p && p.promo);
            form.hidden = false;
            els.name.focus();
        }
        function close(){ form.hidden = true; }

        $("#apNew").addEventListener("click", () => openForm(null));
        $("#apCancel").addEventListener("click", close);
        list.addEventListener("click", e => {
            const ed = e.target.closest("[data-ap-edit]");
            const del = e.target.closest("[data-ap-del]");
            if (ed) {
                const p = customProducts().find(x => String(x.id) === ed.dataset.apEdit);
                if (p) openForm(p);
            }
            if (del) {
                const id = del.dataset.apDel;
                saveCustomProducts(customProducts().filter(x => String(x.id) !== id));
                for (let i = PRODUCTS.length - 1; i >= 0; i--) if (String(PRODUCTS[i].id) === id) PRODUCTS.splice(i, 1);
                renderList(); renderProducts(productSearch ? productSearch.value : "");
            }
        });
        $("#apSave").addEventListener("click", () => {
            const name = els.name.value.trim();
            const price = Number(els.price.value);
            if (name.length < 2 || !price) { toast("Nom va narxni kiriting"); return; }
            const item = {
                id: els.id.value ? Number(els.id.value) : Date.now(),
                cat: els.cat.value,
                name,
                description: els.desc.value.trim(),
                price,
                image: els.image.value.trim() || "images/pizza1.jpg",
                label: CAT_NAME[els.cat.value] || "Yangi",
                promo: els.promo.checked
            };
            const list2 = customProducts();
            const i = list2.findIndex(x => x.id === item.id);
            if (i >= 0) list2[i] = item; else list2.push(item);
            saveCustomProducts(list2);
            const j = PRODUCTS.findIndex(x => x.id === item.id);
            if (j >= 0) PRODUCTS[j] = item; else PRODUCTS.push(item);
            close(); renderList();
            renderProducts(productSearch ? productSearch.value : "");
            toast("Saqlandi");
        });
        renderList();
    })();
</script>



<script>
(() => {
    const openButtons = document.querySelectorAll('[data-profile-open]');
    const modal = document.getElementById('profileModal');
    if (!openButtons.length || !modal) return;

    const form = document.getElementById('profileForm');
    const message = document.getElementById('profileFormMessage');
    const saveButton = document.getElementById('profileSaveBtn');
    const photoInput = document.getElementById('profilePhotoInput');
    const preview = document.getElementById('profilePreview');

    const openModal = () => {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };
    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    openButtons.forEach(button => button.addEventListener('click', event => {
        event.preventDefault();
        openModal();
    }));
    modal.querySelectorAll('[data-profile-close]').forEach(el => el.addEventListener('click', closeModal));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    if (photoInput && preview) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                message.textContent = 'Iltimos, rasm faylini tanlang.';
                photoInput.value = '';
                return;
            }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('is-empty');
        });
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        message.textContent = '';
        message.classList.remove('success');
        saveButton.disabled = true;
        saveButton.textContent = 'Saqlanmoqda...';

        const data = new FormData(form);
        data.append('_method', 'PATCH');

        try {
            const response = await fetch(@json(route('profile.update')), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: data
            });

            const result = await response.json();
            if (!response.ok) {
                const errors = result.errors ? Object.values(result.errors).flat() : [];
                throw new Error(errors[0] || result.message || 'Saqlashda xatolik yuz berdi.');
            }

            message.textContent = result.message || 'Profil saqlandi.';
            message.classList.add('success');

            if (result.user && result.user.profile_photo_url) {
                preview.src = result.user.profile_photo_url;
                preview.classList.remove('is-empty');
            }

            const avatarButton = document.getElementById('profileOpen');
            const mobileAvatarButton = document.querySelector('.mob-profile[data-profile-open]');
            if (mobileAvatarButton && result.user && result.user.profile_photo_url) {
                const mobileImage = document.createElement('img');
                mobileImage.className = 'mob-profile-avatar';
                mobileImage.src = result.user.profile_photo_url;
                mobileImage.alt = 'Profil rasmi';
                const oldMobileIcon = mobileAvatarButton.querySelector('svg');
                if (oldMobileIcon) oldMobileIcon.replaceWith(mobileImage);
                else {
                    const oldMobileImage = mobileAvatarButton.querySelector('img');
                    if (oldMobileImage) oldMobileImage.replaceWith(mobileImage);
                }
            }

            if (avatarButton && result.user) {
                if (result.user.name) {
                    avatarButton.setAttribute('aria-label', result.user.name);
                    avatarButton.setAttribute('title', result.user.name);
                }

                if (result.user.profile_photo_url) {
                    const avatarImage = document.createElement('img');
                    avatarImage.src = result.user.profile_photo_url;
                    avatarImage.alt = 'Profil rasmi';
                    avatarButton.replaceChildren(avatarImage);
                }
            }
        } catch (error) {
            message.textContent = error.message || 'Internet yoki server bilan bog‘liq xatolik.';
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'O‘zgarishlarni saqlash';
        }
    });
})();

    // +998 avtomatik telefon formatlash
    (function () {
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


    // Mening manzillarim va Ma'lumot modallari
    (function () {
        const ADDR_KEY = "kulcha-addresses";
        const addrModal = document.getElementById("addressesModal");
        const addrList = document.getElementById("savedAddressesList");
        const addrForm = document.getElementById("addAddressForm");
        const labelInput = document.getElementById("addrLabelInput");
        const textInput = document.getElementById("addrTextInput");
        const infoModal = document.getElementById("infoModal");
        const checkoutAddr = document.getElementById("ofAddr");

        function loadAddrs() {
            try { const a = JSON.parse(localStorage.getItem(ADDR_KEY) || "[]"); return Array.isArray(a) ? a : []; } catch (e) { return []; }
        }
        function saveAddrs(list) {
            try { localStorage.setItem(ADDR_KEY, JSON.stringify(list)); } catch (e) {}
        }
        function syncCheckoutAddr() {
            if (!checkoutAddr || checkoutAddr.value.trim()) return;
            const list = loadAddrs();
            const def = list.find(x => x.isDefault) || list[0];
            if (def && def.address) checkoutAddr.value = def.address;
        }
        function renderAddrs() {
            if (!addrList) return;
            const list = loadAddrs();
            if (!list.length) {
                addrList.innerHTML = `<div style="padding:14px;border-radius:12px;background:rgba(245,163,26,.08);font-size:13px;color:var(--text-muted);text-align:center">Hozircha saqlangan manzil yo‘q. Quyida yangi manzil qo‘shing.</div>`;
                return;
            }
            addrList.innerHTML = list.map((a, idx) => `
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:11px 13px;border-radius:13px;border:1px solid ${a.isDefault ? '#F5A31A' : 'rgba(90,38,16,.12)'};background:${a.isDefault ? 'rgba(245,163,26,.12)' : '#fff'}">
                    <div style="min-width:0;flex:1;cursor:pointer" data-addr-select="${idx}">
                        <div style="font-weight:800;font-size:14px;color:var(--text)">${a.label}${a.isDefault ? ' <span style="font-size:11px;color:#9A4809">(Asosiy)</span>' : ''}</div>
                        <div style="font-size:12.5px;color:var(--text-muted);word-break:break-word">${a.address}</div>
                    </div>
                    <button type="button" data-addr-del="${idx}" style="border:0;background:rgba(142,27,18,.1);color:#8E1B12;border-radius:9px;padding:6px 10px;font-size:12px;font-weight:800;cursor:pointer">O‘chirish</button>
                </div>
            `).join("");
        }
        function toggleModal(modal, open) {
            if (!modal) return;
            modal.classList.toggle("is-open", open);
            modal.setAttribute("aria-hidden", open ? "false" : "true");
            document.body.style.overflow = open ? "hidden" : "";
        }

        document.querySelectorAll("[data-addresses-open]").forEach(btn => btn.addEventListener("click", () => { renderAddrs(); toggleModal(addrModal, true); }));
        document.querySelectorAll("[data-addresses-close]").forEach(btn => btn.addEventListener("click", () => toggleModal(addrModal, false)));
        document.querySelectorAll("[data-info-open]").forEach(btn => btn.addEventListener("click", () => toggleModal(infoModal, true)));
        document.querySelectorAll("[data-info-close]").forEach(btn => btn.addEventListener("click", () => toggleModal(infoModal, false)));

        document.addEventListener("keydown", e => {
            if (e.key === "Escape") {
                if (addrModal && addrModal.classList.contains("is-open")) toggleModal(addrModal, false);
                if (infoModal && infoModal.classList.contains("is-open")) toggleModal(infoModal, false);
            }
        });

        if (addrList) {
            addrList.addEventListener("click", e => {
                const del = e.target.closest("[data-addr-del]");
                if (del) {
                    const idx = Number(del.dataset.addrDel);
                    const list = loadAddrs().filter((_, i) => i !== idx);
                    if (list.length && !list.some(x => x.isDefault)) list[0].isDefault = true;
                    saveAddrs(list);
                    renderAddrs();
                    return;
                }
                const sel = e.target.closest("[data-addr-select]");
                if (sel) {
                    const idx = Number(sel.dataset.addrSelect);
                    const list = loadAddrs().map((x, i) => ({ ...x, isDefault: i === idx }));
                    saveAddrs(list);
                    if (checkoutAddr && list[idx]) checkoutAddr.value = list[idx].address;
                    renderAddrs();
                    toast("Asosiy manzil tanlandi");
                }
            });
        }

        if (addrForm) {
            addrForm.addEventListener("submit", e => {
                e.preventDefault();
                const label = (labelInput.value || "").trim();
                const address = (textInput.value || "").trim();
                if (!label || !address) return;
                const list = loadAddrs().map(x => ({ ...x, isDefault: false }));
                list.unshift({ label, address, isDefault: true });
                saveAddrs(list);
                if (checkoutAddr) checkoutAddr.value = address;
                labelInput.value = "";
                textInput.value = "";
                renderAddrs();
                toast("Manzil saqlandi");
            });
        }

        syncCheckoutAddr();
    })();

    // Kulcha yoy ramkali showcase slayderi (depth-focus slide, sirpanuvchi tab chizig'i, raqam aylanishi)
    (function () {
        const track = document.getElementById("ksTrack");
        const num = document.getElementById("ksNum");
        const tabsWrap = document.querySelector(".ks-tabs");
        const tabs = Array.from(document.querySelectorAll("[data-ks]"));
        const badge = document.querySelector(".ks-badge");
        if (!track || !tabs.length) return;

        const slides = Array.from(track.querySelectorAll("img"));
        const total = slides.length || tabs.length;
        let idx = 0;
        let numTimer = null;
        let badgeTimer = null;

        /* Sirpanuvchi faol tab chizig'i */
        let tabLine = null;
        if (tabsWrap) {
            tabLine = document.createElement("span");
            tabLine.className = "ks-tab-line";
            tabsWrap.appendChild(tabLine);
        }
        function moveTabLine(activeIndex) {
            const btn = tabs[activeIndex];
            if (!tabLine || !btn || !tabsWrap) return;
            tabLine.style.width = btn.offsetWidth + "px";
            tabLine.style.transform = `translate3d(${btn.offsetLeft}px, 0, 0)`;
        }

        if (slides[0]) slides[0].classList.add("is-active");
        requestAnimationFrame(() => moveTabLine(0));
        window.addEventListener("resize", () => moveTabLine(idx), { passive: true });

        function show(targetIdx) {
            const nextIdx = (targetIdx + total) % total;
            if (nextIdx === idx) return;
            const forward = (nextIdx > idx && !(idx === 0 && nextIdx === total - 1)) || (idx === total - 1 && nextIdx === 0);
            idx = nextIdx;

            track.style.transform = `translate3d(${-idx * 100}%, 0, 0)`;
            slides.forEach((img, k) => img.classList.toggle("is-active", k === idx));
            tabs.forEach((b, k) => b.classList.toggle("active", k === idx));
            moveTabLine(idx);

            /* 01 / 03 raqamini silliq aylantirib almashtirish */
            if (num) {
                clearTimeout(numTimer);
                const outCls = forward ? "roll-out-up" : "roll-out-down";
                const inCls = forward ? "roll-out-down" : "roll-out-up";
                num.classList.remove("roll-out-up", "roll-out-down");
                num.classList.add(outCls);
                numTimer = setTimeout(() => {
                    num.textContent = "0" + (idx + 1);
                    num.style.transition = "none";
                    num.classList.remove(outCls);
                    num.classList.add(inCls);
                    void num.offsetWidth;
                    num.style.transition = "";
                    num.classList.remove(inCls);
                }, 170);
            }

            /* Dumaloq muhrga yengil jonli harakat */
            if (badge) {
                clearTimeout(badgeTimer);
                badge.classList.add("is-nudged");
                badgeTimer = setTimeout(() => badge.classList.remove("is-nudged"), 380);
            }
        }

        tabs.forEach(b => b.addEventListener("click", () => show(Number(b.dataset.ks))));
        const prev = document.getElementById("ksPrev");
        const next = document.getElementById("ksNext");
        if (prev) prev.addEventListener("click", () => show(idx - 1));
        if (next) next.addEventListener("click", () => show(idx + 1));

        let touchStartX = 0;
        track.addEventListener("touchstart", e => { touchStartX = e.touches[0].clientX; }, { passive: true });
        track.addEventListener("touchend", e => {
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 40) show(dx < 0 ? idx + 1 : idx - 1);
        }, { passive: true });
    })();
</script>
<script>
    /* Mustaqil boshqaruvchi: silliq Safari/Chrome scroll, ZaminJob uslubida o'tish, til menyusi va reveal */
    (function () {
        const navbar = document.getElementById("navbar");
        const navLinks = Array.from(document.querySelectorAll("#navLinks a"));
        const navMenu = document.getElementById("navLinks");
        const hamburger = document.getElementById("hamburger");

        /* 1. Header hiralashishi va faol bo'lim (Safari'da qotmasligi uchun bitta rAF-throttled listener) */
        function getScrollTop() {
            return window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
        }

        let scrollTicking = false;
        let lastScrolledState = null;
        function syncHeaderAndActive() {
            scrollTicking = false;
            const y = getScrollTop();
            const isScrolled = y > 12;
            if (navbar && isScrolled !== lastScrolledState) {
                lastScrolledState = isScrolled;
                navbar.classList.toggle("is-scrolled", isScrolled);
            }

            const offset = (navbar ? navbar.offsetHeight : 78) + 120;
            let activeHref = "/";
            const tracked = ["#promo", "#gallery", "#about", "#contact"];
            for (let i = 0; i < tracked.length; i++) {
                const sec = document.querySelector(tracked[i]);
                if (!sec || sec.hidden) continue;
                if (y + offset >= sec.offsetTop) activeHref = tracked[i];
            }
            navLinks.forEach(a => {
                const h = a.getAttribute("href");
                if (h === "/mahsulotlar") return;
                a.classList.toggle("active", h === activeHref);
            });
        }

        function onScrollThrottled() {
            if (!scrollTicking) {
                scrollTicking = true;
                requestAnimationFrame(syncHeaderAndActive);
            }
        }

        syncHeaderAndActive();
        window.addEventListener("scroll", onScrollThrottled, { passive: true });
        window.addEventListener("load", syncHeaderAndActive, { passive: true });
        window.addEventListener("pageshow", syncHeaderAndActive, { passive: true });
        window.addEventListener("resize", onScrollThrottled, { passive: true });

        /* 2. Bo'limlarga darhol boshlanib silliq sekinlashuvchi (easeOutQuart) o'tish */
        let animFrame = null;
        function smoothScrollTo(targetY, duration) {
            if (animFrame) cancelAnimationFrame(animFrame);
            const htmlEl = document.documentElement;
            const prevBehavior = htmlEl.style.scrollBehavior;
            htmlEl.style.scrollBehavior = "auto";

            const startY = getScrollTop();
            const maxScroll = Math.max(0, htmlEl.scrollHeight - window.innerHeight);
            const destY = Math.max(0, Math.min(targetY, maxScroll));
            const diff = destY - startY;
            if (Math.abs(diff) < 2) {
                htmlEl.style.scrollBehavior = prevBehavior;
                syncHeaderAndActive();
                return;
            }
            const ms = duration || Math.min(1650, Math.max(1050, Math.abs(diff) * 0.72));
            const startTime = performance.now();
            const easeSilky = t => -(Math.cos(Math.PI * t) - 1) / 2;

            const cleanup = () => {
                htmlEl.style.scrollBehavior = prevBehavior;
                window.removeEventListener("wheel", cancelOnUserScroll);
                window.removeEventListener("touchstart", cancelOnUserScroll);
            };
            const cancelOnUserScroll = () => {
                if (animFrame) {
                    cancelAnimationFrame(animFrame);
                    animFrame = null;
                }
                cleanup();
            };
            window.addEventListener("wheel", cancelOnUserScroll, { passive: true, once: true });
            window.addEventListener("touchstart", cancelOnUserScroll, { passive: true, once: true });

            function step(now) {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / ms);
                const nextY = startY + diff * easeSilky(progress);
                window.scrollTo(0, nextY);
                if (progress < 1) {
                    animFrame = requestAnimationFrame(step);
                } else {
                    animFrame = null;
                    cleanup();
                    syncHeaderAndActive();
                }
            }
            animFrame = requestAnimationFrame(step);
        }

        /* Mahsulotlar sahifasini oldindan keshga yuklab qo'yish (silliq o'tish uchun) */
        let prefetchedCatalog = false;
        function prefetchCatalog() {
            if (prefetchedCatalog) return;
            prefetchedCatalog = true;
            try {
                const l = document.createElement("link");
                l.rel = "prefetch";
                l.href = "/mahsulotlar";
                document.head.appendChild(l);
            } catch (_) {}
        }
        window.addEventListener("load", () => setTimeout(prefetchCatalog, 600), { once: true });

        document.addEventListener("click", function (e) {
            const link = e.target.closest("a[href]");
            if (!link) return;
            const href = link.getAttribute("href");
            if (!href) return;

            /* Mahsulotlar sahifasiga oq miltillashsiz darhol silliq o'tish */
            if (href === "/mahsulotlar" && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey) {
                document.querySelectorAll("video").forEach(v => { try { v.pause(); } catch (_) {} });
                return;
            }

            /* Bosh sahifa yoki logo bosilganda eng yuqoriga silliq qaytish */
            if ((href === "/" || href === "#home") && (location.pathname === "/" || location.pathname === "")) {
                if (getScrollTop() > 8) {
                    e.preventDefault();
                    if (navMenu) navMenu.classList.remove("open");
                    if (hamburger) hamburger.setAttribute("aria-expanded", "false");
                    smoothScrollTo(0, 1250);
                    if (history.replaceState) history.replaceState(null, "", "/");
                }
                return;
            }

            if (!href.startsWith("#") || href.length < 2) return;
            if (href === "#profile" || href === "#orders") return;
            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();
            if (navMenu) navMenu.classList.remove("open");
            if (hamburger) hamburger.setAttribute("aria-expanded", "false");

            if (target.hidden) {
                target.hidden = false;
            }
            const headerH = navbar ? navbar.offsetHeight : 78;
            const startPos = getScrollTop();
            const destY = target.getBoundingClientRect().top + startPos - headerH - 14;
            const dist = Math.abs(destY - startPos);
            const customMs = href === "#about"
                ? Math.round(Math.min(1100, Math.max(480, 340 + dist * 0.26)))
                : (href === "#contact"
                    ? Math.round(Math.min(1320, Math.max(620, 420 + dist * 0.25)))
                    : ((href === "#gallery" || href === "#promo") ? 760 : undefined));
            smoothScrollTo(destY, customMs);
            if (history.replaceState) history.replaceState(null, "", href);
        });

        /* 3. Mustaqil Scroll Reveal (faqat IntersectionObserver — Safari'da 0% qotish) */
        document.documentElement.classList.add("js-reveal-ready");
        function checkVisibleOnce() {
            const vh = window.innerHeight || document.documentElement.clientHeight || 800;
            document.querySelectorAll(".reveal:not(.visible)").forEach(el => {
                const r = el.getBoundingClientRect();
                if (r.width === 0 && r.height === 0) return;
                if (r.top < vh * 0.92 && r.bottom > 40) {
                    el.classList.add("visible");
                }
            });
        }
        if ("IntersectionObserver" in window) {
            const io = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.06, rootMargin: "0px 0px -8% 0px" });
            document.querySelectorAll(".reveal").forEach(el => io.observe(el));
        } else {
            document.querySelectorAll(".reveal").forEach(el => el.classList.add("visible"));
        }
        requestAnimationFrame(checkVisibleOnce);
        window.addEventListener("load", checkVisibleOnce, { passive: true });
        window.addEventListener("pageshow", checkVisibleOnce, { passive: true });

        /* Boshqa sahifadan (masalan /mahsulotlar) bo'limga o'tilganda keskin sakramasdan silliq tushish */
        let pendingHash = "";
        try {
            pendingHash = sessionStorage.getItem("kulcha-scroll-target") || "";
            if (pendingHash) sessionStorage.removeItem("kulcha-scroll-target");
        } catch (_) {}
        if (pendingHash && /^#(gallery|promo|about|contact)$/.test(pendingHash)) {
            const scrollPending = () => {
                const target = document.querySelector(pendingHash);
                if (!target) return;
                if (target.hidden) target.hidden = false;
                const headerH = navbar ? navbar.offsetHeight : 78;
                const destY = target.getBoundingClientRect().top + getScrollTop() - headerH - 14;
                const customMs = pendingHash === "#about" ? 920 : (pendingHash === "#contact" ? 1150 : ((pendingHash === "#gallery" || pendingHash === "#promo") ? 800 : 1150));
                smoothScrollTo(destY, customMs);
                if (history.replaceState) history.replaceState(null, "", pendingHash);
            };
            window.addEventListener("load", () => setTimeout(scrollPending, 140), { once: true });
        }

        /* 3b. Chegirmalar bo'limi uchun interaktiv iliq yorug'lik (GPU CSS vars) */
        const promoBannerEl = document.querySelector("#promo .promo-banner");
        if (promoBannerEl && window.matchMedia("(hover: hover)").matches) {
            promoBannerEl.addEventListener("pointermove", function (e) {
                const r = promoBannerEl.getBoundingClientRect();
                promoBannerEl.style.setProperty("--mx", (e.clientX - r.left).toFixed(1) + "px");
                promoBannerEl.style.setProperty("--my", (e.clientY - r.top).toFixed(1) + "px");
            }, { passive: true });
        }
        const promoGridEl = document.getElementById("promoGrid");
        if (promoGridEl && window.matchMedia("(hover: hover)").matches) {
            promoGridEl.addEventListener("pointermove", function (e) {
                const card = e.target.closest(".product-card");
                if (!card) return;
                const r = card.getBoundingClientRect();
                card.style.setProperty("--cx", (e.clientX - r.left).toFixed(1) + "px");
                card.style.setProperty("--cy", (e.clientY - r.top).toFixed(1) + "px");
            }, { passive: true });
        }

        /* 3c. Senior Expanding Cinema Gallery (avto-oqim, kursor ekspansiya, mobil snap) */
        const gStage = document.getElementById("galleryStage");
        const gGrid = document.getElementById("galleryGrid");
        if (gStage && gGrid) {
            const gItems = Array.from(gGrid.querySelectorAll(".gallery-item"));
            const gDots = Array.from(gStage.querySelectorAll(".g-dot"));
            const gCur = document.getElementById("galleryCur");
            const gPrev = document.getElementById("galleryPrevBtn");
            const gNext = document.getElementById("galleryNextBtn");
            const total = gItems.length;
            let activeIdx = 0;
            let autoTimer = null;
            let isInView = false;
            let isPaused = false;
            const isMobile = () => window.matchMedia("(max-width: 860px)").matches;
            const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            function restartDotAnim(idx) {
                gDots.forEach((d, i) => {
                    d.classList.remove("is-active");
                    if (i === idx) {
                        void d.offsetWidth;
                        d.classList.add("is-active");
                    }
                });
            }

            function setActive(idx, opts = {}) {
                if (!total) return;
                activeIdx = ((idx % total) + total) % total;
                gItems.forEach((el, i) => {
                    el.classList.toggle("is-active", i === activeIdx);
                });
                restartDotAnim(activeIdx);
                if (gCur) {
                    gCur.textContent = String(activeIdx + 1).padStart(2, "0");
                }
                if (opts.scrollIntoView && isMobile()) {
                    gItems[activeIdx].scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
                }
            }

            function stopAuto() {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            function startAuto() {
                stopAuto();
                if (reducedMotion || total < 2 || !isInView || isPaused) return;
                autoTimer = setInterval(() => {
                    const lb = document.getElementById("lightbox");
                    if (lb && lb.classList.contains("open")) return;
                    setActive(activeIdx + 1, { scrollIntoView: false });
                }, 5600);
            }

            function setPaused(paused) {
                isPaused = paused;
                gStage.classList.toggle("is-paused", paused);
                if (paused) stopAuto();
                else startAuto();
            }

            /* Desktop: bosilganda panel silliq kengayadi; faol panel qayta bosilsa lightbox ochiladi */
            gItems.forEach((item, i) => {
                item.addEventListener("click", (e) => {
                    if (!isMobile() && activeIdx !== i) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        e.stopPropagation();
                        setActive(i);
                        startAuto();
                    }
                }, true);
                item.addEventListener("pointermove", (e) => {
                    if (isMobile() || !item.classList.contains("is-active")) return;
                    const r = item.getBoundingClientRect();
                    item.style.setProperty("--gx", (((e.clientX - r.left) / Math.max(1, r.width)) * 100).toFixed(1) + "%");
                    item.style.setProperty("--gy", (((e.clientY - r.top) / Math.max(1, r.height)) * 100).toFixed(1) + "%");
                }, { passive: true });
                item.addEventListener("keydown", (e) => {
                    if (e.key === "Enter" || e.key === " ") {
                        e.preventDefault();
                        item.click();
                    }
                });
            });

            gStage.addEventListener("pointerenter", () => setPaused(true));
            gStage.addEventListener("pointerleave", () => setPaused(false));

            gDots.forEach((dot, i) => {
                dot.addEventListener("click", () => {
                    setActive(i, { scrollIntoView: true });
                    startAuto();
                });
            });
            if (gPrev) gPrev.addEventListener("click", () => { setActive(activeIdx - 1, { scrollIntoView: true }); startAuto(); });
            if (gNext) gNext.addEventListener("click", () => { setActive(activeIdx + 1, { scrollIntoView: true }); startAuto(); });

            /* Mobil: gorizontal skroll qilinganda faol slayd raqamini sinxronlash */
            let gScrollRaf = 0;
            gGrid.addEventListener("scroll", () => {
                if (!isMobile() || gScrollRaf) return;
                gScrollRaf = requestAnimationFrame(() => {
                    gScrollRaf = 0;
                    const mid = gGrid.scrollLeft + gGrid.clientWidth / 2;
                    let best = 0, bestDist = Infinity;
                    gItems.forEach((el, i) => {
                        const c = el.offsetLeft + el.offsetWidth / 2;
                        const d = Math.abs(c - mid);
                        if (d < bestDist) { bestDist = d; best = i; }
                    });
                    if (best !== activeIdx) setActive(best);
                });
            }, { passive: true });

            /* Faqat galereya ekranga kirganda avto-oqimni ishga tushirish */
            if ("IntersectionObserver" in window) {
                const gObs = new IntersectionObserver((entries) => {
                    isInView = entries[0].isIntersecting;
                    if (isInView) startAuto();
                    else stopAuto();
                }, { threshold: 0.25 });
                gObs.observe(gStage);
            } else {
                isInView = true;
                startAuto();
            }
            setActive(0);
        }

        /* 4. Til almashtirish menyusi kafolatli zaxira boshqaruvchi */
        const langToggle = document.getElementById("langToggle");
        const langMenu = document.getElementById("langMenu");
        const langWrap = document.querySelector(".lang-wrap");
        if (langToggle && langMenu && !langToggle.dataset.langReady) {
            langToggle.dataset.langReady = "1";
            langToggle.addEventListener("click", function (e) {
                e.stopPropagation();
                if (typeof e.stopImmediatePropagation === "function") e.stopImmediatePropagation();
                const isOpen = !langMenu.classList.contains("open");
                langMenu.classList.toggle("open", isOpen);
                langToggle.setAttribute("aria-expanded", String(isOpen));
            }, true);
            document.addEventListener("click", function (e) {
                if (langWrap && !langWrap.contains(e.target)) {
                    langMenu.classList.remove("open");
                    langToggle.setAttribute("aria-expanded", "false");
                }
            });
        }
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


    // Kompyuter versiyasida profil tugmasi telefon versiyasidagi to'liq #profile hubni ochadi
    (function () {
        const isDesktop = () => window.innerWidth > 900;
        const backdrop = document.getElementById("profDeskBackdrop");
        const closeBtn = document.getElementById("profDesktopClose");
        const openBtn = document.getElementById("profileOpen");

        function closeDesktopProfile() {
            document.body.classList.remove("desk-prof-open", "desk-orders-open");
            if (location.hash === "#profile" || location.hash === "#orders") {
                if (history.replaceState) history.replaceState(null, "", location.pathname);
            }
        }
        function openDesktopProfile() {
            document.body.classList.remove("desk-orders-open");
            document.body.classList.add("desk-prof-open");
            if (history.replaceState) history.replaceState(null, "", "#profile");
            window.scrollTo({ top: 0, behavior: "auto" });
        }
        function openDesktopOrders() {
            document.body.classList.remove("desk-prof-open");
            document.body.classList.add("desk-orders-open");
            if (history.replaceState) history.replaceState(null, "", "#orders");
            if (window.renderOrdersPage) window.renderOrdersPage();
            window.scrollTo({ top: 0, behavior: "auto" });
        }

        if (openBtn) {
            openBtn.addEventListener("click", (e) => {
                e.preventDefault();
                if (isDesktop()) {
                    openDesktopProfile();
                } else {
                    const mobP = document.querySelector('.mob-nav a[href="#profile"]');
                    if (mobP) mobP.click();
                    else openDesktopProfile();
                }
            });
        }
        if (backdrop) backdrop.addEventListener("click", closeDesktopProfile);
        if (closeBtn) closeBtn.addEventListener("click", closeDesktopProfile);
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && (document.body.classList.contains("desk-prof-open") || document.body.classList.contains("desk-orders-open"))) {
                closeDesktopProfile();
            }
        });
        document.addEventListener("click", (e) => {
            if (!isDesktop()) return;
            if (e.target.closest('#profile a[href="#orders"]')) {
                e.preventDefault();
                openDesktopOrders();
                return;
            }
            if (e.target.closest("#ordersBack") && document.body.classList.contains("desk-orders-open")) {
                e.preventDefault();
                openDesktopProfile();
                return;
            }
            if (e.target.closest('#profile a[href="#contact"], header a[href^="#"]')) {
                closeDesktopProfile();
            }
        });
        if (isDesktop() && location.hash === "#profile") {
            openDesktopProfile();
        } else if (isDesktop() && location.hash === "#orders") {
            openDesktopOrders();
        }
    })();

</script>
@include('partials.anti-inspect')
</body>
</html>