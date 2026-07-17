@php
    $role = $role ?? session('auth_role');
    $showSidebar = in_array($role, ['admin', 'staff'], true);
    $displayName = $user->nama ?? 'CoopBest';
    $initials = collect(explode(' ', $displayName))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') ?: 'CB';

    $adminLinks = [
        ['section' => 'Dashboard', 'label' => 'Dashboard', 'route' => 'auth.dashboard', 'active' => 'auth.dashboard', 'icon' => 'grid'],
        ['section' => 'Dashboard', 'label' => 'Import Ahli', 'route' => 'admin.ahli.index', 'active' => 'admin.ahli.*', 'icon' => 'users'],
        ['section' => 'Dashboard', 'label' => 'Senarai Student', 'route' => 'admin.users.students', 'active' => 'admin.users.students', 'icon' => 'users'],
        ['section' => 'Dashboard', 'label' => 'Senarai Staff', 'route' => 'admin.users.staff', 'active' => 'admin.users.staff', 'icon' => 'shield'],
        ['section' => 'Operasi', 'label' => 'Tempahan', 'route' => 'staff.tempahan.index', 'active' => 'staff.tempahan.*', 'icon' => 'clipboard'],
        ['section' => 'Operasi', 'label' => 'Stok', 'route' => 'staff.stok.index', 'active' => 'staff.stok.*', 'icon' => 'box'],
        ['section' => 'Operasi', 'label' => 'Jualan', 'route' => 'staff.jualan.index', 'active' => 'staff.jualan.*', 'icon' => 'cash'],
        ['section' => 'Kewangan', 'label' => 'Vendor', 'route' => 'admin.vendors.index', 'active' => 'admin.vendors.*', 'icon' => 'users'],
        ['section' => 'Kewangan', 'label' => 'Pembayaran', 'route' => 'admin.pembayaran.index', 'active' => 'admin.pembayaran.*', 'icon' => 'cash'],
        ['section' => 'Kewangan', 'label' => 'Saham', 'route' => 'admin.saham.index', 'active' => 'admin.saham.*', 'icon' => 'chart'],
        ['section' => 'Laporan', 'label' => 'Reports', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'icon' => 'chart'],
        ['section' => 'Account', 'label' => 'Rules', 'route' => 'rules.index', 'active' => 'rules.*', 'icon' => 'book'],
    ];

    $staffLinks = [
        ['section' => 'Dashboard', 'label' => 'Dashboard', 'route' => 'auth.dashboard', 'active' => 'auth.dashboard', 'icon' => 'grid'],
        ['section' => 'Dashboard', 'label' => 'Tempahan', 'route' => 'staff.tempahan.index', 'active' => 'staff.tempahan.*', 'icon' => 'clipboard'],
        ['section' => 'Operasi', 'label' => 'Stok', 'route' => 'staff.stok.index', 'active' => 'staff.stok.*', 'icon' => 'box'],
        ['section' => 'Operasi', 'label' => 'Jualan', 'route' => 'staff.jualan.index', 'active' => 'staff.jualan.*', 'icon' => 'cash'],
        ['section' => 'Account', 'label' => 'Rules', 'route' => 'rules.index', 'active' => 'rules.*', 'icon' => 'book'],
    ];

    $links = $role === 'admin' ? $adminLinks : $staffLinks;
    $studentLinks = [
        ['label' => 'Dashboard', 'route' => 'auth.dashboard', 'active' => 'auth.dashboard'],
        ['label' => 'Tempahan', 'route' => 'student.tempahan.index', 'active' => 'student.tempahan.*'],
        ['label' => 'Profil', 'route' => 'student.profile', 'active' => 'student.profile'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CoopBest')</title>
    <style>
        :root {
            --bg: #F8FAFC;
            --surface: #ffffff;
            --surface-soft: #F8FAFC;
            --line: #E2E8F0;
            --line-strong: #CBD5E1;
            --text: #0F172A;
            --muted: #64748B;
            --muted-2: #94A3B8;
            --primary: #2563EB;
            --primary-soft: #EFF6FF;
            --primary-focus: #BFDBFE;
            --success: #10B981;
            --success-soft: #ECFDF5;
            --danger: #EF4444;
            --danger-soft: #FEF2F2;
            --warning: #F59E0B;
            --shadow: 0 1px 2px rgba(16, 24, 40, .04);
            --radius: 14px;
            --sidebar-w: 290px;
            --transition-fast: 180ms ease;
            --transition: 220ms ease;
        }

        * { box-sizing: border-box; }
        html, body {
            height: 100%;
            min-height: 100%;
            overflow: hidden;
        }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            letter-spacing: 0;
        }
        * {
            scrollbar-width: thin;
            scrollbar-color: #c9d2e3 transparent;
        }
        *::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        *::-webkit-scrollbar-track {
            background: transparent;
        }
        *::-webkit-scrollbar-thumb {
            background: #c9d2e3;
            border: 2px solid transparent;
            border-radius: 999px;
            background-clip: content-box;
        }
        *::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
            border: 2px solid transparent;
            background-clip: content-box;
        }
        *::-webkit-scrollbar-corner {
            background: transparent;
        }
        a { color: inherit; }
        button, input, select { font: inherit; }
        button { cursor: pointer; }

        /* Skip link for keyboard users */
        .skip-link {
            position: absolute;
            left: -9999px;
            top: 0;
            z-index: 100;
            background: var(--primary);
            color: #fff;
            padding: 10px 16px;
            border-radius: 0 0 10px 0;
            font-weight: 800;
            text-decoration: none;
        }
        .skip-link:focus {
            left: 0;
        }

        /* Visible focus states everywhere (keyboard nav) */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        label[tabindex]:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            border-radius: 6px;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001ms !important;
                scroll-behavior: auto !important;
            }
        }

        .app-shell {
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            background: var(--bg);
        }
        .sidebar-toggle,
        .sidebar-backdrop { display: none; }
        .sidebar {
            width: var(--sidebar-w);
            flex: 0 0 var(--sidebar-w);
            height: 100vh;
            min-height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            overflow: hidden;
        }
        .sidebar-brand {
            height: 78px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 24px;
            border-bottom: 1px solid var(--line);
        }
        .sidebar-close { display: none; }
        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, #2563EB, #3B82F6);
            box-shadow: 0 8px 18px rgba(70, 95, 255, .26);
        }
        .brand-mark svg { width: 18px; height: 18px; }
        .brand-title { display: block; font-size: 24px; line-height: 1; font-weight: 800; color: #111827; }
        .brand-subtitle { display: block; margin-top: 5px; color: var(--muted-2); font-size: 12px; font-weight: 700; }
        .sidebar-user {
            margin: 18px 20px 8px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fbfcff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 900;
            flex: 0 0 auto;
        }
        .sidebar-user strong { display: block; color: #0F172A; font-size: 14px; }
        .sidebar-user span { display: block; color: var(--muted); font-size: 12px; margin-top: 3px; }
        .nav { padding: 12px 20px 18px; flex: 1; overflow-y: auto; }
        .nav-label {
            padding: 18px 0 10px;
            color: #94A3B8;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .nav-link {
            min-height: 44px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin: 4px 0;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-weight: 700;
            font-size: 14px;
            transition: background var(--transition-fast), color var(--transition-fast);
        }
        .nav-link:hover,
        .nav-link.active {
            background: var(--primary-soft);
            color: var(--primary);
        }
        .nav-link.active {
            box-shadow: inset 3px 0 0 var(--primary);
        }
        .nav-icon { width: 20px; height: 20px; opacity: .9; flex: 0 0 auto; }
        .sidebar-footer { padding: 18px 20px; border-top: 1px solid var(--line); }
        .logout-button {
            width: 100%;
            min-height: 42px;
            border: 1px solid #FCA5A5;
            border-radius: 10px;
            background: #fff;
            color: var(--danger);
            font-weight: 800;
            cursor: pointer;
            transition: background var(--transition-fast), border-color var(--transition-fast);
        }
        .logout-button:hover { background: var(--danger-soft); border-color: #f8b4ac; }
        .main-wrap {
            min-width: 0;
            min-height: 0;
            height: 100vh;
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .topbar {
            min-height: 78px;
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 0 28px 0 24px;
            flex: 0 0 auto;
            position: relative;
            z-index: 10;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; min-width: 0; }
        .menu-button,
        .icon-button {
            width: 44px;
            height: 44px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            display: grid;
            place-items: center;
            color: #475569;
            cursor: pointer;
            transition: background var(--transition-fast), border-color var(--transition-fast), color var(--transition-fast);
        }
        .menu-button { display: none; }
        .menu-button:hover,
        .icon-button:hover {
            background: var(--primary-soft);
            border-color: var(--primary-focus);
            color: var(--primary);
        }
        .menu-button svg, .icon-button svg { width: 19px; height: 19px; }
        .search-box {
            width: min(430px, 42vw);
            min-width: 260px;
            height: 44px;
            border: 1px solid var(--line);
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
            background: #fff;
            color: var(--muted);
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }
        .search-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }
        .search-box svg { width: 18px; height: 18px; flex: 0 0 auto; }
        .search-box input {
            border: 0;
            outline: 0;
            background: transparent;
            flex: 1;
            min-width: 0;
            font-size: 13px;
            color: var(--text);
        }
        .search-box input::placeholder { color: var(--muted-2); }
        .shortcut {
            margin-left: auto;
            padding: 4px 8px;
            border: 1px solid var(--line);
            border-radius: 8px;
            font-size: 12px;
            color: var(--muted);
            background: #F8FAFC;
            flex: 0 0 auto;
        }
        .topbar h1 { margin: 0; font-size: 20px; font-weight: 800; }
        .topbar p { margin: 4px 0 0; color: var(--muted); font-size: 13px; }
        .topbar-actions { display: flex; gap: 10px; align-items: center; }
        .profile-chip { display: flex; align-items: center; gap: 10px; padding-left: 6px; color: #111827; font-weight: 800; font-size: 14px; }
        .profile-chip small { display: block; color: var(--muted); font-size: 12px; font-weight: 700; margin-top: 2px; }
        .student-bar {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .student-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 210px;
            text-decoration: none;
        }
        .student-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #F8FAFC;
        }
        .student-nav a {
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            border-radius: 9px;
            color: #475569;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            white-space: nowrap;
        }
        .student-nav a.active,
        .student-nav a:hover {
            background: var(--primary);
            color: #fff;
        }

        .content {
            width: 100%;
            max-width: 1536px;
            min-height: 0;
            margin: 0 auto;
            padding: 24px 32px 40px;
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .page-heading { margin-bottom: 20px; }
        .page-heading h2 { margin: 0; font-size: 24px; }
        .page-heading p { margin: 6px 0 0; color: var(--muted); }
        .panel {
            background: var(--surface);
            border: 1px solid var(--line-strong);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: box-shadow var(--transition);
        }
        .panel-pad { padding: 24px; }
        .card-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
        .metric {
            padding: 24px;
            min-height: 148px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow var(--transition), transform var(--transition);
        }
        .metric:hover { box-shadow: 0 4px 16px rgba(16, 24, 40, .08); transform: translateY(-1px); }
        .metric-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #F1F5F9;
            color: #334155;
            margin-bottom: 22px;
        }
        .metric-icon svg { width: 23px; height: 23px; }
        .metric span { display: block; color: #475569; font-size: 14px; }
        .metric-row { display: flex; align-items: end; justify-content: space-between; gap: 12px; }
        .metric strong { display: block; font-size: 32px; letter-spacing: -.02em; line-height: 1; }
        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 24px;
            border-radius: 999px;
            padding: 0 9px;
            font-size: 12px;
            font-weight: 800;
        }
        .badge.success { background: var(--success-soft); color: var(--success); }
        .badge.danger { background: var(--danger-soft); color: var(--danger); }
        .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(320px, .8fr); gap: 24px; margin-top: 24px; align-items: start; }
        .chart-card { padding: 24px; min-height: 360px; }
        .chart-head { display: flex; align-items: start; justify-content: space-between; gap: 16px; }
        .chart-head h2 { margin: 0; font-size: 18px; }
        .chart-head p { margin: 6px 0 0; color: var(--muted); font-size: 13px; }
        .fake-chart {
            margin-top: 28px;
            height: 240px;
            border-bottom: 1px solid #eef2f7;
            border-left: 1px solid #eef2f7;
            background:
                linear-gradient(#eef2f7 1px, transparent 1px) 0 0 / 100% 48px,
                linear-gradient(180deg, rgba(70, 95, 255, .20), rgba(70, 95, 255, .02));
            border-radius: 12px 12px 4px 4px;
            position: relative;
            overflow: hidden;
        }
        .fake-chart::before,
        .fake-chart::after {
            content: '';
            position: absolute;
            inset: 30px 18px 22px;
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }
        .fake-chart::before {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 760 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 98 C70 90 94 78 150 94 C210 112 250 115 306 100 C370 82 428 118 486 72 C548 23 594 48 640 38 C690 27 714 36 760 34' fill='none' stroke='%23465fff' stroke-width='5' stroke-linecap='round'/%3E%3C/svg%3E");
        }
        .fake-chart::after {
            inset: 74px 18px 22px;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 760 140' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 92 C70 103 98 106 150 88 C204 70 252 101 306 84 C360 66 416 102 486 48 C544 2 590 20 640 8 C704 -4 724 8 760 10' fill='none' stroke='%2388a7ff' stroke-width='4' stroke-linecap='round'/%3E%3C/svg%3E");
        }
        .side-stack { display: grid; gap: 24px; }
        .stat-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 0; border-bottom: 1px solid #eef2f7; }
        .stat-row:last-child { border-bottom: 0; padding-bottom: 0; }
        .stat-row strong { display: block; font-size: 26px; margin-top: 6px; }
        .spark {
            width: 118px;
            height: 38px;
            border-radius: 8px;
            background:
                radial-gradient(circle at 12% 62%, #10B981 0 2px, transparent 3px),
                linear-gradient(180deg, rgba(18,183,106,.20), rgba(18,183,106,0));
        }
        .spark.red {
            background:
                radial-gradient(circle at 12% 62%, #EF4444 0 2px, transparent 3px),
                linear-gradient(180deg, rgba(240,68,56,.18), rgba(240,68,56,0));
        }
        .button, .link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 0;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            cursor: pointer;
            transition: background var(--transition-fast), box-shadow var(--transition-fast), transform var(--transition-fast);
        }
        .button:hover, .link-button:hover { background: #1D4ED8; box-shadow: 0 4px 12px rgba(37,99,235,.24); }
        .button:active, .link-button:active { transform: translateY(1px); }
        .link-button.secondary { background: #334155; }
        .link-button.secondary:hover { background: #1f2937; }
        .link-button.danger { background: var(--danger); }
        .link-button.danger:hover { background: #b42318; box-shadow: 0 4px 12px rgba(217, 45, 32, .22); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #eef2f7; text-align: left; font-size: 14px; }
        th { background: #F8FAFC; color: #64748B; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
        tbody tr { transition: background var(--transition-fast); }
        tbody tr:hover { background: #fbfcff; }
        label { display: block; margin: 14px 0 6px; font-weight: 800; font-size: 14px; }
        input, select {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 11px 12px;
            font: inherit;
            background: #fff;
            color: var(--text);
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }
        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; }
        .alert { margin-bottom: 16px; padding: 12px 14px; border: 1px solid #A7F3D0; border-radius: 10px; background: #ECFDF5; color: #10B981; font-weight: 800; }
        .alert.danger { border-color: #FCA5A5; background: var(--danger-soft); color: #991b1b; }
        .student-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 18px;
            align-items: center;
            margin-bottom: 20px;
            padding: 24px;
            border: 1px solid var(--line-strong);
            border-radius: var(--radius);
            background:
                radial-gradient(circle at 88% 20%, rgba(37,99,235,.14), transparent 30%),
                linear-gradient(135deg, #fff, #f8fbff);
            box-shadow: var(--shadow);
        }
        .student-hero h2 { margin: 0; font-size: 28px; }
        .student-hero p { margin: 8px 0 0; color: var(--muted); }
        .student-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .student-layout {
            display: grid;
            grid-template-columns: minmax(280px, .75fr) minmax(0, 1.5fr);
            gap: 18px;
            align-items: start;
        }
        .info-list { display: grid; gap: 0; }
        .info-row {
            display: grid;
            grid-template-columns: minmax(130px, .42fr) minmax(0, 1fr);
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid #eef2f7;
        }
        .info-row:last-child { border-bottom: 0; }
        .info-row span { color: #64748B; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; font-weight: 900; }
        .info-row strong { font-size: 14px; font-weight: 700; overflow-wrap: anywhere; }
        .order-summary {
            margin-top: 16px;
            padding: 14px;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: #eff6ff;
            color: #1e3a8a;
            font-weight: 800;
        }
        .empty-state {
            padding: 26px 18px;
            color: var(--muted);
            text-align: center;
        }
        .mobile-only { display: none; }
        .topbar-logout { display: none; }
        @media (max-width: 1100px) {
            .card-grid { grid-template-columns: 1fr; }
            .dashboard-grid { grid-template-columns: 1fr; }
            .search-box { display: none; }
        }
        @media (max-width: 900px) {
            .app-shell { display: block; }
            .sidebar-toggle { display: block; position: fixed; opacity: 0; pointer-events: none; }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 19;
                background: rgba(17, 24, 39, .46);
                opacity: 0;
                pointer-events: none;
                transition: opacity .22s ease;
                display: block;
            }
            .sidebar-toggle:checked ~ .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }
            .sidebar {
                width: min(78vw, 282px);
                min-height: 100dvh;
                max-height: 100dvh;
                position: fixed;
                top: 0;
                left: 0;
                z-index: 20;
                display: {{ $showSidebar ? 'flex' : 'none' }};
                border-right: 1px solid var(--line);
                border-bottom: 0;
                background: #ffffff;
                box-shadow: 18px 0 44px rgba(16, 24, 40, .18);
                transform: translateX(-105%);
                transition: transform .24s ease;
                overflow: hidden;
            }
            .sidebar-toggle:checked ~ .sidebar { transform: translateX(0); }
            .sidebar-brand,
            .sidebar-user,
            .nav,
            .sidebar-footer { position: relative; z-index: 1; }
            .sidebar-brand {
                height: 72px;
                padding: 0 22px;
                border-bottom: 1px solid var(--line);
            }
            .brand-mark {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                background: linear-gradient(135deg, #2563EB, #3B82F6);
                border: 0;
                color: #fff;
                box-shadow: 0 8px 18px rgba(70, 95, 255, .22);
            }
            .brand-title { font-size: 20px; color: #111827; }
            .brand-subtitle {
                margin-top: 4px;
                font-size: 11px;
                letter-spacing: 0;
                text-transform: none;
                color: var(--muted-2);
            }
            .sidebar-close {
                margin-left: auto;
                display: grid;
                place-items: center;
                width: 32px;
                height: 32px;
                border-radius: 10px;
                color: #64748B;
                cursor: pointer;
            }
            .sidebar-close svg { width: 18px; height: 18px; }
            .sidebar-user {
                display: flex;
                margin: 12px 12px 10px;
                padding: 14px;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: #F8FAFC;
                box-shadow: none;
            }
            .sidebar-user .avatar {
                background: var(--primary-soft);
                color: var(--primary);
            }
            .sidebar-user strong { color: #0F172A; }
            .sidebar-user span { color: var(--muted); }
            .nav {
                display: block;
                padding: 8px 12px 16px;
                overflow-x: hidden;
                overflow-y: auto;
                scrollbar-width: thin;
            }
            .nav-label {
                display: block;
                padding: 18px 8px 8px;
                color: #94A3B8;
                letter-spacing: .04em;
                font-size: 11px;
            }
            .nav-link {
                min-height: 42px;
                margin: 3px 0;
                padding: 0 12px;
                color: #334155;
                white-space: normal;
                border-left: 0;
                border-radius: 10px;
            }
            .nav-link:hover,
            .nav-link.active {
                background: var(--primary-soft);
                color: var(--primary);
                box-shadow: none;
            }
            .nav-link.active { box-shadow: inset 3px 0 0 var(--primary); }
            .nav-icon { width: 17px; height: 17px; color: currentColor; }
            .sidebar-footer {
                display: block;
                margin-top: auto;
                padding: 12px;
                border-top: 1px solid var(--line);
            }
            .logout-button {
                border-color: #FCA5A5;
                background: #fff;
                color: var(--danger);
            }
            .form-grid { grid-template-columns: 1fr; }
            .student-bar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }
            .student-nav {
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
            .student-nav a { flex: 1 0 auto; }
            .topbar {
                min-height: auto;
                align-items: center;
                flex-direction: row;
                padding: 12px 16px;
                position: static;
            }
            .menu-button {
                display: grid;
                cursor: pointer;
                flex: 0 0 auto;
            }
            .mobile-only { display: grid; }
            .topbar-left { display: flex; }
            .topbar-actions { flex: 1; justify-content: flex-end; }
            .profile-chip { min-width: 0; }
            .profile-chip > span:last-child {
                max-width: 180px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .topbar-logout {
                display: none;
                min-height: 40px;
                padding: 0 14px;
                border: 1px solid #FCA5A5;
                border-radius: 10px;
                background: #fff;
                color: var(--danger);
                font-weight: 800;
            }
            .content { padding: 16px; }
            .student-layout { grid-template-columns: 1fr; }
            .student-hero { grid-template-columns: 1fr; padding: 18px; }
            .student-actions { width: 100%; }
            .student-actions .link-button { flex: 1; }
            .panel { overflow-x: auto; }
            table { min-width: 680px; }
            .chart-head { flex-direction: column; }
            .metric { min-height: 132px; }
        }
        @media (max-width: 520px) {
            .brand-mark { width: 32px; height: 32px; }
            .sidebar-brand { gap: 10px; }
            .nav { padding-inline: 12px; }
            .topbar { padding: 10px 12px; }
            .icon-button { width: 40px; height: 40px; }
            .topbar-actions { gap: 8px; }
            .profile-chip { gap: 8px; padding-left: 0; }
            .profile-chip .avatar { width: 36px; height: 36px; }
            .profile-chip > span:last-child { display: none; }
            .content { padding: 14px 12px 28px; }
            .page-heading h2 { font-size: 22px; }
            .panel-pad,
            .chart-card,
            .metric { padding: 18px; }
            .student-hero h2 { font-size: 24px; }
            .info-row { grid-template-columns: 1fr; gap: 4px; }
            .metric-row { align-items: flex-start; flex-direction: column; }
            .metric strong { font-size: 28px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <div class="app-shell">
        @if ($showSidebar)
            <input class="sidebar-toggle" id="sidebar-toggle" type="checkbox" aria-label="Open menu">
            <aside class="sidebar" aria-label="Main navigation">
                <div class="sidebar-brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 10h16"/>
                            <path d="M6 10V8l6-4 6 4v2"/>
                            <path d="M7 10v8"/>
                            <path d="M12 10v8"/>
                            <path d="M17 10v8"/>
                            <path d="M4 18h16"/>
                        </svg>
                    </span>
                    <span>
                        <span class="brand-title">CoopBest</span>
                        <span class="brand-subtitle">Koperasi Dashboard</span>
                    </span>
                    <label class="sidebar-close" for="sidebar-toggle" aria-label="Close menu" tabindex="0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </label>
                </div>

                <div class="sidebar-user">
                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                    <span>
                        <strong>{{ $displayName }}</strong>
                        <span>{{ $role === 'admin' ? 'Admin / Pengurus Sistem' : 'Staff / Pekerja' }}</span>
                    </span>
                </div>

                <nav class="nav" aria-label="Primary">
                    @php
                        $currentSection = null;
                    @endphp
                    @foreach ($links as $link)
                        @php
                            $href = $link['route'] ? route($link['route']) : '#';
                            $active = request()->routeIs($link['active']);
                            $active = $active
                                || ($link['route'] === 'admin.users.students' && request()->routeIs('admin.users.edit') && request()->route('type') === 'student')
                                || ($link['route'] === 'admin.users.staff' && request()->routeIs('admin.users.edit') && request()->route('type') === 'staff');
                        @endphp
                        @if (($link['section'] ?? 'Menu') !== $currentSection)
                            @php
                                $currentSection = $link['section'] ?? 'Menu';
                            @endphp
                            <div class="nav-label">{{ $currentSection }}</div>
                        @endif
                        <a class="nav-link {{ $active ? 'active' : '' }}" href="{{ $href }}" @if($active) aria-current="page" @endif>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($link['icon'])
                                    @case('users')
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9.5" cy="7" r="3.5"/>
                                        <path d="M21 21v-2a3.5 3.5 0 0 0-3-3.46"/>
                                        <path d="M16.5 3.4a3.5 3.5 0 0 1 0 6.8"/>
                                        @break
                                    @case('shield')
                                        <path d="M12 22s7-3.5 7-9.5V5.5l-7-3-7 3v7C5 18.5 12 22 12 22Z"/>
                                        <path d="m9 12 2 2 4-4"/>
                                        @break
                                    @case('chart')
                                        <path d="M4 19V5"/>
                                        <path d="M4 19h16"/>
                                        <path d="M8 16v-5"/>
                                        <path d="M12 16V8"/>
                                        <path d="M16 16v-3"/>
                                        @break
                                    @case('book')
                                        <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22V4.5Z"/>
                                        <path d="M8 6h8"/>
                                        <path d="M8 10h7"/>
                                        @break
                                    @case('clipboard')
                                        <rect x="8" y="2.5" width="8" height="4" rx="1"/>
                                        <path d="M16 4.5h2a2 2 0 0 1 2 2V20a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6.5a2 2 0 0 1 2-2h2"/>
                                        <path d="M8 12h8"/>
                                        <path d="M8 16h6"/>
                                        @break
                                    @case('box')
                                        <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
                                        <path d="M3 8v8l9 5 9-5V8"/>
                                        <path d="M12 13v8"/>
                                        @break
                                    @case('cash')
                                        <rect x="3" y="6.5" width="18" height="11" rx="2"/>
                                        <circle cx="12" cy="12" r="2"/>
                                        <path d="M7 12h.01"/>
                                        <path d="M17 12h.01"/>
                                        @break
                                    @default
                                        <rect x="4" y="4" width="6" height="6" rx="1"/>
                                        <rect x="14" y="4" width="6" height="6" rx="1"/>
                                        <rect x="14" y="14" width="6" height="6" rx="1"/>
                                        <rect x="4" y="14" width="6" height="6" rx="1"/>
                                @endswitch
                            </svg>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="sidebar-footer">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Logout</button>
                    </form>
                </div>
            </aside>
            <label class="sidebar-backdrop" for="sidebar-toggle" aria-label="Close menu"></label>
        @endif

        <div class="main-wrap">
            <header class="topbar">
                <div class="topbar-left">
                    @if ($showSidebar)
                        <label class="menu-button mobile-only" for="sidebar-toggle" aria-label="Open menu" tabindex="0">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </label>
                    @else
                        <div class="student-bar">
                            <a class="student-brand" href="{{ route('auth.dashboard') }}">
                                <span class="brand-mark" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 10h16"/>
                                        <path d="M6 10V8l6-4 6 4v2"/>
                                        <path d="M7 10v8"/>
                                        <path d="M12 10v8"/>
                                        <path d="M17 10v8"/>
                                        <path d="M4 18h16"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="brand-title">CoopBest</span>
                                    <span class="brand-subtitle">Student Portal</span>
                                </span>
                            </a>
                            <nav class="student-nav" aria-label="Student navigation">
                                @foreach ($studentLinks as $studentLink)
                                    @php
                                        $active = request()->routeIs($studentLink['active']);
                                    @endphp
                                    <a
                                        href="{{ route($studentLink['route']) }}"
                                        class="{{ $active ? 'active' : '' }}"
                                        @if ($active) aria-current="page" @endif
                                    >
                                        {{ $studentLink['label'] }}
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    @endif
                </div>
                <div class="topbar-actions">
                    @yield('page-actions')
                    @if ($showSidebar)
                        <button class="icon-button" type="button" aria-label="Toggle theme" title="Toggle theme">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.9 15.1A8 8 0 1 1 8.9 3.1a6 6 0 0 0 12 12Z"/></svg>
                        </button>
                        <button class="icon-button" type="button" aria-label="Notifications" title="Notifications">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 6.5-3 7-3 9h18c0-2-3-2.5-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                        </button>
                        <div class="profile-chip">
                            <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                            <span>{{ $displayName }}<small>{{ ucfirst($role) }}</small></span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="topbar-logout" type="submit">Logout</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="button" type="submit">Logout</button>
                        </form>
                    @endif
                </div>
            </header>

            <main class="content" id="main-content" tabindex="-1">
                @if ($showSidebar)
                    <div class="page-heading">
                        <h2>@yield('page-title', 'Dashboard')</h2>
                        <p>@yield('page-subtitle', 'CoopBest management system')</p>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
