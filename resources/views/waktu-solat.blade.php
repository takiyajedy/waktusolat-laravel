<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Waktu Solat Malaysia - Dapatkan waktu solat terkini untuk seluruh Malaysia">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Waktu Solat Malaysia – Ramadan Kareem</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Amiri:wght@400;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F0D060;
            --gold-dim: #8B6914;
            --deep-navy: #050B1F;
            --navy: #0A1535;
            --navy-mid: #0F1E45;
            --navy-card: #111D40;
            --navy-border: #1C2E5A;
            --teal-accent: #1A6B6B;
            --teal-glow: #24A0A0;
            --cream: #FFF8E7;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--deep-navy);
            color: var(--cream);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── Stars background ─── */
        .stars-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle var(--dur, 3s) ease-in-out infinite var(--delay, 0s);
            opacity: 0;
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(0.8); }
            50% { opacity: var(--max-op, 0.7); transform: scale(1); }
        }

        /* ─── Lantern SVG animation ─── */
        .lantern {
            animation: sway 4s ease-in-out infinite;
            transform-origin: top center;
        }
        .lantern:nth-child(2) { animation-delay: -2s; }
        @keyframes sway {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(6deg); }
        }
        .lantern-glow {
            animation: glow-pulse 3s ease-in-out infinite;
        }
        .lantern-glow:nth-child(2) { animation-delay: -1.5s; }
        @keyframes glow-pulse {
            0%, 100% { opacity: 0.5; r: 12; }
            50% { opacity: 0.9; r: 18; }
        }

        /* ─── Crescent moon ─── */
        .moon-container {
            position: relative;
            display: inline-block;
        }
        .moon-glow {
            position: absolute;
            inset: -20px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,175,55,0.25) 0%, transparent 70%);
            animation: moon-glow-pulse 3s ease-in-out infinite;
        }
        @keyframes moon-glow-pulse {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        /* ─── Cards ─── */
        .ramadan-card {
            background: linear-gradient(145deg, var(--navy-card), var(--navy-mid));
            border: 1px solid var(--navy-border);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }
        .ramadan-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        /* ─── Gold divider ─── */
        .gold-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold-dim), var(--gold), var(--gold-dim), transparent);
            margin: 0 auto;
        }

        /* ─── Prayer cards ─── */
        .prayer-card {
            background: linear-gradient(160deg, rgba(20,30,65,0.9), rgba(10,20,48,0.9));
            border: 1px solid var(--navy-border);
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }
        .prayer-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(212,175,55,0.05), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .prayer-card:hover {
            transform: translateY(-4px);
            border-color: var(--gold-dim);
            box-shadow: 0 12px 32px rgba(212,175,55,0.15);
        }
        .prayer-card:hover::after { opacity: 1; }

        .prayer-card.imsak-card { border-top: 2px solid #4A90D9; }
        .prayer-card.subuh-card { border-top: 2px solid #7B68EE; }
        .prayer-card.syuruk-card { border-top: 2px solid #FF8C42; }
        .prayer-card.zohor-card { border-top: 2px solid var(--gold); }
        .prayer-card.asar-card { border-top: 2px solid #E8985E; }
        .prayer-card.maghrib-card { border-top: 2px solid #FF6B6B; }
        .prayer-card.isyak-card { border-top: 2px solid #9B59B6; }

        /* ─── Buttons ─── */
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-dim), var(--gold), var(--gold-dim));
            background-size: 200% 100%;
            color: var(--deep-navy);
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Nunito', sans-serif;
        }
        .btn-gold:hover {
            background-position: 100% 0;
            box-shadow: 0 6px 24px rgba(212,175,55,0.35);
            transform: translateY(-2px);
        }

        .btn-gps {
            background: linear-gradient(135deg, var(--teal-accent), var(--teal-glow));
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Nunito', sans-serif;
        }
        .btn-gps:hover {
            box-shadow: 0 6px 24px rgba(36,160,160,0.3);
            transform: translateY(-2px);
        }

        /* ─── Selects ─── */
        .ramadan-select {
            background: var(--navy-mid);
            color: var(--cream);
            border: 1px solid var(--navy-border);
            border-radius: 10px;
            padding: 9px 12px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.85rem;
            width: 100%;
            appearance: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .ramadan-select:focus {
            outline: none;
            border-color: var(--gold-dim);
            box-shadow: 0 0 0 2px rgba(212,175,55,0.15);
        }
        .ramadan-select option { background: var(--navy); }

        .select-wrapper {
            position: relative;
        }
        .select-wrapper::after {
            content: '▾';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold-dim);
            pointer-events: none;
        }

        /* ─── Table ─── */
        .ramadan-table { width: 100%; border-collapse: collapse; font-size: 0.78rem; }
        .ramadan-table thead th {
            background: linear-gradient(135deg, var(--navy-mid), #0D1A3E);
            color: var(--gold);
            font-family: 'Cinzel Decorative', serif;
            font-size: 0.65rem;
            letter-spacing: 0.05em;
            padding: 10px 8px;
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid var(--gold-dim);
        }
        .ramadan-table tbody tr {
            border-bottom: 1px solid rgba(28,46,90,0.5);
            transition: background 0.2s;
        }
        .ramadan-table tbody tr:hover { background: rgba(212,175,55,0.04); }
        .ramadan-table tbody td { padding: 8px 8px; color: rgba(255,248,231,0.8); text-align: center; }
        .ramadan-table tbody td:first-child { text-align: left; color: var(--cream); font-weight: 600; }
        .ramadan-table tbody tr.today-row {
            background: linear-gradient(90deg, rgba(212,175,55,0.08), rgba(212,175,55,0.04));
        }
        .ramadan-table tbody tr.today-row td { color: var(--gold-light); }

        /* ─── Loader ─── */
        .ramadan-loader {
            width: 44px; height: 44px;
            border: 3px solid rgba(212,175,55,0.15);
            border-top-color: var(--gold);
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
            margin: 0 auto 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ─── Section title ─── */
        .section-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 0.95rem;
            color: var(--gold);
            letter-spacing: 0.08em;
            text-align: center;
            margin-bottom: 16px;
        }

        /* ─── Header title ─── */
        .header-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: clamp(1.3rem, 4vw, 2.2rem);
            background: linear-gradient(135deg, var(--gold-light), var(--gold), #B8942A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.3;
        }
        .header-subtitle {
            font-family: 'Amiri', serif;
            font-size: clamp(0.9rem, 2.5vw, 1.15rem);
            color: rgba(212,175,55,0.75);
            letter-spacing: 0.05em;
        }

        /* ─── Arabic decorative pattern ─── */
        .arabesque-top {
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg,
                transparent 0%, var(--gold-dim) 20%, var(--gold) 50%, var(--gold-dim) 80%, transparent 100%);
        }

        /* ─── Fade in ─── */
        .fade-up {
            animation: fadeUp 0.6s ease both;
        }
        .fade-up-delay-1 { animation-delay: 0.1s; }
        .fade-up-delay-2 { animation-delay: 0.2s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ─── Geometric corner decorations ─── */
        .corner-deco {
            position: absolute;
            width: 40px; height: 40px;
            opacity: 0.3;
        }
        .corner-deco.tl { top: 8px; left: 8px; border-top: 2px solid var(--gold); border-left: 2px solid var(--gold); }
        .corner-deco.tr { top: 8px; right: 8px; border-top: 2px solid var(--gold); border-right: 2px solid var(--gold); }
        .corner-deco.bl { bottom: 8px; left: 8px; border-bottom: 2px solid var(--gold); border-left: 2px solid var(--gold); }
        .corner-deco.br { bottom: 8px; right: 8px; border-bottom: 2px solid var(--gold); border-right: 2px solid var(--gold); }

        /* ─── Badge today ─── */
        .today-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--gold-dim), var(--gold));
            color: var(--deep-navy);
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.07em;
            padding: 1px 6px;
            border-radius: 4px;
            margin-right: 4px;
            vertical-align: middle;
        }

        /* ─── Error ─── */
        .error-box {
            background: rgba(180,30,30,0.15);
            border: 1px solid rgba(255,100,100,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            color: #FF9999;
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--navy); }
        ::-webkit-scrollbar-thumb { background: var(--gold-dim); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gold); }


        /* ─── Countdown Banner ─── */
        .countdown-banner {
            background: linear-gradient(135deg, rgba(212,175,55,0.12), rgba(212,175,55,0.05));
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .countdown-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(212,175,55,0.04), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer {
            0%, 100% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
        }
        .countdown-digit {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            background: rgba(10,21,53,0.8);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 10px;
            padding: 8px 14px;
            min-width: 56px;
        }
        .countdown-num {
            font-family: "Cinzel Decorative", serif;
            font-size: 1.6rem;
            color: var(--gold-light);
            line-height: 1;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .countdown-label {
            font-size: 0.6rem;
            color: rgba(212,175,55,0.55);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 3px;
        }
        .countdown-sep {
            font-family: "Cinzel Decorative", serif;
            font-size: 1.4rem;
            color: var(--gold-dim);
            padding: 0 4px;
            animation: blink 1s step-start infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .next-prayer-name {
            font-family: "Cinzel Decorative", serif;
            font-size: 1rem;
            color: var(--gold);
            letter-spacing: 0.1em;
        }
        .next-prayer-time {
            font-size: 0.85rem;
            color: rgba(212,175,55,0.65);
            font-weight: 600;
            letter-spacing: 0.04em;
        }
        .pulse-dot {
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            display: inline-block;
            animation: pulse-ring 1.5s ease-out infinite;
            margin-right: 6px;
        }
        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(212,175,55,0.7); }
            70% { box-shadow: 0 0 0 8px rgba(212,175,55,0); }
            100% { box-shadow: 0 0 0 0 rgba(212,175,55,0); }
        }
        /* ─── Responsive ─── */
        .content-wrapper { position: relative; z-index: 1; }
        .main-container { max-width: 900px; margin: 0 auto; padding: 0 16px 32px; }
    </style>
</head>

<body>
    <!-- Stars background -->
    <div class="stars-bg" id="starsBg"></div>

    <!-- Header -->
    <header style="position:relative; z-index:1; background: linear-gradient(180deg, #020712 0%, var(--deep-navy) 100%); border-bottom: 1px solid rgba(212,175,55,0.2); padding: 24px 16px 20px;">
        <div class="arabesque-top" style="position:absolute; top:0; left:0; right:0;"></div>

        <!-- Lanterns SVG -->
        <div style="position:absolute; top:0; left:0; right:0; display:flex; justify-content:space-between; padding:0 40px; pointer-events:none; overflow:hidden; height:120px;">
            <!-- Left lantern -->
            <svg class="lantern" width="36" height="100" viewBox="0 0 36 100" style="margin-top:-10px; opacity:0.7;">
                <line x1="18" y1="0" x2="18" y2="12" stroke="#D4AF37" stroke-width="1.5"/>
                <polygon points="18,10 28,22 28,72 18,82 8,72 8,22" fill="#8B1A1A" stroke="#D4AF37" stroke-width="1"/>
                <polygon points="18,10 28,22 18,30 8,22" fill="#A52020" stroke="#D4AF37" stroke-width="0.5"/>
                <polygon points="8,72 18,82 28,72 18,68" fill="#6B1010" stroke="#D4AF37" stroke-width="0.5"/>
                <line x1="8" y1="47" x2="28" y2="47" stroke="#D4AF37" stroke-width="0.5" opacity="0.5"/>
                <circle cx="18" cy="47" r="16" fill="rgba(255,180,50,0.08)" class="lantern-glow"/>
                <circle cx="18" cy="47" r="5" fill="rgba(255,200,80,0.4)"/>
                <line x1="13" y1="82" x2="23" y2="82" stroke="#D4AF37" stroke-width="1.5"/>
                <line x1="15" y1="82" x2="15" y2="90" stroke="#D4AF37" stroke-width="1"/>
                <line x1="21" y1="82" x2="21" y2="90" stroke="#D4AF37" stroke-width="1"/>
                <line x1="15" y1="90" x2="21" y2="90" stroke="#D4AF37" stroke-width="1"/>
            </svg>
            <!-- Right lantern -->
            <svg class="lantern" width="36" height="100" viewBox="0 0 36 100" style="margin-top:-10px; opacity:0.7;">
                <line x1="18" y1="0" x2="18" y2="12" stroke="#D4AF37" stroke-width="1.5"/>
                <polygon points="18,10 28,22 28,72 18,82 8,72 8,22" fill="#1A3A6B" stroke="#D4AF37" stroke-width="1"/>
                <polygon points="18,10 28,22 18,30 8,22" fill="#1E4580" stroke="#D4AF37" stroke-width="0.5"/>
                <polygon points="8,72 18,82 28,72 18,68" fill="#142D55" stroke="#D4AF37" stroke-width="0.5"/>
                <line x1="8" y1="47" x2="28" y2="47" stroke="#D4AF37" stroke-width="0.5" opacity="0.5"/>
                <circle cx="18" cy="47" r="16" fill="rgba(80,180,255,0.06)" class="lantern-glow"/>
                <circle cx="18" cy="47" r="5" fill="rgba(100,180,255,0.35)"/>
                <line x1="13" y1="82" x2="23" y2="82" stroke="#D4AF37" stroke-width="1.5"/>
                <line x1="15" y1="82" x2="15" y2="90" stroke="#D4AF37" stroke-width="1"/>
                <line x1="21" y1="82" x2="21" y2="90" stroke="#D4AF37" stroke-width="1"/>
                <line x1="15" y1="90" x2="21" y2="90" stroke="#D4AF37" stroke-width="1"/>
            </svg>
        </div>

        <div style="text-align:center; position:relative;">
            <!-- Crescent + Star -->
            <div class="moon-container" style="display:inline-block; margin-bottom:10px;">
                <div class="moon-glow"></div>
                <svg width="70" height="70" viewBox="0 0 70 70">
                    <!-- Moon glow halo -->
                    <circle cx="35" cy="35" r="30" fill="rgba(212,175,55,0.06)"/>
                    <!-- Crescent -->
                    <circle cx="35" cy="35" r="22" fill="#D4AF37"/>
                    <circle cx="45" cy="29" r="18" fill="#050B1F"/>
                    <!-- Star -->
                    <g transform="translate(50,20)" fill="#D4AF37">
                        <polygon points="0,-7 1.8,-2.4 6.6,-2.2 3,0.9 4.2,5.9 0,3.2 -4.2,5.9 -3,0.9 -6.6,-2.2 -1.8,-2.4" transform="scale(0.55)"/>
                    </g>
                </svg>
            </div>

            <!-- Arabic greeting -->
            <div style="font-family:'Amiri',serif; font-size:1.3rem; color:var(--gold); margin-bottom:4px; direction:rtl;">
                رَمَضَان كَرِيم
            </div>

            <h1 class="header-title">Waktu Solat Malaysia</h1>
            <p class="header-subtitle" style="margin-top:4px;">Waktu Solat Terkini Untuk Seluruh Malaysia</p>

            <!-- Ramadan Day Badge -->
            <div id="ramadanBadge" style="display:none; margin-top:12px;">
                <div style="display:inline-flex; align-items:center; gap:8px; background:linear-gradient(135deg,rgba(212,175,55,0.15),rgba(212,175,55,0.08)); border:1px solid rgba(212,175,55,0.35); border-radius:99px; padding:6px 18px;">
                    <svg width="14" height="14" viewBox="0 0 70 70"><circle cx="35" cy="35" r="22" fill="#D4AF37"/><circle cx="45" cy="29" r="18" fill="#050B1F"/></svg>
                    <span style="font-family:'Cinzel Decorative',serif; font-size:0.78rem; color:var(--gold); letter-spacing:0.08em;" id="ramadanDayText">Ramadan Ke-1</span>
                    <svg width="14" height="14" viewBox="0 0 70 70"><circle cx="35" cy="35" r="22" fill="#D4AF37"/><circle cx="25" cy="29" r="18" fill="#050B1F"/></svg>
                </div>
            </div>

            <!-- Decorative line -->
            <div style="display:flex; align-items:center; justify-content:center; gap:10px; margin-top:14px;">
                <div style="width:60px; height:1px; background:linear-gradient(90deg,transparent,var(--gold-dim));"></div>
                <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--gold)">
                    <polygon points="7,0 8.5,5.5 14,7 8.5,8.5 7,14 5.5,8.5 0,7 5.5,5.5"/>
                </svg>
                <div style="width:60px; height:1px; background:linear-gradient(90deg,var(--gold-dim),transparent);"></div>
            </div>
        </div>
        <div class="arabesque-top" style="position:absolute; bottom:0; left:0; right:0;"></div>
    </header>

    <!-- Main Content -->
    <main class="main-container content-wrapper" style="padding-top:24px;">

        <!-- Zone Selection Card -->
        <div class="ramadan-card fade-up" style="padding:20px; margin-bottom:20px;">
            <div class="corner-deco tl"></div>
            <div class="corner-deco tr"></div>
            <div class="corner-deco bl"></div>
            <div class="corner-deco br"></div>

            <button onclick="detectLocation()" class="btn-gps" style="width:100%; margin-bottom:16px; font-size:0.9rem;">
                <i class="fas fa-location-crosshairs" style="margin-right:6px;"></i> Kesan Lokasi Saya
            </button>

            <div class="gold-divider" style="margin-bottom:16px; width:80%;"></div>

            <div style="display:grid; grid-template-columns: 1fr; gap:12px;">
                <div>
                    <label style="display:block; font-size:0.75rem; font-weight:700; color:var(--gold); letter-spacing:0.06em; margin-bottom:6px; text-transform:uppercase;">
                        <i class="fas fa-map-marker-alt" style="margin-right:5px;"></i>Pilih Zon
                    </label>
                    <div class="select-wrapper">
                        <select id="zoneSelect" class="ramadan-select">
                            <option value="">Memuat zon...</option>
                        </select>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div>
                        <label style="display:block; font-size:0.75rem; font-weight:700; color:var(--gold); letter-spacing:0.06em; margin-bottom:6px; text-transform:uppercase;">
                            <i class="fas fa-calendar-alt" style="margin-right:5px;"></i>Bulan
                        </label>
                        <div class="select-wrapper">
                            <select id="monthSelect" class="ramadan-select">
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
                    <div>
                        <label style="display:block; font-size:0.75rem; font-weight:700; color:var(--gold); letter-spacing:0.06em; margin-bottom:6px; text-transform:uppercase;">
                            <i class="fas fa-calendar" style="margin-right:5px;"></i>Tahun
                        </label>
                        <div class="select-wrapper">
                            <select id="yearSelect" class="ramadan-select"></select>
                        </div>
                    </div>
                </div>
            </div>

            <button id="searchBtn" class="btn-gold" style="width:100%; margin-top:16px; font-size:0.9rem; letter-spacing:0.04em;">
                <i class="fas fa-search" style="margin-right:8px;"></i>Cari Waktu Solat
            </button>
        </div>

        <!-- Loading -->
        <div id="loadingIndicator" class="hidden" style="text-align:center; padding:40px 0;">
            <div class="ramadan-loader"></div>
            <p style="color:var(--gold); font-size:0.85rem; letter-spacing:0.05em; opacity:0.8;">Memuat data...</p>
        </div>

        <!-- Prayer Times Container -->
        <div id="prayerTimesContainer" class="hidden">

            <!-- Today's Prayer Times -->
            <div class="ramadan-card fade-up fade-up-delay-1" style="padding:20px; margin-bottom:20px;">
                <div class="corner-deco tl"></div>
                <div class="corner-deco tr"></div>

                <div class="section-title">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="var(--gold)" style="display:inline; margin-right:6px; vertical-align:middle;">
                        <polygon points="8,0 9.8,5.5 16,5.5 10.9,8.9 12.7,14.4 8,11 3.3,14.4 5.1,8.9 0,5.5 6.2,5.5"/>
                    </svg>
                    Waktu Solat Hari Ini
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="var(--gold)" style="display:inline; margin-left:6px; vertical-align:middle;">
                        <polygon points="8,0 9.8,5.5 16,5.5 10.9,8.9 12.7,14.4 8,11 3.3,14.4 5.1,8.9 0,5.5 6.2,5.5"/>
                    </svg>
                </div>

                <div id="todayPrayerTimes" style="display:grid; grid-template-columns:repeat(7,1fr); gap:8px;">
                    <!-- populated by JS -->
                </div>
            </div>


            <!-- Next Prayer Countdown -->
            <div id="countdownCard" class="countdown-banner fade-up" style="display:none;">
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                    <div>
                        <div style="display:flex; align-items:center; margin-bottom:4px;">
                            <span class="pulse-dot"></span>
                            <span style="font-size:0.7rem; color:rgba(212,175,55,0.6); text-transform:uppercase; letter-spacing:0.1em; font-weight:700;">Waktu Solat Seterusnya</span>
                        </div>
                        <div class="next-prayer-name" id="nextPrayerName">–</div>
                        <div class="next-prayer-time" id="nextPrayerTime">–</div>
                    </div>
                    <div style="display:flex; align-items:center; gap:4px;">
                        <div class="countdown-digit"><span class="countdown-num" id="cdHours">00</span><span class="countdown-label">jam</span></div>
                        <span class="countdown-sep">:</span>
                        <div class="countdown-digit"><span class="countdown-num" id="cdMins">00</span><span class="countdown-label">minit</span></div>
                        <span class="countdown-sep">:</span>
                        <div class="countdown-digit"><span class="countdown-num" id="cdSecs">00</span><span class="countdown-label">saat</span></div>
                    </div>
                </div>
            </div>
            <!-- Monthly Calendar -->
            <div class="ramadan-card fade-up fade-up-delay-2" style="padding:20px;">
                <div class="corner-deco tl"></div>
                <div class="corner-deco tr"></div>

                <div class="section-title">
                    <i class="fas fa-calendar-days" style="margin-right:8px; opacity:0.8;"></i>Kalendar Bulanan
                </div>

                <div style="overflow-x:auto; max-height:420px; overflow-y:auto; border-radius:8px; border:1px solid var(--navy-border);">
                    <table class="ramadan-table">
                        <thead>
                            <tr>
                                <th style="text-align:left;">Tarikh</th>
                                <th>Hijri</th>
                                <th>Imsak</th>
                                <th>Subuh</th>
                                <th>Syuruk</th>
                                <th>Zohor</th>
                                <th>Asar</th>
                                <th>Maghrib</th>
                                <th>Isyak</th>
                            </tr>
                        </thead>
                        <tbody id="prayerTimesTable"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Error -->
        <div id="errorMessage" class="error-box hidden" style="margin-top:16px;">
            <i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i>
            <strong>Ralat!</strong> <span id="errorText"></span>
        </div>
    </main>

    <!-- Footer -->
    <footer style="position:relative; z-index:1; background: linear-gradient(0deg, #020712 0%, var(--deep-navy) 100%); border-top:1px solid rgba(212,175,55,0.15); padding:20px 16px; text-align:center;">
        <div class="arabesque-top" style="margin-bottom:14px;"></div>

        <!-- Visitor Counter -->
        <div style="display:inline-flex; align-items:center; gap:10px; background:linear-gradient(135deg,rgba(212,175,55,0.08),rgba(212,175,55,0.04)); border:1px solid rgba(212,175,55,0.2); border-radius:12px; padding:8px 20px; margin-bottom:12px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(212,175,55,0.7)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span style="font-size:0.72rem; color:rgba(212,175,55,0.6); letter-spacing:0.05em; text-transform:uppercase; font-weight:600;">Pelawat</span>
            <span id="visitorCount" style="font-family:'Cinzel Decorative',serif; font-size:0.9rem; color:var(--gold); letter-spacing:0.08em; min-width:60px; display:inline-block;">—</span>
        </div>

        <div style="font-family:'Amiri',serif; font-size:1rem; color:rgba(212,175,55,0.6); margin-bottom:4px;">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</div>
        <p style="font-size:0.75rem; color:rgba(255,248,231,0.4);">&copy; {{ date('Y') }} Waktu Solat Malaysia &middot; Data daripada API Waktu Solat Malaysia</p>
    </footer>

    <script>
        // ─── Generate stars ───
        (function() {
            const bg = document.getElementById('starsBg');
            const count = 120;
            for (let i = 0; i < count; i++) {
                const s = document.createElement('div');
                s.className = 'star';
                const size = Math.random() * 2.5 + 0.5;
                s.style.cssText = `
                    width:${size}px; height:${size}px;
                    left:${Math.random()*100}%;
                    top:${Math.random()*100}%;
                    --dur:${2.5 + Math.random()*4}s;
                    --delay:-${Math.random()*6}s;
                    --max-op:${0.3 + Math.random()*0.6};
                `;
                bg.appendChild(s);
            }
        })();

        const LAST_ZONE_KEY = 'waktu_solat_last_zone';

        // ─── GPS Detection ───
        function detectLocation() {
            if (!navigator.geolocation) { alert("Browser tidak menyokong GPS"); return; }
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    let lat = position.coords.latitude;
                    let long = position.coords.longitude;
                    fetch(`/waktu-solat/gps?lat=${lat}&long=${long}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.error) { alert(data.error); return; }
                            const zoneSelect = document.getElementById('zoneSelect');
                            zoneSelect.value = data.zone;
                            localStorage.setItem(LAST_ZONE_KEY, data.zone);
                            if (zoneSelect.value !== data.zone) {
                                for (let option of zoneSelect.options) {
                                    if (option.value === data.zone) { option.selected = true; break; }
                                }
                            }
                            searchPrayerTimes();
                        });
                },
                function() { alert("Kebenaran lokasi ditolak"); }
            );
        }

        // ─── Global ───
        let zonesData = [];
        let prayerData = [];

        document.addEventListener('DOMContentLoaded', function() {
            loadZones();
            populateYears();
            setCurrentDate();

            document.getElementById('zoneSelect').addEventListener('change', function() {
                if (this.value) {
                    localStorage.setItem(LAST_ZONE_KEY, this.value);
                    searchPrayerTimes();
                }
            });
            document.getElementById('searchBtn').addEventListener('click', searchPrayerTimes);
        });

        const lastZone = localStorage.getItem(LAST_ZONE_KEY);
        if (lastZone) {
            const zs = document.getElementById('zoneSelect');
            if (zs) {
                zs.value = lastZone;
                if (zs.value === lastZone) searchPrayerTimes();
            }
        }

        // ─── Load Zones ───
        async function loadZones() {
            try {
                const response = await fetch('/api/zones');
                zonesData = await response.json();
                const zoneSelect = document.getElementById('zoneSelect');
                zoneSelect.innerHTML = '<option value="">Pilih Zon...</option>';
                zonesData.forEach(zone => {
                    const option = document.createElement('option');
                    option.value = zone.jakimCode;
                    option.textContent = `${zone.jakimCode} – ${zone.daerah}`;
                    zoneSelect.appendChild(option);
                });
                const lastZone = localStorage.getItem(LAST_ZONE_KEY);
                if (lastZone) {
                    zoneSelect.value = lastZone;
                    if (zoneSelect.value === lastZone) searchPrayerTimes();
                }
            } catch (error) {
                showError('Gagal memuat senarai zon');
            }
        }

        // ─── Populate years ───
        function populateYears() {
            const yearSelect = document.getElementById('yearSelect');
            const currentYear = new Date().getFullYear();
            for (let year = currentYear - 1; year <= currentYear + 1; year++) {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                if (year === currentYear) option.selected = true;
                yearSelect.appendChild(option);
            }
        }

        function setCurrentDate() {
            document.getElementById('monthSelect').value = new Date().getMonth() + 1;
        }

        // ─── Search prayer times ───
        async function searchPrayerTimes() {
            const zone = document.getElementById('zoneSelect').value;
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            if (!zone) { showError('Sila pilih zon'); return; }
            showLoading(); hideError();
            try {
                const response = await fetch(`/api/prayer-times?zone=${zone}&month=${month}&year=${year}`);
                const data = await response.json();
                if (data.error) throw new Error(data.error);
                prayerData = data.prayers || [];
                displayPrayerTimes(data);
                hideLoading();
            } catch (error) {
                hideLoading();
                showError('Gagal memuat data waktu solat: ' + error.message);
            }
        }

        // ─── Display ───
        function displayPrayerTimes(data) {
            document.getElementById('prayerTimesContainer').classList.remove('hidden');
            displayTodayPrayerTimes(data.prayers);
            displayMonthlyCalendar(data.prayers);
            updateRamadanBadge(data.prayers);
        }

        // ─── Ramadan Day Badge ───
        function updateRamadanBadge(prayers) {
            const badge = document.getElementById('ramadanBadge');
            const badgeText = document.getElementById('ramadanDayText');
            const today = new Date().getDate();
            const todayPrayer = prayers.find(p => p.day === today);
            if (!todayPrayer || !todayPrayer.hijri) { badge.style.display = 'none'; return; }

            // Format hijri dari API: "1446-09-22" (YYYY-MM-DD)
            // Bulan Ramadan = bulan ke-9 dalam kalendar Hijri
            const hijri = todayPrayer.hijri;
            const parts = hijri.split('-');
            if (parts.length !== 3) { badge.style.display = 'none'; return; }

            const hijriMonth = parseInt(parts[1]);
            const hijriDay = parseInt(parts[2]);

            if (hijriMonth === 9) {
                badgeText.textContent = 'Ramadan Ke-' + hijriDay;
                badge.style.display = 'block';
                badge.style.animation = 'none';
                badge.offsetHeight;
                badge.style.animation = 'fadeUp 0.6s ease both';
            } else {
                badge.style.display = 'none';
            }
        }

        function displayTodayPrayerTimes(prayers) {
            const today = new Date().getDate();
            const todayPrayer = prayers.find(p => p.day === today);
            if (!todayPrayer) return;

            const container = document.getElementById('todayPrayerTimes');
            const prayerNames = [
                { key: 'imsak',   name: 'Imsak',   icon: 'fa-cloud-moon', colorClass: 'imsak-card',   iconColor: '#4A90D9' },
                { key: 'fajr',    name: 'Subuh',   icon: 'fa-moon',       colorClass: 'subuh-card',   iconColor: '#7B68EE' },
                { key: 'syuruk',  name: 'Syuruk',  icon: 'fa-sun',        colorClass: 'syuruk-card',  iconColor: '#FF8C42' },
                { key: 'dhuhr',   name: 'Zohor',   icon: 'fa-sun',        colorClass: 'zohor-card',   iconColor: '#D4AF37' },
                { key: 'asr',     name: 'Asar',    icon: 'fa-cloud-sun',  colorClass: 'asar-card',    iconColor: '#E8985E' },
                { key: 'maghrib', name: 'Maghrib', icon: 'fa-cloud-moon', colorClass: 'maghrib-card', iconColor: '#FF6B6B' },
                { key: 'isha',    name: 'Isyak',   icon: 'fa-moon',       colorClass: 'isyak-card',   iconColor: '#9B59B6' },
            ];

            container.innerHTML = prayerNames.map(p => `
                <div class="prayer-card ${p.colorClass}">
                    <i class="fas ${p.icon}" style="color:${p.iconColor}; font-size:1.1rem; margin-bottom:6px; display:block;"></i>
                    <div style="font-size:0.65rem; font-weight:700; color:rgba(255,248,231,0.6); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">${p.name}</div>
                    <div style="font-size:1rem; font-weight:800; color:var(--gold-light); font-family:'Nunito',sans-serif;">${formatTime(todayPrayer[p.key])}</div>
                </div>
            `).join('');
            startCountdown(todayPrayer);
        }


        // ─── Next Prayer Countdown ───
        let countdownInterval = null;
        let todayPrayerTimestamps = [];

        const PRAYER_DISPLAY = [
            { key: "imsak",   name: "Imsak",   icon: "fa-cloud-moon" },
            { key: "fajr",    name: "Subuh",   icon: "fa-moon"       },
            { key: "syuruk",  name: "Syuruk",  icon: "fa-sun"        },
            { key: "dhuhr",   name: "Zohor",   icon: "fa-sun"        },
            { key: "asr",     name: "Asar",    icon: "fa-cloud-sun"  },
            { key: "maghrib", name: "Maghrib", icon: "fa-cloud-moon" },
            { key: "isha",    name: "Isyak",   icon: "fa-moon"       },
        ];

        function startCountdown(todayPrayer) {
            // Bina senarai { name, timestamp } untuk semua waktu solat hari ini
            todayPrayerTimestamps = PRAYER_DISPLAY
                .map(p => ({ name: p.name, ts: todayPrayer[p.key] }))
                .filter(p => p.ts);

            // Clear interval lama kalau ada
            if (countdownInterval) clearInterval(countdownInterval);

            function tick() {
                const now = Math.floor(Date.now() / 1000);
                // Cari waktu solat seterusnya
                const next = todayPrayerTimestamps.find(p => p.ts > now);

                const card = document.getElementById("countdownCard");
                const nameEl = document.getElementById("nextPrayerName");
                const timeEl = document.getElementById("nextPrayerTime");
                const hEl = document.getElementById("cdHours");
                const mEl = document.getElementById("cdMins");
                const sEl = document.getElementById("cdSecs");

                if (!next) {
                    // Semua waktu solat dah lepas hari ini
                    nameEl.textContent = "Isyak";
                    timeEl.textContent = "Semua waktu solat telah berlalu";
                    hEl.textContent = "00"; mEl.textContent = "00"; sEl.textContent = "00";
                    card.style.display = "block";
                    clearInterval(countdownInterval);
                    return;
                }

                const diff = next.ts - now;
                const h = Math.floor(diff / 3600);
                const m = Math.floor((diff % 3600) / 60);
                const s = diff % 60;

                nameEl.textContent = next.name;
                timeEl.textContent = "Pada " + formatTime(next.ts);
                hEl.textContent = String(h).padStart(2, "0");
                mEl.textContent = String(m).padStart(2, "0");
                sEl.textContent = String(s).padStart(2, "0");
                card.style.display = "block";
            }

            tick();
            countdownInterval = setInterval(tick, 1000);
        }
        function displayMonthlyCalendar(prayers) {
            const tbody = document.getElementById('prayerTimesTable');
            const today = new Date().getDate();
            tbody.innerHTML = prayers.map(prayer => {
                const isToday = prayer.day === today;
                return `
                    <tr class="${isToday ? 'today-row' : ''}">
                        <td>
                            ${isToday ? '<span class="today-badge">HARI INI</span>' : ''}
                            ${prayer.day} ${getMonthName(document.getElementById('monthSelect').value)}
                        </td>
                        <td>${prayer.hijri}</td>
                        <td>${formatTime(prayer.imsak)}</td>
                        <td>${formatTime(prayer.fajr)}</td>
                        <td>${formatTime(prayer.syuruk)}</td>
                        <td>${formatTime(prayer.dhuhr)}</td>
                        <td>${formatTime(prayer.asr)}</td>
                        <td>${formatTime(prayer.maghrib)}</td>
                        <td>${formatTime(prayer.isha)}</td>
                    </tr>
                `;
            }).join('');
        }

        // ─── Helpers ───
        function formatTime(timestamp) {
            if (!timestamp) return '–';
            return new Date(timestamp * 1000).toLocaleTimeString('ms-MY', { hour: '2-digit', minute: '2-digit' });
        }

        function getMonthName(month) {
            return ['Jan','Feb','Mac','Apr','Mei','Jun','Jul','Ogos','Sep','Okt','Nov','Dis'][parseInt(month)-1];
        }

        function showLoading() {
            document.getElementById('loadingIndicator').classList.remove('hidden');
            document.getElementById('prayerTimesContainer').classList.add('hidden');
        }
        function hideLoading() { document.getElementById('loadingIndicator').classList.add('hidden'); }

        function showError(message) {
            const errorDiv = document.getElementById('errorMessage');
            document.getElementById('errorText').textContent = message;
            errorDiv.classList.remove('hidden');
        }
        function hideError() { document.getElementById('errorMessage').classList.add('hidden'); }

        // ─── Visitor Counter ───
        function formatVisitorCount(n) {
            if (n >= 1000000) return (n / 1000000).toFixed(1).replace(/.0$/, '') + 'M';
            if (n >= 1000) return (n / 1000).toFixed(1).replace(/.0$/, '') + 'K';
            return n.toLocaleString('ms-MY');
        }

        async function trackAndShowVisitor() {
            try {
                const visited = sessionStorage.getItem('ws_visited');
                if (!visited) {
                    const res = await fetch('/api/visitor/track', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', 'Content-Type': 'application/json' }
                    });
                    const data = await res.json();
                    sessionStorage.setItem('ws_visited', '1');
                    animateCount(data.count);
                } else {
                    const res = await fetch('/api/visitor/count');
                    const data = await res.json();
                    animateCount(data.count);
                }
            } catch (e) {
                document.getElementById('visitorCount').textContent = '–';
            }
        }

        function animateCount(target) {
            const el = document.getElementById('visitorCount');
            const start = Date.now();
            const tick = () => {
                const elapsed = Date.now() - start;
                const progress = Math.min(elapsed / 1200, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = formatVisitorCount(Math.round(target * eased));
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }

        document.addEventListener('DOMContentLoaded', trackAndShowVisitor);
    </script>
</body>
</html>