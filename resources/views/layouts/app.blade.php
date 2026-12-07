<!DOCTYPE html>
<html lang="id" data-theme="light" data-lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DIKKP - Digitalisasi Informasi Kesiapan Keandalan Pembangkit">
    <title>@yield('title', 'Dashboard') — DIKKP </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/sigap-logo.png') }}">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('sigap-theme');
            document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
            const savedLang = localStorage.getItem('sigap-lang');
            document.documentElement.dataset.lang = (savedLang === 'en') ? 'en' : 'id';
            document.documentElement.lang = (savedLang === 'en') ? 'en' : 'id';
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
    <style>
        /* ============================================================
           AUTH GATE MODAL
           ============================================================ */
        .auth-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(5, 15, 35, 0.62);
            backdrop-filter: blur(3px);
            z-index: 9000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.22s ease, visibility 0.22s ease;
        }
        .auth-modal-backdrop.is-open {
            opacity: 1;
            visibility: visible;
        }
        .auth-modal {
            background: var(--bg-surface, #FFFFFF);
            border: 1px solid var(--border-color, #E2E8F0);
            border-radius: 16px;
            padding: 36px 40px 32px;
            width: 420px;
            max-width: calc(100vw - 40px);
            box-shadow: 0 24px 60px rgba(5, 15, 35, 0.28), 0 8px 20px rgba(5, 15, 35, 0.12);
            transform: translateY(16px) scale(0.97);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }
        .auth-modal-backdrop.is-open .auth-modal {
            transform: translateY(0) scale(1);
        }
        .auth-modal-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(0,102,204,0.12) 0%, rgba(0,59,123,0.08) 100%);
            border: 1px solid rgba(0,102,204,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .auth-modal-icon-wrap svg {
            color: var(--color-accent, #0066CC);
        }
        .auth-modal-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary, #172033);
            margin-bottom: 8px;
            letter-spacing: -0.2px;
        }
        .auth-modal-feature {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0,102,204,0.08);
            color: var(--color-accent, #0066CC);
            border: 1px solid rgba(0,102,204,0.18);
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .auth-modal-desc {
            font-size: 13.5px;
            color: var(--text-secondary, #465268);
            line-height: 1.65;
            margin-bottom: 28px;
        }
        .auth-modal-actions {
            display: flex;
            gap: 10px;
        }
        .auth-modal-btn-primary {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 42px;
            background: var(--color-accent, #0066CC);
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
        }
        .auth-modal-btn-primary:hover {
            background: var(--color-accent-hover, #0055AA);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0,102,204,0.3);
            color: #FFFFFF;
            text-decoration: none;
        }
        .auth-modal-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 18px;
            background: var(--bg-surface-2, #F7F9FC);
            color: var(--text-secondary, #465268);
            border: 1px solid var(--border-color, #E2E8F0);
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.18s ease, border-color 0.18s ease;
        }
        .auth-modal-btn-secondary:hover {
            background: var(--bg-surface, #FFFFFF);
            border-color: #B0C4D8;
        }
        .auth-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: none;
            border: none;
            color: var(--text-muted, #718096);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            line-height: 1;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .auth-modal-close:hover {
            background: var(--bg-surface-2, #F7F9FC);
            color: var(--text-primary, #172033);
        }
        [data-theme="dark"] .auth-modal {
            background: var(--bg-surface, #142746);
            border-color: var(--border-color, rgba(255,255,255,0.12));
        }
        [data-theme="dark"] .auth-modal-icon-wrap {
            background: rgba(74,158,255,0.12);
            border-color: rgba(74,158,255,0.2);
        }
        [data-theme="dark"] .auth-modal-feature {
            background: rgba(74,158,255,0.12);
            border-color: rgba(74,158,255,0.2);
        }
        [data-theme="dark"] .auth-modal-btn-secondary {
            background: var(--bg-surface-2, #193052);
        }

        /* ============================================================
           LANGUAGE TOGGLE
           ============================================================ */
        .lang-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--border-color, #E2E8F0);
            background: var(--bg-surface-2, #F7F9FC);
            color: var(--text-secondary, #465268);
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            font-family: inherit;
            letter-spacing: 0.3px;
            transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.15s ease;
            flex-shrink: 0;
        }
        .lang-toggle:hover {
            background: var(--color-accent, #0066CC);
            border-color: var(--color-accent, #0066CC);
            color: #FFFFFF;
            transform: scale(1.08);
        }
        [data-theme="dark"] .lang-toggle {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.14);
            color: var(--text-secondary, #A8BFDA);
        }
        [data-theme="dark"] .lang-toggle:hover {
            background: var(--color-accent, #4A9EFF);
            border-color: var(--color-accent, #4A9EFF);
            color: #FFFFFF;
        }
    </style>

    <style>
        /* Modal cara penggunaan */
        .guide-modal { width: 520px; padding: 26px 28px 24px; max-height: 86vh; display: flex; flex-direction: column; }
        .guide-modal .auth-modal-title { margin-bottom: 14px; padding-right: 30px; }
        .guide-tabs { display: flex; gap: 6px; margin-bottom: 14px; border-bottom: 1px solid var(--border-color, #E2E8F0); }
        .guide-tab {
            padding: 8px 14px; margin-bottom: -1px; background: none; border: none;
            border-bottom: 2px solid transparent; cursor: pointer;
            font-size: 13px; font-weight: 600; font-family: inherit;
            color: var(--text-muted, #718096);
        }
        .guide-tab:hover { color: var(--text-primary, #172033); }
        .guide-tab.active { color: var(--color-accent, #0066CC); border-bottom-color: var(--color-accent, #0066CC); }
        .guide-body { overflow-y: auto; font-size: 13.5px; line-height: 1.65; color: var(--text-secondary, #465268); }
        .guide-pane { display: none; }
        .guide-pane.active { display: block; }
        .guide-pane ol { margin: 0 0 10px; padding-left: 20px; }
        .guide-pane li { margin-bottom: 6px; }
        .guide-pane p { margin: 0; }
        .guide-pane b { color: var(--text-primary, #172033); font-weight: 600; }

        /* ============================================================
           SO NOTIFICATION ICON & RED DOT INDICATOR
           ============================================================ */
        .topbar-notif-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--border-color, #E2E8F0);
            background: var(--bg-surface-2, #F7F9FC);
            color: var(--text-secondary, #465268);
            text-decoration: none;
            transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.15s ease;
            flex-shrink: 0;
        }
        .topbar-notif-btn:hover,
        .topbar-notif-btn.is-active {
            background: var(--color-accent, #0066CC);
            border-color: var(--color-accent, #0066CC);
            color: #FFFFFF;
            text-decoration: none;
        }
        .topbar-notif-btn:hover {
            transform: scale(1.06);
        }
        [data-theme="dark"] .topbar-notif-btn {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.14);
            color: var(--text-secondary, #A8BFDA);
        }
        [data-theme="dark"] .topbar-notif-btn:hover,
        [data-theme="dark"] .topbar-notif-btn.is-active {
            background: var(--color-accent, #4A9EFF);
            border-color: var(--color-accent, #4A9EFF);
            color: #FFFFFF;
        }
        .notif-dot-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #EF4444;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            line-height: 18px;
            text-align: center;
            border: 2px solid var(--bg-header, #FFFFFF);
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.45);
            display: none;
            pointer-events: none;
        }
        .notif-dot-badge.is-visible {
            display: inline-block;
        }
        .sidebar-notif-count {
            margin-left: auto;
            min-width: 20px;
            height: 18px;
            padding: 0 6px;
            border-radius: 999px;
            background: #EF4444;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            line-height: 18px;
            text-align: center;
            display: none;
        }
        .sidebar-notif-count.is-visible {
            display: inline-block;
        }
    </style>
</head>

<body>

    <div class="app-wrapper">

        <div class="sidebar-overlay" data-sidebar-overlay aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside class="sidebar" id="main-sidebar" role="navigation" aria-label="Main Navigation" data-i18n-aria="aria_main_navigation">

            {{-- Brand / Logo --}}
            <div class="sidebar-brand">
                @php
                    $logoPath = public_path('images/sigaplogo-baru.png');
                    $logoExists = file_exists($logoPath);
                @endphp

                <a href="{{ route('landing') }}" aria-label="Kembali ke halaman landing DIKKP">
                    @if($logoExists)
                        <img src="{{ asset('images/sigaplogo-baru.png') }}" alt="DIKKP" class="sidebar-logo">
                    @else
                        <div class="sidebar-logo-placeholder" aria-label="DIKKP Logo">DIKKP</div>
                    @endif
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="sidebar-nav">

                {{-- Menu Utama --}}
                <div class="sidebar-section-label" data-i18n="nav_menu">Menu</div>

                <a href="{{ route('dashboard') }}"
                    class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" id="nav-dashboard">
                    <span class="nav-icon">⊞</span>
                    <span class="nav-label" data-i18n="nav_dashboard">Dashboard</span>
                </a>

                @php
                    $currentUser = auth()->user();
                    $activeRole = $currentUser ? $currentUser->activeRole() : null;
                    $isTesterAccount = $currentUser?->isTester() ?? false;
                    $isTesterMode = $currentUser && $activeRole === \App\Models\User::ROLE_TESTER;
                    $isCbm = $currentUser && $activeRole === \App\Models\User::ROLE_CBM;
                @endphp

                @if ($isTesterMode)
                    {{-- Peran Tester (All Access): akses semua fitur WO & CBM --}}
                    <a href="{{ route('upload.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('upload.*') ? 'active' : '' }}"
                        id="nav-upload">
                        <span class="nav-icon">↑</span>
                        <span class="nav-label" data-i18n="nav_upload_wo">Upload Data WO</span>
                    </a>
                    <a href="{{ route('equipment.create') }}"
                        class="sidebar-nav-item {{ request()->routeIs('equipment.*') ? 'active' : '' }}"
                        id="nav-equipment-create">
                        <span class="nav-icon">＋</span>
                        <span class="nav-label" data-i18n="nav_insert_equipment">Insert Equipment</span>
                    </a>
                    <a href="{{ route('cbm.upload.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('cbm.upload.*') ? 'active' : '' }}"
                        id="nav-upload-cbm">
                        <span class="nav-icon">↑</span>
                        <span class="nav-label" data-i18n="nav_upload_cbm">Upload Data CBM</span>
                    </a>
                    <a href="{{ route('cbm.asset.create') }}"
                        class="sidebar-nav-item {{ request()->routeIs('cbm.asset.*') ? 'active' : '' }}"
                        id="nav-cbm-asset-create">
                        <span class="nav-icon">＋</span>
                        <span class="nav-label" data-i18n="nav_insert_equipment_cbm">Insert Asset CBM</span>
                    </a>
                    <a href="{{ route('repair-submissions.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('repair-submissions.*') ? 'active' : '' }}"
                        id="nav-repair-submissions">
                        <span class="nav-icon">✉</span>
                        <span class="nav-label" data-i18n="nav_repair_submissions">Pengajuan Perbaikan</span>
                        <span class="sidebar-notif-count {{ ($pendingRepairCount ?? 0) > 0 ? 'is-visible' : '' }}"
                            data-repair-count-badge data-count="{{ $pendingRepairCount ?? 0 }}">{{ ($pendingRepairCount ?? 0) > 99 ? '99+' : ($pendingRepairCount ?? 0) }}</span>
                    </a>
                @elseif ($isCbm)
                    {{-- Peran CBM: menuju halaman Upload Data CBM & Insert Asset CBM --}}
                    <a href="{{ route('cbm.upload.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('cbm.upload.*') ? 'active' : '' }}"
                        id="nav-upload-cbm">
                        <span class="nav-icon">↑</span>
                        <span class="nav-label" data-i18n="nav_upload_cbm">Upload Data CBM</span>
                    </a>
                    <a href="{{ route('cbm.asset.create') }}"
                        class="sidebar-nav-item {{ request()->routeIs('cbm.asset.*') ? 'active' : '' }}"
                        id="nav-equipment-create">
                        <span class="nav-icon">＋</span>
                        <span class="nav-label" data-i18n="nav_insert_equipment_cbm">Insert Asset CBM</span>
                    </a>
                @else
                    {{-- Peran SO / guest (Reviewer sebelum login): Upload WO & Insert Equipment --}}
                    <a href="{{ route('upload.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('upload.*') ? 'active' : '' }}"
                        id="nav-upload"
                        @guest data-requires-auth="true" data-feature-id="Upload Data WO" data-feature="Upload Data WO" @endguest>
                        <span class="nav-icon">↑</span>
                        <span class="nav-label" data-i18n="nav_upload_wo">Upload Data WO</span>
                    </a>
                    <a href="{{ route('equipment.create') }}"
                        class="sidebar-nav-item {{ request()->routeIs('equipment.*') ? 'active' : '' }}"
                        id="nav-equipment-create"
                        @guest data-requires-auth="true" data-feature-id="Insert Equipment" data-feature="Insert Equipment" @endguest>
                        <span class="nav-icon">＋</span>
                        <span class="nav-label" data-i18n="nav_insert_equipment">Insert Equipment</span>
                    </a>
                    @auth
                        @if ($canReviewRepairs ?? false)
                            <a href="{{ route('repair-submissions.index') }}"
                                class="sidebar-nav-item {{ request()->routeIs('repair-submissions.*') ? 'active' : '' }}"
                                id="nav-repair-submissions">
                                <span class="nav-icon">✉</span>
                                <span class="nav-label" data-i18n="nav_repair_submissions">Pengajuan Perbaikan</span>
                                <span class="sidebar-notif-count {{ ($pendingRepairCount ?? 0) > 0 ? 'is-visible' : '' }}"
                                    data-repair-count-badge data-count="{{ $pendingRepairCount ?? 0 }}">{{ ($pendingRepairCount ?? 0) > 99 ? '99+' : ($pendingRepairCount ?? 0) }}</span>
                            </a>
                        @endif
                    @endauth
                @endif

                {{-- menu pengingat cbm: inbox untuk cbm/tester, tombol kirim untuk reviewer/tester --}}
                @if ($canReviewReminders ?? false)
                    <a href="{{ route('cbm-reminders.index') }}"
                        class="sidebar-nav-item {{ request()->routeIs('cbm-reminders.*') ? 'active' : '' }}"
                        id="nav-cbm-reminders">
                        <span class="nav-icon">✉</span>
                        <span class="nav-label">Pengingat Masuk</span>
                        <span class="sidebar-notif-count {{ ($pendingReminderCount ?? 0) > 0 ? 'is-visible' : '' }}"
                            data-reminder-count-badge
                            data-poll-url="{{ route('cbm-reminders.pending-count') }}">{{ ($pendingReminderCount ?? 0) > 99 ? '99+' : ($pendingReminderCount ?? 0) }}</span>
                    </a>
                @endif
                @if ($canSendCbmReminder ?? false)
                    <button type="button" class="sidebar-nav-item sidebar-nav-button"
                        id="nav-cbm-reminder-send" data-cbm-reminder-open aria-haspopup="dialog">
                        <span class="nav-icon">✉</span>
                        <span class="nav-label">Kirim Pengingat CBM</span>
                    </button>
                @endif

                <hr class="sidebar-divider">

                {{-- Daftar PLTA --}}
                <div class="sidebar-section-label" data-i18n="nav_data_plta">Data PLTA</div>

                @php
                    $pltaList = \App\Models\Plta::query()->orderBy('id')->get();
                @endphp

                @foreach ($pltaList as $plta)
                    <a href="{{ route('plta.show', $plta['slug']) }}"
                        class="sidebar-nav-item {{ request()->is('plta/' . $plta['slug']) ? 'active' : '' }}"
                        id="nav-plta-{{ $plta->slug }}" title="{{ $plta->nama_plta }} — {{ $plta->kode_prefix }}">
                        <span class="nav-icon" style="font-size:10px;">▸</span>
                        <span class="nav-label">{{ str_replace('PLTA ', '', $plta->nama_plta) }}</span>
                        <span class="plta-code">{{ $plta->kode_prefix }}</span>
                    </a>
                @endforeach

            </nav>

            {{-- Sidebar Footer --}}
            <div class="sidebar-footer">
                <div class="sidebar-footer-text">
                    © {{ date('Y') }} DIKKP by Intern Universitas Brawijaya.
                </div>
            </div>

        </aside>

        {{-- Main content --}}
        <div class="main-content">

            {{-- Top Bar / Header --}}
            <header class="topbar" role="banner">
                <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Buka navigasi" title="Buka navigasi" aria-controls="main-sidebar" aria-expanded="true">
                    <span aria-hidden="true">☰</span>
                </button>
                <div class="topbar-left">
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                <div class="topbar-right">

                    {{-- Info cara penggunaan --}}
                        <button type="button" class="lang-toggle" id="guide-open"
                            data-i18n-title="guide_title" title="Cara Penggunaan" aria-haspopup="dialog">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                        </button>

                    <div class="topbar-datetime" id="topbar-clock">
                        <div class="date" id="current-date"></div>
                        <div id="current-time"></div>
                    </div>

                    {{-- Language Toggle --}}
                    <button type="button" class="lang-toggle" id="lang-toggle" aria-label="Switch to English" title="Switch to English">
                        <span id="lang-toggle-label">EN</span>
                    </button>

                    <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Enable dark mode"
                        title="Enable dark mode">
                        <span class="theme-toggle-icon theme-toggle-sun" aria-hidden="true">☀</span>
                        <span class="theme-toggle-icon theme-toggle-moon" aria-hidden="true">☾</span>
                    </button>

                    @auth
                        @if ($canReviewRepairs ?? false)
                            <a href="{{ route('repair-submissions.index') }}"
                                class="topbar-notif-btn {{ request()->routeIs('repair-submissions.*') ? 'is-active' : '' }}"
                                id="topbar-repair-notif"
                                data-i18n-title="notif_repair_title"
                                title="Notifikasi Pengajuan Perbaikan"
                                aria-label="Notifikasi Pengajuan Perbaikan">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                                <span class="notif-dot-badge {{ ($pendingRepairCount ?? 0) > 0 ? 'is-visible' : '' }}"
                                    id="topbar-notif-badge"
                                    data-repair-count-badge
                                    data-count="{{ $pendingRepairCount ?? 0 }}"
                                    aria-label="{{ ($pendingRepairCount ?? 0) }} pengajuan menunggu persetujuan">{{ ($pendingRepairCount ?? 0) > 99 ? '99+' : ($pendingRepairCount ?? 0) }}</span>
                            </a>
                        @endif
                        @if ($canReviewReminders ?? false)
                            <a href="{{ route('cbm-reminders.index') }}"
                                class="topbar-notif-btn {{ request()->routeIs('cbm-reminders.*') ? 'is-active' : '' }}"
                                id="topbar-cbm-notif" title="Pengingat Masuk CBM" aria-label="Pengingat Masuk CBM">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                </svg>
                                <span class="notif-dot-badge {{ ($pendingReminderCount ?? 0) > 0 ? 'is-visible' : '' }}"
                                    data-reminder-count-badge
                                    data-poll-url="{{ route('cbm-reminders.pending-count') }}">{{ ($pendingReminderCount ?? 0) > 99 ? '99+' : ($pendingReminderCount ?? 0) }}</span>
                            </a>
                        @endif
                        {{-- Role badge + Tester role switcher + Logout --}}
                        @if ($isTesterAccount)
                            <form action="{{ route('role.switch') }}" method="POST" class="role-switcher-form" id="role-switcher-form">
                                @csrf
                                <label for="role-switcher-select" class="sr-only">Mode Role Testing</label>
                                <select name="role" id="role-switcher-select" class="topbar-role-switcher"
                                    onchange="this.form.submit()"
                                    title="Akun Tester: pindah mode role tanpa berganti akun">
                                    <option value="Tester" @selected($activeRole === 'Tester')>Tester (All Access)</option>
                                    <option value="SO" @selected($activeRole === 'SO')>Mode: SO</option>
                                    <option value="CBM" @selected($activeRole === 'CBM')>Mode: CBM</option>
                                </select>
                            </form>
                        @endif
                        <span class="topbar-role-badge" data-i18n-title="active_role" title="Current active role">
                            {{ $activeRole }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form">
                            @csrf
                            <button type="submit" class="btn-logout-icon" id="btn-logout" data-i18n-title="btn_logout" title="Logout">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                            </button>
                        </form>
                    @else
                        {{-- Tombol Login untuk guest --}}
                        <a href="{{ route('login') }}" class="btn-login-topbar" id="btn-login-topbar" data-i18n-title="btn_login" title="Login">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                            <span data-i18n="btn_login">Login</span>
                        </a>
                    @endauth
                </div>
            </header>

            {{-- Page Content --}}
            <main class="page-content" role="main">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- Auth Gate Modal (hanya untuk guest) --}}
    @guest
    <div class="auth-modal-backdrop" id="auth-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
        <div class="auth-modal" id="auth-modal">
            <button type="button" class="auth-modal-close" id="auth-modal-close" data-i18n-aria="modal_close" aria-label="Close">&times;</button>
            <div class="auth-modal-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </div>
            <div class="auth-modal-title" id="auth-modal-title" data-i18n="modal_login_required">Login Diperlukan</div>
            <div class="auth-modal-feature" id="auth-modal-feature">
                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 11 12 14 22 4"></polyline>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                <span id="auth-modal-feature-name" data-i18n="feature_label">Feature</span>
            </div>
            <p class="auth-modal-desc" id="auth-modal-desc" data-i18n="modal_login_desc">
                Fitur ini hanya dapat diakses oleh pengguna yang telah login sebagai <strong>SO</strong> atau <strong>CBM</strong>.
                Silakan masuk terlebih dahulu untuk melanjutkan.
            </p>
            <div class="auth-modal-actions">
                <a href="{{ route('login') }}" class="auth-modal-btn-primary" id="auth-modal-login-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span data-i18n="modal_login_btn">Login Sekarang</span>
                </a>
                <button type="button" class="auth-modal-btn-secondary" id="auth-modal-cancel-btn" data-i18n="modal_cancel_btn">Batal</button>
            </div>
        </div>
    </div>
    @endguest

    {{-- Modal cara penggunaan --}}
    <div class="auth-modal-backdrop" id="guide-backdrop" role="dialog" aria-modal="true" aria-labelledby="guide-title">
        <div class="auth-modal guide-modal">
            <button type="button" class="auth-modal-close" id="guide-close" data-i18n-aria="modal_close" aria-label="Close">&times;</button>
            <div class="auth-modal-title" id="guide-title" data-i18n="guide_title">Cara Penggunaan</div>

            <div class="guide-tabs">
                <button type="button" class="guide-tab active" data-guide-tab="upload" data-i18n="{{ $isCbm ? 'guide_tab_upload_cbm' : 'guide_tab_upload' }}">{{ $isCbm ? 'Upload Data CBM' : 'Upload Power Query' }}</button>
                @if ($isCbm)
                <button type="button" class="guide-tab" data-guide-tab="insert" data-i18n="guide_tab_insert">Insert Asset CBM</button>
                @endif
            </div>

            <div class="guide-body">
                <div class="guide-pane active" id="guide-pane-upload" data-i18n="{{ $isCbm ? 'guide_upload_cbm_html' : 'guide_upload_html' }}"></div>
                @if ($isCbm)
                <div class="guide-pane" id="guide-pane-insert" data-i18n="guide_insert_html"></div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // ============================================================
        // I18N DICTIONARY
        // ============================================================
        window.SIGAP_I18N = {
            id: {
                // Navigation
                nav_menu: 'Menu',
                nav_dashboard: 'Dashboard',
                nav_upload_wo: 'Upload Data WO',
                nav_upload_cbm: 'Upload Data CBM',
                nav_insert_equipment: 'Insert Equipment',
                nav_insert_equipment_cbm: 'Insert Asset CBM',
                nav_repair_submissions: 'Pengajuan Perbaikan',
                nav_data_plta: 'Data PLTA',
                sidebar_ui_prototype: 'UI Prototype',
                aria_main_navigation: 'Navigasi Utama',

                // Topbar
                btn_login: 'Login',
                btn_logout: 'Logout',
                active_role: 'Role aktif saat ini',
                feature_label: 'Fitur',
                theme_dark: 'Aktifkan dark mode',
                theme_light: 'Aktifkan light mode',
                lang_switch: 'Ganti ke Bahasa Inggris',
                notif_repair_title: 'Notifikasi Pengajuan Perbaikan',
                notif_pending_aria: '{n} pengajuan menunggu persetujuan',

                // Auth Modal
                modal_close: 'Tutup',
                modal_login_required: 'Login Diperlukan',
                modal_login_desc: 'Fitur ini hanya dapat diakses oleh pengguna yang telah login sebagai <strong>SO</strong> atau <strong>CBM</strong>. Silakan masuk terlebih dahulu untuk melanjutkan.',
                modal_login_btn: 'Login Sekarang',
                modal_cancel_btn: 'Batal',

                // Dashboard
                dash_total_plta: 'Total PLTA',
                dash_total_equipment: 'Total Equipment',
                dash_status_normal: 'Status Normal',
                dash_status_abnormal: 'Status Abnormal',
                dash_status_not_ready: 'Status Not Ready',
                status_normal: 'Normal',
                status_abnormal: 'Abnormal',
                status_not_ready: 'Not Ready',
                dash_map_aria: 'Peta sebaran lokasi 13 PLTA UP Brantas',
                status_equipment_normal: 'Equipment Normal',
                status_equipment_abnormal: 'Equipment Abnormal',
                status_no_data: 'Tidak ada data',
                status_no_equipment: 'Belum ada equipment dengan status',
                status_abnormal_heading: 'Status ABNORMAL',
                status_normal_heading: 'Status NORMAL',
                status_not_ready_heading: 'Status NOT READY',
                dash_map_title: 'Peta Sebaran PLTA UP Brantas',
                dash_filter_status: 'Filter Status',
                dash_filter_all: 'Semua',
                dash_show_labels: 'Tampilkan Semua Label',
                dash_hide_labels: 'Sembunyikan Label',
                dash_activity_title: 'Aktivitas Status Terbaru',
                dash_update: 'Update:',
                dash_th_upload_time: 'Waktu Upload',
                dash_th_plta: 'PLTA',
                dash_th_assetnum: 'ASSETNUM',
                dash_th_status: 'Status',
                    dash_th_wo: 'No WO',
                dash_th_report_date: 'Tanggal Report',
                dash_th_duration: 'Durasi',
                dash_empty_title: 'Belum ada aktivitas',
                dash_empty_text: 'Upload file Excel WO untuk melihat aktivitas terbaru.',

                // PLTA Show
                plta_capacity: 'Kapasitas:',
                plta_equipment_registered: 'Equipment Terdaftar',
                plta_search_label: 'Cari:',
                plta_search_placeholder: 'Cari equipment, KKS, ASSETNUM...',
                plta_unit_label: 'Unit:',
                plta_all_units: 'Semua Unit',
                plta_status_label: 'Status:',
                plta_all_status: 'Semua Status',
                plta_reset_filter: '↺ Reset Filter',
                plta_table_title: 'Daftar Equipment —',
                plta_equipment_shown: 'equipment ditampilkan',
                plta_th_no: 'No',
                plta_th_unit: 'Unit',
                plta_th_system: 'System',
                plta_th_equipment: 'Equipment',
                plta_th_kks: 'KKS',
                plta_th_assetnum: 'ASSETNUM',
                plta_th_op_status: 'Status Operasi',
                plta_th_notes: 'Deskripsi',
                plta_th_report_date: 'Tanggal Report',
                plta_th_duration: 'Durasi',
                plta_no_data_title: 'Tidak ada data yang cocok',
                plta_no_data_text: 'Coba ubah kata kunci pencarian atau filter.',
                plta_empty_title: 'Belum ada data equipment',
                plta_empty_text: 'Data equipment untuk',
                plta_empty_text2: 'belum tersedia.',
                plta_back_dashboard: '← Kembali ke Dashboard',
                plta_prev: '← PLTA Sebelumnya',
                plta_next: 'PLTA Berikutnya →',
                plta_toast_success: 'berhasil disimpan:',
                plta_toast_error: 'Gagal menyimpan status.',
                map_view_equipment_details: 'Lihat Detail Equipment →',

                // Upload Index
                upload_flash_fail: 'Gagal Memproses File',
                upload_instr_title: 'ℹ \u00a0Instruksi Wajib Sebelum Upload',
                upload_instr_1: 'File Excel yang di-upload <strong>harus sudah difilter secara manual</strong> oleh user terlebih dahulu.',
                upload_instr_2: 'Pastikan file hanya mengandung data WO dengan Worktype yang diizinkan:',
                upload_instr_3: 'Hapus semua baris dengan Worktype selain kelima di atas sebelum upload.',
                upload_instr_4: 'Pastikan file Excel memiliki kolom: <strong>NO WO, DESCRIPTION, WORKTYPE, STATUS, ASSETNUM</strong>.',
                upload_instr_5: 'ASSETNUM harus sesuai dengan data master PLTA yang terdaftar dalam sistem.',
                upload_warning_title: 'Perhatian',
                upload_warning_text: 'Data yang di-upload akan digunakan sebagai dasar penentuan Status Operasi Equipment secara otomatis. WO dengan status <strong>APPR / INPRG / PTWCL / PTWR / WPTW</strong> akan menetapkan status <strong>ABNORMAL</strong>. WO dengan status <strong>CLOSE / COMP</strong> akan menetapkan status <strong>NORMAL</strong>.',
                upload_card_title: 'Pilih File Excel',
                upload_dropzone_title: 'Klik atau seret file ke sini',
                upload_dropzone_subtitle: 'Format yang diterima: .xlsx, .xls',
                upload_dropzone_btn: 'Pilih File',
                upload_cancel: '✕ Batalkan',
                upload_preview_btn: '↑ Tampilkan Preview',
                upload_loading: '⏳ Membaca file...',
                upload_col_ref_title: 'Kolom yang Diperlukan',
                upload_col_name: 'Nama Kolom',
                upload_col_desc_label: 'Deskripsi',
                upload_col_required: 'Wajib',
                upload_status_rules_title: 'Aturan Penentuan Status Operasi',
                upload_preview_title: 'Preview Data Excel',
                upload_valid_rows: 'baris valid',
                upload_validation_title: '✓ Hasil Validasi File',
                upload_total_rows: 'Total Baris',
                upload_valid: 'Valid',
                upload_invalid: 'Tidak Valid',
                upload_new_data: 'Data Baru',
                upload_update_data: 'Data Diperbarui',
                upload_plta_detected: 'PLTA terdeteksi:',
                upload_error_rows: 'baris tidak dapat diproses',
                upload_row_prefix: 'Baris',
                upload_no_valid: 'Tidak ada data valid untuk ditampilkan.',
                upload_cancel_upload: '✕ Batalkan Upload',
                upload_confirm: '✓ Konfirmasi & Import Data',
                upload_rows_suffix: 'baris',
                upload_no_valid_import: 'Tidak ada data valid untuk diimport.',
                upload_overlay_title: 'Sedang Memproses Import…',
                upload_overlay_msg: 'Mohon tunggu, data Work Order sedang diproses dan didistribusikan ke seluruh PLTA.',
                upload_overlay_warning: 'Jangan tutup atau me-refresh halaman ini.',
                upload_confirm_dialog: 'Apakah Anda yakin ingin mengimport data ini ke database?\n\nProses ini tidak dapat dibatalkan setelah dikonfirmasi.',
                upload_processing: 'Memproses',
                upload_processing_suffix: 'baris data Work Order…',
                upload_col_no_wo_desc: 'Nomor Work Order unik',
                upload_col_desc_desc: 'Deskripsi pekerjaan WO',
                upload_col_worktype_desc: 'CM / EJ / EV / CP / PAM',
                upload_col_status_desc: 'APPR / INPRG / PTWCL / PTWR / WPTW',
                upload_col_assetnum_desc: 'Identifier equipment (contoh: BSGR010078)',
                upload_col_namaasset_desc: 'Nama equipment (opsional, diambil dari master jika kosong)',
                upload_col_reportdate_desc: 'Tanggal laporan WO (opsional)',
                upload_distrib_title: 'Distribusi PLTA via ASSETNUM',
                upload_distrib_desc: '4 karakter pertama ASSETNUM menentukan PLTA tujuan.',
                upload_distrib_example: 'Contoh:',
                upload_distrib_arrow: '→ PLTA',
                upload_th_preview_no: '#',
                upload_th_assetnum: 'ASSETNUM',
                upload_th_asset_name: 'Nama Asset',
                    upload_th_no_wo: 'No WO',
                upload_th_description: 'Description',
                upload_th_worktype: 'Worktype',
                upload_th_wo_status: 'Status WO',
                upload_th_plta: 'PLTA',
                upload_th_op_status: 'Status Operasi',
                upload_th_action: 'Aksi',

                // Upload Result
                result_success_title: 'Data Work Order Berhasil Diimport',
                result_success_desc: 'telah diproses dan data tersebar ke seluruh PLTA yang relevan.',
                result_upload_again: '↑ Upload Lagi',
                result_view_dashboard: '⊞ Lihat Dashboard',
                result_summary_title: 'Ringkasan Import',
                result_uploaded_at: 'Diupload',
                result_done_badge: 'SELESAI',
                result_total_rows: 'Total Baris',
                result_success_rows: 'Berhasil Diproses',
                result_failed_rows: 'Gagal Validasi',
                result_new_rows: 'Data Baru (INSERT)',
                result_updated_rows: 'Data Diperbarui',
                result_note_label: 'Catatan:',
                result_note_text: 'Status operasi equipment telah diperbarui secara otomatis berdasarkan data WO yang diimport.',
                result_distrib_title: 'Distribusi Data ke PLTA',
                result_distrib_affected: 'dari',
                result_distrib_affected2: 'PLTA terdampak',
                result_no_distrib: 'Tidak ada distribusi PLTA tercatat.',
                result_th_plta: 'PLTA',
                result_th_wo_count: 'Jumlah WO',
                result_upload_another: '↑ Upload File Lain',
                result_go_dashboard: '⊞ Lihat Dashboard PLTA',

                // Equipment Create
                equip_save_btn: 'Simpan Equipment',
                equip_cancel_btn: 'Batal',
                equip_select_plta: 'Pilih PLTA',

                // Guide
                guide_title: 'Cara Penggunaan',
                guide_tab_upload: 'Upload Power Query',
                guide_tab_upload_cbm: 'Upload Data CBM',
                guide_upload_cbm_html: `
                    <ol>
                        <li>Login dulu sebagai CBM.</li>
                        <li>Siapkan file Excel hasil pengujian (.xlsx atau .xls), satu file untuk satu parameter, misalnya Vibrasi.</li>
                        <li>Pastikan nama equipment di file Excel sama dengan nama equipment yang sudah terdaftar.</li>
                        <li>Buka menu Upload Data CBM, pilih file, lalu klik Tampilkan Preview.</li>
                        <li>Cek hasil preview. Baris yang gagal atau diberi catatan "dipilih otomatis" perlu dicek dulu.</li>
                        <li>Kalau sudah sesuai, klik Konfirmasi &amp; Import Data, lalu tunggu sampai selesai dan jangan refresh halaman.</li>
                    </ol>
                    <p>Hasil upload langsung tampil di tabel tiap PLTA. Equipment yang tidak ada di file tampil "Not Measured".</p>`,
                guide_tab_insert: 'Insert Asset CBM',
                guide_upload_html: `
                    <ol>
                        <li>Login dulu sebagai SO atau CBM.</li>
                        <li>Siapkan file Excel hasil Power Query (.xlsx atau .xls). File harus sudah difilter dan hanya berisi Worktype CM, EJ, EV, CP, dan PAM.</li>
                        <li>Kolom yang harus ada: NO WO, DESCRIPTION, WORKTYPE, STATUS, ASSETNUM.</li>
                        <li>Buka menu Upload Data WO, pilih file, lalu klik Tampilkan Preview.</li>
                        <li>Cek hasil validasinya. Kalau sudah sesuai, klik Konfirmasi &amp; Import Data.</li>
                        <li>Tunggu sampai selesai, jangan refresh halaman.</li>
                    </ol>
                    <p>Status equipment ditentukan otomatis dari status WO. APPR, INPRG, PTWCL, PTWR, dan WPTW jadi Abnormal. CLOSE dan COMP jadi Normal.</p>`,
                guide_insert_html: `
                    <ol>
                        <li>Login dulu sebagai CBM.</li>
                        <li>Buka menu Insert Asset CBM, lalu pilih PLTA dan unit (pilih dari daftar atau ketik unit baru).</li>
                        <li>Isi System dan Equipment. </li>
                        <li>ASSETNUM terisi otomatis dari PLTA, unit, dan nomor urut. Ubah jika perlu.</li>
                        <li>Isi Nama di file Excel kalau namanya berbeda dengan nama equipment (pisahkan dengan koma), lalu centang Parameter yang berlaku.</li>
                        <li>Klik Simpan asset.</li>
                    </ol>
                    <p>Insert hanya dipakai untuk menambah asset baru. Kalau asset sudah terdaftar, langsung saja Upload. 4 karakter pertama ASSETNUM adalah kode PLTA, jadi pastikan sesuai dengan PLTA yang dipilih. Parameter yang tidak dicentang tampil "-" di tabel PLTA.</p>`,

                // Repair Submission & Approval (Reviewer -> SO)
                repair_propose_btn: 'Ajukan Perbaikan',
                repair_propose_btn_title: 'Ajukan laporan perbaikan equipment kepada SO/CBM',
                repair_propose_detail_btn: 'Ajukan Perbaikan Equipment',
                repair_waiting_so: '⏳ Menunggu SO',
                repair_waiting_so_title: 'Pengajuan perbaikan sedang menunggu persetujuan SO',
                repair_waiting_so_detail: '⏳ Pengajuan perbaikan sedang menunggu persetujuan SO',
                repair_modal_close: 'Tutup form pengajuan',
                repair_modal_eyebrow: 'PENGAJUAN TINDAK LANJUT PERBAIKAN',
                repair_modal_title: 'Form Pengajuan Perbaikan',
                repair_initial_status: 'Status Awal',
                repair_label_submitter_name: 'Nama Penginput',
                repair_ph_submitter_name: 'Masukkan nama lengkap Anda',
                repair_label_repair_date: 'Tanggal Perbaikan',
                repair_label_submitter_div: 'Bagian Penginput',
                repair_opt_select_submitter_div: '-- Pilih Bagian Penginput --',
                repair_label_target_div: 'Ditujukan Kepada',
                repair_opt_select_target_div: '-- Pilih Bagian Tujuan --',
                repair_label_proposed_status: 'Status yang Diajukan',
                repair_label_comment: 'Deskripsi Perbaikan',
                repair_ph_comment: 'Jelaskan kondisi equipment, tindakan perbaikan yang telah dilakukan, hasil pemeriksaan, serta informasi pendukung lainnya...',
                repair_form_note: 'Pengajuan ini tidak langsung mengubah status equipment di sistem. Perubahan data hanya dilakukan setelah diverifikasi dan disetujui oleh SO.',
                repair_submit_btn: 'Kirim Pengajuan',
                repair_submitting: 'Mengirim...',
                repair_submit_success: 'Pengajuan Berhasil Dikirim',
                repair_err_invalid_endpoint: 'Endpoint pengajuan tidak valid.',
                repair_err_incomplete: 'Data pengajuan belum lengkap atau tidak valid.',
                repair_err_submit_failed: 'Gagal mengirim pengajuan.',
                repair_err_generic: 'Terjadi kesalahan saat mengirim pengajuan.',
                repair_val_name_required: 'Nama penginput wajib diisi (minimal 2 karakter).',
                repair_val_date_required: 'Tanggal perbaikan wajib diisi.',
                repair_val_sub_div_required: 'Bagian penginput wajib dipilih.',
                repair_val_target_div_required: 'Ditujukan kepada wajib dipilih.',
                repair_val_comment_required: 'Deskripsi perbaikan wajib diisi (minimal 5 karakter).',

                // SO Inbox & Room Chat
                repair_page_title: 'Pengajuan Perbaikan Equipment',
                repair_inbox_title: 'Kotak Masuk Pengajuan',
                repair_pending_badge: '{n} Menunggu',
                repair_search_placeholder: 'Cari PLTA, equipment, ASSETNUM, penginput...',
                repair_filter_all_targets: 'Semua Tujuan',
                repair_filter_target_so: 'Tujuan: SO',
                repair_filter_target_cbm: 'Tujuan: CBM',
                repair_tab_all: 'Semua',
                repair_tab_pending: 'Menunggu Persetujuan',
                repair_tab_approved: 'Disetujui',
                repair_tab_declined: 'Ditolak',
                repair_open_plta: 'Buka PLTA ↗',
                repair_readonly_note: 'SO melakukan verifikasi melalui tombol <strong>Setujui</strong> atau <strong>Tolak</strong> pada masing-masing pengajuan. Pengajuan tidak dapat diedit atau dibalas secara manual.',
                repair_empty_list: 'Belum Ada Pengajuan',
                repair_empty_filtered: 'Tidak ada pengajuan yang sesuai filter.',
                repair_empty_pane_title: 'Belum Ada Pengajuan Dipilih',
                repair_empty_pane_desc: 'Pilih salah satu pengajuan di daftar sebelah kiri untuk melihat detail percakapan dan melakukan verifikasi.',
                repair_thread_pending_count: '{n} Menunggu',
                repair_status_pending_pill: 'Menunggu Persetujuan',
                repair_status_approved_pill: 'Disetujui',
                repair_status_declined_pill: 'Ditolak',
                repair_target_short: 'Tujuan: {target}',
                repair_current_status: 'Status Saat Ini: {status}',
                repair_history_divider: 'Riwayat Pengajuan Perbaikan ({n})',
                repair_sender_div_badge: 'Bagian Penginput: {div}',
                repair_target_div_badge: 'Ditujukan Kepada: {div}',
                repair_meta_plta: 'PLTA',
                repair_meta_equipment: 'Equipment',
                repair_meta_repair_date: 'Tanggal Perbaikan',
                repair_meta_status_change: 'Perubahan Status',
                repair_received_at: 'Diterima sistem: {time}',
                repair_btn_approve: '✓ Setujui',
                repair_btn_decline: '✕ Tolak',
                repair_out_approved: '✓ Disetujui — Data equipment diperbarui ke status {status}',
                repair_out_declined: '✕ Ditolak — Kondisi utama equipment tidak diubah',
                repair_processed_by: 'Diproses oleh: {actor} • {time}',
                repair_confirm_approve_title: 'Konfirmasi Persetujuan Pengajuan #{id}',
                repair_confirm_approve_desc: 'Setujui pengajuan dari {name}? Status {equipment} ({assetnum}) akan diperbarui dari {initial} menjadi {proposed}, deskripsi perbaikan akan disimpan ke detail WO, dan Tanggal Report diperbarui ke tanggal pengajuan diterima.',
                repair_confirm_approve_btn: '✓ Ya, Setujui',
                repair_confirm_decline_title: 'Konfirmasi Penolakan Pengajuan #{id}',
                repair_confirm_decline_desc: 'Tolak pengajuan dari {name}? Status, deskripsi, dan tanggal report equipment pada database utama tidak akan berubah, dan pengajuan tetap tersimpan sebagai riwayat Ditolak.',
                repair_confirm_decline_btn: '✕ Ya, Tolak',
                repair_toast_process_failed: 'Gagal memproses pengajuan.',
                repair_toast_process_error: 'Terjadi kesalahan saat memproses pengajuan.',
                repair_toast_processed: 'Keputusan berhasil disimpan.',
            },

            en: {
                // Navigation
                nav_menu: 'Menu',
                nav_dashboard: 'Dashboard',
                nav_upload_wo: 'Upload WO Data',
                nav_upload_cbm: 'Upload CBM Data',
                nav_insert_equipment: 'Insert Equipment',
                nav_insert_equipment_cbm: 'Insert Asset CBM',
                nav_repair_submissions: 'Repair Submissions',
                nav_data_plta: 'PLTA Data',
                sidebar_ui_prototype: 'UI Prototype',
                aria_main_navigation: 'Main Navigation',

                // Topbar
                btn_login: 'Login',
                btn_logout: 'Logout',
                active_role: 'Current active role',
                feature_label: 'Feature',
                theme_dark: 'Enable dark mode',
                theme_light: 'Enable light mode',
                lang_switch: 'Switch to Indonesian',
                notif_repair_title: 'Repair Submission Notifications',
                notif_pending_aria: '{n} submissions pending approval',

                // Auth Modal
                modal_close: 'Close',
                modal_login_required: 'Login Required',
                modal_login_desc: 'This feature is only accessible to users logged in as <strong>SO</strong> or <strong>CBM</strong>. Please sign in to continue.',
                modal_login_btn: 'Login Now',
                modal_cancel_btn: 'Cancel',

                // Dashboard
                dash_total_plta: 'Total PLTA',
                dash_total_equipment: 'Total Equipment',
                dash_status_normal: 'Normal Status',
                dash_status_abnormal: 'Abnormal Status',
                dash_status_not_ready: 'Not Ready Status',
                status_normal: 'Normal',
                status_abnormal: 'Abnormal',
                status_not_ready: 'Not Ready',
                dash_map_aria: 'Distribution map of 13 PLTA UP Brantas locations',
                status_equipment_normal: 'Normal Equipment',
                status_equipment_abnormal: 'Abnormal Equipment',
                status_no_data: 'No data available',
                status_no_equipment: 'No equipment with status',
                status_abnormal_heading: 'ABNORMAL Status',
                status_normal_heading: 'NORMAL Status',
                status_not_ready_heading: 'NOT READY Status',
                dash_map_title: 'PLTA UP Brantas Distribution Map',
                dash_filter_status: 'Status Filter',
                dash_filter_all: 'All',
                dash_show_labels: 'Show All Labels',
                dash_hide_labels: 'Hide Labels',
                dash_activity_title: 'Latest Status Activity',
                dash_update: 'Updated:',
                dash_th_upload_time: 'Upload Time',
                dash_th_plta: 'PLTA',
                dash_th_assetnum: 'ASSETNUM',
                dash_th_status: 'Status',
                dash_th_wo: 'No WO',
                dash_th_report_date: 'Report Date',
                dash_th_duration: 'Duration',
                dash_empty_title: 'No activity yet',
                dash_empty_text: 'Upload a WO Excel file to see the latest activity.',

                // PLTA Show
                plta_capacity: 'Capacity:',
                plta_equipment_registered: 'Equipment Registered',
                plta_search_label: 'Search:',
                plta_search_placeholder: 'Search equipment, KKS, ASSETNUM...',
                plta_unit_label: 'Unit:',
                plta_all_units: 'All Units',
                plta_status_label: 'Status:',
                plta_all_status: 'All Statuses',
                plta_reset_filter: '↺ Reset Filter',
                plta_table_title: 'Equipment List —',
                plta_equipment_shown: 'equipment displayed',
                plta_th_no: 'No',
                plta_th_unit: 'Unit',
                plta_th_system: 'System',
                plta_th_equipment: 'Equipment',
                plta_th_kks: 'KKS',
                plta_th_assetnum: 'ASSETNUM',
                plta_th_op_status: 'Operating Status',
                plta_th_notes: 'Notes',
                plta_th_report_date: 'Report Date',
                plta_th_duration: 'Duration',
                plta_no_data_title: 'No matching data',
                plta_no_data_text: 'Try changing the search keyword or filter.',
                plta_empty_title: 'No equipment data yet',
                plta_empty_text: 'Equipment data for',
                plta_empty_text2: 'is not yet available.',
                plta_back_dashboard: '← Back to Dashboard',
                plta_prev: '← Previous PLTA',
                plta_next: 'Next PLTA →',
                plta_toast_success: 'saved successfully:',
                plta_toast_error: 'Failed to save status.',

                // Upload Index
                upload_flash_fail: 'Failed to Process File',
                upload_instr_title: 'ℹ \u00a0Mandatory Instructions Before Upload',
                upload_instr_1: 'The Excel file to be uploaded <strong>must be manually filtered</strong> by the user first.',
                upload_instr_2: 'Ensure the file only contains WO data with permitted Worktypes:',
                upload_instr_3: 'Remove all rows with Worktypes other than the five above before uploading.',
                upload_instr_4: 'Ensure the Excel file has the columns: <strong>NO WO, DESCRIPTION, WORKTYPE, STATUS, ASSETNUM</strong>.',
                upload_instr_5: 'ASSETNUM must match the PLTA master data registered in the system.',
                upload_warning_title: 'Attention',
                upload_warning_text: 'The uploaded data will be used as the basis for automatically determining Equipment Operating Status. WOs with status <strong>APPR / INPRG / PTWCL / PTWR / WPTW</strong> will set status to <strong>ABNORMAL</strong>. WOs with status <strong>CLOSE / COMP</strong> will set status to <strong>NORMAL</strong>.',
                upload_card_title: 'Select Excel File',
                upload_dropzone_title: 'Click or drag file here',
                upload_dropzone_subtitle: 'Accepted formats: .xlsx, .xls',
                upload_dropzone_btn: 'Choose File',
                upload_cancel: '✕ Cancel',
                upload_preview_btn: '↑ Show Preview',
                upload_loading: '⏳ Reading file...',
                upload_col_ref_title: 'Required Columns',
                upload_col_name: 'Column Name',
                upload_col_desc_label: 'Description',
                upload_col_required: 'Required',
                upload_status_rules_title: 'Operating Status Rules',
                upload_preview_title: 'Excel Data Preview',
                upload_valid_rows: 'valid rows',
                upload_validation_title: '✓ File Validation Results',
                upload_total_rows: 'Total Rows',
                upload_valid: 'Valid',
                upload_invalid: 'Invalid',
                upload_new_data: 'New Data',
                upload_update_data: 'Updated Data',
                upload_plta_detected: 'Detected PLTA:',
                upload_error_rows: 'rows could not be processed',
                upload_row_prefix: 'Row',
                upload_no_valid: 'No valid data to display.',
                upload_cancel_upload: '✕ Cancel Upload',
                upload_confirm: '✓ Confirm & Import Data',
                upload_rows_suffix: 'rows',
                upload_no_valid_import: 'No valid data to import.',
                upload_overlay_title: 'Processing Import…',
                upload_overlay_msg: 'Please wait, Work Order data is being processed and distributed to all PLTAs.',
                upload_overlay_warning: 'Do not close or refresh this page.',
                upload_confirm_dialog: 'Are you sure you want to import this data into the database?\n\nThis process cannot be undone after confirmation.',
                upload_processing: 'Processing',
                upload_processing_suffix: 'Work Order data rows…',
                upload_col_no_wo_desc: 'Unique Work Order number',
                upload_col_desc_desc: 'WO work description',
                upload_col_worktype_desc: 'CM / EJ / EV / CP / PAM',
                upload_col_status_desc: 'APPR / INPRG / PTWCL / PTWR / WPTW',
                upload_col_assetnum_desc: 'Equipment identifier (e.g. BSGR010078)',
                upload_col_namaasset_desc: 'Equipment name (optional, taken from master if empty)',
                upload_col_reportdate_desc: 'WO report date (optional)',
                upload_distrib_title: 'PLTA Distribution via ASSETNUM',
                upload_distrib_desc: 'The first 4 characters of ASSETNUM determine the target PLTA.',
                upload_distrib_example: 'Example:',
                upload_distrib_arrow: '→ PLTA',
                upload_th_preview_no: '#',
                upload_th_assetnum: 'ASSETNUM',
                upload_th_asset_name: 'Asset Name',
                upload_th_no_wo: 'No WO',
                upload_th_description: 'Description',
                upload_th_worktype: 'Worktype',
                upload_th_wo_status: 'WO Status',
                upload_th_plta: 'PLTA',
                upload_th_op_status: 'Operating Status',
                upload_th_action: 'Action',

                // Upload Result
                result_success_title: 'Work Order Data Successfully Imported',
                result_success_desc: 'has been processed and data has been distributed to all relevant PLTAs.',
                result_upload_again: '↑ Upload Again',
                result_view_dashboard: '⊞ View Dashboard',
                result_summary_title: 'Import Summary',
                result_uploaded_at: 'Uploaded',
                result_done_badge: 'DONE',
                result_total_rows: 'Total Rows',
                result_success_rows: 'Successfully Processed',
                result_failed_rows: 'Validation Failed',
                result_new_rows: 'New Data (INSERT)',
                result_updated_rows: 'Updated Data',
                result_note_label: 'Note:',
                result_note_text: 'Equipment operating status has been automatically updated based on the imported WO data.',
                result_distrib_title: 'Data Distribution to PLTA',
                result_distrib_affected: 'of',
                result_distrib_affected2: 'PLTAs affected',
                result_no_distrib: 'No PLTA distribution recorded.',
                result_th_plta: 'PLTA',
                result_th_wo_count: 'WO Count',
                result_upload_another: '↑ Upload Another File',
                result_go_dashboard: '⊞ View PLTA Dashboard',

                // Equipment Create
                equip_save_btn: 'Save Equipment',
                equip_cancel_btn: 'Cancel',
                equip_select_plta: 'Select PLTA',

                // Guide
                guide_title: 'How to Use',
                guide_tab_upload: 'Upload Power Query',
                guide_tab_upload_cbm: 'Upload CBM Data',
                guide_upload_cbm_html: `
                    <ol>
                        <li>Log in first as CBM.</li>
                        <li>Prepare the test result Excel file (.xlsx or .xls), one file per parameter, for example Vibration.</li>
                        <li>Make sure the equipment names in the Excel file match the registered equipment names.</li>
                        <li>Open Upload CBM Data, choose the file, then click Show Preview.</li>
                        <li>Check the preview. Rows that failed or are marked "auto-selected" need to be checked first.</li>
                        <li>If everything looks right, click Confirm &amp; Import Data, then wait until it finishes and don't refresh the page.</li>
                    </ol>
                    <p>The results show up in each PLTA table right away. Equipment missing from the file shows "Not Measured".</p>`,
                guide_tab_insert: 'Insert Asset CBM',
                guide_upload_html: `
                    <ol>
                        <li>Log in first as SO or CBM.</li>
                        <li>Prepare the Excel file from Power Query (.xlsx or .xls). It must already be filtered and only contain Worktypes CM, EJ, EV, CP, and PAM.</li>
                        <li>Required columns: NO WO, DESCRIPTION, WORKTYPE, STATUS, ASSETNUM.</li>
                        <li>Open Upload WO Data, choose the file, then click Show Preview.</li>
                        <li>Check the validation result. If it looks right, click Confirm &amp; Import Data.</li>
                        <li>Wait until it finishes and don't refresh the page.</li>
                    </ol>
                    <p>Equipment status is set automatically from the WO status. APPR, INPRG, PTWCL, PTWR, and WPTW become Abnormal. CLOSE and COMP become Normal.</p>`,
                guide_insert_html: `
                    <ol>
                        <li>Log in first as CBM.</li>
                        <li>Open Insert Asset CBM, then select the PLTA and unit (pick from the list or type a new one).</li>
                        <li>Fill in System and Equipment. KKS can be left empty.</li>
                        <li>ASSETNUM is filled in automatically from the PLTA, unit, and sequence number. Change it if needed.</li>
                        <li>Fill in the name used in the Excel file if it differs from the equipment name (separate with commas), then tick the applicable Parameters.</li>
                        <li>Click Save asset.</li>
                    </ol>
                    <p>Insert is only for adding a new asset. If the asset is already registered, go straight to Upload. The first 4 characters of ASSETNUM are the PLTA code, so make sure it matches the selected PLTA. Unticked parameters show "-" in the PLTA table.</p>`,

                // Repair Submission & Approval (Reviewer -> SO)
                repair_propose_btn: 'Submit Repair',
                repair_propose_btn_title: 'Submit equipment repair report to SO/CBM',
                repair_propose_detail_btn: 'Submit Equipment Repair',
                repair_waiting_so: '⏳ Pending SO',
                repair_waiting_so_title: 'Repair submission is pending SO approval',
                repair_waiting_so_detail: '⏳ Repair submission is pending SO approval',
                repair_modal_close: 'Close submission form',
                repair_modal_eyebrow: 'REPAIR FOLLOW-UP SUBMISSION',
                repair_modal_title: 'New Submission Form',
                repair_initial_status: 'Initial Status',
                repair_label_submitter_name: 'Submitter Name',
                repair_ph_submitter_name: 'Enter your full name',
                repair_label_repair_date: 'Repair Date',
                repair_label_submitter_div: 'Submitting Department',
                repair_opt_select_submitter_div: '-- Select Submitting Department --',
                repair_label_target_div: 'Recipient Department',
                repair_opt_select_target_div: '-- Select Recipient Department --',
                repair_label_proposed_status: 'Proposed Status',
                repair_label_comment: 'Repair Description',
                repair_ph_comment: 'Describe the equipment condition, repair actions performed, inspection results, and other supporting details...',
                repair_form_note: 'This submission does not immediately change the equipment status in the system. Data changes are only applied after verification and approval by SO.',
                repair_submit_btn: 'Submit Request',
                repair_submitting: 'Submitting...',
                repair_submit_success: 'Submission Sent Successfully',
                repair_err_invalid_endpoint: 'Invalid submission endpoint.',
                repair_err_incomplete: 'Submission data is incomplete or invalid.',
                repair_err_submit_failed: 'Failed to submit repair request.',
                repair_err_generic: 'An error occurred while submitting the request.',
                repair_val_name_required: 'Submitter name is required (minimum 2 characters).',
                repair_val_date_required: 'Repair date is required.',
                repair_val_sub_div_required: 'Submitting department is required.',
                repair_val_target_div_required: 'Recipient department is required.',
                repair_val_comment_required: 'Repair description is required (minimum 5 characters).',

                // SO Inbox & Room Chat
                repair_page_title: 'Equipment Repair Submissions',
                repair_inbox_title: 'New Submissions Inbox',
                repair_pending_badge: '{n} Pending',
                repair_search_placeholder: 'Search PLTA, equipment, ASSETNUM, submitter...',
                repair_filter_all_targets: 'All Recipients',
                repair_filter_target_so: 'Recipient: SO',
                repair_filter_target_cbm: 'Recipient: CBM',
                repair_tab_all: 'All',
                repair_tab_pending: 'Pending Approval',
                repair_tab_approved: 'Approved',
                repair_tab_declined: 'Declined',
                repair_open_plta: 'Open PLTA ↗',
                repair_readonly_note: 'SO verifies each submission using the <strong>Approve</strong> or <strong>Decline</strong> buttons. Submissions cannot be manually edited or replied to.',
                repair_empty_list: 'No Submissions Yet',
                repair_empty_filtered: 'No submissions match the selected filter.',
                repair_empty_pane_title: 'No Submission Selected',
                repair_empty_pane_desc: 'Select a submission from the left list to view conversation details and perform verification.',
                repair_thread_pending_count: '{n} Pending',
                repair_status_pending_pill: 'Pending Approval',
                repair_status_approved_pill: 'Approved',
                repair_status_declined_pill: 'Declined',
                repair_target_short: 'Recipient: {target}',
                repair_current_status: 'Current Status: {status}',
                repair_history_divider: 'Repair Submission History ({n})',
                repair_sender_div_badge: 'Submitting Dept: {div}',
                repair_target_div_badge: 'Recipient Dept: {div}',
                repair_meta_plta: 'PLTA',
                repair_meta_equipment: 'Equipment',
                repair_meta_repair_date: 'Repair Date',
                repair_meta_status_change: 'Status Change',
                repair_received_at: 'Received by system: {time}',
                repair_btn_approve: '✓ Approve',
                repair_btn_decline: '✕ Decline',
                repair_out_approved: '✓ Approved — Equipment data updated to {status}',
                repair_out_declined: '✕ Declined — Primary equipment status unchanged',
                repair_processed_by: 'Processed by: {actor} • {time}',
                repair_confirm_approve_title: 'Confirm Approval for Submission #{id}',
                repair_confirm_approve_desc: 'Approve submission from {name}? Status of {equipment} ({assetnum}) will be updated from {initial} to {proposed}, the repair description will be saved to WO details, and Report Date will be updated to the submission received date.',
                repair_confirm_approve_btn: '✓ Yes, Approve',
                repair_confirm_decline_title: 'Confirm Decline for Submission #{id}',
                repair_confirm_decline_desc: 'Decline submission from {name}? The equipment status, description, and report date in the main database will remain unchanged, and the submission will be archived as Declined.',
                repair_confirm_decline_btn: '✕ Yes, Decline',
                repair_toast_process_failed: 'Failed to process submission.',
                repair_toast_process_error: 'An error occurred while processing the submission.',
                repair_toast_processed: 'Decision saved successfully.',
            },
        };

        // ============================================================
        // I18N ENGINE
        // ============================================================
        (function () {
            function getLang() {
                return localStorage.getItem('sigap-lang') === 'en' ? 'en' : 'id';
            }

            function t(key) {
                const lang = getLang();
                return (window.SIGAP_I18N[lang] && window.SIGAP_I18N[lang][key]) || key;
            }

            function fmt(key, vars) {
                let str = t(key);
                if (vars && typeof vars === 'object') {
                    Object.keys(vars).forEach(function (k) {
                        str = str.split('{' + k + '}').join(String(vars[k]));
                    });
                }
                return str;
            }

            window.SIGAP_GET_LANG = getLang;
            window.SIGAP_T = t;
            window.SIGAP_FMT = fmt;

            function applyLang(lang) {
                // Update html attributes
                document.documentElement.dataset.lang = lang;
                document.documentElement.lang = lang;

                // Update label toggle
                const toggleLabel = document.getElementById('lang-toggle-label');
                const toggleBtn   = document.getElementById('lang-toggle');
                if (toggleLabel) { toggleLabel.textContent = lang === 'en' ? 'ID' : 'EN'; }
                if (toggleBtn) {
                    const switchLabel = lang === 'en' ? t('lang_switch') : t('lang_switch');
                    toggleBtn.setAttribute('aria-label', window.SIGAP_I18N[lang].lang_switch);
                    toggleBtn.setAttribute('title', window.SIGAP_I18N[lang].lang_switch);
                }

                // Apply data-i18n (innerHTML)
                document.querySelectorAll('[data-i18n]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n');
                    const val = window.SIGAP_I18N[lang] && window.SIGAP_I18N[lang][key];
                    if (val !== undefined) {
                        el.innerHTML = val;
                    }
                });

                // Apply data-i18n-title (title + aria-label for icon buttons)
                document.querySelectorAll('[data-i18n-title]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n-title');
                    const val = window.SIGAP_I18N[lang] && window.SIGAP_I18N[lang][key];
                    if (val !== undefined) {
                        el.setAttribute('title', val);
                        el.setAttribute('aria-label', val);
                    }
                });

                // Apply data-i18n-aria (aria-label only)
                document.querySelectorAll('[data-i18n-aria]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n-aria');
                    const val = window.SIGAP_I18N[lang] && window.SIGAP_I18N[lang][key];
                    if (val !== undefined) {
                        el.setAttribute('aria-label', val);
                    }
                });

                // Apply data-i18n-placeholder
                document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n-placeholder');
                    const val = window.SIGAP_I18N[lang] && window.SIGAP_I18N[lang][key];
                    if (val !== undefined) {
                        el.setAttribute('placeholder', val);
                    }
                });

                // Update clock locale
                if (window.SIGAP_CLOCK_LOCALE !== undefined) {
                    window.SIGAP_CLOCK_LOCALE = lang === 'en' ? 'en-US' : 'id-ID';
                }

                // Dispatch event so other scripts can hook into lang changes
                document.dispatchEvent(new CustomEvent('sigap:langchange', { detail: { lang: lang } }));
            }

            // Init on page load
            const initialLang = getLang();
            applyLang(initialLang);

            // Toggle button
            const langToggle = document.getElementById('lang-toggle');
            if (langToggle) {
                langToggle.addEventListener('click', function () {
                    const next = getLang() === 'en' ? 'id' : 'en';
                    localStorage.setItem('sigap-lang', next);
                    applyLang(next);
                });
            }

            window.SIGAP_APPLY_LANG = applyLang;
        })();

        // ============================================================
        // THEME TOGGLE
        // ============================================================
        const themeToggle = document.getElementById('theme-toggle');
        const updateThemeToggle = function () {
            const isDark = document.documentElement.dataset.theme === 'dark';
            const lang = localStorage.getItem('sigap-lang') === 'en' ? 'en' : 'id';
            const darkLabel  = window.SIGAP_I18N[lang].theme_dark;
            const lightLabel = window.SIGAP_I18N[lang].theme_light;
            if (!themeToggle) { return; }
            themeToggle.setAttribute('aria-label', isDark ? lightLabel : darkLabel);
            themeToggle.setAttribute('title', isDark ? lightLabel : darkLabel);
        };
        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                document.documentElement.dataset.theme = nextTheme;
                localStorage.setItem('sigap-theme', nextTheme);
                updateThemeToggle();
            });
            updateThemeToggle();
        }
        // Re-apply theme toggle labels on lang change
        document.addEventListener('sigap:langchange', function () {
            updateThemeToggle();
        });

        // ============================================================
        // SIDEBAR NAVIGATION TOGGLE
        // ============================================================
        (function () {
            const wrapper = document.querySelector('.app-wrapper');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
            const sidebarLinks = document.querySelectorAll('.sidebar-nav-item');

            if (!wrapper || !sidebarToggle) { return; }

            function setSidebarOpen(isOpen) {
                wrapper.classList.toggle('sidebar-collapsed', !isOpen);
                sidebarToggle.setAttribute('aria-expanded', String(isOpen));
                sidebarToggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
                sidebarToggle.setAttribute('title', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
                if (sidebarOverlay) {
                    sidebarOverlay.setAttribute('aria-hidden', String(!isOpen));
                }
                document.body.classList.toggle('sidebar-open', isOpen && window.innerWidth <= 900);
            }

            sidebarToggle.addEventListener('click', function () {
                setSidebarOpen(wrapper.classList.contains('sidebar-collapsed'));
            });

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function () { setSidebarOpen(false); });
            }

            sidebarLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 900) { setSidebarOpen(false); }
                });
            });

            setSidebarOpen(window.innerWidth > 900);

            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) { document.body.classList.remove('sidebar-open'); }
            });
        })();

        // ============================================================
        // LIVE CLOCK
        // ============================================================
        window.SIGAP_CLOCK_LOCALE = localStorage.getItem('sigap-lang') === 'en' ? 'en-US' : 'id-ID';

        function updateClock() {
            const now = new Date();
            const locale = window.SIGAP_CLOCK_LOCALE || 'id-ID';
            const dateOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const dateEl = document.getElementById('current-date');
            const timeEl = document.getElementById('current-time');
            if (dateEl) { dateEl.textContent = now.toLocaleDateString(locale, dateOptions); }
            if (timeEl) { timeEl.textContent = now.toLocaleTimeString(locale, timeOptions).replace(/\./g, ':'); }

            const fullOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const liveClockEls = document.querySelectorAll('[data-live-clock]');
            liveClockEls.forEach(function (el) {
                el.textContent = now.toLocaleString(locale, fullOptions).replace(/\./g, ':').replace(',', ' ·');
            });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Update clock locale on lang change
        document.addEventListener('sigap:langchange', function (e) {
            window.SIGAP_CLOCK_LOCALE = e.detail.lang === 'en' ? 'en-US' : 'id-ID';
        });

        // ============================================================
        // STATUS SELECT DYNAMIC STYLING
        // ============================================================
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('status-select')) {
                const select = e.target;
                select.classList.remove('normal-select', 'abnormal-select', 'notready-select');
                const val = select.value;
                if (val === 'Normal') { select.classList.add('normal-select'); }
                if (val === 'Abnormal') { select.classList.add('abnormal-select'); }
                if (val === 'Not Ready') { select.classList.add('notready-select'); }
            }
        });

        // ============================================================
        // AUTH GATE — intercept protected nav links untuk guest
        // ============================================================
        (function () {
            const backdrop  = document.getElementById('auth-modal-backdrop');
            if (!backdrop) { return; }

            const closeBtn  = document.getElementById('auth-modal-close');
            const cancelBtn = document.getElementById('auth-modal-cancel-btn');
            const featureName = document.getElementById('auth-modal-feature-name');

            function openModal(featureLabel) {
                if (featureName) { featureName.textContent = featureLabel; }
                backdrop.classList.add('is-open');
                document.body.style.overflow = 'hidden';
                document.getElementById('auth-modal-close').focus();
            }

            function closeModal() {
                backdrop.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('[data-requires-auth]').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    openModal(el.dataset.feature || 'Fitur Ini');
                });
            });

            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) { closeModal(); }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && backdrop.classList.contains('is-open')) { closeModal(); }
            });
        })();

        // ============================================================
        // MODAL CARA PENGGUNAAN
        // ============================================================
        (function () {
            const openBtn  = document.getElementById('guide-open');
            const backdrop = document.getElementById('guide-backdrop');
            if (!openBtn || !backdrop) { return; }

            const open  = function () {
                backdrop.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            };
            const close = function () {
                backdrop.classList.remove('is-open');
                document.body.style.overflow = '';
            };

            openBtn.addEventListener('click', open);
            document.getElementById('guide-close').addEventListener('click', close);

            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) { close(); }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && backdrop.classList.contains('is-open')) { close(); }
            });

            document.querySelectorAll('[data-guide-tab]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    document.querySelectorAll('.guide-tab').forEach(function (t) { t.classList.remove('active'); });
                    document.querySelectorAll('.guide-pane').forEach(function (p) { p.classList.remove('active'); });
                    tab.classList.add('active');
                    document.getElementById('guide-pane-' + tab.dataset.guideTab).classList.add('active');
                });
            });
        })();

        @if ($canReviewRepairs ?? false)
        // ============================================================
        // SO NOTIFICATION BADGE UPDATER & POLLING
        // ============================================================
        (function () {
            window.SIGAP_UPDATE_NOTIF_BADGE = function (count) {
                const n = Math.max(0, Number(count) || 0);
                const text = n > 99 ? '99+' : String(n);
                document.querySelectorAll('[data-repair-count-badge]').forEach(function (el) {
                    el.dataset.count = String(n);
                    el.textContent = text;
                    el.classList.toggle('is-visible', n > 0);
                    el.setAttribute('aria-label', window.SIGAP_FMT('notif_pending_aria', { n: n }));
                });
            };

            document.addEventListener('sigap:langchange', function () {
                document.querySelectorAll('[data-repair-count-badge]').forEach(function (el) {
                    const n = Math.max(0, Number(el.dataset.count || el.textContent) || 0);
                    el.setAttribute('aria-label', window.SIGAP_FMT('notif_pending_aria', { n: n }));
                });
            });

            const pollUrl = '{{ route('repair-submissions.pending-count') }}';
            setInterval(function () {
                if (document.hidden) { return; }
                fetch(pollUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (data) {
                        if (data && typeof data.pending_count === 'number') {
                            window.SIGAP_UPDATE_NOTIF_BADGE(data.pending_count);
                        }
                    })
                    .catch(function () {});
            }, 20000);
        })();
        @endif
    </script>

    @if ($canSendCbmReminder ?? false)
        <div class="cbm-rem-modal" id="cbm-rem-modal" hidden>
            <div class="cbm-rem-card" role="dialog" aria-modal="true" aria-labelledby="cbm-rem-title">
                <button type="button" class="cbm-rem-close" id="cbm-rem-close" aria-label="Tutup">&times;</button>
                <div class="cbm-rem-eyebrow">Pengingat untuk bagian CBM</div>
                <h2 class="cbm-rem-title" id="cbm-rem-title">Kirim Pengingat ke CBM</h2>

                <form id="cbm-rem-form" novalidate action="{{ route('cbm-reminders.store') }}">
                    <div class="cbm-rem-grid">
                        <div class="cbm-rem-field full" data-field="plta_id">
                            <label for="cbm-rem-plta">PLTA <span class="req">*</span></label>
                            <select id="cbm-rem-plta" name="plta_id">
                                <option value="">-- Pilih PLTA --</option>
                                @foreach ($pltaList as $p)
                                    <option value="{{ $p->id }}" @selected(request()->route('slug') === $p->slug)>{{ $p->nama_plta }}</option>
                                @endforeach
                            </select>
                            <div class="err"></div>
                        </div>
                        <div class="cbm-rem-field" data-field="submitted_by_name">
                            <label for="cbm-rem-name">Nama Penginput <span class="req">*</span></label>
                            <input type="text" id="cbm-rem-name" name="submitted_by_name" maxlength="100"
                                placeholder="Masukkan nama lengkap Anda" autocomplete="name">
                            <div class="err"></div>
                        </div>
                        <div class="cbm-rem-field" data-field="submitted_by_division">
                            <label for="cbm-rem-division">Bagian Penginput <span class="req">*</span></label>
                            <input type="text" id="cbm-rem-division" name="submitted_by_division" maxlength="50"
                                placeholder="Contoh: Operasi, Mekanik, Elektrik">
                            <div class="err"></div>
                        </div>
                        <div class="cbm-rem-field full" data-field="parameter">
                            <label for="cbm-rem-parameter">Parameter (opsional)</label>
                            <select id="cbm-rem-parameter" name="parameter">
                                <option value="">Semua parameter</option>
                                @foreach (\App\Services\CbmEquipmentService::PARAMETERS as $key => $nama)
                                    <option value="{{ $key }}">{{ $nama }}</option>
                                @endforeach
                            </select>
                            <div class="err"></div>
                        </div>
                        <div class="cbm-rem-field full" data-field="message">
                            <label for="cbm-rem-message">Pesan <span class="req">*</span></label>
                            <textarea id="cbm-rem-message" name="message" maxlength="2000">Pembaruan pengujian CBM sudah tersedia di Maximo, harap update data terbaru.</textarea>
                            <div class="err"></div>
                        </div>
                    </div>

                    <div class="cbm-rem-note">
                        Pengingat ini tidak mengubah data apa pun di sistem. Bagian CBM akan membalas apakah data akan diperbarui.
                    </div>
                    <div class="cbm-rem-error" id="cbm-rem-error" role="alert"></div>

                    <div class="cbm-rem-actions">
                        <button type="button" class="btn btn-secondary btn-sm" id="cbm-rem-cancel">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="cbm-rem-submit">Kirim Pengingat</button>
                    </div>
                </form>
            </div>
        </div>
        <div id="cbm-rem-toast" role="status" aria-live="polite"></div>
    @endif

    <style>
        button.sidebar-nav-button { width: 100%; background: none; border: 0; text-align: left; font-family: inherit; cursor: pointer; }
    
        /* modal kirim pengingat */
        .cbm-rem-modal[hidden] { display: none; }
        .cbm-rem-modal { position: fixed; inset: 0; z-index: 10000; display: grid; place-items: center; padding: 20px; background: rgba(15, 23, 42, .56); overflow-y: auto; }
        .cbm-rem-card { position: relative; width: min(620px, 100%); padding: 24px 26px; background: var(--bg-surface, #fff); color: var(--text-primary, #0F172A); border: 1px solid var(--border-color, #E2E8F0); border-radius: 16px; box-shadow: 0 24px 60px rgba(15, 23, 42, .3); }
        .cbm-rem-close { position: absolute; top: 14px; right: 16px; background: none; border: 0; font-size: 24px; line-height: 1; color: var(--text-muted, #64748B); cursor: pointer; }
        .cbm-rem-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--color-accent, #0066CC); }
        .cbm-rem-title { margin: 4px 0 16px; font-size: 20px; font-weight: 700; }
        .cbm-rem-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 14px; }
        .cbm-rem-field.full { grid-column: 1 / -1; }
        .cbm-rem-field label { display: block; margin-bottom: 5px; font-size: 12.5px; font-weight: 600; color: var(--text-secondary, #475569); }
        .cbm-rem-field .req { color: #DC2626; }
        .cbm-rem-field input, .cbm-rem-field select, .cbm-rem-field textarea { width: 100%; padding: 9px 11px; font: inherit; font-size: 14px; border: 1px solid var(--border-color, #CBD5E1); border-radius: 9px; background: var(--bg-surface, #fff); color: var(--text-primary, #0F172A); }
        .cbm-rem-field textarea { min-height: 96px; resize: vertical; }
        .cbm-rem-field .err { display: none; margin-top: 4px; font-size: 12px; color: #DC2626; }
        .cbm-rem-field.has-error .err { display: block; }
        .cbm-rem-field.has-error input, .cbm-rem-field.has-error select, .cbm-rem-field.has-error textarea { border-color: #DC2626; }
        .cbm-rem-note { margin-top: 14px; padding: 10px 12px; font-size: 12.5px; line-height: 1.5; border-radius: 9px; background: rgba(0, 102, 204, .08); border: 1px solid rgba(0, 102, 204, .2); color: var(--text-secondary, #334155); }
        .cbm-rem-error { display: none; margin-top: 12px; padding: 9px 12px; font-size: 13px; border-radius: 9px; color: #991B1B; background: #FEE2E2; }
        .cbm-rem-error.show { display: block; }
        .cbm-rem-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        #cbm-rem-toast { position: fixed; bottom: 24px; right: 24px; z-index: 10001; padding: 10px 18px; font-size: 13px; font-weight: 600; color: #fff; background: #16A34A; border-radius: 10px; opacity: 0; transition: opacity .2s ease; pointer-events: none; }
        #cbm-rem-toast.show { opacity: 1; }
        @media (max-width: 560px) { .cbm-rem-grid { grid-template-columns: 1fr; } }
    
        /* tambahan inbox */
        .cbm-pane { display: flex; flex-direction: column; gap: 18px; }
        .cbm-param-chip { padding: 2px 8px; font-size: 11px; font-weight: 600; border-radius: 999px; background: rgba(0, 102, 204, .1); color: var(--color-accent, #0066CC); }
        .cbm-reply-box { margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--border-color, #E2E8F0); }
        .cbm-reply-box label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; color: var(--text-secondary, #475569); }
        .cbm-reply-box textarea { width: 100%; min-height: 62px; padding: 8px 10px; resize: none; font: inherit; font-size: 13px; border: 1px solid var(--border-color, #CBD5E1); border-radius: 8px; background: var(--bg-surface, #fff); color: var(--text-primary, #0F172A); }
        .wa-bubble-out.not-needed { background: #F1F5F9; color: #334155; }
        .cbm-btn-neutral { height: 34px; padding: 0 14px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid var(--border-color, #CBD5E1); border-radius: 8px; background: var(--bg-surface, #fff); color: var(--text-primary, #334155); }
        .cbm-reply-note { margin-top: 6px; font-size: 12.5px; }
    
        [data-theme="dark"] .wa-bubble-out.not-needed { background: #1E293B; color: #CBD5E1; }
        [data-theme="dark"] .cbm-rem-error { background: #450A0A; color: #FECACA; }
        [data-theme="dark"] .cbm-param-chip { background: rgba(96, 165, 250, .18); color: #93C5FD; }
    </style>
    <script>
    (function () {
        var csrf = document.querySelector('meta[name="csrf-token"]');
        csrf = csrf ? csrf.getAttribute('content') : '';
    
        // modal kirim pengingat
        var modal = document.getElementById('cbm-rem-modal');
    
        if (modal) {
            var form = document.getElementById('cbm-rem-form');
            var tombolKirim = document.getElementById('cbm-rem-submit');
            var kotakError = document.getElementById('cbm-rem-error');
            var toast = document.getElementById('cbm-rem-toast');
            var pesanAwal = form.message.value;
    
            function bersihkanError() {
                kotakError.classList.remove('show');
                kotakError.textContent = '';
                form.querySelectorAll('.cbm-rem-field').forEach(function (f) {
                    f.classList.remove('has-error');
                    f.querySelector('.err').textContent = '';
                });
            }
    
            function tutupModal() {
                modal.hidden = true;
                document.body.style.overflow = '';
            }
    
            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-cbm-reminder-open]')) {
                    e.preventDefault();
                    bersihkanError();
                    modal.hidden = false;
                    document.body.style.overflow = 'hidden';
                }
            });
            document.getElementById('cbm-rem-close').addEventListener('click', tutupModal);
            document.getElementById('cbm-rem-cancel').addEventListener('click', tutupModal);
            modal.addEventListener('mousedown', function (e) { if (e.target === modal) { tutupModal(); } });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.hidden) { tutupModal(); }
            });
    
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                bersihkanError();
                tombolKirim.disabled = true;
    
                try {
                    var res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            plta_id: form.plta_id.value,
                            parameter: form.parameter.value || null,
                            submitted_by_name: form.submitted_by_name.value,
                            submitted_by_division: form.submitted_by_division.value,
                            message: form.message.value
                        })
                    });
                    var data = await res.json().catch(function () { return {}; });
    
                    if (res.ok && data.success) {
                        tutupModal();
                        form.message.value = pesanAwal;
                        form.parameter.value = '';
                        toast.textContent = data.message;
                        toast.classList.add('show');
                        setTimeout(function () { toast.classList.remove('show'); }, 3500);
                        return;
                    }
    
                    if (res.status === 422 && data.errors) {
                        Object.keys(data.errors).forEach(function (nama) {
                            var wrap = form.querySelector('[data-field="' + nama + '"]');
                            if (wrap) {
                                wrap.classList.add('has-error');
                                wrap.querySelector('.err').textContent = data.errors[nama][0];
                            }
                        });
                        return;
                    }
    
                    kotakError.textContent = data.message || 'Gagal mengirim pengingat, coba lagi.';
                    kotakError.classList.add('show');
                } catch (err) {
                    kotakError.textContent = 'Koneksi bermasalah, coba lagi.';
                    kotakError.classList.add('show');
                } finally {
                    tombolKirim.disabled = false;
                }
            });
        }
    
        // badge jumlah pengingat di sidebar
        var badges = document.querySelectorAll('[data-reminder-count-badge]');
    
        if (badges.length) {
            setInterval(function () {
                if (document.hidden) { return; }
                fetch(badges[0].dataset.pollUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (data) {
                        if (!data) { return; }
                        var n = data.pending_count;
                        badges.forEach(function (badge) {
                            badge.textContent = n > 99 ? '99+' : n;
                            badge.classList.toggle('is-visible', n > 0);
                        });
                    })
                    .catch(function () {});
            }, 20000);
        }
    })();
    </script>

    @yield('scripts')
</body>

</html>