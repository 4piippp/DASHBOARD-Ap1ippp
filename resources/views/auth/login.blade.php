<!DOCTYPE html>
<html lang="id" data-theme="aurora">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke Ap1ippp Commerce OS untuk memantau penjualan, sales person, omset, growth, dan manajemen.">
    <title>Masuk — Ap1ippp Commerce</title>
    <script>
        (function () {
            var saved = localStorage.getItem('ap1ippp_theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wdth,wght@100,400;100,500;100,600;100,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="bg-orbs" aria-hidden="true">
        <div class="bg-orb bg-orb--1"></div>
        <div class="bg-orb bg-orb--2"></div>
        <div class="bg-orb bg-orb--3"></div>
    </div>

    <div class="morph-loader" id="morph-loader" role="status" aria-live="polite" aria-label="Memuat halaman login">
        <div class="morph-stage">
            <div class="morph-ring"></div>
            <div class="morph-shape"></div>
            <x-brand-logo :size="34" class="morph-logo" />
        </div>
        <div class="morph-loader__text">Dashboard by Ap1ippp</div>
        <div class="morph-loader__sub">Retail Bahan Bangunan</div>
    </div>

    <div class="login-shell">
        <section class="login-showcase" aria-label="Identitas sistem Ap1ippp Commerce">
            <div class="login-showcase__top">
                <div class="brand-lockup" style="color: #ffffff;">
                    <x-brand-logo :size="48" />
                    <span>
                        <span class="brand-lockup__name">Dashboard by Ap1ippp</span>
                        <span class="brand-lockup__sub" style="color: rgba(255,255,255,0.8);">Retail Bahan Bangunan</span>
                    </span>
                </div>
                <span class="status-tag" style="background: rgba(255,255,255,0.2); color: #ffffff;">Sistem aktif · v2.6</span>
            </div>

            <div class="login-showcase__center anim-in">
                <x-brand-logo :size="72" />
                <h1 class="login-showcase__title">Kontrol penuh atas penjualan, tim sales, omset, dan pencapaian budget.</h1>
                <p class="login-showcase__lead">
                    Dashboard komersial glassmorphism dengan pemantauan pencapaian budget TY, grafik performa sales code, growth MTD, dan manajemen target terpadu.
                </p>

                <div class="login-telemetry">
                    <div class="login-telemetry__cell">
                        <span class="login-telemetry__val fig">7 Kategori</span>
                        <span class="login-telemetry__lbl">Flooring, Plumbing, Sanitary &amp; Appliances</span>
                    </div>
                    <div class="login-telemetry__cell">
                        <span class="login-telemetry__val fig">200 Tim</span>
                        <span class="login-telemetry__lbl">Monitoring kuota sales</span>
                    </div>
                    <div class="login-telemetry__cell">
                        <span class="login-telemetry__val fig">5 Tema</span>
                        <span class="login-telemetry__lbl">Glassmorphism aktif</span>
                    </div>
                </div>
            </div>

            <div class="login-showcase__foot">
                <span>Arsitektur Glassmorphism Precision</span>
                <span>powered by <strong>Ap1ippp</strong></span>
            </div>
        </section>

        <main class="login-panel">
            <div class="login-box anim-in" style="--stagger: 1;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <div class="brand-lockup">
                        <x-brand-logo :size="40" />
                        <span>
                            <span class="brand-lockup__name">Ap1ippp Commerce</span>
                            <span class="brand-lockup__sub">Akses Dashboard Komersial</span>
                        </span>
                    </div>
                    <div class="theme-switcher" role="group" aria-label="Ganti tema tampilan">
                        <button type="button" class="theme-dot theme-dot--aurora" data-set-theme="aurora" title="Aurora Glass"></button>
                        <button type="button" class="theme-dot theme-dot--midnight" data-set-theme="midnight" title="Midnight Cyber"></button>
                        <button type="button" class="theme-dot theme-dot--emerald" data-set-theme="emerald" title="Emerald Prism"></button>
                        <button type="button" class="theme-dot theme-dot--sunset" data-set-theme="sunset" title="Sunset Rose"></button>
                        <button type="button" class="theme-dot theme-dot--obsidian" data-set-theme="obsidian" title="Obsidian Gold"></button>
                    </div>
                </div>

                <div>
                    <h2 style="font-size: 22px; font-weight: 700;">Masuk ke ruang kerja</h2>
                    <p class="muted text-sm" style="margin-top: 4px;">Gunakan kredensial akun eksekutif atau manajer komersial Anda.</p>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" class="login-form" id="login-form" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email" class="field__label">Alamat email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            value="{{ old('email', 'admin@ap1ippp.com') }}"
                            class="input {{ $errors->has('email') ? 'input--error' : '' }}"
                            placeholder="nama@perusahaan.com"
                        >
                        <span class="field__error">{{ $errors->first('email') }}</span>
                    </div>

                    <div class="field">
                        <label for="password" class="field__label">Kata sandi</label>
                        <div class="password-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="input {{ $errors->has('password') ? 'input--error' : '' }}"
                                placeholder="Masukkan kata sandi"
                            >
                            <button type="button" class="password-toggle" id="toggle-password">Lihat</button>
                        </div>
                        <span class="field__error">{{ $errors->first('password') }}</span>
                    </div>

                    <div class="login-form__row">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat sesi ini</span>
                        </label>
                        <button type="button" class="btn btn--ghost btn--sm" id="fill-demo">Isi akun demo</button>
                    </div>

                    <button type="submit" class="btn btn--primary" style="width: 100%; min-height: 44px;">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="demo-box">
                    <div>
                        <div class="text-xs muted">Akun demo siap pakai</div>
                        <div class="text-sm num" style="font-weight: 600;">admin@ap1ippp.com / password</div>
                    </div>
                    <span class="powered-by text-xs">powered by <strong>Ap1ippp</strong></span>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const loader = document.getElementById('morph-loader');
            window.addEventListener('load', () => {
                if (loader) setTimeout(() => loader.classList.add('is-hidden'), 320);
            });

            const loginForm = document.getElementById('login-form');
            if (loginForm && loader) {
                loginForm.addEventListener('submit', () => loader.classList.remove('is-hidden'));
            }

            const applyTheme = (theme) => {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('ap1ippp_theme', theme);
                document.querySelectorAll('[data-set-theme]').forEach((btn) => {
                    btn.classList.toggle('is-active', btn.getAttribute('data-set-theme') === theme);
                });
            };
            applyTheme(localStorage.getItem('ap1ippp_theme') || 'aurora');
            document.querySelectorAll('[data-set-theme]').forEach((btn) => {
                btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-set-theme')));
            });

            const pwd = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');
            const fillDemo = document.getElementById('fill-demo');
            const email = document.getElementById('email');

            if (toggle && pwd) {
                toggle.addEventListener('click', () => {
                    const isHidden = pwd.type === 'password';
                    pwd.type = isHidden ? 'text' : 'password';
                    toggle.textContent = isHidden ? 'Sembunyi' : 'Lihat';
                });
            }

            if (fillDemo && email && pwd) {
                fillDemo.addEventListener('click', () => {
                    email.value = 'admin@ap1ippp.com';
                    pwd.value = 'password';
                    email.focus();
                });
            }
        })();
    </script>
</body>
</html>
