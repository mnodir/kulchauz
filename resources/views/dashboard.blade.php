<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light only">
<meta name="darkreader-lock">
<meta name="theme-color" content="#F7F2E8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kulcha — Admin panel</title>
<link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
<link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="{{ asset('assets/js/lucide-0.462.0.min.js') }}" defer onload="window.lucide&&window.lucide.createIcons()"></script>
<style>
:root{
  color-scheme:light only;
  --cream:#F6F0E4; --bg:#F6F0E4; --surface:#FFFFFF; --line:#DDD0B8; --line-soft:#EFE6D4;
  --ink:#26211C; --text:#3D342B; --muted:#7A6D60;
  --amber:#B8923F; --amber-soft:#F1E6CB; --amber-deep:#8A6A22;
  --brown:#6B4A32; --side:#1E1915; --red:#8E2A1E; --red-soft:#F5E4DF;
  --green:#4F6B45; --green-soft:#E6EBDD;
  --r-lg:0; --r-md:0; --r-sm:0;
  --sidebar:264px;
  --shadow:none;
  --f-head:'Playfair Display',Georgia,serif; --f-body:'DM Sans',system-ui,sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{background:var(--bg);color:var(--text);font:500 14px/1.5 var(--f-body)}
button,input,select,textarea{font:inherit;color:inherit}
button{cursor:pointer}
a.primary-btn,a.secondary-btn,a.nav-item{text-decoration:none}
svg{flex:none}
:focus-visible{outline:2px solid var(--amber);outline-offset:2px}

/* Sidebar */
.sidebar{width:var(--sidebar);height:100vh;height:100dvh;position:fixed;inset:0 auto 0 0;background:var(--side);padding:max(24px,env(safe-area-inset-top)) 16px max(20px,env(safe-area-inset-bottom));display:flex;flex-direction:column;z-index:30;overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch}
.logo{display:flex;align-items:center;gap:12px;padding:0 10px;margin-bottom:32px}
.logo-icon{width:42px;height:42px;border-radius:var(--r-md);background:var(--amber);color:var(--brown);display:grid;place-items:center;font:800 24px/1 var(--f-head)}
.logo-name{font:800 22px/1.1 var(--f-head);color:var(--cream)}
.logo small{display:block;font-size:11px;font-weight:600;color:rgba(255,246,229,.5);letter-spacing:.04em;margin-top:2px}
.nav-label{color:rgba(255,246,229,.4);font-size:12px;font-weight:700;padding:0 12px;margin:20px 0 8px}
.nav-item{position:relative;display:flex;align-items:center;gap:12px;width:100%;height:44px;padding:0 12px;margin-bottom:2px;border:0;border-radius:var(--r-sm);background:transparent;color:rgba(255,246,229,.68);text-align:left;font-size:14px;font-weight:600;transition:background .15s,color .15s}
.nav-item svg{width:19px;height:19px}
.nav-item:hover{background:rgba(255,246,229,.07);color:var(--cream)}
.nav-item.active{background:rgba(245,163,26,.16);color:var(--amber);font-weight:700}
.nav-item.active::before{content:"";position:absolute;left:-16px;top:10px;bottom:10px;width:4px;border-radius:0 4px 4px 0;background:var(--amber)}
.nav-count{margin-left:auto;min-width:24px;height:22px;padding:0 7px;display:grid;place-items:center;border-radius:11px;background:var(--amber);color:var(--brown);font-size:12px;font-weight:800}
.sidebar-bottom{margin-top:auto;padding-top:12px}
.admin-card{display:flex;align-items:center;gap:12px;margin-top:14px;padding:12px;border-radius:var(--r-md);background:rgba(255,246,229,.07)}
.avatar{width:38px;height:38px;border-radius:50%;background:var(--amber-soft);color:var(--brown);display:grid;place-items:center;font:800 15px var(--f-head);flex:none}
.admin-info{min-width:0}
.admin-info strong{display:block;font-size:14px;font-weight:700;color:var(--cream);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.admin-info span{font-size:12px;color:rgba(255,246,229,.5)}

/* Topbar */
.main{margin-left:var(--sidebar);min-height:100vh}
.topbar{height:72px;background:rgba(251,246,236,.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 36px;position:sticky;top:0;z-index:10}
.page-title{font:700 20px/1.2 var(--f-head);color:var(--ink)}
.top-left{display:flex;align-items:center;gap:14px}
.top-right{display:flex;align-items:center;gap:14px}
.search{display:flex;align-items:center;gap:10px;height:42px;width:280px;padding:0 14px;background:var(--surface);border:1px solid var(--line);border-radius:var(--r-md);color:var(--muted);transition:border-color .15s,box-shadow .15s}
.search:focus-within{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,163,26,.18)}
.search svg{width:17px;height:17px}
.search input{border:0;outline:0;background:transparent;width:100%;font-size:14px}
.search input::placeholder{color:var(--muted)}
.top-icon,.menu-toggle{width:42px;height:42px;display:grid;place-items:center;border:1px solid var(--line);border-radius:var(--r-md);background:var(--surface);color:var(--text)}
.top-icon:hover,.menu-toggle:hover{background:var(--amber-soft)}
.top-icon svg,.menu-toggle svg{width:19px;height:19px}
.menu-toggle{display:none}
.mobile-overlay{display:none;position:fixed;inset:0;background:rgba(43,20,9,.45);z-index:25;touch-action:none;overscroll-behavior:none}
body.sidebar-open{overflow:hidden;position:fixed;left:0;right:0;width:100%}

/* Content */
.content{padding:32px 36px 48px;max-width:1520px;margin:auto}
.welcome,.section-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}
.welcome h2,.section-heading h2{font:700 26px/1.2 var(--f-head);color:var(--ink)}
.welcome p,.section-heading p{font-size:14px;color:var(--muted);margin-top:4px}
.date{height:40px;display:flex;align-items:center;padding:0 16px;background:var(--surface);border:1px solid var(--line);border-radius:var(--r-md);font-size:13px;font-weight:600;color:var(--text)}

.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:24px}
.stat{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);padding:20px;box-shadow:var(--shadow)}
.stat-top{display:flex;justify-content:space-between;align-items:center;gap:12px}
.stat-label{font-size:14px;color:var(--muted);font-weight:600}
.stat-icon{width:42px;height:42px;border-radius:var(--r-md);display:grid;place-items:center;background:var(--amber-soft);color:var(--amber-deep)}
.stat-icon svg{width:20px;height:20px}
.stats .stat:nth-child(2) .stat-icon{background:var(--red-soft);color:var(--red)}
.stats .stat:nth-child(3) .stat-icon{background:#F3E8E2;color:var(--brown)}
.stats .stat:nth-child(4) .stat-icon{background:var(--green-soft);color:var(--green)}
.stat-number{font:700 30px/1.1 var(--f-head);color:var(--ink);margin:16px 0 6px}
.stat-number small{font:600 14px var(--f-body);color:var(--muted)}
.stat-bottom{font-size:13px;color:var(--muted)}

.grid-main{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:20px;align-items:start}
.grid-main>div{display:flex;flex-direction:column;gap:20px;min-width:0}
.panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--r-lg);padding:24px;box-shadow:var(--shadow)}
.page>.panel+.panel{margin-top:20px}
.panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px}
.panel-head h3{font:700 17px/1.3 var(--f-head);color:var(--ink)}
.panel-head p{font-size:13px;color:var(--muted);margin-top:2px}
.panel-head>svg{color:var(--amber-deep)}
.link-btn{border:0;background:transparent;color:var(--amber-deep);font-size:13px;font-weight:700;padding:4px 0}
.link-btn:hover{color:var(--brown);text-decoration:underline}

.chart{height:210px;display:flex;align-items:flex-end;gap:14px;padding-top:12px;border-bottom:1px solid var(--line-soft)}
.chart-col{flex:1;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:10px}
.chart-bar{width:100%;max-width:44px;min-height:6px;border-radius:8px 8px 3px 3px;background:#F8E4BC;transition:background .15s}
.chart-bar:hover{background:#F2C468}
.chart-bar.current{background:var(--amber)}
.chart-col span{font-size:12px;font-weight:600;color:var(--muted);transform:translateY(24px);height:0}
.chart{margin-bottom:28px}

.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:480px}
th{text-align:left;color:var(--muted);font-size:12px;font-weight:700;padding:0 12px 12px;border-bottom:1px solid var(--line);white-space:nowrap}
td{padding:14px 12px;border-bottom:1px solid var(--line-soft);font-size:14px;vertical-align:middle}
tbody tr:last-child td{border-bottom:0}
tbody tr:hover td{background:#FFFBF3}
td strong{font-weight:700;color:var(--ink)}
.status{display:inline-flex;align-items:center;height:26px;padding:0 10px;border-radius:13px;font-size:12px;font-weight:700;white-space:nowrap}
.status.pending{background:var(--amber-soft);color:var(--amber-deep)}
.status.completed{background:var(--green-soft);color:var(--green)}
.status.cancelled{background:var(--red-soft);color:var(--red)}
.status.processing{background:#F3E8E2;color:var(--brown)}
.product-img{width:44px;height:44px;border-radius:var(--r-sm);object-fit:cover;background:var(--cream);border:1px solid var(--line);flex:none}
.product-cell{display:flex;align-items:center;gap:12px}
.empty{padding:40px 16px;text-align:center;color:var(--muted);font-size:14px}
td.empty{display:table-cell}

.user-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line-soft)}
.user-row:first-of-type{padding-top:0}
.user-row strong{display:block;font-size:14px;color:var(--ink)}
.user-row span{font-size:13px;color:var(--muted)}

.page{display:none}
.page.active{display:block}
.primary-btn,.secondary-btn,.danger-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:42px;padding:0 18px;border-radius:var(--r-md);font-size:14px;font-weight:700;transition:background .15s,border-color .15s}
.primary-btn svg{width:17px;height:17px}
.primary-btn{border:0;background:var(--amber);color:var(--brown)}
.primary-btn:hover{background:#E69607}
.secondary-btn{border:1px solid var(--line);background:var(--surface);color:var(--text)}
.secondary-btn:hover{background:var(--cream);border-color:#E6D6B8}
.danger-btn{height:36px;padding:0 14px;font-size:13px;border:1px solid #F1C9C4;background:var(--red-soft);color:var(--red)}
.danger-btn:hover{background:var(--red);color:#fff;border-color:var(--red)}
.muted-note{font-size:13px;color:var(--muted)}

.filters{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap}
.filters input,.filters select,.field input,.field select,.field textarea{width:100%;height:44px;padding:0 14px;border:1px solid var(--line);border-radius:var(--r-md);background:var(--surface);outline:none;font-size:14px;transition:border-color .15s,box-shadow .15s}
.filters input:focus,.filters select:focus,.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,163,26,.18)}
.filters input{max-width:300px}
.filters select{max-width:200px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.field label{display:block;font-size:13px;font-weight:700;color:var(--ink);margin-bottom:8px}
.field.full{grid-column:1/-1}
.field textarea{height:auto;min-height:120px;padding:12px 14px;resize:vertical}
.field input[type=file]{padding:9px 12px;height:auto;min-height:44px}
.form-actions{display:flex;gap:12px;margin-top:24px}
.alert{padding:14px 18px;border-radius:var(--r-md);margin-bottom:20px;font-weight:600}
.alert.ok{background:var(--green-soft);color:#14663F}
.alert.err{background:var(--red-soft);color:var(--red)}
.pagination-wrap{margin-top:20px}
.cat-form{display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end}
.cat-form .field{flex:1;min-width:220px}
.inline-input{height:40px;padding:0 12px;border:1px solid var(--line);border-radius:var(--r-sm);width:100%;min-width:170px;background:var(--surface);outline:none;font-size:14px;font-weight:700;color:var(--ink)}
.inline-input:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,163,26,.18)}
.inline-file{font-size:12px;max-width:190px}
.row-actions{display:flex;gap:8px;align-items:center}
.row-actions form{margin:0}
.btn-sm{height:36px;padding:0 14px;font-size:13px}


/* Chegirmalar */
.promo-layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:20px;align-items:start}
.promo-list{display:flex;flex-direction:column;gap:8px;max-height:560px;overflow-y:auto;padding-right:4px}
.promo-row{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--line);border-radius:var(--r-md);background:var(--surface);cursor:pointer;transition:border-color .15s,background .15s}
.promo-row:hover{background:#FFFBF3}
.promo-row.previewing{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,163,26,.18)}
.promo-row.checked{background:var(--amber-soft)}
.promo-row input{width:18px;height:18px;accent-color:var(--amber-deep);flex:none;cursor:pointer}
.promo-row .pr-name{flex:1;min-width:0;font-weight:700;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.promo-row .pr-name small{display:block;font-size:12px;font-weight:600;color:var(--muted)}
.promo-row .pr-new{width:130px;height:38px;padding:0 10px;border:1px solid var(--line);border-radius:var(--r-sm);background:var(--surface);outline:none;font-weight:700;color:var(--red)}
.promo-row .pr-new:disabled{background:var(--line-soft);cursor:not-allowed}
.promo-row .pr-new:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,163,26,.18)}
.promo-remove-btn{flex:none;height:34px;padding:0 10px;border:1px solid #E4C4BC;background:var(--red-soft);color:var(--red);font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}
.promo-remove-btn:hover{background:var(--red);color:#fff;border-color:var(--red)}
@media(max-width:600px){.promo-row{flex-wrap:wrap}.promo-row .pr-name{min-width:calc(100% - 100px)}.promo-row .pr-new{flex:1;min-width:120px}.promo-remove-btn{margin-left:auto}}
.promo-preview{position:sticky;top:92px}
.pv-img{width:100%;aspect-ratio:4/3;border-radius:var(--r-md);object-fit:cover;background:var(--cream);border:1px solid var(--line);display:block}
.pv-name{font:700 20px/1.3 var(--f-head);color:var(--ink);margin:16px 0 10px}
.pv-prices{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.pv-old{color:var(--muted);text-decoration:line-through;font-size:16px;font-weight:600}
.pv-arrow{color:var(--muted)}
.pv-new{font:800 26px/1 var(--f-head);color:var(--red)}
.pv-badge{background:var(--red);color:#fff;font-size:12px;font-weight:800;border-radius:8px;padding:3px 8px}
.pv-state{margin-top:14px;font-size:13px;font-weight:700}
.pv-empty{padding:48px 16px;text-align:center;color:var(--muted)}
.promo-bar{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:16px;flex-wrap:wrap}
@media(max-width:1100px){.promo-layout{grid-template-columns:1fr}.promo-preview{position:static}}

@media(max-width:1100px){
  .stats{grid-template-columns:repeat(2,minmax(0,1fr))}
  .grid-main{grid-template-columns:1fr}
  .sidebar{width:228px;padding:20px 12px 16px}
  .main{margin-left:228px}
  .topbar{padding:0 20px}
  .content{padding:22px 20px 40px}
  .search{width:200px}
}
@media(max-width:860px){
  html,body{overflow-x:hidden;max-width:100%}
  .app,.main,.content,.page,.panel{min-width:0;max-width:100%}
  .main{margin-left:0;overflow-x:hidden}
  .sidebar{width:264px;transform:translateX(-100%);transition:transform .25s;visibility:hidden;pointer-events:none}
  .sidebar.open{transform:none;box-shadow:0 0 40px rgba(0,0,0,.3);visibility:visible;pointer-events:auto}
  .sidebar.open~.mobile-overlay{display:block}
  .menu-toggle{display:grid}
  .topbar{padding:0 14px;height:62px;gap:8px}
  .content{padding:16px 12px 32px}
  .search{width:170px}
}
@media(max-width:768px){
  /* Telefonlarda hech qaysi jadval yon tomonga scroll bo'lmaydi — ixcham karta ko'rinishi */
  .table-wrap{overflow-x:visible!important}
  table{min-width:0!important;width:100%!important}
  #ordersTable thead,
  #products table thead,
  #users table thead,
  #couriers table thead,
  #categories table thead{display:none}
  #ordersTable tbody,
  #products table tbody,
  #users table tbody,
  #couriers table tbody,
  #categories table tbody{display:grid;gap:10px}
  #ordersTable tbody tr,
  #products table tbody tr,
  #users table tbody tr,
  #couriers table tbody tr,
  #categories table tbody tr{
    display:grid;
    gap:8px;
    padding:12px;
    border:1px solid var(--line);
    background:#FFFDFA;
    border-radius:10px;
  }
  #ordersTable tbody tr td,
  #products table tbody tr td,
  #users table tbody tr td,
  #couriers table tbody tr td,
  #categories table tbody tr td{
    display:block;
    padding:0!important;
    border:0!important;
    width:100%!important;
    max-width:100%!important;
  }
  #ordersTable tbody tr.ord-empty-row,
  #products table tbody tr:has(td.empty),
  #users table tbody tr:has(td.empty),
  #couriers table tbody tr:has(td.empty),
  #categories table tbody tr:has(td.empty){
    padding:20px 12px;
    text-align:center;
  }
  .ord-addr,.ord-items-list,.pd-desc{max-width:100%!important;white-space:normal}
  .status-select{width:100%;height:38px}
  .ord-actions,.row-actions{display:flex;flex-wrap:wrap;gap:8px}
  .ord-detail-btn{flex:1;justify-content:center;height:38px}
  .ord-del-icon{height:38px;width:42px}
  .inline-input,.inline-file{min-width:0;max-width:100%;width:100%}
}
@media(max-width:600px){
  .search{display:none}
  .topbar{padding:0 10px;height:56px}
  .top-left{gap:8px;min-width:0;flex:1}
  .top-right{gap:6px;flex:none}
  .page-title{font-size:16px!important;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .menu-toggle,.top-icon{width:36px;height:36px}
  .top-site-btn{height:36px;padding:0 9px;font-size:11.5px;gap:4px;white-space:nowrap}
  a.top-site-btn span{display:none}
  a.top-site-btn{width:36px;padding:0;justify-content:center}
  .welcome{flex-direction:column;align-items:flex-start;margin-bottom:14px}
  .date{display:none}
  .welcome h2,.section-heading h2{font-size:21px}
  .welcome p,.section-heading p{font-size:12.5px}
  .section-heading{align-items:flex-start;flex-direction:column;margin-bottom:14px;gap:10px}
  .stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-bottom:14px}
  .stat{padding:11px 12px}
  .stat-label{font-size:11.5px}
  .stat-icon{width:30px;height:30px}
  .stat-icon svg{width:15px;height:15px}
  .stat-number{font-size:19px;margin:8px 0 3px}
  .stat-bottom{font-size:11px}
  .panel{padding:12px}
  .panel-head{margin-bottom:12px}
  .form-grid{grid-template-columns:1fr;gap:12px}
  .field.full{grid-column:auto}
  .form-actions{flex-wrap:wrap;margin-top:14px}
  .chart{gap:6px;height:150px}
  .overview-orders-table{min-width:0!important;width:100%}
  .overview-orders-table th:nth-child(2),.overview-orders-table td:nth-child(2){display:none}
  .overview-orders-table th,.overview-orders-table td{padding:9px 5px;font-size:12px}
  .overview-orders-table .status{padding:0 6px;font-size:10.5px;height:22px}
  .ord-toolbar{gap:8px;margin-bottom:10px}
  .ord-search,.ord-select,.ord-date-input,.ord-export-btn{width:100%;min-width:0;max-width:none;height:38px}
  .ord-date-pills{gap:5px;margin-bottom:12px}
  .ord-pill{height:30px;padding:0 10px;font-size:11.5px}
  .filters input,.filters select{max-width:none}
  #media .panel > div[style*="grid-template-columns"]{grid-template-columns:1fr!important}
}
button,a,.nav-item,.menu-toggle,.top-icon,.top-site-btn{touch-action:manipulation}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}

/* ===== KULCHA premium theme overrides ===== */
body{font-weight:400;letter-spacing:.005em}
.logo{padding:0 10px 22px;margin-bottom:28px;border-bottom:1px solid rgba(184,146,63,.28)}
.logo-icon{background:transparent;border:1px solid var(--amber);color:var(--amber);font:500 22px/1 var(--f-head);border-radius:0}
.logo-name{font:500 21px/1.1 var(--f-head);letter-spacing:.3em;text-transform:uppercase}
.logo small{letter-spacing:.08em;font-weight:500}
.nav-label{font-weight:500;letter-spacing:.06em;color:rgba(246,240,228,.38)}
.nav-item{font-weight:500;border-radius:0}
.nav-item.active{background:rgba(184,146,63,.14);color:#D2AE5E;font-weight:600}
.nav-item.active::before{width:2px;border-radius:0;background:#D2AE5E}
.nav-count{border-radius:0;background:var(--amber);color:#1E1915;font-weight:600}
.admin-card{background:rgba(246,240,228,.05);border:1px solid rgba(184,146,63,.2)}
.avatar{border-radius:0;background:transparent;border:1px solid var(--amber);color:#D2AE5E;font-weight:500}
.topbar{background:rgba(246,240,228,.82);backdrop-filter:blur(14px)}
.page-title,.welcome h2,.section-heading h2{font-family:var(--f-head);font-weight:500;letter-spacing:-.01em}
.welcome h2,.section-heading h2{font-size:32px}
.panel-head h3,.pv-name{font-weight:500}
.stat-number,.pv-new{font-weight:500}
.stat,.panel{border-color:var(--line)}
.stat-icon,.stats .stat:nth-child(n) .stat-icon{background:transparent;border:1px solid var(--line);color:var(--amber-deep)}
.stats .stat:nth-child(2) .stat-icon{color:var(--red)}
.stats .stat:nth-child(4) .stat-icon{color:var(--green)}
.chart-bar{border-radius:0;background:#E7DAB9}
.chart-bar:hover{background:#D2B97A}
.chart-bar.current{background:var(--amber)}
th{font-weight:600;letter-spacing:.04em;color:var(--muted)}
tbody tr:hover td,.promo-row:hover{background:#FBF7EE}
.status{border-radius:0;font-weight:600;border:1px solid transparent}
.status.processing{background:#EFE6D4;color:var(--brown)}
.primary-btn,.secondary-btn,.danger-btn{border-radius:0;font-weight:600;letter-spacing:.04em}
.primary-btn{background:var(--amber);color:#1E1915;border:1px solid var(--amber)}
.primary-btn:hover{background:#1E1915;color:#F6F0E4;border-color:#1E1915}
.secondary-btn:hover{background:#EFE6D4;border-color:var(--amber)}
.danger-btn{border-color:#E4C4BC}
.filters input,.filters select,.field input,.field select,.field textarea,.inline-input,.promo-row .pr-new{border-radius:0}
.filters input:focus,.filters select:focus,.field input:focus,.field select:focus,.field textarea:focus,.inline-input:focus,.promo-row .pr-new:focus,.search:focus-within,.promo-row.previewing{border-color:var(--amber);box-shadow:0 0 0 3px rgba(184,146,63,.18)}
.promo-row.checked{background:#F6EEDA}
.promo-row input{accent-color:var(--amber-deep)}
.pv-badge{border-radius:0}
.field label{font-weight:600}
.alert{border-radius:0;border-left:3px solid currentColor;font-weight:500}
.alert.ok{color:#3F5A37}
.top-icon:hover,.menu-toggle:hover{background:#EFE6D4}
.assign-btn{background:#1E1915;color:#F6F0E4;border:0;padding:8px 14px;cursor:pointer;font-weight:600;font-size:13px;letter-spacing:.04em;transition:background .15s}
.assign-btn:hover{background:var(--amber);color:#1E1915}
.product-img,.pv-img{border-radius:0}

/* CSS-only restyle of inline-styled elements (markup untouched) */
div[style*="#e8f8ed"]{background:var(--green-soft)!important;color:#3F5A37!important;border-left:3px solid currentColor;font-weight:500}
div[style*="#fff0f0"]{background:var(--red-soft)!important;color:var(--red)!important;border-left:3px solid currentColor;font-weight:500}
button[style*="6346F8"]{background:#1E1915!important;color:#F6F0E4!important;padding:8px 14px!important;font-weight:600;letter-spacing:.04em}
button[style*="6346F8"]:hover{background:var(--amber)!important;color:#1E1915!important}
select[style*="#ddd"]{border-color:var(--line)!important;background:var(--surface)}
/* Laravel default pagination without Tailwind */
.pagination-wrap svg{width:16px!important;height:16px!important;max-width:16px;max-height:16px}
.pagination-wrap nav>div:first-child{display:none}
.pagination-wrap nav>div:last-child{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.pagination-wrap nav p{font-size:13px;color:var(--muted)}
.pagination-wrap nav a,.pagination-wrap nav span[aria-disabled]>span,.pagination-wrap nav span[aria-current]>span{display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;padding:0 10px;border:1px solid var(--line);background:var(--surface);color:var(--text);text-decoration:none;margin-left:-1px;font-size:14px}
.pagination-wrap nav a:hover{border-color:var(--amber);color:var(--amber-deep)}
.pagination-wrap nav span[aria-current]>span{background:var(--side);border-color:var(--side);color:#F6F0E4}
.pagination-wrap nav span[aria-disabled]>span{opacity:.5}

/* ===== MAHSULOTLAR: tahrirlash oynasi ===== */
.pd-desc{display:block;max-width:340px;font-size:12px;font-weight:600;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pd-old{color:var(--muted);font-size:12px;font-weight:600}
.pm-modal{position:fixed;inset:0;z-index:5000;display:none;place-items:center;padding:18px;background:rgba(30,25,21,.55);overflow:auto}
.pm-modal.open{display:grid}
.pm-card{width:min(640px,100%);max-height:92vh;overflow:auto;background:var(--surface);border:1px solid var(--line);padding:24px}
.pm-current{display:flex;align-items:center;gap:12px;margin-top:10px;font-size:12px;font-weight:600;color:var(--muted)}
.pm-current .product-img{width:56px;height:56px}
@media(max-width:640px){.pm-card .form-grid{grid-template-columns:1fr}}

/* ===== ADMIN PANEL YANGILANISHLARI ===== */
.logo-icon{background:linear-gradient(145deg,#6B3215,#3A1808)!important;padding:5px;border-radius:12px!important;border:1px solid rgba(245,181,46,.32);box-shadow:0 4px 14px rgba(0,0,0,.22)}
.logo-icon img{width:100%;height:100%;object-fit:contain;display:block}
.top-site-btn{display:inline-flex;align-items:center;gap:7px;height:42px;padding:0 14px;border:1px solid var(--line);background:var(--surface);color:var(--ink);font-size:13px;font-weight:700;text-decoration:none;transition:background .15s,border-color .15s}
.top-site-btn:hover{background:var(--amber-soft);border-color:var(--amber)}
.top-site-btn svg{width:16px;height:16px}
.top-icon{position:relative}
.notif-badge{position:absolute;top:-5px;right:-5px;min-width:19px;height:19px;padding:0 5px;border-radius:999px;background:#C62828;color:#fff;font-size:11px;font-weight:800;display:grid;place-items:center;box-shadow:0 2px 6px rgba(198,40,40,.4)}
.notif-badge[hidden]{display:none!important}
.sidebar-logout{width:100%;margin-top:8px;height:38px;display:flex;align-items:center;justify-content:center;gap:8px;border:1px solid rgba(255,246,229,.12);background:rgba(255,255,255,.04);color:rgba(255,246,229,.74);font-size:13px;font-weight:600;transition:background .15s,color .15s}
.sidebar-logout:hover{background:rgba(142,42,30,.28);color:#fff;border-color:rgba(229,72,77,.4)}
.sidebar-logout svg{width:15px;height:15px}

/* Buyurtmalar bo'limi */
.ord-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:14px}
.ord-search{flex:1;min-width:210px;height:40px;padding:0 13px;border:1px solid var(--line);background:var(--surface);font-size:13.5px}
.ord-select,.ord-date-input{height:40px;padding:0 12px;border:1px solid var(--line);background:var(--surface);font-size:13px;font-weight:600}
.ord-date-pills{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px}
.ord-pill{height:34px;padding:0 13px;border:1px solid var(--line);background:var(--surface);color:var(--text);font-size:12.5px;font-weight:700;transition:all .15s}
.ord-pill:hover{border-color:var(--amber);background:var(--amber-soft)}
.ord-pill.active{background:var(--side);color:var(--cream);border-color:var(--side)}
.ord-export-btn{height:40px;padding:0 14px;display:inline-flex;align-items:center;gap:7px;border:1px solid var(--line);background:var(--amber-soft);color:var(--ink);font-size:13px;font-weight:700;transition:background .15s}
.ord-export-btn:hover{background:var(--amber);color:#fff;border-color:var(--amber)}
.ord-export-btn svg{width:15px;height:15px}

#ordersTable td{vertical-align:top;padding:14px 12px}
#ordersTable th{white-space:nowrap}
.ord-code{font-weight:800;color:var(--ink);white-space:nowrap;font-size:13.5px}
.ord-date{display:block;font-size:12px;color:var(--muted);white-space:nowrap;margin-top:3px}
.ord-cust-name{font-weight:700;color:var(--ink);font-size:14px;display:block}
.ord-phone{display:inline-flex;align-items:center;gap:5px;color:var(--amber-deep);font-size:12.5px;font-weight:700;text-decoration:none;margin-top:2px;white-space:nowrap}
.ord-phone:hover{text-decoration:underline}
.ord-addr{display:block;font-size:12px;color:var(--muted);margin-top:3px;max-width:210px;line-height:1.35}
.ord-map-mini{display:inline-flex;align-items:center;gap:4px;margin-top:4px;font-size:11.5px;font-weight:700;color:#2563eb;text-decoration:none}
.ord-map-mini:hover{text-decoration:underline}
.ord-items-list{display:grid;gap:2px;font-size:13px;max-width:230px}
.ord-badges{display:flex;flex-wrap:wrap;gap:5px;margin-top:6px}
.ord-tag{display:inline-block;padding:2px 8px;font-size:11px;font-weight:700;background:#F3ECE0;color:var(--brown);border:1px solid var(--line-soft);white-space:nowrap}
.ord-tag.delivery{background:#EEF2FF;color:#3730A3;border-color:#DDE3FF}
.ord-price{font-weight:800;font-size:14px;color:var(--ink);white-space:nowrap}
.status-select{height:34px;padding:0 10px;font-size:12.5px;font-weight:700;border:1px solid var(--line);cursor:pointer;min-width:132px}
.status-select.st-new{background:#FEF3C7;color:#92400E;border-color:#F59E0B}
.status-select.st-processing{background:#DBEAFE;color:#1E40AF;border-color:#60A5FA}
.status-select.st-ready{background:#D1FAE5;color:#065F46;border-color:#34D399}
.status-select.st-on_the_way{background:#E0E7FF;color:#3730A3;border-color:#818CF8}
.status-select.st-completed{background:#DCFCE7;color:#166534;border-color:#4ADE80}
.status-select.st-cancelled{background:#FEE2E2;color:#991B1B;border-color:#F87171}
.ord-courier-form{display:flex;align-items:center;gap:5px}
.ord-courier-form select{height:34px;width:118px;padding:0 8px;border:1px solid var(--line);font-size:12.5px;background:var(--surface)}
.ord-courier-btn{height:34px;padding:0 10px;border:0;background:var(--side);color:var(--cream);font-size:12px;font-weight:700;white-space:nowrap}
.ord-courier-btn:hover{background:var(--brown)}
.ord-actions{display:flex;align-items:center;gap:6px;white-space:nowrap}
.ord-detail-btn{height:34px;padding:0 11px;border:1px solid var(--line);background:var(--surface);color:var(--ink);font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px}
.ord-detail-btn:hover{background:var(--amber-soft);border-color:var(--amber)}
.ord-del-icon{height:34px;width:34px;display:grid;place-items:center;border:1px solid #F1C8C4;background:var(--red-soft);color:var(--red)}
.ord-del-icon:hover{background:#C62828;color:#fff;border-color:#C62828}

/* Order Detail Modal */
.od-modal{position:fixed;inset:0;z-index:5100;display:none;place-items:center;padding:18px;background:rgba(30,25,21,.58);overflow:auto}
.od-modal.open{display:grid}
.od-card{width:min(620px,100%);max-height:92vh;overflow:auto;background:var(--surface);border:1px solid var(--line);padding:26px}
.od-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding-bottom:14px;border-bottom:1px solid var(--line-soft);margin-bottom:18px}
.od-head h3{font:700 21px/1.2 var(--f-head);color:var(--ink)}
.od-close{width:36px;height:36px;border:1px solid var(--line);background:var(--bg);font-size:20px;line-height:1}
.od-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px}
.od-box{padding:12px 14px;background:#FAF6EE;border:1px solid var(--line-soft)}
.od-box label{display:block;font-size:11.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px}
.od-box strong,.od-box a{font-size:14px;color:var(--ink);font-weight:700;text-decoration:none}
.od-box a:hover{text-decoration:underline;color:var(--amber-deep)}
.od-items-table{width:100%;border-collapse:collapse;margin-bottom:16px}
.od-items-table th,.od-items-table td{padding:9px 10px;border-bottom:1px solid var(--line-soft);text-align:left;font-size:13.5px}
.od-items-table th{color:var(--muted);font-size:12px}
.od-totals{display:grid;gap:6px;padding:14px;background:#FAF6EE;border:1px solid var(--line-soft);font-size:14px}
.od-totals .row{display:flex;justify-content:space-between}
.od-totals .grand{font-size:17px;font-weight:800;color:var(--ink);padding-top:8px;border-top:1px dashed var(--line)}
@media(max-width:600px){.od-grid{grid-template-columns:1fr}}

/* Live Toast */
.live-toast{position:fixed;right:24px;bottom:24px;z-index:5500;display:none;align-items:center;gap:12px;padding:14px 18px;background:var(--side);color:var(--cream);border:1px solid var(--amber);box-shadow:0 16px 40px rgba(0,0,0,.28)}
.live-toast.show{display:flex}
.live-toast button{padding:7px 12px;border:0;background:var(--amber);color:var(--ink);font-weight:800;font-size:12.5px}

/* Rasm kesish (Cropper) modali */
.crop-modal{position:fixed;inset:0;z-index:6000;display:none;place-items:center;padding:18px;background:rgba(30,25,21,.68);overflow:auto}
.crop-modal.open{display:grid}
.crop-card{width:min(460px,100%);background:var(--surface);border:1px solid var(--line);padding:22px}
.crop-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.crop-head h3{font:700 19px/1.2 var(--f-head);color:var(--ink)}
.crop-stage-wrap{display:flex;justify-content:center;margin-bottom:14px}
.crop-stage{position:relative;width:min(100%,400px);height:auto;aspect-ratio:1;background:#fff;border:2px solid var(--amber);overflow:hidden;cursor:grab;touch-action:none;user-select:none}
.crop-stage:active{cursor:grabbing}
.crop-stage canvas{position:absolute;inset:0;display:block;width:100%;height:100%}
.media-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,var(--media-min)),1fr));gap:16px}
.media-grid>form{min-width:0;grid-template-columns:minmax(0,1fr);align-content:start}
.media-grid .field,.media-grid input,.media-grid select{min-width:0;max-width:100%}
.media-grid img,.media-grid video{display:block}
.media-grid img[hidden]{display:none}
.media-grid img:not([hidden])~span,.media-grid video~span{display:none}
@media(max-width:520px){.crop-modal{padding:10px}.crop-card{padding:14px!important}.crop-actions>*{flex:1;justify-content:center}}
.crop-grid{position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(to right,rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(to bottom,rgba(255,255,255,.4) 1px,transparent 1px);background-size:33.333% 33.333%;box-shadow:inset 0 0 0 1px rgba(0,0,0,.08)}
.crop-modes{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px}
.crop-mode-btn{height:36px;border:1px solid var(--line);background:var(--bg);color:var(--text);font-size:12.5px;font-weight:700}
.crop-mode-btn.active{background:var(--side);color:var(--cream);border-color:var(--side)}
.crop-zoom-row{display:flex;align-items:center;gap:10px;margin-bottom:16px;font-size:12.5px;font-weight:700;color:var(--muted)}
.crop-zoom-row input[type=range]{flex:1;accent-color:var(--amber)}
.crop-actions{display:flex;gap:8px;justify-content:flex-end}
.crop-preview-row{display:flex;align-items:center;gap:12px;margin-top:10px}
.crop-preview-row[hidden]{display:none!important}
.crop-preview-row img{width:64px;height:64px;object-fit:cover;border:1px solid var(--line);background:#fff}
.crop-recrop-btn{height:32px;padding:0 11px;border:1px solid var(--line);background:var(--amber-soft);color:var(--ink);font-size:12px;font-weight:700}

/* ===== SENIOR LUXURY SAAS DESIGN SYSTEM — KULCHA ADMIN ===== */
:root{
  --cream:#F9F5ED;
  --bg:#F7F2E8;
  --surface:#FFFFFF;
  --line:rgba(92,62,38,.12);
  --line-soft:rgba(92,62,38,.07);
  --ink:#1E140E;
  --text:#382920;
  --muted:#7D6B5D;
  --amber:#C8923B;
  --amber-soft:#F7EBD3;
  --amber-deep:#8C5E18;
  --brown:#4D2117;
  --side:#160F0B;
  --red:#B42318;
  --red-soft:#FEF3F2;
  --green:#166534;
  --green-soft:#ECFDF3;
  --r-lg:20px;
  --r-md:14px;
  --r-sm:10px;
  --shadow:0 1px 2px rgba(24,14,8,.04), 0 12px 32px -12px rgba(38,22,10,.09);
  --shadow-lg:0 24px 60px -18px rgba(20,10,5,.28), 0 4px 14px -4px rgba(20,10,5,.08);
}
body{
  background:
    radial-gradient(960px 540px at 12% -10%, rgba(212,163,83,.14), transparent 58%),
    radial-gradient(760px 460px at 94% 2%, rgba(142,42,30,.05), transparent 55%),
    var(--bg)!important;
  color:var(--text);
  font-family:var(--f-body);
  font-weight:400;
  letter-spacing:-.005em;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
}

/* Rich Espresso Sidebar */
.sidebar{
  background:linear-gradient(180deg,#1E140E 0%,#120B08 100%)!important;
  border-right:1px solid rgba(255,228,185,.08);
  box-shadow:14px 0 40px -20px rgba(10,5,2,.48);
  padding:max(22px,env(safe-area-inset-top)) 14px max(18px,env(safe-area-inset-bottom))!important;
}
.logo{
  padding:4px 8px 20px!important;
  margin-bottom:20px!important;
  border-bottom:1px solid rgba(255,222,168,.1)!important;
}
.logo-icon{
  width:42px!important;height:42px!important;
  border-radius:13px!important;
  background:linear-gradient(145deg,#7A3818,#3C1709)!important;
  border:1px solid rgba(245,193,92,.36)!important;
  box-shadow:0 8px 20px -6px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,230,175,.2)!important;
}
.logo-name{
  font-family:var(--f-head)!important;
  font-size:19px!important;
  font-weight:600!important;
  letter-spacing:.22em!important;
  color:#FFF9F0!important;
}
.logo small{
  color:rgba(255,235,204,.48)!important;
  font-size:11px!important;
  letter-spacing:.04em!important;
}
.nav-label{
  font-size:10.5px!important;
  font-weight:700!important;
  text-transform:uppercase!important;
  letter-spacing:.12em!important;
  color:rgba(255,235,204,.34)!important;
  margin:18px 0 6px!important;
  padding:0 12px!important;
}
.nav-item{
  height:42px!important;
  padding:0 12px!important;
  margin-bottom:3px!important;
  border-radius:12px!important;
  font-size:13.5px!important;
  font-weight:500!important;
  color:rgba(255,244,228,.72)!important;
  transition:background .2s ease,color .2s ease,transform .22s cubic-bezier(.22,1,.36,1)!important;
}
.nav-item svg{width:18px!important;height:18px!important;opacity:.82}
.nav-item:hover{
  background:rgba(255,238,210,.08)!important;
  color:#FFF9F0!important;
  transform:translateX(2px);
}
.nav-item.active{
  background:linear-gradient(90deg,rgba(218,162,74,.22),rgba(218,162,74,.07))!important;
  color:#FFD68A!important;
  font-weight:600!important;
  box-shadow:inset 0 0 0 1px rgba(255,214,138,.2);
}
.nav-item.active svg{opacity:1;color:#FFD68A}
.nav-item.active::before{
  left:-14px!important;
  top:9px!important;bottom:9px!important;
  width:3.5px!important;
  border-radius:0 4px 4px 0!important;
  background:linear-gradient(180deg,#FFE09E,#C88A2E)!important;
  box-shadow:0 0 12px rgba(255,214,138,.55);
}
.nav-count{
  border-radius:999px!important;
  min-width:24px!important;height:21px!important;
  padding:0 7px!important;
  background:linear-gradient(135deg,#F3C56B,#C8923B)!important;
  color:#1E130B!important;
  font-size:11px!important;
  font-weight:800!important;
}
.admin-card{
  border-radius:14px!important;
  background:rgba(255,238,210,.06)!important;
  border:1px solid rgba(255,238,210,.1)!important;
  padding:11px 12px!important;
}
.avatar{
  border-radius:12px!important;
  background:linear-gradient(135deg,rgba(218,162,74,.22),rgba(218,162,74,.08))!important;
  border:1px solid rgba(255,214,138,.32)!important;
  color:#FFD68A!important;
  font-weight:700!important;
}
.sidebar-logout{
  border-radius:12px!important;
  height:39px!important;
  margin-top:10px!important;
  border:1px solid rgba(255,240,215,.12)!important;
  background:rgba(255,255,255,.04)!important;
  color:rgba(255,240,215,.76)!important;
  font-size:13px!important;
}
.sidebar-logout:hover{
  background:rgba(180,35,24,.28)!important;
  border-color:rgba(248,113,113,.38)!important;
  color:#FFF!important;
}

/* Frosted Glass Topbar */
.topbar{
  height:68px!important;
  background:rgba(249,245,237,.82)!important;
  backdrop-filter:blur(18px) saturate(150%)!important;
  -webkit-backdrop-filter:blur(18px) saturate(150%)!important;
  border-bottom:1px solid rgba(92,62,38,.1)!important;
}
.page-title{
  font-family:var(--f-head)!important;
  font-size:21px!important;
  font-weight:600!important;
  color:var(--ink)!important;
  letter-spacing:-.015em!important;
}
.search{
  height:40px!important;
  border-radius:999px!important;
  background:rgba(255,255,255,.94)!important;
  border:1px solid rgba(92,62,38,.13)!important;
  box-shadow:0 2px 8px rgba(38,22,10,.03);
  transition:border-color .2s ease,box-shadow .22s ease!important;
}
.search:focus-within{
  border-color:var(--amber)!important;
  box-shadow:0 0 0 3.5px rgba(200,146,59,.15)!important;
}
.top-icon,.menu-toggle,.date,.top-site-btn{
  height:40px!important;
  border-radius:12px!important;
  border:1px solid rgba(92,62,38,.13)!important;
  background:rgba(255,255,255,.92)!important;
  box-shadow:0 1px 3px rgba(38,22,10,.04);
  transition:transform .22s cubic-bezier(.22,1,.36,1),background .18s ease,border-color .18s ease,box-shadow .22s ease!important;
}
.top-icon,.menu-toggle{width:40px!important}
.top-icon:hover,.menu-toggle:hover,.top-site-btn:hover{
  background:#FFFDF9!important;
  border-color:rgba(200,146,59,.45)!important;
  transform:translateY(-1.5px);
  box-shadow:0 8px 18px -10px rgba(38,22,10,.22);
}

/* Section Headers */
.welcome h2,.section-heading h2{
  font-family:var(--f-head)!important;
  font-size:28px!important;
  font-weight:600!important;
  letter-spacing:-.02em!important;
  color:var(--ink)!important;
}
.welcome p,.section-heading p{
  font-size:13.5px!important;
  color:var(--muted)!important;
}

/* KPI Stat Cards */
@keyframes admCardRise{
  from{opacity:0;transform:translate3d(0,14px,0) scale(.99)}
  to{opacity:1;transform:translate3d(0,0,0) scale(1)}
}
.stat{
  position:relative;
  overflow:hidden;
  padding:20px 22px!important;
  border-radius:18px!important;
  background:linear-gradient(180deg,#FFFFFF 0%,#FFFDFA 100%)!important;
  border:1px solid rgba(92,62,38,.11)!important;
  box-shadow:var(--shadow)!important;
  animation:admCardRise .5s cubic-bezier(.16,1,.3,1) both;
  transition:transform .28s cubic-bezier(.22,1,.36,1),box-shadow .28s ease,border-color .22s ease!important;
}
.stats .stat:nth-child(2){animation-delay:.05s}
.stats .stat:nth-child(3){animation-delay:.1s}
.stats .stat:nth-child(4){animation-delay:.15s}
.stat::before{
  content:"";
  position:absolute;
  left:0;right:0;top:0;height:2.5px;
  background:linear-gradient(90deg,transparent,var(--amber),transparent);
  opacity:0;
  transition:opacity .26s ease;
}
.stat:hover{
  transform:translateY(-3px);
  border-color:rgba(200,146,59,.35)!important;
  box-shadow:0 18px 36px -16px rgba(38,22,10,.16)!important;
}
.stat:hover::before{opacity:1}
.stat-label{font-size:12.5px!important;font-weight:600!important;color:var(--muted)!important}
.stat-icon{
  width:40px!important;height:40px!important;
  border-radius:12px!important;
  background:rgba(200,146,59,.1)!important;
  border:1px solid rgba(200,146,59,.2)!important;
  color:var(--amber-deep)!important;
  transition:transform .28s cubic-bezier(.22,1,.36,1);
}
.stats .stat:nth-child(2) .stat-icon{background:rgba(180,35,24,.08)!important;border-color:rgba(180,35,24,.16)!important;color:var(--red)!important}
.stats .stat:nth-child(3) .stat-icon{background:rgba(77,33,23,.08)!important;border-color:rgba(77,33,23,.16)!important;color:var(--brown)!important}
.stats .stat:nth-child(4) .stat-icon{background:rgba(22,101,52,.09)!important;border-color:rgba(22,101,52,.18)!important;color:var(--green)!important}
.stat:hover .stat-icon{transform:scale(1.06)}
.stat-number{
  font-family:var(--f-head)!important;
  font-size:28px!important;
  font-weight:600!important;
  font-variant-numeric:tabular-nums;
  letter-spacing:-.025em!important;
  margin:14px 0 4px!important;
}
.stat-bottom{font-size:12px!important;color:var(--muted)!important}

/* Panels & Chart */
.panel{
  border-radius:20px!important;
  background:#FFFFFF!important;
  border:1px solid rgba(92,62,38,.11)!important;
  box-shadow:var(--shadow)!important;
  padding:22px 24px!important;
  animation:admCardRise .48s cubic-bezier(.16,1,.3,1) both;
}
.panel-head h3{font-size:17px!important;font-weight:600!important;letter-spacing:-.01em}
.chart-bar{
  border-radius:9px 9px 3px 3px!important;
  background:linear-gradient(180deg,#EDD6A6,#DFBE7B)!important;
  transition:transform .2s ease,filter .2s ease!important;
}
.chart-bar:hover{filter:brightness(.96);transform:translateY(-2px)}
.chart-bar.current{background:linear-gradient(180deg,#C8923B,#8C5E18)!important}

/* Tables & Order Rows */
th{
  font-size:11px!important;
  font-weight:700!important;
  text-transform:uppercase!important;
  letter-spacing:.07em!important;
  color:var(--muted)!important;
  background:#FAF7F1;
  padding:11px 12px!important;
  border-bottom:1px solid rgba(92,62,38,.12)!important;
}
th:first-child{border-radius:10px 0 0 10px}
th:last-child{border-radius:0 10px 10px 0}
td{
  padding:14px 12px!important;
  border-bottom:1px solid rgba(92,62,38,.07)!important;
}
tbody tr{transition:background .16s ease}
tbody tr:hover td{background:rgba(200,146,59,.055)!important}
.product-img,.pv-img{border-radius:11px!important;border:1px solid rgba(92,62,38,.12)!important}

/* Buttons, Filter Pills & Controls */
.primary-btn,.btn-primary,button.primary{
  height:41px!important;
  padding:0 18px!important;
  border-radius:12px!important;
  background:linear-gradient(135deg,#4D2117,#752C1B)!important;
  color:#FFF9F0!important;
  border:0!important;
  font-weight:600!important;
  letter-spacing:.01em!important;
  box-shadow:0 8px 20px -8px rgba(77,33,23,.52);
  transition:transform .22s cubic-bezier(.22,1,.36,1),box-shadow .22s ease,filter .18s ease!important;
}
.primary-btn:hover,.btn-primary:hover{
  transform:translateY(-1.5px);
  box-shadow:0 14px 26px -10px rgba(77,33,23,.58);
  filter:brightness(1.07);
}
.primary-btn:active,.secondary-btn:active,.danger-btn:active{transform:scale(.98)!important}
.secondary-btn,.btn-secondary{
  height:40px!important;
  border-radius:12px!important;
  border:1px solid rgba(92,62,38,.16)!important;
  background:#FFFFFF!important;
  color:var(--ink)!important;
  font-weight:600!important;
  letter-spacing:0!important;
  transition:transform .2s ease,background .18s ease,border-color .18s ease!important;
}
.secondary-btn:hover{background:#FAF6EE!important;border-color:rgba(200,146,59,.5)!important;transform:translateY(-1px)}
.danger-btn{
  border-radius:10px!important;
  border:1px solid rgba(180,35,24,.22)!important;
  background:#FEF3F2!important;
  color:#B42318!important;
  font-weight:600!important;
  letter-spacing:0!important;
}
.danger-btn:hover{background:#B42318!important;color:#FFF!important;border-color:#B42318!important}
.btn-sm{height:35px!important;padding:0 12px!important;font-size:12.5px!important}

/* Orders Toolbar, Pills, Badges & Status Select */
.ord-pill{
  height:34px!important;
  padding:0 14px!important;
  border-radius:999px!important;
  border:1px solid rgba(92,62,38,.14)!important;
  background:#FFFFFF!important;
  color:var(--text)!important;
  font-size:12.5px!important;
  font-weight:600!important;
}
.ord-pill:hover{border-color:var(--amber)!important;background:#FAF4E6!important}
.ord-pill.active{
  background:linear-gradient(135deg,#241710,#3D261A)!important;
  color:#FFF9F0!important;
  border-color:transparent!important;
  box-shadow:0 4px 12px -4px rgba(24,14,8,.35);
}
.ord-export-btn{
  border-radius:12px!important;
  border:1px solid rgba(200,146,59,.35)!important;
  background:#FDF6E7!important;
  color:#6B4412!important;
  font-weight:700!important;
}
.ord-export-btn:hover{background:var(--amber)!important;color:#FFF!important;border-color:var(--amber)!important}
.ord-detail-btn{
  height:34px!important;
  padding:0 13px!important;
  border-radius:10px!important;
  border:1px solid rgba(92,62,38,.15)!important;
  background:#FFFFFF!important;
  color:var(--ink)!important;
  font-size:12.5px!important;
  font-weight:600!important;
}
.ord-detail-btn:hover{background:#FAF4E6!important;border-color:var(--amber)!important}
.ord-del-icon{
  border-radius:10px!important;
  border:1px solid rgba(180,35,24,.2)!important;
  background:#FEF3F2!important;
  color:#B42318!important;
}
.ord-del-icon:hover{background:#B42318!important;color:#FFF!important;border-color:#B42318!important}
.ord-tag,.badge,.status,.pill,.tag{
  border-radius:999px!important;
  padding:3px 10px!important;
  font-size:11.5px!important;
  font-weight:700!important;
}
.status-select{
  height:35px!important;
  padding:0 12px!important;
  border-radius:999px!important;
  font-size:12px!important;
  font-weight:700!important;
  min-width:138px!important;
  transition:box-shadow .2s ease,border-color .2s ease!important;
}

/* Inputs, Selects, Promos, Alerts & Modals */
input[type="text"],input[type="number"],input[type="email"],input[type="password"],input[type="tel"],input[type="date"],input[type="time"],input[type="file"],select:not(.status-select),textarea,.inline-input,.ord-search,.ord-select,.ord-date-input,.promo-row .pr-new{
  border-radius:12px!important;
  border:1px solid rgba(92,62,38,.15)!important;
  background:#FFFFFF!important;
  transition:border-color .18s ease,box-shadow .2s ease!important;
}
input:focus,select:focus,textarea:focus{
  border-color:var(--amber)!important;
  box-shadow:0 0 0 3.5px rgba(200,146,59,.16)!important;
  outline:none!important;
}
.promo-row{border-radius:14px!important;border-color:rgba(92,62,38,.12)!important}
.promo-remove-btn{border-radius:10px!important}
.pv-badge{border-radius:999px!important}
.alert{
  border-radius:14px!important;
  border:1px solid rgba(22,101,52,.18)!important;
  border-left:4px solid currentColor!important;
  font-weight:600!important;
}
.alert.err{border-color:rgba(180,35,24,.2)!important}
.od-modal,.pm-modal,.crop-modal{
  background:rgba(20,12,8,.56)!important;
  backdrop-filter:blur(7px)!important;
  -webkit-backdrop-filter:blur(7px)!important;
}
.od-card,.pm-card,.crop-card{
  border-radius:22px!important;
  border:1px solid rgba(92,62,38,.14)!important;
  box-shadow:var(--shadow-lg)!important;
}
.od-close{border-radius:11px!important}
.od-box,.od-totals{border-radius:14px!important;background:#FAF6EE!important;border:1px solid rgba(92,62,38,.09)!important}
.live-toast{
  border-radius:16px!important;
  background:linear-gradient(135deg,#21150F,#140C08)!important;
  border:1px solid rgba(218,162,74,.45)!important;
  box-shadow:var(--shadow-lg)!important;
}
.live-toast button{border-radius:10px!important}
.pagination-wrap nav a,.pagination-wrap nav span[aria-disabled]>span,.pagination-wrap nav span[aria-current]>span{border-radius:10px!important;margin-left:4px!important}

/* Mobile Polish (<= 768px) */
@media(max-width:768px){
  .panel{padding:14px!important;border-radius:16px!important}
  #ordersTable tbody tr,#products table tbody tr,#users table tbody tr,#couriers table tbody tr,#categories table tbody tr{
    border-radius:16px!important;
    padding:14px!important;
    border:1px solid rgba(92,62,38,.12)!important;
    background:#FFFFFF!important;
    box-shadow:0 6px 18px -10px rgba(38,22,10,.12)!important;
  }
  .status-select{border-radius:12px!important;height:40px!important}
}

/* 1-klik Stop-list (Mavjud / Tugadi) tugmasi */
.stock-toggle{
  display:inline-flex;align-items:center;gap:7px;
  padding:5px 12px;border-radius:999px!important;border:1px solid transparent;
  font-size:12px;font-weight:700;cursor:pointer;
  transition:background .2s ease,color .2s ease,border-color .2s ease,transform .18s ease!important;
}
.stock-toggle .st-dot{width:7px;height:7px;border-radius:50%;background:currentColor;flex:none}
.stock-toggle.is-on{background:#ECFDF3;color:#166534;border-color:rgba(22,101,52,.22)}
.stock-toggle.is-on:hover{background:#DCFCE7}
.stock-toggle.is-off{background:#FEF3F2;color:#B42318;border-color:rgba(180,35,24,.24)}
.stock-toggle.is-off:hover{background:#FEE4E2}
.stock-toggle:disabled{opacity:.6;cursor:wait}
tr.is-stopped-row td:first-child{opacity:.52}

</style>
@include('partials.admin-theme')
</head>
<body>
<div class="app">

<aside class="sidebar" id="sidebar">
    <div class="logo">
        <div class="logo-icon"><img src="{{ asset('assets/images/kulcha-logo.png') }}" alt="Kulcha"></div>
        <div><div class="logo-name">Kulcha</div><small>Boshqaruv paneli</small></div>
    </div>

    <div class="branch-switch">
        <i data-lucide="store"></i>
        <div>
            <label for="branchSwitch">Filial</label>
            <select id="branchSwitch">
                <option value="">Barcha filiallar</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch['key'] }}" @selected(($activeBranch['key'] ?? '') === $branch['key'])>{{ $branch['name'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="side-clock" id="sideClock">
        <i data-lucide="clock"></i>
        <div><strong id="sideClockTime">--:--</strong><span id="sideClockDate"></span></div>
    </div>

    <div class="nav-label">Asosiy</div>
    <button class="nav-item active" data-page="overview"><i data-lucide="layout-dashboard"></i> Bosh sahifa</button>
    <button class="nav-item" data-page="orders">
        <i data-lucide="shopping-bag"></i> Buyurtmalar
        <span class="nav-count">{{ $ordersCount ?? 0 }}</span>
    </button>
    <button class="nav-item" data-page="kitchen">
        <i data-lucide="chef-hat"></i> Oshxona
        <span class="nav-count" id="kitchenNavCount" @if(count($kitchenBoard['orders']) === 0) hidden @endif>{{ count($kitchenBoard['orders']) }}</span>
    </button>
    <button class="nav-item" data-page="finance"><i data-lucide="wallet"></i> Moliya</button>
    <button class="nav-item" data-page="notifications">
        <i data-lucide="bell"></i> Bildirishnomalar
        <span class="nav-count" id="noteNavCount" hidden>0</span>
    </button>
    <button class="nav-item" data-page="products"><i data-lucide="package"></i> Mahsulotlar</button>
    <button class="nav-item" data-page="users"><i data-lucide="users"></i> Foydalanuvchilar</button>
    <button class="nav-item" data-page="couriers"><i data-lucide="bike"></i> Kuryerlar</button>

    <div class="nav-label">Boshqaruv</div>
    <button class="nav-item" data-page="categories"><i data-lucide="layers"></i> Kategoriyalar</button>
    <button class="nav-item" data-page="add-product"><i data-lucide="plus-square"></i> Mahsulot qo‘shish</button>
    <button class="nav-item" data-page="promos"><i data-lucide="percent"></i> Chegirmalar qo‘shish</button>
    <button class="nav-item" data-page="rewards"><i data-lucide="ticket-percent"></i> Promokod va bonus</button>
    <button class="nav-item" data-page="media"><i data-lucide="clapperboard"></i> Slayder / Galereya</button>

    <div class="sidebar-bottom">
        <div class="nav-label" style="margin-top:0">Tizim</div>
        <button class="nav-item" data-page="appearance"><i data-lucide="palette"></i> Ko‘rinish</button>
        <button class="nav-item" data-page="settings"><i data-lucide="settings"></i> Sozlamalar</button>
        <div class="admin-card">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div class="admin-info">
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <span>Super administrator</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout"><i data-lucide="log-out"></i> Chiqish</button>
        </form>
    </div>
</aside>
<div class="mobile-overlay" id="overlay"></div>

<main class="main">
<header class="topbar">
    <div class="top-left">
        <button class="menu-toggle" id="menuToggle" aria-label="Menyuni ochish"><i data-lucide="menu"></i></button>
        <div class="page-title" id="pageTitle">Bosh sahifa</div>
    </div>
    <div class="top-right">
        <div class="search">
            <i data-lucide="search"></i>
            <input type="text" id="globalSearch" placeholder="Qidirish...">
        </div>
        <a href="{{ url('/') }}" target="_blank" class="top-site-btn" title="Asosiy saytni ochish">
            <i data-lucide="external-link"></i> <span>Saytga o‘tish</span>
        </a>
        @if(!empty($siteSettings['order_sound_file']))
        <button class="top-site-btn" id="soundToggleBtn" type="button" title="Yangi buyurtma ovozli signali">
            <i data-lucide="volume-2"></i> <span id="soundToggleLabel">Ovoz: Yoniq</span>
        </button>
        @endif
        <button class="top-icon" id="notifBell" type="button" title="Bildirishnomalar" aria-label="Bildirishnomalar">
            <i data-lucide="bell"></i>
            <span class="notif-badge" id="notifBadge" {{ ($newOrdersCount ?? 0) > 0 ? '' : 'hidden' }}>{{ $newOrdersCount ?? 0 }}</span>
        </button>
    </div>
</header>

<div class="content">

<!-- OVERVIEW -->
<section class="page active" id="overview">
    @include('partials.admin-weather')

    <div class="stats">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Jami foydalanuvchilar</span><div class="stat-icon"><i data-lucide="users"></i></div></div>
            <div class="stat-number">{{ number_format($usersCount ?? 0) }}</div>
            <div class="stat-bottom">Ro‘yxatdan o‘tgan mijozlar</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Jami buyurtmalar</span><div class="stat-icon"><i data-lucide="shopping-bag"></i></div></div>
            <div class="stat-number">{{ number_format($ordersCount ?? 0) }}</div>
            <div class="stat-bottom">{{ $activeBranch['name'] ?? 'Barcha buyurtmalar' }}</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Mahsulotlar</span><div class="stat-icon"><i data-lucide="package"></i></div></div>
            <div class="stat-number">{{ number_format($productsCount ?? 0) }}</div>
            <div class="stat-bottom">Katalogdagi mahsulotlar</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Bugungi tushum</span><div class="stat-icon"><i data-lucide="wallet"></i></div></div>
            <div class="stat-number">{{ number_format($todayRevenue ?? 0, 0, '.', ' ') }} <small>so‘m</small></div>
            <div class="stat-bottom">Jami yakunlangan: {{ number_format($revenue ?? 0, 0, '.', ' ') }} so‘m</div>
        </div>
    </div>

    <div class="grid-main">
        <div>
            <div class="panel">
                <div class="panel-head">
                    <div><h3>Buyurtmalar statistikasi</h3><p>Oxirgi 7 kunlik buyurtmalar</p></div>
                    <i data-lucide="bar-chart-3"></i>
                </div>
                <div class="chart">
                    @foreach(($weeklyOrders ?? [4,7,5,10,6,12,8]) as $index => $value)
                    <div class="chart-col">
                        <div class="chart-bar {{ $index == 6 ? 'current' : '' }}"
                             title="{{ $value }} ta buyurtma"
                             style="height:{{ max(5, min(100, $value * 7)) }}%"></div>
                        <span>{{ ['Du','Se','Ch','Pa','Ju','Sh','Ya'][$index] ?? '' }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div><h3>So‘nggi buyurtmalar</h3><p>Yaqinda kelib tushgan buyurtmalar</p></div>
                    <button class="link-btn" data-goto="orders">Barchasi</button>
                </div>
                <div class="table-wrap">
                <table class="overview-orders-table">
                    <thead><tr><th>Mijoz</th><th>Sana / Vaqt</th><th>Summa</th><th>Holati</th></tr></thead>
                    <tbody>
                    @php
                        $uzStatusMap = [
                            'new' => 'Yangi',
                            'processing' => 'Tayyorlanmoqda',
                            'ready' => 'Tayyor',
                            'on_the_way' => 'Yetkazilmoqda',
                            'completed' => 'Yetkazildi',
                            'cancelled' => 'Bekor qilingan',
                        ];
                    @endphp
                    @forelse(($orders ?? collect())->take(5) as $order)
                    @php
                        $stKey = (string) data_get($order, 'status', 'new');
                        $stText = $uzStatusMap[$stKey] ?? $stKey;
                        $stClass = in_array($stKey, ['completed', 'ready'], true) ? 'completed' : ($stKey === 'cancelled' ? 'cancelled' : 'pending');
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ data_get($order,'customer_name', data_get($order,'name','Mijoz')) }}</strong>
                            <div style="font-size:11px;color:var(--muted)">
                                @if(data_get($order, 'order_number'))#{{ data_get($order, 'order_number') }} · @endif{{ optional($order->created_at)->format('d.m · H:i') ?? '' }}
                            </div>
                        </td>
                        <td style="font-size:12.5px;color:var(--muted);white-space:nowrap">
                            {{ optional($order->created_at)->format('d.m.Y · H:i') ?? '—' }}
                        </td>
                        <td style="white-space:nowrap">{{ number_format((float)data_get($order,'total',0), 0, '.', ' ') }} so‘m</td>
                        <td><span class="status {{ $stClass }}">{{ $stText }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty">Hozircha buyurtmalar yo‘q</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div>
            <div class="panel">
                <div class="panel-head"><div><h3>Yangi foydalanuvchilar</h3><p>Oxirgi ro‘yxatdan o‘tganlar</p></div></div>
                @forelse(($users ?? collect())->take(5) as $user)
                <div class="user-row" data-customer="{{ $user->id }}" style="cursor:pointer" title="Mijoz kartasi">
                    <div class="avatar">{{ strtoupper(substr(data_get($user,'name','U'),0,1)) }}</div>
                    <div style="min-width:0">
                        <strong>{{ data_get($user,'name','Foydalanuvchi') }}</strong>
                        <span>{{ data_get($user,'email','') }}</span>
                    </div>
                </div>
                @empty
                <div class="empty">Hozircha foydalanuvchilar yo‘q</div>
                @endforelse
                <button class="link-btn" style="margin-top:14px" data-goto="users">Barcha foydalanuvchilar</button>
            </div>

            <div class="panel">
                <div class="panel-head"><div><h3>Tezkor amallar</h3><p>Vaqtingizni tejang</p></div></div>
                <button class="primary-btn" style="width:100%;margin-bottom:10px" data-goto="add-product">
                    <i data-lucide="plus"></i> Mahsulot qo‘shish
                </button>
                <button class="secondary-btn" style="width:100%" data-goto="orders">Buyurtmalarni ko‘rish</button>
            </div>
        </div>
    </div>
</section>


<!-- ORDERS -->

<!-- ORDERS -->
<section class="page" id="orders">
    <div class="section-heading">
        <div>
            <h2>Buyurtmalar</h2>
            <p>Bugungi tushum, kuryer biriktirish va istalgan sana bo‘yicha buyurtmalar tarixi</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Bugungi buyurtmalar</span><div class="stat-icon"><i data-lucide="calendar-check"></i></div></div>
            <div class="stat-number" id="statTodayCount">{{ $todayOrdersCount ?? 0 }}</div>
            <div class="stat-bottom">Kecha: {{ $yesterdayOrdersCount ?? 0 }} ta buyurtma</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Yangi buyurtmalar</span><div class="stat-icon"><i data-lucide="bell-ring"></i></div></div>
            <div class="stat-number" id="statNewCount">{{ $newOrdersCount ?? 0 }}</div>
            <div class="stat-bottom">Tasdiqlash kutilmoqda</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Bugungi tushum</span><div class="stat-icon"><i data-lucide="banknote"></i></div></div>
            <div class="stat-number" id="statTodayRevenue">{{ number_format($todayRevenue ?? 0, 0, '.', ' ') }} <small>so‘m</small></div>
            <div class="stat-bottom">Kecha: {{ number_format($yesterdayRevenue ?? 0, 0, '.', ' ') }} so‘m</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Tanlangan davr</span><div class="stat-icon"><i data-lucide="trending-up"></i></div></div>
            <div class="stat-number" id="filteredRevenue">{{ number_format($orders->where('status', '!=', 'cancelled')->sum('total'), 0, '.', ' ') }} <small>so‘m</small></div>
            <div class="stat-bottom" id="filteredCount">{{ $orders->count() }} ta buyurtma ko‘rsatilmoqda</div>
        </div>
    </div>

    <div class="panel">

        @if(session('success'))
            <div class="alert ok">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert err">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->has('courier_id'))
            <div style="padding:12px;background:#fff0f0;color:#c62828;margin-bottom:15px;font-weight:600;">
                {{ $errors->first('courier_id') }}
            </div>
        @endif

        <div class="ord-toolbar">
            <input type="text" id="orderSearch" class="ord-search"
                   placeholder="Buyurtma #, mijoz ismi, telefon yoki manzil...">

            <select id="orderStatusFilter" class="ord-select">
                <option value="">Barcha holatlar</option>
                <option value="new">Yangi</option>
                <option value="processing">Tayyorlanmoqda</option>
                <option value="ready">Tayyor</option>
                <option value="on_the_way">Yetkazilmoqda</option>
                <option value="completed">Yetkazildi</option>
                <option value="cancelled">Bekor qilingan</option>
            </select>

            <input type="date" id="orderDatePicker" class="ord-date-input" title="Istalgan sanani tanlang">

            <button type="button" id="exportOrdersCsv" class="ord-export-btn">
                <i data-lucide="download"></i> Excel (CSV)
            </button>
        </div>

        <div class="ord-date-pills" id="orderDatePills">
            <button type="button" class="ord-pill active" data-range="all">Hammasi</button>
            <button type="button" class="ord-pill" data-range="today">Bugun</button>
            <button type="button" class="ord-pill" data-range="yesterday">Kecha</button>
            <button type="button" class="ord-pill" data-range="week">Oxirgi 7 kun</button>
            <button type="button" class="ord-pill" data-range="month">Shu oy</button>
        </div>

        <div class="table-wrap">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>Buyurtma / Sana</th>
                        <th>Mijoz</th>
                        <th>Mahsulotlar</th>
                        <th>Summa</th>
                        <th>Holat</th>
                        <th>Kuryer</th>
                        <th>Amal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        @php
                            $orderPayload = [
                                'id' => $order->id,
                                'order_number' => $order->order_number,
                                'customer_name' => $order->customer_name,
                                'customer_phone' => $order->customer_phone,
                                'address' => $order->address,
                                'note' => $order->note,
                                'scheduled_at' => $order->scheduled_at?->format('d.m.Y H:i'),
                                'latitude' => $order->latitude,
                                'longitude' => $order->longitude,
                                'delivery_type' => $order->delivery_type,
                                'payment_method' => $order->payment_method,
                                'subtotal' => (float) $order->subtotal,
                                'discount' => $order->discountTotal(),
                                'promo_code' => $order->promo_code,
                                'delivery_fee' => (float) $order->delivery_fee,
                                'total' => (float) $order->total,
                                'status' => $order->status,
                                'courier' => $order->courier?->name,
                                'delivery_fee_url' => route('admin.orders.delivery-fee', $order->id),
                                'created_at' => $order->created_at->format('d.m.Y H:i'),
                                'items' => $order->items->map(fn($it) => [
                                    'name' => $it->product_name,
                                    'quantity' => (int) $it->quantity,
                                    'price' => (float) $it->price,
                                    'total' => (float) $it->total,
                                ])->values()->all(),
                            ];
                        @endphp
                        <tr class="ord-row"
                            data-order-id="{{ $order->id }}"
                            data-status="{{ $order->status }}"
                            data-date="{{ $order->created_at->format('Y-m-d') }}"
                            data-total="{{ (float) $order->total }}"
                            data-order='@json($orderPayload)'>
                            <td>
                                <span class="ord-code">#{{ $order->order_number }}</span>
                                <span class="ord-date">{{ $order->created_at->format('d.m.Y · H:i') }}</span>
                                @if($order->scheduled_at)
                                    <span class="ord-pre">🗓 {{ $order->scheduled_at->format('d.m · H:i') }}</span>
                                @endif
                            </td>

                            <td>
                                <span class="ord-cust-name">{{ $order->customer_name }}</span>
                                <a class="ord-phone" href="tel:{{ preg_replace('/\s+/', '', $order->customer_phone) }}">
                                    {{ $order->customer_phone }}
                                </a>
                                @if($order->address)
                                    <span class="ord-addr">{{ $order->address }}</span>
                                @endif
                                @if($order->latitude && $order->longitude)
                                    <a class="ord-map-mini" target="_blank" rel="noopener"
                                       href="https://yandex.com/maps/?pt={{ $order->longitude }},{{ $order->latitude }}&z=17&l=map">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:3px" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Xaritada ochish
                                    </a>
                                @endif
                                @if($order->distance_km)
                                    <div style="font-size:11.5px;color:var(--green);font-weight:700;margin-top:3px">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:3px" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg>{{ $order->branch_name ?? 'Filial' }} · {{ number_format((float) $order->distance_km, 2, '.', '') }} km · {{ number_format((float) ($order->courier_pay ?? 0), 0, '.', ' ') }} so‘m
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="ord-items-list">
                                    @foreach($order->items as $item)
                                        <div>{{ $item->product_name }} <strong>× {{ $item->quantity }}</strong></div>
                                    @endforeach
                                </div>
                                <div class="ord-badges">
                                    <span class="ord-tag {{ $order->delivery_type === 'delivery' ? 'delivery' : '' }}">
                                        {{ $order->delivery_type === 'delivery' ? 'Yetkazib berish' : 'Olib ketish' }}
                                    </span>
                                    @if($order->payment_method === 'click')
                                        <span class="ord-tag" style="background:#E0F2FE;color:#0369A1;border-color:#7DD3FC"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3h-1M14 20h3M20 20h1"/></svg>QR-kod orqali</span>
                                    @elseif($order->payment_method === 'payme')
                                        <span class="ord-tag" style="background:#CCFBF1;color:#0F766E;border-color:#5EEAD4">💳 Payme / QR-kod orqali</span>
                                    @elseif($order->payment_method === 'card')
                                        <span class="ord-tag" style="background:#EEF2FF;color:#3730A3;border-color:#A5B4FC">💳 Karta / QR-kod orqali</span>
                                    @else
                                        <span class="ord-tag">💵 Naqd</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="ord-price">{{ number_format((float)$order->total, 0, '.', ' ') }} so‘m</span>
                            </td>

                            <td>
                                <select class="status-select st-{{ $order->status }} js-order-status"
                                        data-order-id="{{ $order->id }}"
                                        data-url="{{ route('admin.orders.status', $order->id) }}">
                                    <option value="new" {{ $order->status === 'new' ? 'selected' : 'hidden disabled' }}>Yangi</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Tayyorlanmoqda</option>
                                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Tayyor</option>
                                    <option value="on_the_way" {{ $order->status === 'on_the_way' ? 'selected' : '' }}>Yetkazilmoqda</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Yetkazildi</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Bekor qilingan</option>
                                </select>
                            </td>

                            <td class="js-order-courier-cell"
                                data-order-id="{{ $order->id }}"
                                data-delivery-type="{{ $order->delivery_type }}"
                                data-courier-name="{{ $order->courier?->name ?? '' }}">
                                @if($order->delivery_type === 'delivery')
                                    @if($order->courier)
                                        <span class="ord-tag" style="background:var(--green-soft);color:var(--green);border-color:#C6DFBA">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:5px" aria-hidden="true"><circle cx="5.5" cy="17.5" r="2.5"/><circle cx="18.5" cy="17.5" r="2.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm-3 11.5V14l-3-3 4-3 2 3h3"/></svg>{{ $order->courier->name }}
                                        </span>
                                    @else
                                        <span class="ord-tag">⏳ Kuryer kutilmoqda</span>
                                    @endif
                                @else
                                    <span class="ord-tag">Olib ketish</span>
                                @endif
                            </td>

                            <td>
                                <div class="ord-actions">
                                    <button type="button" class="ord-detail-btn js-order-detail">
                                        Batafsil
                                    </button>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                                          class="js-delete-order"
                                          data-number="{{ $order->order_number }}"
                                          data-name="{{ $order->customer_name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ord-del-icon" title="O‘chirish" aria-label="O‘chirish">
                                            <i data-lucide="trash-2" style="width:15px;height:15px"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="ord-empty-row">
                            <td colspan="7" class="empty">Hozircha buyurtmalar yo‘q</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- BUYURTMA TAFSILOTI MODALI -->
<div class="od-modal" id="orderDetailModal" aria-hidden="true">
    <div class="od-card" role="dialog" aria-modal="true" aria-labelledby="odTitle">
        <div class="od-head">
            <div>
                <h3 id="odTitle">Buyurtma tafsiloti</h3>
                <small id="odDate" style="color:var(--muted)"></small>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <button type="button" class="ord-export-btn" id="odPrintBtn" style="height:36px">
                    <i data-lucide="printer"></i> Chek chiqarish
                </button>
                <button type="button" class="od-close" id="odClose" aria-label="Yopish">&times;</button>
            </div>
        </div>
        <div class="od-grid" id="odMeta"></div>
        <table class="od-items-table">
            <thead>
                <tr><th>Mahsulot</th><th>Soni</th><th>Narxi</th><th>Jami</th></tr>
            </thead>
            <tbody id="odItems"></tbody>
        </table>
        <div class="od-totals" id="odTotals"></div>
    </div>
</div>

<!-- YANGI BUYURTMA BILDIRISHNOMASI -->
<div class="live-toast" id="liveOrderToast" role="status" aria-live="polite">
    <span id="liveOrderMsg">Yangi buyurtma keldi!</span>
    <button type="button" onclick="location.hash='orders';location.reload()">Yangilash</button>
</div>



<!-- PRODUCTS -->
@php
    \App\Http\Controllers\Admin\ProductController::autoResetDailyStopList();
    $allProducts = \App\Models\Product::with('category')->inCatalogOrder()->get();
    $stoppedCount = $allProducts->filter(fn($item) => !((bool) ($item->is_active ?? true)))->count();
    $canEditProducts = \Illuminate\Support\Facades\Route::has('admin.products.update')
        && \Illuminate\Support\Facades\Route::has('admin.products.destroy');
    $allCategories = \App\Models\Category::orderBy('name')->get();
@endphp
<section class="page" id="products">
    <div class="section-heading">
        <div><h2>Mahsulotlar</h2><p>Qo‘shilgan mahsulotlar: {{ $allProducts->count() }} ta — tahrirlang yoki o‘chiring</p></div>
        <button class="primary-btn" data-goto="add-product"><i data-lucide="plus"></i> Mahsulot qo‘shish</button>
    </div>

    @if(session('product_success'))<div class="alert ok">{{ session('product_success') }}</div>@endif
    <div id="stoplistBanner" style="{{ $stoppedCount > 0 ? 'display:flex' : 'display:none' }};align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:12px 16px;margin-bottom:16px;border-radius:14px;background:#FFF4E5;border:1px solid rgba(180,95,20,.26);color:#6B3410">
        <div style="font-size:13.5px;font-weight:600">
            Stop-listda <strong id="stoplistCount">{{ $stoppedCount }}</strong> ta mahsulot vaqtincha yashirilgan
            <span style="opacity:.75;font-weight:500"> · Har kuni ertalab 07:00 da avtomatik qayta yoqiladi</span>
        </div>
        <button type="button" id="restoreAllStockBtn" data-url="{{ route('admin.products.restore-all') }}" class="primary-btn" style="height:36px;padding:0 14px;font-size:12.5px">Barchasini yoqish</button>
    </div>
    @if($errors->getBag('productEdit')->any())
        <div class="alert err">
            @foreach($errors->getBag('productEdit')->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @unless($canEditProducts)
        <div class="alert err">Tahrirlash va o‘chirish ishlashi uchun <b>admin.products.update</b> va <b>admin.products.destroy</b> route’larini qo‘shing.</div>
    @endunless

    <div class="panel">
        <div class="filters"><input type="text" class="table-search" placeholder="Mahsulot nomi..."><span class="ps-hint" id="psHint" role="status">⋮⋮ belgisidan ushlab sudrang — saytdagi tartib shunday bo‘ladi</span></div>
        <div class="table-wrap">
        <table style="min-width:760px">
            <thead><tr><th>Mahsulot</th><th>Narxi</th><th>Kategoriya</th><th>Holati</th><th>Amallar</th></tr></thead>
            <tbody id="psBody" data-url="{{ route('admin.products.reorder') }}">
            @forelse($allProducts as $p)
            @php
                $img = $p->image ? asset('storage/'.$p->image) : '';
                $isPromo = $p->is_promo && (float) $p->promo_price > 0 && (float) $p->promo_price < (float) $p->price;
                $isAvail = (bool) ($p->is_active ?? true);
            @endphp
            <tr class="{{ $isAvail ? '' : 'is-stopped-row' }}" data-pid="{{ $p->id }}">
                <td><div class="product-cell">
                    <button type="button" class="ps-handle" title="Tartibni o‘zgartirish" aria-label="{{ $p->name }} tartibini o‘zgartirish">⋮⋮</button>
                    @if($img)<img class="product-img" loading="lazy" decoding="async" src="{{ $img }}" alt="">@else<div class="product-img"></div>@endif
                    <div>
                        <strong>{{ $p->name }}</strong>
                        @if($p->description)<span class="pd-desc">{{ $p->description }}</span>@endif
                    </div>
                </div></td>
                <td>
                    @if($isPromo)
                        <s class="pd-old">{{ number_format((float) $p->price) }}</s>
                        <strong style="color:var(--red)">{{ number_format((float) $p->promo_price) }} so‘m</strong>
                    @else
                        {{ number_format((float) $p->price) }} so‘m
                    @endif
                </td>
                <td>{{ $p->category->name ?? '—' }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                        <button type="button"
                                class="stock-toggle js-toggle-stock {{ $isAvail ? 'is-on' : 'is-off' }}"
                                data-url="{{ route('admin.products.toggle-active', $p->id) }}"
                                title="1 klik bilan menyuda ko‘rsatish yoki yashirish">
                            <span class="st-dot"></span>
                            <span class="st-lbl">{{ $isAvail ? 'Mavjud' : 'Tugadi' }}</span>
                        </button>
                        @if($isPromo)<span class="status pending">Chegirmada</span>@endif
                    </div>
                </td>
                <td>
                    @if($canEditProducts)
                    <div class="row-actions">
                        <button type="button" class="secondary-btn btn-sm js-edit-product"
                                data-id="{{ $p->id }}"
                                data-name="{{ $p->name }}"
                                data-price="{{ (float) $p->price }}"
                                data-category="{{ $p->category_id }}"
                                data-desc="{{ $p->description }}"
                                data-name-ru="{{ $p->name_ru }}"
                                data-name-en="{{ $p->name_en }}"
                                data-desc-ru="{{ $p->description_ru }}"
                                data-desc-en="{{ $p->description_en }}"
                                data-img="{{ $img }}">
                            <i data-lucide="pencil" style="width:15px;height:15px"></i> Tahrirlash
                        </button>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST"
                              class="js-delete-form" data-name="{{ $p->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-btn"><i data-lucide="trash-2" style="width:15px;height:15px"></i> O‘chirish</button>
                        </form>
                    </div>
                    @else —
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="empty">Mahsulotlar hali qo‘shilmagan. “Mahsulot qo‘shish” orqali birinchisini kiriting.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    @if($canEditProducts)
    <!-- TAHRIRLASH OYNASI -->
    <div class="pm-modal" id="productModal" aria-hidden="true">
        <div class="pm-card" role="dialog" aria-modal="true" aria-labelledby="pmTitle">
            <div class="panel-head">
                <div><h3 id="pmTitle">Mahsulotni tahrirlash</h3><p>O‘zgartirib, “Saqlash” ni bosing</p></div>
                <button type="button" class="top-icon" id="pmClose" aria-label="Yopish"><i data-lucide="x"></i></button>
            </div>
            <form id="productEditForm" method="POST" enctype="multipart/form-data"
                  data-action="{{ route('admin.products.update', '__ID__') }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field"><label>Mahsulot nomi</label><input name="name" required></div>
                    <div class="field"><label>Narxi (so‘m)</label><input type="number" name="price" min="0" required></div>
                    <div class="field">
                        <label>Kategoriya</label>
                        <select name="category_id" required>
                            <option value="">Kategoriyani tanlang</option>
                            @foreach($allCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Yangi rasm (ixtiyoriy)</label>
                        <input type="file" name="image" accept="image/*" class="js-crop-input" data-preview="pmImg">
                        <div class="pm-current"><img class="product-img" id="pmImg" alt="" hidden><span>Rasm tanlasangiz, kadrni moslash oynasi ochiladi</span></div>
                    </div>
                    <div class="field full"><label>Tavsif (O‘zbekcha)</label><textarea name="description"></textarea></div>
                    <div class="field"><label>Nomi (Ruscha)</label><input name="name_ru" placeholder="Avtomatik tarjima"></div>
                    <div class="field"><label>Nomi (Inglizcha)</label><input name="name_en" placeholder="Avtomatik tarjima"></div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
                    <button class="secondary-btn" type="button" id="pmCancel">Bekor qilish</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</section>

<!-- USERS -->
<section class="page" id="users">
    <div class="section-heading">
        <div><h2>Foydalanuvchilar</h2><p>Saytda ro‘yxatdan o‘tgan barcha foydalanuvchilar</p></div>
    </div>

    @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
    @if(session('user_reset_error'))<div class="alert err">{{ session('user_reset_error') }}</div>@endif
    @if($errors->getBag('userReset')->any())<div class="alert err">{{ $errors->getBag('userReset')->first() }}</div>@endif

    @if(session('user_reset'))
        <div class="panel" style="margin-bottom:20px;border-left:3px solid var(--green)">
            <div class="panel-head">
                <div><h3>{{ session('user_reset.name') }} uchun yangi parol</h3><p>Bu ma’lumotlarni mijozga ayting. Parol keyin qayta ko‘rsatilmaydi.</p></div>
            </div>
            <div class="form-grid">
                <div class="field"><label for="resetUserLogin">Login</label><input id="resetUserLogin" readonly value="{{ session('user_reset.login') }}"></div>
                <div class="field"><label for="resetUserPassword">Yangi parol</label><input id="resetUserPassword" readonly value="{{ session('user_reset.password') }}"></div>
            </div>
        </div>
    @endif

    <div class="panel" style="margin-bottom:20px">
        <div class="panel-head">
            <div><h3>Mijoz parolini tiklash</h3><p>Qo‘ng‘iroq qilgan mijozning telefon raqamini kiriting</p></div>
        </div>
        <form action="{{ route('users.reset-password') }}" method="POST" onsubmit="return confirm('Bu mijozga yangi parol berilsinmi?')">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="resetUserPhone">Telefon raqami</label>
                    <input id="resetUserPhone" name="phone" type="tel" value="+998 " required maxlength="20" placeholder="+998 90 123 45 67">
                </div>
            </div>
            <div class="form-actions">
                <button class="primary-btn" type="submit"><i data-lucide="key-round"></i> Yangi parol berish</button>
            </div>
        </form>
    </div>

    <div class="stats" style="grid-template-columns:minmax(0,320px)">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Jami foydalanuvchilar</span><div class="stat-icon"><i data-lucide="users"></i></div></div>
            <div class="stat-number">{{ number_format($usersCount ?? 0) }}</div>
            <div class="stat-bottom">Barcha ro‘yxatdan o‘tganlar</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div><h3>Foydalanuvchilar ro‘yxati</h3><p>Bazadan olingan ma’lumotlar</p></div>
        </div>
        <div class="filters">
            <input type="text" class="table-search" placeholder="Ism yoki email orqali qidirish...">
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>ID</th><th>Foydalanuvchi</th><th>Email</th><th>Ro‘yxatdan o‘tgan</th><th>Xaridlar</th><th>Holati</th><th>Amallar</th></tr>
                </thead>
                <tbody>
                    @forelse(($users ?? collect()) as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <div class="product-cell">
                                    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <button type="button" class="cust-link" data-customer="{{ $user->id }}">{{ $user->name }}</button>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td style="white-space:nowrap">
                                <strong>{{ number_format($customerCards[$user->id]['spent'] ?? 0, 0, '.', ' ') }} so‘m</strong>
                                <div style="font-size:11.5px;color:var(--muted)">{{ $customerCards[$user->id]['orders'] ?? 0 }} ta buyurtma</div>
                            </td>
                            <td><span class="status completed">Ro‘yxatdan o‘tgan</span></td>
                            <td>
                              <div class="cust-actions">
                                <button type="button" class="ord-detail-btn" data-customer="{{ $user->id }}"><i data-lucide="id-card" style="width:15px;height:15px"></i> Karta</button>
                                @if(!$user->is_admin && !$user->is_courier)
                                    <form action="{{ route('users.reset-password') }}" method="POST" onsubmit="return confirm('Bu mijozga yangi parol berilsinmi?')">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                        <button type="submit" class="ord-detail-btn"><i data-lucide="key-round" style="width:15px;height:15px"></i> Parol</button>
                                    </form>
                                @endif
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                          onsubmit="return confirm('{{ $user->name }} foydalanuvchisini o‘chirmoqchimisiz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger-btn"><i data-lucide="trash-2" style="width:15px;height:15px"></i> O‘chirish</button>
                                    </form>
                                @else
                                    <span class="muted-note">Bu sizning hisobingiz</span>
                                @endif
                              </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Hozircha foydalanuvchilar yo‘q</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($users) && method_exists($users, 'links'))
        <div class="pagination-wrap">{{ $users->links() }}</div>
        @endif
    </div>
</section>

<!-- COURIERS -->
<section class="page" id="couriers">
    <div class="section-heading">
        <div><h2>Kuryerlar</h2><p>Yangi kuryer yarating va unga kirish login-parolini bering</p></div>
    </div>

    @if(session('courier_credentials'))
        <div class="panel" style="margin-bottom:20px;border-left:3px solid var(--green)">
            <div class="panel-head">
                <div><h3>Kuryer muvaffaqiyatli yaratildi</h3><p>Quyidagi ma’lumotlarni kuryerga yuboring. Parol keyin qayta ko‘rsatilmaydi.</p></div>
            </div>
            <div class="form-grid">
                <div class="field"><label>Kuryer</label><input readonly value="{{ session('courier_credentials.name') }}"></div>
                <div class="field"><label>Login</label><input id="newCourierLogin" readonly value="{{ session('courier_credentials.email') }}"></div>
                <div class="field"><label>Vaqtinchalik parol</label><input id="newCourierPassword" readonly value="{{ session('courier_credentials.password') }}"></div>
            </div>
            <div class="form-actions">
                <button class="primary-btn" type="button" onclick="copyCourierCredentials()"><i data-lucide="copy"></i> Login va parolni nusxalash</button>
                <a class="secondary-btn" href="{{ route('courier.login') }}" target="_blank" rel="noopener">Kuryer kirish sahifasi</a>
            </div>
        </div>
    @endif

    @if(session('courier_success'))<div class="alert ok">{{ session('courier_success') }}</div>@endif
    @if(session('courier_error'))<div class="alert err">{{ session('courier_error') }}</div>@endif

    @if($errors->has('name') || $errors->has('phone'))
        <div class="alert err">
            @foreach($errors->get('name') as $error)<div>{{ $error }}</div>@endforeach
            @foreach($errors->get('phone') as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="panel">
        <div class="panel-head">
            <div><h3>Yangi kuryer yaratish</h3><p>Tizim avtomatik maxsus login va parol yaratadi</p></div>
        </div>
        <form action="{{ route('admin.couriers.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="courierName">Kuryer ismi</label>
                    <input id="courierName" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Masalan: Azizbek">
                </div>
                <div class="field">
                    <label for="courierPhone">Telefon raqami</label>
                    <input id="courierPhone" name="phone" value="{{ old('phone', '+998 ') }}" required maxlength="30" placeholder="+998 90 123 45 67">
                </div>
            </div>
            <div class="form-actions">
                <button class="primary-btn" type="submit"><i data-lucide="user-plus"></i> Kuryer yaratish</button>
            </div>
        </form>
    </div>

    @php
        $courierList = \App\Models\User::where('is_courier', true)->latest()->get();
        $todayStart = today();
        $monthStart = now()->startOfMonth();
        $courierFeeRate = (int) (($siteSettings['courier_fee'] ?? 10000));
        $courierKmRate = (int) (($siteSettings['courier_km_rate'] ?? 2500));
        $courierMinFee = (int) (($siteSettings['courier_min_fee'] ?? 0));
    @endphp
    @include('partials.admin-courier-settlements')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Mavjud kuryerlar va hisobot</h3>
                <p>{{ $courierList->count() }} ta kuryer — 1 km narxi: <strong style="color:var(--ink)">{{ number_format($courierKmRate, 0, '.', ' ') }} so‘m</strong>@if($courierMinFee > 0) · Minimal: <strong style="color:var(--ink)">{{ number_format($courierMinFee, 0, '.', ' ') }} so‘m</strong>@endif (<a href="#settings" onclick="openPage('settings');return false" style="color:var(--brown);text-decoration:underline">o‘zgartirish</a>)</p>
            </div>
        </div>
        <div class="table-wrap">
            <table style="min-width:960px">
                <thead><tr><th>Kuryer / Login</th><th>Telefon</th><th>Faol</th><th>Bugun</th><th>Shu oy</th><th>Xizmat haqqi (bugun / oy)</th><th>Jami summa</th><th>Amal</th></tr></thead>
                <tbody>
                @forelse($courierList as $courier)
                    @php
                        $cOrders = $orders->where('courier_id', $courier->id);
                        $cActive = $cOrders->whereIn('status', ['processing', 'ready', 'on_the_way'])->count();
                        $cDone = $cOrders->where('status', 'completed');
                        $cToday = $cDone->filter(fn($o) => $o->created_at->isSameDay($todayStart));
                        $cMonth = $cDone->filter(fn($o) => $o->created_at->gte($monthStart));
                        $calcPay = function ($o) use ($courierKmRate, $courierMinFee, $courierFeeRate) {
                            if ($o->courier_pay !== null && (float) $o->courier_pay > 0) {
                                return (float) $o->courier_pay;
                            }
                            if ($o->distance_km !== null && (float) $o->distance_km > 0) {
                                return max($courierMinFee, round(((float) $o->distance_km * $courierKmRate) / 100) * 100);
                            }
                            return (float) $o->delivery_fee > 0 ? (float) $o->delivery_fee : $courierFeeRate;
                        };
                        $payToday = $cToday->sum($calcPay);
                        $payMonth = $cMonth->sum($calcPay);
                        $kmToday = $cToday->sum(fn($o) => (float) ($o->distance_km ?? 0));
                        $kmMonth = $cMonth->sum(fn($o) => (float) ($o->distance_km ?? 0));
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $courier->name }}</strong>
                            <div style="font-size:12px;color:var(--muted)">{{ $courier->email }}</div>
                        </td>
                        <td>
                            @if($courier->phone)
                                <a class="ord-phone" href="tel:{{ preg_replace('/\s+/', '', $courier->phone) }}">{{ $courier->phone }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="status {{ $cActive > 0 ? 'pending' : 'completed' }}">{{ $cActive }} ta</span></td>
                        <td>
                            <strong>{{ $cToday->count() }} ta</strong>
                            <div style="font-size:12px;color:var(--muted);white-space:nowrap">{{ number_format($kmToday, 1, '.', '') }} km · {{ number_format($cToday->sum('total'), 0, '.', ' ') }} so‘m</div>
                        </td>
                        <td>
                            <strong>{{ $cMonth->count() }} ta</strong>
                            <div style="font-size:12px;color:var(--muted);white-space:nowrap">{{ number_format($kmMonth, 1, '.', '') }} km · {{ number_format($cMonth->sum('total'), 0, '.', ' ') }} so‘m</div>
                        </td>
                        <td>
                            <strong style="color:var(--brown);white-space:nowrap">{{ number_format($payToday, 0, '.', ' ') }} so‘m</strong>
                            <div style="font-size:12px;color:var(--muted);white-space:nowrap">Oy: {{ number_format($payMonth, 0, '.', ' ') }} so‘m</div>
                        </td>
                        <td>
                            <strong>{{ $cDone->count() }} ta</strong>
                            <div style="font-size:12px;color:var(--green);font-weight:700;white-space:nowrap">{{ number_format($cDone->sum('total'), 0, '.', ' ') }} so‘m</div>
                        </td>
                        <td>
                            @if(!$courier->is_admin && auth()->id() !== $courier->id)
                                <div class="row-actions">
                                    <form action="{{ route('admin.couriers.destroy', $courier->id) }}" method="POST"
                                          class="js-delete-courier" data-name="{{ $courier->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger-btn"><i data-lucide="trash-2" style="width:15px;height:15px"></i> O‘chirish</button>
                                    </form>
                                </div>
                            @else
                                <span class="muted-note">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Hozircha kuryerlar yo‘q. Yuqoridagi forma orqali birinchi kuryerni yarating.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@include('partials.admin-product-sort')

<!-- ADD PRODUCT -->
<section class="page" id="add-product">
    <div class="section-heading"><div><h2>Mahsulot qo‘shish</h2><p>Katalogga yangi mahsulot kiriting</p></div></div>
    <div class="panel">
        @if(session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert err">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="field"><label>Mahsulot nomi</label><input name="name" value="{{ old('name') }}" required placeholder="Masalan: Shokoladli kulcha"></div>
                <div class="field"><label>Narxi (so‘m)</label><input type="number" name="price" value="{{ old('price') }}" min="0" required placeholder="25000"></div>
                <div class="field">
                    <label>Kategoriya</label>
                    <select name="category_id" required>
                        <option value="">Kategoriyani tanlang</option>
                        @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Mahsulot rasmi</label>
                    <input type="file" name="image" accept="image/*" class="js-crop-input" data-preview="addImgPreview" data-preview-wrap="addImgPreviewWrap" required>
                    <div class="crop-preview-row" id="addImgPreviewWrap" hidden>
                        <img id="addImgPreview" alt="Tanlangan rasm">
                        <button type="button" class="crop-recrop-btn" id="addImgRecrop">Kadrni o‘zgartirish</button>
                    </div>
                </div>
                <div class="field full"><label>Tavsif (O‘zbekcha)</label><textarea name="description" placeholder="Mahsulot haqida ma’lumot...">{{ old('description') }}</textarea></div>
                <div class="field"><label>Nomi (Ruscha — ixtiyoriy)</label><input name="name_ru" value="{{ old('name_ru') }}" placeholder="Bo‘sh qoldirilsa, avtomatik tarjima qilinadi"></div>
                <div class="field"><label>Nomi (Inglizcha — ixtiyoriy)</label><input name="name_en" value="{{ old('name_en') }}" placeholder="Bo‘sh qoldirilsa, avtomatik tarjima qilinadi"></div>
            </div>
            <div class="form-actions">
                <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
                <button class="secondary-btn" type="reset">Tozalash</button>
            </div>
        </form>
    </div>
</section>

<!-- CATEGORIES -->
<section class="page" id="categories">
    <div class="section-heading"><div><h2>Kategoriyalar</h2><p>Mahsulot turlarini shu yerning o‘zida boshqaring</p></div></div>

    @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
    @if($errors->category->any())
        <div class="alert err">
            @foreach($errors->category->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="panel">
        <div class="panel-head"><div><h3>Yangi kategoriya</h3><p>Nom kiriting, rasm ixtiyoriy</p></div></div>
        <form class="cat-form" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="field"><label>Kategoriya nomi (O‘zbekcha)</label><input name="name" required placeholder="Masalan: Ichimliklar"></div>
            <div class="field"><label>Nomi (Ruscha — ixtiyoriy)</label><input name="name_ru" placeholder="Bo‘sh qoldirilsa, avtomatik tarjima qilinadi"></div>
            <div class="field"><label>Nomi (Inglizcha — ixtiyoriy)</label><input name="name_en" placeholder="Bo‘sh qoldirilsa, avtomatik tarjima qilinadi"></div>
            <div class="field"><label>Rasm (ixtiyoriy)</label><input type="file" name="image" accept="image/*"></div>
            <button class="primary-btn" type="submit"><i data-lucide="plus"></i> Qo‘shish</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head"><div><h3>Kategoriyalar ro‘yxati</h3><p>Nomi yoki rasmini o‘zgartirib, “Saqlash” ni bosing</p></div></div>
        <div class="table-wrap">
        <table style="min-width:680px">
            <thead><tr><th>Kategoriya</th><th>Ruscha nomi</th><th>Inglizcha nomi</th><th>Mahsulotlar</th><th>Yangi rasm</th><th>Amallar</th></tr></thead>
            <tbody>
            @forelse(\App\Models\Category::withCount('products')->orderBy('name')->get() as $cat)
            <tr>
                <td><div class="product-cell">
                    @if($cat->image)
                    <img class="product-img" loading="lazy" decoding="async" src="{{ asset('storage/'.$cat->image) }}" alt="">
                    @else <div class="product-img"></div> @endif
                    <input class="inline-input" form="cat-upd-{{ $cat->id }}" name="name" value="{{ $cat->name }}" required>
                </div></td>
                <td><input class="inline-input" form="cat-upd-{{ $cat->id }}" name="name_ru" value="{{ $cat->name_ru }}" placeholder="Avtomatik tarjima"></td>
                <td><input class="inline-input" form="cat-upd-{{ $cat->id }}" name="name_en" value="{{ $cat->name_en }}" placeholder="Avtomatik tarjima"></td>
                <td>{{ $cat->products_count }} ta</td>
                <td><input class="inline-file" form="cat-upd-{{ $cat->id }}" type="file" name="image" accept="image/*"></td>
                <td>
                    <div class="row-actions">
                        <form id="cat-upd-{{ $cat->id }}" action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <button class="secondary-btn btn-sm" type="submit">Saqlash</button>
                        </form>
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                              onsubmit="return confirm('Kategoriyani o‘chirmoqchimisiz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-btn"><i data-lucide="trash-2" style="width:15px;height:15px"></i> O‘chirish</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty">Hozircha kategoriyalar yo‘q. Yuqoridan birinchisini qo‘shing.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</section>

<!-- PROMOS -->
@php
    $promoAll = \App\Models\Product::with('category')->orderBy('name')->get();
@endphp
<section class="page" id="promos">
    <div class="section-heading"><div><h2>Chegirmalar qo‘shish</h2><p>Har kuni 18:00 — 00:00 gacha amal qiladigan chegirma narxlarini o‘zingiz kiriting</p></div></div>

    @if(session('promo_success'))<div class="alert ok">{{ session('promo_success') }}</div>@endif

    <form action="{{ route('admin.promos.update') }}" method="POST" id="promoForm">
        @csrf
        <div class="promo-layout">
            <div class="panel">
                <div class="panel-head"><div><h3>Mahsulotlar</h3><p>Belgilang (✓) va chegirma narxini kiriting</p></div></div>
                <div class="filters"><input type="text" class="table-search-promo" id="promoSearch" placeholder="Mahsulot nomi..."></div>
                <div class="promo-list" id="promoList">
                @forelse($promoAll as $p)
                    @php
                        $img = $p->image ? asset('storage/'.$p->image) : '';
                        $old = (float) $p->price;
                        $new = (float) ($p->promo_price ?? 0);
                    @endphp
                    <div class="promo-row {{ $p->is_promo ? 'checked' : '' }}"
                         data-name="{{ $p->name }}" data-img="{{ $img }}" data-old="{{ $old }}">
                        <input type="checkbox" class="pr-check" name="product_ids[]" value="{{ $p->id }}" {{ $p->is_promo ? 'checked' : '' }}>
                        @if($img)<img class="product-img" loading="lazy" decoding="async" src="{{ $img }}" alt="">@else<div class="product-img"></div>@endif
                        <span class="pr-name">{{ $p->name }}<small class="pr-old">{{ number_format($old) }} so‘m</small></span>
                        <input type="number" class="pr-new" name="promo_price[{{ $p->id }}]" min="1" max="{{ (int) $old - 1 }}"
                               placeholder="Chegirma narxi" value="{{ $new > 0 ? (int) $new : '' }}" {{ $p->is_promo ? '' : 'disabled' }}>
                        @if($p->is_promo && \Illuminate\Support\Facades\Route::has('admin.promos.destroy'))
                            <button type="button" class="promo-remove-btn js-remove-promo"
                                    data-url="{{ route('admin.promos.destroy', $p->id) }}"
                                    data-name="{{ $p->name }}">Chegirmadan chiqarish</button>
                        @endif
                    </div>
                @empty
                    <div class="empty">Avval “Mahsulot qo‘shish” orqali mahsulot kiriting</div>
                @endforelse
                </div>
                <div class="promo-bar">
                    <span class="muted-note">Tanlangan: <strong id="promoCount" style="color:var(--ink)">0</strong> ta</span>
                    <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
                </div>
            </div>

            <div class="panel promo-preview" id="promoPreview">
                <div class="panel-head"><div><h3>Chegirma ko‘rinishi</h3><p>Saytda shunday ko‘rinadi</p></div></div>
                <div class="pv-empty" id="pvEmpty">Chap tomondan mahsulotni bosing</div>
                <div id="pvBody" hidden>
                    <img class="pv-img" id="pvImg" loading="lazy" decoding="async" alt="">
                    <div class="pv-name" id="pvName"></div>
                    <div class="pv-prices">
                        <span class="pv-old" id="pvOld"></span>
                        <span class="pv-arrow">→</span>
                        <span class="pv-new" id="pvNew"></span>
                        <span class="pv-badge" id="pvPct">—</span>
                    </div>
                    <div class="pv-state" id="pvState"></div>
                </div>
            </div>
        </div>
    </form>
</section>

<!-- SLAYDER VA GALEREYA -->
@php
    $heroSlidesList = \App\Http\Controllers\OrderController::heroSlides();
    $galleryList = \App\Http\Controllers\OrderController::galleryImages();
@endphp
<section class="page" id="media">
    <div class="section-heading"><div><h2>Bosh sahifa slayderi va Galereya</h2><p>Bayram rasmlari, videolar, ustidagi yozuvlar va galereya suratlarini kodga tegmasdan almashtiring</p></div></div>

    @if(session('media_success'))<div class="alert ok" style="margin-bottom:16px">{{ session('media_success') }}</div>@endif
    @if(session('media_error'))<div class="alert err" style="margin-bottom:16px">{{ session('media_error') }}</div>@endif
    @if($errors->hasAny(['media_file', 'gallery_file', 'thumb_file']))<div class="alert err" style="margin-bottom:16px">Faylni saqlab bo‘lmadi. Rasm JPG, PNG yoki WEBP, video esa MP4, WEBM yoki MOV formatida bo‘lishi kerak (80 MB gacha).</div>@endif

    <div class="panel" style="margin-bottom:22px">
        <div class="panel-head"><div><h3>Bosh sahifa slayderi ({{ count($heroSlidesList) }} ta slayd — Rasm yoki Video)</h3><p>Yangi slayd qo‘shing, mavjudini tahrirlang yoki o‘chiring. Rasm tanlasangiz 16:9 ramkaga qo‘lda moslash oynasi ochiladi.</p></div></div>
        <div class="media-grid" style="--media-min:310px">
            @foreach($heroSlidesList as $idx => $sl)
                <form method="POST" action="{{ route('admin.media.save') }}" enctype="multipart/form-data" style="border:1px solid var(--line-soft);border-radius:12px;padding:14px;background:#FFFDFA;display:grid;gap:10px">
                    @csrf
                    <input type="hidden" name="slide_index" value="{{ $idx }}">
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <strong style="color:var(--ink)">{{ $idx + 1 }}-slayd</strong>
                        <span class="status {{ $sl['type'] === 'video' ? 'pending' : 'completed' }}">{{ $sl['type'] === 'video' ? 'Video' : 'Rasm' }}</span>
                    </div>
                    <div style="aspect-ratio:16/9;border-radius:8px;overflow:hidden;background:#1A0D07;border:1px solid var(--line-soft)">
                        @if($sl['type'] === 'video')
                            <video id="slidePrev{{ $idx }}" data-src="{{ asset($sl['src']) }}" data-poster="{{ asset($sl['thumb'] ?? $sl['src']) }}" muted playsinline controls preload="none" style="width:100%;height:100%;object-fit:cover"></video>
                        @else
                            <img id="slidePrev{{ $idx }}" loading="lazy" decoding="async" src="{{ asset($sl['src']) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                        @endif
                    </div>
                    <div class="field">
                        <label>Turi</label>
                        <select name="type">
                            <option value="image" {{ $sl['type'] === 'image' ? 'selected' : '' }}>Rasm (16:9)</option>
                            <option value="video" {{ $sl['type'] === 'video' ? 'selected' : '' }}>Video (MP4/WebM)</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Yangi rasm yoki video</label>
                        <input type="file" name="media_file" accept="image/*,video/mp4,video/webm,video/quicktime" class="js-crop-input" data-crop-w="1280" data-crop-h="720" data-preview="slidePrev{{ $idx }}">
                    </div>
                    <div class="field">
                        <label>Rasm/video ustidagi katta sarlavha</label>
                        <input type="text" name="title" value="{{ $sl['title'] }}" placeholder="Masalan: Yangi yil muborak!">
                    </div>
                    <div class="field">
                        <label>Ustidagi qisqa matn</label>
                        <input type="text" name="subtitle" value="{{ $sl['subtitle'] }}" placeholder="Bayram dasturxoningizga mazali tortlar">
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                        <button type="submit" class="primary-btn" style="flex:1;justify-content:center"><i data-lucide="save"></i> Saqlash</button>
                        @if(count($heroSlidesList) > 1)
                            <button type="submit" name="delete" value="1" class="secondary-btn" style="color:#b91c1c;border-color:#fecaca" onclick="return confirm('{{ $idx + 1 }}-slayd o‘chirilsinmi?')">O‘chirish</button>
                        @endif
                    </div>
                </form>
            @endforeach

            <form method="POST" action="{{ route('admin.media.save') }}" enctype="multipart/form-data" style="border:2px dashed var(--amber);border-radius:12px;padding:14px;background:#FAF6EE;display:grid;gap:10px;align-content:start">
                @csrf
                <input type="hidden" name="action" value="add_slide">
                <strong style="color:var(--brown)">+ Yangi slayd qo‘shish</strong>
                <div style="aspect-ratio:16/9;border-radius:8px;overflow:hidden;background:#EFE8DA;border:1px solid var(--line-soft);display:grid;place-items:center">
                    <img id="newSlidePrev" src="" alt="" hidden style="width:100%;height:100%;object-fit:cover">
                    <span style="font-size:12px;color:var(--muted)">Rasm (16:9) yoki Video</span>
                </div>
                <div class="field">
                    <label>Turi</label>
                    <select name="type">
                        <option value="image">Rasm (16:9)</option>
                        <option value="video">Video (MP4/WebM)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Rasm yoki video fayli *</label>
                    <input type="file" name="media_file" accept="image/*,video/mp4,video/webm,video/quicktime" required class="js-crop-input" data-crop-w="1280" data-crop-h="720" data-preview="newSlidePrev">
                </div>
                <div class="field">
                    <label>Katta sarlavha (ixtiyoriy)</label>
                    <input type="text" name="title" placeholder="Masalan: Yangi yil muborak!">
                </div>
                <div class="field">
                    <label>Qisqa matn (ixtiyoriy)</label>
                    <input type="text" name="subtitle" placeholder="Bayram chegirmalari boshlandi">
                </div>
                <button type="submit" class="primary-btn" style="justify-content:center"><i data-lucide="plus"></i> Slayd qo‘shish</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><div><h3>Galereya rasmlari ({{ count($galleryList) }} ta rasm)</h3><p>Yangi rasm qo‘shing, mavjudini almashtiring yoki o‘chiring — har bir rasm 4:3 ramkaga qo‘lda moslanadi</p></div></div>
        <div class="media-grid" style="--media-min:250px">
            @foreach($galleryList as $gIdx => $g)
                <form method="POST" action="{{ route('admin.media.save') }}" enctype="multipart/form-data" style="border:1px solid var(--line-soft);border-radius:12px;padding:14px;background:#FFFDFA;display:grid;gap:10px">
                    @csrf
                    <input type="hidden" name="gallery_index" value="{{ $gIdx }}">
                    <strong style="color:var(--ink)">Galereya #{{ $gIdx + 1 }}</strong>
                    <div style="aspect-ratio:4/3;border-radius:8px;overflow:hidden;background:#FAF6EE;border:1px solid var(--line-soft)">
                        <img id="galPrev{{ $gIdx }}" loading="lazy" decoding="async" src="{{ asset($g['src']) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                    </div>
                    <div class="field">
                        <label>Yangi rasm</label>
                        <input type="file" name="gallery_file" accept="image/*" class="js-crop-input" data-crop-w="1200" data-crop-h="900" data-preview="galPrev{{ $gIdx }}">
                    </div>
                    <div class="field">
                        <label>Rasm nomi (ustida chiqadi)</label>
                        <input type="text" name="alt" value="{{ $g['alt'] }}">
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                        <button type="submit" class="primary-btn" style="flex:1;justify-content:center"><i data-lucide="save"></i> Saqlash</button>
                        @if(count($galleryList) > 1)
                            <button type="submit" name="delete" value="1" class="secondary-btn" style="color:#b91c1c;border-color:#fecaca" onclick="return confirm('Galereya #{{ $gIdx + 1 }} o‘chirilsinmi?')">O‘chirish</button>
                        @endif
                    </div>
                </form>
            @endforeach

            <form method="POST" action="{{ route('admin.media.save') }}" enctype="multipart/form-data" style="border:2px dashed var(--amber);border-radius:12px;padding:14px;background:#FAF6EE;display:grid;gap:10px;align-content:start">
                @csrf
                <input type="hidden" name="action" value="add_gallery">
                <strong style="color:var(--brown)">+ Galereyaga rasm qo‘shish</strong>
                <div style="aspect-ratio:4/3;border-radius:8px;overflow:hidden;background:#EFE8DA;border:1px solid var(--line-soft);display:grid;place-items:center">
                    <img id="newGalPrev" src="" alt="" hidden style="width:100%;height:100%;object-fit:cover">
                    <span style="font-size:12px;color:var(--muted)">Yangi rasm (4:3)</span>
                </div>
                <div class="field">
                    <label>Rasm fayli *</label>
                    <input type="file" name="gallery_file" accept="image/*" required class="js-crop-input" data-crop-w="1200" data-crop-h="900" data-preview="newGalPrev">
                </div>
                <div class="field">
                    <label>Rasm nomi</label>
                    <input type="text" name="alt" placeholder="Masalan: Yangi yil tortlari">
                </div>
                <button type="submit" class="primary-btn" style="justify-content:center"><i data-lucide="plus"></i> Rasm qo‘shish</button>
            </form>
        </div>
    </div>
</section>

<!-- SETTINGS -->
@php
    $tgCfg = \App\Http\Controllers\OrderController::telegramSettings();
    $siteCfg = $siteSettings ?? \App\Http\Controllers\OrderController::siteSettings();
@endphp
@include('partials.admin-insights')
@include('partials.admin-rewards')
@include('partials.admin-kitchen')

<section class="page" id="settings">
    <div class="section-heading"><div><h2>Sozlamalar</h2><p>Sayt ma’lumotlari, yetkazib berish va Telegram bildirishnomalari</p></div></div>

    @if(session('settings_success'))<div class="alert ok" style="max-width:680px;margin-bottom:16px">{{ session('settings_success') }}</div>@endif
    @if(session('settings_error'))<div class="alert err" style="max-width:680px;margin-bottom:16px">{{ session('settings_error') }}</div>@endif

    <div class="panel" style="max-width:680px;margin-bottom:20px">
        <div class="panel-head"><div><h3>Sayt va yetkazib berish sozlamalari</h3><p>Yetkazib berish narxi, bepul yetkazish chegarasi, ish vaqti va aloqa raqamlari</p></div></div>
        <form method="POST" action="{{ route('admin.settings.site') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="stMinOrder">Minimal buyurtma summasi (so‘m)</label>
                    <input id="stMinOrder" name="min_order_amount" type="number" min="0" step="1000" value="{{ old('min_order_amount', $siteCfg['min_order_amount'] ?? 30000) }}" required>
                </div>
                <div class="field">
                    <label for="stCourierKmRate">Kuryer 1 km narxi (so‘m)</label>
                    <input id="stCourierKmRate" name="courier_km_rate" type="number" min="0" step="100" value="{{ old('courier_km_rate', $siteCfg['courier_km_rate'] ?? 2500) }}" required>
                </div>
                <div class="field">
                    <label for="stCourierMinFee">Minimal kuryer to‘lovi (so‘m, ixtiyoriy)</label>
                    <input id="stCourierMinFee" name="courier_min_fee" type="number" min="0" step="500" value="{{ old('courier_min_fee', $siteCfg['courier_min_fee'] ?? 0) }}">
                </div>
                <div class="field">
                    <label for="stCourierFee">GPS bo‘lmagan buyurtma uchun standart haq (so‘m)</label>
                    <input id="stCourierFee" name="courier_fee" type="number" min="0" step="1000" value="{{ old('courier_fee', $siteCfg['courier_fee'] ?? 10000) }}" required>
                </div>
                <div class="field">
                    <label for="stDeliveryFee">Yetkazib berish narxi — mijoz uchun (so‘m)</label>
                    <input id="stDeliveryFee" name="delivery_fee" type="number" min="0" step="1000" value="{{ old('delivery_fee', $siteCfg['delivery_fee']) }}" required>
                </div>
                <div class="field">
                    <label for="stFreeFrom">Bepul yetkazish chegarasi (so‘m)</label>
                    <input id="stFreeFrom" name="free_delivery_from" type="number" min="0" step="1000" value="{{ old('free_delivery_from', $siteCfg['free_delivery_from']) }}" required>
                </div>
                <div class="field">
                    <label for="stWorkOpen">Ish boshlanish vaqti</label>
                    <input id="stWorkOpen" name="work_open" type="time" value="{{ old('work_open', $siteCfg['work_open']) }}" required>
                </div>
                <div class="field">
                    <label for="stWorkClose">Ish tugash vaqti</label>
                    <input id="stWorkClose" name="work_close" type="time" value="{{ old('work_close', $siteCfg['work_close']) }}" required>
                </div>
                <div class="field">
                    <label for="stPhone1">Asosiy telefon raqami</label>
                    <input id="stPhone1" name="phone_primary" type="text" value="{{ old('phone_primary', $siteCfg['phone_primary']) }}" placeholder="+998 55 152 10 10" required>
                </div>
                <div class="field">
                    <label for="stPhone2">Qo‘shimcha telefon raqami</label>
                    <input id="stPhone2" name="phone_secondary" type="text" value="{{ old('phone_secondary', $siteCfg['phone_secondary']) }}" placeholder="Ixtiyoriy">
                </div>
                <div class="field">
                    <label for="stDeletePin">Buyurtma o‘chirish PIN-kodi (faqat egasi uchun)</label>
                    <input id="stDeletePin" name="delete_pin" type="password" minlength="4" maxlength="12" placeholder="O‘zgartirish uchun yangi PIN (standart: 1234)" autocomplete="new-password">
                </div>
                <div class="field full">
                    <label for="stPaymentQr">Kuryer uchun to‘lov QR-kodi (PNG, JPG yoki PDF)</label>
                    <input id="stPaymentQr" name="payment_qr" type="file" accept="image/*,.pdf">
                    @if(!empty($siteCfg['payment_qr']))
                        <div style="margin-top:8px;font-size:12px;color:var(--green);font-weight:700">
                            ✓ QR-kod yuklangan (<a href="{{ asset('storage/' . $siteCfg['payment_qr']) }}" target="_blank" rel="noopener" style="text-decoration:underline;color:var(--brown)">ko‘rish</a>)
                        </div>
                    @endif
                </div>
                <div class="field full">
                    <label for="stOrderSoundFile">Yangi buyurtma ovozi (MP3, WAV, M4A, OGG)</label>
                    <input id="stOrderSoundFile" name="order_sound_file" type="file" accept="audio/*,.mp3,.wav,.ogg,.m4a">
                    <div style="margin-top:6px;font-size:12px;color:var(--muted)">
                        Audio fayl yuklanmagan bo‘lsa, yangi buyurtma kelganda hech qanday ovoz chiqmaydi.
                    </div>
                    @if(!empty($siteCfg['order_sound_file']))
                        @php
                            $sndRel = $siteCfg['order_sound_file'];
                            $sndCafRel = preg_replace('/\.ogg$/i', '.caf', $sndRel);
                            $hasCafFallback = str_ends_with(strtolower($sndRel), '.ogg')
                                && is_file(storage_path('app/public/' . $sndCafRel));
                        @endphp
                        <div style="margin-top:8px;display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            <span style="font-size:12px;color:var(--green);font-weight:700">✓ Audio fayl yuklangan</span>
                            <audio controls preload="metadata" style="height:32px;max-width:260px">
                                @if($hasCafFallback)
                                    <source src="{{ asset('storage/' . $sndCafRel) }}" type="audio/x-caf">
                                @endif
                                <source src="{{ asset('storage/' . $sndRel) }}">
                            </audio>
                            <label style="display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer">
                                <input type="checkbox" name="order_sound_remove" value="1"> Ovozni o‘chirish
                            </label>
                        </div>
                    @endif
                </div>
            </div>
            <div class="form-actions" style="margin-top:16px">
                <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
            </div>
        </form>
    </div>

    <div class="panel" style="max-width:680px;margin-bottom:20px">
        <div class="panel-head"><div><h3>Telegram buyurtma bildirishnomasi</h3><p>Yangi buyurtma tushganda avtomatik Telegram guruhingizga yuboriladi</p></div></div>
        <form method="POST" action="{{ route('admin.settings.telegram') }}">
            @csrf
            <div class="form-grid">
                <div class="field full">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" name="enabled" value="1" {{ $tgCfg['enabled'] ? 'checked' : '' }} style="width:18px;height:18px">
                        <span>Yangi buyurtmalarni Telegramga yuborishni yoqish</span>
                    </label>
                </div>
                <div class="field full">
                    <label for="tgBotToken">Bot Token (@BotFather dan olinadi)</label>
                    <input id="tgBotToken" name="bot_token" value="{{ $tgCfg['bot_token'] }}" placeholder="Masalan: 1234567890:AAH...">
                </div>
                <div class="field full">
                    <label for="tgChatId">Guruh yoki Chat ID</label>
                    <input id="tgChatId" name="chat_id" value="{{ $tgCfg['chat_id'] }}" placeholder="Masalan: -1001234567890">
                </div>
            </div>
            <div class="form-actions" style="margin-top:16px;flex-wrap:wrap">
                <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
                <button class="secondary-btn" type="submit" formaction="{{ route('admin.settings.telegram.detect') }}"><i data-lucide="search"></i> Chat ID ni avtomatik topish</button>
                <button class="secondary-btn" type="submit" formaction="{{ route('admin.settings.telegram.test') }}"><i data-lucide="send"></i> Test xabar yuborish</button>
                <button class="secondary-btn" type="submit" formaction="{{ route('admin.settings.telegram.sync') }}"><i data-lucide="refresh-cw"></i> Bot xabarlarini tekshirish</button>
                <button class="secondary-btn" type="submit" formaction="{{ route('admin.settings.telegram.webhook') }}"><i data-lucide="link"></i> Webhook ulash (hosting)</button>
            </div>
        </form>
        <div style="margin-top:16px;padding:12px 14px;background:#FAF6EE;border:1px solid var(--line-soft);font-size:12.5px;color:var(--muted);line-height:1.6">
            <strong style="color:var(--ink)">Qanday ulanadi?</strong><br>
            1. Telegramda <strong>@BotFather</strong> ga <code>/newbot</code> yozib bot yarating va Tokenni oling.<br>
            2. Botni buyurtmalar guruhingizga qo‘shing va guruh ID sini (<code>@getmyid_bot</code> orqali) yuqoriga yozing.<br>
            3. <strong>Saqlash</strong>, keyin <strong>Test xabar yuborish</strong> tugmasini bosing.
        </div>
    </div>

    <div class="panel" style="max-width:680px">
        <div class="panel-head"><div><h3>Administrator</h3><p>Joriy hisob ma’lumotlari</p></div></div>
        <p style="margin-bottom:6px"><span class="muted-note">Ism:</span> <strong style="color:var(--ink)">{{ auth()->user()->name ?? 'Admin' }}</strong></p>
        <p><span class="muted-note">Email:</span> <strong style="color:var(--ink)">{{ auth()->user()->email ?? '' }}</strong></p>
        @if(\Illuminate\Support\Facades\Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}" style="margin-top:24px">
            @csrf
            <button class="secondary-btn" type="submit">Tizimdan chiqish</button>
        </form>
        @endif
    </div>
</section>

</div>
</main>
</div>

<script>

const titles = {
 overview:'Bosh sahifa', orders:'Buyurtmalar', products:'Mahsulotlar', users:'Foydalanuvchilar', couriers:'Kuryerlar',
 categories:'Kategoriyalar', 'add-product':'Mahsulot qo‘shish', promos:'Chegirmalar', media:'Slayder / Galereya', settings:'Sozlamalar',
 finance:'Moliya', notifications:'Bildirishnomalar', appearance:'Ko‘rinish', rewards:'Promokod va bonus', kitchen:'Oshxona'
};
const sidebar = document.getElementById('sidebar');
let savedScrollY = 0;

function setSidebarOpen(open, skipRestore){
 const isOpen = Boolean(open);
 if(isOpen && !sidebar.classList.contains('open')){
  savedScrollY = window.scrollY || window.pageYOffset || 0;
  document.body.style.top = -savedScrollY + 'px';
  document.body.classList.add('sidebar-open');
  sidebar.classList.add('open');
 } else if(!isOpen && sidebar.classList.contains('open')){
  sidebar.classList.remove('open');
  document.body.classList.remove('sidebar-open');
  document.body.style.top = '';
  if(!skipRestore) window.scrollTo(0, savedScrollY);
 }
}

function openPage(name){
 const page = document.getElementById(name);
 if(!page) return;
 document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
 document.querySelectorAll('.nav-item').forEach(b=>b.classList.remove('active'));
 page.classList.add('active');
 if(name==='media') page.querySelectorAll('video[data-poster]').forEach(v=>{v.poster=v.dataset.poster;delete v.dataset.poster;});
 const nav = document.querySelector('.nav-item[data-page="'+name+'"]');
 if(nav) nav.classList.add('active');
 document.getElementById('pageTitle').textContent = titles[name] || 'Dashboard';
 setSidebarOpen(false, true);
 window.scrollTo(0, 0);
 document.dispatchEvent(new CustomEvent('admin:page', { detail: name }));
}

document.querySelectorAll('.nav-item').forEach(btn=>btn.addEventListener('click',()=>openPage(btn.dataset.page)));
document.querySelectorAll('[data-goto]').forEach(btn=>btn.addEventListener('click',()=>openPage(btn.dataset.goto)));
document.getElementById('menuToggle').addEventListener('click',()=>setSidebarOpen(!sidebar.classList.contains('open')));
document.getElementById('overlay').addEventListener('click',()=>setSidebarOpen(false));

// Bugungi sana (o'zbekcha oy nomlari)
const months = ['yanvar','fevral','mart','aprel','may','iyun','iyul','avgust','sentabr','oktabr','noyabr','dekabr'];
const now = new Date();
document.getElementById('todayDate').textContent = now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

// Jadval qidiruvi
document.querySelectorAll('.table-search').forEach(input=>{
 input.addEventListener('input',()=>{
  const tbody = input.closest('.panel').querySelector('tbody');
  if(!tbody) return;
  const v = input.value.toLowerCase();
  tbody.querySelectorAll('tr').forEach(r=>{ r.style.display = r.textContent.toLowerCase().includes(v) ? '' : 'none'; });
 });
});

// Global qidiruv: ochiq sahifadagi jadval
document.getElementById('globalSearch').addEventListener('input',e=>{
 const v = e.target.value.toLowerCase();
 const active = document.querySelector('.page.active');
 if(!active) return;
 active.querySelectorAll('tbody tr').forEach(r=>{ r.style.display = r.textContent.toLowerCase().includes(v) ? '' : 'none'; });
});

// Chegirmadan chiqarish: mahsulot saqlanadi, faqat promo holati o'chadi
 document.querySelectorAll('.js-remove-promo').forEach(btn=>btn.addEventListener('click',e=>{
  e.preventDefault();
  e.stopPropagation();
  if(!confirm('“'+btn.dataset.name+'” mahsulotini chegirmadan chiqarmoqchimisiz? Mahsulot katalogda qoladi.')) return;
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = btn.dataset.url;
  const token = document.querySelector('meta[name="csrf-token"]').content;
  form.innerHTML = '<input type="hidden" name="_token" value="'+token+'"><input type="hidden" name="_method" value="DELETE">';
  document.body.appendChild(form);
  form.submit();
}));

// Chegirmalar: ro'yxat + o'ng tomonda ko'rinish
(function(){
 const rows = [...document.querySelectorAll('#promoList .promo-row')];
 if(!rows.length) return;
 const fmt = n => new Intl.NumberFormat('uz-UZ').format(n) + ' so‘m';
 const cnt = document.getElementById('promoCount');
 const body = document.getElementById('pvBody'), empty = document.getElementById('pvEmpty');
 const state = document.getElementById('pvState');
 const form = document.getElementById('promoForm');
 function updateCount(){ cnt.textContent = rows.filter(r=>r.querySelector('.pr-check').checked).length; }
 function preview(row){
  rows.forEach(r=>r.classList.toggle('previewing', r===row));
  empty.hidden = true; body.hidden = false;
  const old = Number(row.dataset.old);
  const nw = Number(row.querySelector('.pr-new').value) || 0;
  const on = row.querySelector('.pr-check').checked;
  document.getElementById('pvImg').src = row.dataset.img || '';
  document.getElementById('pvName').textContent = row.dataset.name;
  document.getElementById('pvOld').textContent = fmt(old);
  document.getElementById('pvNew').textContent = nw ? fmt(nw) : '—';
  const pct = (nw && nw < old) ? Math.round((1 - nw/old)*100) : 0;
  document.getElementById('pvPct').textContent = pct ? '−' + pct + '%' : '—';
  if(!on){ state.textContent = 'Chegirmaga belgilanmagan'; state.style.color = 'var(--muted)'; }
  else if(!nw || nw >= old){ state.textContent = 'Chegirma narxini asl narxdan kichik kiriting'; state.style.color = 'var(--red)'; }
  else { state.textContent = '✓ Chegirmaga belgilangan'; state.style.color = 'var(--green)'; }
 }
 rows.forEach(r=>{
  const cb = r.querySelector('.pr-check'), inp = r.querySelector('.pr-new');
  r.addEventListener('click',()=>preview(r));
  cb.addEventListener('change',()=>{
   r.classList.toggle('checked', cb.checked);
   inp.disabled = !cb.checked;
   if(cb.checked){
    const oldP = Number(r.dataset.old) || 0;
    if(oldP > 0){
     inp.value = Math.round(oldP * 0.8);
    }
    inp.focus();
   }
   updateCount(); preview(r);
  });
  inp.addEventListener('input',()=>preview(r));
 });
 form.addEventListener('submit',e=>{
  const bad = rows.find(r=>{
   if(!r.querySelector('.pr-check').checked) return false;
   const v = Number(r.querySelector('.pr-new').value), old = Number(r.dataset.old);
   return !v || v >= old;
  });
  if(bad){ e.preventDefault(); preview(bad); bad.scrollIntoView({block:'center'}); alert('“'+bad.dataset.name+'” uchun chegirma narxini asl narxdan kichik kiriting'); }
 });
 document.getElementById('promoSearch').addEventListener('input',e=>{
  const v = e.target.value.toLowerCase();
  rows.forEach(r=>{ r.style.display = r.dataset.name.toLowerCase().includes(v) ? '' : 'none'; });
 });
 updateCount();
})();

// Mahsulotlar: tahrirlash oynasi va o'chirishni tasdiqlash
(function(){
 const modal = document.getElementById('productModal');
 document.querySelectorAll('.js-delete-form').forEach(fm=>fm.addEventListener('submit',e=>{
  if(!confirm('“'+fm.dataset.name+'” mahsulotini o‘chirmoqchimisiz?\nBu amalni qaytarib bo‘lmaydi.')) e.preventDefault();
 }));
 if(!modal) return;
 const form = document.getElementById('productEditForm');
 const img = document.getElementById('pmImg');
 const close = ()=>{ modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); };
 document.querySelectorAll('.js-edit-product').forEach(btn=>btn.addEventListener('click',()=>{
  const d = btn.dataset;
  form.action = form.dataset.action.replace('__ID__', d.id);
  form.elements['name'].value = d.name || '';
  form.elements['price'].value = d.price || '';
  form.elements['category_id'].value = d.category || '';
  form.elements['description'].value = d.desc || '';
  if (form.elements['name_ru']) form.elements['name_ru'].value = d.nameRu || '';
  if (form.elements['name_en']) form.elements['name_en'].value = d.nameEn || '';
  form.elements['image'].value = '';
  if(d.img){ img.src = d.img; img.hidden = false; } else { img.hidden = true; }
  modal.classList.add('open'); modal.setAttribute('aria-hidden','false');
  form.elements['name'].focus();
 }));
 document.getElementById('pmClose').addEventListener('click',close);
 document.getElementById('pmCancel').addEventListener('click',close);
 modal.addEventListener('click',e=>{ if(e.target===modal) close(); });
 document.addEventListener('keydown',e=>{ if(e.key==='Escape' && modal.classList.contains('open')) close(); });
})();

// Saqlagandan keyin yoki xatolik bo'lganda kerakli bo'limni ochish
if (location.hash) openPage(location.hash.slice(1));
else if (@json(request()->has('page'))) openPage('users');
if (@json(session()->has('settings_success') || session()->has('settings_error'))) openPage('settings');
if (@json(session()->has('media_success') || session()->has('media_error'))) openPage('media');

// Server holatini JavaScript'ga xavfsiz uzatamiz.
const hasCourierError = @json($errors->has('phone'));
const hasDefaultError = @json($errors->getBag('default')->any());
const hasPromoSuccess = @json((bool) session('promo_success'));
const hasProductSuccess = @json((bool) session('product_success'));
const hasProductEditError = @json($errors->getBag('productEdit')->any());

if (hasCourierError) {
    openPage('couriers');
} else if (@json($errors->hasAny(['media_file', 'gallery_file', 'thumb_file']))) {
    openPage('media');
} else if (hasDefaultError) {
    openPage('add-product');
}
if (hasPromoSuccess) openPage('promos');
if (@json($errors->getBag('promoCode')->any())) openPage('rewards');
if (@json($errors->getBag('userReset')->any())) openPage('users');
if (hasProductSuccess || hasProductEditError) openPage('products');

function copyCourierCredentials(){
    const login = document.getElementById('newCourierLogin')?.value || '';
    const password = document.getElementById('newCourierPassword')?.value || '';
    const text = 'Kulcha kuryer kabineti\nKirish: ' + @json(url('/courier/login')) + '\nLogin: ' + login + '\nParol: ' + password;
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(()=>alert('Login va parol nusxalandi.')).catch(()=>alert(text));
    } else {
        window.prompt('Login va parolni nusxalash uchun:', text);
    }
}

// Buyurtma o'chirishda egasining PIN-kodini so'rash
document.querySelectorAll('.js-delete-order').forEach(fm=>fm.addEventListener('submit',e=>{
    const pin = prompt('Buyurtma #'+fm.dataset.number+' ('+fm.dataset.name+') ni o‘chirish uchun egasining PIN-kodini kiriting:');
    if (pin === null || !pin.trim()) { e.preventDefault(); return; }
    let inp = fm.querySelector('input[name="pin"]');
    if (!inp) {
        inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'pin';
        fm.appendChild(inp);
    }
    inp.value = pin.trim();
}));
document.querySelectorAll('.js-delete-courier').forEach(fm=>fm.addEventListener('submit',e=>{
    if(!confirm('Kuryer “'+fm.dataset.name+'” o‘chirilsinmi?\nUning buyurtmalari saqlanadi, faqat kuryer biriktirilishi bekor bo‘ladi.')) e.preventDefault();
}));

if (@json((bool) session('courier_credentials'))) {
    openPage('couriers');
}
</script>

<script>
(function(){
  const inp = document.getElementById('courierPhone');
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
  if (!inp.value.trim().startsWith('+998')) inp.value = fmt(inp.value);
  inp.addEventListener('focus', () => { if (!inp.value.startsWith('+998')) inp.value = '+998 '; });
  inp.addEventListener('input', () => { inp.value = fmt(inp.value); });
})();
</script>

<script>
(function(){
  const rows = [...document.querySelectorAll('#ordersTable tbody tr.ord-row')];
  const searchInp = document.getElementById('orderSearch');
  const statusSel = document.getElementById('orderStatusFilter');
  const datePicker = document.getElementById('orderDatePicker');
  const pills = [...document.querySelectorAll('#orderDatePills .ord-pill')];
  const revEl = document.getElementById('filteredRevenue');
  const cntEl = document.getElementById('filteredCount');
  const newStatEl = document.getElementById('statNewCount');
  const notifBell = document.getElementById('notifBell');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const pollUrl = @json(route('admin.orders.poll'));

  const fmtMoney = n => Math.round(Number(n || 0)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
  const pad2 = n => String(n).padStart(2, '0');
  const ymd = d => d.getFullYear() + '-' + pad2(d.getMonth() + 1) + '-' + pad2(d.getDate());
  const statusLabel = s => ({ new:'Yangi', processing:'Tayyorlanmoqda', ready:'Tayyor', on_the_way:'Yetkazilmoqda', completed:'Yetkazildi', cancelled:'Bekor qilingan' }[s] || s);

  let activeRange = 'all';

  function matchesDate(rowDate) {
    if (datePicker && datePicker.value) return rowDate === datePicker.value;
    if (activeRange === 'all') return true;
    const now = new Date();
    const todayStr = ymd(now);
    if (activeRange === 'today') return rowDate === todayStr;
    if (activeRange === 'yesterday') {
      const y = new Date(now); y.setDate(y.getDate() - 1);
      return rowDate === ymd(y);
    }
    if (activeRange === 'week') {
      const w = new Date(now); w.setDate(w.getDate() - 6);
      return rowDate >= ymd(w) && rowDate <= todayStr;
    }
    if (activeRange === 'month') return rowDate.slice(0, 7) === todayStr.slice(0, 7);
    return true;
  }

  function filterOrders() {
    const q = (searchInp?.value || '').trim().toLowerCase();
    const st = statusSel?.value || '';
    let visCount = 0;
    let visRev = 0;
    rows.forEach(r => {
      const okQ = !q || r.textContent.toLowerCase().includes(q);
      const okS = !st || r.dataset.status === st;
      const okD = matchesDate(r.dataset.date || '');
      const show = okQ && okS && okD;
      r.style.display = show ? '' : 'none';
      if (show) {
        visCount++;
        if (r.dataset.status !== 'cancelled') visRev += Number(r.dataset.total || 0);
      }
    });
    if (revEl) {
      revEl.textContent = fmtMoney(visRev) + ' ';
      const sm = document.createElement('small');
      sm.textContent = 'so‘m';
      revEl.appendChild(sm);
    }
    if (cntEl) cntEl.textContent = visCount + ' ta buyurtma ko‘rsatilmoqda';
  }

  searchInp?.addEventListener('input', filterOrders);
  statusSel?.addEventListener('change', filterOrders);
  datePicker?.addEventListener('change', () => {
    if (datePicker.value) {
      activeRange = 'custom';
      pills.forEach(p => p.classList.remove('active'));
    } else {
      activeRange = 'all';
      pills.forEach(p => p.classList.toggle('active', p.dataset.range === 'all'));
    }
    filterOrders();
  });
  pills.forEach(p => p.addEventListener('click', () => {
    activeRange = p.dataset.range;
    if (datePicker) datePicker.value = '';
    pills.forEach(b => b.classList.toggle('active', b === p));
    filterOrders();
  }));

  notifBell?.addEventListener('click', () => {
    if (typeof openPage === 'function') openPage('notifications');
  });

  document.querySelectorAll('.js-order-status').forEach(sel => {
    sel.addEventListener('change', async () => {
      const row = sel.closest('tr.ord-row');
      const val = sel.value;
      const prev = row.dataset.status;
      sel.disabled = true;
      try {
        const res = await fetch(sel.dataset.url, {
          method: 'PATCH',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({ status: val })
        });
        if (!res.ok) throw new Error('err');
        row.dataset.status = val;
        sel.className = 'status-select st-' + val + ' js-order-status';
        if (val !== 'new') {
          const newOpt = sel.querySelector('option[value="new"]');
          if (newOpt) { newOpt.hidden = true; newOpt.disabled = true; }
        }
        try {
          const data = JSON.parse(row.dataset.order || '{}');
          data.status = val;
          row.dataset.order = JSON.stringify(data);
        } catch (_) {}
        const newCnt = rows.filter(r => r.dataset.status === 'new').length;
        if (newStatEl) newStatEl.textContent = newCnt;
        filterOrders();
      } catch (_) {
        sel.value = prev;
        alert('Holatni yangilab bo‘lmadi.');
      } finally {
        sel.disabled = false;
      }
    });
  });

  const modal = document.getElementById('orderDetailModal');
  const odTitle = document.getElementById('odTitle');
  const odDate = document.getElementById('odDate');
  const odMeta = document.getElementById('odMeta');
  const odItems = document.getElementById('odItems');
  const odTotals = document.getElementById('odTotals');

  function addBox(label, value, opts) {
    const box = document.createElement('div');
    box.className = 'od-box';
    if (opts && opts.full) box.style.gridColumn = '1 / -1';
    const lb = document.createElement('label');
    lb.textContent = label;
    box.appendChild(lb);
    if (opts && opts.href) {
      const a = document.createElement('a');
      a.href = opts.href;
      a.textContent = value;
      box.appendChild(a);
    } else {
      const st = document.createElement('strong');
      st.textContent = value;
      box.appendChild(st);
    }
    if (opts && opts.mapHref) {
      const br = document.createElement('br');
      const a = document.createElement('a');
      a.href = opts.mapHref;
      a.target = '_blank';
      a.rel = 'noopener';
      a.style.color = '#2563eb';
      a.style.fontSize = '12.5px';
      a.innerHTML = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:3px" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Xaritada ochish';
      box.appendChild(br);
      box.appendChild(a);
    }
    odMeta.appendChild(box);
  }

  let currentModalOrder = null;
  function openOrderModal(data) {
    if (!modal || !data) return;
    currentModalOrder = data;
    odTitle.textContent = 'Buyurtma #' + data.order_number;
    odDate.textContent = data.created_at + ' · ' + statusLabel(data.status);
    odMeta.textContent = '';
    addBox('Mijoz', data.customer_name || '—');
    addBox('Telefon', data.customer_phone || '—', { href: 'tel:' + String(data.customer_phone || '').replace(/\s+/g, '') });
    addBox('Yetkazib berish', data.delivery_type === 'delivery' ? 'Yetkazib berish' : 'Olib ketish');
    addBox('To‘lov / Kuryer', (data.payment_method === 'cash' ? 'Naqd' : data.payment_method) + ' · ' + (data.courier || 'Biriktirilmagan'));
    if (data.address) {
      const mapHref = (data.latitude && data.longitude)
        ? 'https://yandex.com/maps/?pt=' + data.longitude + ',' + data.latitude + '&z=17&l=map'
        : null;
      addBox('Manzil', data.address, { full: true, mapHref });
    }
    if (data.scheduled_at) addBox('Oldindan buyurtma vaqti', data.scheduled_at, { full: true });
    if (data.note) addBox('Mijoz izohi', data.note, { full: true });

    odItems.textContent = '';
    (data.items || []).forEach(it => {
      const tr = document.createElement('tr');
      [it.name, it.quantity + ' ta', fmtMoney(it.price) + ' so‘m', fmtMoney(it.total) + ' so‘m'].forEach((txt, idx) => {
        const td = document.createElement('td');
        if (idx === 3) { const b = document.createElement('strong'); b.textContent = txt; td.appendChild(b); }
        else td.textContent = txt;
        tr.appendChild(td);
      });
      odItems.appendChild(tr);
    });

    function renderOdTotals(d) {
      odTotals.textContent = '';
      const rSub = document.createElement('div');
      rSub.className = 'row';
      rSub.innerHTML = '<span>Mahsulotlar</span><span>' + fmtMoney(d.subtotal) + ' so‘m</span>';
      odTotals.appendChild(rSub);

      if (d.discount > 0) {
        const rDisc = document.createElement('div');
        rDisc.className = 'row';
        rDisc.innerHTML = '<span>Chegirma' + (d.promo_code ? ' (' + d.promo_code + ')' : '') + '</span><span>−' + fmtMoney(d.discount) + ' so‘m</span>';
        odTotals.appendChild(rDisc);
      }

      const rFee = document.createElement('div');
      rFee.className = 'row';
      rFee.innerHTML = '<span>Yetkazib berish</span><span>' + (d.delivery_fee > 0 ? fmtMoney(d.delivery_fee) + ' so‘m' : 'Bepul') + '</span>';
      odTotals.appendChild(rFee);

      const rTot = document.createElement('div');
      rTot.className = 'row grand';
      rTot.innerHTML = '<span>Jami summa</span><span>' + fmtMoney(d.total) + ' so‘m</span>';
      odTotals.appendChild(rTot);
    }
    renderOdTotals(data);

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
  }

  const closeOd = () => { modal?.classList.remove('open'); modal?.setAttribute('aria-hidden', 'true'); };
  document.getElementById('odClose')?.addEventListener('click', closeOd);
  document.getElementById('odPrintBtn')?.addEventListener('click', () => {
    if (!currentModalOrder) return;
    const d = currentModalOrder;
    const escH = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    const logoUrl = @json(asset('assets/images/kulcha-logo.png'));
    const phoneStr = escH(@json($siteSettings['phone_primary'] ?? '+998 55 152 10 10'));
    const payLabel = d.payment_method === 'cash' ? 'Naqd' : (d.payment_method === 'card' ? 'Karta' : ((d.payment_method === 'click' || d.payment_method === 'qr') ? 'QR-kod orqali' : escH(String(d.payment_method || ''))));
    const delivLabel = d.delivery_type === 'delivery' ? 'Yetkazib berish' : 'Olib ketish';
    const rowsHtml = (d.items || []).map(it =>
      '<tr><td class="col-name">' + escH(it.name) + ' × ' + it.quantity + '</td><td class="col-sum">' + fmtMoney(it.total) + '</td></tr>'
    ).join('');
    const w = window.open('', '_blank', 'width=420,height=740');
    if (!w) { window.print(); return; }
    w.document.write(
      '<!doctype html><ht' + 'ml><he' + 'ad><meta charset="utf-8"><title>Chek #' + escH(d.order_number) + ' — Kulcha</title>' +
      '<style>' +
      '@page{size:80mm auto;margin:2mm 3mm}' +
      '*{box-sizing:border-box;margin:0;padding:0}' +
      'body{font-family:"Courier New",ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;line-height:1.42;color:#000;background:#1f1916;min-height:100vh;padding:20px 12px 32px;display:flex;flex-direction:column;align-items:center}' +
      '.no-print{display:flex;gap:8px;margin-bottom:14px}' +
      '.no-print button{padding:9px 18px;border-radius:10px;border:0;font:700 13px/1 system-ui,sans-serif;cursor:pointer}' +
      '.btn-p{background:#f5c976;color:#231309}.btn-c{background:rgba(255,255,255,.14);color:#fff}' +
      '.paper{width:80mm;max-width:100%;background:#fff;color:#000;padding:14px 12px 18px;border-radius:6px;box-shadow:0 20px 50px rgba(0,0,0,.45)}' +
      '.head{text-align:center;margin-bottom:10px}' +
      '.head img{width:46px;height:46px;object-fit:contain;filter:grayscale(100%) brightness(0);margin:0 auto 5px;display:block}' +
      '.head h1{font-size:19px;font-weight:900;letter-spacing:.12em;margin-bottom:2px}' +
      '.head .sub{font-size:11.5px;letter-spacing:.03em}' +
      '.order-badge{margin:10px 0;padding:7px 8px;background:#fff;color:#000;border:2px solid #000;outline:1px solid #000;outline-offset:2px;text-align:center;font-size:16px;font-weight:900;letter-spacing:.08em}' +
      '.meta{font-size:12.5px;margin:8px 0}' +
      '.meta-row{display:flex;justify-content:space-between;gap:8px;margin:3px 0}' +
      '.meta-row b{flex:none}' +
      '.meta-row span{text-align:right;word-break:break-word}' +
      '.addr{margin-top:4px;padding-top:4px;border-top:1px dotted #444;font-size:12.5px}' +
      '.dash{border:0;border-top:1.5px dashed #000;margin:9px 0}' +
      'table.items{width:100%;border-collapse:collapse;font-size:12.5px}' +
      'table.items th{font-size:11px;text-transform:uppercase;text-align:left;padding-bottom:5px;border-bottom:1px solid #000}' +
      'table.items th.r,table.items td.col-sum{text-align:right;white-space:nowrap}' +
      'table.items th.c,table.items td.col-qty{text-align:center;white-space:nowrap;padding:4px 6px}' +
      'table.items td{padding:5px 0;vertical-align:top;border-bottom:1px dotted #aaa}' +
      'table.items tr:last-child td{border-bottom:0}' +
      'table.totals{width:100%;border-collapse:collapse;font-size:13px}' +
      'table.totals td{padding:3px 0}' +
      'table.totals td:last-child{text-align:right;white-space:nowrap}' +
      '.grand{font-size:17px;font-weight:900;border-top:2px solid #000;border-bottom:2px solid #000}' +
      '.grand td{padding:7px 0!important}' +
      '.foot{text-align:center;margin-top:11px;font-size:11.5px}' +
      '.foot strong{display:block;font-size:13px;margin-bottom:3px}' +
      '@media print{body{background:#fff;padding:0;min-height:auto;display:block}.no-print{display:none!important}.paper{width:100%;max-width:76mm;margin:0;padding:0;border-radius:0;box-shadow:none}}' +
      '</style></he' + 'ad><bo' + 'dy>' +
      '<div class="no-print"><button class="btn-p" onclick="window.print()">Chop etish</button><button class="btn-c" onclick="window.close()">Yopish</button></div>' +
      '<div class="paper">' +
      '<div class="head"><img src="' + escH(logoUrl) + '" alt="Kulcha"><h1>KULCHA BY DEYA</h1><div class="sub">Qandolat uyi &amp; Kafe · Jizzax</div><div class="sub">' + phoneStr + '</div></div>' +
      '<div class="order-badge">BUYURTMA #' + escH(d.order_number) + '</div>' +
      '<div class="meta">' +
      '<div class="meta-row"><b>Sana:</b><span>' + escH(d.created_at) + '</span></div>' +
      '<div class="meta-row"><b>Mijoz:</b><span>' + escH(d.customer_name) + '</span></div>' +
      '<div class="meta-row"><b>Tel:</b><span>' + escH(d.customer_phone) + '</span></div>' +
      '<div class="meta-row"><b>Turi:</b><span>' + delivLabel + '</span></div>' +
      '<div class="meta-row"><b>To\'lov:</b><span>' + payLabel + '</span></div>' +
      (d.address ? '<div class="addr"><b>Manzil:</b> ' + escH(d.address) + '</div>' : '') +
      (d.scheduled_at ? '<div class="addr"><b>Belgilangan vaqt:</b> ' + escH(d.scheduled_at) + '</div>' : '') +
      (d.note ? '<div class="addr"><b>Izoh:</b> ' + escH(d.note) + '</div>' : '') +
      '</div><hr class="dash">' +
      '<table class="items"><thead><tr><th>Mahsulot</th><th class="r">Summa</th></tr></thead><tbody>' + rowsHtml + '</tbody></table>' +
      '<hr class="dash"><table class="totals">' +
      '<tr><td>Mahsulotlar:</td><td>' + fmtMoney(d.subtotal) + ' so\'m</td></tr>' +
      (d.discount > 0 ? '<tr><td>Chegirma:</td><td>-' + fmtMoney(d.discount) + ' so\'m</td></tr>' : '') +
      '<tr><td>Yetkazib berish:</td><td>' + (d.delivery_fee > 0 ? fmtMoney(d.delivery_fee) + ' so\'m' : 'Bepul') + '</td></tr>' +
      '<tr class="grand"><td>JAMI:</td><td>' + fmtMoney(d.total) + ' so\'m</td></tr></table>' +
      '<div class="foot"><strong>Xaridingiz uchun rahmat!</strong></div>' +
      '</div></bo' + 'dy></ht' + 'ml>'
    );
    w.document.close();
    w.focus();
    setTimeout(() => w.print(), 350);
  });
  modal?.addEventListener('click', e => { if (e.target === modal) closeOd(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal?.classList.contains('open')) closeOd(); });

  document.querySelectorAll('.js-inline-fee-input').forEach(inp => {
    inp.addEventListener('keydown', e => {
      if (e.key === 'Enter') {
        e.preventDefault();
        inp.closest('.ord-fee-edit')?.querySelector('.js-inline-fee-save')?.click();
      }
    });
  });

  document.querySelectorAll('.js-inline-fee-save').forEach(btn => {
    btn.addEventListener('click', async () => {
      const tr = btn.closest('tr.ord-row');
      const inp = tr?.querySelector('.js-inline-fee-input');
      const wrap = btn.closest('.ord-fee-edit');
      if (!tr || !inp) return;
      const val = Math.max(0, Number(String(inp.value).replace(/\s+/g, '')) || 0);
      const oldTxt = btn.textContent;
      btn.disabled = true;
      btn.textContent = '...';
      let noteEl = wrap?.parentElement?.querySelector('.js-inline-fee-note');
      if (!noteEl && wrap?.parentElement) {
        noteEl = document.createElement('div');
        noteEl.className = 'js-inline-fee-note';
        noteEl.style.cssText = 'font-size:11px;font-weight:700;margin-top:3px';
        wrap.parentElement.appendChild(noteEl);
      }
      try {
        const res = await fetch(btn.dataset.url, {
          method: 'PATCH',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({ delivery_fee: val })
        });
        const json = await res.json();
        if (res.ok && json.success) {
          const newFee = Number(json.delivery_fee);
          const newTotal = Number(json.total);
          inp.value = Math.round(newFee);
          tr.dataset.total = newTotal;
          const pEl = tr.querySelector('.ord-price');
          if (pEl) pEl.textContent = fmtMoney(newTotal) + ' so‘m';
          try {
            const obj = JSON.parse(tr.dataset.order || '{}');
            obj.delivery_fee = newFee;
            obj.total = newTotal;
            tr.dataset.order = JSON.stringify(obj);
          } catch (_) {}
          filterOrders();
          btn.textContent = '✓';
          if (noteEl) {
            noteEl.style.color = json.telegram_sent ? 'var(--green)' : 'var(--muted)';
            noteEl.textContent = json.telegram_sent ? '✓ Telegramga yuborildi' : '✓ Saqlandi (mijoz botga ulanmagan)';
          }
          setTimeout(() => { btn.textContent = oldTxt; }, 1400);
        } else {
          alert('Narxni saqlab bo‘lmadi');
          btn.textContent = oldTxt;
        }
      } catch (_) {
        alert('Server bilan bog‘lanib bo‘lmadi');
        btn.textContent = oldTxt;
      } finally {
        btn.disabled = false;
      }
    });
  });

  document.querySelectorAll('.js-order-detail').forEach(btn => {
    btn.addEventListener('click', () => {
      const row = btn.closest('tr.ord-row');
      try { openOrderModal(JSON.parse(row.dataset.order)); } catch (_) {}
    });
  });

  document.getElementById('exportOrdersCsv')?.addEventListener('click', () => {
    const visible = rows.filter(r => r.style.display !== 'none');
    if (!visible.length) { alert('Yuklab olish uchun buyurtma topilmadi.'); return; }
    const header = ['Buyurtma ID', 'Sana', 'Mijoz', 'Telefon', 'Manzil', 'Mahsulotlar', 'Yetkazish', 'Tolov', 'Summa', 'Holat', 'Kuryer'];
    const csvCell = v => '"' + String(v ?? '').replace(/"/g, '""') + '"';
    const lines = [header.map(csvCell).join(',')];
    visible.forEach(r => {
      try {
        const d = JSON.parse(r.dataset.order);
        const itemsStr = (d.items || []).map(i => i.name + ' x' + i.quantity).join('; ');
        lines.push([
          '#' + d.order_number, d.created_at, d.customer_name, d.customer_phone, d.address || '',
          itemsStr, d.delivery_type === 'delivery' ? 'Yetkazib berish' : 'Olib ketish',
          d.payment_method, d.total, statusLabel(d.status), d.courier || ''
        ].map(csvCell).join(','));
      } catch (_) {}
    });
    const blob = new Blob(['\uFEFF' + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'kulcha-buyurtmalar-' + ymd(new Date()) + '.csv';
    a.click();
    URL.revokeObjectURL(a.href);
  });

  let lastOrderId = @json((int) ($orders->max('id') ?? 0));
  const toast = document.getElementById('liveOrderToast');
  const toastMsg = document.getElementById('liveOrderMsg');
  const soundBtn = document.getElementById('soundToggleBtn');
  const soundLbl = document.getElementById('soundToggleLabel');
  const baseTitle = document.title;
  let soundEnabled = true;
  try { soundEnabled = localStorage.getItem('kulcha-admin-sound') !== 'off'; } catch (_) {}
  let pendingReload = false;

  function updateSoundUI() {
    if (soundLbl) soundLbl.textContent = soundEnabled ? 'Ovoz: Yoniq' : 'Ovoz: O‘chiq';
    if (soundBtn) soundBtn.style.opacity = soundEnabled ? '1' : '0.6';
  }
  updateSoundUI();

  @php
    $aSndRel = $siteCfg['order_sound_file'] ?? '';
    $aSndCafRel = $aSndRel ? preg_replace('/\.ogg$/i', '.caf', $aSndRel) : '';
    $aSndCafUrl = ($aSndRel && str_ends_with(strtolower($aSndRel), '.ogg') && is_file(storage_path('app/public/' . $aSndCafRel)))
      ? asset('storage/' . $aSndCafRel)
      : '';
  @endphp
  const soundCfg = {
    url: @json($aSndRel ? asset('storage/' . $aSndRel) : ''),
    cafUrl: @json($aSndCafUrl),
  };

  function playChime() {
    if (!soundEnabled || !soundCfg.url) return;
    let url = soundCfg.url;
    if (soundCfg.cafUrl && /\.ogg(\?|$)/i.test(url)) {
      const probe = document.createElement('audio');
      if (!probe.canPlayType || !probe.canPlayType('audio/ogg; codecs="opus"')) url = soundCfg.cafUrl;
    }
    try {
      const a = new Audio(url);
      a.volume = 1;
      a.play().catch(() => {});
    } catch (_) {}
  }

  if (soundBtn) {
    soundBtn.addEventListener('click', () => {
      soundEnabled = !soundEnabled;
      try { localStorage.setItem('kulcha-admin-sound', soundEnabled ? 'on' : 'off'); } catch (_) {}
      updateSoundUI();
      if (soundEnabled) {
        playChime();
        if ('Notification' in window && Notification.permission === 'default') {
          Notification.requestPermission().catch(() => {});
        }
      }
    });
  }

  function isAdminBusy() {
    if (document.getElementById('kitchen')?.classList.contains('active')) return true;
    const ae = document.activeElement;
    if (ae && /^(INPUT|TEXTAREA|SELECT)$/.test(ae.tagName)) return true;
    const openModal = document.querySelector('.od-modal.open, .crop-modal.open, .modal.open');
    return !!openModal;
  }

  function reloadPreservingTab(forceOrders) {
    const activeSec = document.querySelector('.page.active');
    const tabId = forceOrders ? 'orders' : (activeSec ? activeSec.id : 'orders');
    try {
      sessionStorage.setItem('kulcha-admin-tab', tabId);
      if (forceOrders) sessionStorage.setItem('kulcha-admin-new-chime', '1');
    } catch (_) {}
    window.location.reload();
  }

  // Avto-yangilanishdan keyin joriy bo'limni tiklash
  try {
    const savedTab = sessionStorage.getItem('kulcha-admin-tab');
    if (savedTab) {
      sessionStorage.removeItem('kulcha-admin-tab');
      if (typeof openPage === 'function') openPage(savedTab);
    }
    if (sessionStorage.getItem('kulcha-admin-new-chime') === '1') {
      sessionStorage.removeItem('kulcha-admin-new-chime');
      setTimeout(playChime, 400);
    }
  } catch (_) {}

  // Sarlavha doim toza va sokin qoladi (qizil miltillash olib tashlangan)
  document.title = baseTitle;

  setInterval(() => {
    if (pendingReload && !isAdminBusy()) {
      pendingReload = false;
      reloadPreservingTab(true);
    }
  }, 15000);

  // Har 5 soniyada serverdan tekshirish (hatto boshqa tabda bo'lsa ham)
  setInterval(async () => {
    try {
      const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return;
      const d = await res.json();
      if (typeof d.new_count === 'number') {
        if (newStatEl) newStatEl.textContent = d.new_count;
      }
      if (typeof d.today_count === 'number') {
        const tc = document.getElementById('statTodayCount');
        if (tc) tc.textContent = d.today_count;
      }
      if (typeof d.today_revenue === 'number') {
        const trv = document.getElementById('statTodayRevenue');
        if (trv) trv.innerHTML = fmtMoney(d.today_revenue) + ' <small>so‘m</small>';
      }
      if (d.statuses && typeof d.statuses === 'object') {
        let changed = false;
        document.querySelectorAll('.js-order-status[data-order-id]').forEach(sel => {
          const oid = sel.dataset.orderId;
          const nextSt = d.statuses[oid];
          if (nextSt && nextSt !== sel.value) {
            sel.value = nextSt;
            sel.className = 'status-select st-' + nextSt + ' js-order-status';
            if (nextSt !== 'new') {
              const newOpt = sel.querySelector('option[value="new"]');
              if (newOpt) { newOpt.hidden = true; newOpt.disabled = true; }
            }
            const tr = sel.closest('tr');
            if (tr) {
              tr.dataset.status = nextSt;
              try {
                const obj = JSON.parse(tr.dataset.order || '{}');
                obj.status = nextSt;
                tr.dataset.order = JSON.stringify(obj);
              } catch (_) {}
            }
            changed = true;
          }
        });
        if (changed) filterOrders();
      }
      if (d.couriers && typeof d.couriers === 'object') {
        const escC = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        const bikeSvg = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:5px" aria-hidden="true"><circle cx="5.5" cy="17.5" r="2.5"/><circle cx="18.5" cy="17.5" r="2.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm-3 11.5V14l-3-3 4-3 2 3h3"/></svg>';
        document.querySelectorAll('.js-order-courier-cell[data-order-id]').forEach(cell => {
          if (cell.dataset.deliveryType !== 'delivery') return;
          const oid = cell.dataset.orderId;
          if (!(oid in d.couriers)) return;
          const nextCourier = String(d.couriers[oid] || '');
          if (nextCourier !== (cell.dataset.courierName || '')) {
            cell.dataset.courierName = nextCourier;
            cell.innerHTML = nextCourier
              ? '<span class="ord-tag" style="background:var(--green-soft);color:var(--green);border-color:#C6DFBA">' + bikeSvg + escC(nextCourier) + '</span>'
              : '<span class="ord-tag">⏳ Kuryer kutilmoqda</span>';
            const tr = cell.closest('tr');
            if (tr) {
              try {
                const obj = JSON.parse(tr.dataset.order || '{}');
                obj.courier = nextCourier || null;
                tr.dataset.order = JSON.stringify(obj);
              } catch (_) {}
            }
          }
        });
      }
      if (d.latest_id > lastOrderId) {
        lastOrderId = d.latest_id;
        document.dispatchEvent(new Event('admin:new-order'));
        playChime();
        if ('Notification' in window && Notification.permission === 'granted') {
          try {
            new Notification('Kulcha — Yangi buyurtma!', {
              body: 'Yangi buyurtmalar soni: ' + (d.new_count || 1) + ' ta. Qabul qilish uchun admin panelni oching.'
            });
          } catch (_) {}
        }
        if (toast && toastMsg) {
          toastMsg.textContent = 'Yangi buyurtma keldi! (Yangi: ' + d.new_count + ' ta)';
          toast.classList.add('show');
        }
        if (!isAdminBusy()) {
          setTimeout(() => reloadPreservingTab(true), 1200);
        } else {
          pendingReload = true;
        }
      }
    } catch (_) {}
  }, 5000);

  filterOrders();
})();
</script>

<!-- RASMNI RAMKAGA MOSLASH (CROPPER) MODALI -->
<div class="crop-modal" id="imageCropModal" aria-hidden="true">
    <div class="crop-card" role="dialog" aria-modal="true" aria-labelledby="cropModalTitle">
        <div class="crop-head">
            <h3 id="cropModalTitle">Rasmni ramkaga moslash</h3>
            <button type="button" class="od-close" id="cropClose" aria-label="Yopish">&times;</button>
        </div>
        <p style="font-size:12.5px;color:var(--muted);margin-bottom:12px">Rasmni sichqoncha yoki barmoq bilan suring va yaqinlashtiring.</p>
        <div class="crop-modes">
            <button type="button" class="crop-mode-btn active" id="cropModeCover">To‘liq to‘ldirish</button>
            <button type="button" class="crop-mode-btn" id="cropModeContain">Butun ko‘rsatish (oq fon)</button>
        </div>
        <div class="crop-stage-wrap">
            <div class="crop-stage" id="cropStage">
                <canvas id="cropCanvas" width="600" height="600"></canvas>
                <div class="crop-grid"></div>
            </div>
        </div>
        <div class="crop-zoom-row">
            <span>Yaqinlashtirish</span>
            <input type="range" id="cropZoom" min="1" max="3" step="0.02" value="1">
            <span id="cropZoomVal">100%</span>
        </div>
        <div class="crop-actions">
            <button type="button" class="secondary-btn" id="cropCancel">Bekor qilish</button>
            <button type="button" class="primary-btn" id="cropApply">Tasdiqlash</button>
        </div>
    </div>
</div>

<script>
(function(){
  const modal = document.getElementById('imageCropModal');
  const canvas = document.getElementById('cropCanvas');
  const stage = document.getElementById('cropStage');
  const zoomInp = document.getElementById('cropZoom');
  const zoomVal = document.getElementById('cropZoomVal');
  const btnCover = document.getElementById('cropModeCover');
  const btnContain = document.getElementById('cropModeContain');
  if (!modal || !canvas || !stage) return;
  const ctx = canvas.getContext('2d');

  let activeInput = null;
  let origImg = null;
  let origName = 'product.jpg';
  let outW = 800;
  let outH = 800;
  let mode = 'cover';
  let zoom = 1;
  let offsetX = 0;
  let offsetY = 0;
  let dragging = false;
  let startX = 0, startY = 0;
  const rawFileMap = new WeakMap();

  function baseScale(tw, th) {
    if (!origImg) return 1;
    const sx = tw / origImg.naturalWidth;
    const sy = th / origImg.naturalHeight;
    return mode === 'cover' ? Math.max(sx, sy) : Math.min(sx, sy) * 0.88;
  }

  function renderTo(targetCanvas, tw, th) {
    const c = targetCanvas.getContext('2d');
    c.fillStyle = '#FFFFFF';
    c.fillRect(0, 0, tw, th);
    if (!origImg) return;
    const ratioX = tw / canvas.width;
    const ratioY = th / canvas.height;
    const scale = baseScale(tw, th) * zoom;
    const drawW = origImg.naturalWidth * scale;
    const drawH = origImg.naturalHeight * scale;
    const dx = (tw - drawW) / 2 + offsetX * ratioX;
    const dy = (th - drawH) / 2 + offsetY * ratioY;
    c.imageSmoothingEnabled = true;
    c.imageSmoothingQuality = 'high';
    c.drawImage(origImg, dx, dy, drawW, drawH);
  }

  function draw() {
    renderTo(canvas, canvas.width, canvas.height);
    if (zoomVal) zoomVal.textContent = Math.round(zoom * 100) + '%';
  }

  function openCropper(input, file) {
    if (!file || (file.type && !file.type.startsWith('image/'))) return;
    activeInput = input;
    outW = Math.max(200, Number(input.dataset.cropW) || 800);
    outH = Math.max(200, Number(input.dataset.cropH) || 800);
    const previewW = 600;
    const previewH = Math.round(600 * (outH / outW));
    canvas.width = previewW;
    canvas.height = previewH;
    stage.style.aspectRatio = outW + ' / ' + outH;
    stage.style.width = 'min(100%, ' + Math.round(Math.min(400, 360 * outW / outH)) + 'px)';
    origName = file.name || 'product.jpg';
    rawFileMap.set(input, file);
    const url = URL.createObjectURL(file);
    const img = new Image();
    img.onload = () => {
      URL.revokeObjectURL(url);
      origImg = img;
      mode = 'cover';
      zoom = 1;
      offsetX = 0;
      offsetY = 0;
      if (zoomInp) zoomInp.value = '1';
      btnCover?.classList.add('active');
      btnContain?.classList.remove('active');
      draw();
      modal.classList.add('open');
      modal.setAttribute('aria-hidden', 'false');
    };
    img.src = url;
  }

  function closeCropper() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
  }

  btnCover?.addEventListener('click', () => {
    mode = 'cover'; zoom = 1; offsetX = 0; offsetY = 0;
    if (zoomInp) zoomInp.value = '1';
    btnCover.classList.add('active'); btnContain?.classList.remove('active');
    draw();
  });
  btnContain?.addEventListener('click', () => {
    mode = 'contain'; zoom = 1; offsetX = 0; offsetY = 0;
    if (zoomInp) zoomInp.value = '1';
    btnContain.classList.add('active'); btnCover?.classList.remove('active');
    draw();
  });
  zoomInp?.addEventListener('input', () => {
    zoom = parseFloat(zoomInp.value) || 1;
    draw();
  });

  stage.addEventListener('pointerdown', e => {
    dragging = true;
    startX = e.clientX;
    startY = e.clientY;
    stage.setPointerCapture(e.pointerId);
  });
  stage.addEventListener('pointermove', e => {
    if (!dragging) return;
    const mult = canvas.width / stage.clientWidth;
    offsetX += (e.clientX - startX) * mult;
    offsetY += (e.clientY - startY) * mult;
    startX = e.clientX;
    startY = e.clientY;
    draw();
  });
  const stopDrag = () => { dragging = false; };
  stage.addEventListener('pointerup', stopDrag);
  stage.addEventListener('pointercancel', stopDrag);

  document.getElementById('cropClose')?.addEventListener('click', closeCropper);
  document.getElementById('cropCancel')?.addEventListener('click', closeCropper);
  modal.addEventListener('click', e => { if (e.target === modal) closeCropper(); });

  document.getElementById('cropApply')?.addEventListener('click', () => {
    if (!activeInput || !origImg) return;
    const out = document.createElement('canvas');
    out.width = outW;
    out.height = outH;
    renderTo(out, outW, outH);
    out.toBlob(blob => {
      if (!blob) return;
      const base = origName.replace(/\.[^.]+$/, '');
      const croppedFile = new File([blob], base + '.jpg', { type: 'image/jpeg' });
      const dt = new DataTransfer();
      dt.items.add(croppedFile);
      activeInput.files = dt.files;

      const prevId = activeInput.dataset.preview;
      const wrapId = activeInput.dataset.previewWrap;
      if (prevId) {
        const prevImg = document.getElementById(prevId);
        if (prevImg) {
          const target = swapPreview(prevImg, 'IMG');
          target.src = URL.createObjectURL(blob);
          target.hidden = false;
          syncSlideType(activeInput, 'image');
        }
      }
      if (wrapId) {
        const wrap = document.getElementById(wrapId);
        if (wrap) wrap.hidden = false;
      }
      closeCropper();
    }, 'image/jpeg', 0.92);
  });

  function swapPreview(el, tag) {
    if (el.tagName === tag || !el.closest('.media-grid')) return el;
    const next = document.createElement(tag);
    next.id = el.id;
    next.style.cssText = 'width:100%;height:100%;object-fit:cover';
    if (tag === 'VIDEO') { next.muted = true; next.playsInline = true; next.controls = true; }
    else next.alt = '';
    el.replaceWith(next);
    return next;
  }

  function syncSlideType(inp, type) {
    const sel = inp.form && inp.form.querySelector('select[name="type"]');
    if (sel) sel.value = type;
  }

  document.querySelectorAll('.js-crop-input').forEach(inp => {
    inp.addEventListener('change', () => {
      const f = inp.files && inp.files[0];
      if (!f) return;
      if (f.type && f.type.startsWith('video/')) {
        const prev = document.getElementById(inp.dataset.preview || '');
        if (prev) {
          const video = swapPreview(prev, 'VIDEO');
          if (video.tagName === 'VIDEO') {
            video.removeAttribute('poster');
            delete video.dataset.src;
            video.src = URL.createObjectURL(f);
            video.preload = 'metadata';
          }
        }
        syncSlideType(inp, 'video');
        return;
      }
      openCropper(inp, f);
    });
  });

  document.querySelectorAll('#media video[data-src]').forEach(video => {
    const loadPreview = () => {
      if (!video.getAttribute('src') && video.dataset.src) {
        video.src = video.dataset.src;
      }
    };
    video.addEventListener('play', loadPreview);
    video.addEventListener('click', loadPreview);
  });

  document.getElementById('addImgRecrop')?.addEventListener('click', () => {
    const inp = document.querySelector('#add-product .js-crop-input');
    const raw = inp && rawFileMap.get(inp);
    if (inp && raw) openCropper(inp, raw);
  });
})();

// Muvaffaqiyatli xabarnomalarni 3.5 soniyadan keyin avtomatik yashirish
document.querySelectorAll('.alert.ok').forEach(el => {
  el.style.transition = 'opacity .35s ease, transform .35s ease';
  el.style.cursor = 'pointer';
  el.title = 'Yopish uchun bosing';
  const hide = () => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(-6px)';
    setTimeout(() => el.remove(), 350);
  };
  el.addEventListener('click', hide);
  setTimeout(hide, 3500);
});

  // 1-klik Stop-list (Mavjud / Tugadi)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.js-toggle-stock');
    if (!btn || btn.disabled) return;
    btn.disabled = true;
    try {
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const res = await fetch(btn.dataset.url, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      const data = await res.json();
      if (data && data.ok) {
        const on = !!data.is_active;
        btn.classList.toggle('is-on', on);
        btn.classList.toggle('is-off', !on);
        const lbl = btn.querySelector('.st-lbl');
        if (lbl) lbl.textContent = on ? 'Mavjud' : 'Tugadi';
        btn.closest('tr')?.classList.toggle('is-stopped-row', !on);
        const stoppedNow = document.querySelectorAll('.js-toggle-stock.is-off').length;
        const sb = document.getElementById('stoplistBanner');
        const sc = document.getElementById('stoplistCount');
        if (sc) sc.textContent = String(stoppedNow);
        if (sb) sb.style.display = stoppedNow > 0 ? 'flex' : 'none';
      }
    } catch (err) {
      alert('Holatni o‘zgartirib bo‘lmadi, qayta urinib ko‘ring.');
    } finally {
      btn.disabled = false;
    }
  });


  document.getElementById('restoreAllStockBtn')?.addEventListener('click', async function () {
    const btn = this;
    if (btn.disabled) return;
    btn.disabled = true;
    try {
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const res = await fetch(btn.dataset.url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      const data = await res.json();
      if (data && data.ok) {
        document.querySelectorAll('.js-toggle-stock.is-off').forEach(el => {
          el.classList.remove('is-off');
          el.classList.add('is-on');
          const lbl = el.querySelector('.st-lbl');
          if (lbl) lbl.textContent = 'Mavjud';
          el.closest('tr')?.classList.remove('is-stopped-row');
        });
        const sb = document.getElementById('stoplistBanner');
        if (sb) sb.style.display = 'none';
      }
    } catch (err) {
      alert('Xatolik yuz berdi, qayta urinib ko‘ring.');
    } finally {
      btn.disabled = false;
    }
  });


  // Global double-click himoyasi (barcha formalarda 2 marta bosilishni bloklash)
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form || form.tagName !== 'FORM' || e.defaultPrevented) return;
    if (form.dataset.submitting === '1') {
      e.preventDefault();
      return;
    }
    form.dataset.submitting = '1';
    const submitter = e.submitter;
    let kept = null;
    if (submitter && submitter.name) {
      kept = document.createElement('input');
      kept.type = 'hidden';
      kept.name = submitter.name;
      kept.value = submitter.value;
      form.appendChild(kept);
    }
    const btns = form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
    btns.forEach(b => { b.disabled = true; b.style.opacity = '0.72'; });
    setTimeout(() => {
      form.dataset.submitting = '0';
      kept?.remove();
      btns.forEach(b => { b.disabled = false; b.style.opacity = ''; });
    }, 6000);
  });

</script>
@include('partials.admin-insights-script')
</body>
</html>