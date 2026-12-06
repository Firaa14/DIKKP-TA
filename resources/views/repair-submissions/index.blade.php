@extends('layouts.app')

@section('title', 'Pengajuan Perbaikan Equipment')

@section('page-title')
    <span data-i18n="repair_page_title">Pengajuan Perbaikan Equipment</span>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-i18n="nav_dashboard">Dashboard</a></li>
    <li class="breadcrumb-item" data-i18n="nav_repair_submissions">Pengajuan Perbaikan</li>
@endsection

@push('styles')
<style>
    .wa-inbox-shell {
        display: grid;
        grid-template-columns: 360px minmax(0, 1fr);
        height: calc(100vh - 128px);
        min-height: 540px;
        background: var(--bg-surface, #FFFFFF);
        border: 1px solid var(--border-color, #E2E8F0);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: var(--shadow-card);
    }

    /* ── Left Sidebar (Daftar Thread) ─────────────────────────────── */
    .wa-sidebar {
        display: flex;
        flex-direction: column;
        border-right: 1px solid var(--border-color, #E2E8F0);
        background: var(--bg-surface, #FFFFFF);
        min-height: 0;
    }

    .wa-sidebar-header {
        padding: 14px 16px 10px;
        border-bottom: 1px solid var(--border-color, #E2E8F0);
        background: var(--bg-surface-2, #F8FAFC);
    }

    .wa-sidebar-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .wa-sidebar-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary, #172033);
    }

    .wa-pending-summary {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(239, 68, 68, 0.12);
        color: #DC2626;
    }

    .wa-search-row {
        display: flex;
        gap: 8px;
        margin-bottom: 10px;
    }

    .wa-search-input {
        flex: 1;
        min-width: 0;
        height: 34px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1px solid var(--border-color, #CBD5E1);
        background: var(--bg-surface, #FFFFFF);
        color: var(--text-primary, #172033);
        font-size: 12.5px;
        font-family: inherit;
    }

    .wa-target-select {
        width: 116px;
        height: 34px;
        padding: 0 8px;
        border-radius: 8px;
        border: 1px solid var(--border-color, #CBD5E1);
        background: var(--bg-surface, #FFFFFF);
        color: var(--text-primary, #172033);
        font-size: 12px;
        font-family: inherit;
    }

    .wa-filter-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .wa-filter-tab {
        border: 1px solid var(--border-color, #CBD5E1);
        background: var(--bg-surface, #FFFFFF);
        color: var(--text-secondary, #475569);
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .wa-filter-tab.is-active {
        background: var(--color-accent, #0066CC);
        border-color: var(--color-accent, #0066CC);
        color: #FFFFFF;
    }

    .wa-thread-list {
        flex: 1;
        overflow-y: auto;
        min-height: 0;
    }

    .wa-thread-item {
        width: 100%;
        text-align: left;
        border: 0;
        border-bottom: 1px solid var(--border-color, #E2E8F0);
        background: transparent;
        padding: 12px 14px;
        display: flex;
        gap: 11px;
        align-items: flex-start;
        cursor: pointer;
        font-family: inherit;
        transition: background-color 0.15s ease;
    }

    .wa-thread-item:hover {
        background: var(--bg-surface-2, #F1F5F9);
    }

    .wa-thread-item.is-selected {
        background: rgba(0, 102, 204, 0.09);
        border-left: 3px solid var(--color-accent, #0066CC);
        padding-left: 11px;
    }

    .wa-thread-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0066CC, #0E4D92);
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
    }

    .wa-thread-avatar-dot {
        position: absolute;
        top: -1px;
        right: -1px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #EF4444;
        border: 2px solid var(--bg-surface, #FFFFFF);
    }

    .wa-thread-body {
        flex: 1;
        min-width: 0;
    }

    .wa-thread-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 6px;
        margin-bottom: 2px;
    }

    .wa-thread-eq {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-primary, #0F172A);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .wa-thread-time {
        font-size: 10.5px;
        color: var(--text-muted, #64748B);
        white-space: nowrap;
    }

    .wa-thread-sub {
        font-size: 11px;
        color: var(--color-accent, #0066CC);
        font-weight: 600;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .wa-thread-preview {
        font-size: 11.5px;
        color: var(--text-secondary, #475569);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 5px;
    }

    .wa-thread-badges {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .wa-mini-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
    }

    .wa-mini-badge.pending { background: #FEF3C7; color: #92400E; }
    .wa-mini-badge.approved { background: #DCFCE7; color: #166534; }
    .wa-mini-badge.declined { background: #FEE2E2; color: #991B1B; }
    .wa-mini-badge.target { background: rgba(0, 102, 204, 0.12); color: var(--color-accent, #0066CC); }

    /* ── Right Chat Pane ──────────────────────────────────────────── */
    .wa-chat-pane {
        display: flex;
        flex-direction: column;
        min-height: 0;
        background: #EFEAE2;
    }

    [data-theme="dark"] .wa-chat-pane {
        background: #0B141A;
    }

    .wa-chat-header {
        padding: 12px 18px;
        background: var(--bg-surface-2, #F8FAFC);
        border-bottom: 1px solid var(--border-color, #E2E8F0);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .wa-chat-header-info h2 {
        margin: 0;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--text-primary, #0F172A);
    }

    .wa-chat-header-meta {
        margin-top: 2px;
        font-size: 11.5px;
        color: var(--text-muted, #64748B);
    }

    .wa-chat-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .wa-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-height: 0;
        background-image: radial-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px);
        background-size: 18px 18px;
    }

    [data-theme="dark"] .wa-chat-messages {
        background-image: radial-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px);
    }

    .wa-date-divider {
        align-self: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }

    [data-theme="dark"] .wa-date-divider {
        background: #182229;
        color: #94A3B8;
    }

    .wa-msg-pair {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    /* Incoming Bubble (Reviewer) */
    .wa-bubble-in {
        align-self: flex-start;
        max-width: min(680px, 92%);
        background: #FFFFFF;
        color: #0F172A;
        border-radius: 0 14px 14px 14px;
        padding: 14px 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
        border: 1px solid rgba(15, 23, 42, 0.06);
        position: relative;
    }

    [data-theme="dark"] .wa-bubble-in {
        background: #202C33;
        color: #E9EDEF;
        border-color: rgba(255, 255, 255, 0.06);
    }

    .wa-bubble-sender-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    .wa-sender-identity {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .wa-sender-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #0066CC;
    }

    [data-theme="dark"] .wa-sender-name {
        color: #53BDEB;
    }

    .wa-div-tag {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
    }

    .wa-target-tag {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        background: #F1F5F9;
        color: #334155;
        border: 1px solid #CBD5E1;
    }

    [data-theme="dark"] .wa-div-tag {
        background: rgba(83, 189, 235, 0.14);
        color: #7DD3FC;
        border-color: rgba(83, 189, 235, 0.28);
    }

    [data-theme="dark"] .wa-target-tag {
        background: rgba(255, 255, 255, 0.08);
        color: #CBD5E1;
        border-color: rgba(255, 255, 255, 0.14);
    }

    .wa-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 12px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        margin-bottom: 10px;
        font-size: 12px;
    }

    [data-theme="dark"] .wa-meta-grid {
        background: #111B21;
        border-color: rgba(255, 255, 255, 0.08);
    }

    .wa-meta-cell span {
        display: block;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748B;
        margin-bottom: 2px;
    }

    [data-theme="dark"] .wa-meta-cell span {
        color: #8696A0;
    }

    .wa-meta-cell strong {
        font-size: 12px;
        color: inherit;
    }

    .wa-status-flow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .wa-status-pill {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .wa-status-pill.normal { background: #DCFCE7; color: #166534; }
    .wa-status-pill.abnormal { background: #FEF3C7; color: #92400E; }
    .wa-status-pill.not-ready { background: #FEE2E2; color: #991B1B; }

    .wa-comment-box {
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-line;
        margin-bottom: 10px;
    }

    .wa-bubble-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 8px;
        border-top: 1px dashed rgba(100, 116, 139, 0.25);
        font-size: 11px;
        color: #64748B;
    }

    [data-theme="dark"] .wa-bubble-footer {
        color: #8696A0;
    }

    .wa-decision-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
    }

    .wa-btn-approve,
    .wa-btn-decline {
        border: 0;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: transform 0.14s ease, opacity 0.14s ease;
    }

    .wa-btn-approve {
        background: #16A34A;
        color: #FFFFFF;
    }

    .wa-btn-approve:hover:not(:disabled) {
        background: #15803D;
        transform: translateY(-1px);
    }

    .wa-btn-decline {
        background: #DC2626;
        color: #FFFFFF;
    }

    .wa-btn-decline:hover:not(:disabled) {
        background: #B91C1C;
        transform: translateY(-1px);
    }

    .wa-btn-approve:disabled,
    .wa-btn-decline:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Outgoing Decision Bubble (SO) */
    .wa-bubble-out {
        align-self: flex-end;
        max-width: min(460px, 88%);
        border-radius: 14px 0 14px 14px;
        padding: 10px 14px;
        font-size: 12.5px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
    }

    .wa-bubble-out.approved {
        background: #D9FDD3;
        color: #111B21;
    }

    .wa-bubble-out.declined {
        background: #FEE2E2;
        color: #7F1D1D;
    }

    [data-theme="dark"] .wa-bubble-out.approved {
        background: #005C4B;
        color: #E9EDEF;
    }

    [data-theme="dark"] .wa-bubble-out.declined {
        background: #5C1D24;
        color: #FEE2E2;
    }

    .wa-bubble-out-title {
        font-weight: 700;
        margin-bottom: 3px;
    }

    .wa-bubble-out-meta {
        font-size: 11px;
        opacity: 0.85;
    }

    .wa-chat-readonly-note {
        padding: 10px 18px;
        background: var(--bg-surface-2, #F8FAFC);
        border-top: 1px solid var(--border-color, #E2E8F0);
        font-size: 11.5px;
        color: var(--text-muted, #64748B);
        text-align: center;
    }

    .wa-empty-pane {
        margin: auto;
        text-align: center;
        padding: 32px;
        max-width: 380px;
        color: var(--text-muted, #64748B);
    }

    .wa-empty-pane-icon {
        font-size: 36px;
        margin-bottom: 10px;
    }

    /* Confirmation Modal */
    .wa-confirm-modal[hidden] { display: none; }
    .wa-confirm-modal {
        position: fixed;
        inset: 0;
        z-index: 10000;
        display: grid;
        place-items: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.56);
    }
    .wa-confirm-card {
        width: min(440px, 100%);
        background: var(--bg-surface, #FFFFFF);
        color: var(--text-primary, #0F172A);
        border: 1px solid var(--border-color, #E2E8F0);
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.26);
    }
    .wa-confirm-card h3 {
        margin: 0 0 8px;
        font-size: 16px;
    }
    .wa-confirm-card p {
        margin: 0 0 18px;
        font-size: 13px;
        color: var(--text-secondary, #475569);
        line-height: 1.55;
    }
    .wa-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    #wa-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 10001;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #FFFFFF;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.22);
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 0.2s ease, transform 0.2s ease;
        pointer-events: none;
    }
    #wa-toast.show { opacity: 1; transform: translateY(0); }
    #wa-toast.success { background: #16A34A; }
    #wa-toast.error { background: #DC2626; }

    @media (max-width: 960px) {
        .wa-inbox-shell {
            grid-template-columns: 1fr;
            height: auto;
            min-height: 620px;
        }
        .wa-sidebar {
            max-height: 320px;
            border-right: 0;
            border-bottom: 1px solid var(--border-color, #E2E8F0);
        }
        .wa-meta-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="wa-inbox-shell" id="wa-inbox-app">
        {{-- Panel Kiri: Daftar Thread Pengajuan --}}
        <aside class="wa-sidebar" aria-label="Submission Inbox">
            <div class="wa-sidebar-header">
                <div class="wa-sidebar-title-row">
                    <div class="wa-sidebar-title" data-i18n="repair_inbox_title">Kotak Masuk Pengajuan</div>
                    <span class="wa-pending-summary" id="wa-pending-pill">
                        {{ $counts['pending'] }} Menunggu
                    </span>
                </div>

                <div class="wa-search-row">
                    <input type="text" id="wa-search" class="wa-search-input"
                        data-i18n-placeholder="repair_search_placeholder"
                        placeholder="Cari PLTA, equipment, ASSETNUM, penginput...">
                    <select id="wa-target-filter" class="wa-target-select" data-i18n-aria="repair_label_target_div" aria-label="Ditujukan Kepada">
                        <option value="all" data-i18n="repair_filter_all_targets">Semua Tujuan</option>
                        <option value="SO" data-i18n="repair_filter_target_so">Tujuan: SO</option>
                        <option value="CBM" data-i18n="repair_filter_target_cbm">Tujuan: CBM</option>
                    </select>
                </div>

                <div class="wa-filter-tabs" role="tablist">
                    <button type="button" class="wa-filter-tab is-active" data-status-filter="all">
                        <span data-i18n="repair_tab_all">Semua</span> (<span data-count-tab="all">{{ $counts['all'] }}</span>)
                    </button>
                    <button type="button" class="wa-filter-tab" data-status-filter="pending">
                        <span data-i18n="repair_tab_pending">Menunggu Persetujuan</span> (<span data-count-tab="pending">{{ $counts['pending'] }}</span>)
                    </button>
                    <button type="button" class="wa-filter-tab" data-status-filter="approved">
                        <span data-i18n="repair_tab_approved">Disetujui</span> (<span data-count-tab="approved">{{ $counts['approved'] }}</span>)
                    </button>
                    <button type="button" class="wa-filter-tab" data-status-filter="declined">
                        <span data-i18n="repair_tab_declined">Ditolak</span> (<span data-count-tab="declined">{{ $counts['declined'] }}</span>)
                    </button>
                </div>
            </div>

            <div class="wa-thread-list" id="wa-thread-list"></div>
        </aside>

        {{-- Panel Kanan: Room Chat WhatsApp --}}
        <section class="wa-chat-pane" aria-label="Submission Conversation">
            <div class="wa-chat-header" id="wa-chat-header" hidden>
                <div class="wa-chat-header-info">
                    <h2 id="wa-chat-title">—</h2>
                    <div class="wa-chat-header-meta" id="wa-chat-subtitle">—</div>
                </div>
                <div class="wa-chat-header-actions">
                    <span class="wa-status-pill" id="wa-chat-current-status">—</span>
                    <a href="#" class="btn btn-secondary btn-sm" id="wa-chat-plta-link" data-i18n="repair_open_plta">Buka PLTA ↗</a>
                </div>
            </div>

            <div class="wa-chat-messages" id="wa-chat-messages"></div>

            <div class="wa-chat-readonly-note" data-i18n="repair_readonly_note">
                SO melakukan verifikasi melalui tombol <strong>Setujui</strong> atau <strong>Tolak</strong> pada masing-masing pengajuan. Pengajuan tidak dapat diedit atau dibalas secara manual.
            </div>
        </section>
    </div>

    {{-- Modal Konfirmasi Approve / Decline --}}
    <div id="wa-confirm-modal" class="wa-confirm-modal" hidden>
        <div class="wa-confirm-card" role="dialog" aria-modal="true" aria-labelledby="wa-confirm-title">
            <h3 id="wa-confirm-title">—</h3>
            <p id="wa-confirm-desc">—</p>
            <div class="wa-confirm-actions">
                <button type="button" class="btn btn-secondary btn-sm" id="wa-confirm-cancel" data-i18n="modal_cancel_btn">Batal</button>
                <button type="button" class="wa-btn-approve" id="wa-confirm-submit">—</button>
            </div>
        </div>
    </div>

    <div id="wa-toast" role="alert" aria-live="polite"></div>
@endsection

@section('scripts')
<script>
(function () {
    const THREADS = @json($threads);
    const COUNTS = @json($counts);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    const threadListEl = document.getElementById('wa-thread-list');
    const chatHeaderEl = document.getElementById('wa-chat-header');
    const chatTitleEl = document.getElementById('wa-chat-title');
    const chatSubtitleEl = document.getElementById('wa-chat-subtitle');
    const chatStatusEl = document.getElementById('wa-chat-current-status');
    const chatPltaLinkEl = document.getElementById('wa-chat-plta-link');
    const chatMessagesEl = document.getElementById('wa-chat-messages');
    const searchInput = document.getElementById('wa-search');
    const targetFilter = document.getElementById('wa-target-filter');
    const pendingPill = document.getElementById('wa-pending-pill');
    const confirmModal = document.getElementById('wa-confirm-modal');
    const confirmTitle = document.getElementById('wa-confirm-title');
    const confirmDesc = document.getElementById('wa-confirm-desc');
    const confirmCancel = document.getElementById('wa-confirm-cancel');
    const confirmSubmit = document.getElementById('wa-confirm-submit');

    let selectedEquipmentId = THREADS.length ? THREADS[0].equipment_id : null;
    let activeStatusFilter = 'all';
    let pendingAction = null;

    function getLang() {
        return window.SIGAP_GET_LANG ? window.SIGAP_GET_LANG() : (localStorage.getItem('sigap-lang') === 'en' ? 'en' : 'id');
    }

    function t(key) {
        return window.SIGAP_T ? window.SIGAP_T(key) : key;
    }

    function fmt(key, vars) {
        return window.SIGAP_FMT ? window.SIGAP_FMT(key, vars) : key;
    }

    function localeTag() {
        return getLang() === 'en' ? 'en-US' : 'id-ID';
    }

    function formatDateOnly(isoDate, fallback) {
        if (!isoDate) { return fallback || '—'; }
        const parsed = new Date(isoDate + 'T00:00:00+07:00');
        if (Number.isNaN(parsed.getTime())) { return fallback || '—'; }
        return new Intl.DateTimeFormat(localeTag(), {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(parsed);
    }

    function formatDateTime(isoTimestamp, fallback) {
        if (!isoTimestamp) { return fallback || '—'; }
        const parsed = new Date(isoTimestamp);
        if (Number.isNaN(parsed.getTime())) { return fallback || '—'; }
        const formatted = new Intl.DateTimeFormat(localeTag(), {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(parsed);
        return formatted + ' WIB';
    }

    function syncDocumentTitle() {
        document.title = t('repair_page_title') + ' — DIKKP';
    }

    function showToast(msg, type) {
        const toast = document.getElementById('wa-toast');
        if (!toast) { return; }
        toast.textContent = msg;
        toast.className = 'show ' + (type === 'error' ? 'error' : 'success');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(function () {
            toast.className = '';
        }, 3200);
    }

    function statusPillClass(status) {
        if (status === 'Normal') { return 'normal'; }
        if (status === 'Abnormal') { return 'abnormal'; }
        return 'not-ready';
    }

    function initialsFromPlta(name) {
        const cleaned = String(name || 'PL').replace(/^PLTA\s+/i, '').trim();
        return cleaned.slice(0, 2).toUpperCase();
    }

    function syncCountBadges() {
        let pending = 0, approved = 0, declined = 0, all = 0;
        THREADS.forEach(function (tItem) {
            tItem.messages.forEach(function (m) {
                all++;
                if (m.decision_status === 'pending') { pending++; }
                else if (m.decision_status === 'approved') { approved++; }
                else if (m.decision_status === 'declined') { declined++; }
            });
            tItem.pending_count = tItem.messages.filter(function (m) { return m.decision_status === 'pending'; }).length;
            tItem.has_pending = tItem.pending_count > 0;
            const last = tItem.messages[tItem.messages.length - 1];
            if (last) {
                tItem.latest_decision = last.decision_status;
            }
        });

        COUNTS.pending = pending;
        COUNTS.approved = approved;
        COUNTS.declined = declined;
        COUNTS.all = all;

        Object.keys(COUNTS).forEach(function (k) {
            const el = document.querySelector('[data-count-tab="' + k + '"]');
            if (el) { el.textContent = COUNTS[k]; }
        });

        if (pendingPill) {
            pendingPill.textContent = fmt('repair_pending_badge', { n: pending });
        }
        if (window.SIGAP_UPDATE_NOTIF_BADGE) {
            window.SIGAP_UPDATE_NOTIF_BADGE(pending);
        }
    }

    function matchesFilters(thread) {
        const q = (searchInput.value || '').toLowerCase().trim();
        const target = targetFilter.value;

        const matchingMessages = thread.messages.filter(function (m) {
            const matchStatus = activeStatusFilter === 'all' || m.decision_status === activeStatusFilter;
            const matchTarget = target === 'all' || m.target_division === target;
            return matchStatus && matchTarget;
        });

        if (matchingMessages.length === 0) {
            return false;
        }

        if (!q) { return true; }

        const haystack = [
            thread.plta_name,
            thread.equipment_name,
            thread.assetnum,
            thread.unit,
            thread.messages.map(function (m) { return m.submitted_by_name + ' ' + m.repair_comment; }).join(' ')
        ].join(' ').toLowerCase();

        return haystack.includes(q);
    }

    function renderThreadList() {
        threadListEl.textContent = '';
        const visibleThreads = THREADS.filter(matchesFilters);

        if (visibleThreads.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'wa-empty-pane';
            const icon = document.createElement('div');
            icon.className = 'wa-empty-pane-icon';
            icon.textContent = '✉';
            const text = document.createElement('div');
            text.textContent = THREADS.length === 0 ? t('repair_empty_list') : t('repair_empty_filtered');
            empty.append(icon, text);
            threadListEl.appendChild(empty);
            renderChatPane(null);
            return;
        }

        if (!visibleThreads.some(function (th) { return th.equipment_id === selectedEquipmentId; })) {
            selectedEquipmentId = visibleThreads[0].equipment_id;
        }

        visibleThreads.forEach(function (thread) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'wa-thread-item' + (thread.equipment_id === selectedEquipmentId ? ' is-selected' : '');

            const avatar = document.createElement('div');
            avatar.className = 'wa-thread-avatar';
            avatar.textContent = initialsFromPlta(thread.plta_name);
            if (thread.has_pending) {
                const dot = document.createElement('span');
                dot.className = 'wa-thread-avatar-dot';
                avatar.appendChild(dot);
            }

            const body = document.createElement('div');
            body.className = 'wa-thread-body';

            const top = document.createElement('div');
            top.className = 'wa-thread-top';
            const eqName = document.createElement('div');
            eqName.className = 'wa-thread-eq';
            eqName.textContent = thread.equipment_name;
            const time = document.createElement('div');
            time.className = 'wa-thread-time';
            time.textContent = formatDateTime(thread.latest_at_iso, thread.latest_time_label);
            top.append(eqName, time);

            const sub = document.createElement('div');
            sub.className = 'wa-thread-sub';
            sub.textContent = thread.plta_name + ' • ' + thread.assetnum;

            const preview = document.createElement('div');
            preview.className = 'wa-thread-preview';
            preview.textContent = thread.latest_sender + ': ' + thread.latest_comment;

            const badges = document.createElement('div');
            badges.className = 'wa-thread-badges';

            const statusBadge = document.createElement('span');
            if (thread.has_pending) {
                statusBadge.className = 'wa-mini-badge pending';
                statusBadge.textContent = fmt('repair_thread_pending_count', { n: thread.pending_count });
            } else if (thread.latest_decision === 'approved') {
                statusBadge.className = 'wa-mini-badge approved';
                statusBadge.textContent = t('repair_status_approved_pill');
            } else {
                statusBadge.className = 'wa-mini-badge declined';
                statusBadge.textContent = t('repair_status_declined_pill');
            }

            const targetBadge = document.createElement('span');
            targetBadge.className = 'wa-mini-badge target';
            targetBadge.textContent = fmt('repair_target_short', { target: thread.latest_target });

            badges.append(statusBadge, targetBadge);
            body.append(top, sub, preview, badges);
            btn.append(avatar, body);

            btn.addEventListener('click', function () {
                selectedEquipmentId = thread.equipment_id;
                renderThreadList();
            });

            threadListEl.appendChild(btn);
        });

        const currentThread = visibleThreads.find(function (th) { return th.equipment_id === selectedEquipmentId; }) || null;
        renderChatPane(currentThread);
    }

    function renderChatPane(thread) {
        chatMessagesEl.textContent = '';

        if (!thread) {
            chatHeaderEl.hidden = true;
            const empty = document.createElement('div');
            empty.className = 'wa-empty-pane';
            const icon = document.createElement('div');
            icon.className = 'wa-empty-pane-icon';
            icon.textContent = '💬';
            const title = document.createElement('strong');
            title.textContent = THREADS.length === 0 ? t('repair_empty_list') : t('repair_empty_pane_title');
            const br = document.createElement('br');
            const desc = document.createElement('span');
            desc.textContent = t('repair_empty_pane_desc');
            empty.append(icon, title, br, desc);
            chatMessagesEl.appendChild(empty);
            return;
        }

        chatHeaderEl.hidden = false;
        chatTitleEl.textContent = thread.equipment_name + ' (' + thread.assetnum + ')';
        chatSubtitleEl.textContent = thread.plta_name + ' • Unit: ' + thread.unit + ' • System: ' + thread.system;
        chatStatusEl.className = 'wa-status-pill ' + statusPillClass(thread.current_status);
        chatStatusEl.textContent = fmt('repair_current_status', { status: thread.current_status });
        if (thread.plta_slug) {
            chatPltaLinkEl.href = '/plta/' + encodeURIComponent(thread.plta_slug);
            chatPltaLinkEl.hidden = false;
        } else {
            chatPltaLinkEl.hidden = true;
        }

        const divider = document.createElement('div');
        divider.className = 'wa-date-divider';
        divider.textContent = fmt('repair_history_divider', { n: thread.messages.length });
        chatMessagesEl.appendChild(divider);

        const target = targetFilter.value;
        const messagesToShow = thread.messages.filter(function (m) {
            const matchStatus = activeStatusFilter === 'all' || m.decision_status === activeStatusFilter;
            const matchTarget = target === 'all' || m.target_division === target;
            return matchStatus && matchTarget;
        });

        messagesToShow.forEach(function (msg) {
            const pair = document.createElement('div');
            pair.className = 'wa-msg-pair';

            const bubble = document.createElement('article');
            bubble.className = 'wa-bubble-in';

            // Sender Header
            const senderRow = document.createElement('div');
            senderRow.className = 'wa-bubble-sender-row';

            const senderIdent = document.createElement('div');
            senderIdent.className = 'wa-sender-identity';

            const senderName = document.createElement('span');
            senderName.className = 'wa-sender-name';
            senderName.textContent = msg.submitted_by_name;

            const divTag = document.createElement('span');
            divTag.className = 'wa-div-tag';
            divTag.textContent = fmt('repair_sender_div_badge', { div: msg.submitted_by_division });

            const targetTag = document.createElement('span');
            targetTag.className = 'wa-target-tag';
            targetTag.textContent = fmt('repair_target_div_badge', { div: msg.target_division });

            senderIdent.append(senderName, divTag, targetTag);

            const decisionPill = document.createElement('span');
            decisionPill.className = 'wa-mini-badge ' + msg.decision_status;
            decisionPill.textContent = msg.decision_status === 'pending'
                ? t('repair_status_pending_pill')
                : (msg.decision_status === 'approved' ? t('repair_status_approved_pill') : t('repair_status_declined_pill'));

            senderRow.append(senderIdent, decisionPill);

            // Metadata Grid (PLTA, Equipment, Status Awal -> Status Diajukan, Tanggal Perbaikan)
            const metaGrid = document.createElement('div');
            metaGrid.className = 'wa-meta-grid';

            function addMetaCell(labelText, valueNode) {
                const cell = document.createElement('div');
                cell.className = 'wa-meta-cell';
                const lbl = document.createElement('span');
                lbl.textContent = labelText;
                const strong = document.createElement('strong');
                if (typeof valueNode === 'string') {
                    strong.textContent = valueNode;
                } else {
                    strong.appendChild(valueNode);
                }
                cell.append(lbl, strong);
                metaGrid.appendChild(cell);
            }

            addMetaCell(t('repair_meta_plta'), msg.plta_name);
            addMetaCell(t('repair_meta_equipment'), msg.equipment_name + ' (' + msg.assetnum + ')');
            addMetaCell(t('repair_meta_repair_date'), formatDateOnly(msg.repair_date_iso, msg.repair_date));

            const statusFlow = document.createElement('span');
            statusFlow.className = 'wa-status-flow';
            const initPill = document.createElement('span');
            initPill.className = 'wa-status-pill ' + statusPillClass(msg.initial_status);
            initPill.textContent = msg.initial_status;
            const arrow = document.createElement('span');
            arrow.textContent = '→';
            const propPill = document.createElement('span');
            propPill.className = 'wa-status-pill ' + statusPillClass(msg.proposed_status);
            propPill.textContent = msg.proposed_status;
            statusFlow.append(initPill, arrow, propPill);
            addMetaCell(t('repair_meta_status_change'), statusFlow);

            // Comment (original user content preserved untranslated)
            const commentBox = document.createElement('div');
            commentBox.className = 'wa-comment-box';
            commentBox.textContent = msg.repair_comment;

            // Footer
            const footer = document.createElement('div');
            footer.className = 'wa-bubble-footer';
            const receivedTime = document.createElement('span');
            receivedTime.textContent = fmt('repair_received_at', {
                time: formatDateTime(msg.submitted_at_iso, msg.submitted_at)
            });
            const idRef = document.createElement('span');
            idRef.textContent = 'ID #' + msg.id;
            footer.append(receivedTime, idRef);

            bubble.append(senderRow, metaGrid, commentBox, footer);

            // Actions (only if pending)
            if (msg.decision_status === 'pending') {
                const actions = document.createElement('div');
                actions.className = 'wa-decision-actions';

                const approveBtn = document.createElement('button');
                approveBtn.type = 'button';
                approveBtn.className = 'wa-btn-approve';
                approveBtn.textContent = t('repair_btn_approve');
                approveBtn.addEventListener('click', function () {
                    openConfirmModal('approve', thread, msg);
                });

                const declineBtn = document.createElement('button');
                declineBtn.type = 'button';
                declineBtn.className = 'wa-btn-decline';
                declineBtn.textContent = t('repair_btn_decline');
                declineBtn.addEventListener('click', function () {
                    openConfirmModal('decline', thread, msg);
                });

                actions.append(approveBtn, declineBtn);
                bubble.appendChild(actions);
            }

            pair.appendChild(bubble);

            // Outgoing Decision Bubble (if already approved/declined)
            if (msg.decision_status !== 'pending') {
                const out = document.createElement('div');
                out.className = 'wa-bubble-out ' + msg.decision_status;
                const outTitle = document.createElement('div');
                outTitle.className = 'wa-bubble-out-title';
                outTitle.textContent = msg.decision_status === 'approved'
                    ? fmt('repair_out_approved', { status: msg.proposed_status })
                    : t('repair_out_declined');
                const outMeta = document.createElement('div');
                outMeta.className = 'wa-bubble-out-meta';
                outMeta.textContent = fmt('repair_processed_by', {
                    actor: msg.reviewer_email || 'SO',
                    time: formatDateTime(msg.reviewed_at_iso, msg.reviewed_at)
                });
                out.append(outTitle, outMeta);
                pair.appendChild(out);
            }

            chatMessagesEl.appendChild(pair);
        });

        chatMessagesEl.scrollTop = chatMessagesEl.scrollHeight;
    }

    function openConfirmModal(action, thread, msg) {
        pendingAction = { action: action, thread: thread, msg: msg };
        if (action === 'approve') {
            confirmTitle.textContent = fmt('repair_confirm_approve_title', { id: msg.id });
            confirmDesc.textContent = fmt('repair_confirm_approve_desc', {
                name: msg.submitted_by_name,
                equipment: msg.equipment_name,
                assetnum: msg.assetnum,
                initial: msg.initial_status,
                proposed: msg.proposed_status
            });
            confirmSubmit.className = 'wa-btn-approve';
            confirmSubmit.textContent = t('repair_confirm_approve_btn');
        } else {
            confirmTitle.textContent = fmt('repair_confirm_decline_title', { id: msg.id });
            confirmDesc.textContent = fmt('repair_confirm_decline_desc', {
                name: msg.submitted_by_name
            });
            confirmSubmit.className = 'wa-btn-decline';
            confirmSubmit.textContent = t('repair_confirm_decline_btn');
        }
        confirmModal.hidden = false;
    }

    function closeConfirmModal() {
        confirmModal.hidden = true;
        pendingAction = null;
    }

    confirmCancel.addEventListener('click', closeConfirmModal);
    confirmModal.addEventListener('click', function (e) {
        if (e.target === confirmModal) { closeConfirmModal(); }
    });

    confirmSubmit.addEventListener('click', function () {
        if (!pendingAction) { return; }
        const { action, thread, msg } = pendingAction;
        const url = action === 'approve' ? msg.approve_url : msg.decline_url;

        confirmSubmit.disabled = true;
        confirmCancel.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-App-Locale': getLang(),
                'Accept': 'application/json',
            },
            body: JSON.stringify({}),
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {
            if (!result.ok) {
                throw new Error(result.data.error || result.data.message || t('repair_toast_process_failed'));
            }

            const updated = result.data.submission;
            const idx = thread.messages.findIndex(function (m) { return m.id === msg.id; });
            if (idx !== -1 && updated) {
                thread.messages[idx] = updated;
            }
            if (result.data.equipment_current_status) {
                thread.current_status = result.data.equipment_current_status;
            }

            syncCountBadges();
            renderThreadList();
            closeConfirmModal();
            showToast(result.data.message || t('repair_toast_processed'), 'success');
        })
        .catch(function (err) {
            closeConfirmModal();
            showToast(err.message || t('repair_toast_process_error'), 'error');
        })
        .finally(function () {
            confirmSubmit.disabled = false;
            confirmCancel.disabled = false;
        });
    });

    document.querySelectorAll('.wa-filter-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.wa-filter-tab').forEach(function (tItem) { tItem.classList.remove('is-active'); });
            tab.classList.add('is-active');
            activeStatusFilter = tab.dataset.statusFilter || 'all';
            renderThreadList();
        });
    });

    searchInput.addEventListener('input', renderThreadList);
    targetFilter.addEventListener('change', renderThreadList);

    document.addEventListener('sigap:langchange', function () {
        syncDocumentTitle();
        syncCountBadges();
        renderThreadList();
        if (!confirmModal.hidden && pendingAction) {
            openConfirmModal(pendingAction.action, pendingAction.thread, pendingAction.msg);
        }
    });

    syncDocumentTitle();
    syncCountBadges();
    renderThreadList();
})();
</script>
@endsection
