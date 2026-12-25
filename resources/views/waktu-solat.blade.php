<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Waktu Solat Malaysia - Dapatkan waktu solat terkini untuk seluruh Malaysia">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B0F1A">
    <title>Waktu Solat Malaysia</title>

    <!-- PWA -->
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <!-- black-translucent: kandungan masuk bawah bar status; dikendalikan
         oleh env(safe-area-inset-top) pada .site-header di bawah -->
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Waktu Solat">

    <style>
        /* ═══════════════════════════════════════════════════════════
           Reka bentuk minimal: tiada CSS framework, tiada ikon font,
           tiada fon luaran. Semuanya dalam fail ini supaya tiada
           permintaan rangkaian tambahan pada sambungan mudah alih.
           ═══════════════════════════════════════════════════════════ */

        :root {
            --bg: #0B0F1A;
            --surface: #131929;
            --surface-2: #1A2235;
            --border: #232C42;
            --border-strong: #2E3850;
            --text: #E8ECF5;
            --text-dim: #8B95AC;
            --text-faint: #5D6679;
            --accent: #D4AF37;
            --accent-dim: #9A7F28;
            --accent-soft: rgba(212, 175, 55, 0.12);
            --accent-line: rgba(212, 175, 55, 0.28);
            --danger: #FF8A8A;
            --danger-bg: rgba(180, 40, 40, 0.14);

            --radius: 14px;
            --radius-sm: 10px;
            --tap: 48px;

            --font: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto,
                    'Helvetica Neue', Arial, 'Noto Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            min-height: 100dvh;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        /* Angka waktu sentiasa sejajar menegak */
        .tnum { font-variant-numeric: tabular-nums; font-feature-settings: 'tnum' 1; }

        .hidden { display: none !important; }

        /* ─── Susun atur ─── */
        .wrap {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* ─── Header ─── */
        .site-header {
            padding: calc(28px + env(safe-area-inset-top)) 0 24px;
            border-bottom: 1px solid var(--border);
        }
        .site-header h1 {
            font-size: 1.5rem;
            font-weight: 650;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .site-header .sub {
            margin-top: 6px;
            font-size: 0.9rem;
            color: var(--text-dim);
        }
        .ramadan-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 14px;
            padding: 6px 14px;
            border: 1px solid var(--accent-line);
            background: var(--accent-soft);
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent);
            letter-spacing: 0.01em;
        }

        main { padding: 24px 0 calc(32px + env(safe-area-inset-bottom)); }

        /* ─── Kad ─── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px;
        }
        .stack-gap { margin-top: 16px; }

        .card-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-faint);
            margin-bottom: 14px;
        }

        /* ─── Kawalan borang ─── */
        .field + .field, .pair { margin-top: 14px; }
        /* Medan di dalam .pair berada bersebelahan dalam grid, bukan bertindan.
           Tanpa ini, peraturan .field + .field di atas menolak medan Tahun
           turun 14px dan ia nampak senget berbanding medan Bulan. */
        .pair > .field { margin-top: 0; }
        /* Bulan + tahun bersebelahan pada mobile; pada desktop `display: contents`
           lebur pembalut ini supaya ketiga-tiga medan jadi satu baris grid. */
        .pair {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        label.lbl {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-faint);
            margin-bottom: 7px;
        }

        .select-wrap { position: relative; }
        .select-wrap::after {
            content: '';
            position: absolute;
            right: 16px;
            top: 50%;
            width: 8px;
            height: 8px;
            border-right: 2px solid var(--text-dim);
            border-bottom: 2px solid var(--text-dim);
            transform: translateY(-70%) rotate(45deg);
            pointer-events: none;
        }

        select, .btn {
            width: 100%;
            min-height: var(--tap);
            font-family: var(--font);
            /* 16px wajib: di bawah ini iOS Safari akan auto-zoom bila difokus */
            font-size: 16px;
            border-radius: var(--radius-sm);
            transition: border-color 0.15s, background 0.15s, opacity 0.15s;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            background: var(--surface-2);
            color: var(--text);
            border: 1px solid var(--border-strong);
            padding: 0 40px 0 14px;
            cursor: pointer;
        }
        select:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
            border-color: var(--accent-dim);
        }
        select option { background: var(--surface-2); color: var(--text); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-weight: 650;
            border: 1px solid transparent;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }
        .btn svg { width: 17px; height: 17px; flex-shrink: 0; }

        .btn-primary { background: var(--accent); color: #141005; }
        .btn-secondary {
            background: var(--surface-2);
            color: var(--text);
            border-color: var(--border-strong);
        }
        .btn:active { opacity: 0.75; }
        .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        @media (hover: hover) {
            .btn-primary:hover { background: #E0BC48; }
            .btn-secondary:hover { border-color: var(--accent-dim); }
            select:hover { border-color: var(--accent-dim); }
        }

        /* ─── Kiraan detik waktu seterusnya ─── */
        .countdown {
            background: linear-gradient(170deg, rgba(212, 175, 55, 0.10), rgba(212, 175, 55, 0.03));
            border: 1px solid var(--accent-line);
            border-radius: var(--radius);
            padding: 20px 18px;
            text-align: center;
        }
        .countdown .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent);
            opacity: 0.85;
        }
        .dot {
            width: 7px; height: 7px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 2s ease-out infinite;
        }
        @keyframes pulse {
            0%   { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.6); }
            70%  { box-shadow: 0 0 0 7px rgba(212, 175, 55, 0); }
            100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0); }
        }
        .countdown .next-name {
            margin-top: 10px;
            font-size: 1.75rem;
            font-weight: 650;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }
        .countdown .next-time {
            margin-top: 2px;
            font-size: 1rem;
            color: var(--accent);
            font-weight: 600;
        }
        .cd-clock {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 6px;
            margin-top: 18px;
        }
        .cd-unit {
            min-width: 62px;
            background: rgba(8, 12, 22, 0.55);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 9px 6px;
        }
        .cd-num {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: 0.01em;
        }
        .cd-lbl {
            display: block;
            margin-top: 3px;
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-faint);
        }
        .cd-sep {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-faint);
            padding-top: 11px;
        }

        /* ─── Senarai waktu hari ini (mobile dahulu) ─── */
        .today-list { display: flex; flex-direction: column; }
        .today-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 46px;
            padding: 4px 2px;
            border-bottom: 1px solid var(--border);
        }
        .today-row:last-child { border-bottom: 0; }
        .today-row .nm {
            font-size: 0.95rem;
            font-weight: 550;
            color: var(--text-dim);
        }
        .today-row .tm {
            font-size: 1.05rem;
            font-weight: 650;
            letter-spacing: -0.01em;
        }
        .today-row.is-next {
            background: var(--accent-soft);
            border-radius: var(--radius-sm);
            padding-inline: 12px;
            margin-inline: -10px;
            border-bottom-color: transparent;
        }
        .today-row.is-next .nm { color: var(--accent); font-weight: 700; }
        .today-row.is-next .tm { color: var(--accent); }
        .today-row.is-past .nm,
        .today-row.is-past .tm { opacity: 0.45; }

        /* ─── Kalendar: kad setiap hari (mobile) ─── */
        .day-list { display: flex; flex-direction: column; gap: 10px; }
        .day-card {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }
        .day-card[open] { border-color: var(--border-strong); }
        .day-card.is-today { border-color: var(--accent-line); background: var(--accent-soft); }

        .day-card summary {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: var(--tap);
            padding: 10px 14px;
            cursor: pointer;
            list-style: none;
            -webkit-tap-highlight-color: transparent;
        }
        .day-card summary::-webkit-details-marker { display: none; }
        .day-card summary:focus-visible { outline: 2px solid var(--accent); outline-offset: -2px; }

        .day-date { flex: 1 1 auto; min-width: 0; }
        .day-date .d {
            font-size: 0.98rem;
            font-weight: 650;
            letter-spacing: -0.01em;
        }
        .day-date .h {
            font-size: 0.74rem;
            color: var(--text-faint);
            margin-top: 1px;
        }
        .day-peek {
            flex: 0 0 auto;
            text-align: right;
            font-size: 0.78rem;
            color: var(--text-dim);
            line-height: 1.45;
        }
        .day-peek b { color: var(--text); font-weight: 650; }
        .day-chev {
            flex: 0 0 auto;
            width: 8px; height: 8px;
            border-right: 2px solid var(--text-faint);
            border-bottom: 2px solid var(--text-faint);
            transform: rotate(45deg);
            transition: transform 0.2s;
            margin-left: 2px;
        }
        .day-card[open] .day-chev { transform: rotate(-135deg); }

        .day-body {
            padding: 4px 14px 12px;
            border-top: 1px solid var(--border);
            margin-top: 2px;
        }
        .day-body .r {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 0;
            font-size: 0.88rem;
        }
        .day-body .r + .r { border-top: 1px solid rgba(35, 44, 66, 0.6); }
        .day-body .r span:first-child { color: var(--text-dim); }
        .day-body .r span:last-child { font-weight: 600; }

        .today-tag {
            display: inline-block;
            background: var(--accent);
            color: #141005;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 5px;
            margin-left: 7px;
            vertical-align: 1px;
        }

        /* ─── Kalendar: jadual (desktop sahaja) ─── */
        .table-scroll { display: none; }

        /* ─── Keadaan ─── */
        .note {
            font-size: 0.85rem;
            color: var(--text-dim);
            text-align: center;
            padding: 6px 0 2px;
        }

        .loader {
            width: 34px; height: 34px;
            border: 3px solid var(--border-strong);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 14px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .error-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--danger-bg);
            border: 1px solid rgba(255, 120, 120, 0.3);
            border-radius: var(--radius-sm);
            padding: 13px 15px;
            color: var(--danger);
            font-size: 0.9rem;
        }
        .error-box svg { width: 17px; height: 17px; flex-shrink: 0; margin-top: 2px; }

        /* ─── Status zon (dikesan automatik) ─── */
        .zone-status {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
            font-size: 0.76rem;
            color: var(--text-faint);
            line-height: 1.35;
        }
        .zone-status.is-detected { color: var(--accent); opacity: 0.9; }
        .zone-status svg { width: 13px; height: 13px; flex-shrink: 0; }
        .zone-status .spin {
            width: 11px; height: 11px;
            border: 2px solid var(--border-strong);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            flex-shrink: 0;
        }

        /* ─── Bar luar talian ─── */
        .offline-bar {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(212, 175, 55, 0.10);
            border: 1px solid var(--accent-line);
            border-radius: var(--radius-sm);
            padding: 11px 14px;
            font-size: 0.84rem;
            color: var(--accent);
        }
        .offline-bar svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* ─── Gesaan pasang ─── */
        .install-bar {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: calc(12px + env(safe-area-inset-bottom));
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius);
            box-shadow: 0 10px 32px rgba(0, 0, 0, 0.45);
            padding: 12px 12px 12px 14px;
            animation: slideUp 0.28s ease both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .install-bar .txt { flex: 1 1 auto; min-width: 0; font-size: 0.84rem; line-height: 1.35; }
        .install-bar .txt b { display: block; font-size: 0.9rem; font-weight: 650; }
        .install-bar .txt span { color: var(--text-dim); }
        .install-bar .btn {
            width: auto;
            min-height: 40px;
            padding: 0 16px;
            font-size: 0.88rem;
            flex: 0 0 auto;
        }
        .install-close {
            flex: 0 0 auto;
            width: 34px; height: 34px;
            display: grid;
            place-items: center;
            background: none;
            border: 0;
            color: var(--text-faint);
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
            border-radius: 8px;
            -webkit-tap-highlight-color: transparent;
        }
        @media (min-width: 680px) {
            .install-bar { left: auto; right: 20px; bottom: 20px; max-width: 390px; }
        }

        /* ─── Footer ─── */
        .site-footer {
            border-top: 1px solid var(--border);
            padding: 22px 0 calc(26px + env(safe-area-inset-bottom));
            text-align: center;
        }
        .visitors {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 0.78rem;
            color: var(--text-faint);
        }
        .visitors b {
            color: var(--text-dim);
            font-weight: 700;
            font-size: 0.88rem;
            letter-spacing: 0.02em;
        }
        .site-footer p {
            margin-top: 12px;
            font-size: 0.75rem;
            color: var(--text-faint);
            line-height: 1.6;
        }
        .site-footer a { color: var(--text-dim); }

        /* ═══════════════════ Desktop ═══════════════════ */
        @media (min-width: 680px) {
            .wrap { padding: 0 24px; }
            .site-header { padding-top: calc(40px + env(safe-area-inset-top)); padding-bottom: 32px; }
            .site-header h1 { font-size: 2rem; }
            .card { padding: 22px; }
            main { padding-top: 28px; }

            .field-row-3 {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr;
                gap: 12px;
                /* 'start', bukan 'end'. Medan zon menjadi lebih tinggi apabila
                   baris status muncul, dan penjajaran ke bawah akan menolak
                   Bulan/Tahun turun mengikutnya. */
                align-items: start;
            }
            .field-row-3 .field, .field-row-3 .pair { margin-top: 0; }
            .pair { display: contents; }

            .countdown { padding: 26px 22px; }
            .countdown .next-name { font-size: 2.1rem; }
            .cd-unit { min-width: 74px; padding: 11px 8px; }
            .cd-num { font-size: 1.85rem; }

            /* Waktu hari ini jadi grid kad */
            .today-list {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(94px, 1fr));
                gap: 10px;
            }
            .today-row {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                min-height: 82px;
                padding: 12px 8px;
                border-bottom: 0;
                background: var(--surface-2);
                border: 1px solid var(--border);
                border-radius: var(--radius-sm);
                text-align: center;
            }
            .today-row.is-next {
                margin-inline: 0;
                padding-inline: 8px;
                border-color: var(--accent-line);
            }
            .today-row .nm { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; }
            .today-row .tm { font-size: 0.98rem; }

            /* Kalendar tukar daripada kad kepada jadual */
            .day-list { display: none; }
            .table-scroll {
                display: block;
                max-height: 460px;
                overflow: auto;
                border: 1px solid var(--border);
                border-radius: var(--radius-sm);
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.85rem;
            }
            thead th {
                position: sticky;
                top: 0;
                z-index: 1;
                background: var(--surface-2);
                color: var(--text-faint);
                font-size: 0.67rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.07em;
                text-align: center;
                padding: 11px 8px;
                border-bottom: 1px solid var(--border-strong);
                white-space: nowrap;
            }
            thead th:first-child { text-align: left; padding-left: 14px; }
            tbody td {
                padding: 10px 8px;
                text-align: center;
                color: var(--text-dim);
                border-bottom: 1px solid var(--border);
                white-space: nowrap;
            }
            tbody td:first-child {
                text-align: left;
                padding-left: 14px;
                color: var(--text);
                font-weight: 600;
            }
            tbody tr:last-child td { border-bottom: 0; }
            tbody tr.is-today { background: var(--accent-soft); }
            tbody tr.is-today td { color: var(--accent); }
            tbody tr.is-today td:first-child { color: var(--accent); }
        }

        /* ═══════════════════ Akses ═══════════════════ */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="wrap">
            <h1>Waktu Solat Malaysia</h1>
            <p class="sub" id="headerSub">Waktu solat terkini untuk seluruh Malaysia</p>
            <div id="ramadanBadge" class="ramadan-pill hidden">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M21 13.5A9 9 0 1 1 10.5 3a7 7 0 1 0 10.5 10.5Z"/>
                </svg>
                <span id="ramadanDayText">Ramadan</span>
            </div>
        </div>
    </header>

    <main>
        <div class="wrap">

            <!-- ─── Status luar talian ─── -->
            <div id="offlineBar" class="offline-bar hidden" role="status" style="margin-bottom:16px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 1l22 22M16.7 16.7A10.9 10.9 0 0 1 12 18M5 12.5a10.9 10.9 0 0 1 4-2.3M2 8.8a16 16 0 0 1 5-3M22 8.8a16 16 0 0 0-8.6-3.9M12 21h.01"/>
                </svg>
                <span>Tiada sambungan. Memaparkan waktu solat yang disimpan.</span>
            </div>

            <!-- ─── Pemilih zon ─── -->
            <section class="card">
                <button type="button" onclick="detectLocation()" class="btn btn-secondary" id="gpsBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="9"/>
                        <path d="M12 1v3M12 20v3M23 12h-3M4 12H1"/>
                    </svg>
                    Kesan lokasi saya
                </button>

                <div class="field-row-3" style="margin-top:16px;">
                    <div class="field">
                        <label class="lbl" for="zoneSelect">Zon</label>
                        <div class="select-wrap">
                            <select id="zoneSelect">
                                <option value="">Memuat zon…</option>
                            </select>
                        </div>
                        <p class="zone-status hidden" id="zoneStatus"></p>
                    </div>
                    <div class="pair">
                    <div class="field">
                        <label class="lbl" for="monthSelect">Bulan</label>
                        <div class="select-wrap">
                            <select id="monthSelect">
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Mac</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Jun</option>
                                <option value="7">Julai</option>
                                <option value="8">Ogos</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Disember</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label class="lbl" for="yearSelect">Tahun</label>
                        <div class="select-wrap">
                            <select id="yearSelect"></select>
                        </div>
                    </div>
                    </div>
                </div>

                <button type="button" id="searchBtn" class="btn btn-primary" style="margin-top:16px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    Cari waktu solat
                </button>
            </section>

            <!-- ─── Ralat ─── -->
            <div id="errorMessage" class="error-box hidden stack-gap" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/><path d="M12 7.5v5M12 16h.01"/>
                </svg>
                <div><strong>Ralat.</strong> <span id="errorText"></span></div>
            </div>

            <!-- ─── Memuat ─── -->
            <div id="loadingIndicator" class="hidden stack-gap" style="text-align:center; padding:34px 0;">
                <div class="loader"></div>
                <p class="note">Memuat data…</p>
            </div>

            <!-- ─── Hasil ─── -->
            <div id="prayerTimesContainer" class="hidden">

                <div id="countdownCard" class="countdown stack-gap hidden" aria-live="polite">
                    <div class="eyebrow"><span class="dot"></span> Waktu solat seterusnya</div>
                    <div class="next-name" id="nextPrayerName">–</div>
                    <div class="next-time tnum" id="nextPrayerTime">–</div>
                    <div class="cd-clock">
                        <div class="cd-unit"><span class="cd-num tnum" id="cdHours">00</span><span class="cd-lbl">jam</span></div>
                        <span class="cd-sep">:</span>
                        <div class="cd-unit"><span class="cd-num tnum" id="cdMins">00</span><span class="cd-lbl">minit</span></div>
                        <span class="cd-sep">:</span>
                        <div class="cd-unit"><span class="cd-num tnum" id="cdSecs">00</span><span class="cd-lbl">saat</span></div>
                    </div>
                </div>

                <section class="card stack-gap" id="todayCard">
                    <h2 class="card-title" id="todayCardTitle">Waktu solat hari ini</h2>
                    <div class="today-list tnum" id="todayPrayerTimes"></div>
                </section>

                <section class="card stack-gap">
                    <h2 class="card-title" id="monthCardTitle">Kalendar bulanan</h2>
                    <div class="day-list tnum" id="dayList"></div>
                    <div class="table-scroll">
                        <table class="tnum">
                            <thead>
                                <tr>
                                    <th scope="col">Tarikh</th>
                                    <th scope="col">Hijri</th>
                                    <th scope="col">Imsak</th>
                                    <th scope="col">Subuh</th>
                                    <th scope="col">Syuruk</th>
                                    <th scope="col">Zohor</th>
                                    <th scope="col">Asar</th>
                                    <th scope="col">Maghrib</th>
                                    <th scope="col">Isyak</th>
                                </tr>
                            </thead>
                            <tbody id="prayerTimesTable"></tbody>
                        </table>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div class="visitors">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                </svg>
                <span>Pelawat</span>
                <b class="tnum" id="visitorCount">—</b>
            </div>
            <p>
                &copy; {{ date('Y') }} Waktu Solat Malaysia<br>
                Data daripada <a href="https://api.waktusolat.app" rel="noopener noreferrer" target="_blank">API Waktu Solat Malaysia</a> (e-Solat JAKIM)
            </p>
        </div>
    </footer>

    <!-- Gesaan pasang; dipaparkan hanya bila boleh dipasang -->
    <div id="installBar" class="install-bar hidden">
        <div class="txt">
            <b>Pasang aplikasi</b>
            <span id="installHint">Akses pantas dan boleh dibuka tanpa internet.</span>
        </div>
        <button type="button" id="installBtn" class="btn btn-primary">Pasang</button>
        <button type="button" id="installClose" class="install-close" aria-label="Tutup">&times;</button>
    </div>

    <script>
        'use strict';

        const LAST_ZONE_KEY = 'waktu_solat_last_zone';

        // ─── Waktu Malaysia ───
        // Waktu solat JAKIM sentiasa dalam waktu Malaysia. Tanpa menetapkan zon
        // waktu secara eksplisit, peranti di luar negara (atau yang tersalah set)
        // akan memaparkan waktu solat yang salah.
        const MY_TZ = 'Asia/Kuala_Lumpur';

        // Tarikh "hari ini" mengikut waktu Malaysia, bukan waktu peranti.
        function malaysiaToday() {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: MY_TZ, year: 'numeric', month: '2-digit', day: '2-digit'
            }).formatToParts(new Date());
            const get = type => parseInt(parts.find(part => part.type === type).value, 10);
            return { year: get('year'), month: get('month'), day: get('day') };
        }

        const PRAYERS = [
            { key: 'imsak',   name: 'Imsak'   },
            { key: 'fajr',    name: 'Subuh'   },
            { key: 'syuruk',  name: 'Syuruk'  },
            { key: 'dhuhr',   name: 'Zohor'   },
            { key: 'asr',     name: 'Asar'    },
            { key: 'maghrib', name: 'Maghrib' },
            { key: 'isha',    name: 'Isyak'   },
        ];

        // Waktu yang dipaparkan ringkas pada kad hari (keadaan tertutup).
        const PEEK = ['fajr', 'dhuhr', 'maghrib'];

        const $ = id => document.getElementById(id);

        let zonesData = [];
        let prayerData = [];
        let viewing = { month: null, year: null };
        let countdownInterval = null;
        let nextPrayerKey = null;

        const desktopQuery = window.matchMedia('(min-width: 680px)');

        /* ═══════════════ Pembantu ═══════════════ */

        function formatTime(timestamp) {
            if (!timestamp) return '–';
            return new Date(timestamp * 1000).toLocaleTimeString('ms-MY', {
                hour: '2-digit', minute: '2-digit', timeZone: MY_TZ
            });
        }

        function getMonthName(month) {
            return ['Jan', 'Feb', 'Mac', 'Apr', 'Mei', 'Jun',
                    'Jul', 'Ogos', 'Sep', 'Okt', 'Nov', 'Dis'][parseInt(month, 10) - 1];
        }

        function getMonthNameFull(month) {
            return ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai',
                    'Ogos', 'September', 'Oktober', 'November', 'Disember'][parseInt(month, 10) - 1];
        }

        // Bulan yang sedang dilihat sama dengan bulan sebenar di Malaysia?
        // Tanpa semakan ini, hari ke-N bulan lain tersilap ditanda "hari ini".
        function viewingCurrentMonth() {
            const t = malaysiaToday();
            return viewing.month === t.month && viewing.year === t.year;
        }

        function showLoading() {
            $('loadingIndicator').classList.remove('hidden');
            $('prayerTimesContainer').classList.add('hidden');
        }
        function hideLoading() { $('loadingIndicator').classList.add('hidden'); }

        function showError(message) {
            $('errorText').textContent = message;
            $('errorMessage').classList.remove('hidden');
        }
        function hideError() { $('errorMessage').classList.add('hidden'); }

        /* ═══════════════ GPS ═══════════════ */

        // Pengguna yang memilih zon sendiri tidak boleh ditindih oleh GPS
        // yang selesai kemudian.
        let zonePickedManually = false;

        function setZoneStatus(text, kind) {
            const el = $('zoneStatus');
            if (!text) { el.classList.add('hidden'); el.innerHTML = ''; return; }

            const icon = kind === 'detecting'
                ? '<span class="spin"></span>'
                : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"'
                  + ' stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/>'
                  + '<circle cx="12" cy="12" r="9"/><path d="M12 1v3M12 20v3M23 12h-3M4 12H1"/></svg>';

            el.innerHTML = icon + '<span></span>';
            el.querySelector('span:last-child').textContent = text;
            el.classList.toggle('is-detected', kind === 'detected');
            el.classList.remove('hidden');
        }

        // Baca keadaan kebenaran TANPA mencetuskan dialog. Mengembalikan null
        // bila Permissions API tiada (contohnya Safari lama), yang bermakna
        // kita tidak boleh tahu tanpa bertanya -- jadi kita tidak bertanya.
        async function geolocationStatus() {
            if (!navigator.geolocation) return null;
            if (!navigator.permissions || !navigator.permissions.query) return null;
            try {
                return await navigator.permissions.query({ name: 'geolocation' });
            } catch (e) {
                return null;
            }
        }

        function currentPosition(options) {
            return new Promise(function (resolve, reject) {
                navigator.geolocation.getCurrentPosition(resolve, reject, options);
            });
        }

        function positionErrorMessage(error) {
            switch (error && error.code) {
                case 1:  return 'Kebenaran lokasi ditolak.';
                case 2:  return 'Lokasi tidak dapat ditentukan.';
                case 3:  return 'Pengesanan lokasi mengambil masa terlalu lama.';
                default: return 'Gagal mengesan lokasi.';
            }
        }

        // silent = dipanggil sendiri semasa aplikasi dibuka. Kegagalan mesti
        // senyap; pengguna tidak meminta apa-apa, jadi tiada ralat dipaparkan.
        async function useGpsLocation(options) {
            const silent = !!(options && options.silent);
            const btn = $('gpsBtn');

            if (!silent) { btn.disabled = true; hideError(); }
            setZoneStatus('Mengesan lokasi anda…', 'detecting');

            try {
                const position = await currentPosition({
                    enableHighAccuracy: false,
                    timeout: 10000,
                    // Terima bacaan sehingga 5 minit lalu: jauh lebih pantas
                    // semasa dibuka, dan zon solat tidak berubah sehalus itu.
                    maximumAge: silent ? 300000 : 60000
                });

                const lat = position.coords.latitude;
                const long = position.coords.longitude;

                const response = await fetch(`/waktu-solat/gps?lat=${lat}&long=${long}`);
                const data = await response.json();
                if (!response.ok || data.error) {
                    throw new Error(data.error || 'Gagal dapatkan waktu solat');
                }

                // Pengguna sempat memilih zon sendiri semasa GPS berjalan.
                if (silent && zonePickedManually) { setZoneStatus(''); return; }

                const zoneSelect = $('zoneSelect');
                const previous = zoneSelect.value;
                zoneSelect.value = data.zone;
                if (zoneSelect.value !== data.zone) {
                    throw new Error(`Zon ${data.zone} tidak dijumpai dalam senarai.`);
                }
                localStorage.setItem(LAST_ZONE_KEY, data.zone);

                // Zon sama dengan yang sudah dipapar: tiada apa perlu dimuat semula.
                if (previous === data.zone && prayerData.length) {
                    setZoneStatus('Zon disahkan dari lokasi anda.', 'detected');
                    return;
                }

                const today = malaysiaToday();
                const sameMonth = Number($('monthSelect').value) === today.month
                               && Number($('yearSelect').value) === today.year;

                // /waktu-solat/gps sudah memulangkan waktu solat sebulan penuh.
                // Guna terus dan jimat satu permintaan rangkaian sepenuhnya.
                if (sameMonth && Array.isArray(data.prayers) && data.prayers.length) {
                    viewing = { month: today.month, year: today.year };
                    prayerData = data.prayers;
                    hideLoading();
                    hideError();
                    displayPrayerTimes();
                    $('prayerTimesContainer').classList.remove('hidden');
                } else {
                    searchPrayerTimes();
                }

                // Jangan ulang nama zon: pemilih tepat di atas sudah memaparkannya,
                // dan nama zon JAKIM boleh mencapai 60+ aksara lalu membalut 3 baris.
                setZoneStatus('Zon dikesan automatik daripada lokasi anda.', 'detected');
            } catch (error) {
                setZoneStatus('');
                if (!silent) {
                    showError(error.code ? positionErrorMessage(error) : error.message);
                }
            } finally {
                if (!silent) btn.disabled = false;
            }
        }

        function detectLocation() {
            if (!navigator.geolocation) {
                showError('Peranti ini tidak menyokong pengesanan lokasi.');
                return;
            }
            useGpsLocation({ silent: false });
        }

        // Kesan automatik semasa dibuka, tetapi HANYA bila kebenaran sudah
        // diberi sebelum ini. Keadaan 'prompt' bermakna dialog akan muncul,
        // dan memunculkannya sebaik aplikasi dibuka adalah mengganggu --
        // pengguna itu menekan butang sendiri bila mereka mahu.
        async function initAutoLocation() {
            const status = await geolocationStatus();
            if (!status) return;

            if (status.state === 'granted') {
                useGpsLocation({ silent: true });
            }

            // Kalau kebenaran diberi kemudian melalui tetapan pelayar,
            // terus gunakannya tanpa perlu muat semula halaman.
            status.addEventListener('change', function () {
                if (status.state === 'granted' && !zonePickedManually) {
                    useGpsLocation({ silent: true });
                }
            });
        }

        /* ═══════════════ Muat zon ═══════════════ */

        async function loadZones() {
            try {
                const response = await fetch('/api/zones');
                zonesData = await response.json();

                const zoneSelect = $('zoneSelect');
                zoneSelect.innerHTML = '<option value="">Pilih zon…</option>';

                zonesData.forEach(zone => {
                    const option = document.createElement('option');
                    option.value = zone.jakimCode;
                    option.textContent = `${zone.daerah} (${zone.jakimCode})`;
                    zoneSelect.appendChild(option);
                });

                const lastZone = localStorage.getItem(LAST_ZONE_KEY);
                if (lastZone) {
                    zoneSelect.value = lastZone;
                    if (zoneSelect.value === lastZone) searchPrayerTimes();
                }
            } catch (error) {
                showError('Gagal memuat senarai zon.');
            }
        }

        function populateYears() {
            const yearSelect = $('yearSelect');
            const currentYear = malaysiaToday().year;
            for (let year = currentYear - 1; year <= currentYear + 1; year++) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                if (year === currentYear) option.selected = true;
                yearSelect.appendChild(option);
            }
        }

        function setCurrentDate() {
            $('monthSelect').value = malaysiaToday().month;
        }

        /* ═══════════════ Cari ═══════════════ */

        async function searchPrayerTimes() {
            const zone = $('zoneSelect').value;
            const month = parseInt($('monthSelect').value, 10);
            const year = parseInt($('yearSelect').value, 10);

            if (!zone) { showError('Sila pilih zon.'); return; }

            showLoading();
            hideError();

            try {
                const response = await fetch(`/api/prayer-times?zone=${zone}&month=${month}&year=${year}`);
                const data = await response.json();
                if (data.error) throw new Error(data.error);

                viewing = { month, year };
                prayerData = data.prayers || [];
                displayPrayerTimes();
                hideLoading();
                $('prayerTimesContainer').classList.remove('hidden');
            } catch (error) {
                hideLoading();
                showError('Gagal memuat data waktu solat. ' + error.message);
            }
        }

        /* ═══════════════ Papar ═══════════════ */

        function displayPrayerTimes() {
            const zoneText = $('zoneSelect').selectedOptions[0]?.textContent || '';
            $('headerSub').textContent =
                `${zoneText} · ${getMonthNameFull(viewing.month)} ${viewing.year}`;

            $('monthCardTitle').textContent =
                `Kalendar ${getMonthNameFull(viewing.month)} ${viewing.year}`;

            const isCurrent = viewingCurrentMonth();
            const todayPrayer = isCurrent
                ? prayerData.find(p => p.day === malaysiaToday().day)
                : null;

            // Kiraan detik dan "waktu hari ini" hanya bermakna untuk bulan semasa.
            if (todayPrayer) {
                $('todayCard').classList.remove('hidden');
                displayTodayPrayerTimes(todayPrayer);
                startCountdown(todayPrayer);
            } else {
                $('todayCard').classList.add('hidden');
                $('countdownCard').classList.add('hidden');
                stopCountdown();
                nextPrayerKey = null;
            }

            updateRamadanBadge(todayPrayer);
            renderCalendar();
        }

        function displayTodayPrayerTimes(todayPrayer) {
            const t = malaysiaToday();
            $('todayCardTitle').textContent =
                `Waktu solat hari ini · ${t.day} ${getMonthName(t.month)}`;

            $('todayPrayerTimes').innerHTML = PRAYERS.map(p => `
                <div class="today-row" data-key="${p.key}">
                    <span class="nm">${p.name}</span>
                    <span class="tm">${formatTime(todayPrayer[p.key])}</span>
                </div>
            `).join('');

            highlightNextPrayer();
        }

        // Tandakan waktu yang sudah berlalu dan waktu seterusnya dalam senarai.
        function highlightNextPrayer() {
            const rows = document.querySelectorAll('#todayPrayerTimes .today-row');
            if (!rows.length) return;

            const now = Math.floor(Date.now() / 1000);
            const todayPrayer = prayerData.find(p => p.day === malaysiaToday().day);
            if (!todayPrayer) return;

            rows.forEach(row => {
                const ts = todayPrayer[row.dataset.key];
                row.classList.toggle('is-next', row.dataset.key === nextPrayerKey);
                row.classList.toggle('is-past', !!ts && ts <= now && row.dataset.key !== nextPrayerKey);
            });
        }

        function updateRamadanBadge(todayPrayer) {
            const badge = $('ramadanBadge');

            if (!todayPrayer || !todayPrayer.hijri) { badge.classList.add('hidden'); return; }

            // Format hijri dari API: "1446-09-22" (YYYY-MM-DD). Ramadan = bulan ke-9.
            const parts = todayPrayer.hijri.split('-');
            if (parts.length !== 3) { badge.classList.add('hidden'); return; }

            if (parseInt(parts[1], 10) === 9) {
                $('ramadanDayText').textContent = 'Ramadan hari ke-' + parseInt(parts[2], 10);
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        /* ═══════════════ Kiraan detik ═══════════════ */

        function stopCountdown() {
            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
        }

        function startCountdown(todayPrayer) {
            stopCountdown();

            const schedule = PRAYERS
                .map(p => ({ key: p.key, name: p.name, ts: todayPrayer[p.key] }))
                .filter(p => p.ts);

            const card = $('countdownCard');

            function tick() {
                const now = Math.floor(Date.now() / 1000);
                const next = schedule.find(p => p.ts > now);

                if (!next) {
                    // Semua waktu solat hari ini sudah berlalu.
                    nextPrayerKey = null;
                    $('nextPrayerName').textContent = 'Selesai';
                    $('nextPrayerTime').textContent = 'Semua waktu solat hari ini telah berlalu';
                    $('cdHours').textContent = '00';
                    $('cdMins').textContent = '00';
                    $('cdSecs').textContent = '00';
                    card.classList.remove('hidden');
                    highlightNextPrayer();
                    stopCountdown();
                    return;
                }

                // Waktu seterusnya bertukar: segarkan tanda pada senarai.
                if (next.key !== nextPrayerKey) {
                    nextPrayerKey = next.key;
                    highlightNextPrayer();
                }

                const diff = next.ts - now;
                $('nextPrayerName').textContent = next.name;
                $('nextPrayerTime').textContent = 'Pada ' + formatTime(next.ts);
                $('cdHours').textContent = String(Math.floor(diff / 3600)).padStart(2, '0');
                $('cdMins').textContent = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                $('cdSecs').textContent = String(diff % 60).padStart(2, '0');
                card.classList.remove('hidden');
            }

            tick();
            countdownInterval = setInterval(tick, 1000);
        }

        /* ═══════════════ Kalendar ═══════════════ */

        // Kad setiap hari pada mobile, jadual penuh pada desktop. Hanya satu
        // daripadanya dibina pada satu-satu masa supaya DOM kekal kecil.
        function renderCalendar() {
            if (desktopQuery.matches) {
                $('prayerTimesTable').innerHTML = buildTableRows();
                $('dayList').innerHTML = '';
            } else {
                $('dayList').innerHTML = buildDayCards();
                $('prayerTimesTable').innerHTML = '';
            }
        }

        function todayDayNumber() {
            return viewingCurrentMonth() ? malaysiaToday().day : null;
        }

        function buildDayCards() {
            const today = todayDayNumber();

            return prayerData.map(prayer => {
                const isToday = prayer.day === today;
                const peek = PEEK.map(key => {
                    const label = PRAYERS.find(p => p.key === key).name;
                    return `${label} <b>${formatTime(prayer[key])}</b>`;
                }).join('<br>');

                const rows = PRAYERS.map(p =>
                    `<div class="r"><span>${p.name}</span><span>${formatTime(prayer[p.key])}</span></div>`
                ).join('');

                return `
                    <details class="day-card${isToday ? ' is-today' : ''}"${isToday ? ' open' : ''}>
                        <summary>
                            <span class="day-date">
                                <span class="d">${prayer.day} ${getMonthName(viewing.month)}${isToday ? '<span class="today-tag">Hari ini</span>' : ''}</span>
                                <span class="h">${prayer.hijri || ''}</span>
                            </span>
                            <span class="day-peek">${peek}</span>
                            <span class="day-chev"></span>
                        </summary>
                        <div class="day-body">${rows}</div>
                    </details>
                `;
            }).join('');
        }

        function buildTableRows() {
            const today = todayDayNumber();

            return prayerData.map(prayer => {
                const isToday = prayer.day === today;
                const cells = PRAYERS.map(p => `<td>${formatTime(prayer[p.key])}</td>`).join('');
                return `
                    <tr class="${isToday ? 'is-today' : ''}">
                        <td>${prayer.day} ${getMonthName(viewing.month)}${isToday ? '<span class="today-tag">Hari ini</span>' : ''}</td>
                        <td>${prayer.hijri || '–'}</td>
                        ${cells}
                    </tr>
                `;
            }).join('');
        }

        /* ═══════════════ Kiraan pelawat ═══════════════ */

        function formatVisitorCount(n) {
            if (n >= 1000000) return (n / 1000000).toFixed(1).replace(/\.0$/, '') + 'J';
            if (n >= 1000) return (n / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
            return n.toLocaleString('ms-MY');
        }

        function animateCount(target) {
            const el = $('visitorCount');
            const value = Number(target) || 0;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                el.textContent = formatVisitorCount(value);
                return;
            }

            const start = Date.now();
            const tick = () => {
                const progress = Math.min((Date.now() - start) / 1000, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = formatVisitorCount(Math.round(value * eased));
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }

        async function trackAndShowVisitor() {
            try {
                const visited = sessionStorage.getItem('ws_visited');
                const res = visited
                    ? await fetch('/api/visitor/count')
                    : await fetch('/api/visitor/track', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'Content-Type': 'application/json'
                        }
                    });

                const data = await res.json();
                if (!visited) sessionStorage.setItem('ws_visited', '1');
                animateCount(data.count);
            } catch (e) {
                $('visitorCount').textContent = '–';
            }
        }

        /* ═══════════════ Mula ═══════════════ */

        document.addEventListener('DOMContentLoaded', function () {
            populateYears();
            setCurrentDate();
            trackAndShowVisitor();

            // Zon tersimpan dipapar dahulu supaya kandungan muncul serta-merta,
            // kemudian GPS memperhalusinya di latar belakang. initAutoLocation
            // mesti menunggu loadZones kerana ia menetapkan nilai <select>.
            loadZones().then(initAutoLocation);

            $('zoneSelect').addEventListener('change', function () {
                zonePickedManually = true;
                setZoneStatus('');
                if (this.value) {
                    localStorage.setItem(LAST_ZONE_KEY, this.value);
                    searchPrayerTimes();
                }
            });
            $('searchBtn').addEventListener('click', searchPrayerTimes);

            // Bina semula kalendar bila bertukar antara susun atur mobile/desktop.
            desktopQuery.addEventListener('change', function () {
                if (prayerData.length) renderCalendar();
            });

            initOfflineIndicator();
            initInstallPrompt();
        });

        /* ═══════════════ PWA ═══════════════ */

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {
                    // Pendaftaran gagal hanya bermakna tiada sokongan luar talian;
                    // aplikasi masih berfungsi sepenuhnya.
                });
            });

            // Bila service worker baharu mengambil alih, muat semula sekali
            // supaya pengguna terus dapat versi terkini.
            let reloading = false;
            navigator.serviceWorker.addEventListener('controllerchange', function () {
                if (reloading) return;
                reloading = true;
                window.location.reload();
            });
        }

        function initOfflineIndicator() {
            const bar = $('offlineBar');
            const sync = () => bar.classList.toggle('hidden', navigator.onLine);
            window.addEventListener('online', sync);
            window.addEventListener('offline', sync);
            sync();
        }

        const INSTALL_DISMISSED = 'ws_install_dismissed';

        function initInstallPrompt() {
            const bar = $('installBar');
            const btn = $('installBtn');

            if (localStorage.getItem(INSTALL_DISMISSED)) return;

            // Sudah dipasang: tiada apa nak digesa.
            const standalone = window.matchMedia('(display-mode: standalone)').matches
                            || window.navigator.standalone === true;
            if (standalone) return;

            $('installClose').addEventListener('click', function () {
                bar.classList.add('hidden');
                localStorage.setItem(INSTALL_DISMISSED, '1');
            });

            // iOS tidak menyokong beforeinstallprompt; pengguna perlu guna
            // menu Kongsi, jadi tunjukkan arahan dan bukan butang.
            const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);
            if (isIOS) {
                $('installHint').textContent = 'Tekan butang Kongsi, kemudian "Add to Home Screen".';
                btn.classList.add('hidden');
                bar.classList.remove('hidden');
                return;
            }

            let deferred = null;

            window.addEventListener('beforeinstallprompt', function (event) {
                event.preventDefault();
                deferred = event;
                bar.classList.remove('hidden');
            });

            btn.addEventListener('click', async function () {
                if (!deferred) return;
                bar.classList.add('hidden');
                deferred.prompt();
                await deferred.userChoice;
                deferred = null;
                localStorage.setItem(INSTALL_DISMISSED, '1');
            });

            window.addEventListener('appinstalled', function () {
                bar.classList.add('hidden');
                localStorage.setItem(INSTALL_DISMISSED, '1');
            });
        }
    </script>
</body>

</html>
