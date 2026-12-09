
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin | Digitalisasi HSE INKA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #edf0f7;
            color: #263445;
            font-size: 13px;
        }

        :root {
            --primary: #174f78;
            --primary-dark: #123f62;
            --red: #c51f16;
            --bg: #f4f6fa;
            --border: #e5e8ee;
            --text-muted: #8993a1;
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
            background: #ffffff;
            border: none;
            outline: none;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            overflow: hidden;
            transition: width .25s ease, flex-basis .25s ease;
        }

        /* Sidebar desktop dapat disembunyikan melalui tombol hamburger */
        .sidebar.collapsed {
            width: 0;
            flex-basis: 0;
            min-width: 0;
            border: 0;
        }

        .logo {
            height: 75px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border-bottom: 1px solid var(--border);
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

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            color: #a0a8b3;
            padding: 8px 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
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
            color: var(--primary);
        }

        .menu-link.active {
            background: var(--red);
            color: #ffffff;
            font-weight: bold;
        }

        .menu-icon {
            width: 19px; height: 19px; flex: 0 0 19px;
            display: inline-flex; align-items: center; justify-content: center;
            color: currentColor;
        }
        .menu-icon svg {
            width: 18px; height: 18px; display: block; fill: none;
            stroke: currentColor; stroke-width: 1.8;
            stroke-linecap: round; stroke-linejoin: round;
        }
        .menu-link:focus-visible, .logout:focus-visible, .hamburger:focus-visible {
            outline: 3px solid rgba(197, 31, 22, .22); outline-offset: 2px;
        }


        /* SUBMENU PATROLI / INSPEKSI */
        .patroli-menu { margin-bottom: 5px; }
        .patroli-toggle {
            width: 100%; border: 0; background: transparent;
            text-align: left; cursor: pointer; font-family: inherit;
        }
        .patroli-toggle .menu-chevron {
            width: 13px; height: 13px; margin-left: auto;
            flex: 0 0 13px; transition: transform .2s ease;
        }
        .patroli-menu.open .patroli-toggle .menu-chevron { transform: rotate(180deg); }
        .patroli-submenu { display: none; padding: 3px 0 5px 29px; }
        .patroli-menu.open .patroli-submenu { display: block; }
        .patroli-submenu-link {
            display: block; padding: 8px 10px; margin: 2px 0;
            border-radius: 6px; color: #657182; text-decoration: none;
            font-size: 11px; line-height: 1.35; transition: .2s;
        }
        .patroli-submenu-link:hover { color: var(--primary); background: #f2f5f9; }
        .patroli-submenu-link.active {
            color: var(--red); background: #fff1f0; font-weight: 700;
        }
        .patroli-toggle.active, .patroli-toggle.active:hover {
            background: var(--red); color: #fff; font-weight: bold;
        }

        .sidebar-bottom {
            padding: 15px 10px;
            border-top: 1px solid var(--border);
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
            background: #ffffff;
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
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .hamburger {
            color: #657182; display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border: 0; border-radius: 7px;
            background: transparent; cursor: pointer; transition: background .2s, color .2s;
        }
        .hamburger:hover { color: var(--primary); background: #f1f5f9; }
        .hamburger svg {
            width: 20px; height: 20px; fill: none; stroke: currentColor;
            stroke-width: 1.8; stroke-linecap: round;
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
            border-left: 1px solid var(--border);
        }

        .profile-avatar {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: #e9eff5;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        /* PAGE */
        .page-content {
            padding: 23px 25px;
            flex: 1;
            background: #fafbfc;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding: 13px 15px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 9px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
        }

        .page-heading h1 {
            color: var(--red);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .page-heading p {
            color: var(--text-muted);
            font-size: 12px;
        }

        .date-filter {
            position: relative;
            display: flex;
            justify-content: flex-end;
        }

        .date-info {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: #697586;
            background: #fff;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
            white-space: nowrap;
            transition: border-color .2s, box-shadow .2s;
        }

        .date-info:hover,
        .date-info[aria-expanded="true"] {
            border-color: #cbd5e1;
            box-shadow: 0 2px 7px rgba(31, 48, 70, .06);
        }

        .date-info svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: #697586;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .date-info svg:last-child {
            stroke: #8993a1;
        }

        .date-filter-panel {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 50;
            width: 280px;
            padding: 15px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            box-shadow: 0 12px 30px rgba(30, 45, 65, .14);
        }

        .date-filter-panel.show { display: block; }

        .date-filter-title {
            color: #344153;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .date-field { margin-bottom: 10px; }
        .date-field label {
            display: block;
            margin-bottom: 5px;
            color: #687486;
            font-size: 10px;
            font-weight: 600;
        }
        .date-field input {
            width: 100%;
            min-width: 0;
            padding: 8px 9px;
            border: 1px solid #dfe4eb;
            border-radius: 6px;
            color: #344153;
            background: #fff;
            font: inherit;
            font-size: 11px;
        }
        .date-filter-actions {
            display: flex;
            justify-content: flex-end;
            gap: 7px;
            margin-top: 13px;
        }
        .date-filter-actions button {
            border: 1px solid #e1e5eb;
            border-radius: 6px;
            padding: 7px 10px;
            background: #fff;
            color: #657182;
            font: inherit;
            font-size: 10px;
            cursor: pointer;
        }
        .date-filter-actions .apply-date {
            color: #fff;
            border-color: var(--red);
            background: var(--red);
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 19px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 17px 15px;
            display: flex;
            align-items: center;
            gap: 13px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 19px;
            height: 19px;
            display: block;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .icon-red {
            color: #df574c;
            background: #ffebe9;
        }

        .icon-orange {
            color: #e18a4b;
            background: #fff0e4;
        }

        .icon-blue {
            color: #4384b6;
            background: #e8f2fb;
        }

        .icon-green {
            color: #3c9c78;
            background: #e6f6ef;
        }

        .stat-number {
            font-size: 23px;
            font-weight: bold;
            color: #263445;
            margin-bottom: 4px;
        }

        .stat-label {
            color: #596575;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-description {
            color: #a0a7b1;
            font-size: 9px;
            margin-top: 4px;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr 1.2fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        .panel {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 16px;
            box-shadow: 0 2px 5px rgba(0,0,0,.025);
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 15px;
        }

        .panel-title {
            font-size: 13px;
            font-weight: bold;
            color: #344153;
        }

        .panel-title span {
            color: var(--red);
            margin-right: 5px;
        }

        .panel-action {
            font-size: 10px;
            color: var(--red);
            text-decoration: none;
        }

        /* AGENDA */
        .agenda-tabs {
            display: flex;
            gap: 6px;
            margin-bottom: 12px;
        }

        .tab {
            padding: 6px 9px;
            background: #f1f3f6;
            border-radius: 4px;
            font-size: 9px;
            color: #6c7785;
        }

        .tab.active {
            background: var(--red);
            color: white;
        }

        .calendar {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 10px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 10px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            text-align: center;
        }

        .calendar-grid div {
            padding: 5px 1px;
            font-size: 9px;
            color: #657182;
        }

        .calendar-grid .day {
            color: #a1a9b3;
            font-weight: bold;
        }

        .calendar-grid .today {
            background: var(--red);
            color: white;
            border-radius: 50%;
        }

        .agenda-note {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
        }

        .agenda-note strong {
            display: block;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .agenda-note p {
            font-size: 10px;
            color: #7e8997;
            line-height: 1.6;
        }

        /* FACILITY */
        .facility-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .facility-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px;
            background: #fafbfc;
            border: 1px solid #f0f1f4;
            border-radius: 6px;
        }

        .facility-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 16px;
            background: #eaf3fb;
            color: #397eae;
        }

        .facility-name {
            font-size: 11px;
            font-weight: bold;
            color: #455164;
        }

        .facility-description {
            font-size: 9px;
            color: #9aa2ad;
            margin-top: 4px;
        }

        .status {
            margin-left: auto;
            font-size: 9px;
            padding: 4px 7px;
            border-radius: 10px;
            background: #e7f6ed;
            color: #34875a;
        }

        /* FACILITY SUMMARY - sesuai komposisi Figma */
        .facility-summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 6px;
            margin-bottom: 13px;
        }

        .facility-summary-card {
            min-width: 0;
            text-align: center;
            padding: 8px 3px 7px;
            border: 1px solid #edf0f4;
            border-radius: 6px;
            background: #fbfcfd;
        }

        .facility-summary-card .facility-icon {
            width: 27px;
            height: 27px;
            margin: 0 auto 5px;
            font-size: 13px;
        }

        .facility-summary-card .facility-name {
            font-size: 8px;
            line-height: 1.25;
            min-height: 20px;
        }

        .facility-summary-card strong {
            display: block;
            font-size: 11px;
            margin: 3px 0;
            color: #344153;
        }

        .facility-summary-card small {
            display: block;
            color: #7c8795;
            font-size: 7px;
            white-space: nowrap;
        }

        .dot {
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #38a36f;
            margin-right: 2px;
        }

        .facility-table-wrap {
            border: 1px solid #edf0f4;
            border-radius: 6px;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }
        .facility-table { min-width: 390px; }

        .facility-table-title {
            padding: 8px 7px;
            font-size: 9px;
            font-weight: bold;
            color: #485568;
            background: #fafbfc;
            border-bottom: 1px solid #edf0f4;
        }

        .facility-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            text-align: left;
        }

        .facility-table th,
        .facility-table td {
            padding: 7px 5px;
            border-bottom: 1px solid #f0f2f5;
            white-space: nowrap;
        }

        .facility-table th {
            color: #7d8794;
            font-weight: 600;
            background: #fcfcfd;
        }

        .facility-table td {
            color: #596575;
        }

        .table-status {
            color: #34875a;
            background: #e7f6ed;
            border-radius: 8px;
            padding: 3px 5px;
            font-size: 7px;
        }

        /* CHART */
        .chart-tabs {
            display: flex;
            gap: 6px;
        }

        .chart-tab {
            font-size: 9px;
            padding: 6px 9px;
            border-radius: 4px;
            background: #f1f3f6;
            color: #657182;
        }

        .chart-tab.active {
            background: var(--red);
            color: white;
        }

        .chart-summary {
            display: flex;
            justify-content: space-between;
            margin: 13px 0;
            font-size: 10px;
            color: #6c7785;
        }

        .chart-area {
            height: 150px;
            display: flex;
            align-items: flex-end;
            gap: 13px;
            padding: 10px 8px 0;
            border-bottom: 1px solid var(--border);
            background: repeating-linear-gradient(
                to bottom,
                transparent 0,
                transparent 35px,
                #edf0f4 36px
            );
        }

        .bar-group {
            flex: 1;
            height: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 3px;
        }

        .bar {
            width: 9px;
            border-radius: 3px 3px 0 0;
        }

        .bar.one {
            background: #df6258;
        }

        .bar.two {
            background: #e5aa53;
        }

        .bar.three {
            background: #54a88b;
        }

        .chart-labels {
            display: flex;
            justify-content: space-around;
            color: #929ba8;
            font-size: 9px;
            margin-top: 7px;
        }

        /* BOTTOM PANEL */
        .bottom-panel {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 18px;
            min-height: 145px;
        }

        .bottom-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .bottom-title {
            font-size: 14px;
            font-weight: bold;
            color: #344153;
        }

        .bottom-title span {
            color: var(--red);
            margin-right: 6px;
        }

        .bottom-tabs {
            display: flex;
            gap: 8px;
        }

        .bottom-tabs div {
            width: 75px;
            height: 9px;
            border-radius: 10px;
            background: #e8eaee;
        }

        .bottom-tabs div:first-child {
            background: var(--red);
        }

        .empty-state {
            color: #a1a9b3;
            text-align: center;
            padding: 13px;
            font-size: 11px;
        }

        /* FOOTER */
        .footer {
            padding: 15px;
            text-align: center;
            font-size: 10px;
            color: #9aa2ad;
            border-top: 1px solid var(--border);
            background: white;
        }

        /* RESPONSIVE */
        .sidebar-overlay { display: none; }

        @media (max-width: 1100px) {
            .dashboard { padding: 8px; }
            .sidebar { width: 185px; flex-basis: 185px; }
            .sidebar.collapsed { width: 0; flex-basis: 0; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .content-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .chart-panel { grid-column: 1 / -1; }
        }

        @media (max-width: 760px) {
            .dashboard { padding: 0; min-height: 100vh; }
            .sidebar {
                position: fixed; top: 0; bottom: 0; left: 0;
                width: min(280px, 84vw); z-index: 1001;
                transform: translateX(-105%); transition: transform .25s ease;
                box-shadow: 8px 0 25px rgba(20, 40, 60, .14); overflow-y: auto;
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show {
                display: block; position: fixed; inset: 0;
                background: rgba(20, 32, 46, .42); z-index: 1000;
            }
            .main-content { width: 100%; min-height: 100vh; border: 0; }
            .topbar {
                height: 58px; padding: 0 14px; position: sticky; top: 0;
                z-index: 20; background: #fff;
            }
            .topbar-title { font-size: 12px; }
            .topbar-right { display: none; }
            .hamburger { display: inline-flex; }
            .page-content { padding: 18px 14px; }
            .page-heading {
                align-items: flex-start;
                gap: 12px;
                flex-wrap: wrap;
                padding: 12px;
                margin-bottom: 15px;
            }
            .page-heading h1 { font-size: 19px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .stat-card { padding: 13px 11px; gap: 9px; }
            .stat-icon { width: 37px; height: 37px; font-size: 16px; }
            .stat-number { font-size: 20px; }
            .stat-label { font-size: 10px; }
            .stat-description { font-size: 8px; }
            .content-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
            .chart-panel { grid-column: auto; }
            .panel { padding: 14px; }
            .bottom-panel { padding: 15px; }
            .facility-summary-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
            .chart-area { gap: 8px; }
            .bar { width: 8px; }
        }

        @media (max-width: 480px) {
            .page-content { padding: 15px 11px; }
            .page-heading { margin-bottom: 15px; }
            .page-heading h1 { font-size: 18px; }
            .page-heading p { font-size: 11px; line-height: 1.5; }
            .date-info { padding: 8px 10px; font-size: 10px; }
            .date-filter { width: 100%; justify-content: flex-start; }
            .page-heading > div:first-child { min-width: 0; }
            .date-filter-panel { left: 0; right: auto; width: min(280px, 100%); }
            .stats-grid { gap: 8px; }
            .stat-card { padding: 11px 9px; }
            .stat-icon { width: 32px; height: 32px; }
            .stat-number { font-size: 18px; }
            .stat-label { font-size: 9px; }
            .stat-description { font-size: 8px; line-height: 1.35; }
            .panel-header { align-items: flex-start; }
            .panel-title { font-size: 12px; line-height: 1.4; }
            .panel-action { white-space: nowrap; }
            .facility-summary-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .facility-summary-card { padding: 9px 4px; }
            .facility-summary-card small { font-size: 8px; }
            .chart-tabs { flex-wrap: wrap; }
            .chart-summary { gap: 8px; font-size: 9px; }
            .chart-area { height: 130px; padding-left: 3px; padding-right: 3px; }
            .chart-labels { font-size: 8px; }
            .bottom-header { gap: 10px; flex-wrap: wrap; }
            .bottom-title { font-size: 13px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }

    </style>
</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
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

            <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span>
                <span class="menu-text">Beranda</span>
            </a>

            <!-- Menu Safety Briefing: membuka halaman Safety Briefing -->
            <a href="{{ route('admin.safety-briefing') }}" class="menu-link">
                <span class="menu-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                <span class="menu-text">Safety Briefing</span>
            </a>

            
<div class="patroli-menu {{ request()->routeIs('admin.patroli.*') ? 'open' : '' }}" id="patroliMenu">
    <button type="button"
        class="menu-link patroli-toggle {{ request()->routeIs('admin.patroli.*') ? 'active' : '' }}"
        id="patroliToggle"
        aria-expanded="{{ request()->routeIs('admin.patroli.*') ? 'true' : 'false' }}"
        aria-controls="patroliSubmenu">
        <span class="menu-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                <rect x="9" y="3" width="6" height="4" rx="1"/>
                <path d="m8 13 2 2 5-5"/>
            </svg>
        </span>
        <span class="menu-text">Patroli / Inspeksi</span>
        <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true">
            <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <div class="patroli-submenu" id="patroliSubmenu">
        <a href="{{ route('admin.patroli.index', ['kategori' => '5R Perkantoran']) }}" class="patroli-submenu-link {{ request('kategori') === '5R Perkantoran' ? 'active' : '' }}">5R Perkantoran</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => '5R Workshop / Gudang']) }}" class="patroli-submenu-link {{ request('kategori') === '5R Workshop / Gudang' ? 'active' : '' }}">5R Workshop / Gudang</a>
        <a href="{{ route('admin.k3lh.index') }}" class="patroli-submenu-link {{ request('kategori') === 'K3LH' ? 'active' : '' }}">K3LH</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => 'P3K']) }}" class="patroli-submenu-link {{ request('kategori') === 'P3K' ? 'active' : '' }}">P3K</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => 'APAR']) }}" class="patroli-submenu-link {{ request('kategori') === 'APAR' ? 'active' : '' }}">APAR</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => 'Alarm Darurat']) }}" class="patroli-submenu-link {{ request('kategori') === 'Alarm Darurat' ? 'active' : '' }}">Alarm Darurat</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => 'Eyewash']) }}" class="patroli-submenu-link {{ request('kategori') === 'Eyewash' ? 'active' : '' }}">Eyewash</a>
        <a href="{{ route('admin.patroli.index', ['kategori' => 'Hydrant']) }}" class="patroli-submenu-link {{ request('kategori') === 'Hydrant' ? 'active' : '' }}">Hydrant</a>
    </div>
</div>


            

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></span>
                    <span class="menu-text">Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="hamburger" aria-label="Buka menu" aria-expanded="false" aria-controls="adminSidebar" onclick="toggleSidebar()">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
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

        <!-- PAGE CONTENT -->
        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h1>Beranda</h1>
                    <p>Selamat datang di Portal Digitalisasi HSE INKA.</p>
                </div>

                <div class="date-filter">
                    <button type="button" class="date-info" id="dateFilterToggle"
                            aria-expanded="false" aria-controls="dateFilterPanel">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                        <span id="dateRangeLabel">01 Maret 2026 - 31 Maret 2026</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:12px;height:12px">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>

                    <div class="date-filter-panel" id="dateFilterPanel">
                        <div class="date-filter-title">Pilih Periode</div>
                        <div class="date-field">
                            <label for="dateStart">Tanggal Mulai</label>
                            <input type="date" id="dateStart" value="2026-03-01">
                        </div>
                        <div class="date-field">
                            <label for="dateEnd">Tanggal Selesai</label>
                            <input type="date" id="dateEnd" value="2026-03-31">
                        </div>
                        <div class="date-filter-actions">
                            <button type="button" id="resetDateFilter">Reset</button>
                            <button type="button" class="apply-date" id="applyDateFilter">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTICS -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon icon-red" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 17h5"/></svg>
                    </div>
                    <div>
                        <div class="stat-number">36</div>
                        <div class="stat-label">Safety Briefing</div>
                        <div class="stat-description">Kegiatan keselamatan</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h4M15 15l1.5 1.5L20 13"/></svg>
                    </div>
                    <div>
                        <div class="stat-number">36</div>
                        <div class="stat-label">Patroli / Inspeksi</div>
                        <div class="stat-description">Aktivitas pemeriksaan</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/><path d="M17 12v3M17 18h.01"/></svg>
                    </div>
                    <div>
                        <div class="stat-number">36</div>
                        <div class="stat-label">Laporan Bahaya</div>
                        <div class="stat-description">Pelaporan potensi bahaya</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="m12 3 10 18H2L12 3Z"/><path d="M12 9v5M12 17h.01"/></svg>
                    </div>
                    <div>
                        <div class="stat-number">36</div>
                        <div class="stat-label">Temuan</div>
                        <div class="stat-description">Hasil temuan inspeksi</div>
                    </div>
                </div>

            </div>

            <!-- MAIN PANELS -->
            <div class="content-grid">

                <!-- AGENDA -->
                <div class="panel">

                    <div class="panel-header">
                        <div class="panel-title">
                            <span>◉</span> Safety Briefing
                        </div>
                        <a href="#" class="panel-action">Lihat Semua</a>
                    </div>

                    <div class="agenda-tabs">
                        <div class="tab active">Jadwal Kegiatan</div>
                        <div class="tab">Safety Briefing</div>
                    </div>

                    <div class="calendar">

                        <div class="calendar-header">
                            <span>November 2026</span>
                            <span>‹ &nbsp; ›</span>
                        </div>

                        <div class="calendar-grid">
                            <div class="day">Min</div>
                            <div class="day">Sen</div>
                            <div class="day">Sel</div>
                            <div class="day">Rab</div>
                            <div class="day">Kam</div>
                            <div class="day">Jum</div>
                            <div class="day">Sab</div>

                            <div>1</div>
                            <div>2</div>
                            <div>3</div>
                            <div>4</div>
                            <div>5</div>
                            <div>6</div>
                            <div>7</div>

                            <div>8</div>
                            <div>9</div>
                            <div>10</div>
                            <div>11</div>
                            <div>12</div>
                            <div>13</div>
                            <div>14</div>

                            <div>15</div>
                            <div>16</div>
                            <div>17</div>
                            <div class="today">18</div>
                            <div>19</div>
                            <div>20</div>
                            <div>21</div>

                            <div>22</div>
                            <div>23</div>
                            <div>24</div>
                            <div>25</div>
                            <div>26</div>
                            <div>27</div>
                            <div>28</div>

                            <div>29</div>
                            <div>30</div>
                        </div>

                    </div>

                    <div class="agenda-note">
                        <strong>Informasi Agenda</strong>
                        <p>Jadwal kegiatan HSE akan ditampilkan pada bagian ini.</p>
                    </div>

                </div>

                <!-- REGISTRASI FASILITAS KEADAAN DARURAT -->
                <div class="panel">

                    <div class="panel-header">
                        <div class="panel-title">
                            <span>◈</span> Registrasi Fasilitas Keadaan Darurat
                        </div>
                        <a href="#" class="panel-action">Lihat Semua</a>
                    </div>

                    <div class="facility-summary-grid">
                        <div class="facility-summary-card">
                            <div class="facility-icon">▣</div>
                            <div class="facility-name">APAR</div>
                            <strong>155</strong>
                            <small><i class="dot green"></i> Terdata</small>
                        </div>
                        <div class="facility-summary-card">
                            <div class="facility-icon">◉</div>
                            <div class="facility-name">Hydrant</div>
                            <strong>155</strong>
                            <small><i class="dot green"></i> Terdata</small>
                        </div>
                        <div class="facility-summary-card">
                            <div class="facility-icon">✚</div>
                            <div class="facility-name">P3K</div>
                            <strong>155</strong>
                            <small><i class="dot green"></i> Terdata</small>
                        </div>
                        <div class="facility-summary-card">
                            <div class="facility-icon">⚠</div>
                            <div class="facility-name">Alarm Darurat</div>
                            <strong>155</strong>
                            <small><i class="dot green"></i> Terdata</small>
                        </div>
                        <div class="facility-summary-card">
                            <div class="facility-icon">♧</div>
                            <div class="facility-name">Eyewash</div>
                            <strong>155</strong>
                            <small><i class="dot green"></i> Terdata</small>
                        </div>
                    </div>

                    <div class="facility-table-wrap">
                        <div class="facility-table-title">Jadwal Inspeksi Fasilitas</div>
                        <table class="facility-table">
                            <thead>
                                <tr>
                                    <th>Fasilitas</th>
                                    <th>Lokasi</th>
                                    <th>Jadwal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>APAR</td>
                                    <td>Workshop</td>
                                    <td>Mar 2026</td>
                                    <td><span class="table-status">Sesuai</span></td>
                                </tr>
                                <tr>
                                    <td>Hydrant</td>
                                    <td>Gedung Produksi</td>
                                    <td>Mar 2026</td>
                                    <td><span class="table-status">Sesuai</span></td>
                                </tr>
                                <tr>
                                    <td>P3K</td>
                                    <td>Area Kerja</td>
                                    <td>Mar 2026</td>
                                    <td><span class="table-status">Sesuai</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- CHART -->
                <div class="panel chart-panel">

                    <div class="panel-header">
                        <div class="panel-title">
                            <span>▥</span> Patroli
                        </div>
                        <a href="#" class="panel-action">Detail</a>
                    </div>

                    <div class="chart-tabs">
                        <div class="chart-tab active">5R Perkantoran</div>
                        <div class="chart-tab">5R Workshop</div>
                        <div class="chart-tab">K3LH</div>
                    </div>

                    <div class="chart-summary">
                        <span>Tren Temuan Patroli Bulanan</span>
                        <span>Data contoh</span>
                    </div>

                    <div class="chart-area">

                        <div class="bar-group">
                            <div class="bar one" style="height:40%"></div>
                            <div class="bar two" style="height:65%"></div>
                            <div class="bar three" style="height:30%"></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar one" style="height:55%"></div>
                            <div class="bar two" style="height:45%"></div>
                            <div class="bar three" style="height:70%"></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar one" style="height:75%"></div>
                            <div class="bar two" style="height:55%"></div>
                            <div class="bar three" style="height:45%"></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar one" style="height:45%"></div>
                            <div class="bar two" style="height:80%"></div>
                            <div class="bar three" style="height:60%"></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar one" style="height:65%"></div>
                            <div class="bar two" style="height:40%"></div>
                            <div class="bar three" style="height:85%"></div>
                        </div>

                        <div class="bar-group">
                            <div class="bar one" style="height:80%"></div>
                            <div class="bar two" style="height:60%"></div>
                            <div class="bar three" style="height:50%"></div>
                        </div>

                    </div>

                    <div class="chart-labels">
                        <span>Jan</span>
                        <span>Feb</span>
                        <span>Mar</span>
                        <span>Apr</span>
                        <span>Mei</span>
                        <span>Jun</span>
                    </div>

                </div>

            </div>

            <!-- BOTTOM PANEL -->
            <div class="bottom-panel">

                <div class="bottom-header">
                    <div class="bottom-title">
                        <span>◇</span> Hasil Penilaian 5R
                    </div>

                    <div class="bottom-tabs">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>

                <div class="empty-state">
                    Ringkasan hasil penilaian akan ditampilkan di sini.
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer">
            © 2026 | PT Industri Kereta Api (Persero)
        </footer>

    </main>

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
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            button.setAttribute('aria-expanded', String(!shouldCollapse));
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (window.innerWidth <= 760) toggleSidebar(false);
        }
    });

    document.querySelectorAll('.sidebar .menu-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 760) toggleSidebar(false);
        });
    });

    window.addEventListener('resize', function () {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const button = document.querySelector('.hamburger');

        if (window.innerWidth > 760) {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            button.setAttribute('aria-expanded', String(!sidebar.classList.contains('collapsed')));
        } else {
            sidebar.classList.remove('collapsed');
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
            button.setAttribute('aria-expanded', 'false');
        }
    });

    // Filter rentang tanggal pada header dashboard.
    (function () {
        const toggle = document.getElementById('dateFilterToggle');
        const panel = document.getElementById('dateFilterPanel');
        const start = document.getElementById('dateStart');
        const end = document.getElementById('dateEnd');
        const label = document.getElementById('dateRangeLabel');
        const apply = document.getElementById('applyDateFilter');
        const reset = document.getElementById('resetDateFilter');

        if (!toggle || !panel || !start || !end || !label || !apply || !reset) return;

        const defaultStart = '2026-03-01';
        const defaultEnd = '2026-03-31';

        function formatDate(value) {
            if (!value) return '';
            const [year, month, day] = value.split('-').map(Number);
            return new Intl.DateTimeFormat('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            }).format(new Date(year, month - 1, day));
        }

        function closeDatePanel() {
            panel.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            const opened = panel.classList.toggle('show');
            toggle.setAttribute('aria-expanded', String(opened));
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        apply.addEventListener('click', function () {
            if (!start.value || !end.value) {
                alert('Silakan pilih tanggal mulai dan tanggal selesai.');
                return;
            }

            if (start.value > end.value) {
                alert('Tanggal mulai tidak boleh melewati tanggal selesai.');
                return;
            }

            label.textContent = formatDate(start.value) + ' - ' + formatDate(end.value);
            closeDatePanel();
        });

        reset.addEventListener('click', function () {
            start.value = defaultStart;
            end.value = defaultEnd;
            label.textContent = formatDate(defaultStart) + ' - ' + formatDate(defaultEnd);
            closeDatePanel();
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.date-filter')) closeDatePanel();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeDatePanel();
        });
    })();

</script>

</body>
</html>
