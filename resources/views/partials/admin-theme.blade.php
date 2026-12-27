<script>
(function () {
    try {
        const saved = JSON.parse(localStorage.getItem('kulcha-admin-look') || '{}');
        if (saved.version !== 2) {
            saved.theme = 'kulcha';
            saved.version = 2;
            localStorage.setItem('kulcha-admin-look', JSON.stringify(saved));
        }
        const root = document.documentElement;
        if (saved.theme && saved.theme !== 'kulcha') root.dataset.theme = saved.theme;
        if (saved.banner && saved.banner !== 'sky') root.dataset.banner = saved.banner;
    } catch (_) {}
})();
</script>
<style>
:root{--t-side:#1E140E;--t-side2:#120B08;--t-accent:#C8923B;--t-deep:#8C5E18;--t-soft:#F7EBD3;--t-light:#FFD68A;--t-main:#4D2117;--t-main2:#752C1B;--t-bg:#F7F2E8}
html[data-theme="emerald"]{--t-side:#0F2A22;--t-side2:#081813;--t-accent:#2F9E74;--t-deep:#1B6B4D;--t-soft:#DDF2E9;--t-light:#9EE6C6;--t-main:#14503C;--t-main2:#1F7A5A;--t-bg:#F1F6F3}
html[data-theme="ocean"]{--t-side:#10203A;--t-side2:#0A1426;--t-accent:#3B82D6;--t-deep:#1F5A9E;--t-soft:#E0ECFA;--t-light:#A9CCF5;--t-main:#1B3F73;--t-main2:#2A5BA0;--t-bg:#F1F4F9}
html[data-theme="berry"]{--t-side:#2E1024;--t-side2:#1B0915;--t-accent:#C2457E;--t-deep:#8E2A58;--t-soft:#F8E1EC;--t-light:#F4B3D1;--t-main:#6E1D44;--t-main2:#9A2E60;--t-bg:#F8F1F4}
html[data-theme="graphite"]{--t-side:#1F2329;--t-side2:#121418;--t-accent:#6B7A90;--t-deep:#3F4A5A;--t-soft:#E7EAEF;--t-light:#D3DAE4;--t-main:#2B313B;--t-main2:#465061;--t-bg:#F3F4F6}
html[data-theme]{--amber:var(--t-accent);--amber-deep:var(--t-deep);--amber-soft:var(--t-soft);--brown:var(--t-main);--side:var(--t-side2);--bg:var(--t-bg);--cream:var(--t-bg)}
html[data-theme] body{background:radial-gradient(960px 540px at 12% -10%,color-mix(in srgb,var(--t-accent) 14%,transparent),transparent 58%),var(--t-bg)!important}
html[data-theme] .sidebar{background:linear-gradient(180deg,var(--t-side) 0%,var(--t-side2) 100%)!important}
html[data-theme] .logo-icon{background:linear-gradient(145deg,var(--t-main2),var(--t-side2))!important;border-color:color-mix(in srgb,var(--t-light) 36%,transparent)!important}
html[data-theme] .nav-item.active{background:linear-gradient(90deg,color-mix(in srgb,var(--t-accent) 30%,transparent),color-mix(in srgb,var(--t-accent) 8%,transparent))!important;color:var(--t-light)!important;box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--t-light) 22%,transparent)}
html[data-theme] .nav-item.active svg{color:var(--t-light)}
html[data-theme] .nav-item.active::before{background:linear-gradient(180deg,var(--t-light),var(--t-accent))!important;box-shadow:0 0 12px color-mix(in srgb,var(--t-light) 55%,transparent)}
html[data-theme] .nav-count{background:linear-gradient(135deg,var(--t-light),var(--t-accent))!important;color:var(--t-side2)!important}
html[data-theme] .avatar{background:linear-gradient(135deg,color-mix(in srgb,var(--t-accent) 30%,transparent),color-mix(in srgb,var(--t-accent) 10%,transparent))!important;border-color:color-mix(in srgb,var(--t-accent) 40%,transparent)!important;color:var(--t-accent)!important}
html[data-theme] .sidebar .avatar{color:var(--t-light)!important}
html[data-theme] .topbar{background:color-mix(in srgb,var(--t-bg) 85%,transparent)!important}
html[data-theme] .primary-btn,html[data-theme] .btn-primary,html[data-theme] button.primary{background:linear-gradient(135deg,var(--t-main),var(--t-main2))!important;box-shadow:0 8px 20px -8px color-mix(in srgb,var(--t-main) 55%,transparent)}
html[data-theme] .ord-pill.active{background:linear-gradient(135deg,var(--t-side),var(--t-main))!important}
html[data-theme] .ord-pill:hover:not(.active),html[data-theme] .secondary-btn:hover,html[data-theme] .ord-detail-btn:hover{background:var(--t-soft)!important;border-color:var(--t-accent)!important}
html[data-theme] .chart-bar{background:linear-gradient(180deg,var(--t-soft),color-mix(in srgb,var(--t-accent) 45%,#fff))!important}
html[data-theme] .chart-bar.current{background:linear-gradient(180deg,var(--t-accent),var(--t-deep))!important}
html[data-theme] .stat-icon{background:color-mix(in srgb,var(--t-accent) 12%,transparent)!important;border-color:color-mix(in srgb,var(--t-accent) 22%,transparent)!important;color:var(--t-deep)!important}
html[data-theme] th{background:var(--t-bg)}
html[data-theme] tbody tr:hover td{background:color-mix(in srgb,var(--t-accent) 7%,transparent)!important}
html[data-theme] .od-box,html[data-theme] .od-totals{background:var(--t-bg)!important}
html[data-theme] .ord-export-btn:not(:hover){background:var(--t-soft)!important;color:var(--t-deep)!important;border-color:color-mix(in srgb,var(--t-accent) 30%,transparent)!important}
html[data-theme] .live-toast{background:linear-gradient(135deg,var(--t-side),var(--t-side2))!important}

html[data-banner="gradient"] .wx-banner{background:radial-gradient(circle at 85% 15%,color-mix(in srgb,var(--t-light) 45%,transparent),transparent 45%),linear-gradient(120deg,var(--t-side),var(--t-main) 55%,var(--t-accent))}
html[data-banner="plain"] .wx-banner{background:var(--t-main)}
html[data-banner] .wx-video,html[data-banner] .wx-scrim{display:none}
html[data-banner="compact"] .wx-banner{min-height:0;padding:22px 26px;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;background:linear-gradient(120deg,var(--t-side),var(--t-main2))}
html[data-banner="compact"] .wx-chip{position:relative;top:auto;right:auto;order:2}
html[data-banner="compact"] .wx-body h2{font-size:24px}

.sidebar>*{flex-shrink:0}
.sidebar .logo{padding-bottom:14px!important;margin-bottom:12px!important}
.sidebar .nav-item{height:38px!important;margin-bottom:2px!important}
.sidebar .nav-item.active::before{top:8px!important;bottom:8px!important}
.sidebar .nav-label{margin-top:14px!important}
.branch-switch{display:flex;align-items:center;gap:10px;margin:0 0 4px;padding:8px 12px;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:var(--t-light)}
.branch-switch svg{width:18px;height:18px;flex:none}
.branch-switch label{display:block;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.45)}
.branch-switch>div{flex:1;min-width:0}
.sidebar .branch-switch select{width:100%;padding:2px 0;background:transparent!important;border:0!important;box-shadow:none!important;border-radius:0!important;color:#FFF9F0;font-size:13px;font-weight:600;cursor:pointer}
.branch-switch option{color:#1E140E;background:#fff}
.side-clock{display:flex;align-items:center;gap:10px;margin-top:4px;padding:8px 12px;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:var(--t-light)}
.side-clock svg{width:18px;height:18px;flex:none}
.side-clock strong{display:block;font:600 17px/1.1 var(--f-head);color:#FFF9F0;font-variant-numeric:tabular-nums}
.side-clock span{display:block;margin-top:2px;font-size:11px;color:rgba(255,255,255,.6)}
.nav-count[hidden]{display:none!important}

.ins-pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.ins-pills .ord-pill{cursor:pointer}
.fin-chart{display:flex;align-items:flex-end;gap:10px;height:240px;padding-top:8px}
.fin-col{flex:1;min-width:0;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:8px}
.fin-col b{font-size:11px;font-weight:700;color:var(--text);white-space:nowrap}
.fin-col .chart-bar{max-width:56px}
.fin-col span{font-size:11.5px;font-weight:600;color:var(--muted);white-space:nowrap}
.ins-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid var(--line-soft);font-size:14px}
.ins-row:last-child{border-bottom:0}
.ins-row small{display:block;color:var(--muted);font-size:12px;margin-top:2px}
.ins-row strong{color:var(--ink);white-space:nowrap}
.ins-meter{height:8px;margin-top:8px;border-radius:99px;background:var(--line-soft);overflow:hidden}
.ins-meter i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,var(--amber),var(--amber-deep))}
.ins-pay{padding:11px 0;border-bottom:1px solid var(--line-soft);font-size:14px}
.ins-pay:last-child{border-bottom:0}
.ins-pay>div:first-child{display:flex;justify-content:space-between;gap:10px}
.ins-pay small{color:var(--muted)}

.cust-link{border:0;background:none;padding:0;text-align:left;cursor:pointer;color:var(--ink);font-weight:700}
.cust-link:hover{color:var(--amber-deep);text-decoration:underline}
.cust-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.cust-actions .danger-btn{height:34px!important;padding:0 12px!important;font-size:12.5px!important}
.cust-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:18px}
.cust-kpis .od-box b{font:600 18px/1.2 var(--f-head);color:var(--ink)}
.cust-sub{margin:18px 0 6px;font:600 15px/1.3 var(--f-head);color:var(--ink)}
.cust-order{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 12px;padding:11px 0;border-bottom:1px solid var(--line-soft);font-size:13.5px}
.cust-order:last-child{border-bottom:0}
.cust-order small{color:var(--muted);font-size:12px}
.cust-order .status{justify-self:end}

.note-item{display:flex;align-items:center;gap:14px;width:100%;padding:14px 12px;border:0;border-bottom:1px solid var(--line-soft);background:none;text-align:left;cursor:pointer;border-radius:12px}
.note-item:hover{background:var(--cream)}
.note-item[hidden]{display:none}
.note-ico{width:40px;height:40px;flex:none;display:grid;place-items:center;border-radius:12px;background:var(--amber-soft);color:var(--amber-deep)}
.note-ico svg{width:19px;height:19px}
.note-item[data-type="cancelled"] .note-ico{background:var(--red-soft);color:var(--red)}
.note-item[data-type="review"] .note-ico{background:#FFF4E0;color:#B45309}
.note-body{flex:1;min-width:0}
.note-body strong{display:block;color:var(--ink);font-size:14px}
.note-body span{display:block;margin-top:2px;color:var(--muted);font-size:13px;overflow-wrap:anywhere}
.note-item time{font-size:12px;color:var(--muted);white-space:nowrap}
.note-item.unread{background:color-mix(in srgb,var(--amber) 7%,transparent)}
.note-item.unread::after{content:"";width:8px;height:8px;border-radius:50%;background:var(--amber);flex:none}

.look-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:14px}
.look-opt{display:flex;flex-direction:column;gap:10px;padding:10px;border-radius:16px;border:2px solid var(--line);background:#fff;cursor:pointer;text-align:left;font-weight:600;font-size:13.5px;color:var(--ink)}
.look-opt.active{border-color:var(--amber);box-shadow:0 0 0 3px color-mix(in srgb,var(--amber) 18%,transparent)}
.look-prev{display:flex;height:78px;border-radius:10px;overflow:hidden}
.look-prev i{width:28%}
.look-prev em{flex:1;display:flex;flex-direction:column;justify-content:center;gap:7px;padding:12px}
.look-prev em::before,.look-prev em::after{content:"";height:10px;border-radius:5px;background:var(--a)}
.look-prev em::after{width:60%;background:var(--b)}
.look-banner{height:78px;border-radius:10px;display:flex;align-items:flex-end;padding:10px;color:#fff;font-size:12px}
@media(max-width:640px){
  .fin-chart{gap:4px;height:200px}
  .fin-col b{font-size:9px}
  .fin-col span{font-size:9.5px}
  .cust-kpis{grid-template-columns:1fr}
  .note-item{flex-wrap:wrap}
}
</style>
