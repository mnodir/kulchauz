
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F6F0E4">

    <title>Kulcha — Kuryer kabineti</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #F6F0E4;
            --white: #FFFFFF;
            --ink: #26211C;
            --text: #3D342B;
            --muted: #7A6D60;
            --line: #DDD0B8;
            --gold: #B8923F;
            --gold-light: #F1E6CB;
            --green: #4F6B45;
            --green-light: #EAF1E5;
            --red: #8E2A1E;
            --red-light: #F8E9E6;
            --brown: #6B4A32;
            --shadow: 0 12px 35px rgba(58, 43, 27, .06);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        .page {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            padding-bottom: 45px;
        }

        /* HEADER */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 22px 0;
            border-bottom: 1px solid rgba(107, 74, 50, .16);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: grid;
            place-items: center;
            border: 1px solid var(--gold);
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .brand-name {
            color: var(--ink);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .13em;
        }

        .brand-sub {
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .19em;
            text-transform: uppercase;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .courier-name {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .logout {
            min-height: 40px;
            border: 1px solid var(--line);
            background: var(--white);
            color: var(--text);
            padding: 0 15px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .logout:hover {
            border-color: var(--gold);
            color: var(--brown);
        }

        /* WELCOME */

        .welcome {
            padding: 38px 0 25px;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .2em;
            text-transform: uppercase;
        }

        h1 {
            margin: 9px 0 8px;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 5vw, 42px);
            font-weight: 700;
        }

        .welcome p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        /* STATS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 10px 0 35px;
        }

        .stat {
            min-width: 0;
            padding: 20px;
            background: var(--white);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-number {
            margin-top: 8px;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            font-weight: 700;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            margin: 0;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        .section-heading span {
            color: var(--muted);
            font-size: 12px;
        }

        /* NOTICES */

        .notice {
            margin: 0 0 18px;
            padding: 13px 16px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.6;
        }

        .notice.success {
            background: var(--green-light);
            border-color: #D5E3CE;
            color: var(--green);
        }

        .notice.error {
            background: var(--red-light);
            border-color: #EED2CD;
            color: var(--red);
        }

        /* ORDERS */

        .orders {
            display: grid;
            gap: 18px;
        }

        .order-card {
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
            transition: border-color .2s, transform .2s;
        }

        .order-card:hover {
            border-color: #CBB58D;
        }

        .order-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 19px 22px;
            background: #FFFDFA;
            border-bottom: 1px solid var(--line);
        }

        .order-number {
            color: var(--ink);
            font-size: 16px;
            font-weight: 800;
        }

        .order-date {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 11px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status.pending,
        .status.accepted,
        .status.new {
            background: var(--gold-light);
            color: #80601D;
            border: 1px solid #E5D09F;
        }

        .status.processing {
            background: #DBEAFE;
            color: #1E40AF;
            border: 1px solid #93C5FD;
        }

        .status.ready {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #86EFAC;
        }

        .status.on_the_way {
            background: #E8EFF8;
            color: #345B83;
        }

        .status.completed {
            background: var(--green-light);
            color: var(--green);
        }

        .status.cancelled {
            background: var(--red-light);
            color: var(--red);
        }

        .order-body {
            padding: 22px;
        }

        /* DETAILS */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 22px;
        }

        .detail {
            min-width: 0;
        }

        .detail-label {
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .detail-value {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .detail-value a {
            color: var(--brown);
            text-decoration: none;
        }

        .detail-value a:hover {
            text-decoration: underline;
        }

        /* MIJOZ BELGILAGAN JOY XARITASI */
        .customer-map {
            margin-top: 20px;
            border: 1px solid var(--line);
            background: #FAF7F1;
            overflow: hidden;
        }

        .customer-map-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 15px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 800;
        }

        .customer-map-head span {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .customer-map iframe {
            display: block;
            width: 100%;
            height: 280px;
            border: 0;
            background: #eee;
        }

        .map-no-coordinates {
            padding: 12px 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 600px) {
            .customer-map iframe {
                height: 230px;
            }
        }

        /* ITEMS */

        .items-box {
            margin-top: 22px;
            padding: 17px;
            background: #FAF7F1;
            border: 1px solid var(--line);
        }

        .items-title {
            margin-bottom: 12px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 9px 0;
            border-bottom: 1px solid #EDE5D8;
            font-size: 12px;
        }

        .item-row:last-of-type {
            border-bottom: 0;
        }

        .item-name {
            min-width: 0;
            color: var(--text);
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .item-price {
            color: var(--brown);
            font-weight: 700;
            white-space: nowrap;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }

        .total-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .total-value {
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            text-align: right;
        }

        /* ACTIONS */

        .order-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .order-actions form {
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 18px;
            border: 0;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s;
            touch-action: manipulation;
        }

        .action-btn:disabled {
            opacity: .65;
            cursor: wait;
        }

        .btn-map {
            background: #F1E6CB;
            color: #75551D;
        }

        .btn-map:hover {
            background: #E8D8B4;
        }

        .btn-start {
            background: var(--ink);
            color: white;
        }

        .btn-start:hover {
            background: var(--brown);
        }

        .btn-done {
            background: var(--green);
            color: white;
        }

        .btn-done:hover {
            background: #3D5635;
        }

        .btn-qr {
            background: #0F2B6B;
            color: #fff;
        }

        .btn-qr:hover {
            background: #0A1F50;
        }

        .qr-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            place-items: center;
            padding: 16px;
            background: rgba(15, 23, 42, .72);
            backdrop-filter: blur(6px);
        }

        .qr-modal.open {
            display: grid;
        }

        .qr-card {
            position: relative;
            width: min(440px, 100%);
            max-height: 92vh;
            overflow: auto;
            background: #0B2565;
            color: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, .45);
            text-align: center;
        }

        .qr-close {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: rgba(15, 23, 42, .65);
            color: #fff;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .qr-amount-box {
            margin: 10px 0 14px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
        }

        .qr-amount-box small {
            display: block;
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .85;
        }

        .qr-amount-box strong {
            display: block;
            margin-top: 4px;
            font-size: 24px;
            font-weight: 800;
            color: #38BDF8;
        }

        .qr-media {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            padding: 8px;
            border: 3px solid #38BDF8;
        }

        .qr-media img {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .qr-media iframe {
            display: block;
            width: 100%;
            height: 460px;
            border: 0;
            border-radius: 10px;
        }

        .finished {
            margin-top: 18px;
            padding: 12px 14px;
            background: var(--green-light);
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.6;
        }

        /* EMPTY */

        .empty {
            padding: 55px 20px;
            background: var(--white);
            border: 1px solid var(--line);
            text-align: center;
        }

        .empty-symbol {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 43px;
        }

        .empty h3 {
            margin: 10px 0 6px;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .empty p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .footer {
            padding-top: 30px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        /* TABLET */

        @media (max-width: 850px) {
            .page {
                width: min(100% - 32px, 720px);
            }

            .order-body {
                padding: 19px;
            }

            .stats {
                gap: 11px;
            }

            .stat {
                padding: 17px;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            .page {
                width: calc(100% - 26px);
                padding-bottom: 25px;
            }

            .topbar {
                align-items: center;
                padding: 14px 0;
                gap: 8px;
            }

            .brand {
                gap: 9px;
            }

            .brand-mark {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
                font-size: 22px;
            }

            .brand-name {
                font-size: 15px;
            }

            .brand-sub {
                font-size: 8px;
                letter-spacing: .14em;
            }

            .top-right {
                gap: 7px;
                align-items: flex-end;
            }

            .courier-name {
                max-width: 135px;
                font-size: 10px;
                text-align: right;
                overflow-wrap: anywhere;
            }

            .logout {
                min-height: 34px;
                padding: 0 10px;
                font-size: 10px;
            }

            .welcome {
                padding: 27px 0 20px;
            }

            .eyebrow {
                font-size: 9px;
            }

            h1 {
                margin: 8px 0 7px;
                font-size: 31px;
            }

            .welcome p {
                font-size: 12px;
                line-height: 1.7;
            }

            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 7px;
                margin: 7px 0 28px;
            }

            .stat {
                padding: 13px 9px;
            }

            .stat-label {
                min-height: 29px;
                font-size: 9px;
                line-height: 1.4;
            }

            .stat-number {
                margin-top: 5px;
                font-size: 25px;
            }

            .section-heading {
                align-items: center;
                margin-bottom: 13px;
                gap: 7px;
            }

            .section-heading h2 {
                font-size: 20px;
            }

            .section-heading span {
                font-size: 10px;
                white-space: nowrap;
            }

            .orders {
                gap: 14px;
            }

            .order-card {
                border-radius: 2px;
            }

            .order-head {
                align-items: flex-start;
                flex-direction: row;
                padding: 14px;
                gap: 8px;
            }

            .order-number {
                font-size: 14px;
            }

            .order-date {
                font-size: 10px;
            }

            .status {
                padding: 7px 8px;
                font-size: 9px;
                white-space: normal;
                text-align: center;
            }

            .order-body {
                padding: 14px;
            }

            .details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px 10px;
            }

            .detail-label {
                margin-bottom: 5px;
                font-size: 9px;
                letter-spacing: .06em;
            }

            .detail-value {
                font-size: 11px;
                line-height: 1.6;
            }

            .items-box {
                margin-top: 17px;
                padding: 12px;
            }

            .items-title {
                font-size: 10px;
            }

            .item-row {
                gap: 8px;
                padding: 8px 0;
                font-size: 11px;
            }

            .item-price {
                font-size: 10px;
            }

            .total-row {
                margin-top: 11px;
                padding-top: 11px;
            }

            .total-label {
                font-size: 10px;
            }

            .total-value {
                font-size: 20px;
            }

            .order-actions {
                display: grid;
                grid-template-columns: 1fr;
                gap: 9px;
                margin-top: 15px;
            }

            .order-actions form {
                width: 100%;
            }

            .action-btn {
                width: 100%;
                min-height: 47px;
                padding: 0 12px;
                font-size: 12px;
            }

            .finished {
                margin-top: 13px;
                padding: 11px;
                font-size: 11px;
            }

            .notice {
                padding: 11px 12px;
                font-size: 11px;
            }

            .empty {
                padding: 42px 15px;
            }

            .empty h3 {
                font-size: 20px;
            }

            .empty p {
                font-size: 11px;
            }

            .footer {
                padding-top: 23px;
                font-size: 10px;
            }
        }

        /* JUDA KICHIK TELEFONLAR */

        @media (max-width: 360px) {
            .page {
                width: calc(100% - 20px);
            }

            .brand-name {
                font-size: 13px;
            }

            .brand-sub {
                font-size: 7px;
            }

            .courier-name {
                max-width: 105px;
                font-size: 9px;
            }

            .logout {
                padding: 0 8px;
                font-size: 9px;
            }

            .stat {
                padding: 11px 7px;
            }

            .stat-label {
                font-size: 8px;
            }

            .stat-number {
                font-size: 22px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .order-head {
                flex-direction: column;
            }

            .status {
                align-self: flex-start;
            }

            .section-heading h2 {
                font-size: 18px;
            }
        }

        /* HARAKATNI KAMAYTIRISH SOZLAMASI */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
        /* COMPACT COURIER REDESIGN (PHONE + TABLET) */
        .page{width:min(1080px,calc(100% - 24px));padding-bottom:32px}
        .topbar{padding:12px 0;gap:10px;position:sticky;top:0;z-index:20;background:rgba(246,240,228,.94);backdrop-filter:blur(10px)}
        .brand-mark{width:34px;height:34px;flex-basis:34px;font-size:19px;border-radius:8px}
        .brand-name{font-size:15px;letter-spacing:.12em}
        .brand-sub{font-size:9px;letter-spacing:.14em}
        .top-right{gap:6px;flex-wrap:nowrap}
        .courier-name{font-size:12px;padding:0 4px}
        .logout{min-height:34px;padding:0 10px;border-radius:8px;font-size:11.5px;white-space:nowrap}
        .stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:14px 0 16px}
        .stat{padding:11px 12px;border-radius:10px;display:flex;align-items:baseline;justify-content:space-between;gap:6px;box-shadow:none}
        .stat-label{font-size:11.5px;min-height:0}
        .stat-number{margin:0;font-size:21px;line-height:1}
        .section-heading{margin-bottom:12px}
        .section-heading h2{font-size:19px}
        .orders{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:start}
        .order-card{border-radius:12px;box-shadow:0 4px 16px rgba(58,43,27,.05)}
        .order-head{padding:11px 14px;gap:8px}
        .order-number{font-size:14.5px}
        .order-date{font-size:11px;margin-top:2px}
        .status{padding:5px 9px;border-radius:8px;font-size:10.5px}
        .order-body{padding:12px 14px}
        .details-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 12px}
        .detail-label{margin-bottom:2px;font-size:9.5px}
        .detail-value{font-size:12.5px;line-height:1.45}
        .map-accordion{margin-top:10px;border:1px solid var(--line);border-radius:8px;background:#FAF7F1;overflow:hidden}
        .map-accordion summary{list-style:none;cursor:pointer;padding:9px 12px;font-size:11.5px;font-weight:700;color:var(--brown);display:flex;justify-content:space-between;align-items:center}
        .map-accordion summary::-webkit-details-marker{display:none}
        .map-accordion iframe{display:block;width:100%;height:200px;border:0;border-top:1px solid var(--line)}
        .items-box{margin-top:10px;padding:10px 12px;border-radius:8px}
        .items-title{margin-bottom:6px;font-size:10.5px}
        .item-row{padding:5px 0;font-size:12px}
        .total-row{margin-top:8px;padding-top:8px}
        .total-value{font-size:18px}
        .order-actions{display:grid;grid-template-columns:1fr;gap:8px;margin-top:12px}
        .order-actions-main form{width:100%}
        .order-actions-main .action-btn{width:100%;min-height:42px;border-radius:9px;font-size:13px}
        .order-actions-sub{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
        .order-actions-sub .action-btn{width:100%;min-height:36px;padding:0 8px;border-radius:8px;font-size:11px;white-space:nowrap}
        .finished{margin-top:0;padding:9px 12px;border-radius:8px;text-align:center}
        @media(max-width:760px){
            .orders{grid-template-columns:1fr}
        }
        .earn-card{background:var(--white);border:1px solid var(--line);border-radius:12px;padding:14px 16px;margin-bottom:14px;box-shadow:0 4px 16px rgba(58,43,27,.04)}
        .earn-head{display:flex;justify-content:space-between;align-items:flex-end;gap:10px;flex-wrap:wrap;margin-bottom:12px}
        .earn-title{font-family:'Playfair Display',serif;font-size:17px;font-weight:700;color:var(--ink);margin:0}
        .earn-sub{font-size:11.5px;color:var(--muted);margin-top:2px}
        .earn-totals{display:flex;gap:12px;align-items:baseline;flex-wrap:wrap}
        .earn-today{font-size:15px;font-weight:800;color:var(--green)}
        .earn-yest{font-size:12px;font-weight:700;color:var(--muted)}
        .earn-bars{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:6px;align-items:end;height:112px;padding-top:18px;border-bottom:1px solid var(--line)}
        .earn-col{display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:4px;min-width:0}
        .earn-val{font-size:10px;font-weight:700;color:var(--brown);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
        .earn-bar-wrap{width:100%;max-width:34px;flex:1;display:flex;align-items:flex-end}
        .earn-bar{width:100%;min-height:4px;border-radius:5px 5px 0 0;background:var(--gold-light);border:1px solid var(--gold);transition:height .25s ease}
        .earn-col.is-today .earn-bar{background:linear-gradient(180deg,#C9A24B 0%,#8A6A22 100%);border-color:#8A6A22}
        .earn-col.is-zero .earn-bar{background:#EFE8DA;border-color:#E2D7C3}
        .earn-dates{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:6px;margin-top:6px}
        .earn-date{text-align:center;font-size:10.5px;font-weight:700;color:var(--muted);white-space:nowrap}
        .earn-date.is-today{color:var(--ink);font-weight:800}
        .courier-filters{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-bottom:14px}
        .day-pills{display:inline-flex;gap:6px;flex-wrap:wrap}
        .day-pill{border:1px solid var(--line);background:var(--white);color:var(--text);padding:7px 13px;border-radius:999px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:.15s}
        .day-pill.active{background:var(--ink);color:#FFF9F0;border-color:var(--ink)}
        .day-pill .cnt{font-size:11px;padding:1px 6px;border-radius:999px;background:rgba(0,0,0,.08)}
        .day-pill.active .cnt{background:rgba(255,255,255,.2)}
        .order-card[hidden]{display:none!important}
        .filter-empty{padding:34px 16px;background:var(--white);border:1px dashed var(--line);border-radius:12px;text-align:center;color:var(--muted);font-size:13px;font-weight:600}
        @media(max-width:600px){
            .page{width:calc(100% - 20px)}
            .courier-name{display:none}
            .stat{flex-direction:column;gap:2px;padding:9px 10px}
            .stat-label{font-size:10px}
            .stat-number{font-size:19px}
            .order-head{padding:10px 12px}
            .order-body{padding:11px 12px}
            .earn-card{padding:12px}
            .earn-bars{height:96px;gap:4px}
            .earn-dates{gap:4px}
            .earn-val{font-size:9px}
            .earn-date{font-size:9.5px}
            .day-pill{padding:6px 11px;font-size:11.5px}
        }
    
        /* ===== SENIOR LUXURY DELIVERY APP UPGRADE — KULCHA COURIER ===== */
        :root{
            --bg:#FAF6EE;
            --ink:#211610;
            --text:#3B2C22;
            --muted:#7F6C5D;
            --line:rgba(107,74,50,.13);
            --gold:#C8923B;
            --gold-light:#F7EBD3;
            --brown:#4D2117;
            --shadow:0 14px 34px -14px rgba(45,24,12,.12), 0 2px 6px -2px rgba(45,24,12,.05);
        }
        body{
            background:
                radial-gradient(820px 460px at 10% -6%, rgba(212,163,83,.15), transparent 58%),
                radial-gradient(640px 420px at 95% 2%, rgba(79,107,69,.08), transparent 55%),
                var(--bg)!important;
        }
        .topbar{
            position:sticky;
            top:0;
            z-index:20;
            margin:0 0 18px;
            padding:14px 16px!important;
            background:rgba(250,246,238,.92);
            backdrop-filter:blur(16px);
            -webkit-backdrop-filter:blur(16px);
            border-bottom:1px solid rgba(107,74,50,.11)!important;
            border-radius:0 0 20px 20px;
            flex-wrap:wrap;
            gap:10px 14px!important;
        }
        .top-right{
            display:flex;
            align-items:center;
            gap:8px!important;
            flex-wrap:wrap;
            flex-shrink:0;
        }
        .top-right form{margin:0}
        @media(max-width:640px){
            .topbar{
                flex-direction:column;
                align-items:stretch;
                padding:12px 12px!important;
                gap:10px!important;
            }
            .brand{
                width:100%;
            }
            .top-right{
                width:100%;
                display:grid;
                grid-template-columns:1fr auto auto;
                gap:8px!important;
                align-items:stretch;
            }
            .top-right .logout{
                width:100%;
                min-height:38px;
                padding:0 12px;
                font-size:12px;
                display:inline-flex;
                align-items:center;
                justify-content:center;
            }
            .top-right form{
                display:flex;
            }
        }
        .brand-mark{
            border-radius:14px!important;
            border:0!important;
            background:linear-gradient(135deg,#4D2117,#7A2F1D)!important;
            color:#FFD482!important;
            box-shadow:0 10px 22px -8px rgba(77,33,23,.48);
        }
        @keyframes courFadeUp{
            from{opacity:0;transform:translate3d(0,18px,0) scale(.985)}
            to{opacity:1;transform:translate3d(0,0,0) scale(1)}
        }
        .stat,.metric,.kpi,.summary-card,.card,.order-card,.panel,.box{
            border-radius:20px!important;
            border:1px solid rgba(107,74,50,.12)!important;
            box-shadow:var(--shadow)!important;
            animation:courFadeUp .6s cubic-bezier(.16,1,.3,1) both;
            transition:transform .32s cubic-bezier(.22,1,.36,1),box-shadow .32s cubic-bezier(.22,1,.36,1),border-color .25s ease!important;
        }
        .stat:hover,.metric:hover,.order-card:hover,.card:hover{
            transform:translateY(-3px);
            border-color:rgba(200,146,59,.36)!important;
            box-shadow:0 22px 42px -18px rgba(45,24,12,.18)!important;
        }
        button,.btn,.tab,.pill,.status,.badge{
            border-radius:13px!important;
            transition:transform .24s cubic-bezier(.22,1,.36,1),box-shadow .24s ease,filter .2s ease!important;
        }
        button:active,.btn:active{transform:scale(.97)!important}
        .badge,.status,.pill{border-radius:999px!important}
        .btn-primary,.primary-btn,.action-primary{
            background:linear-gradient(135deg,#4D2117,#7A2F1D)!important;
            color:#FFF8EE!important;
            border:0!important;
            box-shadow:0 10px 22px -8px rgba(77,33,23,.48)!important;
        }
        .btn-primary:hover,.primary-btn:hover,.action-primary:hover{
            transform:translateY(-2px);
            filter:brightness(1.07);
        }
        input,select,textarea{
            border-radius:13px!important;
            transition:border-color .2s ease,box-shadow .22s ease!important;
        }
        input:focus,select:focus,textarea:focus{
            border-color:var(--gold)!important;
            box-shadow:0 0 0 3px rgba(200,146,59,.16)!important;
        }

</style>
</head>

<body>
<div class="page">

    <header class="topbar">
        <div class="brand">
            <div class="brand-mark">K</div>
            <div>
                <div class="brand-name">KULCHA</div>
                <div class="brand-sub">Kuryer · {{ auth()->user()->name ?? 'Kuryer' }}</div>
            </div>
        </div>

        <div class="top-right">
            <button type="button" class="logout" id="courierSoundToggleBtn" title="Yangi yoki tayyor buyurtmalarda ovozli signal" style="background:#EAF1E5;color:#2E5125;border-color:#C6DFBA">
                🔔 Ovoz
            </button>
            <button type="button" class="logout js-open-qr" data-order="" data-total="" style="background:#0F2B6B;color:#fff;border-color:#0F2B6B">
                QR
            </button>

            <form method="POST" action="{{ route('courier.logout') }}">
                @csrf
                <button type="submit" class="logout">Chiqish ↗</button>
            </form>
        </div>
    </header>

    @php
        $activeCount = $orders->whereNotIn('status', ['completed', 'cancelled'])->count();
        $completedCount = $orders->where('status', 'completed')->count();
        $allCount = $orders->count();

        $statusLabels = [
            'new' => 'Yangi buyurtma',
            'pending' => 'Yangi buyurtma',
            'accepted' => 'Qabul qilingan',
            'processing' => 'Tayyorlanmoqda',
            'ready' => '✓ Tayyor — kassadan oling',
            'on_the_way' => 'Yetkazilmoqda',
            'completed' => 'Yetkazildi',
            'cancelled' => 'Bekor qilingan',
        ];
    @endphp

    <section class="stats">
        <div class="stat">
            <div class="stat-label">Jami</div>
            <div class="stat-number">{{ $allCount }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">Faol</div>
            <div class="stat-number" id="courierStatActive">{{ $activeCount }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">Yetkazilgan</div>
            <div class="stat-number" id="courierStatDone">{{ $completedCount }}</div>
        </div>
    </section>

    @if(session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="notice error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="notice error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $earnDays = [];
        $maxEarn = 0;
        $todayEarn = 0;
        $yesterdayEarn = 0;
        $myDoneOrders = $orders->where('status', 'completed')->where('courier_id', auth()->id());
        for ($d = 6; $d >= 0; $d--) {
            $dt = now()->subDays($d);
            $dateKey = $dt->format('Y-m-d');
            $dayDone = $myDoneOrders->filter(fn($o) => $o->created_at && $o->created_at->format('Y-m-d') === $dateKey);
            $sum = (float) $dayDone->sum(fn($o) => (float) ($o->courier_pay ?? 0));
            if ($sum > $maxEarn) $maxEarn = $sum;
            if ($d === 0) $todayEarn = $sum;
            if ($d === 1) $yesterdayEarn = $sum;
            $earnDays[] = [
                'label' => $d === 0 ? 'Bugun' : $dt->format('d.m'),
                'sum' => $sum,
                'count' => $dayDone->count(),
                'is_today' => $d === 0,
            ];
        }
    @endphp

    <section class="earn-card" aria-label="Kunlik daromad shkalasi">
        <div class="earn-head">
            <div>
                <h3 class="earn-title">Kunlik daromad (oxirgi 7 kun)</h3>
                <div class="earn-sub">Yetkazilgan buyurtmalar bo‘yicha kuryer xizmat haqqi</div>
            </div>
            <div class="earn-totals">
                <span class="earn-today">Bugun: {{ number_format($todayEarn, 0, '.', ' ') }} so‘m</span>
                <span class="earn-yest">Kecha: {{ number_format($yesterdayEarn, 0, '.', ' ') }} so‘m</span>
            </div>
        </div>
        <div class="earn-bars">
            @foreach($earnDays as $ed)
                @php
                    $pct = $maxEarn > 0 ? max($ed['sum'] > 0 ? 12 : 4, (int) round(($ed['sum'] / $maxEarn) * 100)) : 4;
                    $shortVal = $ed['sum'] >= 1000 ? rtrim(rtrim(number_format($ed['sum'] / 1000, 1, '.', ''), '0'), '.') . 'k' : (string) ((int) $ed['sum']);
                @endphp
                <div class="earn-col {{ $ed['is_today'] ? 'is-today' : '' }} {{ $ed['sum'] <= 0 ? 'is-zero' : '' }}"
                     title="{{ $ed['label'] }}: {{ number_format($ed['sum'], 0, '.', ' ') }} so‘m ({{ $ed['count'] }} ta)">
                    <span class="earn-val">{{ $ed['sum'] > 0 ? $shortVal : '0' }}</span>
                    <div class="earn-bar-wrap">
                        <div class="earn-bar" style="height:{{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="earn-dates">
            @foreach($earnDays as $ed)
                <div class="earn-date {{ $ed['is_today'] ? 'is-today' : '' }}">{{ $ed['label'] }}</div>
            @endforeach
        </div>
    </section>

    <div class="section-heading">
        <h2>Buyurtmalar</h2>
        <span id="courierVisibleCount">{{ $allCount }} ta buyurtma · <strong style="color:var(--green)">● Jonli (har 5 s)</strong></span>
    </div>

    <div class="courier-filters" id="courierFilters">
        <div class="day-pills" role="tablist" aria-label="Kun bo‘yicha filtrlash">
            <button type="button" class="day-pill active" data-day-filter="today">Bugungi <span class="cnt" data-day-cnt="today">0</span></button>
            <button type="button" class="day-pill" data-day-filter="yesterday">Kechagi <span class="cnt" data-day-cnt="yesterday">0</span></button>
            <button type="button" class="day-pill" data-day-filter="all">Barchasi <span class="cnt" data-day-cnt="all">0</span></button>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="empty">
            <div class="empty-symbol">K</div>
            <h3>Hozircha buyurtma yo‘q</h3>
            <p>Admin sizga buyurtma biriktirganda, u shu yerda ko‘rinadi.</p>
        </div>
    @else
        <div class="orders">
            @foreach($orders as $order)
                @php
                    $status = $order->status ?? 'pending';
                    $statusLabel = $statusLabels[$status] ?? $status;
                    $mapUrl = null;
                    $mapEmbedUrl = null;
                    $hasCustomerCoordinates = is_numeric($order->latitude)
                        && is_numeric($order->longitude);
                    $yandexBase = 'https://' . 'yandex.com';

                    if ($hasCustomerCoordinates) {
                        // Yandex Maps'da to'g'ridan-to'g'ri borish yo'nalishini (marshrut) ochadi.
                        $destination = $order->latitude . ',' . $order->longitude;
                        $yandexLl = $order->longitude . ',' . $order->latitude;
                        $mapUrl = $yandexBase . '/maps/?rtext=~'
                            . rawurlencode($destination) . '&rtt=auto&z=17';
                        $mapEmbedUrl = $yandexBase . '/map-widget/v1/?ll='
                            . rawurlencode($yandexLl) . '&z=17&pt=' . rawurlencode($yandexLl . ',pm2rdm');
                    } elseif (!empty($order->address)) {
                        // GPS koordinatasi bo‘lmasa ham, manzil bo'yicha avtomatik yo'nalish ochiladi.
                        $mapUrl = $yandexBase . '/maps/?rtext=~'
                            . rawurlencode($order->address) . '&rtt=auto';
                        $mapEmbedUrl = $yandexBase . '/map-widget/v1/?text='
                            . rawurlencode($order->address) . '&z=16';
                    }

                    $elapsedLabel = '';
                    if ($order->created_at) {
                        $mins = (int) $order->created_at->diffInMinutes(now());
                        if ($mins < 1) {
                            $elapsedLabel = 'Hozirgina';
                        } elseif ($mins < 60) {
                            $elapsedLabel = $mins . ' daqiqa oldin';
                        } elseif ($mins < 1440) {
                            $hrs = intdiv($mins, 60);
                            $rem = $mins % 60;
                            $elapsedLabel = $hrs . ' soat' . ($rem > 0 ? ' ' . $rem . ' daq' : '') . ' oldin';
                        } else {
                            $elapsedLabel = intdiv($mins, 1440) . ' kun oldin';
                        }
                    }
                    $showUpdated = $order->created_at && $order->updated_at
                        && $order->created_at->diffInMinutes($order->updated_at) >= 1;
                    $dayBucket = 'older';
                    if ($order->created_at) {
                        if ($order->created_at->isToday()) {
                            $dayBucket = 'today';
                        } elseif ($order->created_at->isYesterday()) {
                            $dayBucket = 'yesterday';
                        }
                    }
                    $panelBucket = match ($status) {
                        'ready' => 'ready',
                        'on_the_way' => 'on_the_way',
                        'completed' => 'completed',
                        'cancelled' => 'cancelled',
                        default => 'new',
                    };
                @endphp

                <article class="order-card" data-order-id="{{ $order->id }}" data-order-number="#{{ $order->order_number ?? $order->id }}" data-status-url="{{ route('courier.orders.status', $order) }}" data-pay="{{ $order->payment_method ?? 'cash' }}" data-day="{{ $dayBucket }}" data-panel="{{ $panelBucket }}">
                    <div class="order-head">
                        <div>
                            <div class="order-number">
                                Buyurtma #{{ $order->order_number ?? $order->id }}
                            </div>
                            <div class="order-date">
                                📅 {{ optional($order->created_at)->format('d.m.Y') }} · 🕐 {{ optional($order->created_at)->format('H:i') }}@if($elapsedLabel) · <strong>{{ $elapsedLabel }}</strong>@endif
                            </div>
                        </div>

                        @if($order->courier_id === null && !in_array($status, ['completed', 'cancelled'], true))
                            @if($status === 'ready')
                                <span class="status ready">
                                    ✓ Tayyor · Bo‘sh — qabul qiling
                                </span>
                            @elseif($status === 'processing')
                                <span class="status processing">
                                    👨‍🍳 Tayyorlanmoqda · Bo‘sh
                                </span>
                            @else
                                <span class="status new" style="background:#FEF3C7;color:#92400E;border-color:#F59E0B">
                                    ⚡ Bo‘sh · {{ $statusLabel }}
                                </span>
                            @endif
                        @elseif(!in_array($status, ['completed', 'cancelled'], true))
                            <span class="status {{ $status }}">
                                ✓ Qabul qilingan · {{ $statusLabel }}
                            </span>
                        @else
                            <span class="status {{ $status }}">
                                {{ $statusLabel }}
                            </span>
                        @endif
                    </div>

                    <div class="order-body">
                        <div class="details-grid">
                            <div class="detail">
                                <div class="detail-label">Buyurtma berilgan vaqt</div>
                                <div class="detail-value">
                                    {{ optional($order->created_at)->format('d.m.Y · H:i') ?? '—' }}
                                    @if($showUpdated)
                                        <div style="font-size:11px;color:var(--muted);font-weight:500">
                                            Oxirgi holat: {{ $order->updated_at->format('d.m.Y · H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="detail">
                                <div class="detail-label">Mijoz</div>
                                <div class="detail-value">
                                    {{ $order->customer_name ?? 'Ko‘rsatilmagan' }}
                                </div>
                            </div>

                            <div class="detail">
                                <div class="detail-label">Telefon</div>
                                <div class="detail-value">
                                    @if($order->customer_phone)
                                        <a href="tel:{{ $order->customer_phone }}">
                                            {{ $order->customer_phone }}
                                        </a>
                                    @else
                                        Ko‘rsatilmagan
                                    @endif
                                </div>
                            </div>

                            <div class="detail">
                                <div class="detail-label">Yetkazish manzili</div>
                                <div class="detail-value">
                                    @if($mapUrl && $order->address)
                                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener"
                                           aria-label="Mijoz manziliga Yandex Maps’da yo‘nalish ochish">
                                            {{ $order->address }}
                                        </a>
                                    @elseif($mapUrl)
                                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener">
                                            {{ $order->latitude }}, {{ $order->longitude }}
                                        </a>
                                    @else
                                        Manzil ko‘rsatilmagan
                                    @endif
                                </div>
                            </div>

                            <div class="detail">
                                <div class="detail-label">Yetkazish turi</div>
                                <div class="detail-value">
                                    {{ ($order->delivery_type ?? '') === 'pickup' ? 'Olib ketish' : 'Yetkazib berish' }}
                                </div>
                            </div>

                            @if($order->distance_km)
                                <div class="detail">
                                    <div class="detail-label">Filial va masofa</div>
                                    <div class="detail-value">
                                        {{ $order->branch_name ?? 'Kulcha filiali' }} · <strong>{{ number_format((float) $order->distance_km, 2, '.', '') }} km</strong>
                                    </div>
                                </div>

                                <div class="detail">
                                    <div class="detail-label">Kuryer xizmat haqqi</div>
                                    <div class="detail-value" style="color:var(--green);font-weight:800">
                                        {{ number_format((float) ($order->courier_pay ?? 0), 0, '.', ' ') }} so‘m
                                        <span style="font-size:11px;color:var(--muted);font-weight:500">({{ number_format((int) ($siteSettings['courier_km_rate'] ?? 2500), 0, '.', ' ') }} so‘m/km)</span>
                                    </div>
                                </div>
                            @endif

                            @if($order->note)
                                <div class="detail">
                                    <div class="detail-label">Izoh</div>
                                    <div class="detail-value">{{ $order->note }}</div>
                                </div>
                            @endif

                            @if($order->payment_method)
                                <div class="detail">
                                    <div class="detail-label">To‘lov turi</div>
                                    <div class="detail-value">
                                        @switch($order->payment_method)
                                            @case('cash')
                                                Naqd pul
                                                @break
                                            @case('card')
                                                Karta
                                                @break
                                            @case('payme')
                                                Payme — QR kod
                                                @break
                                            @case('click')
                                                Click — QR kod
                                                @break
                                            @default
                                                {{ $order->payment_method }}
                                        @endswitch
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if($mapEmbedUrl)
                            <details class="map-accordion">
                                <summary>
                                    <span>🗺 Xaritada ko‘rish {{ $hasCustomerCoordinates ? '· ● Aniq GPS' : '' }}</span>
                                    <span style="font-size:10px;color:var(--muted)">Ochish ▾</span>
                                </summary>
                                <iframe
                                    src="{{ $mapEmbedUrl }}"
                                    title="Mijozning yetkazib berish manzili xaritada"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen>
                                </iframe>
                            </details>
                        @endif

                        @php
                            $courierDeliveryCost = (float) ($order->delivery_fee > 0 ? $order->delivery_fee : ($order->courier_pay ?? 0));
                            $grandWithCourier = (float) ($order->subtotal ?? 0) + $courierDeliveryCost;
                        @endphp

                        <div class="items-box">
                            <div class="items-title">BUYURTMA TARKIBI</div>

                            @forelse($order->items as $item)
                                <div class="item-row">
                                    <div class="item-name">
                                        {{ $item->product_name ?? $item->name ?? 'Mahsulot' }}
                                        × {{ $item->quantity ?? 1 }}
                                    </div>

                                    <div class="item-price">
                                        {{ number_format((float) ($item->total ?? (($item->price ?? 0) * ($item->quantity ?? 1))), 0, '.', ' ') }}
                                        so‘m
                                    </div>
                                </div>
                            @empty
                                <div class="item-name">Mahsulotlar topilmadi.</div>
                            @endforelse

                            @if($courierDeliveryCost > 0)
                                <div class="item-row">
                                    <div class="item-name" style="color:var(--green)">
                                        Yetkazib berish (kuryer)
                                    </div>
                                    <div class="item-price" style="color:var(--green)">
                                        {{ number_format($courierDeliveryCost, 0, '.', ' ') }} so‘m
                                    </div>
                                </div>
                            @endif

                            <div class="total-row">
                                <div class="total-label">JAMI TO‘LOV</div>
                                <div class="total-value">
                                    {{ number_format($grandWithCourier, 0, '.', ' ') }} so‘m
                                </div>
                            </div>
                        </div>

                        @php
                            $receiptData = [
                                'id' => $order->id,
                                'number' => $order->order_number ?? $order->id,
                                'date' => optional($order->created_at)->format('d.m.Y H:i'),
                                'customer' => $order->customer_name ?? '—',
                                'phone' => $order->customer_phone ?? '—',
                                'address' => $order->address ?? '',
                                'branch' => $order->branch_name ?? '',
                                'distance_km' => $order->distance_km ? (float) $order->distance_km : null,
                                'payment_method' => $order->payment_method ?? 'cash',
                                'subtotal' => (float) ($order->subtotal ?? 0),
                                'delivery_fee' => $courierDeliveryCost,
                                'total' => $grandWithCourier,
                                'items' => $order->items->map(fn($it) => [
                                    'name' => $it->product_name ?? $it->name ?? 'Mahsulot',
                                    'qty' => (int) ($it->quantity ?? 1),
                                    'total' => (float) ($it->total ?? (($it->price ?? 0) * ($it->quantity ?? 1))),
                                ])->values()->all(),
                            ];
                        @endphp

                        <div class="order-actions">
                            <div class="order-actions-main">
                                @if(!in_array($status, ['completed', 'cancelled'], true))
                                    @if($order->courier_id === null)
                                        <form method="POST"
                                              class="js-courier-status-form"
                                              action="{{ route('courier.orders.status', $order) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="claim">
                                            <button class="action-btn btn-done" type="submit">
                                                ✓ Buyurtmani qabul qilish
                                            </button>
                                        </form>
                                    @elseif($status !== 'on_the_way')
                                        <form method="POST"
                                              class="js-courier-status-form"
                                              data-confirm="Buyurtmani yetkazilmoqda deb belgilaysizmi?"
                                              action="{{ route('courier.orders.status', $order) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="on_the_way">
                                            <button class="action-btn btn-start" type="submit">
                                                → Yetkazilmoqda
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="action-btn btn-done js-open-complete"
                                                data-action="{{ route('courier.orders.status', $order) }}"
                                                data-order="#{{ $order->order_number ?? $order->id }}"
                                                data-total="{{ number_format($grandWithCourier, 0, '.', ' ') }} so‘m"
                                                data-pay="{{ $order->payment_method ?? 'cash' }}">
                                            ✓ Yetkazildi (To‘lovni belgilash)
                                        </button>
                                    @endif
                                @elseif($status === 'completed')
                                    <div class="finished">
                                        ✓ Yetkazildi ·
                                        @if($order->payment_method === 'click')
                                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3h-1M14 20h3M20 20h1"/></svg>QR-kod orqali to‘landi
                                        @elseif($order->payment_method === 'payme')
                                            💳 Payme orqali to‘landi
                                        @elseif($order->payment_method === 'card')
                                            💳 Karta orqali to‘landi
                                        @else
                                            💵 Naqd pul olindi
                                        @endif
                                    </div>
                                @else
                                    <div class="notice error" style="margin:0">Bu buyurtma bekor qilingan.</div>
                                @endif
                            </div>

                            <div class="order-actions-sub">
                                @if($mapUrl)
                                    <a class="action-btn btn-map"
                                       href="{{ $mapUrl }}"
                                       target="_blank"
                                       rel="noopener">
                                        ↗ Xarita
                                    </a>
                                @endif

                                <button type="button"
                                        class="action-btn btn-qr js-open-qr"
                                        data-order="#{{ $order->order_number ?? $order->id }}"
                                        data-total="{{ number_format($grandWithCourier, 0, '.', ' ') }} so‘m">
                                    ⊞ QR
                                </button>

                                <button type="button"
                                        class="action-btn btn-map js-open-receipt"
                                        data-order-id="{{ $order->id }}"
                                        data-receipt='@json($receiptData)'>
                                    🧾 Chek
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="filter-empty" id="courierFilterEmpty" hidden>Tanlangan kunda hozircha buyurtma yo‘q.</div>
    @endif

    <footer class="footer">
        KULCHA · Kuryer xizmati
    </footer>
</div>

@php
    $qrRel = $siteSettings['payment_qr'] ?? '';
    $qrUrl = '';
    if ($qrRel) {
        $qrUrl = asset('storage/' . $qrRel);
    } elseif (is_file(public_path('assets/images/payment-qr.png'))) {
        $qrUrl = asset('assets/images/payment-qr.png');
    } elseif (is_file(public_path('assets/images/payment-qr.jpg'))) {
        $qrUrl = asset('assets/images/payment-qr.jpg');
    }
    $qrIsPdf = $qrUrl && str_ends_with(strtolower($qrUrl), '.pdf');
@endphp
<div class="qr-modal" id="qrPayModal" aria-hidden="true">
    <div class="qr-card" role="dialog" aria-modal="true" aria-label="QR-kod bilan to‘lov">
        <button type="button" class="qr-close" id="qrPayClose" aria-label="Yopish">&times;</button>

        <div class="qr-amount-box" id="qrAmountBox" hidden>
            <small id="qrOrderLabel">Buyurtma</small>
            <strong id="qrTotalLabel">0 so‘m</strong>
        </div>

        <div class="qr-media" style="padding:0;border:0;background:transparent">
            @if($qrUrl && $qrIsPdf)
                <iframe src="{{ $qrUrl }}#toolbar=0&navpanes=0&view=FitH" title="To‘lov QR-kodi" style="height:520px;border-radius:14px"></iframe>
            @elseif($qrUrl)
                <img src="{{ $qrUrl }}" alt="Yagona QR-kod — YATT XAKIMOV ASQAR ORIF UGLI" style="border-radius:14px">
            @else
                <div style="padding:28px 16px;background:#fff;border-radius:14px;color:#3D342B;font-size:13.5px;line-height:1.6">
                    <strong>QR-kod rasmi hali yuklanmagan</strong><br>
                    Admin panel → <b>Sozlamalar</b> bo‘limidan 1-rasmdagi QR-kodni tanlab <b>Saqlash</b> bosing — shundan keyin xuddi 1-rasmdagidek to‘liq chiqadi.
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('qrPayModal');
        const closeBtn = document.getElementById('qrPayClose');
        const amtBox = document.getElementById('qrAmountBox');
        const ordLbl = document.getElementById('qrOrderLabel');
        const totLbl = document.getElementById('qrTotalLabel');
        function openQr(ord, tot) {
            if (tot) {
                amtBox.hidden = false;
                ordLbl.textContent = ord ? ('Buyurtma ' + ord + ' · To‘lov summasi') : 'To‘lov summasi';
                totLbl.textContent = tot;
            } else {
                amtBox.hidden = true;
            }
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }
        function closeQr() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        }
        document.querySelectorAll('.js-open-qr').forEach(btn => {
            btn.addEventListener('click', () => openQr(btn.dataset.order, btn.dataset.total));
        });
        closeBtn?.addEventListener('click', closeQr);
        modal?.addEventListener('click', e => { if (e.target === modal) closeQr(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal?.classList.contains('open')) closeQr(); });
    })();
</script>

<div class="qr-modal" id="receiptModal" aria-hidden="true">
    <div class="qr-card" role="dialog" aria-modal="true" aria-label="Buyurtma cheki" style="background:#fff;color:#111;max-width:380px;text-align:left;font-family:monospace">
        <button type="button" class="qr-close" id="receiptClose" aria-label="Yopish" style="background:#f1f5f9;color:#111">&times;</button>
        <div style="text-align:center;margin-bottom:10px">
            <h3 style="margin:0;font-size:20px;letter-spacing:.12em">KULCHA</h3>
            <div style="font-size:12px;color:#555;margin-top:2px">Jizzax · {{ $siteSettings['phone_primary'] ?? '+998 55 152 10 10' }}</div>
        </div>
        <hr style="border:0;border-top:1px dashed #999;margin:10px 0">
        <div id="receiptBody" style="font-size:13px;line-height:1.6"></div>
        <button type="button" id="receiptOpenQrBtn" class="action-btn btn-qr" style="width:100%;margin-top:12px;border-radius:10px;font-family:'DM Sans',sans-serif">
            ⊞ QR-kodni ko‘rsatish (Click / Payme)
        </button>
    </div>
</div>

<div class="qr-modal" id="completeOrderModal" aria-hidden="true">
    <div class="qr-card" role="dialog" aria-modal="true" aria-label="To‘lov turini tanlang" style="background:#fff;color:#1E1915;max-width:380px;text-align:left">
        <button type="button" class="qr-close" id="completeOrderClose" aria-label="Yopish" style="background:#f1f5f9;color:#111">&times;</button>
        <div style="font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#B8923F">Yakunlash</div>
        <h3 style="margin:4px 0 4px;font-family:'Playfair Display',serif;font-size:22px;color:#26211C">Mijoz qanday to‘lov qildi?</h3>
        <div id="completeOrderMeta" style="font-size:13px;color:#7A6D60;margin-bottom:14px"></div>
        <form method="POST" id="completeOrderForm" style="display:grid;gap:9px">
            @csrf
            <input type="hidden" name="status" value="completed">
            <button type="submit" name="payment_method" value="cash" class="action-btn btn-done" style="width:100%;border-radius:10px;font-size:13px">
                💵 Naqd pul oldim
            </button>
            <button type="submit" name="payment_method" value="click" class="action-btn btn-qr" style="width:100%;border-radius:10px;font-size:13px;background:#0284C7">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3h-1M14 20h3M20 20h1"/></svg>QR-kod orqali to‘landi
            </button>
            <button type="submit" name="payment_method" value="card" class="action-btn btn-start" style="width:100%;border-radius:10px;font-size:13px;background:#3730A3">
                💳 Payme / Karta orqali to‘ladi
            </button>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('receiptModal');
        const body = document.getElementById('receiptBody');
        const closeBtn = document.getElementById('receiptClose');
        const qrFromReceiptBtn = document.getElementById('receiptOpenQrBtn');
        const fmt = n => Math.round(Number(n) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + " so'm";
        const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        const payLabel = m => ({ cash: 'Naqd pul', click: 'Click', payme: 'Payme', card: 'Karta' }[m] || m || 'Naqd pul');
        let lastReceiptOrder = null;

        function closeR() { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); }
        function openReceiptFromBtn(btn) {
            let d = {};
            try { d = JSON.parse(btn.dataset.receipt || '{}'); } catch (_) {}
            lastReceiptOrder = d;
            const rows = (d.items || []).map(it =>
                '<div style="display:flex;justify-content:space-between;gap:8px"><span>' + esc(it.name) + ' × ' + it.qty + '</span><strong>' + fmt(it.total) + '</strong></div>'
            ).join('');
            body.innerHTML =
                '<div><strong>Buyurtma:</strong> #' + esc(d.number) + (d.id ? ' (ID: ' + esc(d.id) + ')' : '') + '</div>' +
                '<div><strong>Sana:</strong> ' + esc(d.date) + '</div>' +
                '<div><strong>Mijoz:</strong> ' + esc(d.customer) + '</div>' +
                '<div><strong>Tel:</strong> ' + esc(d.phone) + '</div>' +
                (d.address ? '<div><strong>Manzil:</strong> ' + esc(d.address) + '</div>' : '') +
                (d.branch ? '<div><strong>Filial:</strong> ' + esc(d.branch) + (d.distance_km ? ' (' + Number(d.distance_km).toFixed(2) + ' km)' : '') + '</div>' : '') +
                '<div><strong>To‘lov turi:</strong> ' + esc(payLabel(d.payment_method)) + '</div>' +
                '<hr style="border:0;border-top:1px dashed #999;margin:10px 0">' +
                rows +
                (d.delivery_fee > 0 ? '<div style="display:flex;justify-content:space-between;gap:8px;margin-top:4px"><span>Yetkazib berish (kuryer)</span><strong>' + fmt(d.delivery_fee) + '</strong></div>' : '') +
                '<hr style="border:0;border-top:1px dashed #999;margin:10px 0">' +
                '<div style="display:flex;justify-content:space-between;font-size:15px;font-weight:800"><span>JAMI (Click/QR):</span><span>' + fmt(d.total) + '</span></div>' +
                '<div style="text-align:center;margin-top:10px;font-size:12px;color:#555">Xaridingiz uchun rahmat!</div>';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }

        document.querySelectorAll('.js-open-receipt').forEach(btn => {
            btn.addEventListener('click', () => openReceiptFromBtn(btn));
        });
        qrFromReceiptBtn?.addEventListener('click', () => {
            closeR();
            if (!lastReceiptOrder) return;
            const qrBtn = document.querySelector('.js-open-qr[data-order="#' + lastReceiptOrder.number + '"]') || document.querySelector('.js-open-qr');
            if (qrBtn) {
                qrBtn.dataset.order = '#' + lastReceiptOrder.number;
                qrBtn.dataset.total = fmt(lastReceiptOrder.total);
                qrBtn.click();
            }
        });
        closeBtn?.addEventListener('click', closeR);
        modal?.addEventListener('click', e => { if (e.target === modal) closeR(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal?.classList.contains('open')) closeR(); });

        // Kuryer buyurtmani "Yetkazildi" deb yakunlagach mijoz chekini avtomatik ochish
        const completedOrderId = @json(session('completed_order_id'));
        if (completedOrderId) {
            const targetBtn = document.querySelector('.js-open-receipt[data-order-id="' + completedOrderId + '"]');
            if (targetBtn) setTimeout(() => openReceiptFromBtn(targetBtn), 120);
        }

        // Yetkazildi -> To'lov turini tanlash modali (delegatsiya orqali dinamik tugmalarda ham ishlaydi)
        const compModal = document.getElementById('completeOrderModal');
        const compForm = document.getElementById('completeOrderForm');
        const compMeta = document.getElementById('completeOrderMeta');
        const compClose = document.getElementById('completeOrderClose');
        let activeCompleteCard = null;
        function closeComp() { compModal?.classList.remove('open'); compModal?.setAttribute('aria-hidden', 'true'); }
        document.addEventListener('click', e => {
            const btn = e.target.closest('.js-open-complete');
            if (!btn || !compModal || !compForm) return;
            activeCompleteCard = btn.closest('.order-card');
            compForm.action = btn.dataset.action || '';
            compForm.dataset.orderId = activeCompleteCard?.dataset.orderId || '';
            if (compMeta) {
                compMeta.innerHTML = 'Buyurtma <strong>' + esc(btn.dataset.order) + '</strong> · Jami: <strong>' + esc(btn.dataset.total) + '</strong>';
            }
            compModal.classList.add('open');
            compModal.setAttribute('aria-hidden', 'false');
        });
        window.kulchaOpenReceiptById = function (oid) {
            const targetBtn = document.querySelector('.js-open-receipt[data-order-id="' + oid + '"]');
            if (targetBtn) openReceiptFromBtn(targetBtn);
        };
        window.kulchaCloseCompleteModal = closeComp;
        window.kulchaGetActiveCompleteCard = () => activeCompleteCard;
        compClose?.addEventListener('click', closeComp);
        compModal?.addEventListener('click', e => { if (e.target === compModal) closeComp(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && compModal?.classList.contains('open')) closeComp(); });

        // Faqat Bugungi / Kechagi / Barchasi filtri
        const cards = Array.from(document.querySelectorAll('.order-card[data-day]'));
        const dayBtns = Array.from(document.querySelectorAll('[data-day-filter]'));
        const emptyBox = document.getElementById('courierFilterEmpty');
        const visLbl = document.getElementById('courierVisibleCount');

        let activeDay = 'today';
        try {
            const sd = sessionStorage.getItem('kulcha-courier-day');
            if (sd && ['today', 'yesterday', 'all'].includes(sd)) activeDay = sd;
        } catch (_) {}

        function matchesDay(card, day) {
            return day === 'all' || card.dataset.day === day;
        }

        function applyCourierFilters() {
            ['today', 'yesterday', 'all'].forEach(d => {
                const el = document.querySelector('[data-day-cnt="' + d + '"]');
                if (el) el.textContent = cards.filter(c => matchesDay(c, d)).length;
            });

            let shown = 0;
            cards.forEach(c => {
                const vis = matchesDay(c, activeDay);
                c.hidden = !vis;
                if (vis) shown++;
            });

            dayBtns.forEach(b => b.classList.toggle('active', b.dataset.dayFilter === activeDay));
            if (emptyBox) emptyBox.hidden = shown > 0;
            if (visLbl) visLbl.innerHTML = shown + ' ta buyurtma · <strong style="color:var(--green)">● Jonli (har 5 s)</strong>';
        }

        dayBtns.forEach(b => b.addEventListener('click', () => {
            activeDay = b.dataset.dayFilter;
            try { sessionStorage.setItem('kulcha-courier-day', activeDay); } catch (_) {}
            applyCourierFilters();
        }));
        applyCourierFilters();
    })();
</script>

<script>
    // Reloadsiz (0-reload) AJAX orqali buyurtma holatini joyida yangilash
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        let toastEl = null;
        let toastTimer = null;

        function showCourierToast(msg, isError) {
            if (!toastEl) {
                toastEl = document.createElement('div');
                toastEl.style.cssText = 'position:fixed;left:50%;bottom:20px;transform:translateX(-50%) translateY(16px);z-index:10050;padding:11px 18px;border-radius:999px;font-size:13px;font-weight:700;box-shadow:0 14px 34px rgba(24,14,8,.28);opacity:0;transition:opacity .22s ease,transform .22s ease;pointer-events:none;max-width:calc(100vw - 28px);text-align:center';
                document.body.appendChild(toastEl);
            }
            toastEl.textContent = msg;
            toastEl.style.background = isError ? '#8E2A1E' : '#1E3A1E';
            toastEl.style.color = '#FFFDF9';
            requestAnimationFrame(() => {
                toastEl.style.opacity = '1';
                toastEl.style.transform = 'translateX(-50%) translateY(0)';
            });
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toastEl.style.opacity = '0';
                toastEl.style.transform = 'translateX(-50%) translateY(16px)';
            }, 2800);
        }

        function escAttr(s) {
            return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        function renderFinishedHtml(payMethod) {
            if (payMethod === 'click') {
                return '<div class="finished">✓ Yetkazildi · <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3h-1M14 20h3M20 20h1"/></svg>QR-kod orqali to‘landi</div>';
            }
            if (payMethod === 'payme') return '<div class="finished">✓ Yetkazildi · 💳 Payme orqali to‘landi</div>';
            if (payMethod === 'card') return '<div class="finished">✓ Yetkazildi · 💳 Karta orqali to‘landi</div>';
            return '<div class="finished">✓ Yetkazildi · 💵 Naqd pul olindi</div>';
        }

        async function submitStatusAjax(url, payload, onBusy, onDone) {
            onBusy?.();
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) {
                    showCourierToast(data.message || 'Xatolik yuz berdi, qayta urinib ko‘ring.', true);
                    return null;
                }
                if (typeof window.kulchaSyncCourierSig === 'function') {
                    window.kulchaSyncCourierSig();
                }
                showCourierToast(data.message || 'Holat yangilandi!', false);
                return data;
            } catch (_) {
                showCourierToast('Server bilan bog‘lanib bo‘lmadi.', true);
                return null;
            } finally {
                onDone?.();
            }
        }

        // 1) Buyurtmani qabul qilish (claim) va Yetkazilmoqda (on_the_way) — 0-reload
        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.js-courier-status-form');
            if (!form) return;
            e.preventDefault();
            if (form.dataset.busy === '1') return;

            const confirmMsg = form.dataset.confirm;
            if (confirmMsg && !confirm(confirmMsg)) return;

            const card = form.closest('.order-card');
            const btn = form.querySelector('button[type="submit"]');
            const nextStatus = form.querySelector('input[name="status"]')?.value || '';
            const origText = btn ? btn.textContent : '';

            form.dataset.busy = '1';
            const data = await submitStatusAjax(
                form.action,
                { status: nextStatus },
                () => {
                    if (btn) { btn.disabled = true; btn.style.opacity = '.65'; btn.textContent = 'Saqlanmoqda...'; }
                },
                () => {
                    form.dataset.busy = '0';
                    if (btn && btn.isConnected) { btn.disabled = false; btn.style.opacity = ''; btn.textContent = origText; }
                }
            );

            if (!data || !card) return;
            const badge = card.querySelector('.order-head .status');
            const mainBox = card.querySelector('.order-actions-main');
            const actionUrl = card.dataset.statusUrl || form.action;
            const orderNum = card.dataset.orderNumber || '';
            const orderTotal = card.querySelector('.total-value')?.textContent?.trim() || card.querySelector('.js-open-qr')?.dataset.total || '';
            const payVal = card.dataset.pay || 'cash';

            if (nextStatus === 'claim') {
                if (badge) {
                    badge.className = 'status ' + data.status;
                    badge.removeAttribute('style');
                    badge.textContent = '✓ Qabul qilingan · ' + (data.status_label || data.status);
                }
                card.dataset.panel = data.status;
                if (mainBox) {
                    mainBox.innerHTML =
                        '<form method="POST" class="js-courier-status-form" data-confirm="Buyurtmani yetkazilmoqda deb belgilaysizmi?" action="' + escAttr(actionUrl) + '">' +
                        '<input type="hidden" name="status" value="on_the_way">' +
                        '<button class="action-btn btn-start" type="submit">→ Yetkazilmoqda</button>' +
                        '</form>';
                }
            } else if (nextStatus === 'on_the_way') {
                if (badge) {
                    badge.className = 'status on_the_way';
                    badge.removeAttribute('style');
                    badge.textContent = '✓ Qabul qilingan · Yetkazilmoqda';
                }
                card.dataset.panel = 'on_the_way';
                if (mainBox) {
                    mainBox.innerHTML =
                        '<button type="button" class="action-btn btn-done js-open-complete" ' +
                        'data-action="' + escAttr(actionUrl) + '" ' +
                        'data-order="' + escAttr(orderNum) + '" ' +
                        'data-total="' + escAttr(orderTotal) + '" ' +
                        'data-pay="' + escAttr(payVal) + '">' +
                        '✓ Yetkazildi (To‘lovni belgilash)</button>';
                }
            }
        });

        // 2) Yetkazildi (To'lov turini belgilash modali) — 0-reload
        const compForm = document.getElementById('completeOrderForm');
        if (compForm) {
            let chosenPay = 'cash';
            compForm.querySelectorAll('button[name="payment_method"]').forEach(b => {
                b.addEventListener('click', () => { chosenPay = b.value || 'cash'; });
            });
            compForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (compForm.dataset.busy === '1') return;
                const payMethod = e.submitter?.value || chosenPay || 'cash';
                const btns = compForm.querySelectorAll('button[type="submit"]');
                compForm.dataset.busy = '1';
                const data = await submitStatusAjax(
                    compForm.action,
                    { status: 'completed', payment_method: payMethod },
                    () => { btns.forEach(b => { b.disabled = true; b.style.opacity = '.65'; }); },
                    () => { compForm.dataset.busy = '0'; btns.forEach(b => { b.disabled = false; b.style.opacity = ''; }); }
                );
                if (!data) return;
                if (typeof window.kulchaCloseCompleteModal === 'function') window.kulchaCloseCompleteModal();
                const card = (typeof window.kulchaGetActiveCompleteCard === 'function' ? window.kulchaGetActiveCompleteCard() : null)
                    || document.querySelector('.order-card[data-order-id="' + data.order_id + '"]');
                if (card) {
                    const badge = card.querySelector('.order-head .status');
                    if (badge) {
                        badge.className = 'status completed';
                        badge.removeAttribute('style');
                        badge.textContent = 'Yetkazildi';
                    }
                    card.dataset.panel = 'completed';
                    const mainBox = card.querySelector('.order-actions-main');
                    if (mainBox) mainBox.innerHTML = renderFinishedHtml(data.payment_method || payMethod);
                }
                const actEl = document.getElementById('courierStatActive');
                const doneEl = document.getElementById('courierStatDone');
                if (actEl) actEl.textContent = String(Math.max(0, (parseInt(actEl.textContent, 10) || 0) - 1));
                if (doneEl) doneEl.textContent = String((parseInt(doneEl.textContent, 10) || 0) + 1);
                if (typeof window.kulchaOpenReceiptById === 'function' && data.order_id) {
                    setTimeout(() => window.kulchaOpenReceiptById(data.order_id), 150);
                }
            });
        }
    })();

    // Jonli avtomatik yangilanish (har 5 s), ovozli signal (har 15 s), miltillovchi sarlavha va Desktop xabar
    (function () {
        const pollUrl = @json(route('courier.poll'));
        const soundBtn = document.getElementById('courierSoundToggleBtn');
        const baseTitle = document.title;
        let soundOn = localStorage.getItem('kulcha-courier-sound') !== 'off';
        let audioCtx = null;
        let lastSig = null;
        let readyCount = {{ (int) $orders->where('status', 'ready')->count() }};
        let pendingCount = {{ (int) $orders->whereIn('status', ['processing', 'ready'])->count() }};
        let blinkFlip = false;

        function ensureAudio() {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return null;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') {
                audioCtx.resume().catch(() => {});
            }
            return audioCtx;
        }

        @php
            $cSndRel = $siteSettings['order_sound_file'] ?? '';
            $cSndCafRel = $cSndRel ? preg_replace('/\.ogg$/i', '.caf', $cSndRel) : '';
            $cSndCafUrl = ($cSndRel && str_ends_with(strtolower($cSndRel), '.ogg') && is_file(storage_path('app/public/' . $cSndCafRel)))
                ? asset('storage/' . $cSndCafRel)
                : '';
        @endphp
        const soundCfg = {
            type: @json($siteSettings['order_sound_type'] ?? 'chime'),
            text: @json($siteSettings['order_sound_text'] ?? 'Yangi buyurtma!'),
            url: @json($cSndRel ? asset('storage/' . $cSndRel) : ''),
            cafUrl: @json($cSndCafUrl),
        };

        function pickPlayableAudioUrl(cfg) {
            if (!cfg.url) return '';
            if (cfg.cafUrl && /\.ogg(\?|$)/i.test(cfg.url)) {
                const probe = document.createElement('audio');
                if (!probe.canPlayType || !probe.canPlayType('audio/ogg; codecs="opus"')) {
                    return cfg.cafUrl;
                }
            }
            return cfg.url;
        }

        function playToneSet(notes, type = 'sine', vol = 0.18, gap = 0.12, dur = 0.24) {
            const ctx = ensureAudio();
            if (!ctx) return;
            const now = ctx.currentTime;
            notes.forEach((freq, idx) => {
                try {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = type;
                    osc.frequency.setValueAtTime(freq, now + idx * gap);
                    gain.gain.setValueAtTime(0.0001, now + idx * gap);
                    gain.gain.exponentialRampToValueAtTime(vol, now + idx * gap + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * gap + dur);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * gap);
                    osc.stop(now + idx * gap + dur + 0.02);
                } catch (_) {}
            });
        }

        function playChime() {
            if (!soundOn) return;
            const customUrl = pickPlayableAudioUrl(soundCfg);
            if (soundCfg.type === 'custom' && customUrl) {
                try {
                    const a = new Audio(customUrl);
                    a.volume = 1;
                    a.play().catch(() => playToneSet([659.25, 880, 1046.5]));
                    return;
                } catch (_) {}
            }
            if (soundCfg.type === 'bell') {
                playToneSet([1046.5, 1318.5, 1046.5, 1318.5], 'triangle', 0.24, 0.16, 0.28);
                return;
            }
            if (soundCfg.type === 'voice') {
                playToneSet([880, 1174.66], 'sine', 0.14, 0.1, 0.18);
                if ('speechSynthesis' in window) {
                    try {
                        window.speechSynthesis.cancel();
                        const spoken = (soundCfg.text || 'Yangi buyurtma!').trim();
                        const u = new SpeechSynthesisUtterance(spoken);
                        u.lang = /[А-Яа-яЁё]/.test(spoken) ? 'ru-RU' : 'uz-UZ';
                        u.rate = 0.78;
                        u.volume = 1;
                        window.speechSynthesis.speak(u);
                    } catch (_) {}
                }
                return;
            }
            playToneSet([659.25, 880, 1046.5]);
        }

        function renderSoundBtn() {
            if (!soundBtn) return;
            if (soundOn) {
                soundBtn.textContent = '🔔 Ovoz: Yoniq';
                soundBtn.style.background = '#EAF1E5';
                soundBtn.style.color = '#2E5125';
                soundBtn.style.borderColor = '#C6DFBA';
            } else {
                soundBtn.textContent = '🔕 Ovoz: O‘chiq';
                soundBtn.style.background = '#FFFFFF';
                soundBtn.style.color = '#7A6D60';
                soundBtn.style.borderColor = '#DDD0B8';
            }
        }

        renderSoundBtn();

        soundBtn?.addEventListener('click', () => {
            soundOn = !soundOn;
            localStorage.setItem('kulcha-courier-sound', soundOn ? 'on' : 'off');
            renderSoundBtn();
            if (soundOn) {
                playChime();
                if ('Notification' in window && Notification.permission === 'default') {
                    Notification.requestPermission().catch(() => {});
                }
            }
        });

        document.addEventListener('pointerdown', () => { if (soundOn) ensureAudio(); }, { once: true });

        function notifyDesktop(title, body) {
            if (!('Notification' in window) || Notification.permission !== 'granted') return;
            try {
                new Notification(title, { body });
            } catch (_) {}
        }

        function modalOpen() {
            return Boolean(
                document.getElementById('qrPayModal')?.classList.contains('open') ||
                document.getElementById('receiptModal')?.classList.contains('open')
            );
        }

        async function check(silentSync) {
            try {
                const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const d = await res.json();
                const prevReady = readyCount;
                readyCount = Number(d.ready_count || 0);
                pendingCount = Number(d.pending_count || 0);

                if (silentSync || lastSig === null) {
                    if (d.signature) lastSig = d.signature;
                } else if (d.signature && d.signature !== lastSig) {
                    lastSig = d.signature;
                    playChime();
                    if (readyCount > prevReady) {
                        notifyDesktop('Kulcha Kuryer — Buyurtma tayyor!', 'Kassadan olib yetkazib berishingiz mumkin.');
                    } else {
                        notifyDesktop('Kulcha Kuryer — Yangi buyurtma!', 'Kuryer panelingizda yangilanish bor.');
                    }
                    if (!modalOpen()) {
                        setTimeout(() => location.reload(), 650);
                    }
                }
            } catch (_) {}
        }

        window.kulchaSyncCourierSig = () => check(true);

        check(false);
        setInterval(() => check(false), 5000);

        // Tayyor yoki kutilayotgan buyurtma bor paytda har 15 soniyada eslatma signali
        setInterval(() => {
            if (readyCount > 0 || pendingCount > 0) {
                playChime();
            }
        }, 15000);

        // Sarlavha doim sokin va tartibli qoladi (miltillash olib tashlangan)
        document.title = baseTitle;
    })();

  // Global double-click himoyasi (oddiy formalarda 2 marta bosilishni bloklash)
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form || form.tagName !== 'FORM' || e.defaultPrevented) return;
    if (form.classList.contains('js-courier-status-form') || form.id === 'completeOrderForm') return;
    if (form.dataset.submitting === '1') {
      e.preventDefault();
      return;
    }
    form.dataset.submitting = '1';
    const btns = form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
    btns.forEach(b => { b.disabled = true; b.style.opacity = '0.72'; });
    setTimeout(() => {
      form.dataset.submitting = '0';
      btns.forEach(b => { b.disabled = false; b.style.opacity = ''; });
    }, 6000);
  });

</script>
<script>
(function () {
    if (!navigator.geolocation) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const hasTrip = {{ $orders->where('status', 'on_the_way')->count() > 0 ? 'true' : 'false' }};
    if (!hasTrip) return;
    const send = (pos) => {
        fetch(@json(route('courier.location')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude })
        }).catch(() => {});
    };
    navigator.geolocation.getCurrentPosition(send, () => {}, { enableHighAccuracy: true, maximumAge: 10000 });
    navigator.geolocation.watchPosition(send, () => {}, { enableHighAccuracy: true, maximumAge: 10000 });
})();
</script>

</body>
</html>