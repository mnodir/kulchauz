<div class="order-modal" id="orderModal" aria-hidden="true">
    <div class="order-card" role="dialog" aria-modal="true" aria-label="Buyurtma">
        <button class="order-close" id="orderClose" type="button" aria-label="Yopish">×</button>
        @include('partials.checkout-form', ['mapButtonId' => 'ofPickMap', 'mapPreviewId' => 'ofMapPreview'])
        <div id="orderDoneView" hidden>
            <div class="order-done">
                <div class="done-art" style="background:#FAF6EE;border:1px solid rgba(90,38,16,.12)"><img src="{{ asset('assets/images/kulcha-logo.png') }}" alt="Kulcha" style="width:62px;height:62px;object-fit:contain"></div>
                <h3>Buyurtmangiz qabul qilindi!</h3>
                <span class="done-code">Buyurtma raqami: <b id="ofCode">—</b></span>
                <div class="done-box" id="ofDoneSummary"></div>
                <div class="done-actions">
                    <a class="btn" id="ofTelegramLink" href="{{ route('orders.telegram') }}" target="_blank" rel="noopener noreferrer" style="background:#229ED9;color:#fff;flex-basis:100%"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9 22 2z"/></svg>Telegramda kuzatish</a>
                    <a class="btn done-track" id="ofTrackLink" href="{{ route('orders.track') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.2"/></svg>Saytda kuzatish</a>
                    <button class="btn done-again" id="ofAgain" type="button">Katalogga qaytish</button>
                    <button class="btn done-again" id="ofDone" type="button">Yopish</button>
                </div>
            </div>
        </div>
    </div>
</div>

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
            <div class="kmap-addr" id="kmapAddr" role="status"></div>
            <small>Xaritani surib, uyingizni belgi ostiga keltiring.</small>
        </div>
        <div class="kmap-actions">
            <button type="button" class="btn kmap-cancel" id="kmapCancel">Bekor qilish</button>
            <button type="button" class="btn btn-primary" id="kmapConfirm" disabled>Shu joyni tanlash</button>
        </div>
    </div>
</div>
