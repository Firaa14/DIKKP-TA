@extends('layouts.app')

@section('title', 'Pengingat Masuk CBM')

@section('page-title')
    Pengingat Masuk CBM
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item">Pengingat CBM</li>
@endsection

@push('styles')
<style>
    .wa-inbox-shell { --wa-bg:#fff; --wa-soft:#F1F5F9; --wa-line:#E2E8F0; --wa-text:#0F172A; --wa-muted:#64748B; --wa-accent:#0066CC; --wa-out:#DCFCE7; --wa-out-text:#14532D;
        display:grid; grid-template-columns:340px minmax(0,1fr); height:calc(100vh - 160px); min-height:480px; background:var(--wa-bg); color:var(--wa-text); border:1px solid var(--wa-line); border-radius:14px; overflow:hidden; }
    [data-theme="dark"] .wa-inbox-shell { --wa-bg:#12213D; --wa-soft:#0E1B33; --wa-line:#243656; --wa-text:#E2E8F0; --wa-muted:#94A3B8; --wa-accent:#60A5FA; --wa-out:#14432A; --wa-out-text:#DCFCE7; }
    .wa-sidebar, .wa-chat-pane { display:flex; flex-direction:column; min-width:0; min-height:0; }
    .wa-sidebar { border-right:1px solid var(--wa-line); }
    .wa-sidebar-header { padding:14px; border-bottom:1px solid var(--wa-line); display:flex; flex-direction:column; gap:10px; }
    .wa-sidebar-title-row, .wa-thread-top, .wa-bubble-sender-row, .wa-bubble-footer { display:flex; justify-content:space-between; align-items:center; gap:8px; }
    .wa-sidebar-title { font-weight:700; font-size:15px; }
    .wa-pending-summary, .wa-mini-badge { padding:2px 8px; border-radius:999px; font-size:11px; font-weight:600; white-space:nowrap; }
    .wa-pending-summary, .wa-mini-badge.pending { background:#FEF3C7; color:#92400E; }
    .wa-mini-badge.approved { background:#DCFCE7; color:#166534; }
    .wa-mini-badge.declined { background:#E2E8F0; color:#334155; }
    .wa-search-row { display:flex; flex-direction:column; gap:8px; }
    .wa-search-input, .wa-target-select { width:100%; padding:8px 10px; font:inherit; font-size:13px; color:var(--wa-text); background:var(--wa-soft); border:1px solid var(--wa-line); border-radius:8px; }
    .wa-filter-tabs { display:flex; flex-wrap:wrap; gap:6px; }
    .wa-filter-tab { padding:5px 10px; font:inherit; font-size:12px; cursor:pointer; color:var(--wa-muted); background:transparent; border:1px solid var(--wa-line); border-radius:999px; }
    .wa-filter-tab.is-active { background:#0066CC; border-color:#0066CC; color:#fff; }
    .wa-thread-list { flex:1; overflow-y:auto; }
    .wa-thread-item { display:flex; gap:10px; width:100%; padding:12px 14px; text-align:left; font:inherit; color:inherit; cursor:pointer; background:transparent; border:0; border-bottom:1px solid var(--wa-line); }
    .wa-thread-item:hover, .wa-thread-item.is-selected { background:var(--wa-soft); }
    .wa-thread-avatar { position:relative; flex:none; width:40px; height:40px; display:grid; place-items:center; border-radius:50%; background:#0066CC; color:#fff; font-size:13px; font-weight:700; }
    .wa-thread-avatar-dot { position:absolute; top:0; right:0; width:10px; height:10px; border-radius:50%; background:#F59E0B; }
    .wa-thread-body { flex:1; min-width:0; }
    .wa-thread-eq { font-weight:600; font-size:13.5px; }
    .wa-thread-time, .wa-chat-header-meta, .wa-bubble-footer, .wa-bubble-out-meta { font-size:11.5px; color:var(--wa-muted); }
    .wa-thread-preview { margin:3px 0 6px; font-size:12.5px; color:var(--wa-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .wa-thread-badges { display:flex; flex-wrap:wrap; gap:6px; }
    .wa-chat-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:12px 18px; border-bottom:1px solid var(--wa-line); }
    .wa-chat-header h2 { margin:0; font-size:16px; }
    .wa-chat-header-actions, .wa-decision-actions, .wa-confirm-actions { display:flex; flex-wrap:wrap; gap:8px; }
    .wa-chat-messages { flex:1; overflow-y:auto; padding:18px; background:var(--wa-soft); }
    .wa-empty-pane { padding:32px 16px; text-align:center; font-size:13px; color:var(--wa-muted); }
    .wa-date-divider { text-align:center; font-size:11.5px; color:var(--wa-muted); }
    .wa-msg-pair { display:flex; flex-direction:column; gap:8px; }
    .wa-bubble-in, .wa-bubble-out { max-width:560px; padding:14px; border-radius:12px; }
    .wa-bubble-in { align-self:flex-start; width:100%; background:var(--wa-bg); border:1px solid var(--wa-line); }
    .wa-bubble-out { align-self:flex-end; background:var(--wa-out); color:var(--wa-out-text); }
    .wa-bubble-out .wa-bubble-out-meta { color:inherit; }
    .wa-sender-name, .wa-bubble-out-title { font-weight:700; font-size:13.5px; }
    .wa-div-tag { margin-left:8px; font-size:11.5px; color:var(--wa-accent); }
    .wa-meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin:10px 0; }
    .wa-meta-cell { padding:8px 10px; background:var(--wa-soft); border-radius:8px; font-size:12.5px; }
    .wa-meta-cell span { display:block; font-size:11px; color:var(--wa-muted); }
    .wa-comment-box { margin-bottom:8px; font-size:13.5px; line-height:1.5; white-space:pre-line; overflow-wrap:anywhere; }
    .wa-btn-approve { height:34px; padding:0 14px; font:inherit; font-size:13px; font-weight:600; cursor:pointer; color:#fff; background:#16A34A; border:0; border-radius:8px; }
    .wa-chat-readonly-note { padding:10px 18px; font-size:12px; color:var(--wa-muted); border-top:1px solid var(--wa-line); }
    .wa-confirm-modal { position:fixed; inset:0; z-index:10000; display:grid; place-items:center; padding:20px; background:rgba(15,23,42,.56); }
    .wa-confirm-card { width:min(420px,100%); padding:20px; background:#fff; color:#0F172A; border-radius:14px; }
    .wa-confirm-card h3 { margin:0 0 8px; font-size:16px; }
    .wa-confirm-actions { justify-content:flex-end; margin-top:16px; }
    [data-theme="dark"] .wa-confirm-card { background:#12213D; color:#E2E8F0; }
    #wa-toast { position:fixed; right:24px; bottom:24px; z-index:10001; padding:10px 18px; font-size:13px; color:#fff; background:#DC2626; border-radius:10px; opacity:0; pointer-events:none; }
    #wa-toast.show { opacity:1; }
    .wa-chat-header[hidden], .wa-confirm-modal[hidden] { display:none; }
    @media (max-width:800px) { .wa-inbox-shell { grid-template-columns:1fr; height:auto; } .wa-sidebar { border-right:0; max-height:420px; } .wa-chat-messages { min-height:320px; } }
</style>
@endpush

@section('content')
    @php
        $badge = ['pending' => 'pending', 'will_update' => 'approved', 'not_needed' => 'declined'];
        $label = ['pending' => 'Menunggu Balasan', 'will_update' => 'Akan diperbarui', 'not_needed' => 'Tidak perlu'];
        $tz = config('app.timezone');
    @endphp

    <div class="wa-inbox-shell" id="wa-inbox-app"
        data-reply-url="{{ route('cbm-reminders.reply', ['reminder' => '__ID__']) }}">

        {{-- daftar thread per plta --}}
        <aside class="wa-sidebar">
            <div class="wa-sidebar-header">
                <div class="wa-sidebar-title-row">
                    <div class="wa-sidebar-title">Pengingat untuk CBM</div>
                    <span class="wa-pending-summary">{{ $counts['pending'] }} Menunggu</span>
                </div>

                <div class="wa-search-row">
                    <input type="text" id="wa-search" class="wa-search-input" placeholder="Cari PLTA, penginput, pesan...">
                    <select id="wa-param-filter" class="wa-target-select" aria-label="Filter parameter">
                        <option value="all">Semua Parameter</option>
                        @foreach ($parameters as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="wa-filter-tabs">
                    <button type="button" class="wa-filter-tab is-active" data-status-filter="all">Semua ({{ $counts['all'] }})</button>
                    <button type="button" class="wa-filter-tab" data-status-filter="pending">Menunggu ({{ $counts['pending'] }})</button>
                    <button type="button" class="wa-filter-tab" data-status-filter="will_update">Akan diperbarui ({{ $counts['will_update'] }})</button>
                    <button type="button" class="wa-filter-tab" data-status-filter="not_needed">Tidak perlu ({{ $counts['not_needed'] }})</button>
                </div>
            </div>

            <div class="wa-thread-list">
                @foreach ($threads as $pltaId => $group)
                    @php
                        $last = $group->last();
                        $plta = $last->plta;
                        $namaPlta = $plta->nama_plta ?? '-';
                        $jumlahPending = $group->where('decision_status', 'pending')->count();
                        $inisial = strtoupper(substr(trim(str_replace('PLTA', '', $namaPlta)), 0, 2));
                        $statusList = $group->pluck('decision_status')->unique()->implode(' ');
                        $paramList = $group->map(fn ($r) => $r->parameter ?? 'none')->unique()->implode(' ');
                        $teksCari = mb_strtolower($namaPlta . ' ' . $group->map(
                            fn ($r) => $r->submitted_by_name . ' ' . $r->submitted_by_division . ' ' . $r->message
                        )->implode(' '));
                    @endphp

                    <button type="button" class="wa-thread-item"
                        data-thread="{{ $pltaId }}"
                        data-name="{{ $namaPlta }}"
                        data-url="{{ $plta ? route('plta.show', $plta->slug) : '#' }}"
                        data-status="{{ $statusList }}"
                        data-param="{{ $paramList }}"
                        data-search="{{ $teksCari }}">
                        <div class="wa-thread-avatar">
                            {{ $inisial }}
                            @if ($jumlahPending > 0)
                                <span class="wa-thread-avatar-dot"></span>
                            @endif
                        </div>
                        <div class="wa-thread-body">
                            <div class="wa-thread-top">
                                <div class="wa-thread-eq">{{ $namaPlta }}</div>
                                <div class="wa-thread-time">{{ $last->created_at->timezone($tz)->format('d M Y H:i') }}</div>
                            </div>
                            <div class="wa-thread-preview">{{ $last->submitted_by_name }}: {{ $last->message }}</div>
                            <div class="wa-thread-badges">
                                @if ($jumlahPending > 0)
                                    <span class="wa-mini-badge pending">{{ $jumlahPending }} Menunggu</span>
                                @else
                                    <span class="wa-mini-badge {{ $badge[$last->decision_status] }}">{{ $label[$last->decision_status] }}</span>
                                @endif
                                @if ($last->parameter)
                                    <span class="cbm-param-chip">{{ $parameters[$last->parameter] ?? $last->parameter }}</span>
                                @endif
                            </div>
                        </div>
                    </button>
                @endforeach

                <div class="wa-empty-pane" id="wa-empty-list" style="display: {{ $threads->isEmpty() ? '' : 'none' }}">
                    Belum ada pengingat yang cocok.
                </div>
            </div>
        </aside>

        {{-- isi percakapan --}}
        <section class="wa-chat-pane">
            <div class="wa-chat-header" id="wa-chat-header" hidden>
                <div class="wa-chat-header-info">
                    <h2 id="wa-chat-title">-</h2>
                    <div class="wa-chat-header-meta">Pesan dari pengunjung ke bagian CBM</div>
                </div>
                <div class="wa-chat-header-actions">
                    <a href="#" class="btn btn-secondary btn-sm" id="wa-chat-plta-link">Buka PLTA ↗</a>
                    <a href="{{ route('cbm.upload.index') }}" class="btn btn-secondary btn-sm">Upload Data CBM ↗</a>
                </div>
            </div>

            <div class="wa-chat-messages" id="wa-chat-messages">
                @if ($threads->isEmpty())
                    <div class="wa-empty-pane">Belum ada pengingat masuk.</div>
                @endif

                @foreach ($threads as $pltaId => $group)
                    <div class="cbm-pane" data-pane="{{ $pltaId }}" style="display: none">
                        <div class="wa-date-divider">Riwayat Pengingat ({{ $group->count() }})</div>

                        @foreach ($group as $r)
                            <div class="wa-msg-pair">
                                <article class="wa-bubble-in">
                                    <div class="wa-bubble-sender-row">
                                        <div class="wa-sender-identity">
                                            <span class="wa-sender-name">{{ $r->submitted_by_name }}</span>
                                            <span class="wa-div-tag">Bagian: {{ $r->submitted_by_division }}</span>
                                        </div>
                                        <span class="wa-mini-badge {{ $badge[$r->decision_status] }}">{{ $label[$r->decision_status] }}</span>
                                    </div>

                                    <div class="wa-meta-grid">
                                        <div class="wa-meta-cell">
                                            <span>Parameter</span>
                                            <strong>{{ $r->parameter ? ($parameters[$r->parameter] ?? $r->parameter) : 'Semua parameter' }}</strong>
                                        </div>
                                        <div class="wa-meta-cell">
                                            <span>Dikirim</span>
                                            <strong>{{ $r->created_at->timezone($tz)->format('d M Y H:i') }} WIB</strong>
                                        </div>
                                    </div>

                                    <div class="wa-comment-box">{{ $r->message }}</div>

                                    <div class="wa-bubble-footer">
                                        <span>Diterima sistem</span>
                                        <span>ID #{{ $r->id }}</span>
                                    </div>

                                    @if ($r->isPending())
                                        <div class="cbm-reply-box">
                                            <label for="reply-note-{{ $r->id }}">Catatan balasan (opsional)</label>
                                            <textarea id="reply-note-{{ $r->id }}" maxlength="500"
                                                placeholder="Contoh: Akan diupload hari ini."></textarea>
                                        </div>
                                        <div class="wa-decision-actions" style="margin-top: 10px">
                                            <button type="button" class="wa-btn-approve" data-reply="will_update" data-id="{{ $r->id }}">✓ Akan diperbarui</button>
                                            <button type="button" class="cbm-btn-neutral" data-reply="not_needed" data-id="{{ $r->id }}">Tidak perlu</button>
                                        </div>
                                    @endif
                                </article>

                                @unless ($r->isPending())
                                    <div class="wa-bubble-out {{ $r->decision_status === 'will_update' ? 'approved' : 'not-needed' }}">
                                        <div class="wa-bubble-out-title">
                                            {{ $r->decision_status === 'will_update' ? '✓ Akan diperbarui' : 'Tidak perlu' }}
                                        </div>
                                        <div class="wa-bubble-out-meta">
                                            Dibalas oleh {{ $r->reviewer->email ?? '-' }}
                                            • {{ $r->reviewed_at?->timezone($tz)->format('d M Y H:i') }} WIB
                                        </div>
                                        @if ($r->reply_note)
                                            <div class="cbm-reply-note">Catatan: {{ $r->reply_note }}</div>
                                        @endif
                                    </div>
                                @endunless
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="wa-chat-readonly-note">
                Membalas pengingat <strong>tidak mengubah data CBM</strong>. Data hanya berubah lewat menu Upload Data CBM.
            </div>
        </section>
    </div>

    {{-- konfirmasi sebelum membalas --}}
    <div id="wa-confirm-modal" class="wa-confirm-modal" hidden>
        <div class="wa-confirm-card" role="dialog" aria-modal="true" aria-labelledby="wa-confirm-title">
            <h3 id="wa-confirm-title">-</h3>
            <p id="wa-confirm-desc">-</p>
            <div class="wa-confirm-actions">
                <button type="button" class="btn btn-secondary btn-sm" id="wa-confirm-cancel">Batal</button>
                <button type="button" class="wa-btn-approve" id="wa-confirm-submit">-</button>
            </div>
        </div>
    </div>

    <div id="wa-toast" role="alert" aria-live="polite"></div>
@endsection

@section('scripts')
<script>
(function () {
    var csrf = document.querySelector('meta[name="csrf-token"]');
    csrf = csrf ? csrf.getAttribute('content') : '';
    var urlBalas = document.getElementById('wa-inbox-app').dataset.replyUrl;

    var daftar = Array.prototype.slice.call(document.querySelectorAll('.wa-thread-item'));
    var panel = Array.prototype.slice.call(document.querySelectorAll('[data-pane]'));
    var header = document.getElementById('wa-chat-header');
    var judul = document.getElementById('wa-chat-title');
    var linkPlta = document.getElementById('wa-chat-plta-link');
    var area = document.getElementById('wa-chat-messages');
    var cari = document.getElementById('wa-search');
    var filterParam = document.getElementById('wa-param-filter');
    var kosong = document.getElementById('wa-empty-list');
    var statusAktif = 'all';

    var modal = document.getElementById('wa-confirm-modal');
    var modalJudul = document.getElementById('wa-confirm-title');
    var modalIsi = document.getElementById('wa-confirm-desc');
    var tombolYa = document.getElementById('wa-confirm-submit');
    var aksi = null;

    function toast(teks, tipe) {
        var t = document.getElementById('wa-toast');
        t.textContent = teks;
        t.className = 'show ' + tipe;
        setTimeout(function () { t.className = ''; }, 3200);
    }

    function pilih(id) {
        var item = daftar.find(function (i) { return i.dataset.thread === id; });
        if (!item) { return; }

        daftar.forEach(function (i) { i.classList.toggle('is-selected', i === item); });
        panel.forEach(function (p) { p.style.display = p.dataset.pane === id ? 'flex' : 'none'; });

        header.hidden = false;
        judul.textContent = item.dataset.name;
        linkPlta.href = item.dataset.url;
        history.replaceState(null, '', '#plta-' + id);
        area.scrollTop = area.scrollHeight;
    }

    function saring() {
        var q = cari.value.trim().toLowerCase();
        var jumlah = 0;

        daftar.forEach(function (i) {
            var okStatus = statusAktif === 'all' || i.dataset.status.split(' ').indexOf(statusAktif) !== -1;
            var okParam = filterParam.value === 'all' || i.dataset.param.split(' ').indexOf(filterParam.value) !== -1;
            var okCari = !q || i.dataset.search.indexOf(q) !== -1;
            var tampil = okStatus && okParam && okCari;

            i.style.display = tampil ? '' : 'none';
            if (tampil) { jumlah++; }
        });

        kosong.style.display = jumlah ? 'none' : '';
    }

    function tanyaKonfirmasi(id, keputusan, kotakCatatan) {
        var akan = keputusan === 'will_update';
        aksi = { id: id, keputusan: keputusan, catatan: kotakCatatan.value.trim() };

        modalJudul.textContent = akan ? 'Balas: Akan diperbarui?' : 'Balas: Tidak perlu?';
        modalIsi.textContent = 'Balasan ini tidak mengubah data CBM dan tidak bisa diubah lagi.';
        tombolYa.textContent = akan ? 'Ya, akan diperbarui' : 'Ya, tidak perlu';
        modal.hidden = false;
    }

    function tutupKonfirmasi() {
        modal.hidden = true;
        aksi = null;
    }

    async function kirimBalasan() {
        if (!aksi) { return; }
        var data = aksi;
        tombolYa.disabled = true;

        try {
            var res = await fetch(urlBalas.replace('__ID__', data.id), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ decision: data.keputusan, reply_note: data.catatan })
            });
            var hasil = await res.json().catch(function () { return {}; });

            if (res.ok && hasil.success) {
                window.location.reload();
                return;
            }

            tutupKonfirmasi();
            toast(hasil.message || 'Gagal mengirim balasan.', 'error');
            if (res.status === 409) { setTimeout(function () { window.location.reload(); }, 1200); }
        } catch (err) {
            tutupKonfirmasi();
            toast('Koneksi bermasalah, coba lagi.', 'error');
        } finally {
            tombolYa.disabled = false;
        }
    }

    daftar.forEach(function (i) {
        i.addEventListener('click', function () { pilih(i.dataset.thread); });
    });

    document.querySelectorAll('[data-reply]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var kotak = document.getElementById('reply-note-' + btn.dataset.id);
            tanyaKonfirmasi(btn.dataset.id, btn.dataset.reply, kotak);
        });
    });

    document.querySelectorAll('[data-status-filter]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            statusAktif = btn.dataset.statusFilter;
            document.querySelectorAll('[data-status-filter]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            saring();
        });
    });

    cari.addEventListener('input', saring);
    filterParam.addEventListener('change', saring);
    document.getElementById('wa-confirm-cancel').addEventListener('click', tutupKonfirmasi);
    tombolYa.addEventListener('click', kirimBalasan);
    modal.addEventListener('mousedown', function (e) { if (e.target === modal) { tutupKonfirmasi(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) { tutupKonfirmasi(); } });

    // buka thread dari hash, kalau tidak ada buka yang paling atas
    var awal = (location.hash.match(/^#plta-(\d+)$/) || [])[1];
    if (!awal && daftar.length) { awal = daftar[0].dataset.thread; }
    if (awal) { pilih(awal); }
})();
</script>
@endsection