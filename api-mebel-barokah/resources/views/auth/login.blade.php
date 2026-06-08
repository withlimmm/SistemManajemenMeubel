@extends('layouts.auth')

@section('title', 'Login')

@push('styles')
<style>
    .login-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-2xl);
        padding: 2.5rem 2rem;
        position: relative;
        overflow: hidden;
        animation: cardSlideUp .4s cubic-bezier(.16,1,.3,1) both;
    }
    .login-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--green-800), var(--amber-400), var(--green-600));
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }

    @keyframes cardSlideUp {
        from { opacity:0; transform: translateY(24px); }
        to   { opacity:1; transform: translateY(0); }
    }

    /* Logo */
    .logo-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin-bottom: 2rem;
        gap: .6rem;
    }
    .logo-icon {
        width: 64px;
        height: 64px;
        background: var(--green-900);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 24px rgba(26,58,42,.35);
        animation: logoPop .5s .1s cubic-bezier(.16,1,.3,1) both;
        margin-bottom: .25rem;
    }
    @keyframes logoPop {
        from { opacity:0; transform: scale(.7); }
        to   { opacity:1; transform: scale(1); }
    }
    .logo-title {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--gray-900);
        letter-spacing: -.02em;
        line-height: 1.3;
        text-align: center;
    }
    .logo-subtitle {
        font-size: .825rem;
        color: var(--gray-500);
        font-weight: 400;
        text-align: center;
        line-height: 1.5;
        margin-top: .1rem;
    }

    /* Alert */
    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        border-radius: var(--radius-sm);
        padding: .75rem 1rem;
        font-size: .85rem;
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: 1.25rem;
        animation: shake .4s ease;
    }
    @keyframes shake {
        0%,100%{transform:translateX(0)}
        20%{transform:translateX(-6px)}
        40%{transform:translateX(6px)}
        60%{transform:translateX(-4px)}
        80%{transform:translateX(4px)}
    }
    .alert-success {
        background: var(--green-100);
        border: 1px solid #bbf7d0;
        color: var(--green-800);
        border-radius: var(--radius-sm);
        padding: .75rem 1rem;
        font-size: .85rem;
        margin-bottom: 1.25rem;
    }

    /* Form */
    .form-group {
        margin-bottom: 1.25rem;
    }
    .form-label {
        display: block;
        font-size: .825rem;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: .5rem;
        letter-spacing: .01em;
    }
    .input-wrap {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        pointer-events: none;
        display: flex;
        align-items: center;
    }
    .form-control {
        width: 100%;
        padding: .75rem 1rem .75rem 2.75rem;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-sm);
        font-size: .9rem;
        font-family: 'Inter', sans-serif;
        color: var(--gray-800);
        background: var(--white);
        transition: border-color .2s, box-shadow .2s;
        outline: none;
        line-height: 1.5;
    }
    .form-control::placeholder {
        color: var(--gray-400);
        font-size: .875rem;
    }
    .form-control:focus {
        border-color: var(--green-700);
        box-shadow: 0 0 0 3px rgba(35,92,64,.12);
    }
    .form-control.is-invalid {
        border-color: var(--red-500);
    }
    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,.12);
    }
    .invalid-feedback {
        font-size: .8rem;
        color: var(--red-500);
        margin-top: .35rem;
    }

    /* Password toggle */
    .toggle-password {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gray-400);
        display: flex;
        padding: 2px;
        transition: color .2s;
    }
    .toggle-password:hover { color: var(--gray-600); }

    /* Remember & Forgot */
    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .checkbox-wrap {
        display: flex;
        align-items: center;
        gap: .45rem;
        cursor: pointer;
    }
    .checkbox-wrap input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--green-700);
        cursor: pointer;
    }
    .checkbox-label {
        font-size: .825rem;
        color: var(--gray-600);
    }
    .forgot-link {
        font-size: .825rem;
        color: var(--green-700);
        text-decoration: none;
        font-weight: 500;
        transition: color .2s;
    }
    .forgot-link:hover { color: var(--green-900); }

    /* Btn */
    .btn-login {
        width: 100%;
        padding: .85rem 1.5rem;
        background: var(--green-800);
        color: var(--white);
        border: none;
        border-radius: var(--radius-sm);
        font-size: .95rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: background .2s, transform .15s, box-shadow .2s;
        letter-spacing: .03em;
        box-shadow: 0 4px 14px rgba(26,58,42,.3);
        line-height: 1.5;
        text-align: center;
    }
    .btn-login:hover {
        background: var(--green-900);
        box-shadow: 0 6px 20px rgba(26,58,42,.4);
        transform: translateY(-1px);
    }
    .btn-login:active { transform: translateY(0); }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin: 1.5rem 0;
    }
    .divider::before, .divider::after {
        content: ''; flex: 1;
        height: 1px;
        background: var(--gray-200);
    }
    .divider-text {
        font-size: .75rem;
        color: var(--gray-400);
        white-space: nowrap;
    }

    /* Support */
    .support-text {
        text-align: center;
        font-size: .8rem;
        color: var(--gray-400);
    }
    .support-link {
        color: var(--green-700);
        font-weight: 500;
        text-decoration: none;
        transition: color .2s;
    }
    .support-link:hover { color: var(--green-900); }
</style>
@endpush

@section('main')
<div class="login-card">

    {{-- Logo & Judul --}}
    <div class="logo-wrap">
        <div class="logo-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <div class="logo-title">UD. Barokah Admin</div>
        <div class="logo-subtitle">Sign in to manage inventory and orders</div>
    </div>

    {{-- Alert error --}}
    @if ($errors->any())
    <div class="alert-error" role="alert">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ $errors->first() }}
    </div>
    @endif

    {{-- Alert success (setelah logout) --}}
    @if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login.post') }}" id="loginForm" novalidate>
        @csrf

        {{-- Username --}}
        <div class="form-group">
            <label class="form-label" for="username">Username atau Email</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <input
                    id="username"
                    type="text"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    placeholder="Masukkan username atau email"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autofocus
                    required
                >
            </div>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-wrap">
                <span class="input-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="toggle-password" id="togglePwd" aria-label="Tampilkan password">
                    <svg id="eyeIcon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                </button>
            </div>
        </div>

        {{-- Remember & Forgot --}}
        <div class="form-footer">
            <label class="checkbox-wrap">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <span class="checkbox-label">Remember me</span>
            </label>
            <a href="#" class="forgot-link">Forgot password?</a>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-login" id="btnLogin">
            Sign In
        </button>
    </form>

    {{-- Divider --}}
    <div class="divider">
        <span class="divider-text">System access issue?</span>
    </div>

    <p class="support-text">
        <a href="mailto:admin@udbarokah.com" class="support-link">Contact IT Support</a>
    </p>
</div>
@endsection

@push('scripts')
<script>
    // Toggle password visibility
    const togglePwd = document.getElementById('togglePwd');
    const pwdInput  = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');

    togglePwd.addEventListener('click', () => {
        const isHidden = pwdInput.type === 'password';
        pwdInput.type  = isHidden ? 'text' : 'password';
        eyeIcon.innerHTML = isHidden
            ? `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`
            : `<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
    });

    // Button loading state
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnLogin');
        btn.disabled    = true;
        btn.textContent = 'Signing In...';
        btn.style.opacity = '.8';
    });
</script>
@endpush
