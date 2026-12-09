
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Patroli | Digitalisasi HSE INKA</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy: #174f78;
            --red: #c51f16;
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

        .dashboard { display: flex; min-height: 100vh; padding: 10px; }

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
        }

        .menu-link:hover { background: #f2f5f9; color: var(--navy); }
        .menu-link.active { background: var(--red); color: #fff; font-weight: bold; }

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
            transition: transform .2s;
        }

        .patroli-menu.open .menu-chevron { transform: rotate(180deg); }

        .patroli-submenu { display: none; padding: 3px 0 5px 29px; }
        .patroli-menu.open .patroli-submenu { display: block; }

        .patroli-submenu-link {
            display: block;
            padding: 8px 10px;
            margin: 2px 0;
            border-radius: 6px;
            color: #657182;
            text-decoration: none;
            font-size: 11px;
        }

        .patroli-submenu-link:hover {
            color: var(--navy);
            background: #f2f5f9;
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

        .logout:hover { color: var(--red); }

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

        .topbar-left { display: flex; align-items: center; gap: 13px; }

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

        .hamburger svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
        }

        .topbar-title { font-weight: bold; font-size: 13px; color: #303b49; }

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
        }

        .heading-back {
            width: 36px;
            height: 36px;
            min-width: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fff;
            color: #566273;
            text-decoration: none;
            transition: .2s;
        }

        .heading-back:hover {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .heading-back svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .heading-text {
            flex: 1;
            min-width: 0;
        }

        .page-heading h1 {
            font-size: 20px;
            color: var(--red);
            font-weight: 700;
        }

        .page-subtitle {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .card-header {
            padding: 14px 16px;
            background: #fff8f7;
            border-bottom: 1px solid #efd2cf;
        }

        .card-header h2 { font-size: 13px; color: #303b49; }

        .card-body { padding: 17px; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .info-item { min-width: 0; }

        .info-label {
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 12px;
            font-weight: 600;
            color: #303b49;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            background: #fff3cd;
            color: #856404;
        }

        .table-wrap { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            font-size: 11px;
        }

        th {
            padding: 11px 10px;
            background: #f7f8fa;
            color: #566273;
            text-align: left;
            border-bottom: 1px solid #dfe3e9;
            font-weight: 600;
        }

        td {
            padding: 11px 10px;
            border-bottom: 1px solid #edf0f3;
            color: #303b49;
            vertical-align: top;
            line-height: 1.5;
        }

        tbody tr:last-child td { border-bottom: 0; }

        .number { text-align: center; width: 55px; }

        .empty {
            padding: 25px;
            text-align: center;
            color: var(--muted);
        }

        .signature-image {
            max-width: 260px;
            max-height: 110px;
            object-fit: contain;
            display: block;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 5px;
            background: #fff;
        }

        .signature-empty { color: var(--muted); font-size: 11px; }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 18px 0 4px;
        }

        .btn {
            min-height: 36px;
            padding: 0 15px;
            border: 0;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-back { background: #eef1f5; color: #566273; }
        .btn-edit { background: var(--red); color: #fff; }
        .btn-edit:hover { background: #a9160e; }

        .footer {
            padding: 15px;
            text-align: center;
            font-size: 10px;
            color: #a1a7af;
            border-top: 1px solid var(--line);
            background: #fff;
        }

        .sidebar-overlay { display: none; }

        @media(max-width: 900px) {
            .info-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media(max-width: 760px) {
            .dashboard { padding: 0; }

            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(280px,84vw);
                z-index: 1001;
                transform: translateX(-105%);
                transition: transform .25s;
                box-shadow: 8px 0 25px rgba(20,40,60,.14);
                overflow-y: auto;
            }

            .sidebar.open { transform: translateX(0); }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(20,32,46,.42);
                z-index: 1000;
            }

            .main-content { width: 100%; min-height: 100vh; border: 0; }
            .topbar { height: 55px; padding: 0 13px; }
            .topbar-right { display: none; }
            .page-content { padding: 15px 10px; }
            .info-grid { grid-template-columns: 1fr; }
            .actions { flex-direction: column-reverse; align-items: stretch; }
            .actions .btn { width: 100%; }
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
                        id="patroliToggle" aria-expanded="true">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path d="m8 13 2 2 5-5"/>
                        </svg>
                    </span>
                    <span>Patroli / Inspeksi</span>
                    <svg class="menu-chevron" viewBox="0 0 24 24">
                        <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor"
                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="patroli-submenu">
                    @foreach ([
                        '5R Perkantoran',
                        '5R Workshop / Gudang',
                        'K3LH',
                        'P3K',
                        'APAR',
                        'Alarm Darurat',
                        'Eyewash',
                        'Hydrant'
                    ] as $menuKategori)
                        <a href="{{ route('admin.patroli.index', ['kategori' => $menuKategori]) }}"
                           class="patroli-submenu-link">
                            {{ $menuKategori }}
                        </a>
                    @endforeach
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
                <button type="button" class="hamburger"
                        aria-label="Buka menu" onclick="toggleSidebar()">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="topbar-title">HSE Internal Performance</span>
            </div>

            <div class="topbar-right">
                <span>PT Industri Kereta Api (Persero)</span>
                <div class="profile-avatar">A</div>
<span>Admin</span>
            </div>
        </header>

        <section class="page-content">

            <div class="page-heading">
                <div class="heading-text">
                    <h1>Detail Pemeriksaan {{ $patroli->kategori }}</h1>
                    <div class="page-subtitle">
                        INFORMASI DAN HASIL PATROLI / INSPEKSI
                    </div>
                </div>

                <a href="{{ route('admin.patroli.index', ['kategori' => $patroli->kategori]) }}"
                   class="heading-back"
                   title="Kembali ke halaman Index"
                   aria-label="Kembali ke halaman Index">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12H19M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <!-- IDENTITAS PEMERIKSAAN -->
            <div class="card">
                <div class="card-header">
                    <h2>Identitas Pemeriksaan</h2>
                </div>

                <div class="card-body">
                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">Kategori Pemeriksaan</div>
                            <div class="info-value">
                                {{ $patroli->kategori }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Tanggal Pemeriksaan</div>
                            <div class="info-value">
                                {{ $patroli->tanggal_pemeriksaan
                                    ? $patroli->tanggal_pemeriksaan->format('d-m-Y')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Lokasi Patroli</div>
                            <div class="info-value">
                                {{ $patroli->lokasi_patroli ?: '-' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Divisi / Departemen / Bagian</div>
                            <div class="info-value">
                                {{ $patroli->divisi ?: '-' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Nama Inspektor</div>
                            <div class="info-value">
                                {{ $patroli->nama_inspektor ?: '-' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Total Nilai</div>
                            <div class="info-value">
                                {{ number_format((float) $patroli->total_nilai, 2, ',', '.') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Status Pemeriksaan</div>
                            <div>
                                <span class="status">{{ $patroli->status }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- CHECKLIST -->
            <div class="card">
                <div class="card-header">
                    <h2>Hasil Checklist Pemeriksaan</h2>
                </div>

                <div class="card-body">

                    @forelse ($patroli->details->groupBy('kelompok') as $kelompok => $items)
                        <div style="margin-bottom:22px;">
                            <h3 style="font-size:12px;color:#174f78;margin-bottom:10px;">
                                {{ $kelompok }}
                            </h3>

                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="number">No.</th>
                                            <th>Pertanyaan Pemeriksaan</th>
                                            <th style="width:120px;">Nilai</th>
                                            <th style="width:30%;">Keterangan</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($items->sortBy('nomor') as $item)
                                            <tr>
                                                <td class="number">{{ $item->nomor }}</td>
                                                <td>{{ $item->pertanyaan }}</td>
                                                <td>
                                                    {{ $item->nilai !== null
                                                        ? number_format((float) $item->nilai, 2, ',', '.')
                                                        : '-' }}
                                                </td>
                                                <td>{{ $item->keterangan ?: '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="empty">
                            Belum ada detail checklist pemeriksaan.
                        </div>
                    @endforelse

                </div>
            </div>

            <!-- TANDA TANGAN -->
            <div class="card">
                <div class="card-header">
                    <h2>Tanda Tangan Pemeriksa</h2>
                </div>

                <div class="card-body">
                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">Nama Inspektor</div>
                            <div class="info-value" style="margin-bottom:12px;">
                                {{ $patroli->nama_inspektor ?: '-' }}
                            </div>

                            @if ($patroli->ttd_inspektor)
                                <img
                                    src="{{ $patroli->ttd_inspektor }}"
                                    alt="Tanda tangan inspektor"
                                    class="signature-image">
                            @else
                                <div class="signature-empty">
                                    Tanda tangan belum tersedia.
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <!-- TOMBOL AKSI -->
            <div class="actions">

                <a href="{{ route('admin.patroli.index', [
                    'kategori' => $patroli->kategori
                ]) }}" class="btn btn-back">
                    Kembali ke Daftar
                </a>

                @if (
                    auth()->user()->role === 'staff' &&
                    $patroli->user_id === auth()->id() &&
                    in_array($patroli->status, ['Draft', 'Revisi'], true)
                )
                    <a href="{{ route('admin.patroli.edit', $patroli->id) }}"
                       class="btn btn-edit">
                        Edit Pemeriksaan
                    </a>
                @endif

            </div>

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

    document.getElementById('patroliToggle').addEventListener('click', function () {
        const menu = document.getElementById('patroliMenu');
        const isOpen = menu.classList.toggle('open');
        this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
</script>

</body>
</html>
