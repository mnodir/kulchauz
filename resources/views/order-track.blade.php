<x-guest-layout>
    <style>
        .track-wrap { width: 100%; max-width: 100%; min-width: 0; }
        .track-form { display: flex; gap: 8px; margin-bottom: 16px; width: 100%; min-width: 0; }
        .track-form input { flex: 1 1 0; min-width: 0; width: 100%; height: 42px; padding: 0 12px; border: 1px solid #DDD0B8; border-radius: 10px; font-size: 14.5px; font-weight: 700; text-transform: uppercase; }
        .track-form button { flex: 0 0 auto; white-space: nowrap; height: 42px; padding: 0 15px !important; border: 0; border-radius: 10px !important; background: #4D2117 !important; color: #FFF9F0 !important; font-weight: 700 !important; letter-spacing: .04em !important; cursor: pointer; }
        .track-stages { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 6px; margin-bottom: 14px; }
        .track-stages.stages-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .track-stage { text-align: center; padding: 8px 4px; border-radius: 9px; font-size: 11px; font-weight: 800; line-height: 1.25; word-break: break-word; }
        .track-tg-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; min-height: 44px; padding: 10px 12px; border-radius: 12px; background: #229ED9; color: #fff !important; font-size: 13px; font-weight: 800; text-decoration: none; text-align: center; box-shadow: 0 6px 18px rgba(34,158,217,.26); }
        @media (max-width: 480px) {
            .track-stages { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .track-stages.stages-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .track-tg-btn { font-size: 12.5px; }
        }
    </style>
    <div class="track-wrap">
        <div style="margin-bottom:16px">
            <h2 style="font-size:20px;font-weight:800;color:#26211C;margin:0 0 6px;line-height:1.25">Buyurtma holatini kuzatish</h2>
            <p style="font-size:13px;color:#795C49;margin:0;line-height:1.45">5 xonali buyurtma raqamini kiriting (masalan: <strong>48291</strong>)</p>
        </div>

        <form method="GET" action="{{ route('orders.track') }}" class="track-form">
            <input type="text" name="code" value="{{ $initialCode }}" placeholder="48291" required autocomplete="off">
            <button type="submit">Tekshirish</button>
        </form>

        @if($notFound)
            <div style="padding:12px 14px;border-radius:10px;background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;font-size:13px;font-weight:700">
                Bunday raqamli buyurtma topilmadi. Raqamni tekshirib qayta kiriting.
            </div>
        @endif

        @if($order)
            @php
                $isDelivery = $order->delivery_type === 'delivery';
                $stage = match($order->status) {
                    'completed' => $isDelivery ? 4 : 3,
                    'on_the_way' => 3,
                    'ready', 'processing' => 2,
                    default => 1,
                };
                $statusName = match($order->status) {
                    'new' => 'Qabul qilindi (Yangi)',
                    'processing' => 'Tayyorlanmoqda',
                    'ready' => 'Tayyor (kuryerga topshirilmoqda)',
                    'on_the_way' => 'Yetkazilmoqda (Yo‘lda)',
                    'completed' => 'Yetkazildi',
                    'cancelled' => 'Bekor qilingan',
                    default => $order->status,
                };
            @endphp

            <div style="padding:14px;border-radius:14px;background:#FAF6EE;border:1px solid #E8DDCA;max-width:100%;overflow:hidden">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px">
                    <strong style="font-size:16.5px;color:#26211C">#{{ $order->order_number }}</strong>
                    <span style="font-size:11.5px;color:#795C49;font-weight:700">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                </div>

                @if($order->status === 'cancelled')
                    <div style="padding:11px;border-radius:10px;background:#FEE2E2;color:#991B1B;font-weight:800;text-align:center;margin-bottom:12px;font-size:13px">
                        Bu buyurtma bekor qilingan
                    </div>
                @else
                    <div class="track-stages {{ $isDelivery ? '' : 'stages-3' }}">
                        <div class="track-stage" style="background:{{ $stage > 1 ? '#DCFCE7' : '#FEF3C7' }};color:{{ $stage > 1 ? '#166534' : '#92400E' }}">
                            1. Qabul qilindi
                        </div>
                        <div class="track-stage" style="background:{{ $stage > 2 ? '#DCFCE7' : ($stage === 2 ? '#FEF3C7' : '#EFE8DA') }};color:{{ $stage > 2 ? '#166534' : ($stage === 2 ? '#92400E' : '#795C49') }}">
                            2. Tayyorlanmoqda
                        </div>
                        @if($isDelivery)
                            <div class="track-stage" style="background:{{ $stage > 3 ? '#DCFCE7' : ($stage === 3 ? '#FEF3C7' : '#EFE8DA') }};color:{{ $stage > 3 ? '#166534' : ($stage === 3 ? '#92400E' : '#795C49') }}">
                                3. Yetkazilmoqda
                            </div>
                            <div class="track-stage" style="background:{{ $stage === 4 ? '#DCFCE7' : '#EFE8DA' }};color:{{ $stage === 4 ? '#166534' : '#795C49' }}">
                                4. Yakunlangan
                            </div>
                        @else
                            <div class="track-stage" style="background:{{ $stage === 3 ? '#DCFCE7' : '#EFE8DA' }};color:{{ $stage === 3 ? '#166534' : '#795C49' }}">
                                3. Yakunlangan
                            </div>
                        @endif
                    </div>
                @endif

                <div style="display:grid;gap:5px;font-size:13px;margin-bottom:12px">
                    <div><span style="color:#795C49">Holati:</span> <strong>{{ $statusName }}</strong></div>
                    <div><span style="color:#795C49">Mijoz:</span> <strong>{{ $order->customer_name }}</strong></div>
                    <div><span style="color:#795C49">Yetkazib berish:</span> <strong>{{ $isDelivery ? 'Yetkazib berish' : 'Olib ketish' }}</strong></div>
                    @if($order->courier)
                        <div><span style="color:#795C49">Kuryer:</span> <strong>{{ $order->courier->name }}</strong></div>
                    @endif
                </div>

                <div style="border-top:1px dashed #D8C9AE;padding-top:10px;display:grid;gap:6px;font-size:13px">
                    @foreach($order->items as $it)
                        <div style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;flex-wrap:wrap">
                            <span style="min-width:0;word-break:break-word">{{ $it->product_name }} × {{ $it->quantity }}</span>
                            <strong style="white-space:nowrap">{{ number_format((float) $it->total, 0, '.', ' ') }} so‘m</strong>
                        </div>
                    @endforeach
                    @if((float) $order->delivery_fee > 0)
                        <div style="display:flex;justify-content:space-between;gap:8px;color:#795C49">
                            <span>Yetkazib berish</span>
                            <span style="white-space:nowrap">{{ number_format((float) $order->delivery_fee, 0, '.', ' ') }} so‘m</span>
                        </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;gap:8px;border-top:1px solid #D8C9AE;padding-top:8px;margin-top:4px;font-size:15px">
                        <strong>Jami</strong>
                        <strong style="color:#8E1B12;white-space:nowrap">{{ number_format((float) $order->total, 0, '.', ' ') }} so‘m</strong>
                    </div>
                </div>

                @if(!in_array($order->status, ['completed', 'cancelled'], true))
                    <div style="margin-top:12px;text-align:center">
                        <a href="{{ route('orders.track', ['code' => $order->order_number]) }}"
                           style="font-size:12.5px;font-weight:700;color:#8E1B12;text-decoration:underline">
                            Holatni yangilash
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <div style="margin-top:14px">
            <a href="{{ route('orders.telegram', $order ? ['code' => $order->order_number] : []) }}"
               target="_blank" rel="noopener noreferrer"
               class="track-tg-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:0 0 auto">
                    <path d="M22 2 11 13"/>
                    <path d="M22 2 15 22 11 13 2 9 22 2z"/>
                </svg>
                <span>Telegram botda kuzatish (@kulchauz_bot)</span>
            </a>
            <p style="font-size:11.5px;color:#795C49;text-align:center;margin:8px 0 0;line-height:1.4">
                Botda telefon raqamingizni ulashib, buyurtmangiz holatini real vaqtda kuzatib boring
            </p>
        </div>
    </div>
</x-guest-layout>
