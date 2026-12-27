<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light only">
    <title>kulchauz</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; background: #F4EFE6; color: #2E1B12; font-family: "DM Sans", sans-serif; }
        .track-app { position: relative; height: 100dvh; overflow: hidden; }
        #trackMap { position: absolute; inset: 0; background: #E7E2D8; }
        .track-search {
            position: absolute; top: calc(12px + env(safe-area-inset-top)); left: 14px; right: 14px; z-index: 500;
            display: flex; align-items: center; gap: 8px; height: 48px; padding: 0 14px;
            background: #fff; border-radius: 16px; box-shadow: 0 10px 28px rgba(46, 27, 18, .12);
        }
        .track-search svg { width: 18px; height: 18px; stroke: #8A7568; fill: none; stroke-width: 2; flex: 0 0 auto; }
        .track-search input { flex: 1; min-width: 0; border: 0; outline: 0; font: inherit; font-size: 15px; font-weight: 600; background: transparent; color: #2E1B12; }
        .track-search button { border: 0; background: #4D2117; color: #FFF9F0; border-radius: 12px; height: 34px; padding: 0 12px; font: inherit; font-size: 13px; font-weight: 700; }
        .track-back {
            position: absolute; top: calc(70px + env(safe-area-inset-top)); left: 14px; z-index: 500;
            width: 40px; height: 40px; border-radius: 50%; background: #fff; color: #4D2117;
            display: grid; place-items: center; text-decoration: none; box-shadow: 0 8px 20px rgba(46, 27, 18, .12); font-size: 20px;
        }
        .track-sheet {
            position: absolute; left: 0; right: 0; bottom: 0; z-index: 600;
            background: #fff; border-radius: 28px 28px 0 0;
            padding: 18px 20px calc(16px + env(safe-area-inset-bottom));
            box-shadow: 0 -16px 40px rgba(46, 27, 18, .12);
        }
        .track-sheet h1 { margin: 0; text-align: center; font-size: 22px; line-height: 1.2; letter-spacing: -.02em; }
        .track-eta { margin: 6px 0 0; text-align: center; color: #8A7568; font-size: 14px; }
        .track-progress { display: grid; grid-template-columns: 44px 1fr 44px 1fr 44px; align-items: center; margin: 18px 8px 8px; }
        .track-dot {
            width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center;
            background: #F3E6D4; color: #C4B0A2;
        }
        .track-dot svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .track-dot.done, .track-dot.now { background: #C46A2D; color: #fff; }
        .track-line { height: 3px; background: #E7D8C8; border-radius: 99px; }
        .track-line.done { background: #C46A2D; }
        .track-more {
            display: flex; align-items: center; justify-content: center; gap: 4px; width: 100%;
            margin-top: 6px; border: 0; background: transparent; color: #6D5B4E; font: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
        }
        .track-details { display: none; margin-top: 12px; padding-top: 12px; border-top: 1px solid #F0E6DA; max-height: 34vh; overflow: auto; }
        .track-details.open { display: block; }
        .track-row { display: flex; justify-content: space-between; gap: 10px; font-size: 13.5px; margin-bottom: 7px; }
        .track-alert { margin: 10px 0 0; padding: 10px 12px; border-radius: 12px; background: #FEF2F2; color: #991B1B; font-size: 13px; font-weight: 700; text-align: center; }
        .track-tg { display: block; margin-top: 10px; text-align: center; color: #1D6F99; font-size: 13px; font-weight: 700; text-decoration: none; }
        .leaflet-control-attribution { font-size: 10px !important; }
        .track-pin { background: none; border: 0; }
        .track-pin span {
            width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center;
            background: #C46A2D; color: #fff; box-shadow: 0 8px 16px rgba(196, 106, 45, .35);
        }
        .track-pin.dest span { background: #fff; color: #C46A2D; border: 3px solid #C46A2D; }
        .track-pin svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    </style>
</head>
<body>
@php
    $isDelivery = $order && $order->delivery_type === 'delivery';
    $status = $order->status ?? '';
    $step = match ($status) {
        'completed' => 3,
        'on_the_way' => 2,
        'ready' => $isDelivery ? 1 : 2,
        default => 1,
    };
    $headline = match ($status) {
        'new', 'processing' => 'Buyurtmangiz tayyorlanmoqda',
        'ready' => $isDelivery ? 'Buyurtma tayyor' : 'Buyurtmani olib ketishingiz mumkin',
        'on_the_way' => 'Buyurtma yo‘lda',
        'completed' => $isDelivery ? 'Buyurtma yetkazildi' : 'Buyurtma topshirildi',
        'cancelled' => 'Buyurtma bekor qilindi',
        default => 'Buyurtma raqamini kiriting',
    };
    $etaText = 'Buyurtma holatini shu yerdan kuzating';
    if ($order && ! in_array($status, ['completed', 'cancelled'], true)) {
        $minutes = $status === 'on_the_way' ? 20 : 35;
        if ($order->distance_km) {
            $minutes = max(12, (int) round(((float) $order->distance_km) * 4) + ($status === 'on_the_way' ? 8 : 20));
        }
        $eta = now('Asia/Tashkent')->addMinutes($minutes)->format('H:i');
        $etaText = ($isDelivery ? 'Taxminiy yetkazish vaqti: ' : 'Taxminiy tayyor bo‘lish vaqti: ') . $eta;
    } elseif ($order && $status === 'completed') {
        $etaText = 'Buyurtma yakunlandi';
    }
@endphp
<div class="track-app">
    <div id="trackMap" aria-label="Buyurtma xaritasi"></div>

    <form class="track-search" method="GET" action="{{ route('orders.track') }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="text" name="code" value="{{ $initialCode }}" placeholder="Buyurtma raqami" inputmode="numeric" autocomplete="off" aria-label="Buyurtma raqami">
        <button type="submit">Ko‘rish</button>
    </form>
    <a class="track-back" href="{{ url('/') }}" aria-label="Bosh sahifa">←</a>

    <section class="track-sheet">
        <h1 id="trackHeadline">{{ $headline }}</h1>
        <p class="track-eta" id="trackEta">{{ $etaText }}</p>

        @if($notFound)
            <div class="track-alert">Bunday raqamli buyurtma topilmadi.</div>
        @endif

        @if($order && $status !== 'cancelled')
            <div class="track-progress" aria-hidden="true">
                <div class="track-dot {{ $step >= 1 ? ($step === 1 ? 'now' : 'done') : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/></svg>
                </div>
                <div class="track-line {{ $step >= 2 ? 'done' : '' }}"></div>
                <div class="track-dot {{ $step >= 2 ? ($step === 2 ? 'now' : 'done') : '' }}">
                    <svg viewBox="0 0 24 24"><circle cx="6.5" cy="17" r="2.2"/><circle cx="17.5" cy="17" r="2.2"/><path d="M4 17h1.2l1.6-6h6.4l1.4 3.2H19l1 2.8"/><path d="M9 11V8h3"/></svg>
                </div>
                <div class="track-line {{ $step >= 3 ? 'done' : '' }}"></div>
                <div class="track-dot {{ $step >= 3 ? 'now' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.2"/></svg>
                </div>
            </div>
        @elseif($order && $status === 'cancelled')
            <div class="track-alert">Bu buyurtma bekor qilingan.</div>
        @endif

        @if($order)
            <button class="track-more" type="button" id="trackMore" aria-expanded="false">Batafsil <span>⌄</span></button>
            <div class="track-details" id="trackDetails">
                <div class="track-row"><span>Buyurtma</span><strong>#{{ $order->order_number }}</strong></div>
                <div class="track-row"><span>Holati</span><strong id="trackStatusLabel">{{ $headline }}</strong></div>
                @if($order->branch_name)
                    <div class="track-row"><span>Filial</span><strong>{{ $order->branch_name }}</strong></div>
                @endif
                @if($order->courier)
                    <div class="track-row"><span>Kuryer</span><strong>{{ $order->courier->name }}</strong></div>
                @endif
                @foreach($order->items as $item)
                    <div class="track-row"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><strong>{{ number_format((float) $item->total, 0, '.', ' ') }} so‘m</strong></div>
                @endforeach
                @if($order->scheduled_at)
                    <div class="track-row"><span>Belgilangan vaqt</span><strong>{{ $order->scheduled_at->format('d.m.Y H:i') }}</strong></div>
                @endif
                @if($order->discountTotal() > 0)
                    <div class="track-row"><span>Chegirma</span><strong>−{{ number_format($order->discountTotal(), 0, '.', ' ') }} so‘m</strong></div>
                @endif
                @if((float) $order->delivery_fee > 0)
                    <div class="track-row"><span>Yetkazib berish</span><strong>{{ number_format((float) $order->delivery_fee, 0, '.', ' ') }} so‘m</strong></div>
                @endif
                <div class="track-row"><span>Jami</span><strong>{{ number_format((float) $order->total, 0, '.', ' ') }} so‘m</strong></div>
                <a class="track-tg" href="{{ route('orders.telegram', ['code' => $order->order_number]) }}" target="_blank" rel="noopener noreferrer">Telegram botda kuzatish</a>
            </div>
        @endif
    </section>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const tg = window.Telegram && window.Telegram.WebApp ? window.Telegram.WebApp : null;
    if (tg) {
        tg.ready();
        tg.expand();
        const startCode = tg.initDataUnsafe && tg.initDataUnsafe.start_param ? String(tg.initDataUnsafe.start_param) : '';
        if (startCode && !new URLSearchParams(location.search).get('code')) {
            location.replace(@json(\App\Http\Controllers\OrderController::publicAppBase()) + '/buyurtma-holati?code=' + encodeURIComponent(startCode));
            return;
        }
    }
    const trackApiBase = @json(\App\Http\Controllers\OrderController::publicAppBase());
    const mapData = @json($trackMap);
    const code = @json($order?->order_number);
    const map = L.map('trackMap', { zoomControl: false, attributionControl: true });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);

    const pin = (kind) => L.divIcon({
        className: 'track-pin' + (kind === 'dest' ? ' dest' : ''),
        html: kind === 'dest'
            ? '<span><svg viewBox="0 0 24 24"><path d="M4 11.5 12 5l8 6.5V20H4z"/><path d="M10 20v-6h4v6"/></svg></span>'
            : '<span><svg viewBox="0 0 24 24"><circle cx="6.5" cy="17" r="2.2"/><circle cx="17.5" cy="17" r="2.2"/><path d="M4 17h1.2l1.6-6h6.4l1.4 3.2H19l1 2.8"/><path d="M9 11V8h3"/></svg></span>',
        iconSize: [42, 42],
        iconAnchor: [21, 21]
    });

    let riderMarker = null;
    const origin = mapData.courier || mapData.origin;
    const dest = mapData.destination;
    riderMarker = L.marker([origin.lat, origin.lng], { icon: pin('rider') }).addTo(map);
    if (dest) L.marker([dest.lat, dest.lng], { icon: pin('dest') }).addTo(map);

    function drawRoute(from, to) {
        if (!to) {
            map.setView([from.lat, from.lng], 14);
            return;
        }
        if (window.trackRoute) map.removeLayer(window.trackRoute);
        window.trackRoute = L.polyline([[from.lat, from.lng], [to.lat, to.lng]], {
            color: '#C46A2D', weight: 4, dashArray: '8 10', opacity: .9
        }).addTo(map);
        map.fitBounds(window.trackRoute.getBounds(), { padding: [70, 70], maxZoom: 15 });
    }
    drawRoute(origin, dest);
    setTimeout(() => map.invalidateSize(), 80);

    const more = document.getElementById('trackMore');
    const details = document.getElementById('trackDetails');
    if (more && details) {
        more.addEventListener('click', () => {
            const open = !details.classList.contains('open');
            details.classList.toggle('open', open);
            more.setAttribute('aria-expanded', open ? 'true' : 'false');
            more.querySelector('span').textContent = open ? '⌃' : '⌄';
            setTimeout(() => map.invalidateSize(), 80);
        });
    }

    if (!code) return;
    const headlines = {
        new: 'Buyurtmangiz tayyorlanmoqda',
        processing: 'Buyurtmangiz tayyorlanmoqda',
        ready: 'Buyurtma tayyor',
        on_the_way: 'Buyurtma yo‘lda',
        completed: 'Buyurtma yetkazildi',
        cancelled: 'Buyurtma bekor qilindi'
    };
    async function refresh() {
        try {
            const res = await fetch(trackApiBase + '/api/orders/track?code=' + encodeURIComponent(code), { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!data.found) return;
            const headline = headlines[data.order.status] || data.order.status;
            document.getElementById('trackHeadline').textContent = headline;
            const label = document.getElementById('trackStatusLabel');
            if (label) label.textContent = headline;
            const loc = data.order.courier_location;
            if (loc && riderMarker) {
                riderMarker.setLatLng([loc.lat, loc.lng]);
                drawRoute(loc, dest || mapData.destination);
            }
        } catch (e) {}
    }
    setInterval(refresh, 12000);
})();
</script>
</body>
</html>
