<!DOCTYPE html>
<html lang="id" data-theme="aurora">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Ap1ippp Commerce — Dashboard komersial glassmorphism untuk penjualan, sales person, omset, growth, dan manajemen.">
    <title>@yield('title', 'Command Center') — Ap1ippp Commerce</title>
    <script>
        (function () {
            var saved = localStorage.getItem('ap1ippp_theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
            if (localStorage.getItem('ap1ippp_sidebar_pinned') === '1') {
                document.documentElement.classList.add('sidebar-pinned');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mona+Sans:wdth,wght@100,400;100,500;100,600;100,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- Ambient Floating Glass Orbs -->
    <div class="bg-orbs" aria-hidden="true">
        <div class="bg-orb bg-orb--1"></div>
        <div class="bg-orb bg-orb--2"></div>
        <div class="bg-orb bg-orb--3"></div>
    </div>

    <!-- Shape Morph Loading Animation with Logo -->
    <div class="morph-loader" id="morph-loader" role="status" aria-live="polite" aria-label="Memuat halaman">
        <div class="morph-stage">
            <div class="morph-ring"></div>
            <div class="morph-shape"></div>
            <x-brand-logo :size="34" class="morph-logo" />
        </div>
        <div class="morph-loader__text">Dashboard by Ap1ippp</div>
        <div class="morph-loader__sub">Retail Bahan Bangunan</div>
    </div>

    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
            <div class="sidebar__top">
                <div class="sidebar__brand">
                    <a href="{{ route('dashboard') }}" class="brand-lockup" aria-label="Beranda Dashboard by Ap1ippp">
                        <x-brand-logo :size="38" />
                        <span>
                            <span class="brand-lockup__name">Dashboard by Ap1ippp</span>
                            <span class="brand-lockup__sub">Retail Bahan Bangunan</span>
                        </span>
                    </a>
                    <button type="button" class="sidebar__collapse-btn" id="sidebar-collapse-btn" aria-label="Sematkan atau lepas sidebar" title="Sematkan / Lepas Sidebar">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                    <button type="button" class="btn btn--ghost btn--sm mobile-menu-btn" id="sidebar-close" aria-label="Tutup menu">
                        Tutup
                    </button>
                </div>

                <button type="button" class="sidebar__search" id="open-command" aria-label="Buka pencarian cepat" data-tooltip="Cari (Ctrl+K)">
                    <span class="sidebar__search-left">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-4.35-4.35" />
                        </svg>
                        <span class="sidebar__search-label">Cari modul…</span>
                    </span>
                    <span class="sidebar__kbd">Ctrl K</span>
                </button>

                <nav class="sidebar__nav">
                    <div class="nav-group">
                        <span class="nav-group__title">Utama</span>
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" data-tooltip="Command Center">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="9" rx="2" />
                                    <rect x="14" y="3" width="7" height="5" rx="2" />
                                    <rect x="14" y="12" width="7" height="9" rx="2" />
                                    <rect x="3" y="16" width="7" height="5" rx="2" />
                                </svg>
                                <span>Command Center</span>
                            </span>
                            <span class="nav-link__badge">Live</span>
                        </a>
                    </div>

                    <div class="nav-group">
                        <span class="nav-group__title">Operasional</span>
                        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'is-active' : '' }}" data-tooltip="Penjualan">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M4 7h16M4 12h16M4 17h10" />
                                </svg>
                                <span>Penjualan</span>
                            </span>
                            <span class="nav-link__badge">{{ \App\Models\Sale::count() }}</span>
                        </a>
                        <a href="{{ route('sales-people.index') }}" class="nav-link {{ request()->routeIs('sales-people.*') ? 'is-active' : '' }}" data-tooltip="Sales Person">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span>Sales Person</span>
                            </span>
                            <span class="nav-link__badge">{{ \App\Models\SalesPerson::count() }}</span>
                        </a>
                        <a href="{{ route('protection.index') }}" class="nav-link {{ request()->routeIs('protection.*') ? 'is-active' : '' }}" data-tooltip="Penjualan Protection">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z" />
                                    <path d="M9.5 12l2 2 3.5-4" />
                                </svg>
                                <span>Penjualan Protection</span>
                            </span>
                            <span class="nav-link__badge">{{ \App\Models\ProtectionSale::count() }}</span>
                        </a>
                    </div>

                    <div class="nav-group">
                        <span class="nav-group__title">Analitik</span>
                        <a href="{{ route('growth.index') }}" class="nav-link {{ request()->routeIs('growth.*') ? 'is-active' : '' }}" data-tooltip="Omset & Growth">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M3 3v18h18" />
                                    <path d="M7 15l4-4 4 3 5-7" />
                                </svg>
                                <span>Omset &amp; Growth</span>
                            </span>
                        </a>
                        <a href="{{ route('incentives.index') }}" class="nav-link {{ request()->routeIs('incentives.*') ? 'is-active' : '' }}" data-tooltip="Insentif Sales">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M14.5 9.5a2.5 2.5 0 0 0-5 0c0 2 5 1.5 5 4a2.5 2.5 0 0 1-5 0" />
                                    <path d="M12 6v12" />
                                </svg>
                                <span>Insentif Sales</span>
                            </span>
                        </a>
                    </div>

                    <div class="nav-group">
                        <span class="nav-group__title">Sistem</span>
                        <a href="{{ route('management.index') }}" class="nav-link {{ request()->routeIs('management.*') ? 'is-active' : '' }}" data-tooltip="Manajemen">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <path d="M8 9h8M8 14h5" />
                                </svg>
                                <span>Manajemen</span>
                            </span>
                        </a>
                        <a href="{{ route('sales.export') }}" class="nav-link" data-no-morph="true" data-tooltip="Ekspor CSV">
                            <span class="nav-link__left">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M12 3v12M7 10l5 5 5-5M4 19h16" />
                                </svg>
                                <span>Ekspor CSV</span>
                            </span>
                        </a>
                    </div>
                </nav>
            </div>

            <div>
                @php
                    $decTarget = \App\Models\MonthlyTarget::where('year_month', '2026-12')->value('target_revenue') ?? 1230000000;
                    $decOmset = \App\Models\Sale::whereBetween('sold_at', ['2026-12-01 00:00:00', '2026-12-31 23:59:59'])
                        ->whereIn('status', ['paid', 'processing'])
                        ->sum('total_amount');
                    $sidebarPct = $decTarget > 0 ? min(100, round(($decOmset / $decTarget) * 100, 1)) : 0;
                @endphp
                <div class="sidebar__quota">
                    <div class="sidebar__quota-row">
                        <span class="muted">Kuota Des 2026</span>
                        <span class="num" style="font-weight: 700;">{{ $sidebarPct }}%</span>
                    </div>
                    <div class="meter" aria-label="Pencapaian kuota bulan ini {{ $sidebarPct }} persen">
                        <span class="meter__fill" style="width: {{ $sidebarPct }}%"></span>
                    </div>
                    <div class="sidebar__quota-row">
                        <span class="num text-xs">Rp {{ number_format($decOmset / 1000000, 1, ',', '.') }} jt</span>
                        <span class="muted text-xs">dr {{ number_format($decTarget / 1000000, 0, ',', '.') }} jt</span>
                    </div>
                </div>

                <div class="sidebar__foot">
                    <div class="user-pill">
                        <div class="user-pill__meta">
                            <span class="user-pill__name">{{ auth()->user()->name ?? 'Executive' }}</span>
                            <span class="user-pill__role">{{ auth()->user()->email ?? '' }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn--secondary btn--sm sidebar__logout-btn" data-tooltip="Keluar" aria-label="Keluar">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                <span class="logout-label">Keluar</span>
                            </button>
                        </form>
                    </div>
                    <div class="sidebar__powered">
                        <span>powered by <strong>Ap1ippp</strong></span>
                        <span class="num">2026</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar__left">
                    <button type="button" class="btn btn--secondary btn--sm mobile-menu-btn" id="sidebar-open" aria-label="Buka navigasi">
                        Menu
                    </button>
                    <span class="topbar__title">@yield('page-title', 'Command Center')</span>
                </div>

                <div class="topbar__actions">
                    <div class="theme-picker" id="theme-picker">
                        <button type="button" class="btn btn--secondary btn--sm theme-picker__btn" id="theme-picker-toggle" aria-expanded="false" aria-haspopup="true" title="Pilih tema tampilan">
                            <span class="theme-picker__swatch" id="theme-active-swatch"></span>
                            <span>Tema</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </button>
                        <div class="theme-popover" id="theme-popover" role="group" aria-label="Ganti tema tampilan">
                            <button type="button" class="theme-option" data-set-theme="aurora"><span class="theme-dot theme-dot--aurora"></span><span>Aurora</span></button>
                            <button type="button" class="theme-option" data-set-theme="midnight"><span class="theme-dot theme-dot--midnight"></span><span>Midnight</span></button>
                            <button type="button" class="theme-option" data-set-theme="emerald"><span class="theme-dot theme-dot--emerald"></span><span>Emerald</span></button>
                            <button type="button" class="theme-option" data-set-theme="sunset"><span class="theme-dot theme-dot--sunset"></span><span>Sunset</span></button>
                            <button type="button" class="theme-option" data-set-theme="obsidian"><span class="theme-dot theme-dot--obsidian"></span><span>Obsidian</span></button>
                            <button type="button" class="theme-option" data-set-theme="arctic"><span class="theme-dot theme-dot--arctic"></span><span>Arctic</span></button>
                            <button type="button" class="theme-option" data-set-theme="sakura"><span class="theme-dot theme-dot--sakura"></span><span>Sakura</span></button>
                            <button type="button" class="theme-option" data-set-theme="amber"><span class="theme-dot theme-dot--amber"></span><span>Amber</span></button>
                            <button type="button" class="theme-option" data-set-theme="cobalt"><span class="theme-dot theme-dot--cobalt"></span><span>Cobalt</span></button>
                            <button type="button" class="theme-option" data-set-theme="lavender"><span class="theme-dot theme-dot--lavender"></span><span>Lavender</span></button>
                            <button type="button" class="theme-option" data-set-theme="graphite"><span class="theme-dot theme-dot--graphite"></span><span>Graphite</span></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn--secondary btn--sm" id="replay-morph" title="Lihat animasi shape morph">
                        Morph
                    </button>
                    @yield('topbar-actions')
                </div>
            </header>

            <main class="workspace">
                @if (session('status'))
                    <div class="flash-banner anim-in" role="status">
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flash-banner anim-in" role="alert" style="border-color: var(--danger);">
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                <span>Ap1ippp Commercial Intelligence Suite</span>
                <span class="powered-by">powered by <strong>Ap1ippp</strong></span>
            </footer>
        </div>
    </div>

    <!-- Command Palette Modal -->
    <div class="modal-backdrop" id="command-modal" role="dialog" aria-modal="true" aria-labelledby="command-title">
        <div class="modal-dialog">
            <div class="modal-dialog__head">
                <h3 id="command-title">Navigasi cepat</h3>
                <button type="button" class="btn btn--ghost btn--sm" data-close-modal="command-modal">Tutup</button>
            </div>
            <div class="modal-dialog__body">
                <a href="{{ route('dashboard') }}" class="nav-link">Command Center — Pencapaian Budget TY &amp; KPI</a>
                <a href="{{ route('sales.index') }}" class="nav-link">Penjualan — Ledger transaksi &amp; input order</a>
                <a href="{{ route('sales-people.index') }}" class="nav-link">Sales Person — Leaderboard &amp; kuota tim</a>
                <a href="{{ route('protection.index') }}" class="nav-link">Penjualan Protection — Polis proteksi &amp; garansi ekstra</a>
                <a href="{{ route('growth.index') }}" class="nav-link">Omset &amp; Growth — Analisis pertumbuhan 12 bulan</a>
                <a href="{{ route('incentives.index') }}" class="nav-link">Insentif Sales — Komisi, bonus kuota &amp; proteksi</a>
                <a href="{{ route('management.index') }}" class="nav-link">Manajemen — Katalog bahan bangunan &amp; target bulanan</a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const loader = document.getElementById('morph-loader');
            const hideLoader = () => {
                if (loader) setTimeout(() => loader.classList.add('is-hidden'), 320);
            };
            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader);
            }

            const replayBtn = document.getElementById('replay-morph');
            if (replayBtn && loader) {
                replayBtn.addEventListener('click', () => {
                    loader.classList.remove('is-hidden');
                    setTimeout(() => loader.classList.add('is-hidden'), 1100);
                });
            }

            document.querySelectorAll('a[href]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    if (link.hasAttribute('data-no-morph')) return;
                    const href = link.getAttribute('href');
                    if (!href || href.startsWith('#') || e.ctrlKey || e.metaKey) return;
                    if (loader) loader.classList.remove('is-hidden');
                });
            });

            // Theme Switcher & Popover
            const themePicker = document.getElementById('theme-picker');
            const themeToggle = document.getElementById('theme-picker-toggle');
            const themePopover = document.getElementById('theme-popover');
            const activeSwatch = document.getElementById('theme-active-swatch');

            const applyTheme = (theme) => {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('ap1ippp_theme', theme);
                document.querySelectorAll('[data-set-theme]').forEach((btn) => {
                    const isMatch = btn.getAttribute('data-set-theme') === theme;
                    btn.classList.toggle('is-active', isMatch);
                    if (isMatch && activeSwatch) {
                        const dot = btn.querySelector('.theme-dot');
                        if (dot) activeSwatch.className = 'theme-picker__swatch ' + Array.from(dot.classList).find(c => c.startsWith('theme-dot--'));
                    }
                });
            };
            applyTheme(localStorage.getItem('ap1ippp_theme') || 'aurora');
            document.querySelectorAll('[data-set-theme]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    applyTheme(btn.getAttribute('data-set-theme'));
                    if (themePopover) themePopover.classList.remove('is-open');
                    if (themeToggle) themeToggle.setAttribute('aria-expanded', 'false');
                });
            });
            if (themeToggle && themePopover) {
                themeToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const open = themePopover.classList.toggle('is-open');
                    themeToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
                document.addEventListener('click', (e) => {
                    if (themePicker && !themePicker.contains(e.target)) {
                        themePopover.classList.remove('is-open');
                        themeToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // Sidebar & Modals
            const sidebar = document.getElementById('app-sidebar');
            const openBtn = document.getElementById('sidebar-open');
            const closeBtn = document.getElementById('sidebar-close');
            const collapseBtn = document.getElementById('sidebar-collapse-btn');
            if (openBtn && sidebar) openBtn.addEventListener('click', () => sidebar.classList.add('is-open'));
            if (closeBtn && sidebar) closeBtn.addEventListener('click', () => sidebar.classList.remove('is-open'));
            if (collapseBtn) {
                collapseBtn.addEventListener('click', () => {
                    const pinned = document.documentElement.classList.toggle('sidebar-pinned');
                    localStorage.setItem('ap1ippp_sidebar_pinned', pinned ? '1' : '0');
                });
            }

            const cmdModal = document.getElementById('command-modal');
            const openCmd = document.getElementById('open-command');
            if (openCmd && cmdModal) openCmd.addEventListener('click', () => cmdModal.classList.add('is-open'));

            document.querySelectorAll('[data-open-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.getAttribute('data-open-modal'));
                    if (target) target.classList.add('is-open');
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.getAttribute('data-close-modal'));
                    if (target) target.classList.remove('is-open');
                });
            });

            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if (cmdModal) cmdModal.classList.toggle('is-open');
                }
                if (e.key === 'Escape') {
                    document.querySelectorAll('.modal-backdrop.is-open').forEach((m) => m.classList.remove('is-open'));
                    if (sidebar) sidebar.classList.remove('is-open');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
