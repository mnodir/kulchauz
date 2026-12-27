<x-guest-layout>
    <style>
        .reset-title{margin:0 0 8px;font-size:20px;font-weight:700;color:#2E1B12}
        .reset-text{margin:0 0 14px;font-size:13px;line-height:1.5;color:#5C4638}
        .guest-card .reset-bot{display:block;margin-bottom:16px;padding:11px 14px;border-radius:8px;background:#2AABEE;color:#fff!important;text-align:center;text-decoration:none;font-size:14px;font-weight:700}
        .reset-note{margin-top:16px;padding:11px 14px;border-radius:8px;background:#FEF6E4;border:1px solid #F2D184;color:#5B3508;font-size:13px;line-height:1.5}
        .reset-email{margin-top:16px;padding-top:14px;border-top:1px solid #E7DCCB}
        .reset-email summary{cursor:pointer;font-size:13px;font-weight:600;color:#5C4638}
    </style>

    <h1 class="reset-title">Parolni tiklash</h1>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if($resetBotUrl)
        <p class="reset-text">1. Telegram botni oching va telefon raqamingizni ulashing. 2. Bot yuborgan kodni va yangi parolni shu yerga kiriting.</p>
        <a class="reset-bot" href="{{ $resetBotUrl }}" target="_blank" rel="noopener">Telegram botdan kod olish</a>

        <form method="POST" action="{{ route('password.phone') }}">
            @csrf
            <div>
                <x-input-label for="phone" value="Telefon raqam" />
                <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone', '+998 ')" required autocomplete="tel" placeholder="+998 90 123 45 67" />
                <x-input-error :messages="$errors->phoneReset->get('phone')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="code" value="Telegramdan kelgan kod" />
                <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" :value="old('code')" required autocomplete="one-time-code" placeholder="123456" />
                <x-input-error :messages="$errors->phoneReset->get('code')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="password" value="Yangi parol" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->phoneReset->get('password')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="password_confirmation" value="Yangi parolni takrorlang" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-primary-button>Parolni yangilash</x-primary-button>
            </div>
        </form>
    @endif

    <div class="reset-note">
        {{ $resetBotUrl ? 'Telegram ishlamasa,' : 'Parolingizni unutgan bo‘lsangiz,' }}
        <a href="tel:{{ preg_replace('/[^\d+]/', '', $supportPhone) }}" style="font-weight:700;text-decoration:underline">{{ $supportPhone }}</a>
        raqamiga qo‘ng‘iroq qiling. Admin sizga yangi parol beradi.
    </div>

    <details class="reset-email" @if($errors->has('email')) open @endif>
        <summary>Email orqali tiklash</summary>
        <form method="POST" action="{{ route('password.email') }}" class="mt-4">
            @csrf
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-primary-button>Havola yuborish</x-primary-button>
            </div>
        </form>
    </details>

    <div style="margin-top:18px;text-align:center;font-size:14px">
        <a class="underline" href="{{ route('login') }}">Kirish sahifasiga qaytish</a>
    </div>
</x-guest-layout>
