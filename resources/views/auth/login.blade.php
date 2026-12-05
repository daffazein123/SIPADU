<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIPADU</title>

    <link rel="icon" type="image/png" href="{{ asset('images/S.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/S.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy-950: #081626;
            --navy-deep: #0B1E33;
            --navy: #0F2942;
            --navy-hover: #1B436B;
            --navy-soft: #EEF3F9;
            --navy-border: #D5E0EC;
            --accent-soft: #38BDF8;
            --text: #0F172A;
            --text-secondary: #334155;
            --muted: #64748B;
            --line: #CBD5E1;
            --border: #E2E8F0;
            --field: #F8FAFC;
            --canvas: #F4F6FA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(15, 41, 66, 0.06), transparent 42%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.06), transparent 40%),
                var(--canvas);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .login-shell {
            width: 100%;
            max-width: 1020px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 56px -22px rgba(11, 30, 51, 0.22), 0 4px 16px -4px rgba(11, 30, 51, 0.06);
        }

        /* ===== Panel Kiri 50% (Identitas SIPADU & Instansi) ===== */
        .brand-panel {
            position: relative;
            background: linear-gradient(160deg, var(--navy-deep) 0%, var(--navy) 58%, #163A5F 100%);
            color: #FFFFFF;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            min-height: 590px;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: radial-gradient(circle at 80% 20%, black 15%, transparent 75%);
            pointer-events: none;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.16) 0%, rgba(56, 189, 248, 0) 70%);
            top: -110px;
            right: -110px;
            pointer-events: none;
        }

        .brand-header {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            border-radius: 0px;
            background: transparent;
            padding: 0px;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.02em;
            line-height: 1.15;
        }

        .brand-subtitle {
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(226, 232, 240, 0.85);
            margin-top: 3px;
            line-height: 1.35;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            margin: 30px 0 24px;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #E0F2FE;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .brand-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent-soft);
        }

        .brand-content h1 {
            font-size: 26px;
            line-height: 1.28;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 12px;
        }

        .brand-content p {
            font-size: 14px;
            line-height: 1.65;
            color: #CBD5E1;
            max-width: 390px;
        }

        .brand-features {
            position: relative;
            z-index: 2;
            display: grid;
            gap: 11px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            color: #E2E8F0;
        }

        .brand-feature-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.25);
            color: var(--accent-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ===== Panel Kanan 50% (Form Login) ===== */
        .form-panel {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #FFFFFF;
        }

        .form-eyebrow {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--navy);
            background: var(--navy-soft);
            border: 1px solid var(--navy-border);
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 14px;
        }

        .form-panel h2 {
            font-size: 25px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .form-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.55;
            margin-bottom: 26px;
        }

        .field {
            position: relative;
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .input-control {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            background: var(--field);
            font: inherit;
            font-size: 14px;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .input-control::placeholder {
            color: #94A3B8;
        }

        .input-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(15, 41, 66, 0.12);
            background: #FFFFFF;
        }

        .input-control.is-invalid {
            border-color: #DC2626;
            background: #FEF2F2;
        }

        .field-error {
            margin-top: 6px;
            font-size: 12.5px;
            font-weight: 500;
            color: #B91C1C;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .input-control {
            padding-right: 104px;
        }

        .toggle-btn {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            height: 34px;
            padding: 0 10px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--muted);
            font: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .toggle-btn:hover {
            color: var(--navy);
            background: var(--navy-soft);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--text-secondary);
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--navy);
            border-radius: 4px;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background: var(--navy);
            color: #FFFFFF;
            font: inherit;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 6px 16px -6px rgba(15, 41, 66, 0.45);
            transition: background-color 0.18s ease, transform 0.1s ease, box-shadow 0.18s ease;
        }

        .submit-btn:hover {
            background: var(--navy-hover);
            box-shadow: 0 10px 20px -8px rgba(15, 41, 66, 0.55);
        }

        .submit-btn:active {
            transform: scale(0.99);
        }

        .submit-btn:focus-visible {
            outline: 3px solid rgba(15, 41, 66, 0.35);
            outline-offset: 2px;
        }

        .submit-btn:disabled {
            opacity: 0.75;
            cursor: wait;
        }

        .error-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #991B1B;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.45;
        }

        .error-message svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .form-footer {
            text-align: center;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #F1F5F9;
            color: var(--muted);
            font-size: 12.5px;
        }

        /* ===== Responsif Tablet & Mobile ===== */
        @media (max-width: 880px) {
            body {
                padding: 16px;
            }

            .login-shell {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .brand-panel {
                min-height: auto;
                padding: 28px 26px;
            }

            .brand-content {
                margin: 22px 0 18px;
            }

            .brand-content h1 {
                font-size: 21px;
            }

            .form-panel {
                padding: 32px 26px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 0;
                background: #FFFFFF;
                align-items: stretch;
            }

            .login-shell {
                border: none;
                border-radius: 0;
                box-shadow: none;
                min-height: 100vh;
                grid-template-rows: auto 1fr;
            }

            .brand-panel {
                padding: 24px 20px;
            }

            .brand-content {
                margin: 18px 0 0;
            }

            .brand-features {
                display: none;
            }

            .form-panel {
                padding: 28px 20px 24px;
                justify-content: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <aside class="brand-panel">
            <div>
                <div class="brand-header">
                    <div class="brand-logo">
                        <img src="{{ asset('images/S.png') }}" alt="Logo SIPADU">
                    </div>
                    <div>
                        <div class="brand-title">SIPADU</div>
                        <div class="brand-subtitle">Dinas Kependudukan dan Pencatatan Sipil Kabupaten Subang</div>
                    </div>
                </div>

                <div class="brand-content">
                    <div class="brand">
                    </div>
                    <h1>Sistem Pengarsipan Dokumen Perencanaan</h1>
                    <p>
                        Kelola, simpan, telusuri, dan pantau arsip dokumen perencanaan secara terpusat, rapi, dan akuntabel.
                    </p>
                </div>
            </div>
        </aside>

        <main class="form-panel">
            <h2>Masuk ke SIPADU</h2>
            <p class="form-subtitle">
                Silakan masuk menggunakan akun pegawai untuk mengakses sistem arsip dokumen Bagian Perencanaan.
            </p>

            @if ($errors->any())
                <div class="error-message" role="alert">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" id="sipadu-login-form">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input-control @error('email') is-invalid @enderror"
                        placeholder="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        autofocus
                        required
                    >
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="input-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-btn" id="toggle-password" aria-label="Tampilkan kata sandi">
                            Tampilkan
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember-label" for="remember">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="submit-btn" id="login-submit-btn">
                    <span id="login-submit-text">Masuk</span>
                </button>
            </form>

            <div class="form-footer">
                &copy; {{ date('Y') }} SIPADU &middot; Bagian Perencanaan Disdukcapil Kabupaten Subang
            </div>
        </main>
    </div>

    <script>
        (function () {
            var passwordInput = document.getElementById('password');
            var toggleButton = document.getElementById('toggle-password');
            var loginForm = document.getElementById('sipadu-login-form');
            var submitBtn = document.getElementById('login-submit-btn');
            var submitText = document.getElementById('login-submit-text');

            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function () {
                    var isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleButton.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
                    toggleButton.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            if (loginForm && submitBtn && submitText) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitText.textContent = 'Memproses...';
                });
            }
        })();
    </script>
</body>
</html>
