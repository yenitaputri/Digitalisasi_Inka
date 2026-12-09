<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Briefing | Digitalisasi HSE INKA</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        :root{--navy:#174f78;--navy-dark:#123f62;--red:#c51f16;--red-dark:#a9160e;--bg:#f4f5f7;--line:#e6e8ed;--muted:#8993a1;--text:#263445}
        body{font-family:Arial,Helvetica,sans-serif;background:#edf0f7;color:var(--text);font-size:13px}
        button,input,select{font:inherit}
        .dashboard{display:flex;min-height:100vh;padding:10px}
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
            color: var(--navy);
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

        /* Submenu Patroli / Inspeksi tetap terlihat di semua halaman admin */
        .patrol-toggle {
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }
        .patrol-toggle.active {
            background: var(--red);
            color: #fff;
            font-weight: bold;
        }
        .patrol-chevron {
            width: 13px;
            height: 13px;
            margin-left: auto;
            flex: 0 0 13px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .2s ease;
        }
        .patrol-toggle[aria-expanded="false"] .patrol-chevron {
            transform: rotate(-90deg);
        }
        .patrol-submenu {
            display: flex;
            flex-direction: column;
            gap: 1px;
            padding: 2px 0 8px 35px;
        }
        .patrol-submenu a {
            display: block;
            padding: 9px 8px;
            border-radius: 5px;
            color: #566273;
            text-decoration: none;
            font-size: 11px;
            line-height: 1.2;
        }
        .patrol-submenu a:hover {
            background: #f2f5f9;
            color: var(--navy);
        }
        .patrol-submenu[hidden] { display: none; }

        .menu-link:focus-visible, .logout:focus-visible, .hamburger:focus-visible {
            outline: 3px solid rgba(197, 31, 22, .22); outline-offset: 2px;
        }

        .sidebar-bottom {
            padding: 15px 10px;
            border-top: 1px solid var(--line);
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

        .main-content{flex:1;min-width:0;background:#fff;border:1px solid #dfe4eb;display:flex;flex-direction:column}
        .topbar{height:57px;padding:0 25px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line);background:#fff}
        .topbar-left{display:flex;align-items:center;gap:13px}
        .hamburger{color:#657182;display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:0;border-radius:7px;background:transparent;cursor:pointer}
        .hamburger:hover{background:#f1f5f9;color:var(--navy)}
        .hamburger svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round}
        .topbar-title{font-weight:bold;font-size:13px;color:#303b49}
        .topbar-right{display:flex;align-items:center;gap:12px;color:#6e7886;font-size:11px}
        .admin-profile{display:flex;align-items:center;gap:8px;padding-left:12px;border-left:1px solid var(--line)}
        .profile-avatar{width:29px;height:29px;border-radius:50%;background:#e9eff5;color:var(--navy);display:flex;justify-content:center;align-items:center;font-weight:bold}
        .page-content{padding:23px 25px;flex:1;background:#fafbfc;min-width:0}
        .page-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:74px;margin-bottom:16px;padding:13px 15px;background:#fff;border:1px solid var(--line);border-radius:9px;box-shadow:0 2px 5px rgba(0,0,0,.025)}
        .page-heading h1{font-size:20px;color:var(--red);font-weight:700;line-height:1.4;margin:0}
        .filter-group{display:flex;align-items:center;gap:8px}
        .filter-button{height:30px;padding:0 9px;border:1px solid #e4e6ea;border-radius:6px;background:#fff;color:#687486;font-size:10px;display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
        .filter-button svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:1.6}
        .filter-button .chevron{width:9px;height:9px;color:#8993a1;stroke:#8993a1}
        .content-card{background:#fff;border:1px solid var(--line);border-radius:9px;padding:12px 11px 9px;box-shadow:0 2px 5px rgba(0,0,0,.025);min-width:0}
        .toolbar{display:flex;align-items:center;gap:8px;min-height:42px;padding:0 0 8px;border-bottom:1px solid var(--line)}
        .tabs{display:flex;align-items:center;gap:25px;flex:1;min-width:0;overflow-x:auto;scrollbar-width:none}
        .tabs::-webkit-scrollbar{display:none}
        .tab{height:34px;display:inline-flex;align-items:center;position:relative;white-space:nowrap;text-decoration:none;color:#171717;font-size:11px;padding:0 9px;border:1px solid transparent;border-radius:5px 5px 0 0}
        .tab.active{border-color:var(--line);border-bottom-color:#fff;background:#fff;color:var(--red);font-weight:600}.tab.active:after{content:"";position:absolute;bottom:-1px;left:0;right:0;height:2px;background:var(--red)}
        .toolbar-actions{display:flex;align-items:center;gap:8px}
        .search-box{height:29px;width:205px;min-width:205px;background:#f5f5f6;border-radius:6px;display:flex;align-items:center;padding:0 8px;gap:6px}
        .search-box input{width:100%;border:0;outline:0;background:transparent;font-size:9px;color:#4c5663;min-width:0}
        .search-box input::placeholder{color:#8a9099}
        .search-box svg{width:13px;height:13px;stroke:#7d8794;fill:none;stroke-width:1.8;flex:0 0 auto}
        .add-button{height:29px;padding:0 10px;border:0;border-radius:6px;background:var(--red);color:#fff;font-size:10px;display:inline-flex;align-items:center;gap:5px;white-space:nowrap;text-decoration:none}
        .add-button:hover{background:var(--red-dark)}
        .add-button svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:1.8}
        .table-controls{display:flex;align-items:center;gap:7px;padding:8px 2px 9px;color:#777;font-size:10px}
        .table-controls select{border:1px solid #dfe2e7;border-radius:4px;padding:3px 5px;background:#fff;color:#555;font-size:10px}
        .table-wrap{width:100%;overflow-x:auto}
        table{width:100%;table-layout:fixed;border-collapse:separate;border-spacing:0;min-width:980px;font-size:9px;color:#171717}
        thead th{
    height:27px;
    background:#fafafa;
    border-top:1px solid #bfc2c7;
    border-bottom:1px solid #bfc2c7;
    text-align:center;
    vertical-align:middle;
    padding:0 3px;
    font-size:10px;
    font-weight:500;
    white-space:nowrap;
}
        thead th:nth-child(1), tbody td:nth-child(1){width:5%}
        thead th:nth-child(2), tbody td:nth-child(2){width:19%}
        thead th:nth-child(3), tbody td:nth-child(3){width:12%}
        thead th:nth-child(4), tbody td:nth-child(4){width:12%}
        thead th:nth-child(5), tbody td:nth-child(5){width:10%}
        thead th:nth-child(6), tbody td:nth-child(6){width:14%}
        thead th:nth-child(7), tbody td:nth-child(7){width:10%}
        thead th:nth-child(8), tbody td:nth-child(8){width:9%}
        thead th:nth-child(9), tbody td:nth-child(9){width:9%}
        thead th:first-child{border-left:1px solid #bfc2c7}
        thead th:last-child{border-right:1px solid #bfc2c7}
        tbody td{height:36px;padding:5px 4px;vertical-align:middle;text-align:center;background:#fff;border-bottom:1px solid #eceef2;line-height:1.45}
        tbody tr:first-child td{padding-top:8px}
        tbody tr td:first-child{border-radius:9px 0 0 9px}
        tbody tr td:last-child{border-radius:0 9px 9px 0}
        .number-cell{width:38px;text-align:center}
        .activity-cell{min-width:0;max-width:none;overflow-wrap:break-word}
        .status{display:inline-block;padding:3px 7px;border-radius:10px;font-size:9px;white-space:nowrap}
        .status.done{background:#d9f7b5;color:#4eaf28}
        .status.reschedule{background:#fff0b8;color:#d49a00}
        .status.scheduled{background:#c9f2f7;color:#2697a8}
        .actions{display:flex;align-items:center;justify-content:center;gap:7px;white-space:nowrap}
        .action-icon{width:15px;height:15px;display:inline-flex;align-items:center;justify-content:center;color:#1684c7;text-decoration:none}
        .action-icon svg{width:15px;height:15px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .action-icon.view{color:#9aa1a9}
        .action-icon.delete{color:#d62a20}
        .pagination{display:flex;justify-content:flex-end;align-items:center;gap:4px;padding:8px 0 0}
        .pagination button{height:19px;min-width:18px;padding:0 5px;border:1px solid #e6e8ed;border-radius:3px;background:#fff;color:#7d8794;font-size:8px}
        .pagination button.current{background:#168bd0;border-color:#168bd0;color:#fff}
        .footer{padding:15px;text-align:center;font-size:10px;color:#a1a7af;border-top:1px solid var(--line);background:#fff}
        .sidebar-overlay{display:none}
        @media(max-width:1050px){.toolbar{flex-wrap:wrap}.tabs{flex-basis:100%;order:1}.toolbar-actions{width:100%;justify-content:flex-end;order:2}.content-card{padding:9px}.page-content{padding:18px}}
        @media(max-width:760px){
            .dashboard{padding:0;min-height:100vh}
            .sidebar{position:fixed;top:0;bottom:0;left:0;width:min(280px,84vw);flex:0 0 min(280px,84vw);z-index:1001;transform:translateX(-105%);transition:transform .25s;box-shadow:8px 0 25px rgba(20,40,60,.14);overflow-y:auto}
            .sidebar.open{transform:translateX(0)}
            .sidebar-overlay.show{display:block;position:fixed;inset:0;background:rgba(20,32,46,.42);z-index:1000}
            .main-content{width:100%;min-height:100vh;border:0}
            .topbar{height:55px;padding:0 13px;position:sticky;top:0;z-index:20}
            .topbar-right{display:none}
            .topbar-title{font-size:12px}
            .page-content{padding:16px 11px}
            .page-heading{align-items:flex-start;flex-direction:column;justify-content:center;min-height:74px;margin-bottom:15px;padding:12px}
            .filter-group{width:100%;flex-wrap:wrap}
            .filter-button{font-size:9px}
            .toolbar{gap:8px}
            .tabs{gap:19px}
            .toolbar-actions{justify-content:stretch}
            .search-box{flex:1;width:auto;min-width:0}
            .add-button{font-size:9px;padding:0 8px}
            .content-card{padding:8px}
        }
        @media(max-width:390px){.tabs{gap:14px}.tab{font-size:10px}.filter-group{gap:5px}.filter-button{padding:0 7px}}

        /* Modal Tambah Safety Briefing */
        .modal-overlay{display:none;position:fixed;inset:0;z-index:2000;background:rgba(25,30,38,.22);align-items:center;justify-content:center;padding:18px}
        .modal-overlay.show{display:flex}
        .agenda-modal{width:min(590px,100%);max-height:calc(100vh - 40px);overflow-y:auto;background:#fff;border-radius:12px;box-shadow:0 14px 45px rgba(20,30,45,.18);padding:22px 25px 20px}
        .modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:17px}
        .modal-title{font-size:19px;font-weight:700;color:#111827}
        .modal-close{border:0;background:transparent;color:#111;font-size:29px;line-height:1;cursor:pointer;padding:0 1px}
        .modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px 32px}
        .modal-field{display:flex;flex-direction:column;gap:6px;min-width:0}
        .modal-field.full{grid-column:1/-1}
        .modal-field label{font-size:11px;color:#171717;font-weight:500}
        .modal-field input,.modal-field select,.modal-field textarea{width:100%;height:34px;border:1px solid #c9c9c9;border-radius:5px;padding:5px 10px;background:#fff;color:#333;font-family:Arial,Helvetica,sans-serif;font-size:11px;outline:none}
        .modal-field input:focus,.modal-field select:focus,.modal-field textarea:focus{border-color:#8da8c0;box-shadow:0 0 0 2px rgba(23,79,120,.08)}
        .modal-field input::placeholder,.modal-field textarea::placeholder{color:#b0b0b0}
        .modal-field textarea{height:68px;resize:vertical;padding:9px 10px}
        .modal-actions{display:flex;justify-content:flex-end;gap:12px;margin-top:19px}
        .modal-btn{height:34px;min-width:88px;border-radius:9px;font-size:11px;cursor:pointer}
        .modal-btn.cancel{background:#eee;border:1px solid #c7c7c7;color:#111}
        .modal-btn.save{background:#27c65b;border:1px solid #27c65b;color:#fff;font-weight:600}
        @media(max-width:520px){.agenda-modal{padding:16px;width:100%}.modal-grid{grid-template-columns:1fr;gap:12px}.modal-field.full{grid-column:auto}.modal-field input,.modal-field select{height:38px;font-size:12px}.modal-field label{font-size:11px}.modal-field textarea{height:76px;font-size:12px}.modal-title{font-size:17px}.modal-actions{gap:9px}.modal-btn{height:38px}}


        /* Modal Detail Agenda */
        .detail-modal-overlay{display:none;position:fixed;inset:0;z-index:2100;background:rgba(25,30,38,.22);align-items:center;justify-content:center;padding:18px}
        .detail-modal-overlay.show{display:flex}
        .detail-modal{width:min(760px,96vw);max-height:calc(100vh - 40px);overflow-y:auto;background:#fff;border-radius:12px;box-shadow:0 14px 45px rgba(20,30,45,.18);padding:25px 30px 30px}
        .detail-modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .detail-modal-title{font-size:22px;font-weight:700;color:#111827}
        .detail-modal-close{border:0;background:transparent;color:#111;font-size:34px;line-height:1;cursor:pointer;padding:0 2px}
        .detail-list{display:flex;flex-direction:column}
        .detail-row{display:grid;grid-template-columns:125px 20px 1fr;align-items:start;gap:7px;min-height:38px;padding:9px 0;border-bottom:1px solid #999;font-size:13px;color:#101d46;line-height:1.55}
        .detail-label{font-weight:600}
        .detail-separator{text-align:center;font-weight:600}
        .detail-value{font-weight:500;overflow-wrap:anywhere}
        @media(max-width:600px){
            .detail-modal{padding:18px;width:100%}
            .detail-modal-title{font-size:18px}
            .detail-modal-close{font-size:30px}
            .detail-row{grid-template-columns:105px 15px 1fr;font-size:11px;min-height:33px;padding:7px 0}
        }


        /* Modal Edit Safety Briefing */
        .edit-modal-overlay{display:none;position:fixed;inset:0;z-index:2200;background:rgba(25,30,38,.22);align-items:center;justify-content:center;padding:20px}
        .edit-modal-overlay.show{display:flex}
        .edit-modal{width:min(760px,96vw);max-height:calc(100vh - 40px);overflow-y:auto;background:#fff;border-radius:12px;box-shadow:0 14px 45px rgba(20,30,45,.2);padding:22px 26px 18px}
        .edit-modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .edit-modal-title{font-size:19px;font-weight:700;color:#111}
        .edit-modal-close{border:0;background:transparent;color:#111;font-size:30px;line-height:1;cursor:pointer}
        .edit-modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px 42px}
        .edit-field{display:flex;flex-direction:column;gap:5px;min-width:0}
        .edit-field.full{grid-column:1/-1}
        .edit-field label{font-size:12px;color:#171717;font-weight:500}
        .edit-field input,.edit-field select,.edit-field textarea{width:100%;height:34px;border:1px solid #c9c9c9;border-radius:5px;padding:5px 9px;background:#fff;color:#222;font-family:Arial,Helvetica,sans-serif;font-size:12px;outline:none}
        .edit-field input:focus,.edit-field select:focus,.edit-field textarea:focus{border-color:#8da8c0;box-shadow:0 0 0 2px rgba(23,79,120,.08)}
        .edit-field textarea{height:65px;resize:vertical;padding:8px 9px}
        .edit-confirm{display:flex;align-items:center;gap:10px;margin-top:12px;padding:8px 11px;background:#ffeb00;border-radius:6px;color:#a71912;min-height:50px}
        .edit-confirm-icon{width:30px;height:30px;flex:0 0 30px;border-radius:50%;background:#c51f16;color:#ffeb00;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800}
        .edit-confirm-text{display:flex;flex-direction:column;gap:2px;flex:1;min-width:0}
        .edit-confirm-text strong{font-size:13px;line-height:1.2}
        .edit-confirm-text span{font-size:10px;line-height:1.25;color:#222}
        .edit-confirm-actions{display:flex;align-items:center;gap:6px;flex:0 0 auto}
        .edit-confirm-actions button{border:0;border-radius:5px;padding:5px 13px;font-size:11px;font-weight:600;cursor:pointer;color:#fff;white-space:nowrap}
        .edit-cancel{background:#bd2119}
        .edit-submit{background:#20a83b}
        @media(max-width:600px){
            .edit-modal{padding:17px;width:100%}
            .edit-modal-grid{grid-template-columns:1fr;gap:10px}
            .edit-field.full{grid-column:auto}
            .edit-field label{font-size:11px}
            .edit-field input,.edit-field select{height:36px;font-size:12px}
            .edit-field textarea{height:65px;font-size:12px}
            .edit-confirm{flex-wrap:wrap}
            .edit-confirm-actions{width:100%;justify-content:flex-end}
        }


        /* Modal Konfirmasi Hapus Agenda */
        .delete-modal-overlay{display:none;position:fixed;inset:0;z-index:2300;background:rgba(25,30,38,.30);align-items:center;justify-content:center;padding:18px}
        .delete-modal-overlay.show{display:flex}
        .delete-modal{width:min(500px,94vw);background:#fff;border-radius:14px;padding:40px 38px 36px;box-shadow:0 14px 45px rgba(20,30,45,.22);text-align:center}
        .delete-modal-icon{width:76px;height:76px;margin:0 auto 24px;color:#b7190f;display:flex;align-items:center;justify-content:center}
        .delete-modal-icon svg{width:72px;height:72px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
        .delete-modal-question{font-size:20px;line-height:1.5;font-weight:700;color:#111;margin:0 auto 30px;max-width:390px}
        .delete-modal-actions{display:flex;justify-content:center;align-items:center;gap:22px}
        .delete-modal-actions button{min-width:112px;height:44px;padding:0 22px;border:0;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer}
        .delete-modal-cancel{background:#eee;border:1px solid #d3d3d3!important;color:#222}
        .delete-modal-confirm{background:#b7190f;color:#fff}
        .delete-modal-confirm:hover{background:#98140c}
        @media(max-width:520px){.delete-modal{padding:30px 20px 26px}.delete-modal-icon{width:62px;height:62px;margin-bottom:18px}.delete-modal-icon svg{width:60px;height:60px}.delete-modal-question{font-size:17px;margin-bottom:22px}.delete-modal-actions{gap:12px}.delete-modal-actions button{min-width:96px;height:40px;font-size:12px}}

    </style>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>
<div class="dashboard">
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
                <span class="menu-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                    </svg>
                </span>
                <span class="menu-text">Beranda</span>
            </a>

            <a href="{{ route('admin.safety-briefing') }}" class="menu-link active">
    <span class="menu-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
    </span>
    <span class="menu-text">Safety Briefing</span>
</a>

<button type="button"
                    class="menu-link patrol-toggle"
                    id="patrolMenuToggle"
                    aria-expanded="false"
                    aria-controls="patrolSubmenu"
                    onclick="togglePatrolSubmenu()">
                <span class="menu-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                        <rect x="9" y="3" width="6" height="4" rx="1"/>
                        <path d="m8 13 2 2 5-5"/>
                    </svg>
                </span>
                <span class="menu-text">Patroli / Inspeksi</span>
                <svg class="patrol-chevron" id="patrolChevron" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m7 10 5 5 5-5"/>
                </svg>
            </button>

            <div class="patrol-submenu" id="patrolSubmenu" hidden>
                <a href="{{ route('admin.patroli.index') }}">5R Perkantoran</a>
                <a href="{{ route('admin.patroli.index') }}">5R Workshop / Gudang</a>
                <a href="{{ route('admin.patroli.index') }}">K3LH</a>
                <a href="{{ route('admin.patroli.index') }}">P3K</a>
                <a href="{{ route('admin.patroli.index') }}">APAR</a>
                <a href="{{ route('admin.patroli.index') }}">Alarm Darurat</a>
                <a href="{{ route('admin.patroli.index') }}">Eyewash</a>
                <a href="{{ route('admin.patroli.index') }}">Hydrant</a>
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

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="hamburger" aria-label="Buka menu" aria-expanded="false" onclick="toggleSidebar()">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="topbar-title">HSE Internal Performance</span>
            </div>
            <div class="topbar-right">
                <span>PT Industri Kereta Api (Persero)</span>
                <div class="admin-profile"><div class="profile-avatar">A</div><span>Admin</span></div>
            </div>
        </header>

        <section class="page-content">
            <div class="page-heading">
                <h1>Safety Briefing</h1>
                <div class="filter-group">
                    <button type="button" class="filter-button" id="dateFilterButton">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                        <span id="dateRangeText">01 Maret 2026 - 31 Maret 2026</span>
                        <svg class="chevron" viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg>
                    </button>
                </div>
            </div>

            <div class="content-card">
                <div class="toolbar">
                    <div class="tabs" role="tablist" aria-label="Status Safety Briefing">
                        <a href="#" class="tab active" data-status="all">Semua Safety Briefing</a>
                        <a href="#" class="tab" data-status="scheduled">Terjadwal</a>
                        <a href="#" class="tab" data-status="reschedule">Reschedule</a>
                        <a href="#" class="tab" data-status="done">Terlaksana</a>
                    </div>
                    <div class="toolbar-actions">
                        <label class="search-box">
                            <input type="search" id="agendaSearch" placeholder="Cari kegiatan, petugas, lokasi...">
                            <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        </label>
                        <button type="button" class="add-button" id="openAgendaModal">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                            Tambah Safety Briefing
                        </button>
                    </div>
                </div>

                <div class="table-controls">
                    <span>Tampilkan</span>
                    <select id="pageSize" aria-label="Jumlah data per halaman">
                        <option>5</option><option selected>10</option><option>25</option><option>50</option>
                    </select>
                    <span>data</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="number-cell">No</th>
                                <th>Nama Kegiatan</th>
                                <th>Petugas 1</th>
                                <th>Petugas 2</th>
                                <th>Lokasi</th>
                                <th>Divisi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                       
<tbody id="agendaTableBody">
    @forelse($agendas as $i => $agenda)
        @php
            $statusClass = match($agenda->status) {
                'Terlaksana' => 'done',
                'Reschedule' => 'reschedule',
                default => 'scheduled',
            };
        @endphp

        <tr data-status="{{ $statusClass }}">
            <td class="number-cell">{{ $i + 1 }}.</td>
            <td class="activity-cell">{{ $agenda->nama_kegiatan }}</td>
            <td>{{ $agenda->petugas_1 }}</td>
            <td>{{ $agenda->petugas_2 ?? '-' }}</td>
            <td>{{ $agenda->lokasi }}</td>
            <td>{{ $agenda->divisi }}</td>
            <td>{{ $agenda->tanggal->format('d-m-Y') }}</td>
            <td>
                <span class="status {{ $statusClass }}">
                    {{ $agenda->status }}
                </span>
            </td>
            <td>
            <div class="actions">

{{-- Edit --}}
<a href="#"
   class="action-icon"
   title="Edit Safety Briefing"
   onclick="showEditAgenda(event, this)"
   data-update-url="{{ route('admin.safety-briefing.update', $agenda->id) }}"
   data-nama="{{ $agenda->nama_kegiatan }}"
   data-divisi="{{ $agenda->divisi }}"
   data-petugas1="{{ $agenda->petugas_1 }}"
   data-petugas2="{{ $agenda->petugas_2 ?? '' }}"
   data-tanggal="{{ $agenda->tanggal->format('Y-m-d') }}"
   data-waktu="{{ substr($agenda->waktu, 0, 5) }}"
   data-lokasi="{{ $agenda->lokasi }}"
   data-status="{{ $agenda->status }}"
   data-deskripsi="{{ $agenda->deskripsi ?? '' }}">
    <svg viewBox="0 0 24 24">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
    </svg>
</a>

{{-- Detail --}}
<a href="#"
   class="action-icon view"
   title="Lihat Detail"
   onclick="showDetailAgenda(event, this)"
   data-nama="{{ $agenda->nama_kegiatan }}"
   data-petugas1="{{ $agenda->petugas_1 }}"
   data-petugas2="{{ $agenda->petugas_2 ?? '-' }}"
   data-lokasi="{{ $agenda->lokasi }}"
   data-divisi="{{ $agenda->divisi }}"
   data-tanggal="{{ $agenda->tanggal->format('d-m-Y') }}"
   data-waktu="{{ substr($agenda->waktu, 0, 5) }}"
   data-deskripsi="{{ $agenda->deskripsi ?? '-' }}"
   data-status="{{ $agenda->status }}">
    <svg viewBox="0 0 24 24">
        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</a>

{{-- Hapus --}}
<form action="{{ route('admin.safety-briefing.destroy', $agenda->id) }}"
      method="POST" class="delete-agenda-form">
    @csrf
    @method('DELETE')

    <button type="button" class="action-icon delete"
            title="Hapus"
            onclick="showDeleteAgenda(event, this)"
            style="border:0;background:none;cursor:pointer">
        <svg viewBox="0 0 24 24">
            <path d="M3 6h18M8 6V4h8v2m-9 0 1 15h8l1-15"/>
        </svg>
    </button>
</form>

</div>
            </td>
        </tr>
    @empty
        <tr id="agendaEmptyRow">
            <td colspan="9" style="text-align:center;padding:25px;color:#8993a1">
                Belum ada data Safety Briefing.
            </td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>

                <div class="pagination" aria-label="Navigasi halaman Safety Briefing"></div>
            </div>
        </section>
        <footer class="footer">© 2026 | PT Industri Kereta Api (Persero)</footer>
    </main>
</div>


<div class="modal-overlay" id="agendaModal" aria-hidden="true">
    <div class="agenda-modal" role="dialog" aria-modal="true" aria-labelledby="agendaModalTitle">
        <div class="modal-header">
            <h2 class="modal-title" id="agendaModalTitle">Tambah Safety Briefing</h2>
            <button type="button" class="modal-close" id="closeAgendaModal" aria-label="Tutup">&times;</button>
        </div>

        <form id="agendaModalForm"
      action="{{ route('admin.safety-briefing.store') }}"
      method="POST">
    @csrf
            <div class="modal-grid">
                <div class="modal-field">
                    <label for="modal_nama_kegiatan">Nama Kegiatan</label>
                    <input type="text" id="modal_nama_kegiatan" name="nama_kegiatan" placeholder="Masukkan kegiatan..." required>
                </div>

                <div class="modal-field">
                    <label for="modal_divisi">Divisi</label>
                    <input type="text" id="modal_divisi" name="divisi" placeholder="Masukkan Divisi" required>
                </div>

                <div class="modal-field">
                    <label for="modal_petugas_1">Petugas 1</label>
                    <input type="text" id="modal_petugas_1" name="petugas_1" placeholder="Ketik Petugas" required>
                </div>

                <div class="modal-field">
                    <label for="modal_tanggal">Tanggal</label>
                    <input type="date" id="modal_tanggal" name="tanggal" required>
                </div>

                <div class="modal-field">
                    <label for="modal_petugas_2">Petugas 2</label>
                    <input type="text" id="modal_petugas_2" name="petugas_2" placeholder="Ketik Petugas">
                </div>

                <div class="modal-field">
                    <label for="modal_waktu">Waktu</label>
                    <input type="time" id="modal_waktu" name="waktu" value="00:00" required>
                </div>

                <div class="modal-field">
                    <label for="modal_lokasi">Lokasi</label>
                    <input type="text" id="modal_lokasi" name="lokasi" placeholder="Ketik Lokasi..." required>
                </div>

                <div class="modal-field">
                    <label for="modal_status">Status</label>
                    <select id="modal_status" name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Reschedule">Reschedule</option>
                        <option value="Terlaksana">Terlaksana</option>
                    </select>
                </div>

                <div class="modal-field full">
                    <label for="modal_deskripsi">Deskripsi / Ket</label>
                    <textarea id="modal_deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi..."></textarea>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="modal-btn cancel" id="cancelAgendaModal">Batal</button>
                <button type="submit" class="modal-btn save">Simpan</button>
            </div>
        </form>
    </div>
</div>


<!-- Modal Edit Safety Briefing -->
<div class="edit-modal-overlay" id="editAgendaModal" aria-hidden="true">
    <div class="edit-modal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
        <div class="edit-modal-header">
            <h2 class="edit-modal-title" id="editModalTitle">Edit Safety Briefing</h2>
            <button type="button" class="edit-modal-close" onclick="hideEditAgenda()" aria-label="Tutup">&times;</button>
        </div>

        <form id="editAgendaForm" method="POST">
            @csrf
            @method('PUT')

            <div class="edit-modal-grid">
                <div class="edit-field">
                    <label for="edit_nama_kegiatan">Nama Kegiatan</label>
                    <input type="text" id="edit_nama_kegiatan" name="nama_kegiatan" required>
                </div>
                <div class="edit-field">
                    <label for="edit_divisi">Divisi</label>
                    <input type="text" id="edit_divisi" name="divisi" required>
                </div>
                <div class="edit-field">
                    <label for="edit_petugas_1">Petugas 1</label>
                    <input type="text" id="edit_petugas_1" name="petugas_1" required>
                </div>
                <div class="edit-field">
                    <label for="edit_tanggal">Tanggal</label>
                    <input type="date" id="edit_tanggal" name="tanggal" required>
                </div>
                <div class="edit-field">
                    <label for="edit_petugas_2">Petugas 2</label>
                    <input type="text" id="edit_petugas_2" name="petugas_2">
                </div>
                <div class="edit-field">
                    <label for="edit_waktu">Waktu</label>
                    <input type="time" id="edit_waktu" name="waktu" required>
                </div>
                <div class="edit-field">
                    <label for="edit_lokasi">Lokasi</label>
                    <input type="text" id="edit_lokasi" name="lokasi" required>
                </div>
                <div class="edit-field">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="status" required>
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Reschedule">Reschedule</option>
                        <option value="Terlaksana">Terlaksana</option>
                    </select>
                </div>
                <div class="edit-field full">
                    <label for="edit_deskripsi">Deskripsi / Ket</label>
                    <textarea id="edit_deskripsi" name="deskripsi"></textarea>
                </div>
            </div>

            <div class="edit-confirm">
                <div class="edit-confirm-icon">!</div>
                <div class="edit-confirm-text">
                    <strong>Apakah Anda yakin ingin menyimpan perubahan?</strong>
                    <span>Pastikan lagi data yang diinput sudah sesuai.</span>
                </div>
                <div class="edit-confirm-actions">
                    <button type="button" class="edit-cancel" onclick="hideEditAgenda()">Batal</button>
                    <button type="submit" class="edit-submit">Ya, Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Agenda -->
<div class="detail-modal-overlay" id="detailAgendaModal" aria-hidden="true">
    <div class="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
        <div class="detail-modal-header">
            <h2 class="detail-modal-title" id="detailModalTitle">Detail Safety Briefing</h2>
            <button type="button" class="detail-modal-close" onclick="hideDetailAgenda()" aria-label="Tutup">&times;</button>
        </div>
        <div class="detail-list">
            <div class="detail-row"><div class="detail-label">Nama Kegiatan</div><div class="detail-separator">:</div><div class="detail-value" id="detailNama"></div></div>
            <div class="detail-row"><div class="detail-label">Petugas 1</div><div class="detail-separator">:</div><div class="detail-value" id="detailPetugas1"></div></div>
            <div class="detail-row"><div class="detail-label">Petugas 2</div><div class="detail-separator">:</div><div class="detail-value" id="detailPetugas2"></div></div>
            <div class="detail-row"><div class="detail-label">Lokasi</div><div class="detail-separator">:</div><div class="detail-value" id="detailLokasi"></div></div>
            <div class="detail-row"><div class="detail-label">Divisi</div><div class="detail-separator">:</div><div class="detail-value" id="detailDivisi"></div></div>
            <div class="detail-row"><div class="detail-label">Tanggal</div><div class="detail-separator">:</div><div class="detail-value" id="detailTanggal"></div></div>
            <div class="detail-row"><div class="detail-label">Waktu</div><div class="detail-separator">:</div><div class="detail-value" id="detailWaktu"></div></div>
            <div class="detail-row"><div class="detail-label">Deskripsi / Ket</div><div class="detail-separator">:</div><div class="detail-value" id="detailDeskripsi"></div></div>
            <div class="detail-row"><div class="detail-label">Status</div><div class="detail-separator">:</div><div class="detail-value" id="detailStatus"></div></div>
        </div>
    </div>
</div>


<!-- Modal Konfirmasi Hapus Agenda -->
<div class="delete-modal-overlay" id="deleteAgendaModal" aria-hidden="true">
    <div class="delete-modal" role="dialog" aria-modal="true" aria-labelledby="deleteModalQuestion">
        <div class="delete-modal-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M4 7h16"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M5 7l1 14h12l1-14"/>
                <path d="M9 7V4h6v3"/>
                <path d="M3 4l18 2"/>
            </svg>
        </div>
        <h2 class="delete-modal-question" id="deleteModalQuestion">Apakah Anda yakin ingin menghapus data ini?</h2>
        <div class="delete-modal-actions">
            <button type="button" class="delete-modal-cancel" onclick="hideDeleteAgenda()">Tidak</button>
            <button type="button" class="delete-modal-confirm" id="confirmDeleteAgenda">Ya, hapus</button>
        </div>
    </div>
</div>

<script>

    // Modal Tambah Safety Briefing
    const agendaModal = document.getElementById('agendaModal');
    const openAgendaModal = document.getElementById('openAgendaModal');

    function showAgendaModal() {
        agendaModal.classList.add('show');
        agendaModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        document.getElementById('modal_nama_kegiatan').focus();
    }

    function hideAgendaModal() {
        agendaModal.classList.remove('show');
        agendaModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    openAgendaModal.addEventListener('click', showAgendaModal);
    document.getElementById('closeAgendaModal').addEventListener('click', hideAgendaModal);
    document.getElementById('cancelAgendaModal').addEventListener('click', hideAgendaModal);

    agendaModal.addEventListener('click', function(event) {
        if (event.target === agendaModal) hideAgendaModal();
    });

    document.addEventListener('click', e => {
    if (
        !e.target.closest('#dateFilterButton') &&
        !e.target.closest('#datePopover')
    ) {
        document.getElementById('datePopover')?.remove();
    }
});


    // Buka/tutup submenu Patroli / Inspeksi.
    function togglePatrolSubmenu() {
        const button = document.getElementById('patrolMenuToggle');
        const submenu = document.getElementById('patrolSubmenu');
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!isExpanded));
        submenu.hidden = isExpanded;
    }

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
        if (event.key === 'Escape' && window.innerWidth <= 760) {
            toggleSidebar(false);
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

    // Filter status, pencarian, jumlah data, dan pagination Safety Briefing.
    let activeStatus = 'all';
    let currentPage = 1;

    const agendaTableBody = document.getElementById('agendaTableBody');
    const agendaSearch = document.getElementById('agendaSearch');
    const pageSizeSelect = document.getElementById('pageSize');
    const paginationContainer = document.querySelector('.pagination');

    // Hanya mengambil baris agenda yang berasal dari database.
    const agendaRows = Array.from(
        agendaTableBody.querySelectorAll('tr[data-status]')
    );

    function getFilteredAgendaRows() {
        const query = agendaSearch.value.trim().toLowerCase();

        return agendaRows.filter(row => {
            const matchesStatus =
                activeStatus === 'all' || row.dataset.status === activeStatus;
            const matchesQuery =
                row.textContent.toLowerCase().includes(query);

            return matchesStatus && matchesQuery;
        });
    }

    function renderPagination(totalPages) {
        paginationContainer.innerHTML = '';

        function addPageButton(label, page, options = {}) {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.classList.add('current');

            if (!options.disabled) {
                button.addEventListener('click', () => {
                    currentPage = page;
                    renderAgendaTable();
                });
            }

            paginationContainer.appendChild(button);
        }

        addPageButton('Prev', Math.max(1, currentPage - 1), {
            disabled: currentPage === 1
        });

        if (totalPages > 0) {
            let pages = [];

            if (totalPages <= 5) {
                pages = Array.from({ length: totalPages }, (_, i) => i + 1);
            } else {
                let first = Math.max(1, currentPage - 2);
                let last = Math.min(totalPages, first + 4);
                first = Math.max(1, last - 4);

                pages = Array.from(
                    { length: last - first + 1 },
                    (_, i) => first + i
                );
            }

            pages.forEach(page => {
                addPageButton(String(page), page, {
                    current: page === currentPage
                });
            });

            if (totalPages > 5 && currentPage < totalPages - 2) {
                const dots = document.createElement('span');
                dots.textContent = '...';
                dots.style.cssText = 'padding:0 3px;color:#7d8794;font-size:9px';
                paginationContainer.appendChild(dots);

                addPageButton(String(totalPages), totalPages, {
                    current: currentPage === totalPages
                });
            }
        }

        addPageButton('Next', Math.min(totalPages || 1, currentPage + 1), {
            disabled: totalPages === 0 || currentPage >= totalPages
        });
    }

    function renderAgendaTable() {
        const filteredRows = getFilteredAgendaRows();
        const pageSize = Math.max(1, parseInt(pageSizeSelect.value, 10) || 10);
        const totalPages = Math.ceil(filteredRows.length / pageSize);

        if (totalPages === 0) {
            currentPage = 1;
        } else if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIndex = (currentPage - 1) * pageSize;
        const endIndex = startIndex + pageSize;

        // Sembunyikan seluruh baris terlebih dahulu.
        agendaRows.forEach(row => {
            row.style.display = 'none';
        });

        // Tampilkan hanya baris pada halaman aktif.
        filteredRows.slice(startIndex, endIndex).forEach((row, index) => {
            row.style.display = '';
            const numberCell = row.querySelector('.number-cell');
            if (numberCell) numberCell.textContent = (startIndex + index + 1) + '.';
        });

        // Tampilkan pesan jika hasil filter kosong.
        let emptyRow = document.getElementById('agendaEmptyRow');
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.id = 'agendaEmptyRow';
            emptyRow.innerHTML = `
                <td colspan="9" style="text-align:center;padding:25px;color:#8993a1">
                    Data Safety Briefing tidak ditemukan.
                </td>
            `;
            agendaTableBody.appendChild(emptyRow);
        }
        emptyRow.style.display = filteredRows.length === 0 ? '' : 'none';

        renderPagination(totalPages);
    }

    document.querySelectorAll('.tab[data-status]').forEach(tab => {
        tab.addEventListener('click', event => {
            event.preventDefault();

            document.querySelectorAll('.tab[data-status]').forEach(item => {
                item.classList.remove('active');
            });

            tab.classList.add('active');
            activeStatus = tab.dataset.status;
            currentPage = 1;
            renderAgendaTable();
        });
    });

    agendaSearch.addEventListener('input', () => {
        currentPage = 1;
        renderAgendaTable();
    });

    pageSizeSelect.addEventListener('change', () => {
        currentPage = 1;
        renderAgendaTable();
    });

    // Jalankan saat halaman pertama kali dibuka.
    renderAgendaTable();

    // Dropdown sederhana untuk rentang tanggal.
    const dateButton = document.getElementById('dateFilterButton');
    dateButton.addEventListener('click', () => {
        const existing = document.getElementById('datePopover');
        if (existing) { existing.remove(); return; }
        const pop = document.createElement('div');
        pop.id = 'datePopover';
        pop.style.cssText = 'position:absolute;z-index:80;right:18px;top:112px;background:white;border:1px solid #e3e6eb;border-radius:8px;padding:12px;box-shadow:0 10px 25px #1e2d4122;width:230px';
        pop.innerHTML = '<label style="display:block;font-size:10px;margin-bottom:5px">Tanggal mulai</label><input id="startDate" type="date" value="2026-03-01" style="width:100%;padding:6px;border:1px solid #ddd;border-radius:5px;margin-bottom:9px"><label style="display:block;font-size:10px;margin-bottom:5px">Tanggal selesai</label><input id="endDate" type="date" value="2026-03-31" style="width:100%;padding:6px;border:1px solid #ddd;border-radius:5px"><button id="applyDate" style="margin-top:10px;background:#c51f16;color:white;border:0;border-radius:5px;padding:7px 10px;font-size:10px;float:right">Terapkan</button><div style="clear:both"></div>';
        document.body.appendChild(pop);
        document.getElementById('applyDate').addEventListener('click', () => {
            const a = document.getElementById('startDate').value;
            const b = document.getElementById('endDate').value;
            if (!a || !b || a > b) { alert('Periksa kembali rentang tanggal.'); return; }
            const fmt = v => new Intl.DateTimeFormat('id-ID',{day:'2-digit',month:'long',year:'numeric'}).format(new Date(v+'T00:00:00'));
            document.getElementById('dateRangeText').textContent = fmt(a) + ' - ' + fmt(b);
            pop.remove();
        });
    });



    // Modal Edit Safety Briefing
    function showEditAgenda(event, element) {
        event.preventDefault();
        const data = element.dataset;
        const form = document.getElementById('editAgendaForm');

        form.action = data.updateUrl;
        document.getElementById('edit_nama_kegiatan').value = data.nama || '';
        document.getElementById('edit_divisi').value = data.divisi || '';
        document.getElementById('edit_petugas_1').value = data.petugas1 || '';
        document.getElementById('edit_petugas_2').value = data.petugas2 || '';
        document.getElementById('edit_tanggal').value = data.tanggal || '';
        document.getElementById('edit_waktu').value = data.waktu || '';
        document.getElementById('edit_lokasi').value = data.lokasi || '';
        document.getElementById('edit_status').value = data.status || 'Terjadwal';
        document.getElementById('edit_deskripsi').value = data.deskripsi || '';

        const modal = document.getElementById('editAgendaModal');
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideEditAgenda() {
        const modal = document.getElementById('editAgendaModal');
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.getElementById('editAgendaModal').addEventListener('click', function(event) {
        if (event.target === this) hideEditAgenda();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' &&
            document.getElementById('editAgendaModal').classList.contains('show')) {
            hideEditAgenda();
        }
    });

    // Modal Detail Agenda
    function showDetailAgenda(event, element) {
        event.preventDefault();
        const data = element.dataset;

        document.getElementById('detailNama').textContent = data.nama || '-';
        document.getElementById('detailPetugas1').textContent = data.petugas1 || '-';
        document.getElementById('detailPetugas2').textContent = data.petugas2 || '-';
        document.getElementById('detailLokasi').textContent = data.lokasi || '-';
        document.getElementById('detailDivisi').textContent = data.divisi || '-';
        document.getElementById('detailTanggal').textContent = data.tanggal || '-';
        document.getElementById('detailWaktu').textContent = data.waktu || '-';
        document.getElementById('detailDeskripsi').textContent = data.deskripsi || '-';
        document.getElementById('detailStatus').textContent = data.status || '-';

        const modal = document.getElementById('detailAgendaModal');
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideDetailAgenda() {
        const modal = document.getElementById('detailAgendaModal');
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.getElementById('detailAgendaModal').addEventListener('click', function(event) {
        if (event.target === this) hideDetailAgenda();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' &&
            document.getElementById('detailAgendaModal').classList.contains('show')) {
            hideDetailAgenda();
        }
    });



    // Modal konfirmasi hapus agenda
    let deleteAgendaForm = null;

    function showDeleteAgenda(event, button) {
        event.preventDefault();
        deleteAgendaForm = button.closest('form');
        const modal = document.getElementById('deleteAgendaModal');
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideDeleteAgenda() {
        const modal = document.getElementById('deleteAgendaModal');
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        deleteAgendaForm = null;
    }

    document.getElementById('confirmDeleteAgenda').addEventListener('click', function() {
        if (deleteAgendaForm) {
            deleteAgendaForm.submit();
        }
    });

    document.getElementById('deleteAgendaModal').addEventListener('click', function(event) {
        if (event.target === this) hideDeleteAgenda();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' &&
            document.getElementById('deleteAgendaModal').classList.contains('show')) {
            hideDeleteAgenda();
        }
    });

</script>
</body>
</html>
