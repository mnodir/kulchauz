@php
    $authUser = auth()->user();
    $hasAuthContact = $authUser && trim((string) $authUser->name) !== '' && trim((string) $authUser->phone) !== '';
@endphp
<div id="orderFormView">
    <h3>Buyurtmani rasmiylashtirish</h3>
    <div class="order-form">
        <div class="checkout-details">
            @if($hasAuthContact)
                <div id="ofContactSummary">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>
                    <div>
                        <strong>{{ $authUser->name }}</strong>
                        <span>{{ $authUser->phone }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('ofContactFields').hidden=false; document.getElementById('ofContactSummary').hidden=true; document.getElementById('ofName').focus()">O‘zgartirish</button>
                </div>
            @endif
            <div id="ofContactFields" @if($hasAuthContact) hidden @endif>
                <label class="of-field">Ismingiz
                    <input id="ofName" type="text" value="{{ $authUser?->name ?? '' }}" placeholder="Ism familiya" autocomplete="name">
                    <span class="of-error" role="alert">Mana shu joyni to'ldirmadingiz</span>
                </label>
                <label class="of-field">Telefon
                    <input id="ofPhone" type="tel" value="{{ $authUser?->phone ?: '+998 ' }}" placeholder="+998 __ ___ __ __" autocomplete="tel">
                    <span class="of-error" role="alert">Mana shu joyni to'ldirmadingiz</span>
                </label>
            </div>
            <div class="of-row" id="ofDeliveryRow">
                <button type="button" class="of-opt active" data-delivery="delivery">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17H2V5h12v12H9m5-9h4l4 5v4h-1m-7 0h2"/><circle cx="6" cy="17" r="2.5"/><circle cx="18.5" cy="17" r="2.5"/></svg>
                    Yetkazib berish
                </button>
                <button type="button" class="of-opt" data-delivery="pickup">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.5 14h-17zM8.5 10V6a3.5 3.5 0 0 1 7 0v4"/></svg>
                    Olib ketish
                </button>
            </div>
            <div id="ofBranchWrap" class="of-row" hidden>
                <button type="button" class="of-opt active" data-branch="oratepalik">O‘ratepalik</button>
                <button type="button" class="of-opt" data-branch="orom_bozor">Orom bozor</button>
            </div>
            <div id="ofAddrWrap" class="of-location-wrap">
                <label class="checkout-label" for="ofAddr">Yetkazib berish manzili</label>
                @include('partials.checkout-addresses')
                <input id="ofAddr" type="text" placeholder="Xaritadan joyni tanlang, keyin uy/xonadonni qo'shing" autocomplete="street-address">
                <div class="location-actions">
                    <button type="button" class="of-location-btn" id="ofGetLocation">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/><circle cx="12" cy="12" r="7"/></svg>
                        <span>Turgan joyim</span>
                    </button>
                    <button type="button" class="of-location-btn" id="{{ $mapButtonId }}" aria-controls="kmapModal">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        <span>Xaritadan tanlash</span>
                    </button>
                </div>
                <div class="kmap-preview" id="{{ $mapPreviewId }}" hidden></div>
                <div class="location-feedback">
                    <div class="of-location-status" id="ofLocationStatus" aria-live="polite">Buyurtma yetkaziladigan joyni xaritadan qidirib, belgilang.</div>
                    <a id="ofMapLink" class="of-map-link" href="#" target="_blank" rel="noopener" hidden>Xaritada joylashuvni ko'rish</a>
                </div>
                <div class="of-error" role="alert">Mana shu joyni to'ldirmadingiz — xaritadan yetkazib berish joyini belgilang</div>
            </div>
            <label class="of-field">Izoh (ixtiyoriy)
                <input id="ofNote" type="text" placeholder="Qo'shimcha izoh">
            </label>
        </div>
        <div class="checkout-bill">
            <div class="checkout-group">
                <h4>Buyurtma vaqti</h4>
                <div class="of-row" id="ofTimingRow">
                    <button type="button" class="of-opt active" data-timing="now">Hozir</button>
                    <button type="button" class="of-opt" data-timing="preorder">Oldindan buyurtma</button>
                </div>
                <div id="ofPreorderWrap" hidden>
                    <label class="of-field">Yetkazib berish sanasi
                        <input id="ofPreDate" type="date">
                    </label>
                    <label class="of-field">Vaqti
                        <select id="ofPreTime">
                            @for($hour = 9; $hour <= 23; $hour++)
                                <option value="{{ sprintf('%02d:00', $hour) }}" @selected($hour === 18)>{{ sprintf('%02d:00', $hour) }}</option>
                            @endfor
                        </select>
                    </label>
                </div>
            </div>
            <div class="checkout-group">
                <h4>To‘lov usuli</h4>
                <div class="of-row" id="ofPayRow">
                    <button type="button" class="of-opt active" data-pay="cash">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M5 12h.5m13 0h.5"/></svg>
                        Naqd
                    </button>
                    <button type="button" class="of-opt" data-pay="card">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20m-16 5h3"/></svg>
                        Karta
                    </button>
                    <button type="button" class="of-opt" data-pay="click">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h4m-7 0v4h3m4 0h-.1M21 14h-.1"/></svg>
                        QR
                    </button>
                </div>
                <p id="ofPayNote">Buyurtmani olganingizda to‘laysiz.</p>
            </div>
            @include('partials.checkout-discounts')
            <div class="checkout-group">
                <h4>Buyurtma tarkibi</h4>
                <div class="of-summary" id="ofSummary"></div>
                <p class="checkout-terms">Minimal buyurtma: {{ number_format($siteSettings['min_order_amount'] ?? 30000, 0, '.', ' ') }} so'm @if(($siteSettings['delivery_fee'] ?? 0) > 0) · Yetkazish: {{ number_format($siteSettings['delivery_fee'], 0, '.', ' ') }} so'm · {{ number_format($siteSettings['free_delivery_from'] ?? 200000, 0, '.', ' ') }} so'mdan yuqori buyurtmaga bepul @endif</p>
            </div>
        </div>
    </div>
    <div class="checkout-action">
        <div class="of-total"><span>Jami</span><b id="ofTotal" aria-live="polite">0 so'm</b></div>
        <input type="text" id="ofWebsite" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;pointer-events:none">
        <button class="btn btn-primary" id="ofSubmit" type="button">Buyurtma berish</button>
    </div>
</div>
