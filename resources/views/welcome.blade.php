<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="WebGIS Persebaran Laundry Padang Bulan Medan – Sistem Informasi Geografis berbasis web untuk menemukan laundry terdekat secara real-time.">
    <title>WebGIS Laundry – Padang Bulan Medan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        /* =============================================
           CSS DESIGN SYSTEM – WebGIS Laundry 2025
        ============================================= */
        :root {
            --primary:        #0d6efd;
            --primary-dark:   #0a58ca;
            --primary-light:  #e8f0fe;
            --accent:         #06b6d4;
            --success:        #10b981;
            --success-light:  #d1fae5;
            --warning:        #f59e0b;
            --warning-light:  #fef3c7;
            --danger:         #ef4444;
            --surface:        #ffffff;
            --surface-2:      #f8fafc;
            --border:         #e2e8f0;
            --text-primary:   #0f172a;
            --text-secondary: #64748b;
            --text-muted:     #94a3b8;
            --shadow-sm:      0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md:      0 4px 12px rgba(0,0,0,.08);
            --shadow-lg:      0 10px 30px rgba(0,0,0,.1);
            --shadow-blue:    0 8px 24px rgba(13,110,253,.2);
            --radius-sm:      8px;
            --radius-md:      12px;
            --radius-lg:      16px;
            --radius-xl:      20px;
            --sidebar-w:      400px;
            --header-h:       62px;
            --transition:     all 0.25s cubic-bezier(0.4,0,0.2,1);
        }

        /* ─── RESET & BASE ─── */
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            height: 100%;
            margin: 0; padding: 0;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface-2);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        /* ─── SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ─── HEADER ─── */
        .app-header {
            height: var(--header-h);
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            border-bottom: 2px solid rgba(13,110,253,.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px 0 0;
            box-shadow: 0 2px 16px rgba(0,0,0,.18);
            position: relative;
            z-index: 100;
        }
        .header-brand {
            display: flex;
            align-items: center;
            gap: 0;
            height: 100%;
        }
        .header-icon-wrap {
            width: var(--sidebar-w);
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 12px;
            background: rgba(13,110,253,.12);
            border-right: 1px solid rgba(13,110,253,.25);
        }
        .header-icon-wrap .logo-circle {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            box-shadow: 0 4px 12px rgba(13,110,253,.4);
            flex-shrink: 0;
        }
        .header-title-text h1 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(90deg, #fff 30%, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            white-space: nowrap;
        }
        .header-title-text p {
            font-size: 10.5px;
            color: #7dd3fc;
            margin: 1px 0 0;
            font-weight: 500;
            white-space: nowrap;
        }
        .header-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .badge-ta {
            background: rgba(13,110,253,.2);
            border: 1px solid rgba(13,110,253,.4);
            color: #93c5fd;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
        }
        .header-clock {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ─── LAYOUT ─── */
        .app-container {
            display: flex;
            height: calc(100vh - var(--header-h));
            width: 100%;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-w);
            min-width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            height: 100%;
            z-index: 50;
            box-shadow: 4px 0 20px rgba(0,0,0,.04);
        }

        /* Sidebar Head – static */
        .sidebar-head {
            padding: 16px 16px 12px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Stats mini strip */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .stat-chip {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 9px 6px 8px;
            text-align: center;
            transition: var(--transition);
            cursor: default;
        }
        .stat-chip:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }
        .stat-chip .chip-icon {
            font-size: 16px;
            display: block;
            margin-bottom: 3px;
        }
        .stat-chip .chip-value {
            font-size: 13px;
            font-weight: 800;
            color: var(--text-primary);
            display: block;
            line-height: 1;
        }
        .stat-chip .chip-label {
            font-size: 9.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-top: 2px;
            display: block;
        }
        .stat-chip.chip-green .chip-icon { color: var(--success); }
        .stat-chip.chip-blue .chip-icon  { color: var(--primary); }
        .stat-chip.chip-amber .chip-icon { color: var(--warning); }

        /* Search box */
        .search-wrap {
            position: relative;
            margin-bottom: 10px;
        }
        .search-wrap .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            pointer-events: none;
            transition: color .2s;
        }
        .search-wrap:focus-within .search-icon { color: var(--primary); }
        .search-input {
            width: 100%;
            padding: 10px 36px 10px 38px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
            color: var(--text-primary);
            background: var(--surface-2);
            outline: none;
            transition: var(--transition);
        }
        .search-input::placeholder { color: var(--text-muted); font-weight: 400; }
        .search-input:focus {
            border-color: var(--primary);
            background: var(--surface);
            box-shadow: 0 0 0 3px rgba(13,110,253,.1);
        }
        .search-clear {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 14px;
            cursor: pointer;
            padding: 2px 4px;
            border-radius: 4px;
            display: none;
            transition: var(--transition);
        }
        .search-clear:hover { color: var(--danger); background: #fee2e2; }
        .search-clear.visible { display: block; }

        /* Filter row */
        .filter-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .filter-group label {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .filter-select {
            width: 100%;
            padding: 7px 10px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-family: inherit;
            font-weight: 500;
            color: var(--text-primary);
            background: var(--surface-2);
            outline: none;
            transition: var(--transition);
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='%2394a3b8' d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 12px;
            padding-right: 28px;
        }
        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13,110,253,.1);
        }

        /* Buttons */
        .btn-nearest {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, var(--primary) 0%, #0a52cc 100%);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: var(--shadow-blue);
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }
        .btn-nearest::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.12), transparent);
            opacity: 0;
            transition: opacity .2s;
        }
        .btn-nearest:hover { transform: translateY(-1px); box-shadow: 0 12px 28px rgba(13,110,253,.35); }
        .btn-nearest:hover::before { opacity: 1; }
        .btn-nearest:active { transform: translateY(0); }

        .btn-reset-sm {
            padding: 6px 12px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
            font-family: inherit;
        }
        .btn-reset-sm:hover { border-color: var(--danger); color: var(--danger); background: #fff5f5; }

        /* ─── SIDEBAR BODY – scrollable ─── */
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 14px;
            background: #f1f5f9;
        }

        /* Recommendation Box */
        .rec-box {
            background: linear-gradient(135deg, #0d6efd 0%, #0369a1 100%);
            border-radius: var(--radius-lg);
            padding: 14px 16px;
            margin-bottom: 14px;
            box-shadow: var(--shadow-blue);
            position: relative;
            overflow: hidden;
            display: none;
        }
        .rec-box.visible { display: block; }
        .rec-box::before {
            content: '';
            position: absolute;
            top: -30px; right: -30px;
            width: 120px; height: 120px;
            background: rgba(255,255,255,.07);
            border-radius: 50%;
        }
        .rec-box::after {
            content: '';
            position: absolute;
            bottom: -20px; left: -20px;
            width: 80px; height: 80px;
            background: rgba(255,255,255,.05);
            border-radius: 50%;
        }
        .rec-header {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #bfdbfe;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .rec-name {
            font-size: 15px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 3px;
            line-height: 1.3;
        }
        .rec-addr {
            font-size: 11.5px;
            color: #bfdbfe;
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 4px;
        }
        .rec-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .rec-pill {
            background: rgba(255,255,255,.15);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .btn-rec-route {
            width: 100%;
            margin-top: 10px;
            padding: 8px;
            background: rgba(255,255,255,.15);
            border: 1.5px solid rgba(255,255,255,.3);
            border-radius: var(--radius-sm);
            color: #fff;
            font-size: 12.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-rec-route:hover { background: rgba(255,255,255,.25); }

        /* Section divider */
        .list-section-title {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .list-section-title::before, .list-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 32px 16px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 36px; margin-bottom: 10px; display: block; color: #cbd5e1; }
        .empty-state p { font-size: 13px; font-weight: 500; margin: 0; }

        /* No results (search) */
        #noSearchResult {
            display: none;
            text-align: center;
            padding: 24px 12px;
            color: var(--text-muted);
            font-size: 12.5px;
            font-weight: 500;
        }
        #noSearchResult i { font-size: 28px; display: block; margin-bottom: 8px; color: #cbd5e1; }

        /* ─── LAUNDRY CARD ─── */
        .laundry-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 14px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }
        .laundry-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 3px; height: 100%;
            background: var(--primary);
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform .25s ease;
            border-radius: 0 2px 2px 0;
        }
        .laundry-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(13,110,253,.12);
        }
        .laundry-card:hover::before { transform: scaleY(1); }
        .laundry-card.active-card {
            border-color: var(--primary);
            background: var(--primary-light);
            box-shadow: 0 6px 20px rgba(13,110,253,.15);
        }
        .laundry-card.active-card::before { transform: scaleY(1); }

        /* Card top row */
        .card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }
        .card-name {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.3;
            flex: 1;
        }
        .card-rating {
            background: var(--warning-light);
            color: #b45309;
            padding: 3px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 3px;
            flex-shrink: 0;
        }

        /* Card info rows */
        .card-info {
            font-size: 12px;
            color: var(--text-secondary);
            display: flex;
            align-items: flex-start;
            gap: 5px;
            margin-bottom: 5px;
            line-height: 1.4;
        }
        .card-info i { color: var(--text-muted); font-size: 12px; margin-top: 1px; flex-shrink: 0; }

        /* Status badge */
        .status-badge {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
        }
        .status-open  { background: var(--success-light); color: #065f46; }
        .status-close { background: #fee2e2; color: #991b1b; }

        /* Card footer */
        .card-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            gap: 8px;
        }
        .card-price {
            font-size: 16px;
            font-weight: 900;
            color: var(--primary);
            line-height: 1;
        }
        .card-price span {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
        }
        .card-distance-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--success);
            background: var(--success-light);
            padding: 3px 9px;
            border-radius: 8px;
            display: none;
            align-items: center;
            gap: 4px;
        }
        .card-distance-pill.visible { display: flex; }

        .btn-route {
            padding: 6px 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        .btn-route:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(13,110,253,.3); }

        /* ─── MAP ─── */
        .map-wrapper {
            flex: 1;
            position: relative;
            padding: 12px;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
        }
        #map {
            flex: 1;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg), 0 0 0 1px rgba(0,0,0,.05);
            min-height: 88vh;
            width: 100%;
            overflow: hidden;
        }
        /* Map overlay – loading indicator */
        .map-status-bar {
            position: absolute;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15,23,42,.85);
            backdrop-filter: blur(10px);
            color: #fff;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 16px rgba(0,0,0,.25);
            z-index: 1000;
            transition: var(--transition);
            pointer-events: none;
        }
        .map-status-bar.hidden { opacity: 0; transform: translateX(-50%) translateY(8px); }
        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--success);
            animation: pulse-dot 1.8s infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(.7); }
        }

        /* ─── LEAFLET CUSTOMIZATIONS ─── */
        .leaflet-popup-content-wrapper {
            border-radius: var(--radius-md) !important;
            box-shadow: var(--shadow-lg) !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .leaflet-popup-tip-container { display: none; }

        /* User location marker */
        .user-dot {
            width: 18px; height: 18px;
            background: var(--danger);
            border: 3px solid #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(239,68,68,.3), 0 2px 8px rgba(0,0,0,.2);
            animation: user-pulse 2s ease-in-out infinite;
        }
        @keyframes user-pulse {
            0%, 100% { box-shadow: 0 0 0 4px rgba(239,68,68,.3), 0 2px 8px rgba(0,0,0,.2); }
            50%       { box-shadow: 0 0 0 10px rgba(239,68,68,.1), 0 2px 8px rgba(0,0,0,.2); }
        }

        /* ─── MOBILE RESPONSIVE ─── */
        @media (max-width: 900px) {
            :root { --sidebar-w: 100%; --header-h: 56px; }
            .app-container { flex-direction: column; overflow: auto; }
            .sidebar { width: 100%; min-width: 100%; height: auto; max-height: 55vh; }
            .sidebar-body { max-height: 40vh; }
            .map-wrapper { min-height: 45vh; padding: 8px; }
            #map { min-height: 40vh; border-radius: var(--radius-lg); }
            .header-icon-wrap { width: auto; border-right: none; }
            .badge-ta, .header-clock { display: none; }
        }
        @media (max-width: 480px) {
            .stats-strip { grid-template-columns: repeat(3, 1fr); }
            .filter-row { grid-template-columns: 1fr; }
        }

        /* ─── UTILITY ─── */
        .fw-900 { font-weight: 900; }
        .text-xs  { font-size: 11px; }
        .text-sm  { font-size: 12.5px; }

        /* ═══════════════════════════════════════════
           TURN-BY-TURN NAVIGATION PANEL
        ═══════════════════════════════════════════ */

        /* Sidebar grows to accommodate nav panel */
        .sidebar {
            position: relative;
        }

        /* Nav panel – slides up from the bottom of the sidebar */
        .nav-panel {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: var(--surface);
            border-top: 2px solid var(--primary);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            box-shadow: 0 -8px 32px rgba(13,110,253,.12);
            z-index: 200;
            display: flex;
            flex-direction: column;
            max-height: 78%;
            transform: translateY(100%);
            transition: transform 0.38s cubic-bezier(0.4,0,0.2,1);
            overflow: hidden;
        }
        .nav-panel.open {
            transform: translateY(0);
        }

        /* Drag handle */
        .nav-panel-handle {
            width: 36px; height: 4px;
            background: #cbd5e1;
            border-radius: 99px;
            margin: 10px auto 0;
            flex-shrink: 0;
            cursor: pointer;
        }

        /* Panel header */
        .nav-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px 8px;
            flex-shrink: 0;
            border-bottom: 1px solid var(--border);
        }
        .nav-panel-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .nav-panel-title i {
            color: var(--primary);
            font-size: 16px;
        }
        .btn-nav-close {
            width: 28px; height: 28px;
            border: none;
            background: var(--surface-2);
            border-radius: 8px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted);
            font-size: 14px;
            transition: var(--transition);
            flex-shrink: 0;
        }
        .btn-nav-close:hover { background: #fee2e2; color: var(--danger); }

        /* Summary strip */
        .nav-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            padding: 10px 14px;
            background: var(--primary-light);
            border-bottom: 1px solid #dbeafe;
            flex-shrink: 0;
        }
        .nav-stat {
            text-align: center;
        }
        .nav-stat-val {
            font-size: 15px;
            font-weight: 900;
            color: var(--primary);
            display: block;
            line-height: 1;
        }
        .nav-stat-lbl {
            font-size: 10px;
            font-weight: 600;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-top: 2px;
            display: block;
        }

        /* Destination name */
        .nav-dest {
            padding: 8px 14px 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .nav-dest i { color: var(--success); font-size: 14px; }
        .nav-dest strong { color: var(--text-primary); }

        /* Steps scrollable list */
        .nav-steps {
            overflow-y: auto;
            flex: 1;
            padding: 10px 10px 16px;
        }

        /* Individual step row */
        .nav-step {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 9px 8px;
            border-radius: var(--radius-md);
            margin-bottom: 4px;
            transition: background .18s;
            position: relative;
        }
        .nav-step:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 22px;
            top: 38px;
            width: 2px;
            height: calc(100% - 24px);
            background: var(--border);
            border-radius: 1px;
        }
        .nav-step:hover { background: var(--surface-2); }

        /* Step icon bubble */
        .step-icon {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }
        /* Colour variants */
        .step-icon.c-start   { background: #dbeafe; color: #1d4ed8; }
        .step-icon.c-end     { background: var(--success-light); color: #065f46; }
        .step-icon.c-left    { background: #fef9c3; color: #854d0e; }
        .step-icon.c-right   { background: #ffedd5; color: #9a3412; }
        .step-icon.c-uturn   { background: #fce7f3; color: #9d174d; }
        .step-icon.c-straight{ background: var(--surface-2); color: var(--text-secondary); }
        .step-icon.c-roundabout { background: #f3e8ff; color: #6b21a8; }

        /* Step text */
        .step-body {
            flex: 1;
            min-width: 0;
        }
        .step-action {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.3;
            margin-bottom: 2px;
        }
        .step-road {
            font-size: 11.5px;
            color: var(--text-secondary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .step-road i { font-size: 11px; color: var(--text-muted); flex-shrink: 0; }

        /* Distance badge on the right */
        .step-dist {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 3px 8px;
            flex-shrink: 0;
            margin-top: 2px;
            align-self: center;
            white-space: nowrap;
        }

        /* Floating toggle button on the map */
        .btn-nav-toggle {
            position: absolute;
            bottom: 22px;
            right: 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: none;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow-blue);
            z-index: 1001;
            transition: var(--transition);
        }
        .btn-nav-toggle:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-nav-toggle.visible { display: flex; }

        /* Mobile adjustments */
        @media (max-width: 900px) {
            .nav-panel { max-height: 65%; }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════ HEADER ═══════════════════════════════════ -->
<header class="app-header">
    <div class="header-brand">
        <div class="header-icon-wrap">
            <div class="logo-circle">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div class="header-title-text">
                <h1>WebGIS Laundry – Padang Bulan</h1>
                <p>Sistem Informasi Geografis Persebaran Laundry</p>
            </div>
        </div>
    </div>
    <div class="header-meta">
        <div class="header-clock">
            <i class="bi bi-clock"></i>
            <span id="liveClock">--:--:--</span>
        </div>
        <div class="badge-ta">
            <i class="bi bi-mortarboard-fill me-1"></i>Tugas Akhir GIS
        </div>
    </div>
</header>

<!-- ═══════════════════════════════════ LAYOUT ═══════════════════════════════════ -->
<div class="app-container">

    <!-- ───────────────── SIDEBAR ───────────────── -->
    <aside class="sidebar">

        <!-- Static controls header -->
        <div class="sidebar-head">
            <div class="sidebar-label">
                <i class="bi bi-search" style="color:var(--primary)"></i>
                Pencarian Laundry
            </div>

            <!-- Mini stats strip -->
            <div class="stats-strip">
                <div class="stat-chip chip-green">
                    <span class="chip-icon"><i class="bi bi-geo-fill"></i></span>
                    <span class="chip-value" id="statNearest">–</span>
                    <span class="chip-label">Terdekat</span>
                </div>
                <div class="stat-chip chip-blue">
                    <span class="chip-icon"><i class="bi bi-tag-fill"></i></span>
                    <span class="chip-value" id="statCheapest">–</span>
                    <span class="chip-label">Termurah</span>
                </div>
                <div class="stat-chip chip-amber">
                    <span class="chip-icon"><i class="bi bi-star-fill"></i></span>
                    <span class="chip-value" id="statFavorite">–</span>
                    <span class="chip-label">Favorit</span>
                </div>
            </div>

            <!-- Search box -->
            <div class="search-wrap">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       id="searchInput"
                       class="search-input"
                       placeholder="Cari nama laundry atau alamat..."
                       oninput="handleSearch(this.value)"
                       autocomplete="off">
                <button class="search-clear" id="searchClear" onclick="clearSearch()" title="Hapus pencarian">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Action button -->
            <button class="btn-nearest" onclick="triggerNearestRoute()">
                <i class="bi bi-lightning-charge-fill"></i>
                Cari Laundry Terdekat
            </button>

            <!-- Filter row -->
            <div class="filter-row mb-2">
                <div class="filter-group">
                    <label for="statusFilter">
                        <i class="bi bi-clock"></i> Jam Buka
                    </label>
                    <select id="statusFilter" class="filter-select" onchange="applyMultiFilter()">
                        <option value="all">Semua Status</option>
                        <option value="buka">Sedang Buka</option>
                        <option value="tutup">Sudah Tutup</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="ratingFilter">
                        <i class="bi bi-star"></i> Rating
                    </label>
                    <select id="ratingFilter" class="filter-select" onchange="applyMultiFilter()">
                        <option value="all">Semua Rating</option>
                        <option value="high">Tinggi (4.7+)</option>
                        <option value="good">Bagus (4.5+)</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button class="btn-reset-sm" onclick="resetMultiFilter()">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                </button>
            </div>
        </div>

        <!-- ── Scrollable list body ── -->
        <div class="sidebar-body" id="sidebarBody">

            <!-- Recommendation box (shown after OSRM fetch) -->
            <div class="rec-box" id="recommendationBox">
                <div class="rec-header">
                    <i class="bi bi-award-fill"></i> Rekomendasi Laundry Terdekat
                </div>
                <div id="recommendationContent"></div>
            </div>

            <div class="list-section-title">
                <span id="listCountLabel">Semua Laundry</span>
            </div>

            <!-- No search result -->
            <div id="noSearchResult">
                <i class="bi bi-search"></i>
                <p>Tidak ditemukan hasil pencarian</p>
            </div>

            <!-- Laundry card list -->
            <div id="laundryList">
                @forelse($laundries as $laundry)
                    @php
                        $nowTime   = now()->format('H:i');
                        $jamBuka   = substr($laundry->jam_buka,  0, 5);
                        $jamTutup  = substr($laundry->jam_tutup, 0, 5);
                        $isOpen    = ($nowTime >= $jamBuka && $nowTime <= $jamTutup);
                    @endphp
                    <div class="laundry-card"
                         data-id="{{ $laundry->id }}"
                         data-nama="{{ strtolower($laundry->nama_laundry) }}"
                         data-alamat="{{ strtolower($laundry->alamat) }}"
                         data-jam-buka="{{ $laundry->jam_buka }}"
                         data-jam-tutup="{{ $laundry->jam_tutup }}"
                         data-rating="{{ $laundry->rating ?? 4.5 }}"
                         data-harga="{{ $laundry->harga_per_kg ?? 0 }}"
                         id="card-{{ $laundry->id }}"
                         onclick="focusMarker({{ $laundry->latitude }}, {{ $laundry->longitude }}, {{ $laundry->id }})">

                        <!-- Top row: name + rating -->
                        <div class="card-top">
                            <div class="card-name">{{ $laundry->nama_laundry }}</div>
                            <div class="card-rating">
                                <i class="bi bi-star-fill" style="font-size:9px"></i>
                                {{ number_format($laundry->rating ?? 4.5, 1) }}
                            </div>
                        </div>

                        <!-- Status badge -->
                        @if($isOpen)
                            <div class="status-badge status-open">
                                <i class="bi bi-circle-fill" style="font-size:7px"></i>
                                Buka Sekarang
                            </div>
                        @else
                            <div class="status-badge status-close">
                                <i class="bi bi-circle-fill" style="font-size:7px"></i>
                                Sedang Tutup
                            </div>
                        @endif

                        <!-- Info rows -->
                        <div class="card-info">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>{{ $laundry->alamat }}</span>
                        </div>
                        <div class="card-info">
                            <i class="bi bi-clock"></i>
                            <span>{{ $laundry->jam_buka }} – {{ $laundry->jam_tutup }}</span>
                        </div>

                        <!-- Footer: price + distance + route button -->
                        <div class="card-footer-row">
                            <div>
                                <div class="card-price">
                                    Rp {{ number_format($laundry->harga_per_kg, 0, ',', '.') }}<span>/kg</span>
                                </div>
                                <div class="card-distance-pill" id="distance-{{ $laundry->id }}"></div>
                            </div>
                            <button class="btn-route"
                                    onclick="event.stopPropagation(); focusMarker({{ $laundry->latitude }}, {{ $laundry->longitude }}, {{ $laundry->id }})">
                                <i class="bi bi-map-fill"></i>
                                Lihat Rute
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-exclamation-circle"></i>
                        <p>Tidak ada data laundry ditemukan.</p>
                    </div>
                @endforelse
            </div>

        </div><!-- /sidebar-body -->

        <!-- ═══ TURN-BY-TURN NAVIGATION PANEL ═══ -->
        <div class="nav-panel" id="navPanel">
            <!-- Drag handle -->
            <div class="nav-panel-handle" onclick="toggleNavPanel()"></div>

            <!-- Header -->
            <div class="nav-panel-header">
                <div class="nav-panel-title">
                    <i class="bi bi-sign-turn-right-fill"></i>
                    Panduan Perjalanan
                </div>
                <button class="btn-nav-close" onclick="closeNavPanel()" title="Tutup navigasi">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Summary strip: distance / time / turns -->
            <div class="nav-summary">
                <div class="nav-stat">
                    <span class="nav-stat-val" id="navTotalDist">–</span>
                    <span class="nav-stat-lbl">Total Jarak</span>
                </div>
                <div class="nav-stat">
                    <span class="nav-stat-val" id="navTotalTime">–</span>
                    <span class="nav-stat-lbl">Est. Waktu</span>
                </div>
                <div class="nav-stat">
                    <span class="nav-stat-val" id="navTurnCount">–</span>
                    <span class="nav-stat-lbl">Tikungan</span>
                </div>
            </div>

            <!-- Destination name -->
            <div class="nav-dest" id="navDest">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Menuju: <strong id="navDestName">–</strong></span>
            </div>

            <!-- Steps list -->
            <div class="nav-steps" id="navSteps">
                <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px">
                    <i class="bi bi-compass" style="font-size:28px;display:block;margin-bottom:8px"></i>
                    Pilih laundry dan klik "Lihat Rute" untuk memulai navigasi
                </div>
            </div>
        </div><!-- /nav-panel -->

    </aside>

    <!-- ───────────────── MAP AREA ───────────────── -->
    <main class="map-wrapper">
        <div id="map"></div>
        <div class="map-status-bar" id="mapStatusBar">
            <div class="status-dot"></div>
            <span id="mapStatusText">Mendeteksi lokasi Anda…</span>
        </div>
        <!-- Floating toggle button (visible after route drawn) -->
        <button class="btn-nav-toggle" id="btnNavToggle" onclick="toggleNavPanel()">
            <i class="bi bi-sign-turn-right-fill"></i>
            Panduan Navigasi
        </button>
    </main>

</div><!-- /app-container -->

<!-- ═══════════════════════════════════ SCRIPTS ═══════════════════════════════════ -->
<script>
// ─── DATA DARI LARAVEL ───────────────────────────────────────────────────────────
const laundries = [
    @foreach($laundries as $laundry)
    {
        id:        {{ $laundry->id }},
        nama:      @json($laundry->nama_laundry),
        alamat:    @json($laundry->alamat),
        jenis:     @json($laundry->jenis_laundry),
        jam_buka:  @json($laundry->jam_buka),
        jam_tutup: @json($laundry->jam_tutup),
        harga:     {{ $laundry->harga_per_kg ?? 0 }},
        rating:    {{ $laundry->rating ?? 4.5 }},
        lat:       {{ $laundry->latitude }},
        lng:       {{ $laundry->longitude }}
    },
    @endforeach
];

// ─── GLOBALS ─────────────────────────────────────────────────────────────────────
let globalNearestLaundry = null;
let markers   = [];
let bounds    = [];
let routeLine = null;
let activeCardId = null;

// ─── MAP INIT ────────────────────────────────────────────────────────────────────
const centerLat = 3.5620;
const centerLng = 98.6520;

const map = L.map('map', {
    zoomControl: false
}).setView([centerLat, centerLng], 15);

// Zoom control – bottom right
L.control.zoom({ position: 'bottomright' }).addTo(map);

// Tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    maxZoom: 19
}).addTo(map);

// ─── RENDER LAUNDRY MARKERS ──────────────────────────────────────────────────────
laundries.forEach(function(laundry) {
    const marker = L.marker([laundry.lat, laundry.lng]).addTo(map);
    marker.bindPopup(`
        <div style="font-family:'Plus Jakarta Sans',sans-serif;width:230px;padding:4px 2px">
            <div style="font-size:15px;font-weight:800;color:#0f172a;margin-bottom:4px">${laundry.nama}</div>
            <div style="font-size:12px;color:#64748b;margin-bottom:8px;display:flex;gap:4px;align-items:flex-start">
                <i class="bi bi-geo-alt-fill" style="color:#94a3b8;flex-shrink:0;margin-top:1px"></i>
                <span>${laundry.alamat}</span>
            </div>
            <div style="background:#f8fafc;border-radius:8px;padding:8px;font-size:12px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                    <span style="color:#64748b">⏱ Jam Kerja</span>
                    <strong>${laundry.jam_buka} – ${laundry.jam_tutup}</strong>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:#64748b">⭐ Rating</span>
                    <strong style="color:#d97706">${laundry.rating.toFixed(1)}</strong>
                </div>
            </div>
            <div style="font-size:18px;font-weight:900;color:#0d6efd">
                Rp ${laundry.harga.toLocaleString('id-ID')}<span style="font-size:12px;font-weight:500;color:#94a3b8">/kg</span>
            </div>
        </div>
    `);
    markers.push(marker);
    bounds.push([laundry.lat, laundry.lng]);
});

if (bounds.length > 0) {
    map.fitBounds(bounds, { padding: [50, 50] });
}

// ─── POPULATE STATIC STATS ───────────────────────────────────────────────────────
(function initStats() {
    if (!laundries.length) return;
    // Cheapest
    const cheapest = [...laundries].sort((a, b) => a.harga - b.harga)[0];
    document.getElementById('statCheapest').textContent =
        'Rp' + (cheapest.harga / 1000).toFixed(0) + 'K';
    // Favorite (highest rating)
    const fav = [...laundries].sort((a, b) => b.rating - a.rating)[0];
    document.getElementById('statFavorite').textContent = '★' + fav.rating.toFixed(1);
    // Nearest: updated after OSRM
    document.getElementById('statNearest').textContent = laundries.length + ' ada';
})();

// ─── LIST SECTION COUNT ──────────────────────────────────────────────────────────
function updateListCount() {
    let visible = 0;
    document.querySelectorAll('.laundry-card').forEach(c => {
        if (c.style.display !== 'none') visible++;
    });
    document.getElementById('listCountLabel').textContent =
        visible === laundries.length
            ? 'Semua Laundry (' + visible + ')'
            : 'Ditampilkan ' + visible + ' Laundry';
}
updateListCount();

// ─── LIVE CLOCK ──────────────────────────────────────────────────────────────────
function updateClock() {
    const now = new Date();
    document.getElementById('liveClock').textContent =
        now.toLocaleTimeString('id-ID', { hour12: false });
}
setInterval(updateClock, 1000);
updateClock();

// ─── MAP STATUS BAR ──────────────────────────────────────────────────────────────
function setMapStatus(text, hide = false) {
    const bar = document.getElementById('mapStatusBar');
    document.getElementById('mapStatusText').textContent = text;
    if (hide) {
        setTimeout(() => bar.classList.add('hidden'), 2500);
    } else {
        bar.classList.remove('hidden');
    }
}

// ─── REALTIME SEARCH ─────────────────────────────────────────────────────────────
function handleSearch(val) {
    const q = val.trim().toLowerCase();
    const clearBtn = document.getElementById('searchClear');
    clearBtn.classList.toggle('visible', q.length > 0);

    let found = 0;
    document.querySelectorAll('.laundry-card').forEach(card => {
        const nama   = card.getAttribute('data-nama') || '';
        const alamat = card.getAttribute('data-alamat') || '';
        const match  = nama.includes(q) || alamat.includes(q);
        card.style.display = match ? '' : 'none';
        if (match) found++;
    });

    document.getElementById('noSearchResult').style.display =
        (q.length > 0 && found === 0) ? 'block' : 'none';

    updateListCount();
}

function clearSearch() {
    const input = document.getElementById('searchInput');
    input.value = '';
    handleSearch('');
    input.focus();
}

// ─── PROXIMITY ENGINE ────────────────────────────────────────────────────────────
function initProximityEngine() {
    setMapStatus('Mendeteksi lokasi Anda…');
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            let uLat = position.coords.latitude;
            let uLng = position.coords.longitude;

            const dist = calculateHaversine(uLat, uLng, centerLat, centerLng);
            if (dist > 15) {
                uLat = 3.5645;
                uLng = 98.6548;
            }

            window.userLat = uLat;
            window.userLng = uLng;

            // User marker – pulsing red dot
            const userIcon = L.divIcon({
                className: '',
                html: '<div class="user-dot"></div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });
            const userMarker = L.marker([uLat, uLng], { icon: userIcon }).addTo(map);
            userMarker.bindPopup('<b style="font-family:\'Plus Jakarta Sans\'">📍 Posisi Anda</b>').openPopup();

            setMapStatus('Menghitung rute ke seluruh laundry…');
            fetchRouteMatrix(uLat, uLng);

        }, function() {
            useFallback();
        });
    } else {
        useFallback();
    }
}

function useFallback() {
    window.userLat = 3.5645;
    window.userLng = 98.6548;
    setMapStatus('GPS tidak tersedia – menggunakan titik simulasi USU', true);
    fetchRouteMatrix(window.userLat, window.userLng);
}

// ─── OSRM ROUTE MATRIX ───────────────────────────────────────────────────────────
function fetchRouteMatrix(startLat, startLng) {
    const promises = laundries.map(laundry => {
        const url = `https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${laundry.lng},${laundry.lat}?overview=false`;
        return fetch(url)
            .then(r => r.json())
            .then(data => {
                if (data.routes && data.routes.length > 0) {
                    laundry.realDistance = data.routes[0].distance / 1000;
                    laundry.realDuration = Math.ceil(data.routes[0].duration / 60);
                } else {
                    laundry.realDistance = Infinity;
                    laundry.realDuration = Infinity;
                }
            })
            .catch(() => {
                laundry.realDistance = Infinity;
                laundry.realDuration = Infinity;
            });
    });

    Promise.all(promises).then(() => {
        laundries.sort((a, b) => a.realDistance - b.realDistance);

        // Update distance pills on cards
        laundries.forEach(laundry => {
            const pill = document.getElementById('distance-' + laundry.id);
            if (pill && laundry.realDistance !== Infinity) {
                pill.classList.add('visible');
                pill.innerHTML =
                    `<i class="bi bi-car-front-fill"></i> ${laundry.realDistance.toFixed(2)} km · ${laundry.realDuration} mnt`;
            }
        });

        // Re-sort DOM cards by distance
        reorderCards();

        // Nearest stat
        const nearest = laundries[0];
        if (nearest && nearest.realDistance !== Infinity) {
            globalNearestLaundry = nearest;
            document.getElementById('statNearest').textContent =
                nearest.realDistance.toFixed(1) + ' km';

            // Recommendation box
            const box = document.getElementById('recommendationBox');
            box.classList.add('visible');
            document.getElementById('recommendationContent').innerHTML = `
                <div class="rec-name">${nearest.nama}</div>
                <div class="rec-addr"><i class="bi bi-geo-alt"></i> ${nearest.alamat}</div>
                <div class="rec-pills">
                    <div class="rec-pill"><i class="bi bi-signpost-split-fill"></i> ${nearest.realDistance.toFixed(2)} km</div>
                    <div class="rec-pill"><i class="bi bi-clock-history"></i> ${nearest.realDuration} mnt</div>
                    <div class="rec-pill"><i class="bi bi-tag-fill"></i> Rp ${nearest.harga.toLocaleString('id-ID')}/kg</div>
                    <div class="rec-pill"><i class="bi bi-star-fill" style="color:#fbbf24"></i> ${nearest.rating.toFixed(1)}</div>
                </div>
                <button class="btn-rec-route" onclick="triggerNearestRoute()">
                    <i class="bi bi-map-fill"></i> Tampilkan Rute Terdekat
                </button>
            `;
        }

        setMapStatus('Rute berhasil dimuat', true);
        updateListCount();
    });
}

// Re-order card DOM elements to match sorted laundries array
function reorderCards() {
    const list = document.getElementById('laundryList');
    laundries.forEach(laundry => {
        const card = document.getElementById('card-' + laundry.id);
        if (card) list.appendChild(card);
    });
}

// ─── TRIGGER NEAREST ─────────────────────────────────────────────────────────────
function triggerNearestRoute() {
    if (globalNearestLaundry) {
        focusMarker(globalNearestLaundry.lat, globalNearestLaundry.lng, globalNearestLaundry.id);
        // Scroll sidebar to nearest card
        const card = document.getElementById('card-' + globalNearestLaundry.id);
        if (card) card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        setMapStatus('Lokasi belum siap. Mohon tunggu sebentar…');
    }
}

// ─── FOCUS MARKER + DRAW ROUTE ───────────────────────────────────────────────────
function focusMarker(lat, lng, id) {
    map.setView([lat, lng], 17, { animate: true });

    markers.forEach(function(marker) {
        const pos = marker.getLatLng();
        if (Math.abs(pos.lat - lat) < 0.00001 && Math.abs(pos.lng - lng) < 0.00001) {
            marker.openPopup();
            if (window.userLat && window.userLng) {
                drawRoutePath(window.userLat, window.userLng, lat, lng);
            }
        }
    });

    // Highlight active card
    document.querySelectorAll('.laundry-card').forEach(c => c.classList.remove('active-card'));
    const activeCard = document.getElementById('card-' + id);
    if (activeCard) activeCard.classList.add('active-card');
    activeCardId = id;
}

// ─── DRAW ROUTE LINE + TURN-BY-TURN ────────────────────────────────────────────
function drawRoutePath(startLat, startLng, endLat, endLng) {
    if (routeLine) { map.removeLayer(routeLine); }

    // steps=true → OSRM returns per-step maneuver data
    const url = `https://router.project-osrm.org/route/v1/driving/` +
        `${startLng},${startLat};${endLng},${endLat}` +
        `?overview=full&geometries=geojson&steps=true`;

    setMapStatus('Menggambar rute…');

    fetch(url)
        .then(r => r.json())
        .then(data => {
            if (!data.routes || data.routes.length === 0) return;

            const route = data.routes[0];

            // Draw polyline on map
            routeLine = L.geoJSON(route.geometry, {
                style: { color: '#ef4444', weight: 5, opacity: .9 }
            }).addTo(map);
            map.fitBounds(routeLine.getBounds(), { padding: [60, 60] });
            setMapStatus('Rute ditampilkan', true);

            // Collect all steps from all legs
            const allSteps = [];
            (route.legs || []).forEach(leg => {
                (leg.steps || []).forEach(step => allSteps.push(step));
            });

            // Render the navigation panel
            renderNavPanel(route, allSteps);
        })
        .catch(() => setMapStatus('Gagal memuat rute', true));
}

// ─── NAV PANEL: RENDER ──────────────────────────────────────────────────────────
function renderNavPanel(route, steps) {
    // ── Summary stats ──
    const totalKm   = (route.distance / 1000).toFixed(2);
    const totalMins = Math.ceil(route.duration / 60);
    const hours     = Math.floor(totalMins / 60);
    const mins      = totalMins % 60;
    const timeStr   = hours > 0 ? `${hours}j ${mins}m` : `${mins} mnt`;

    // Count turns (exclude depart/arrive/continue)
    const turnCount = steps.filter(s => {
        const t = (s.maneuver && s.maneuver.type) || '';
        return ['turn', 'new name', 'roundabout', 'rotary', 'fork', 'merge'].includes(t);
    }).length;

    document.getElementById('navTotalDist').textContent  = totalKm + ' km';
    document.getElementById('navTotalTime').textContent  = timeStr;
    document.getElementById('navTurnCount').textContent  = turnCount;

    // Destination name from active card
    const activeName = globalNearestLaundry
        ? (activeCardId && laundries.find(l => l.id === activeCardId)
            ? laundries.find(l => l.id === activeCardId).nama
            : globalNearestLaundry.nama)
        : '–';
    document.getElementById('navDestName').textContent = activeName;

    // ── Build steps HTML ──
    const container = document.getElementById('navSteps');
    container.innerHTML = '';

    steps.forEach((step, idx) => {
        const maneuver  = step.maneuver || {};
        const type      = maneuver.type      || 'straight';
        const modifier  = maneuver.modifier  || '';
        const name      = step.name          || '';
        const distM     = step.distance      || 0;

        const isFirst   = idx === 0;
        const isLast    = idx === steps.length - 1;

        const { icon, colorClass, label } = resolveManeuver(type, modifier, isFirst, isLast);
        const distLabel = formatDist(distM);
        const roadLabel = name ? name : '';

        const el = document.createElement('div');
        el.className = 'nav-step';
        el.innerHTML = `
            <div class="step-icon ${colorClass}">${icon}</div>
            <div class="step-body">
                <div class="step-action">${label}</div>
                ${roadLabel ? `<div class="step-road"><i class="bi bi-sign-merge-right"></i>${roadLabel}</div>` : ''}
            </div>
            ${distM > 0 ? `<div class="step-dist">${distLabel}</div>` : ''}
        `;
        container.appendChild(el);
    });

    // Show panel + toggle button
    openNavPanel();
}

// ─── NAV PANEL: OPEN / CLOSE / TOGGLE ──────────────────────────────────────────
function openNavPanel() {
    document.getElementById('navPanel').classList.add('open');
    document.getElementById('btnNavToggle').classList.add('visible');
    document.getElementById('btnNavToggle').innerHTML =
        '<i class="bi bi-x-circle-fill"></i> Tutup Navigasi';
}
function closeNavPanel() {
    document.getElementById('navPanel').classList.remove('open');
    document.getElementById('btnNavToggle').innerHTML =
        '<i class="bi bi-sign-turn-right-fill"></i> Panduan Navigasi';
}
function toggleNavPanel() {
    const panel = document.getElementById('navPanel');
    if (panel.classList.contains('open')) {
        closeNavPanel();
    } else {
        openNavPanel();
    }
}

// ─── RESOLVE MANEUVER → icon / colour / label ────────────────────────────────
function resolveManeuver(type, modifier, isFirst, isLast) {
    // Departure
    if (isFirst || type === 'depart') {
        return { icon: '📍', colorClass: 'c-start', label: 'Mulai perjalanan' };
    }
    // Arrival
    if (isLast || type === 'arrive') {
        return { icon: '🎯', colorClass: 'c-end', label: 'Tiba di tujuan' };
    }

    // Roundabout / rotary
    if (type === 'roundabout' || type === 'rotary') {
        return { icon: '🔄', colorClass: 'c-roundabout', label: 'Masuk bundaran' };
    }

    // U-turn
    if (modifier === 'uturn' || type === 'continue' && modifier === 'uturn') {
        return { icon: '↩', colorClass: 'c-uturn', label: 'Putar balik' };
    }

    // Turn variants
    if (modifier === 'sharp left')  return { icon: '↰', colorClass: 'c-left',  label: 'Belok tajam ke kiri' };
    if (modifier === 'left')        return { icon: '↰', colorClass: 'c-left',  label: 'Belok kiri' };
    if (modifier === 'slight left') return { icon: '↖', colorClass: 'c-left',  label: 'Sedikit ke kiri' };
    if (modifier === 'sharp right') return { icon: '↱', colorClass: 'c-right', label: 'Belok tajam ke kanan' };
    if (modifier === 'right')       return { icon: '↱', colorClass: 'c-right', label: 'Belok kanan' };
    if (modifier === 'slight right')return { icon: '↗', colorClass: 'c-right', label: 'Sedikit ke kanan' };

    // Fork
    if (type === 'fork') {
        if (modifier.includes('left'))  return { icon: '↰', colorClass: 'c-left',  label: 'Ambil jalur kiri' };
        if (modifier.includes('right')) return { icon: '↱', colorClass: 'c-right', label: 'Ambil jalur kanan' };
    }

    // Merge / on-ramp
    if (type === 'merge' || type === 'on ramp' || type === 'off ramp') {
        return { icon: '⬆', colorClass: 'c-straight', label: 'Ikuti jalan' };
    }

    // Default – straight / continue / new name
    return { icon: '⬆', colorClass: 'c-straight', label: 'Lurus' };
}

// ─── FORMAT DISTANCE ────────────────────────────────────────────────────────────
function formatDist(meters) {
    if (meters < 1000) return Math.round(meters) + ' m';
    return (meters / 1000).toFixed(1) + ' km';
}

// ─── MULTI FILTER ────────────────────────────────────────────────────────────────
function applyMultiFilter() {
    const selectedStatus = document.getElementById('statusFilter').value;
    const selectedRating = document.getElementById('ratingFilter').value;

    const now = new Date();
    const currentHour = now.getHours() + (now.getMinutes() / 60);

    document.querySelectorAll('.laundry-card').forEach(card => {
        const jamBukaStr  = card.getAttribute('data-jam-buka')  || '07:00';
        const jamTutupStr = card.getAttribute('data-jam-tutup') || '21:00';

        const [bH, bM] = jamBukaStr.split(':').map(Number);
        const [tH, tM] = jamTutupStr.split(':').map(Number);
        const isOpen   = currentHour >= (bH + bM / 60) && currentHour <= (tH + tM / 60);

        const rating = parseFloat(card.getAttribute('data-rating')) || 4.5;

        let ok = true;
        if (selectedStatus === 'buka'  && !isOpen)    ok = false;
        if (selectedStatus === 'tutup' &&  isOpen)    ok = false;
        if (selectedRating === 'high'  && rating < 4.7) ok = false;
        if (selectedRating === 'good'  && rating < 4.5) ok = false;

        card.style.display = ok ? '' : 'none';
    });

    updateListCount();
}

function resetMultiFilter() {
    document.getElementById('statusFilter').value = 'all';
    document.getElementById('ratingFilter').value = 'all';
    document.querySelectorAll('.laundry-card').forEach(c => c.style.display = '');
    updateListCount();
}

// ─── HAVERSINE FORMULA ───────────────────────────────────────────────────────────
function calculateHaversine(lat1, lon1, lat2, lon2) {
    const R    = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a    = Math.sin(dLat / 2) ** 2
               + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// ─── BOOT ────────────────────────────────────────────────────────────────────────
window.onload = initProximityEngine;
</script>

</body>
</html>