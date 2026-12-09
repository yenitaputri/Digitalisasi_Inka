
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patroli / Inspeksi | Digitalisasi HSE INKA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        button, input, select {
            font: inherit;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
            padding: 10px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 205px;
            flex: 0 0 205px;
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: width .25s ease, flex-basis .25s ease;
        }

        .sidebar.collapsed {
            width: 0;
            flex-basis: 0;
            min-width: 0;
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

        .logo-caption {
            font-size: 9px;
            color: #7d8794;
            text-align: center;
            line-height: 1.2;
        }

        .sidebar-menu {
            padding: 15px 9px;
            flex: 1;
        }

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

        .menu-link:hover {
            background: #f2f5f9;
            color: var(--navy);
        }

        .menu-link.active {
            background: var(--red);
            color: #fff;
            font-weight: bold;
        }

        .menu-icon {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
            display: block;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-bottom {
            padding: 15px 10px;
            border-top: 1px solid var(--line);
        }

        /* SUBMENU PATROLI / INSPEKSI */
        .patroli-menu { margin-bottom: 5px; }

        .patroli-toggle {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }

        .patroli-toggle .menu-chevron {
            width: 13px;
            height: 13px;
            margin-left: auto;
            flex: 0 0 13px;
            transition: transform .2s ease;
        }

        .patroli-menu.open .patroli-toggle .menu-chevron {
            transform: rotate(180deg);
        }

        .patroli-submenu {
            display: none;
            padding: 3px 0 5px 29px;
        }

        .patroli-menu.open .patroli-submenu { display: block; }

        .patroli-submenu-link {
            display: block;
            padding: 8px 10px;
            margin: 2px 0;
            border-radius: 6px;
            color: #657182;
            text-decoration: none;
            font-size: 11px;
            line-height: 1.35;
            transition: .2s;
        }

        .patroli-submenu-link:hover {
            color: var(--navy);
            background: #f2f5f9;
        }

.patroli-submenu-link.active {
    color: #657182;
    background: transparent;
    font-weight: 600;
    border-radius: 0;
    border-bottom: 1px solid #d9dce1;
    padding-bottom: 6px;
}

        .patroli-toggle.active,
        .patroli-toggle.active:hover {
            background: var(--red);
            color: #fff;
            font-weight: bold;
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #586575;
            text-decoration: none;
            font-size: 12px;
            border: 0;
            background: transparent;
            width: 100%;
            cursor: pointer;
        }

        .logout:hover {
            color: var(--red);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            background: #fff;
            border: 1px solid #dfe4eb;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 57px;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .hamburger {
            color: #657182;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            cursor: pointer;
        }

        .hamburger:hover {
            background: #f1f5f9;
            color: var(--navy);
        }

        .hamburger svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
        }

        .topbar-title {
            font-weight: bold;
            font-size: 13px;
            color: #303b49;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #6e7886;
            font-size: 11px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 12px;
            border-left: 1px solid var(--line);
        }

        .profile-avatar {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: #e9eff5;
            color: var(--navy);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        /* PAGE CONTENT */
        .page-content {
            padding: 23px 25px;
            flex: 1;
            background: var(--bg);
            min-width: 0;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 74px;
            margin-bottom: 16px;
            padding: 13px 15px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
        }

        .page-heading h1 {
            font-size: 20px;
            color: var(--red);
            font-weight: 700;
            line-height: 1.4;
        }

        .page-subtitle {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            padding: 12px 11px 9px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
            min-width: 0;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 0 8px;
            border-bottom: 1px solid var(--line);
        }

        .toolbar-title {
            flex: 1;
            min-width: 0;
            font-size: 12px;
            font-weight: 600;
            color: #303b49;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box {
            height: 30px;
            width: 205px;
            min-width: 150px;
            background: #f5f5f6;
            border-radius: 6px;
            display: flex;
            align-items: center;
            padding: 0 8px;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 10px;
            color: #4c5663;
        }

        .search-box input::placeholder {
            color: #8a9099;
        }

        .filter-select {
            height: 30px;
            min-width: 155px;
            padding: 0 9px;
            border: 1px solid #e4e6ea;
            border-radius: 6px;
            background: #fff;
            color: #687486;
            font-size: 10px;
        }

        .add-button {
            height: 30px;
            padding: 0 10px;
            border: 0;
            border-radius: 6px;
            background: var(--red);
            color: #fff;
            font-size: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
        }

        .add-button:hover {
            background: var(--red-dark);
        }

        .add-button svg {
            width: 13px;
            height: 13px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }

        .table-controls {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 10px 2px;
            color: #777;
            font-size: 10px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        /* Tabel tetap memenuhi lebar kartu, tetapi pembagian kolom lebih seimbang. */
        .table-wrap table {
            width: 100%;
            min-width: 1050px;
            max-width: none;
            margin: 0;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 10px;
            color: #171717;
        }

        thead th {
            height: 32px;
            background: #fafafa;
            border-top: 1px solid #bfc2c7;
            border-bottom: 1px solid #bfc2c7;
            text-align: center;
            vertical-align: middle;
            padding: 6px 6px;
            font-size: 10px;
            font-weight: 500;
            white-space: nowrap;
        }

        thead th:first-child {
            border-left: 1px solid #bfc2c7;
        }

        thead th:last-child {
            border-right: 1px solid #bfc2c7;
        }

        /* Semua judul kolom rata kiri, kecuali judul kolom Aksi yang di tengah. */
        thead th {
            text-align: left;
            padding-left: 12px;
        }

        thead th:last-child {
            text-align: center;
            padding-left: 6px;
        }

        tbody td {
            min-height: 36px;
            padding: 8px 6px;
            vertical-align: middle;
            text-align: left;
            padding-left: 12px;
            background: #fff;
            border-bottom: 1px solid #eceef2;
            line-height: 1.45;
            overflow-wrap: break-word;
        }

        tbody tr:hover td {
            background: #fafbfc;
        }

        .text-left {
            text-align: left;
            padding-left: 12px;
        }

        /* Badge status tetap mengikuti perataan kiri kolomnya. */
        tbody td .status {
            margin-left: 0;
        }

        /* Kolom Aksi: header dan seluruh ikon sama-sama rata tengah. */
        thead th:last-child,
        tbody td:last-child {
            text-align: center;
            padding-left: 6px;
            padding-right: 6px;
        }

        .status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            white-space: nowrap;
        }

        .status.draft {
            background: #fff0b8;
            color: #b88600;
        }

        .status.other {
            background: #e5edf5;
            color: #42617e;
        }

        .actions {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .action-icon {
            width: 17px;
            height: 19px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-decoration: none;
        }

        .action-icon svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .action-icon.edit,
        .action-icon.view { color: #1684c7; }

        .action-icon.delete { color: #dc3545; }

        .action-icon:hover { opacity: .72; }

        /* MODAL KONFIRMASI HAPUS */
        .delete-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(28, 35, 45, .38);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
        }

        .delete-modal.show {
            display: flex;
        }

        .delete-modal-card {
            width: 100%;
            max-width: 340px;
            padding: 25px 24px 21px;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 14px 45px rgba(0, 0, 0, .18);
            text-align: center;
            animation: deleteModalIn .18s ease-out;
        }

        @keyframes deleteModalIn {
            from { opacity: 0; transform: translateY(8px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .delete-modal-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c51f16;
        }

        .delete-modal-icon svg {
            width: 39px;
            height: 39px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .delete-modal-card h2 {
            margin-bottom: 7px;
            color: #303b49;
            font-size: 15px;
            font-weight: 700;
        }

        .delete-modal-card p {
            color: #7c8591;
            font-size: 11px;
            line-height: 1.5;
        }

        .delete-modal-actions {
            display: flex;
            justify-content: center;
            gap: 9px;
            margin-top: 20px;
        }

        .delete-modal-actions button {
            min-width: 88px;
            height: 31px;
            padding: 0 13px;
            border: 0;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s ease;
        }

        .delete-modal-cancel {
            background: #eef0f3;
            color: #596473;
        }

        .delete-modal-cancel:hover {
            background: #e1e5e9;
        }

        .delete-modal-confirm {
            background: #c51f16;
            color: #fff;
        }

        .delete-modal-confirm:hover {
            background: #a9160e;
        }

        .action-icon.disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .empty-state {
            padding: 30px 15px !important;
            color: #8993a1;
            text-align: center;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 0 0;
        }

        .pagination nav {
            display: flex;
            gap: 4px;
        }

        .pagination svg {
            width: 15px;
            height: 15px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            padding: 0 7px;
            border: 1px solid #e6e8ed;
            border-radius: 4px;
            color: #687486;
            font-size: 9px;
            text-decoration: none;
        }

        .pagination [aria-current="page"] span {
            background: #168bd0;
            border-color: #168bd0;
            color: #fff;
        }

        .alert-success {
            background: #e7f7e9;
            border: 1px solid #b9e5bf;
            color: #287a36;
            padding: 11px 14px;
            border-radius: 7px;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .alert-error {
            background: #fff0ef;
            border: 1px solid #f2c2be;
            color: #a9160e;
            padding: 11px 14px;
            border-radius: 7px;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .footer {
            padding: 15px;
            text-align: center;
            font-size: 10px;
            color: #a1a7af;
            border-top: 1px solid var(--line);
            background: #fff;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width:1050px) {
            .toolbar {
                flex-wrap: wrap;
            }

            .toolbar-title {
                flex-basis: 100%;
            }

            .toolbar-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .search-box {
                flex: 1;
            }
        }

        @media(max-width:760px) {
            .dashboard {
                padding: 0;
                min-height: 100vh;
            }

            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(280px,84vw);
                flex: 0 0 min(280px,84vw);
                z-index: 1001;
                transform: translateX(-105%);
                transition: transform .25s;
                box-shadow: 8px 0 25px rgba(20,40,60,.14);
                overflow-y: auto;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(20,32,46,.42);
                z-index: 1000;
            }

            .main-content {
                width: 100%;
                min-height: 100vh;
                border: 0;
            }

            .topbar {
                height: 55px;
                padding: 0 13px;
                position: sticky;
                top: 0;
                z-index: 20;
            }

            .topbar-right {
                display: none;
            }

            .page-content {
                padding: 16px 11px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
                min-height: 74px;
                padding: 12px;
            }

            .toolbar-actions {
                flex-wrap: wrap;
                justify-content: stretch;
            }

            .search-box {
                flex: 1;
                width: auto;
                min-width: 130px;
            }

            .filter-select {
                flex: 1;
            }

            .content-card {
                padding: 8px;
            }
        }

/* FILTER TANGGAL */
.page-heading {
    position: relative;
}

.date-filter {
    position: relative;
    margin-left: auto;
}

.date-filter-button {
    height: 30px;
    min-width: 175px;
    padding: 0 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    background: #fff;
    border: 1px solid #e0e3e8;
    border-radius: 6px;
    color: #657182;
    font-size: 10px;
    cursor: pointer;
}

.date-filter-button:hover {
    border-color: #c51f16;
}

.date-filter-button svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
}

.date-filter-panel {
    display: none;
    position: absolute;
    top: 37px;
    right: 0;
    width: 205px;
    padding: 11px;
    background: #fff;
    border: 1px solid #e1e4e9;
    border-radius: 7px;
    box-shadow: 0 5px 18px rgba(0,0,0,.12);
    z-index: 100;
}

.date-filter-panel.show {
    display: block;
}

.date-filter-group {
    margin-bottom: 10px;
}

.date-filter-group label {
    display: block;
    margin-bottom: 5px;
    color: #657182;
    font-size: 10px;
}

.date-filter-group input {
    width: 100%;
    height: 29px;
    padding: 0 7px;
    border: 1px solid #dedfe3;
    border-radius: 5px;
    font-size: 10px;
    color: #303b49;
}

.date-filter-submit {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
}

.date-filter-submit button {
    border: none;
    border-radius: 5px;
    padding: 6px 10px;
    background: #c51f16;
    color: #fff;
    font-size: 10px;
    cursor: pointer;
}

.date-filter-submit a {
    padding: 6px 8px;
    color: #687486;
    font-size: 10px;
    text-decoration: none;
}

@media(max-width:760px) {
    .page-heading {
        flex-direction: row;
        align-items: center;
    }

    .date-filter-button {
        min-width: 145px;
    }

    .date-filter-panel {
        width: 200px;
    }
}

    
        
        /* Chevron SVG: posisi tengah yang konsisten di semua browser */
        .date-filter-button {
            display: inline-flex;
            align-items: center;
        }

        .date-filter-button .date-filter-chevron {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: center;
            width: 14px;
            height: 30px;
            margin: 0;
            padding: 0;
            line-height: 0;
            flex: 0 0 14px;
            transform: none;
        }

        .date-filter-button .date-filter-chevron svg {
            display: block;
            width: 10px;
            height: 10px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


    </style>
</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="adminSidebar">

        <div class="logo">
            <img
                src="{{ asset('assets/images/logo.png') }}"
                alt="Logo INKA"
                class="logo-image"
            >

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

            <div class="patroli-menu {{ request()->routeIs('admin.patroli.*') ? 'open' : '' }}" id="patroliMenu">
                <button
                    type="button"
                    class="menu-link patroli-toggle {{ request()->routeIs('admin.patroli.*') ? 'active' : '' }}"
                    id="patroliToggle"
                    aria-expanded="{{ request()->routeIs('admin.patroli.*') ? 'true' : 'false' }}"
                    aria-controls="patroliSubmenu"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path d="m8 13 2 2 5-5"/>
                        </svg>
                    </span>
                    <span>Patroli / Inspeksi</span>
                    <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="patroli-submenu" id="patroliSubmenu">
                    <a href="{{ route('admin.patroli.index', ['kategori' => '5R Perkantoran']) }}"
                       class="patroli-submenu-link {{ request('kategori') === '5R Perkantoran' ? 'active' : '' }}">5R Perkantoran</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => '5R Workshop / Gudang']) }}"
                       class="patroli-submenu-link {{ request('kategori') === '5R Workshop / Gudang' ? 'active' : '' }}">5R Workshop / Gudang</a>

                    <a href="{{ route('admin.k3lh.index') }}"
                       class="patroli-submenu-link {{ request('kategori') === 'K3LH' ? 'active' : '' }}">K3LH</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => 'P3K']) }}"
                       class="patroli-submenu-link {{ request('kategori') === 'P3K' ? 'active' : '' }}">P3K</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => 'APAR']) }}"
                       class="patroli-submenu-link {{ request('kategori') === 'APAR' ? 'active' : '' }}">APAR</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Alarm Darurat']) }}"
                       class="patroli-submenu-link {{ request('kategori') === 'Alarm Darurat' ? 'active' : '' }}">Alarm Darurat</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Eyewash']) }}"
                       class="patroli-submenu-link {{ request('kategori') === 'Eyewash' ? 'active' : '' }}">Eyewash</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => 'Hydrant']) }}"
                       class="patroli-submenu-link {{ request('kategori') === 'Hydrant' ? 'active' : '' }}">Hydrant</a>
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">
                <button
                    type="button"
                    class="hamburger"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    onclick="toggleSidebar()"
                >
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

            <!-- PAGE HEADING -->
            
<div class="page-heading">
    <div>
        <h1>{{ request('kategori') ?: 'Patroli / Inspeksi' }}</h1>
        <div class="page-subtitle">
            Monitoring dan pencatatan hasil pemeriksaan lingkungan kerja
        </div>
    </div>

    <div class="date-filter">
        <button
            type="button"
            class="date-filter-button"
            id="dateFilterButton"
            aria-expanded="false"
            onclick="toggleDateFilter()"
        >
            <span>
                <svg viewBox="0 0 24 24"
                     style="display:inline-block; vertical-align:middle;">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>

                {{ request('tanggal_mulai')
                    ? \Carbon\Carbon::parse(request('tanggal_mulai'))->locale('id')->translatedFormat('d F Y')
                    : now()->startOfMonth()->locale('id')->translatedFormat('d F Y') }}
                -
                {{ request('tanggal_selesai')
                    ? \Carbon\Carbon::parse(request('tanggal_selesai'))->locale('id')->translatedFormat('d F Y')
                    : now()->endOfMonth()->locale('id')->translatedFormat('d F Y') }}
            </span>

            <span class="date-filter-chevron" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="m7 10 5 5 5-5"/>
                </svg>
            </span>
        </button>

        <div class="date-filter-panel" id="dateFilterPanel">
            <form action="{{ route('admin.patroli.index') }}" method="GET">
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                <input type="hidden" name="search" value="{{ request('search') }}">

                <div class="date-filter-group">
                    <label for="tanggal_mulai">Tanggal mulai</label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai', now()->startOfMonth()->toDateString()) }}"
                    >
                </div>

                <div class="date-filter-group">
                    <label for="tanggal_selesai">Tanggal selesai</label>
                    <input
                        type="date"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ request('tanggal_selesai', now()->endOfMonth()->toDateString()) }}"
                    >
                </div>

                <div class="date-filter-submit">
                    <a href="{{ route('admin.patroli.index', ['kategori' => request('kategori', '5R Perkantoran')]) }}">Reset</a>
                    <button type="submit">Terapkan</button>
                </div>
            </form>
        </div>
    </div>
</div>


            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    Terdapat kesalahan pada pengisian data.
                    Silakan periksa kembali.
                </div>
            @endif

            <!-- CONTENT CARD -->
            <div class="content-card">

                <div class="toolbar">

                    <div class="toolbar-title">
                        Riwayat Pemeriksaan
                    </div>

                    <form
                        action="{{ route('admin.patroli.index') }}"
                        method="GET"
                        class="toolbar-actions"
                    >
                        <input
                            type="hidden"
                            name="tanggal_mulai"
                            value="{{ request('tanggal_mulai', now()->startOfMonth()->toDateString()) }}"
                        >
                        <input
                            type="hidden"
                            name="tanggal_selesai"
                            value="{{ request('tanggal_selesai', now()->endOfMonth()->toDateString()) }}"
                        >

                        <input
                            type="hidden"
                            name="kategori"
                            value="{{ request('kategori') }}"
                        >

                        <label class="search-box">
                            <input
                                type="search"
                                name="search"
                                placeholder="Cari lokasi, divisi, inspektor..."
                                value="{{ request('search') }}"
                            >
                        </label>


                        <button type="submit" class="add-button">
                            Cari
                        </button>

                        <a
                            href="{{ route('admin.patroli.create', ['kategori' => request('kategori', '5R Perkantoran')]) }}"
                            class="add-button"
                        >
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v8M8 12h8"/>
                            </svg>
                            Buat Pemeriksaan
                        </a>

                    </form>

                </div>

                <div class="table-controls">
                    Menampilkan
                    <strong>{{ $patrolis->firstItem() ?? 0 }}–{{ $patrolis->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $patrolis->total() }}</strong>
                    data pemeriksaan
                </div>

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th style="width:5%">No.</th>
                                <th style="width:14%">Lokasi Patroli</th>
                                <th style="width:13%">Divisi</th>
                                <th style="width:12%">Tanggal</th>
                                <th style="width:14%">Inspektor</th>

                                @if(in_array(request('kategori'), ['5R Perkantoran', '5R Workshop / Gudang']))
                                    <th style="width:12%">Nilai</th>
                                    <th style="width:10%">Status</th>
                                    <th style="width:12%">Aksi</th>
                                @else
                                    <th style="width:13%">Status</th>
                                    <th style="width:15%">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($patrolis as $i => $patroli)

                                <tr>
                                    <td>
                                        {{ $patrolis->firstItem() + $i }}.
                                    </td>

                                    <td class="text-left">
                                        {{ $patroli->lokasi_patroli }}
                                    </td>

                                    <td class="text-left">
                                        {{ $patroli->divisi }}
                                    </td>

                                    <td>
                                        {{ $patroli->tanggal_pemeriksaan
                                            ? $patroli->tanggal_pemeriksaan->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td class="text-left">
                                        {{ $patroli->nama_inspektor }}
                                    </td>

                                    @if(in_array(request('kategori'), ['5R Perkantoran', '5R Workshop / Gudang']))
                                        <td>
                                            {{ $patroli->rata_rata_nilai !== null
                                                ? number_format((float) $patroli->rata_rata_nilai, 2, ',', '.')
                                                : '-' }}
                                        </td>
                                    @endif

                                    <td>
                                        <span class="status {{ $patroli->status == 'Draft' ? 'draft' : 'other' }}">
                                            {{ $patroli->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">
                                            {{-- EDIT: ditampilkan aktif jika route edit sudah tersedia --}}
                                            @if (\Illuminate\Support\Facades\Route::has('admin.patroli.edit'))
                                                <a href="{{ route('admin.patroli.edit', ['id' => $patroli->id, 'kategori' => request('kategori', '5R Perkantoran')]) }}"
                                                   class="action-icon edit"
                                                   title="Edit Pemeriksaan"
                                                   aria-label="Edit Pemeriksaan">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M12 20h9"/>
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <span class="action-icon edit disabled"
                                                      title="Route edit belum tersedia"
                                                      aria-label="Edit belum tersedia">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M12 20h9"/>
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                    </svg>
                                                </span>
                                            @endif

                                            {{-- DETAIL --}}
                                            <a href="{{ route('admin.patroli.show', ['id' => $patroli->id, 'kategori' => request('kategori', '5R Perkantoran')]) }}"
                                               class="action-icon view"
                                               title="Lihat Detail"
                                               aria-label="Lihat Detail">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                            </a>

                                            {{-- HAPUS: ditampilkan aktif jika route destroy sudah tersedia --}}
                                            @if (\Illuminate\Support\Facades\Route::has('admin.patroli.destroy'))
                                                <form action="{{ route('admin.patroli.destroy', ['id' => $patroli->id, 'kategori' => request('kategori', '5R Perkantoran')]) }}"
                                                      method="POST"
                                                      class="delete-form"
                                                      style="display:inline-flex;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="action-icon delete"
                                                            title="Hapus Pemeriksaan"
                                                            aria-label="Hapus Pemeriksaan">
                                                        <svg viewBox="0 0 24 24">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2"/>
                                                            <path d="m19 6-1 14H6L5 6"/>
                                                            <path d="M10 11v5M14 11v5"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="action-icon delete disabled"
                                                      title="Route hapus belum tersedia"
                                                      aria-label="Hapus belum tersedia">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="m19 6-1 14H6L5 6"/>
                                                        <path d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ in_array(request('kategori'), ['5R Perkantoran', '5R Workshop / Gudang']) ? 9 : 7 }}" class="empty-state">
                                        Belum ada data pemeriksaan.
                                        <br><br>
                                        Silakan klik tombol
                                        <strong>Buat Pemeriksaan</strong>
                                        untuk memulai patroli pertama.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="pagination">
                    {{ $patrolis->withQueryString()->links() }}
                </div>

            </div>

        </section>

        <footer class="footer">
            © 2026 | PT Industri Kereta Api (Persero)
        </footer>

    </main>

</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="delete-modal" id="deleteModal" aria-hidden="true">
    <div class="delete-modal-card" role="dialog" aria-modal="true"
         aria-labelledby="deleteModalTitle" aria-describedby="deleteModalDescription">
        <div class="delete-modal-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M4 7h16"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M5 7l1 14h12l1-14"/>
                <path d="M9 7V4h6v3"/>
                <path d="M10 4h4"/>
            </svg>
        </div>
        <h2 id="deleteModalTitle">Apakah Anda yakin ingin menghapus data ini?</h2>
        <p id="deleteModalDescription">Data pemeriksaan yang dihapus tidak dapat dikembalikan.</p>
        <div class="delete-modal-actions">
            <button type="button" class="delete-modal-cancel" id="cancelDeleteButton">
                Tidak
            </button>
            <button type="button" class="delete-modal-confirm" id="confirmDeleteButton">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    // Buka/tutup submenu Patroli / Inspeksi.
    (function () {
        const menu = document.getElementById('patroliMenu');
        const toggle = document.getElementById('patroliToggle');

        if (!menu || !toggle) return;

        toggle.addEventListener('click', function () {
            const isOpen = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    })();

    function toggleSidebar(forceState) {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const button = document.querySelector('.hamburger');

        const isMobile = window.innerWidth <= 760;

        if (isMobile) {

            const shouldOpen = typeof forceState === 'boolean'
                ? forceState
                : !sidebar.classList.contains('open');

            sidebar.classList.toggle('open', shouldOpen);
            overlay.classList.toggle('show', shouldOpen);

            button.setAttribute('aria-expanded', String(shouldOpen));

            document.body.style.overflow = shouldOpen ? 'hidden' : '';

        } else {

            const shouldCollapse = typeof forceState === 'boolean'
                ? !forceState
                : !sidebar.classList.contains('collapsed');

            sidebar.classList.toggle('collapsed', shouldCollapse);

            button.setAttribute('aria-expanded', String(!shouldCollapse));
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && window.innerWidth <= 760) {
            toggleSidebar(false);
        }
    });

    document.querySelectorAll('.sidebar .menu-link').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 760) {
                toggleSidebar(false);
            }
        });
    });

    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const button = document.querySelector('.hamburger');

        if (window.innerWidth > 760) {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            button.setAttribute(
                'aria-expanded',
                String(!sidebar.classList.contains('collapsed'))
            );
        } else {
            sidebar.classList.remove('collapsed');
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            button.setAttribute('aria-expanded', 'false');
        }
    });
    // Modal konfirmasi sebelum menghapus data pemeriksaan.
    (function () {
        const modal = document.getElementById('deleteModal');
        const cancelButton = document.getElementById('cancelDeleteButton');
        const confirmButton = document.getElementById('confirmDeleteButton');
        let selectedDeleteForm = null;

        if (!modal || !cancelButton || !confirmButton) return;

        document.querySelectorAll('.delete-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                selectedDeleteForm = form;
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                cancelButton.focus();
            });
        });

        function closeDeleteModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            selectedDeleteForm = null;
        }

        cancelButton.addEventListener('click', closeDeleteModal);

        confirmButton.addEventListener('click', function () {
            if (selectedDeleteForm) {
                selectedDeleteForm.submit();
            }
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeDeleteModal();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('show')) {
                closeDeleteModal();
            }
        });
    })();

    function toggleDateFilter() {
        const panel = document.getElementById('dateFilterPanel');
        const button = document.getElementById('dateFilterButton');

        if (!panel) return;

        const isOpen = panel.classList.toggle('show');
        if (button) {
            button.setAttribute('aria-expanded', String(isOpen));
        }
    }

    document.addEventListener('click', function(event) {
        const filter = document.querySelector('.date-filter');
        const panel = document.getElementById('dateFilterPanel');
        const button = document.getElementById('dateFilterButton');

        if (filter && panel && !filter.contains(event.target)) {
            panel.classList.remove('show');
            if (button) {
                button.setAttribute('aria-expanded', 'false');
            }
        }
    });
</script>

</body>
</html>
