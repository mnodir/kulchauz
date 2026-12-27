<x-guest-layout>
    @php
        $isCheckoutFlow = (bool) old('checkout', request()->boolean('checkout'));
        $returnToPath = old('return_to', request()->query('return_to', '/mahsulotlar'));
    @endphp
    @include('partials.auth-tabs', ['active' => 'register'])
    @if($isCheckoutFlow)
        <div style="margin-bottom:16px;padding:11px 14px;border-radius:8px;background:#FEF6E4;border:1px solid #F2D184;color:#5B3508;font-size:13px;font-weight:600;line-height:1.45">
            Buyurtmani rasmiylashtirish uchun ro‘yxatdan o‘ting yoki hisobingizga kiring — savatchangiz saqlanib qoladi.
        </div>
    @endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        @if($isCheckoutFlow)
            <input type="hidden" name="checkout" value="1">
            <input type="hidden" name="return_to" value="{{ $returnToPath }}">
        @endif

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Ism va familiya" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" value="Telefon raqam" />
            <x-text-input
                id="phone"
                class="block mt-1 w-full"
                type="tel"
                name="phone"
                placeholder="+998 90 123 45 67"
                :value="old('phone', '+998 ')"
                required
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email (ixtiyoriy)" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                placeholder="Ixtiyoriy (bo‘sh qoldirishingiz mumkin)"
                :value="old('email')"
                autocomplete="email"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Parol (kamida 8 ta belgi)" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Parolni tasdiqlang" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Show Password -->
        <div class="block mt-3">
            <label for="show_password_register" class="inline-flex items-center cursor-pointer select-none">
                <input id="show_password_register" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Parolni ko‘rsatish</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md"
                href="{{ $isCheckoutFlow ? route('login', ['checkout' => 1, 'return_to' => $returnToPath]) : route('login') }}"
            >
                Akkauntingiz bormi? Kirish
            </a>

            <x-primary-button class="ms-4">
                Ro‘yxatdan o‘tish
            </x-primary-button>
        </div>
    </form>
    <script>
        (function () {
            const inp = document.getElementById('phone');
            if (!inp) return;
            function fmt(val) {
                let d = String(val || '').replace(/\D/g, '');
                if (d.startsWith('998')) d = d.slice(3);
                d = d.slice(0, 9);
                let out = '+998';
                if (d.length > 0) out += ' ' + d.slice(0, 2);
                if (d.length > 2) out += ' ' + d.slice(2, 5);
                if (d.length > 5) out += ' ' + d.slice(5, 7);
                if (d.length > 7) out += ' ' + d.slice(7, 9);
                return d.length ? out : '+998 ';
            }
            let typed = false;
            if (!inp.value || inp.value.trim() === '+998') inp.value = fmt(inp.value);
            function moveCaretAfterPrefix(toEnd) {
                setTimeout(() => {
                    if (document.activeElement !== inp) return;
                    const v = inp.value || '';
                    if (v === '+998' || v === '+998 ') {
                        if (v !== '+998 ') inp.value = '+998 ';
                        inp.setSelectionRange(5, 5);
                    } else if (toEnd) {
                        const len = v.length;
                        inp.setSelectionRange(len, len);
                    } else if (v.startsWith('+998 ') && inp.selectionStart === inp.selectionEnd && inp.selectionStart < 5) {
                        inp.setSelectionRange(5, 5);
                    }
                }, 0);
            }
            inp.addEventListener('focus', () => {
                if (!typed && inp.value && inp.value !== '+998 ' && inp.value.trim() !== '+998') return;
                if (!inp.value.startsWith('+998')) inp.value = '+998 ';
                moveCaretAfterPrefix(inp.value.trim() === '+998');
            });
            inp.addEventListener('click', () => moveCaretAfterPrefix(false));
            inp.addEventListener('keydown', (e) => {
                typed = true;
                if (e.key === 'Backspace' && inp.value.startsWith('+998 ') && inp.selectionStart <= 5 && inp.selectionEnd <= 5) {
                    e.preventDefault();
                }
            });
            inp.addEventListener('paste', () => { typed = true; });
            inp.addEventListener('input', (e) => {
                const manual = typed || e.inputType === 'insertText' || e.inputType === 'deleteContentBackward' || e.inputType === 'deleteContentForward' || e.inputType === 'insertFromPaste';
                if (!manual) return;
                const next = fmt(inp.value);
                if (next !== inp.value) inp.value = next;
            });
        })();
        (function () {
            const cb = document.getElementById('show_password_register');
            if (!cb) return;
            cb.addEventListener('change', () => {
                const t = cb.checked ? 'text' : 'password';
                const p1 = document.getElementById('password');
                const p2 = document.getElementById('password_confirmation');
                if (p1) p1.type = t;
                if (p2) p2.type = t;
            });
        })();
    </script>
</x-guest-layout>
