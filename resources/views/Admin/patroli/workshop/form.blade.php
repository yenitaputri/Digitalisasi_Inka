<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Patroli 5R | Digitalisasi HSE INKA</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy: #174f78;
            --red: #c51f16;
            --red-dark: #a9160e;
            --bg: #fafbfc;
            --line: #e6e8ed;
            --text: #263445;
            --muted: #8993a1;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #edf0f7;
            color: var(--text);
            font-size: 13px;
        }

        button, input, select, textarea { font: inherit; }

        .dashboard { display: flex; min-height: 100vh; padding: 10px; }

        /* SIDEBAR PORTAL DIGITALISASI HSE */
        .sidebar {
            width: 205px;
            flex: 0 0 205px;
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .logo {
            height: 75px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border-bottom: 1px solid var(--line);
            padding: 8px 12px;
        }

        .logo-image {
            display: block;
            width: 88px;
            max-width: 100%;
            height: 36px;
            object-fit: contain;
        }

        .logo-caption { font-size: 9px; color: #7d8794; text-align: center; }

        .sidebar-menu { padding: 15px 9px; flex: 1; }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            margin-bottom: 5px;
            text-decoration: none;
            color: #566273;
            font-size: 12px;
            border-radius: 7px;
            transition: .2s;
        }

        .menu-link:hover { background: #f2f5f9; color: var(--navy); }
        .menu-link.active { background: var(--red); color: #fff; font-weight: bold; }
        .menu-icon {
            width: 19px; height: 19px; flex: 0 0 19px;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .menu-icon svg {
            width: 18px; height: 18px; display: block; fill: none;
            stroke: currentColor; stroke-width: 1.8;
            stroke-linecap: round; stroke-linejoin: round;
        }

        .patroli-menu { margin-bottom: 5px; }
        .patroli-toggle {
            width: 100%; border: 0; background: transparent;
            text-align: left; cursor: pointer; font-family: inherit;
        }
        .patroli-toggle .menu-chevron {
            width: 13px; height: 13px; margin-left: auto;
            flex: 0 0 13px; transition: transform .2s ease;
        }
        .patroli-menu.open .menu-chevron { transform: rotate(180deg); }
        .patroli-submenu { display: none; padding: 3px 0 5px 29px; }
        .patroli-menu.open .patroli-submenu { display: block; }
        .patroli-submenu-link {
            display: block; padding: 8px 10px; margin: 2px 0;
            border-radius: 6px; color: #657182; text-decoration: none;
            font-size: 11px; line-height: 1.35;
        }
        .patroli-submenu-link:hover { color: var(--navy); background: #f2f5f9; }
        .patroli-submenu-link.active {
            color: #657182; background: transparent; font-weight: 600;
            border-radius: 0; border-bottom: 1px solid #d9dce1; padding-bottom: 6px;
        }
        .patroli-toggle.active, .patroli-toggle.active:hover {
            background: var(--red); color: #fff; font-weight: bold;
        }

        .sidebar-bottom { padding: 15px 10px; border-top: 1px solid var(--line); }
        .logout {
            display: flex; align-items: center; gap: 10px; padding: 10px 12px;
            color: #586575; text-decoration: none; font-size: 12px;
            border: 0; background: transparent; width: 100%; cursor: pointer;
        }
        .logout:hover { color: var(--red); }

        /* MAIN PORTAL */
        .main-content {
            flex: 1; min-width: 0; background: #fff;
            border: 1px solid #dfe4eb; display: flex; flex-direction: column;
        }
        .topbar {
            height: 57px; padding: 0 25px; display: flex;
            justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--line); background: #fff;
        }
        .topbar-left { display: flex; align-items: center; gap: 13px; }
        .hamburger {
            color: #657182; display: inline-flex; align-items: center;
            justify-content: center; width: 34px; height: 34px;
            border: 0; border-radius: 7px; background: transparent; cursor: pointer;
        }
        .hamburger:hover { background: #f1f5f9; color: var(--navy); }
        .hamburger svg {
            width: 20px; height: 20px; fill: none;
            stroke: currentColor; stroke-width: 1.8; stroke-linecap: round;
        }
        .topbar-title { font-weight: bold; font-size: 13px; color: #303b49; }
        .topbar-right {
            display: flex; align-items: center; gap: 12px;
            color: #6e7886; font-size: 11px;
        }
        .admin-profile {
            display: flex; align-items: center; gap: 8px;
            padding-left: 12px; border-left: 1px solid var(--line);
        }
        .profile-avatar {
            width: 29px; height: 29px; border-radius: 50%;
            background: #e9eff5; color: var(--navy);
            display: flex; justify-content: center; align-items: center; font-weight: bold;
        }

        .page-content { padding: 23px 25px; flex: 1; background: var(--bg); min-width: 0; }
        .page-heading {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; min-height: 74px; margin-bottom: 16px; padding: 13px 15px;
            background: #fff; border: 1px solid var(--line); border-radius: 9px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
        }
        .page-heading h1 { font-size: 20px; color: var(--red); font-weight: 700; line-height: 1.4; }
        .page-subtitle { font-size: 10px; color: var(--muted); margin-top: 5px; }

        .close-button {
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e3e6eb;
            border-radius: 6px;
            background: #fff;
            color: #7b8491;
            text-decoration: none;
            font-size: 20px;
            line-height: 1;
            transition: .2s ease;
        }
        .close-button:hover {
            border-color: var(--red);
            background: #fff5f4;
            color: var(--red);
        }

        /* CARD FORM MENGIKUTI POLA FORM PERMIT */
        .form-card {
            background: #fff;
            border: 1px solid #efd2cf;
            border-radius: 10px;
            margin-bottom: 16px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
            overflow: hidden;
        }
        .form-card-header {
            padding: 15px 17px;
            border-bottom: 1px solid #efd2cf;
            background: #fff8f7;
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }
        .section-number {
            width: 27px; height: 27px; flex: 0 0 27px;
            border-radius: 7px; background: #fff0ef; color: var(--red);
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 11px;
        }
        .form-card-header h2 { font-size: 13px; color: #303b49; margin: 1px 0 4px; }
        .form-card-header p { color: var(--muted); font-size: 10px; line-height: 1.5; }
        .form-card-body { padding: 17px; }

        .form-grid {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;
        }
        .form-group { min-width: 0; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label {
            display: block; margin-bottom: 7px; font-size: 11px;
            font-weight: 600; color: #566273;
        }
        .required { color: var(--red); }
        .form-control {
            display: block; width: 100%; min-height: 37px; padding: 9px 10px;
            border: 1px solid #dfe3e9; border-radius: 6px;
            outline: none; background: #fff; color: var(--text); font-size: 11px;
        }
        textarea.form-control { min-height: 65px; resize: vertical; }
        .form-control:focus { border-color: var(--navy); box-shadow: 0 0 0 2px rgba(23,79,120,.07); }
        .form-control::placeholder {
            color: #b7bec8;
            opacity: 1;
            font-weight: 400;
        }
        /* Teks petunjuk bawaan pada input tanggal saat belum dipilih */
        input[type="date"].form-control:invalid {
            color: #b7bec8;
        }
        input[type="date"].form-control:valid {
            color: var(--text);
        }
        .form-control[readonly] { background: #f5f6f8; color: #657182; }

        .checklist-intro {
            padding: 11px 13px; margin-bottom: 13px; border-radius: 6px;
            background: #f5f8fb; color: #647184; font-size: 10px; line-height: 1.6;
        }
        .checklist-group {
            border: 1px solid var(--line); border-radius: 8px;
            margin-bottom: 12px; overflow: hidden; background: #fff;
        }
        .checklist-group summary {
            list-style: none; cursor: pointer; padding: 13px 15px;
            background: #f8f9fb; display: flex; align-items: center;
            justify-content: space-between; gap: 12px;
            color: var(--navy); font-size: 12px; font-weight: 700;
        }
        .checklist-group summary::-webkit-details-marker { display: none; }
        .checklist-group summary:after {
            content: "";
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-right: 1.7px solid #596270;
            border-bottom: 1.7px solid #596270;
            transform: rotate(45deg);
            margin: -3px 4px 0 10px;
            transition: transform .2s ease;
        }
        .checklist-group[open] summary:after {
            transform: rotate(225deg);
            margin-top: 3px;
        }
        .group-count { margin-left: auto; color: var(--muted); font-size: 10px; font-weight: 400; }
        .table-wrap { width: 100%; overflow-x: auto; }
        .checklist-table {
            width: 100%; min-width: 690px; border-collapse: collapse;
            table-layout: fixed; font-size: 11px; color: #303b49;
        }
        .checklist-table th {
            padding: 10px 8px;
            background: #fff;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid #dfe3e9;
            border-right: 1px solid #e7e9ee;
            color: #566273;
            font-size: 10px;
            font-weight: 600;
            text-align: left;
            vertical-align: middle;
        }
        .checklist-table th:first-child {
            text-align: center;
        }
        .checklist-table th:last-child { border-right: 0; }

        .checklist-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e7e9ee;
            border-right: 1px solid #edf0f3;
            vertical-align: middle;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }
        .checklist-table td:last-child { border-right: 0; }
        .checklist-table tbody tr:last-child td { border-bottom: 0; }
        .checklist-table tbody tr:hover td { background: #fafbfc; }
        .checklist-table .number { width: 55px; text-align: center; }
        .checklist-table .value-col { width: 120px; }
        .checklist-table .note-col { width: 29%; }
        .checklist-table input {
            width: 100%; min-width: 70px; height: 33px; padding: 6px 8px;
            border: 1px solid #dfe3e9; border-radius: 5px; font-size: 11px;
        }
        .checklist-table input:focus { outline: none; border-color: var(--navy); }
        .number-input-wrap {
            position: relative;
            display: flex;
            align-items: stretch;
            width: 100%;
            min-width: 78px;
            height: 38px;
            border: 1px solid #dfe3e9;
            border-radius: 6px;
            background: #fff;
            overflow: hidden;
        }
        .number-input-wrap:focus-within {
            border-color: var(--navy);
            box-shadow: 0 0 0 2px rgba(23,79,120,.07);
        }
        .checklist-table .number-input-wrap input[type="number"] {
            appearance: textfield;
            -webkit-appearance: none;
            -moz-appearance: textfield;
            min-width: 0;
            width: 100%;
            height: 100%;
            padding: 5px 4px 5px 9px;
            border: 0;
            border-radius: 0;
            outline: 0;
            box-shadow: none;
            font-size: 12px;
            background: transparent;
        }
        .checklist-table .number-input-wrap input[type="number"]::-webkit-inner-spin-button,
        .checklist-table .number-input-wrap input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .number-stepper {
            width: 25px;
            flex: 0 0 25px;
            display: flex;
            flex-direction: column;
            border-left: 1px solid #edf0f3;
            background: #fff;
        }
        .number-stepper button {
            flex: 1;
            min-height: 0;
            padding: 0;
            border: 0;
            background: transparent;
            color: #343b45;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .number-stepper button:hover {
            background: #f3f5f7;
            color: var(--navy);
        }
        .number-stepper button:active { background: #e9edf2; }
        .number-stepper button:first-child { border-bottom: 1px solid #edf0f3; }
        .number-stepper .chevron {
            width: 8px;
            height: 8px;
            border-top: 2px solid currentColor;
            border-left: 2px solid currentColor;
            transform: translateY(2px) rotate(45deg);
        }
        .number-stepper button:last-child .chevron {
            transform: translateY(-2px) rotate(225deg);
        }
        .checklist-table input::placeholder {
            color: #b7bec8;
            opacity: 1;
            font-weight: 400;
        }

        .signature-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 15px; }
        .signature-card { border: 1px solid var(--line); border-radius: 8px; padding: 14px; }
        .signature-card h3 { font-size: 12px; margin-bottom: 13px; color: #303b49; }
        .signature-card .form-group + .form-group { margin-top: 12px; }
        .signature-pad-wrap {
            margin-top: 12px;
            border: 1px solid #dfe3e9;
            border-radius: 7px;
            overflow: hidden;
            background: #fff;
        }
        .signature-pad {
            display: block;
            width: 100%;
            height: 155px;
            background-color: #fff;
            cursor: crosshair;
            touch-action: none;
        }
        .signature-pad-hint {
            padding: 8px 10px;
            border-top: 1px solid #edf0f3;
            color: #a3abb6;
            font-size: 10px;
            background: #fcfcfd;
        }
        .signature-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 9px;
        }
        .btn-clear-signature {
            padding: 7px 11px;
            border: 1px solid #e1e5ea;
            border-radius: 5px;
            background: #fff;
            color: #687383;
            font-size: 10px;
            cursor: pointer;
        }
        .btn-clear-signature:hover {
            border-color: var(--red);
            color: var(--red);
            background: #fff8f7;
        }
        .signature-error {
            display: none;
            margin-top: 8px;
            color: var(--red);
            font-size: 10px;
        }
        .signature-note { margin-top: 10px; color: var(--muted); font-size: 10px; line-height: 1.5; }

        .alert-error {
            background: #fff0ef; border: 1px solid #f2c2be; color: #a9160e;
            padding: 11px 14px; border-radius: 7px; margin-bottom: 14px; font-size: 11px;
        }
        .form-actions {
            display: flex; justify-content: space-between; align-items: center;
            gap: 10px; margin: 18px 0 4px;
        }
        .btn {
            min-height: 36px; padding: 0 15px; border: 0; border-radius: 6px;
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; cursor: pointer; font-size: 11px; font-weight: 600;
        }
        .btn-back { background: #eef1f5; color: #566273; }
        .btn-submit { background: var(--red); color: #fff; }
        .btn-submit:hover { background: var(--red-dark); }
        .footer {
            padding: 15px; text-align: center; font-size: 10px;
            color: #a1a7af; border-top: 1px solid var(--line); background: #fff;
        }
        .sidebar-overlay { display: none; }

        @media(max-width: 1050px) {
            .page-content { padding: 18px; }
            .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media(max-width: 760px) {
            .dashboard { padding: 0; min-height: 100vh; }
            .sidebar {
                position: fixed; top: 0; bottom: 0; left: 0;
                width: min(280px,84vw); flex: 0 0 min(280px,84vw);
                z-index: 1001; transform: translateX(-105%);
                transition: transform .25s; box-shadow: 8px 0 25px rgba(20,40,60,.14);
                overflow-y: auto;
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show {
                display: block; position: fixed; inset: 0;
                background: rgba(20,32,46,.42); z-index: 1000;
            }
            .main-content { width: 100%; min-height: 100vh; border: 0; }
            .topbar { height: 55px; padding: 0 13px; position: sticky; top: 0; z-index: 20; }
            .topbar-right { display: none; }
            .page-content { padding: 15px 10px; }
            .page-heading { align-items: flex-start; }
            .form-grid, .signature-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .form-card-body { padding: 12px; }
            .form-actions { flex-direction: column-reverse; align-items: stretch; }
            .form-actions .btn { width: 100%; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>

<div class="dashboard">
    <aside class="sidebar" id="adminSidebar">
        <div class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo INKA" class="logo-image">
            <div class="logo-caption">DIGITALISASI HSE</div>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                    </svg>
                </span>
                <span>Beranda</span>
            </a>

            <a href="{{ route('admin.safety-briefing') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                <span>Safety Briefing</span>
            </a>

            <div class="patroli-menu open" id="patroliMenu">
                <button type="button" class="menu-link patroli-toggle active"
                        id="patroliToggle" aria-expanded="true" aria-controls="patroliSubmenu">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path d="m8 13 2 2 5-5"/>
                        </svg>
                    </span>
                    <span>Patroli / Inspeksi</span>
                    <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor"
                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="patroli-submenu" id="patroliSubmenu">
                <a href="{{ route('admin.patroli.index', ['kategori' => '5R Perkantoran']) }}"
                   class="patroli-submenu-link {{ ($kategori ?? request('kategori')) === '5R Perkantoran' ? 'active' : '' }}">
                    5R Perkantoran
                </a>

                <a href="{{ route('admin.patroli.index', ['kategori' => '5R Workshop / Gudang']) }}"
                   class="patroli-submenu-link {{ ($kategori ?? request('kategori')) === '5R Workshop / Gudang' ? 'active' : '' }}">
                    5R Workshop / Gudang
                </a>
                    <a href="{{ route('admin.k3lh.index') }}"
                       class="patroli-submenu-link">K3LH</a>
                    <a href="{{ route('admin.patroli.index', ['kategori' => 'P3K']) }}"
                       class="patroli-submenu-link">P3K</a>
                    <a href="{{ route('admin.patroli.index', ['kategori' => 'APAR']) }}"
                       class="patroli-submenu-link">APAR</a>
                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Alarm Darurat']) }}"
                       class="patroli-submenu-link">Alarm Darurat</a>
                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Eyewash']) }}"
                       class="patroli-submenu-link">Eyewash</a>
                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Hydrant']) }}"
                       class="patroli-submenu-link">Hydrant</a>
                </div>
            </div>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M10 17l5-5-5-5M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>
                    </span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="hamburger" aria-label="Buka menu"
                        aria-expanded="false" onclick="toggleSidebar()">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="topbar-title">HSE Internal Performance</span>
            </div>

            <div class="topbar-right">
                <span>PT Industri Kereta Api (Persero)</span>
                <div class="admin-profile">
                    <div class="profile-avatar">A</div>
                    <span>Admin</span>
                </div>
            </div>
        </header>

        <section class="page-content">
            <div class="page-heading">
                <div>
                <h1>
    {{ isset($patroli) ? 'Edit Pemeriksaan ' : 'Form Pemeriksaan ' }}
    {{ $kategori }}
</h1>
                    <div class="page-subtitle">
                        LEMBAR PATROLI PELAKSANAAN KEGIATAN 5R
                        &nbsp;|&nbsp; Form K3LH: IV-01.043 Rev. B
                    </div>
                </div>

                <a href="{{ route('admin.patroli.index', ['kategori' => $kategori]) }}"
                   class="close-button"
                   title="Kembali ke halaman Patroli / Inspeksi"
                   aria-label="Kembali ke halaman Patroli / Inspeksi">×</a>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Data belum dapat disimpan. Periksa kembali:</strong>
                    <ul style="padding-left:18px; margin-top:7px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="patroliForm"
      action="{{ isset($patroli)
          ? route('admin.patroli.update', $patroli->id)
          : route('admin.patroli.store') }}"
      method="POST">

    @csrf

    @if(isset($patroli))
        @method('PUT')
    @endif

                <!-- IDENTITAS SESUAI FORM EXCEL -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="section-number">01</div>
                        <div>
                            <h2>Identitas Pemeriksaan</h2>
                            <p>Lengkapi informasi pada bagian awal lembar patroli 5R.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="tanggal_pemeriksaan">Tanggal Pemeriksaan <span class="required">*</span></label>
                                <input type="date" id="tanggal_pemeriksaan" name="tanggal_pemeriksaan"
                                       class="form-control" value="{{ old('tanggal_pemeriksaan', isset($patroli) ? $patroli->tanggal_pemeriksaan?->format('Y-m-d') : '') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="divisi">Divisi/Departemen/Bagian <span class="required">*</span></label>
                                <input type="text" id="divisi" name="divisi" class="form-control"
                                       value="{{ old('divisi', $patroli->divisi ?? '') }}"
                                       placeholder="Masukkan divisi/departemen/bagian" required>
                            </div>

                            <div class="form-group">
                                <label for="lokasi_patroli">Lokasi Patroli <span class="required">*</span></label>
                                <input type="text" id="lokasi_patroli" name="lokasi_patroli"
                                       class="form-control" value="{{ old('lokasi_patroli', $patroli->lokasi_patroli ?? '') }}"
                                       placeholder="Masukkan lokasi patroli" required>
                            </div>
                            <input type="hidden" name="kategori" value="5R Workshop / Gudang">
                        </div>
                    </div>
                </div>

                <!-- CHECKLIST 5R WORKSHOP / GUDANG DARI DATABASE EXCEL -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="section-number">02</div>
                        <div>
                            <h2>Checklist Pelaksanaan Kegiatan 5R</h2>
                            <p>Isi kolom Nilai dan Keterangan sesuai hasil pemeriksaan.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="checklist-intro">
                            Checklist terdiri dari kelompok Manajerial 5R, Ringkas, Rapi, Resik, Rawat, dan Rajin.
                        </div>

                        @forelse ($checklists as $kelompok => $items)
                            <details class="checklist-group" {{ $loop->first ? 'open' : '' }}>
                                <summary>
                                    <span>{{ $kelompok }}</span>
                                    <span class="group-count">{{ $items->count() }} butir pemeriksaan</span>
                                </summary>

                                <div class="table-wrap">
                                    <table class="checklist-table">
                                        <thead>
                                            <tr>
                                                <th class="number">No.</th>
                                                <th>Kategori</th>
                                                <th class="value-col">Nilai</th>
                                                <th class="note-col">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td class="number">{{ $item->nomor }}</td>
                                                    <td>{{ $item->pertanyaan }}</td>
                                                    <td>
                                                        <div class="number-input-wrap">
                                                            <input type="number" step="any"
                                                                   name="details[{{ $item->id }}][nilai]"
                                                                   value="{{ old(
    'details.'.$item->id.'.nilai',
    $details[$item->id]->nilai ?? ''
) }}"
                                                                   aria-label="Nilai pemeriksaan nomor {{ $item->nomor }}">
                                                            <div class="number-stepper" aria-label="Pengatur nilai">
                                                                <button type="button" class="step-up" aria-label="Tambah nilai">
                                                                    <span class="chevron"></span>
                                                                </button>
                                                                <button type="button" class="step-down" aria-label="Kurangi nilai">
                                                                    <span class="chevron"></span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="text"
                                                               name="details[{{ $item->id }}][keterangan]"
                                                               value="{{ old(
    'details.'.$item->id.'.keterangan',
    $details[$item->id]->keterangan ?? ''
) }}"
                                                               placeholder="Keterangan"
                                                               aria-label="Keterangan pemeriksaan nomor {{ $item->nomor }}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </details>
                        @empty
                            <div class="alert-error">
                                Data checklist 5R Workshop / Gudang belum ditemukan. Pastikan 53 butir checklist sudah tersedia dan aktif di database.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- TANDA TANGAN DIGITAL PETUGAS PEMERIKSA -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="section-number">03</div>
                        <div>
                            <h2>Tanda Tangan Petugas Pemeriksa</h2>
                            <p>Petugas mengisi nama dan membubuhkan tanda tangan digital sebelum mengajukan hasil patroli.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="signature-grid">
                            <div class="signature-card">
                                <h3>Petugas Pemeriksa</h3>

                                <div class="form-group">
                                    <label for="nama_inspektor">Nama Inspektor <span class="required">*</span></label>
                                    <input type="text" id="nama_inspektor" name="nama_inspektor"
                                           class="form-control" value="{{ old('nama_inspektor', $patroli->nama_inspektor ?? '') }}"
                                           placeholder="Masukkan nama petugas pemeriksa" required>
                                </div>

                                <input type="hidden" id="ttd_inspektor" name="ttd_inspektor"
                                       value="{{ old('ttd_inspektor', $patroli->ttd_inspektor ?? '') }}">

                                <div class="form-group">
                                    <label>Tanda Tangan Digital <span class="required">*</span></label>
                                    <div class="signature-pad-wrap">
                                        <canvas id="signatureCanvas" class="signature-pad"
                                                width="1200" height="310"
                                                aria-label="Area tanda tangan digital petugas pemeriksa"></canvas>
                                        <div class="signature-pad-hint">
                                            Bubuhkan tanda tangan pada area putih menggunakan mouse, touchpad, atau layar sentuh.
                                        </div>
                                    </div>
                                    <div class="signature-error" id="signatureError">
                                        Tanda tangan petugas pemeriksa wajib dibubuhkan sebelum pengajuan.
                                    </div>
                                    <div class="signature-actions">
                                        <button type="button" class="btn-clear-signature" id="clearSignature">
                                            Hapus Tanda Tangan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.patroli.index', ['kategori' => $kategori]) }}"
                       class="btn btn-back">Kembali</a>
                       <button type="submit" class="btn btn-submit">
    {{ isset($patroli) ? 'Simpan Perubahan' : 'Simpan Pemeriksaan' }}
</button>
                </div>
            </form>
        </section>

        <footer class="footer">
            Digitalisasi HSE — PT Industri Kereta Api (Persero)
        </footer>
    </main>
</div>

<script>
    function toggleSidebar(force) {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const isOpen = sidebar.classList.contains('open');
        const shouldOpen = typeof force === 'boolean' ? force : !isOpen;

        sidebar.classList.toggle('open', shouldOpen);
        overlay.classList.toggle('show', shouldOpen);
    }

    document.querySelectorAll('.number-input-wrap').forEach(function (wrapper) {
        const input = wrapper.querySelector('input[type="number"]');
        const upButton = wrapper.querySelector('.step-up');
        const downButton = wrapper.querySelector('.step-down');

        function changeValue(direction) {
            const stepAttribute = input.getAttribute('step');
            const step = !stepAttribute || stepAttribute === 'any'
                ? 1
                : (parseFloat(stepAttribute) || 1);

            const current = input.value === '' ? 0 : parseFloat(input.value);
            const next = current + (step * direction);

            input.value = Number(next.toFixed(8)).toString();
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        upButton.addEventListener('click', function () {
            changeValue(1);
            input.focus();
        });

        downButton.addEventListener('click', function () {
            changeValue(-1);
            input.focus();
        });
    });

    document.getElementById('patroliToggle').addEventListener('click', function () {
        const menu = document.getElementById('patroliMenu');
        const isOpen = menu.classList.toggle('open');
        this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Tanda tangan digital petugas pemeriksa.
    const signatureCanvas = document.getElementById('signatureCanvas');
    const signatureContext = signatureCanvas.getContext('2d');
    const signatureInput = document.getElementById('ttd_inspektor');
    const signatureError = document.getElementById('signatureError');
    const clearSignatureButton = document.getElementById('clearSignature');
    const patrolForm = document.getElementById('patroliForm');
    let isDrawingSignature = false;
    let hasSignature = false;

    signatureContext.strokeStyle = '#202833';
    signatureContext.lineWidth = 3.5;
    signatureContext.lineCap = 'round';
    signatureContext.lineJoin = 'round';
    // Memuat kembali tanda tangan saat form Edit dibuka.
if (signatureInput.value) {
    const savedSignature = new Image();

    savedSignature.onload = function () {
        signatureContext.clearRect(
            0,
            0,
            signatureCanvas.width,
            signatureCanvas.height
        );

        signatureContext.drawImage(
            savedSignature,
            0,
            0,
            signatureCanvas.width,
            signatureCanvas.height
        );

        hasSignature = true;
    };

    savedSignature.src = signatureInput.value;
}

    function getSignaturePosition(event) {
        const rect = signatureCanvas.getBoundingClientRect();
        return {
            x: (event.clientX - rect.left) * (signatureCanvas.width / rect.width),
            y: (event.clientY - rect.top) * (signatureCanvas.height / rect.height)
        };
    }

    signatureCanvas.addEventListener('pointerdown', function (event) {
        event.preventDefault();
        isDrawingSignature = true;
        signatureCanvas.setPointerCapture(event.pointerId);

        const position = getSignaturePosition(event);
        signatureContext.beginPath();
        signatureContext.moveTo(position.x, position.y);
        signatureContext.lineTo(position.x + 0.1, position.y + 0.1);
        signatureContext.stroke();

        hasSignature = true;
        signatureError.style.display = 'none';
    });

    signatureCanvas.addEventListener('pointermove', function (event) {
        if (!isDrawingSignature) return;
        event.preventDefault();

        const position = getSignaturePosition(event);
        signatureContext.lineTo(position.x, position.y);
        signatureContext.stroke();
    });

    function stopSignatureDrawing() {
        if (!isDrawingSignature) return;
        isDrawingSignature = false;
        signatureContext.closePath();
    }

    signatureCanvas.addEventListener('pointerup', stopSignatureDrawing);
    signatureCanvas.addEventListener('pointercancel', stopSignatureDrawing);
    signatureCanvas.addEventListener('lostpointercapture', stopSignatureDrawing);

    clearSignatureButton.addEventListener('click', function () {
        signatureContext.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
        signatureInput.value = '';
        hasSignature = false;
        signatureError.style.display = 'none';
    });

    patrolForm.addEventListener('submit', function (event) {
        if (!hasSignature) {
            event.preventDefault();
            signatureError.style.display = 'block';
            signatureCanvas.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        signatureInput.value = signatureCanvas.toDataURL('image/png');
    });
</script>
</body>
</html>
