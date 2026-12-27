@php
    $authParams = $isCheckoutFlow ? ['checkout' => 1, 'return_to' => $returnToPath] : [];
@endphp
<style>
    .auth-tabs{display:grid;grid-template-columns:1fr 1fr;gap:4px;margin-bottom:20px;padding:4px;border-radius:8px;background:#F3EBDD}
    .guest-card .auth-tabs a{display:block;padding:10px 8px;border-radius:6px;text-align:center;text-decoration:none;font-size:13px;font-weight:700;color:#5C4638!important}
    .guest-card .auth-tabs a.active{background:#4D2117;color:#FFF9F0!important}
</style>
<nav class="auth-tabs" aria-label="Kirish yoki ro‘yxatdan o‘tish">
    <a href="{{ route('login', $authParams) }}" class="{{ $active === 'login' ? 'active' : '' }}" @if($active === 'login') aria-current="page" @endif>Kirish</a>
    <a href="{{ route('register', $authParams) }}" class="{{ $active === 'register' ? 'active' : '' }}" @if($active === 'register') aria-current="page" @endif>Ro‘yxatdan o‘tish</a>
</nav>
