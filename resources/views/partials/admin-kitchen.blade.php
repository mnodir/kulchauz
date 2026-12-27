<style>
#kitchen{--gold:var(--t-accent);--gold-light:var(--t-light);--gold-deep:var(--t-deep);--gold-soft:var(--t-soft);--brown:var(--t-main);--brown2:var(--t-main2);--dark:var(--t-side);--surface:#fff;--soft:color-mix(in srgb,var(--t-soft) 55%,#fff);--line:color-mix(in srgb,var(--t-main) 14%,#fff);--line-soft:color-mix(in srgb,var(--t-main) 8%,#fff);--blue:#2D5F9A;--blue-soft:#E4ECF6;--green:#2F6F4A;--green-soft:#E3EFE5;--red:#B23A2C;--red-soft:#F8E3DE;--head:var(--f-head)}
#kitchen svg.i{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
#kitchen .kt-head-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
#kitchen .kt-full{height:40px;padding:0 14px;display:inline-flex;align-items:center;gap:8px;border-radius:12px;border:0;background:linear-gradient(135deg,var(--t-main),var(--t-main2));color:#fff;font-weight:700;font-size:13px}
#kitchen .kt-full svg.i{width:16px;height:16px;color:var(--t-light)}
#kitchen:fullscreen{overflow:auto;padding:24px;background:var(--t-bg)}
#kitchen .kt-live{display:inline-flex;align-items:center;gap:7px;padding:6px 12px;border-radius:99px;background:#fff;border:1px solid var(--line);font-size:12px;font-weight:700;color:var(--text)}
#kitchen .kt-live i{width:8px;height:8px;border-radius:50%;background:#5FCB8A;box-shadow:0 0 0 3px rgba(95,203,138,.2);animation:ktPulse 2s infinite}
#kitchen .kt-live.kt-off i{background:#E86A5C;box-shadow:0 0 0 3px rgba(232,106,92,.2);animation:none}
@keyframes ktPulse{50%{opacity:.45}}
#kitchen #kt-error{display:none;margin:0 0 16px;padding:12px 16px;border-radius:14px;background:var(--red-soft);border:1px solid rgba(178,58,44,.2);color:#8E2A20;font-weight:600}
#kitchen .kt-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:22px}
#kitchen .kt-kpi{position:relative;overflow:hidden;display:flex;align-items:center;gap:14px;padding:18px 20px;border-radius:20px;border:1px solid var(--line);background:linear-gradient(160deg,#fff,color-mix(in srgb,var(--t-soft) 35%,#fff));box-shadow:var(--shadow);text-align:left;transition:transform .15s,border-color .15s}
#kitchen .kt-kpi:hover{transform:translateY(-2px);border-color:color-mix(in srgb,var(--t-accent) 55%,transparent)}
#kitchen .kt-kpi.kt-active{border-color:var(--gold);box-shadow:0 0 0 3px color-mix(in srgb,var(--t-accent) 18%,transparent),var(--shadow)}
#kitchen .kt-kpi-ico{width:48px;height:48px;flex:none;display:grid;place-items:center;border-radius:15px;background:var(--c-soft);color:var(--c)}
#kitchen .kt-kpi-ico svg.i{width:22px;height:22px}
#kitchen .kt-kpi b{display:block;font:600 28px/1 var(--head);color:var(--ink);font-variant-numeric:lining-nums tabular-nums}
#kitchen .kt-kpi>span:last-child{min-width:0}
#kitchen .kt-kpi span.kt-l{display:block;line-height:1.25;margin-top:5px;font-size:13px;font-weight:600;color:var(--muted)}
#kitchen .kt-kpi.kt-new{--c:var(--gold-deep);--c-soft:var(--gold-soft)}
#kitchen .kt-kpi.kt-processing{--c:var(--blue);--c-soft:var(--blue-soft)}
#kitchen .kt-kpi.kt-late{--c:var(--red);--c-soft:var(--red-soft)}
#kitchen .kt-kpi.kt-items{--c:var(--green);--c-soft:var(--green-soft)}
#kitchen .kt-layout{display:grid;grid-template-columns:310px minmax(0,1fr);gap:22px;align-items:start}
#kitchen .kt-side{position:sticky;top:92px;display:flex;flex-direction:column;gap:18px;max-height:calc(100vh - 112px);overflow:auto;scrollbar-width:thin}
#kitchen .kt-panel{border-radius:22px;border:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow);overflow:hidden;flex:none}
#kitchen .kt-panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:18px 20px 14px}
#kitchen .kt-panel-head h2{margin:0;font:600 18px/1.2 var(--head);color:var(--ink)}
#kitchen .kt-panel-head small{display:block;margin-top:3px;font-size:12px;color:var(--muted)}
#kitchen .kt-pill{padding:4px 11px;border-radius:99px;background:var(--gold-soft);color:var(--gold-deep);font-size:12px;font-weight:800;white-space:nowrap}
#kitchen .kt-totals{padding:0 10px 12px}
#kitchen .kt-total{width:100%;display:grid;grid-template-columns:42px minmax(0,1fr) auto;align-items:center;gap:12px;padding:10px;border:1px solid transparent;border-radius:14px;background:none;text-align:left;transition:background .15s}
#kitchen .kt-total:hover{background:var(--soft)}
#kitchen .kt-total.kt-active{background:var(--gold-soft);border-color:color-mix(in srgb,var(--t-accent) 50%,transparent)}
#kitchen .kt-thumb{width:42px;height:42px;border-radius:12px;object-fit:cover;background:var(--soft);display:grid;place-items:center;font:700 17px var(--head);color:var(--gold-deep);border:1px solid var(--line-soft)}
#kitchen .kt-total-name{font-size:14.5px;font-weight:700;color:var(--ink);line-height:1.25;overflow-wrap:anywhere}
#kitchen .kt-meter{height:5px;margin-top:7px;border-radius:99px;background:var(--line-soft);overflow:hidden}
#kitchen .kt-meter i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,var(--gold-light),var(--gold))}
#kitchen .kt-total b{min-width:40px;padding:5px 9px;border-radius:10px;background:var(--dark);color:var(--gold-light);text-align:center;font-size:15px;font-weight:800}
#kitchen .kt-ready-list{padding:0 20px 10px}
#kitchen .kt-ready{display:flex;align-items:center;gap:12px;padding:11px 0;border-top:1px solid var(--line-soft)}
#kitchen .kt-ready .kt-dot{width:32px;height:32px;flex:none;display:grid;place-items:center;border-radius:10px;background:var(--green-soft);color:var(--green)}
#kitchen .kt-ready .kt-dot svg.i{width:16px;height:16px}
#kitchen .kt-ready div{flex:1;min-width:0}
#kitchen .kt-ready strong{display:block;color:var(--ink);font-size:14px}
#kitchen .kt-ready span{display:block;font-size:12px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#kitchen .kt-ready time{font-size:12px;font-weight:700;color:var(--muted)}
#kitchen .kt-none{padding:6px 10px 10px;color:var(--muted);font-size:13px}
#kitchen .kt-ready-list .kt-none{padding:0 0 8px}
#kitchen .kt-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-bottom:18px}
#kitchen .kt-tabs{display:flex;flex-wrap:wrap;gap:4px;padding:4px;border-radius:15px;background:color-mix(in srgb,var(--t-accent) 12%,var(--t-bg));border:1px solid var(--line)}
#kitchen .kt-tab{height:36px;padding:0 14px;border:0;border-radius:11px;background:none;font-size:13.5px;font-weight:700;color:var(--muted);transition:background .15s,color .15s}
#kitchen .kt-tab:hover{color:var(--ink)}
#kitchen .kt-tab.kt-active{background:var(--surface);color:var(--ink);box-shadow:0 2px 8px -2px rgba(60,35,15,.25)}
#kitchen .kt-tab em{font-style:normal;margin-left:6px;font-size:12px;color:var(--gold-deep)}
#kitchen .kt-search{flex:1;min-width:200px;max-width:340px;margin-left:auto;display:flex;align-items:center;gap:9px;height:44px;padding:0 14px;border-radius:14px;border:1px solid var(--line);background:var(--surface);color:var(--muted)}
#kitchen .kt-search:focus-within{border-color:var(--gold);box-shadow:0 0 0 3px color-mix(in srgb,var(--t-accent) 15%,transparent)}
#kitchen .kt-search input{flex:1;min-width:0;border:0;outline:none;background:none;color:var(--ink);box-shadow:none!important}
#kitchen .kt-chip{display:inline-flex;align-items:center;gap:8px;height:36px;padding:0 12px;border-radius:99px;border:1px solid color-mix(in srgb,var(--t-accent) 50%,transparent);background:var(--gold-soft);color:var(--gold-deep);font-weight:700;font-size:13px}
#kitchen .kt-chip[hidden]{display:none}
#kitchen .kt-chip svg.i{width:14px;height:14px}
#kitchen .kt-board{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr));gap:18px}
#kitchen .kt-card{--c:var(--gold);--c-soft:var(--gold-soft);--c-ink:var(--gold-deep);position:relative;display:flex;flex-direction:column;border-radius:22px;border:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow);overflow:hidden;transition:transform .18s,box-shadow .18s}
#kitchen .kt-card:hover{transform:translateY(-2px);box-shadow:0 1px 2px rgba(60,35,15,.05),0 20px 40px -20px rgba(60,35,15,.38)}
#kitchen .kt-card.kt-processing{--c:#3E74B5;--c-soft:var(--blue-soft);--c-ink:var(--blue)}
#kitchen .kt-card.kt-late{--c:var(--red);--c-soft:var(--red-soft);--c-ink:var(--red)}
#kitchen .kt-card::before{content:"";height:4px;background:linear-gradient(90deg,var(--c),color-mix(in srgb,var(--c) 35%,transparent))}
#kitchen .kt-card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;padding:16px 20px 12px;background:linear-gradient(180deg,color-mix(in srgb,var(--c-soft) 70%,transparent),transparent)}
#kitchen .kt-num{display:block;font:700 26px/1.1 var(--head);font-variant-numeric:lining-nums;color:var(--ink);letter-spacing:-.01em}
#kitchen .kt-tag{display:inline-flex;align-items:center;gap:6px;margin-top:7px;padding:3px 10px;border-radius:99px;background:var(--c-soft);color:var(--c-ink);font-size:12px;font-weight:800}
#kitchen .kt-tag::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
#kitchen .kt-wait{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:12px;background:var(--surface);border:1px solid var(--line);font-weight:800;font-size:13px;color:var(--text);white-space:nowrap;font-variant-numeric:lining-nums tabular-nums}
#kitchen .kt-wait svg.i{width:14px;height:14px}
#kitchen .kt-late .kt-wait{background:var(--red);border-color:var(--red);color:#fff}
#kitchen .kt-meta{display:flex;flex-wrap:wrap;gap:6px 14px;padding:0 20px 14px;font-size:12.5px;font-weight:600;color:var(--muted)}
#kitchen .kt-meta span{display:inline-flex;align-items:center;gap:5px}
#kitchen .kt-meta svg.i{width:14px;height:14px;color:var(--gold-deep)}
#kitchen .kt-items-list{flex:1;padding:0 12px}
#kitchen .kt-item{width:100%;display:grid;grid-template-columns:46px minmax(0,1fr) auto;align-items:center;gap:12px;padding:10px 8px;border:0;border-top:1px solid var(--line-soft);background:none;text-align:left;border-radius:0;transition:background .15s,opacity .15s}
#kitchen .kt-item:hover{background:color-mix(in srgb,var(--t-accent) 7%,transparent)}
#kitchen .kt-item .kt-thumb{width:46px;height:46px}
#kitchen .kt-item-name{font-size:16.5px;font-weight:700;color:var(--ink);line-height:1.25;overflow-wrap:anywhere}
#kitchen .kt-item-name small{display:block;margin-top:4px;font-size:13px;font-weight:500;color:var(--muted)}
#kitchen .kt-qty{min-width:48px;height:36px;padding:0 9px;display:grid;place-items:center;border-radius:11px;background:var(--gold-soft);color:var(--brown);font-size:17px;font-weight:800}
#kitchen .kt-qty svg.i{width:18px;height:18px;stroke-width:3}
#kitchen .kt-item.kt-done{opacity:.55}
#kitchen .kt-item.kt-done .kt-item-name{text-decoration:line-through}
#kitchen .kt-item.kt-done .kt-qty{background:var(--green);color:#fff}
#kitchen .kt-item.kt-hit{background:var(--gold-soft)}
#kitchen .kt-note{display:flex;gap:10px;margin:8px 20px 0;padding:11px 13px;border-radius:13px;background:var(--t-soft);border:1px dashed var(--t-accent);font-size:14px;font-weight:600;color:var(--t-main);overflow-wrap:anywhere}
#kitchen .kt-note svg.i{width:16px;height:16px;margin-top:2px}
#kitchen .kt-pre{margin:0 20px 8px;border-style:solid;font-weight:800}
#kitchen .kt-progress{display:flex;align-items:center;gap:10px;padding:14px 20px 0;font-size:12px;font-weight:700;color:var(--muted)}
#kitchen .kt-progress .kt-meter{flex:1;margin:0}
#kitchen .kt-progress .kt-meter i{background:linear-gradient(90deg,#5FA77A,var(--green));transition:width .25s}
#kitchen .kt-actions{display:flex;gap:10px;padding:14px 20px 20px}
#kitchen .kt-act{flex:1;height:50px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:14px;font-size:15.5px;font-weight:800;color:#fff;transition:filter .15s,transform .1s}
#kitchen .kt-act:hover{filter:brightness(1.08)}
#kitchen .kt-act:active{transform:scale(.98)}
#kitchen .kt-act:disabled{opacity:.55;cursor:wait}
#kitchen .kt-act.kt-start{background:linear-gradient(135deg,var(--brown),var(--brown2));box-shadow:0 10px 20px -10px color-mix(in srgb,var(--t-main) 70%,transparent)}
#kitchen .kt-act.kt-start svg.i{color:var(--gold-light)}
#kitchen .kt-act.kt-finish{background:linear-gradient(135deg,#2A6442,#3C8558);box-shadow:0 10px 20px -10px rgba(42,100,66,.7)}
#kitchen .kt-act.kt-ghost{flex:0 0 auto;padding:0 16px;background:var(--surface);color:var(--green);border:1.5px solid rgba(47,111,74,.35)}
#kitchen .kt-empty{grid-column:1/-1;padding:70px 24px;text-align:center;border-radius:24px;border:1px dashed color-mix(in srgb,var(--t-accent) 45%,transparent);background:rgba(255,255,255,.6)}
#kitchen .kt-empty .kt-e-ico{width:72px;height:72px;margin:0 auto 16px;display:grid;place-items:center;border-radius:22px;background:var(--gold-soft);color:var(--gold-deep)}
#kitchen .kt-empty .kt-e-ico svg.i{width:32px;height:32px}
#kitchen .kt-empty h3{margin:0 0 6px;font:600 22px var(--head);color:var(--ink)}
#kitchen .kt-empty p{margin:0;color:var(--muted)}
#kitchen #kt-toast{position:fixed;left:50%;bottom:24px;z-index:40;display:flex;align-items:center;gap:14px;max-width:calc(100% - 28px);padding:10px 10px 10px 18px;border-radius:16px;background:linear-gradient(135deg,var(--t-side),var(--t-side2));color:#FFF6E5;font-weight:600;box-shadow:0 18px 40px -14px rgba(30,20,14,.7);transform:translate(-50%,140%);opacity:0;visibility:hidden;transition:transform .25s,opacity .25s,visibility .25s}
#kitchen #kt-toast.kt-show{transform:translate(-50%,0);opacity:1;visibility:visible}
#kitchen #kt-toast button{height:36px;padding:0 14px;border:0;border-radius:10px;background:linear-gradient(135deg,var(--t-light),var(--t-accent));color:var(--t-side2);font-weight:800;white-space:nowrap}
@media(max-width:1400px){#kitchen .kt-kpis{gap:12px}#kitchen .kt-kpi{padding:14px;gap:11px}#kitchen .kt-kpi-ico{width:40px;height:40px;border-radius:13px}#kitchen .kt-kpi b{font-size:24px}#kitchen .kt-kpi span.kt-l{font-size:12px}#kitchen .kt-layout{grid-template-columns:270px minmax(0,1fr);gap:16px}#kitchen .kt-toolbar .kt-tabs{flex:1}#kitchen .kt-toolbar .kt-tab{flex:1;padding:0 8px}#kitchen .kt-search{flex-basis:100%;max-width:none;margin-left:0}}
@media(max-width:1150px){#kitchen .kt-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:1150px){
#kitchen .kt-layout{grid-template-columns:1fr}
#kitchen .kt-side{position:static;max-height:none;overflow:visible;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));align-items:start}
#kitchen .kt-totals,#kitchen .kt-ready-list{max-height:190px;overflow:auto}
#kitchen .kt-search{max-width:none;margin-left:0}
}
@media(max-width:520px){
#kitchen .kt-kpis{gap:10px}
#kitchen .kt-kpi{padding:12px;gap:10px}
#kitchen .kt-kpi-ico{width:38px;height:38px;border-radius:12px}
#kitchen .kt-kpi b{font-size:22px}
#kitchen .kt-board{grid-template-columns:1fr}
#kitchen .kt-toolbar .kt-tabs{display:grid;grid-template-columns:1fr 1fr}
}
@media(prefers-reduced-motion:reduce){#kitchen *{animation:none!important;transition:none!important}}
html[data-theme] #kitchen .kt-act.kt-finish{background:linear-gradient(135deg,var(--t-main),var(--t-main2));box-shadow:0 10px 20px -10px color-mix(in srgb,var(--t-main) 70%,transparent)}
html[data-theme] #kitchen .kt-act.kt-ghost{color:var(--t-deep);border-color:color-mix(in srgb,var(--t-accent) 45%,transparent)}
html[data-theme] #kitchen .kt-progress .kt-meter i{background:linear-gradient(90deg,var(--t-light),var(--t-accent))}
html[data-theme] #kitchen .kt-item.kt-done .kt-qty{background:var(--t-deep)}
html[data-theme] #kitchen .kt-kpi.kt-items{--c:var(--t-main2);--c-soft:var(--t-soft)}
html[data-theme] #kitchen .kt-card.kt-processing{--c:var(--t-main2);--c-soft:var(--t-soft);--c-ink:var(--t-main)}
html[data-theme] #kitchen .kt-kpi.kt-processing{--c:var(--t-main2);--c-soft:var(--t-soft)}
@media(max-width:640px){#kitchen .section-heading{flex-direction:column;align-items:flex-start}#kitchen .kt-kpi{flex-direction:column;align-items:flex-start;gap:8px}#kitchen .kt-kpi-ico{width:32px;height:32px;border-radius:10px}#kitchen .kt-kpi-ico svg.i{width:17px;height:17px}#kitchen .kt-side{order:2}}
#kitchen .kt-full[hidden]{display:none}
</style>
<section class="page" id="kitchen">
    <div class="section-heading">
        <div><h2>Oshxona</h2><p>Tayyorlanishi kerak bo‘lgan buyurtmalar</p></div>
        <div class="kt-head-actions">
            <span class="kt-live" id="kt-live"><i></i><span>Jonli</span></span>
            <button type="button" class="kt-full" id="kt-fullscreen"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3"/></svg>To‘liq ekran</button>
        </div>
    </div>
<div class="kt-wrap">
    <div id="kt-error" role="alert"></div>

    <section class="kt-kpis" id="kt-kpis">
        <button type="button" class="kt-kpi kt-new" data-filter="new"><span class="kt-kpi-ico" data-icon="bell"></span><span><b id="kt-kNew">0</b><span class="kt-l">Yangi buyurtmalar</span></span></button>
        <button type="button" class="kt-kpi kt-processing" data-filter="processing"><span class="kt-kpi-ico" data-icon="flame"></span><span><b id="kt-kProc">0</b><span class="kt-l">Tayyorlanmoqda</span></span></button>
        <button type="button" class="kt-kpi kt-late" data-filter="late"><span class="kt-kpi-ico" data-icon="clock"></span><span><b id="kt-kLate">0</b><span class="kt-l">Kechikkan (30+ daq)</span></span></button>
        <button type="button" class="kt-kpi kt-items" data-filter="all"><span class="kt-kpi-ico" data-icon="chef"></span><span><b id="kt-kItems">0</b><span class="kt-l">Tayyorlanadigan mahsulot</span></span></button>
    </section>

    <div class="kt-layout">
        <div class="kt-side">
            <div class="kt-panel">
                <div class="kt-panel-head">
                    <div><h2>Jami tayyorlash kerak</h2><small>Mahsulotni bosib buyurtmalarni ko‘ring</small></div>
                    <span class="kt-pill" id="kt-totalPill">0</span>
                </div>
                <div class="kt-totals" id="kt-totals"></div>
            </div>
            <div class="kt-panel">
                <div class="kt-panel-head">
                    <div><h2>Tayyor turibdi</h2><small>Topshirilishini kutayotganlar</small></div>
                    <span class="kt-pill" id="kt-readyPill" style="background:var(--green-soft);color:var(--green)">0</span>
                </div>
                <div class="kt-ready-list" id="kt-ready"></div>
            </div>
        </div>

        <div class="kt-main">
            <div class="kt-toolbar">
                <div class="kt-tabs" id="kt-tabs">
                    <button type="button" class="kt-tab kt-active" data-filter="all">Hammasi<em id="kt-tAll">0</em></button>
                    <button type="button" class="kt-tab" data-filter="new">Yangi<em id="kt-tNew">0</em></button>
                    <button type="button" class="kt-tab" data-filter="processing">Jarayonda<em id="kt-tProc">0</em></button>
                    <button type="button" class="kt-tab" data-filter="late">Kechikkan<em id="kt-tLate">0</em></button>
                </div>
                <button type="button" class="kt-chip" id="kt-productChip" hidden></button>
                <label class="kt-search"><span data-icon="search" style="display:flex"></span><input id="kt-search" type="search" placeholder="Raqam, mijoz yoki mahsulot" aria-label="Qidirish"></label>
            </div>
            <section class="kt-board" id="kt-board"></section>
        </div>
    </div>
</div>

<div id="kt-toast" role="status"><span id="kt-toastText"></span><button type="button" id="kt-undo">Bekor qilish</button></div>
</section>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const pollUrl = @json(route('admin.kitchen.poll'));
    const root = document.getElementById('kitchen');
    const $ = (id) => document.getElementById('kt-' + id);
    const boardEl = $('board');
    const totalsEl = $('totals');
    const errorEl = $('error');
    const LATE = 30 * 60000;
    const DONE_KEY = 'kulcha-kitchen-done';
    let board = @json($kitchenBoard);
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
    root.querySelectorAll('[data-icon]').forEach((el) => { el.innerHTML = icon(el.dataset.icon); });

    const payments = {cash: 'Naqd', card: 'Karta', payme: 'Payme', click: 'Click'};
    const months = ['yanvar','fevral','mart','aprel','may','iyun','iyul','avgust','sentabr','oktabr','noyabr','dekabr'];
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const showError = (msg) => { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; };
    const isLate = (o) => o.scheduled_at
        ? Date.now() > new Date(o.scheduled_at).getTime()
        : Date.now() - new Date(o.created_at).getTime() > LATE;
    const thumb = (src, name) => src
        ? '<img class="kt-thumb" src="' + esc(src) + '" alt="" loading="lazy" decoding="async">'
        : '<span class="kt-thumb">' + esc((name || '?').charAt(0).toUpperCase()) + '</span>';
    const hasProduct = (i, name) => i.parts.length ? i.parts.some((p) => p.name === name) : i.name === name;
    const deliveryLabel = (t) => t === 'pickup' ? 'Olib ketish' : 'Yetkazish';

    function waitLabel(iso) {
        const minutes = Math.max(0, Math.floor((Date.now() - new Date(iso).getTime()) / 60000));
        if (minutes < 60) return minutes + ' daq';
        if (minutes < 1440) return Math.floor(minutes / 60) + ' soat ' + (minutes % 60) + ' daq';
        return Math.floor(minutes / 1440) + ' kun';
    }

    function dueLabel(o) {
        if (!o.scheduled_at) return waitLabel(o.created_at);
        const left = Math.ceil((new Date(o.scheduled_at).getTime() - Date.now()) / 60000);
        if (left <= 0) return waitLabel(o.scheduled_at) + ' kech';
        if (left < 60) return left + ' daq qoldi';
        if (left < 1440) return Math.floor(left / 60) + ' soat qoldi';
        return Math.floor(left / 1440) + ' kun qoldi';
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
            return '<button type="button" class="kt-item' + (isDone ? ' kt-done' : '') + (product && hasProduct(i, product) ? ' kt-hit' : '') + '" data-item="' + i.id + '" aria-pressed="' + isDone + '" title="Tayyor deb belgilash">'
                + thumb(i.image, i.name)
                + '<span class="kt-item-name">' + esc(i.name)
                + (i.parts.length ? '<small>' + i.parts.map((p) => esc(p.name) + ' × ' + (p.quantity * i.quantity)).join(' · ') + '</small>' : '')
                + '</span><span class="kt-qty">' + (isDone ? icon('check') : i.quantity + '×') + '</span></button>';
        }).join('');
        const meta = [
            ['cal', whenLabel(o)],
            [o.delivery_type === 'pickup' ? 'bag' : 'bike', deliveryLabel(o.delivery_type)],
            ['user', o.customer],
            o.branch ? ['pin', o.branch] : null,
            payments[o.payment_method] ? ['wallet', payments[o.payment_method]] : null,
        ].filter(Boolean).map(([n, t]) => '<span>' + icon(n) + esc(t) + '</span>').join('');
        const pct = o.items.length ? Math.round(finished / o.items.length * 100) : 0;
        return '<article class="kt-card kt-' + esc(o.status) + '" data-id="' + o.id + '">'
            + '<div class="kt-card-head"><div><span class="kt-num">#' + esc(o.number) + '</span>'
            + '<span class="kt-tag">' + (o.status === 'new' ? 'Yangi' : 'Tayyorlanmoqda') + '</span></div>'
            + '<span class="kt-wait">' + icon('clock') + '<span></span></span></div>'
            + '<div class="kt-meta">' + meta + '</div>'
            + (o.scheduled_label ? '<div class="kt-note kt-pre">' + icon('cal') + '<span>Oldindan buyurtma: ' + esc(o.scheduled_label) + '</span></div>' : '')
            + '<div class="kt-items-list">' + items + '</div>'
            + (o.note ? '<div class="kt-note">' + icon('note') + '<span>' + esc(o.note) + '</span></div>' : '')
            + '<div class="kt-progress"><div class="kt-meter"><i style="width:' + pct + '%"></i></div>' + finished + ' / ' + o.items.length + '</div>'
            + '<div class="kt-actions">'
            + (o.status === 'new'
                ? '<button type="button" class="kt-act kt-start" data-status="processing">' + icon('play') + 'Boshlash</button>'
                    + '<button type="button" class="kt-act kt-ghost" data-status="ready">' + icon('check') + 'Tayyor</button>'
                : '<button type="button" class="kt-act kt-finish" data-status="ready">' + icon('check') + 'Tayyor</button>')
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
        const navCount = document.getElementById('kitchenNavCount');
        navCount.textContent = counts.all;
        navCount.hidden = counts.all === 0;

        document.querySelectorAll('.kt-tab').forEach((t) => t.classList.toggle('kt-active', t.dataset.filter === filter));
        document.querySelectorAll('.kt-kpi').forEach((k) => k.classList.toggle('kt-active', filter !== 'all' && k.dataset.filter === filter));

        if (product && !totals.some((t) => t.name === product)) product = '';
        const chip = $('productChip');
        chip.hidden = !product;
        chip.innerHTML = product ? esc(product) + icon('x') : '';

        const max = totals.length ? totals[0].quantity : 1;
        totalsEl.innerHTML = totals.length
            ? totals.map((t) => '<button type="button" class="kt-total' + (t.name === product ? ' kt-active' : '') + '" data-product="' + esc(t.name) + '">'
                + thumb(t.image, t.name)
                + '<span><span class="kt-total-name">' + esc(t.name) + '</span><span class="kt-meter" style="display:block"><i style="width:' + Math.max(8, Math.round(t.quantity / max * 100)) + '%"></i></span></span>'
                + '<b>' + t.quantity + '</b></button>').join('')
            : '<div class="kt-none">Hozircha tayyorlanadigan narsa yo‘q</div>';

        const ready = board.ready || [];
        $('readyPill').textContent = ready.length;
        $('ready').innerHTML = ready.length
            ? ready.map((r) => '<div class="kt-ready"><span class="kt-dot">' + icon('check') + '</span><div><strong>#' + esc(r.number) + '</strong><span>'
                + esc(r.customer) + ' · ' + deliveryLabel(r.delivery_type) + '</span></div><time>' + esc(r.time) + '</time></div>').join('')
            : '<div class="kt-none">Kutayotgan tayyor buyurtma yo‘q</div>';

        const q = query.trim().toLowerCase().replace(/^#/, '');
        const shown = orders.filter((o) => {
            if (filter === 'late' ? !isLate(o) : filter !== 'all' && o.status !== filter) return false;
            if (product && !o.items.some((i) => hasProduct(i, product))) return false;
            if (!q) return true;
            return [o.number, o.customer, ...o.items.flatMap((i) => [i.name, ...i.parts.map((p) => p.name)])]
                .some((v) => String(v).toLowerCase().includes(q));
        });

        boardEl.innerHTML = shown.length ? shown.map(card).join('')
            : '<div class="kt-empty"><div class="kt-e-ico">' + icon(orders.length ? 'search' : 'chef') + '</div>'
                + (orders.length
                    ? '<h3>Hech narsa topilmadi</h3><p>Filtr yoki qidiruvni o‘zgartirib ko‘ring.</p>'
                    : '<h3>Oshxona bo‘sh</h3><p>Yangi buyurtma tushishi bilan shu yerda paydo bo‘ladi.</p>')
                + '</div>';
        tick();
    }

    function tick() {
        boardEl.querySelectorAll('.kt-card').forEach((el) => {
            const o = board.orders.find((x) => String(x.id) === el.dataset.id);
            if (!o) return;
            el.querySelector('.kt-wait span').textContent = dueLabel(o);
            el.classList.toggle('kt-late', isLate(o));
        });
    }

    function setLive(ok) {
        $('live').classList.toggle('kt-off', !ok);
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
        $('toast').classList.remove('kt-show');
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
        const el = btn.closest('.kt-card');
        const order = board.orders.find((o) => String(o.id) === el.dataset.id);
        if (!order) return;
        btn.closest('.kt-actions').querySelectorAll('button').forEach((b) => b.disabled = true);

        if (btn.dataset.status === 'ready') {
            while (pending) await flushPending();
            pending = {order, timer: setTimeout(flushPending, 5000)};
            $('toastText').textContent = '#' + order.number + ' tayyor deb belgilandi';
            $('toast').classList.add('kt-show');
            render(true);
            return;
        }
        commit(order, btn.dataset.status);
    });

    $('undo').addEventListener('click', () => {
        if (!pending || pending.saving) return;
        clearTimeout(pending.timer);
        pending = null;
        $('toast').classList.remove('kt-show');
        render(true);
    });

    window.addEventListener('pagehide', () => {
        if (!pending || pending.saving) return;
        clearTimeout(pending.timer);
        changeStatus(pending.order, 'ready', true).catch(() => {});
        pending = null;
    });

    root.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
        filter = b.classList.contains('kt-kpi') && filter === b.dataset.filter ? 'all' : b.dataset.filter;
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

    const isOpen = () => root.classList.contains('active');
    $('fullscreen').hidden = !document.fullscreenEnabled;
    $('fullscreen').addEventListener('click', () => {
        if (document.fullscreenElement) document.exitFullscreen();
        else root.requestFullscreen?.();
    });

    render();
    document.addEventListener('admin:page', (e) => { if (e.detail === 'kitchen') refresh(); });
    document.addEventListener('admin:new-order', () => refresh());
    setInterval(() => { if (!document.hidden && isOpen()) refresh(); }, 8000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden && isOpen()) refresh(); });
    setInterval(() => { if (isOpen()) { render(); tick(); } }, 15000);
})();
</script>
