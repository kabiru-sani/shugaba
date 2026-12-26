<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#030163">
    <title>Executive Sign In — Office of CP Usman Musa Shugaba</title>

    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    <div class="adm-login-shell">
        {{-- Left Sovereign Executive Showcase --}}
        <div class="adm-login-brand">
            <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:12px;position:relative;z-index:2;">
                <x-shugaba-crest :size="48" />
                <span>
                    <span class="adm-sidebar-brand-name" style="display:block;">Usman Musa Shugaba</span>
                    <span class="adm-sidebar-brand-sub" style="display:block;">Executive CMS Portal</span>
                </span>
            </a>

            <div class="adm-login-showcase">
                <div class="adm-login-arch">
                    <img src="{{ asset('assets/images/shugaba/photos/hero-cp-uniform-hd.jpg') }}" alt="CP Usman Musa Shugaba">
                </div>
                <h1 class="adm-login-headline">
                    Sovereign Content &amp; <span>Communications</span> Studio
                </h1>
                <p class="adm-login-sub">
                    Manage official biographies, community initiatives, press dispatches, awards &amp; honours, visual archives, and citizen correspondence from one unified executive workspace.
                </p>
            </div>

            <div class="adm-login-security-pill">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Authorized Personnel Only &bull; Encrypted Session</span>
            </div>
        </div>

        {{-- Right Clean Editorial Sign-In Form --}}
        <div class="adm-login-panel">
            <div class="adm-login-box">
                <span class="adm-eyebrow">Office Command Center</span>
                <h2 class="font-display" style="font-size:2.4rem;font-weight:700;color:var(--brand-ink);margin:0 0 8px;">Executive Sign In</h2>
                <p style="color:var(--ink-muted);font-size:0.92rem;margin:0 0 28px;">
                    Enter your official credentials to access the Shugaba CMS dashboard.
                </p>

                @if ($errors->any())
                    <div style="padding:14px 16px;border-radius:12px;background:var(--danger-bg);border:1px solid rgba(220,38,38,0.2);color:var(--danger);font-size:0.85rem;margin-bottom:20px;">
                        <strong style="display:block;margin-bottom:4px;">Authentication Failed</strong>
                        <ul style="margin:0;padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @session('status')
                    <div style="padding:14px 16px;border-radius:12px;background:var(--success-bg);border:1px solid rgba(5,150,105,0.22);color:var(--success);font-size:0.86rem;margin-bottom:20px;">
                        {{ $value }}
                    </div>
                @endsession

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="adm-field">
                        <label for="email" class="adm-label">Official Email Address</label>
                        <input
                            id="email"
                            class="adm-input"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@cpums.com"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>

                    <div class="adm-field">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:7px;">
                            <label for="password" class="adm-label" style="margin:0;">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" style="font-size:0.78rem;font-weight:600;color:var(--brand);">Forgot password?</a>
                            @endif
                        </div>
                        <div style="position:relative;">
                            <input
                                id="password"
                                class="adm-input"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                                style="padding-right:46px;"
                            >
                            <button
                                type="button"
                                id="toggle-pwd"
                                aria-label="Show password"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:var(--ink-muted);display:flex;align-items:center;"
                            >
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;margin:18px 0 26px;">
                        <label for="remember_me" style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;color:var(--ink-2);cursor:pointer;">
                            <input id="remember_me" type="checkbox" name="remember" style="width:16px;height:16px;accent-color:var(--brand);">
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;padding:14px 20px;font-size:0.92rem;">
                        Access Command Center
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                    </button>
                </form>

                <div style="margin-top:28px;padding-top:22px;border-top:1px solid var(--brand-border);display:flex;align-items:center;justify-content:space-between;font-size:0.82rem;color:var(--ink-muted);">
                    <a href="{{ route('home') }}" style="font-weight:600;color:var(--brand);">&larr; Return to Public Portal</a>
                    <span>&copy; {{ date('Y') }} CP Shugaba</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-pwd')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
