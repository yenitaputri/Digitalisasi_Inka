
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspeksi K3LH | Digitalisasi HSE INKA</title>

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

        button, input, select { font: inherit; }

        .dashboard {
            display: flex;
            min-height: 100vh;
            padding: 10px;
        }

        .sidebar {
            width: 205px;
            flex: 0 0 205px;
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: .25s ease;
        }

        .sidebar.collapsed { width: 0; flex-basis: 0; }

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
            width: 88px;
            height: 36px;
            object-fit: contain;
        }

        .logo-caption { font-size: 9px; color: #7d8794; }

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
            border: 0;
            background: transparent;
            width: 100%;
            cursor: pointer;
            text-align: left;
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
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .patroli-menu { margin-bottom: 5px; }
        .patroli-toggle .menu-chevron {
            width: 13px;
            height: 13px;
            margin-left: auto;
            transition: transform .2s;
        }
        .patroli-menu.open .menu-chevron { transform: rotate(180deg); }

        .patroli-submenu { display: none; padding: 3px 0 5px 29px; }
        .patroli-menu.open .patroli-submenu { display: block; }

        .patroli-submenu-link {
            display: block;
            padding: 8px 10px;
            margin: 2px 0;
            border-bottom: 1px solid transparent;
            color: #657182;
            text-decoration: none;
            font-size: 11px;
        }

        .patroli-submenu-link:hover { color: var(--navy); }
        .patroli-submenu-link.active {
            border-bottom-color: #d9dce1;
            font-weight: 600;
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
            font-size: 12px;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            margin-left: 10px;
            background: var(--bg);
            border-radius: 5px;
            overflow: hidden;
        }

        .topbar {
            min-height: 65px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .topbar-left, .topbar-right, .admin-profile {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-title { font-size: 14px; font-weight: 600; }
        .topbar-right { color: #697586; font-size: 11px; }

        .profile-avatar {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: var(--navy);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .hamburger {
            border: 0;
            background: transparent;
            cursor: pointer;
            color: #536273;
        }

        .hamburger svg { width: 21px; height: 21px; stroke: currentColor; fill: none; stroke-width: 2; }

        .page-content { padding: 25px; }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-heading h1 { font-size: 21px; color: #263445; margin-bottom: 7px; }
        .page-subtitle { color: var(--muted); font-size: 11px; }

        .content-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(30, 50, 70, .03);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .toolbar-title { font-size: 14px; font-weight: 600; }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .search-box input, .filter-select {
            height: 36px;
            border: 1px solid #dfe3e9;
            border-radius: 5px;
            padding: 0 11px;
            outline: none;
            color: var(--text);
            background: #fff;
            font-size: 11px;
        }

        .search-box input { width: 220px; }
        .filter-select { min-width: 145px; }

        .search-box input:focus, .filter-select:focus {
            border-color: var(--navy);
        }

        .add-button {
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 13px;
            border: 0;
            border-radius: 5px;
            background: var(--red);
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-size: 11px;
        }

        .add-button:hover { background: var(--red-dark); }

        .table-controls {
            color: #8993a1;
            font-size: 11px;
            margin-bottom: 12px;
        }

        .table-wrap { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead th {
            background: #f6f8fa;
            color: #536273;
            font-size: 11px;
            font-weight: 600;
            padding: 13px 10px;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            text-align: center;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f3;
            text-align: center;
            font-size: 11px;
            color: #536273;
            vertical-align: middle;
        }

        tbody tr:hover { background: #fafbfd; }
        td.text-left { text-align: left; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status.progress { color: #a66a00; background: #fff3d6; }
        .status.close { color: #16834a; background: #e2f5e9; }
        .status.other { color: #657182; background: #edf0f3; }

        .actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .action-icon {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 5px;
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

        .action-icon.view { color: #1683bd; background: #eaf5fb; }
        .action-icon.edit { color: #d49a22; background: #fff6df; }
        .action-icon.delete { color: #c51f16; background: #fff0ef; }

        .empty-state { padding: 35px 10px; color: #8993a1; text-align: center; }

        .pagination {
            margin-top: 18px;
        }

        .alert-success, .alert-error {
            padding: 11px 14px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .alert-success { background: #e7f6ec; color: #187342; }
        .alert-error { background: #fff0ef; color: #b42318; }

        .sidebar-overlay { display: none; }

        @media (max-width: 800px) {
            .dashboard { padding: 0; }
            .sidebar {
                position: fixed;
                z-index: 20;
                top: 0;
                bottom: 0;
                left: 0;
                box-shadow: 4px 0 15px rgba(0,0,0,.08);
            }
            .sidebar.collapsed { transform: translateX(-100%); width: 205px; }
            .main-content { margin-left: 0; border-radius: 0; }
            .page-content { padding: 17px; }
            .topbar { padding: 0 15px; }
            .topbar-right > span { display: none; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .toolbar { align-items: flex-start; flex-direction: column; }
            .toolbar-actions { width: 100%; }
            .search-box { flex: 1; }
            .search-box input { width: 100%; }
        }
    </style>
</head>

<body>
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
                Beranda
            </a>

            <a href="{{ route('admin.safety-briefing') }}" class="menu-link">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                Safety Briefing
            </a>

            <div class="patroli-menu open" id="patroliMenu">
                <button type="button" class="menu-link patroli-toggle active" id="patroliToggle">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path d="m8 13 2 2 5-5"/>
                        </svg>
                    </span>
                    Patroli / Inspeksi
                    <svg class="menu-chevron" viewBox="0 0 24 24">
                        <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </button>

                <div class="patroli-submenu">
                    <a href="{{ route('admin.patroli.index', ['kategori' => '5R Perkantoran']) }}"
                       class="patroli-submenu-link">5R Perkantoran</a>

                    <a href="{{ route('admin.patroli.index', ['kategori' => '5R Workshop / Gudang']) }}"
                       class="patroli-submenu-link">5R Workshop / Gudang</a>

                    
<a href="{{ route('admin.k3lh.index') }}"
   class="patroli-submenu-link {{ request()->routeIs('admin.k3lh.*') ? 'active' : '' }}">K3LH</a>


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
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="hamburger" onclick="toggleSidebar()" aria-label="Toggle sidebar">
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
                    <h1>Inspeksi K3LH</h1>
                    <div class="page-subtitle">
                        Monitoring dan pencatatan hasil pemeriksaan K3LH
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    Terdapat kesalahan pada pengisian data. Silakan periksa kembali.
                </div>
            @endif

            <div class="content-card">
                <div class="toolbar">
                    <div class="toolbar-title">Riwayat Inspeksi K3LH</div>

                    <form action="{{ route('admin.k3lh.index') }}" method="GET" class="toolbar-actions">
                        <label class="search-box">
                            <input
                                type="search"
                                name="search"
                                placeholder="Cari petugas, lokasi, bagian/vendor..."
                                value="{{ request('search') }}"
                            >
                        </label>

                        <select name="status" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="On progress" {{ request('status') === 'On progress' ? 'selected' : '' }}>
                                On progress
                            </option>
                            <option value="Close" {{ request('status') === 'Close' ? 'selected' : '' }}>
                                Close
                            </option>
                        </select>

                        <button type="submit" class="add-button">Cari</button>

                        <a href="{{ route('admin.k3lh.create') }}" class="add-button">
                            + Buat Inspeksi
                        </a>
                    </form>
                </div>

                <div class="table-controls">
                    Menampilkan
                    <strong>{{ $patrolis->firstItem() ?? 0 }}–{{ $patrolis->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $patrolis->total() }}</strong>
                    data inspeksi
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th style="width: 15%">Petugas</th>
                                <th style="width: 13%">Tanggal Inspeksi</th>
                                <th style="width: 16%">Lokasi Patroli</th>
                                <th style="width: 16%">Bagian/Vendor</th>
                                <th style="width: 10%">Temuan</th>
                                <th style="width: 13%">Status</th>
                                <th style="width: 12%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($patrolis as $i => $patroli)
                                <tr>
                                    <td>{{ $patrolis->firstItem() + $i }}</td>

                                    <td class="text-left">
                                        {{ $patroli->nama_petugas ?: '-' }}
                                    </td>

                                    <td>
                                        {{ $patroli->tanggal_pemeriksaan
                                            ? \Carbon\Carbon::parse($patroli->tanggal_pemeriksaan)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td class="text-left">
                                        {{ $patroli->lokasi_patroli ?: '-' }}
                                    </td>

                                    <td class="text-left">
                                        {{ $patroli->bagian_vendor ?: '-' }}
                                    </td>

                                    <td>
                                        {{ $patroli->details->where('penilaian', 'NOK')->count() }}
                                    </td>

                                    <td>
                                        @if($patroli->status === 'On progress')
                                            <span class="status progress">On progress</span>
                                        @elseif($patroli->status === 'Close')
                                            <span class="status close">Close</span>
                                        @else
                                            <span class="status other">{{ $patroli->status ?: '-' }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.k3lh.show', $patroli->id) }}"
                                               class="action-icon view"
                                               title="Lihat Detail">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                            </a>

                                            <a href="{{ route('admin.k3lh.edit', $patroli->id) }}"
                                               class="action-icon edit"
                                               title="Edit Inspeksi">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                            </a>

                                            <form action="{{ route('admin.k3lh.destroy', $patroli->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data inspeksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-icon delete" title="Hapus Inspeksi">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="m19 6-1 14H6L5 6"/>
                                                        <path d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        Belum ada data inspeksi K3LH.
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
    </main>
</div>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const patroliMenu = document.getElementById('patroliMenu');

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
    }

    document.getElementById('patroliToggle').addEventListener('click', function () {
        patroliMenu.classList.toggle('open');
    });
</script>
</body>
</html>
