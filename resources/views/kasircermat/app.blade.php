
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KasirCermat')</title>

    <style>
        :root {
            --bg-main: #f1f5f9;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #2563eb;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
            color: #f8fafc;
            padding: 24px 16px;
            border-right: 1px solid #1e293b;
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 20;
            transition: transform 0.25s ease;
        }

        .sidebar h2 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            padding: 4px 12px 18px;
            margin-bottom: 6px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #cbd5e1;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar a:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar a.active {
            background: var(--sidebar-active);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        .content {
            margin-left: 240px;
            padding: 28px 32px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 14px 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-toggle {
            display: none;
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
        }

        .topbar-badge {
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            background: #dbeafe;
            padding: 6px 12px;
            border-radius: 999px;
        }

        .content h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .content p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .card,
        .stat-card,
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            padding: 13px 16px;
            border-bottom: 1px solid var(--border-soft);
        }

        td {
            padding: 13px 16px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .btn,
        button {
            background: var(--sidebar-active);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn:hover,
        button:hover {
            background: #1d4ed8;
        }

        .badge,
        .status-selesai {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #dcfce7;
            color: #166534;
        }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 15;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .overlay.show {
                display: block;
            }

            .content {
                margin-left: 0;
                padding: 18px;
            }

            .menu-toggle {
                display: inline-block;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="overlay" id="sidebarOverlay"></div>

    <div class="sidebar" id="sidebarMenu">
        <h2>KasirCermat</h2>

        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">Produk</a>
        <a href="/kategori" class="{{ request()->is('kategori*') ? 'active' : '' }}">Kategori</a>
        <a href="/transaksi" class="{{ request()->is('transaksi*') ? 'active' : '' }}">Transaksi</a>
        <a href="/riwayat" class="{{ request()->is('riwayat*') ? 'active' : '' }}">Riwayat</a>
        <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">Laporan</a>
    </div>

    <div class="content">

        <div class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="btnToggleSidebar">☰</button>
                <span class="topbar-title">KasirCermat System</span>
            </div>

            <span class="topbar-badge">Panel Administrator</span>
        </div>

        <h1>@yield('heading')</h1>
        <p>@yield('subheading')</p>

        @yield('content')

    </div>

    <script>
        const btnToggle = document.getElementById('btnToggleSidebar');
        const sidebar = document.getElementById('sidebarMenu');
        const overlay = document.getElementById('sidebarOverlay');

        btnToggle?.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
            overlay?.classList.toggle('show');
        });

        overlay?.addEventListener('click', () => {
            sidebar?.classList.remove('open');
            overlay?.classList.remove('show');
        });
    </script>

    @stack('scripts')

</body>
</html>
