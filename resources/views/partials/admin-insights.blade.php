@php
    $money = fn ($value): string => number_format((float) $value, 0, '.', ' ');
    $short = fn ($value): string => $value >= 1000000 ? round($value / 1000000, 1).' mln' : ($value >= 1000 ? round($value / 1000).' ming' : (string) round($value));
    $branchLabel = $activeBranch['name'] ?? 'Barcha filiallar';
    $noteIcons = ['new' => 'shopping-bag', 'cancelled' => 'x-circle', 'review' => 'star'];
    $lookThemes = [
        'kulcha' => ['Kulcha', '#1E140E', '#F7F2E8', '#C8923B', '#4D2117'],
        'emerald' => ['Zumrad', '#0F2A22', '#F1F6F3', '#2F9E74', '#14503C'],
        'ocean' => ['Okean', '#10203A', '#F1F4F9', '#3B82D6', '#1B3F73'],
        'berry' => ['Malina', '#2E1024', '#F8F1F4', '#C2457E', '#6E1D44'],
        'graphite' => ['Grafit', '#1F2329', '#F3F4F6', '#6B7A90', '#2B313B'],
    ];
    $lookBanners = [
        'sky' => ['Jonli osmon', 'linear-gradient(180deg,#4F86C6,#F2C27B)'],
        'gradient' => ['Gradient', 'linear-gradient(120deg,var(--t-side),var(--t-main) 55%,var(--t-accent))'],
        'plain' => ['Oddiy', 'var(--t-main)'],
        'compact' => ['Ixcham', 'linear-gradient(120deg,var(--t-side),var(--t-main2))'],
    ];
@endphp

<section class="page" id="finance">
    <div class="section-heading">
        <div><h2>Moliya</h2><p>{{ $branchLabel }} · tushum yakunlangan buyurtmalar bo‘yicha hisoblanadi</p></div>
    </div>
    <div class="ins-pills" id="financePeriods">
        @foreach($finance as $key => $period)
            <button type="button" class="ord-pill {{ $key === 'month' ? 'active' : '' }}" data-period="{{ $key }}">{{ $period['label'] }}</button>
        @endforeach
    </div>
    @foreach($finance as $key => $period)
        @php $peak = max(1, ...array_column($period['chart'], 'total')); @endphp
        <div class="fin-period" data-period="{{ $key }}" @if($key !== 'month') hidden @endif>
            <div class="stats">
                <div class="stat">
                    <div class="stat-top"><span class="stat-label">Tushum</span><div class="stat-icon"><i data-lucide="wallet"></i></div></div>
                    <div class="stat-number">{{ $money($period['revenue']) }} <small>so‘m</small></div>
                    <div class="stat-bottom">{{ $period['completed'] }} ta yakunlangan buyurtma</div>
                </div>
                <div class="stat">
                    <div class="stat-top"><span class="stat-label">Bekor qilingan</span><div class="stat-icon"><i data-lucide="x-circle"></i></div></div>
                    <div class="stat-number">{{ $period['cancelled'] }}</div>
                    <div class="stat-bottom">Shu davrdagi bekor buyurtmalar</div>
                </div>
                <div class="stat">
                    <div class="stat-top"><span class="stat-label">O‘rtacha chek</span><div class="stat-icon"><i data-lucide="receipt"></i></div></div>
                    <div class="stat-number">{{ $money($period['average']) }} <small>so‘m</small></div>
                    <div class="stat-bottom">Yetkazib berish: {{ $money($period['delivery']) }} so‘m</div>
                </div>
                <div class="stat">
                    <div class="stat-top"><span class="stat-label">Jarayonda</span><div class="stat-icon"><i data-lucide="clock"></i></div></div>
                    <div class="stat-number">{{ $money($period['pending']) }} <small>so‘m</small></div>
                    <div class="stat-bottom">Hali yakunlanmagan buyurtmalar</div>
                </div>
            </div>
            <div class="grid-main">
                <div>
                    <div class="panel">
                        <div class="panel-head"><div><h3>Tushum grafigi</h3><p>{{ $period['label'] }}</p></div><i data-lucide="bar-chart-3"></i></div>
                        <div class="fin-chart">
                            @foreach($period['chart'] as $bar)
                                <div class="fin-col" title="{{ $bar['label'] }}: {{ $money($bar['total']) }} so‘m">
                                    <b>{{ $bar['total'] > 0 ? $short($bar['total']) : '' }}</b>
                                    <div class="chart-bar {{ $bar['total'] > 0 && $bar['total'] == $peak ? 'current' : '' }}" style="height:{{ max(3, round($bar['total'] / $peak * 78)) }}%"></div>
                                    <span>{{ $bar['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="panel">
                        <div class="panel-head"><div><h3>Eng ko‘p sotilgan mahsulotlar</h3><p>Sotilgan soni bo‘yicha</p></div><i data-lucide="trophy"></i></div>
                        @forelse($period['products'] as $product)
                            <div class="ins-row">
                                <div>{{ $product['name'] }}<small>{{ $product['quantity'] }} dona</small></div>
                                <strong>{{ $money($product['total']) }} so‘m</strong>
                            </div>
                        @empty
                            <div class="empty">Bu davrda sotuv yo‘q</div>
                        @endforelse
                    </div>
                </div>
                <div>
                    <div class="panel">
                        <div class="panel-head"><div><h3>To‘lov turlari</h3><p>Tushumdagi ulushi</p></div><i data-lucide="credit-card"></i></div>
                        @forelse($period['payments'] as $payment)
                            <div class="ins-pay">
                                <div><span>{{ $payment['label'] }} <small>· {{ $payment['count'] }} ta</small></span><strong>{{ $money($payment['total']) }}</strong></div>
                                <div class="ins-meter"><i style="width:{{ $payment['share'] }}%"></i></div>
                                <small>{{ $payment['share'] }}%</small>
                            </div>
                        @empty
                            <div class="empty">Bu davrda to‘lov yo‘q</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</section>

<section class="page" id="notifications">
    <div class="section-heading">
        <div><h2>Bildirishnomalar</h2><p>{{ $branchLabel }} · yangi buyurtmalar, bekor qilinganlar va past baholar</p></div>
        <button type="button" class="secondary-btn" id="notesReadAll">Hammasini o‘qildi deb belgilash</button>
    </div>
    <div class="ins-pills" id="noteFilters">
        <button type="button" class="ord-pill active" data-filter="all">Barchasi</button>
        <button type="button" class="ord-pill" data-filter="new">Yangi buyurtmalar</button>
        <button type="button" class="ord-pill" data-filter="cancelled">Bekor qilingan</button>
        <button type="button" class="ord-pill" data-filter="review">Past baholar</button>
    </div>
    <div class="panel" id="noteList">
        @foreach($notifications as $note)
            <button type="button" class="note-item" data-id="{{ $note['id'] }}" data-type="{{ $note['type'] }}" data-order="{{ $note['order_id'] }}">
                <span class="note-ico"><i data-lucide="{{ $noteIcons[$note['type']] }}"></i></span>
                <span class="note-body"><strong>{{ $note['title'] }}</strong><span>{{ $note['text'] }}</span></span>
                <time>{{ $note['date'] }}</time>
            </button>
        @endforeach
        <div class="empty" id="noteEmpty" @if(count($notifications)) hidden @endif>Bildirishnomalar yo‘q</div>
    </div>
</section>

<section class="page" id="appearance">
    <div class="section-heading">
        <div><h2>Ko‘rinish</h2><p>Admin panel ranglari va banner uslubi shu brauzerda saqlanadi</p></div>
        <button type="button" class="secondary-btn" id="lookReset">Asl holatga qaytarish</button>
    </div>
    <div class="panel">
        <div class="panel-head"><div><h3>Rang mavzusi</h3><p>Yon menyu, tugmalar va grafiklar rangi</p></div><i data-lucide="palette"></i></div>
        <div class="look-grid" id="lookThemes">
            @foreach($lookThemes as $key => [$label, $side, $bg, $accent, $main])
                <button type="button" class="look-opt" data-value="{{ $key }}">
                    <span class="look-prev" style="background:{{ $bg }};--a:{{ $accent }};--b:{{ $main }}"><i style="background:{{ $side }}"></i><em></em></span>
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
    <div class="panel">
        <div class="panel-head"><div><h3>Banner uslubi</h3><p>Bosh sahifadagi xush kelibsiz banneri</p></div><button type="button" class="link-btn" data-goto="overview">Ko‘rish</button></div>
        <div class="look-grid" id="lookBanners">
            @foreach($lookBanners as $key => [$label, $background])
                <button type="button" class="look-opt" data-value="{{ $key }}">
                    <span class="look-banner" style="background:{{ $background }}">Xush kelibsiz</span>
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
</section>

<div class="od-modal" id="customerModal" aria-hidden="true">
    <div class="od-card" role="dialog" aria-modal="true" aria-labelledby="custName">
        <div class="od-head">
            <div>
                <h3 id="custName">Mijoz</h3>
                <small id="custMeta" style="color:var(--muted)"></small>
            </div>
            <button type="button" class="od-close" id="custClose" aria-label="Yopish">&times;</button>
        </div>
        <div id="custBody"></div>
    </div>
</div>
