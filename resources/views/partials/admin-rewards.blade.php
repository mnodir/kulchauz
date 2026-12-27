@php $rewardMoney = fn ($value): string => number_format((float) $value, 0, '.', ' '); @endphp
<section class="page" id="rewards">
    <div class="section-heading">
        <div><h2>Promokod va bonus</h2><p>Chegirma kodlari va doimiy mijozlar uchun bonus</p></div>
    </div>

    @if(session('rewards_success'))<div class="alert ok">{{ session('rewards_success') }}</div>@endif
    @if($errors->getBag('promoCode')->any())
        <div class="alert err">@foreach($errors->getBag('promoCode')->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif

    <div class="panel">
        <div class="panel-head">
            <div><h3>Yangi promokod</h3><p>Mijoz bu kodni buyurtma berishda kiritadi</p></div>
        </div>
        <form action="{{ route('admin.promo-codes.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="promoCodeName">Promokod</label>
                    <input id="promoCodeName" name="code" value="{{ old('code') }}" required minlength="3" maxlength="32" placeholder="Masalan: KULCHA10" autocapitalize="characters" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="field">
                    <label for="promoCodeType">Chegirma turi</label>
                    <select id="promoCodeType" name="type">
                        <option value="percent" @selected(old('type') !== 'fixed')>Foiz (%)</option>
                        <option value="fixed" @selected(old('type') === 'fixed')>Summa (so‘m)</option>
                    </select>
                </div>
                <div class="field">
                    <label for="promoCodeValue">Chegirma miqdori</label>
                    <input id="promoCodeValue" name="value" type="number" min="1" value="{{ old('value') }}" required placeholder="10">
                </div>
                <div class="field">
                    <label for="promoCodeMin">Minimal buyurtma (so‘m, ixtiyoriy)</label>
                    <input id="promoCodeMin" name="min_order" type="number" min="0" value="{{ old('min_order') }}" placeholder="0">
                </div>
                <div class="field">
                    <label for="promoCodeLimit">Necha marta ishlatish mumkin (ixtiyoriy)</label>
                    <input id="promoCodeLimit" name="usage_limit" type="number" min="1" value="{{ old('usage_limit') }}" placeholder="Cheklanmagan">
                </div>
                <div class="field">
                    <label for="promoCodeExpiry">Amal qilish muddati (ixtiyoriy)</label>
                    <input id="promoCodeExpiry" name="expires_on" type="date" min="{{ today()->toDateString() }}" value="{{ old('expires_on') }}">
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:8px;margin-top:16px;font-size:14px;cursor:pointer">
                <input type="checkbox" name="once_per_user" value="1" @checked(old('code') === null || old('once_per_user'))> Har bir mijoz faqat bir marta ishlata oladi
            </label>
            <div class="form-actions">
                <button class="primary-btn" type="submit"><i data-lucide="plus"></i> Promokod yaratish</button>
            </div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div><h3>Promokodlar</h3><p>{{ $promoCodes->count() }} ta promokod</p></div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Kod</th><th>Chegirma</th><th>Shartlar</th><th>Ishlatilgan</th><th>Holati</th><th>Amallar</th></tr>
                </thead>
                <tbody>
                    @forelse($promoCodes as $promo)
                        <tr>
                            <td><strong>{{ $promo->code }}</strong></td>
                            <td style="white-space:nowrap">{{ $promo->type === 'percent' ? $promo->value.'%' : $rewardMoney($promo->value).' so‘m' }}</td>
                            <td style="font-size:12px;color:var(--muted)">
                                {{ $promo->min_order > 0 ? $rewardMoney($promo->min_order).' so‘mdan' : 'Istalgan summa' }}<br>
                                {{ $promo->expires_on ? $promo->expires_on->format('d.m.Y').' gacha' : 'Muddatsiz' }}{{ $promo->once_per_user ? ' · bir martalik' : '' }}
                            </td>
                            <td>{{ $promo->usages_count }}{{ $promo->usage_limit ? ' / '.$promo->usage_limit : '' }}</td>
                            <td>
                                @if($promo->isExpired())
                                    <span class="status cancelled">Muddati tugagan</span>
                                @elseif($promo->is_active)
                                    <span class="status completed">Faol</span>
                                @else
                                    <span class="status cancelled">O‘chiq</span>
                                @endif
                            </td>
                            <td>
                                <div class="cust-actions">
                                    <form action="{{ route('admin.promo-codes.toggle', $promo) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="ord-detail-btn">{{ $promo->is_active ? 'To‘xtatish' : 'Yoqish' }}</button>
                                    </form>
                                    <form action="{{ route('admin.promo-codes.destroy', $promo) }}" method="POST" onsubmit="return confirm('Promokod o‘chirilsinmi?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="danger-btn"><i data-lucide="trash-2" style="width:15px;height:15px"></i> O‘chirish</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Hozircha promokod yo‘q</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div><h3>Sodiqlik bonusi</h3><p>1 bonus = 1 so‘m. Bonus buyurtma yakunlangach mijoz hisobiga tushadi.</p></div>
        </div>
        <div class="stats" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
            <div class="stat">
                <div class="stat-top"><span class="stat-label">Berilgan bonus</span><div class="stat-icon"><i data-lucide="gift"></i></div></div>
                <div class="stat-number">{{ $rewardMoney($loyaltyIssued) }} <small>so‘m</small></div>
            </div>
            <div class="stat">
                <div class="stat-top"><span class="stat-label">Ishlatilgan bonus</span><div class="stat-icon"><i data-lucide="coins"></i></div></div>
                <div class="stat-number">{{ $rewardMoney($loyaltySpent) }} <small>so‘m</small></div>
            </div>
        </div>
        <form action="{{ route('admin.loyalty.save') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="loyaltyEarn">Har bir buyurtmadan bonus (%)</label>
                    <input id="loyaltyEarn" name="earn_percent" type="number" min="0" max="50" value="{{ $loyalty['earn_percent'] }}" required>
                </div>
                <div class="field">
                    <label for="loyaltySpend">Buyurtmaning qancha qismini bonus bilan to‘lash mumkin (%)</label>
                    <input id="loyaltySpend" name="max_spend_percent" type="number" min="0" max="100" value="{{ $loyalty['max_spend_percent'] }}" required>
                </div>
            </div>
            <p style="margin-top:12px;font-size:12px;color:var(--muted)">Bonusni o‘chirish uchun 0 kiriting. Yangi foiz keyingi buyurtmalarga qo‘llanadi.</p>
            <div class="form-actions">
                <button class="primary-btn" type="submit"><i data-lucide="save"></i> Saqlash</button>
            </div>
        </form>
    </div>
</section>
