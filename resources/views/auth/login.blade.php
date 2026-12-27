<x-guest-layout>
    @php
        $isCheckoutFlow = (bool) old('checkout', request()->boolean('checkout'));
        $returnToPath = old('return_to', request()->query('return_to', '/mahsulotlar'));
    @endphp
    @include('partials.auth-tabs', ['active' => 'login'])
    @if($isCheckoutFlow)
        <div style="margin-bottom:16px;padding:11px 14px;border-radius:8px;background:#FEF6E4;border:1px solid #F2D184;color:#5B3508;font-size:13px;font-weight:600;line-height:1.45">
            Buyurtmani rasmiylashtirish uchun hisobingizga kiring yoki ro‘yxatdan o‘ting — savatchangiz saqlanib qoladi.
        </div>
    @endif
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" autocomplete="on">
        @csrf
        @if($isCheckoutFlow)
            <input type="hidden" name="checkout" value="1">
            <input type="hidden" name="return_to" value="{{ $returnToPath }}">
        @endif

        <!-- Email or Phone -->
        <div>
            <x-input-label for="email" value="Telefon raqam yoki Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="text" name="email" :value="old('email', '+998 ')" required :autofocus="! session('status')" autocomplete="username" autocapitalize="off" spellcheck="false" placeholder="+998 90 123 45 67 yoki email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Parol" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required :autofocus="(bool) session('status')" autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Show Password -->
        <div class="block mt-3">
            <label for="show_password_login" class="inline-flex items-center cursor-pointer select-none">
                <input id="show_password_login" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Parolni ko‘rsatish</span>
            </label>
        </div>

        <label for="remember" class="mt-4 inline-flex items-center cursor-pointer select-none">
            <input id="remember" type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('remember', true))>
            <span class="ms-2 text-sm text-gray-600">Meni eslab qol</span>
        </label>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    Parolni unutdingizmi?
                </a>
            @endif

            <x-primary-button class="ms-3">
                Kirish
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="mt-5 pt-4 border-t border-gray-200 text-center text-sm text-gray-600">
                Hisobingiz yo'qmi?
                <a class="underline font-medium text-indigo-600 hover:text-indigo-800 ms-1" href="{{ $isCheckoutFlow ? route('register', ['checkout' => 1, 'return_to' => $returnToPath]) : route('register') }}">
                    Ro‘yxatdan o‘tish
                </a>
            </div>
        @endif
    </form>
    <script>
        (function () {
            const inp = document.getElementById('email');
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
            let typed = false;
            if (!inp.value || inp.value.trim() === '+998') inp.value = '+998 ';
            moveCaretAfterPrefix(true);
            inp.addEventListener('keydown', () => { typed = true; });
            inp.addEventListener('paste', () => { typed = true; });
            inp.addEventListener('focus', () => {
                if (!typed && inp.value && inp.value !== '+998 ' && inp.value.trim() !== '+998') return;
                moveCaretAfterPrefix(inp.value.trim() === '+998');
            });
            inp.addEventListener('click', () => moveCaretAfterPrefix(false));
            inp.addEventListener('input', (e) => {
                const v = inp.value;
                const manual = typed || e.inputType === 'insertText' || e.inputType === 'deleteContentBackward' || e.inputType === 'deleteContentForward' || e.inputType === 'insertFromPaste';
                // Brauzer saqlangan loginni qo‘yganda qiymatni qayta yozmaymiz — aks holda eski parol o‘chib ketadi.
                if (!manual) return;
                if (!v || v.trim() === '') return;
                if (/[a-zA-Z@]/.test(v)) {
                    if (v.startsWith('+998 ')) inp.value = v.slice(5);
                    else if (v.startsWith('+998')) inp.value = v.slice(4);
                    return;
                }
                if (v === '+998' || v === '+99' || v === '+9' || v === '+') {
                    return;
                }
                if (v.startsWith('+998') || /^\d+$/.test(v.trim())) {
                    const next = fmt(v);
                    if (next !== v) inp.value = next;
                }
            });
        })();
        (function () {
            const cb = document.getElementById('show_password_login');
            const pwd = document.getElementById('password');
            if (!cb || !pwd) return;
            cb.addEventListener('change', () => {
                pwd.type = cb.checked ? 'text' : 'password';
            });
        })();
    </script>
</x-guest-layout>
