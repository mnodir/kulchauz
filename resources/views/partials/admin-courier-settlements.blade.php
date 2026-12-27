@php
    $pendingAccounts = app(\App\Services\CourierAccounts::class)->pending();
    $settlementHistory = \App\Models\CourierSettlement::query()->latest('id')->limit(10)->get();
    $som = fn ($value): string => number_format(abs((float) $value), 0, '.', ' ').' so‘m';
@endphp
<style>
    .cs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),1fr));gap:14px}
    .cs-card{display:grid;gap:8px;align-content:start;padding:16px;border:1px solid var(--line);border-radius:16px;background:var(--t-bg,#FBF7F0)}
    .cs-head,.cs-row{display:flex;justify-content:space-between;gap:10px;font-size:13.5px}
    .cs-head span,.cs-row span{color:var(--muted)}
    .cs-row b{white-space:nowrap}
    .cs-total{padding-top:8px;border-top:1px dashed var(--line)}
    .cs-card .primary-btn{width:100%;justify-content:center}
    .cs-history{margin-top:16px}
    .cs-history summary{cursor:pointer;font-weight:700;font-size:13.5px;padding:6px 0}
    .cs-log{display:flex;flex-wrap:wrap;gap:6px 16px;padding:10px 0;border-top:1px solid var(--line);font-size:13px}
    .cs-log span{color:var(--muted)}
</style>
<div class="panel" id="courierSettlements">
    <div class="panel-head">
        <div>
            <h3>Kuryerlar bilan hisob-kitob</h3>
            <p>Yetkazilgan buyurtmalar bo‘yicha kuryer haqqi va kassaga topshiriladigan naqd pul</p>
        </div>
    </div>
    <div class="cs-grid">
        @forelse($courierList as $courier)
            @php($account = $pendingAccounts[$courier->id] ?? ['orders' => 0, 'cash' => 0, 'pay' => 0, 'balance' => 0])
            <div class="cs-card">
                <div class="cs-head"><strong>{{ $courier->name }}</strong><span>{{ $account['orders'] }} ta buyurtma</span></div>
                @if($account['orders'] > 0)
                    <div class="cs-row"><span>Olingan naqd</span><b>{{ $som($account['cash']) }}</b></div>
                    <div class="cs-row"><span>Kuryer haqqi</span><b style="color:var(--brown)">{{ $som($account['pay']) }}</b></div>
                    <div class="cs-row cs-total">
                        <span>{{ $account['balance'] >= 0 ? 'Kassaga topshiradi' : 'Kuryerga to‘lanadi' }}</span>
                        <b style="color:var({{ $account['balance'] >= 0 ? '--green' : '--red' }})">{{ $som($account['balance']) }}</b>
                    </div>
                    <form action="{{ route('admin.couriers.settle', $courier->id) }}" method="POST" class="js-settle-courier" data-name="{{ $courier->name }}">
                        @csrf
                        <button type="submit" class="primary-btn">Hisobni yopish</button>
                    </form>
                @else
                    <span class="muted-note">Hisob yopiq</span>
                @endif
            </div>
        @empty
            <span class="muted-note">Hozircha kuryerlar yo‘q.</span>
        @endforelse
    </div>

    @if($settlementHistory->isNotEmpty())
        <details class="cs-history">
            <summary>Oxirgi hisob-kitoblar</summary>
            @foreach($settlementHistory as $settlement)
                <div class="cs-log">
                    <b>{{ $settlement->courier_name }}</b>
                    <span>{{ $settlement->created_at->format('d.m.Y H:i') }} · {{ $settlement->orders_count }} ta</span>
                    <span>Naqd: {{ $som($settlement->cash_collected) }} · Haqqi: {{ $som($settlement->courier_pay) }}</span>
                    <b>{{ $settlement->balance >= 0 ? 'Kassaga' : 'Kuryerga' }}: {{ $som($settlement->balance) }}</b>
                </div>
            @endforeach
        </details>
    @endif
    <script>
    document.querySelectorAll('.js-settle-courier').forEach((form) => form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.name + ' bilan hisob-kitobni yopmoqchimisiz?')) e.preventDefault();
    }));
    </script>
</div>
