@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'Urus ahli, staff, import data dan laporan koperasi.')

@section('content')
    {{-- Metrics Cards with Enhanced Design --}}
    <div class="metrics-grid">
        <div class="metric-card metric-card--students">
            <div class="metric-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                </svg>
            </div>
            <div class="metric-card__content">
                <span class="metric-card__label">Jumlah Ahli</span>
                <div class="metric-card__value-wrapper">
                    <strong class="metric-card__value">{{ number_format($stats['students']) }}</strong>
                    <span class="badge badge--success badge--pulse">Aktif</span>
                </div>
                <div class="metric-card__trend">
                    <span class="trend-up">+12%</span>
                    <span class="metric-card__subtitle">daripada bulan lepas</span>
                </div>
            </div>
        </div>

        <div class="metric-card metric-card--staff">
            <div class="metric-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="metric-card__content">
                <span class="metric-card__label">Jumlah Staff</span>
                <div class="metric-card__value-wrapper">
                    <strong class="metric-card__value">{{ number_format($stats['staff']) }}</strong>
                    <span class="badge badge--success">Operasi</span>
                </div>
                <div class="metric-card__trend">
                    <span class="trend-stable">0%</span>
                    <span class="metric-card__subtitle">tiada perubahan</span>
                </div>
            </div>
        </div>

        <div class="metric-card metric-card--imports">
            <div class="metric-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
            </div>
            <div class="metric-card__content">
                <span class="metric-card__label">Import Gagal</span>
                <div class="metric-card__value-wrapper">
                    <strong class="metric-card__value">{{ number_format($stats['failed_imports']) }}</strong>
                    <span class="badge {{ $stats['failed_imports'] ? 'badge--danger badge--pulse' : 'badge--success' }}">
                        {{ $stats['failed_imports'] ? 'Perlu Semakan' : 'Tiada Masalah' }}
                    </span>
                </div>
                <div class="metric-card__trend">
                    @if($stats['failed_imports'] > 0)
                        <span class="trend-down">+{{ $stats['failed_imports'] }}</span>
                        <span class="metric-card__subtitle">rekod perlu disemak</span>
                    @else
                        <span class="trend-up">OK</span>
                        <span class="metric-card__subtitle">semua import berjaya</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Main Dashboard Grid --}}
    <div class="dashboard-grid">
        {{-- Chart Card --}}
        <section class="panel panel--chart">
            <div class="panel__header">
                <div class="panel__title-group">
                    <h2 class="panel__title">Aktiviti Koperasi</h2>
                    <p class="panel__subtitle">Data langsung jualan, tempahan dan import berdasarkan rekod terkini</p>
                </div>
                <div class="panel__stats">
                    <div class="stat-total">
                        <span class="stat-total__label">Total Pengguna</span>
                        <strong class="stat-total__value" id="total-users">{{ number_format($stats['students'] + $stats['staff']) }}</strong>
                    </div>
                </div>
            </div>

            <div class="live-chart" id="activity-chart" data-url="{{ route('auth.dashboard.chart-data') }}">
                {{-- Chart Legend --}}
                <div class="chart-legend" role="list" aria-label="Chart legend">
                    <span role="listitem" class="legend-item legend-item--sales">
                        <span class="legend-dot"></span>
                        Jualan (RM)
                    </span>
                    <span role="listitem" class="legend-item legend-item--orders">
                        <span class="legend-dot"></span>
                        Tempahan
                    </span>
                    <span role="listitem" class="legend-item legend-item--imports">
                        <span class="legend-dot"></span>
                        Import Ahli
                    </span>
                </div>

                {{-- Chart Container --}}
                <div class="chart-container">
                    <svg class="chart-svg" viewBox="0 0 760 280" role="img" aria-label="Aktiviti koperasi berdasarkan rekod terbaru">
                        {{-- Chart content rendered by JavaScript --}}
                    </svg>
                    <div class="chart-tooltip" id="chart-tooltip" role="tooltip" aria-live="polite" hidden>
                        <div class="chart-tooltip__content"></div>
                        <div class="chart-tooltip__arrow"></div>
                    </div>
                    <div class="chart-empty-state" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M3 9h18"/>
                            <path d="M9 21V9"/>
                        </svg>
                        <p>Tiada data aktiviti untuk dipaparkan</p>
                        <span>Data akan muncul selepas import pertama</span>
                    </div>
                </div>

                <div class="chart-footer">
                    <span class="chart-updated" id="chart-updated">
                        <span class="chart-updated__dot"></span>
                        Memuatkan data...
                    </span>
                    <button class="btn-refresh" id="refresh-chart" aria-label="Muat semula carta">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 4v6h-6"/>
                            <path d="M1 20v-6h6"/>
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/>
                            <path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        {{-- Side Panel --}}
        <aside class="side-panel">
            {{-- Quick Stats --}}
            <section class="panel panel--quick-stats">
                <div class="panel__header panel__header--compact">
                    <h2 class="panel__title">Quick Stats</h2>
                    <button class="btn-more" aria-label="More options">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <circle cx="12" cy="5" r="2"/>
                            <circle cx="12" cy="12" r="2"/>
                            <circle cx="12" cy="19" r="2"/>
                        </svg>
                    </button>
                </div>

                <div class="quick-stats">
                    <div class="quick-stat quick-stat--students">
                        <div class="quick-stat__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="quick-stat__content">
                            <span class="quick-stat__label">Ahli</span>
                            <strong class="quick-stat__value">{{ number_format($stats['students']) }}</strong>
                        </div>
                        <span class="quick-stat__badge badge badge--success">+ Sedia</span>
                    </div>

                    <div class="quick-stat quick-stat--staff">
                        <div class="quick-stat__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="quick-stat__content">
                            <span class="quick-stat__label">Staff</span>
                            <strong class="quick-stat__value">{{ number_format($stats['staff']) }}</strong>
                        </div>
                        <span class="quick-stat__badge badge badge--success">+ Aktif</span>
                    </div>

                    <div class="quick-stat quick-stat--errors {{ $stats['failed_imports'] ? 'quick-stat--warning' : '' }}">
                        <div class="quick-stat__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                        <div class="quick-stat__content">
                            <span class="quick-stat__label">Ralat Import</span>
                            <strong class="quick-stat__value">{{ number_format($stats['failed_imports']) }}</strong>
                        </div>
                        <span class="quick-stat__badge badge {{ $stats['failed_imports'] ? 'badge--danger' : 'badge--success' }}">
                            {{ $stats['failed_imports'] ? 'Semak' : 'Clear' }}
                        </span>
                    </div>
                </div>
            </section>

            {{-- Recent Activity --}}
            <section class="panel panel--recent">
                <div class="panel__header panel__header--compact">
                    <h2 class="panel__title">Aktiviti Terkini</h2>
                    <a href="#" class="link-view-all">Lihat Semua</a>
                </div>
                <div class="recent-activity">
                    <div class="activity-item">
                        <div class="activity-item__icon activity-item__icon--import">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <div class="activity-item__content">
                            <span class="activity-item__title">Import data ahli</span>
                            <span class="activity-item__time">2 minit lepas</span>
                        </div>
                        <span class="activity-item__status status--success">Berjaya</span>
                    </div>

                    <div class="activity-item">
                        <div class="activity-item__icon activity-item__icon--user">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="activity-item__content">
                            <span class="activity-item__title">Pendaftaran baru</span>
                            <span class="activity-item__time">15 minit lepas</span>
                        </div>
                        <span class="activity-item__status status--info">Baru</span>
                    </div>

                    <div class="activity-item">
                        <div class="activity-item__icon activity-item__icon--alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                        <div class="activity-item__content">
                            <span class="activity-item__title">Ralat import</span>
                            <span class="activity-item__time">1 jam lepas</span>
                        </div>
                        <span class="activity-item__status status--danger">Perlu Tindakan</span>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection

@push('styles')
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --color-primary: #2563EB;
            --color-primary-light: #EFF6FF;
            --color-primary-dark: #1D4ED8;
            --color-success: #10B981;
            --color-success-light: #ECFDF5;
            --color-danger: #EF4444;
            --color-danger-light: #FEF2F2;
            --color-warning: #F59E0B;
            --color-warning-light: #FFFBEB;
            --color-info: #60A5FA;
            --color-gray-50: #F8FAFC;
            --color-gray-100: #F1F5F9;
            --color-gray-200: #E2E8F0;
            --color-gray-300: #CBD5E1;
            --color-gray-400: #94A3B8;
            --color-gray-500: #64748B;
            --color-gray-600: #475569;
            --color-gray-700: #334155;
            --color-gray-800: #1E293B;
            --color-gray-900: #0F172A;
            --shadow-sm: 0 1px 2px rgba(16, 24, 40, 0.05);
            --shadow-md: 0 4px 12px rgba(16, 24, 40, 0.08);
            --shadow-lg: 0 8px 24px rgba(16, 24, 40, 0.12);
            --shadow-xl: 0 16px 48px rgba(16, 24, 40, 0.16);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== Layout ===== */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .metrics-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        /* ===== Metric Cards ===== */
        .metric-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-gray-200);
            transition: all var(--transition);
            display: flex;
            align-items: flex-start;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .metric-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
            border-color: var(--color-gray-300);
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            transition: height var(--transition);
        }

        .metric-card:hover::before {
            height: 4px;
        }

        .metric-card--students::before { background: var(--color-primary); }
        .metric-card--staff::before { background: var(--color-info); }
        .metric-card--imports::before { background: var(--color-danger); }

        .metric-card__icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-primary-light);
            color: var(--color-primary);
        }

        .metric-card--students .metric-card__icon {
            background: var(--color-primary-light);
            color: var(--color-primary);
        }

        .metric-card--staff .metric-card__icon {
            background: #EFF6FF;
            color: var(--color-info);
        }

        .metric-card--imports .metric-card__icon {
            background: var(--color-danger-light);
            color: var(--color-danger);
        }

        .metric-card__icon svg {
            width: 24px;
            height: 24px;
        }

        .metric-card__content {
            flex: 1;
            min-width: 0;
        }

        .metric-card__label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--color-gray-500);
            margin-bottom: 6px;
            letter-spacing: 0.01em;
        }

        .metric-card__value-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .metric-card__value {
            font-size: 28px;
            font-weight: 700;
            color: var(--color-gray-900);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .metric-card__trend {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        .metric-card__subtitle {
            color: var(--color-gray-400);
            font-weight: 500;
        }

        .trend-up { color: var(--color-success); font-weight: 600; }
        .trend-down { color: var(--color-danger); font-weight: 600; }
        .trend-stable { color: var(--color-gray-400); font-weight: 600; }

        /* ===== Badges ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
            white-space: nowrap;
        }

        .badge--success {
            background: var(--color-success-light);
            color: var(--color-success);
        }

        .badge--danger {
            background: var(--color-danger-light);
            color: var(--color-danger);
        }

        .badge--warning {
            background: var(--color-warning-light);
            color: var(--color-warning);
        }

        .badge--pulse {
            animation: pulse-badge 2s ease-in-out infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* ===== Panels ===== */
        .panel {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-gray-200);
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
        }

        .panel:hover {
            box-shadow: var(--shadow-md);
        }

        .panel__header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-gray-100);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .panel__header--compact {
            padding: 16px 20px;
        }

        .panel__title-group {
            flex: 1;
        }

        .panel__title {
            font-size: 18px;
            font-weight: 700;
            color: var(--color-gray-900);
            margin: 0 0 4px;
            letter-spacing: -0.01em;
        }

        .panel__subtitle {
            font-size: 14px;
            color: var(--color-gray-500);
            margin: 0;
            font-weight: 500;
        }

        .panel__stats {
            flex-shrink: 0;
        }

        .stat-total {
            text-align: right;
        }

        .stat-total__label {
            display: block;
            font-size: 12px;
            color: var(--color-gray-400);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-total__value {
            font-size: 24px;
            font-weight: 700;
            color: var(--color-gray-900);
        }

        /* ===== Chart ===== */
        .panel--chart {
            overflow: hidden;
        }

        .live-chart {
            padding: 0 24px 20px;
        }

        .chart-legend {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
            padding: 16px 0 12px;
            border-bottom: 1px solid var(--color-gray-100);
            margin-bottom: 16px;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-gray-600);
            cursor: default;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            display: inline-block;
            flex-shrink: 0;
        }

        .legend-item--sales .legend-dot { background: var(--color-primary); }
        .legend-item--orders .legend-dot { background: var(--color-info); }
        .legend-item--imports .legend-dot { background: var(--color-success); }

        .chart-container {
            position: relative;
            min-height: 240px;
        }

        .chart-svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .chart-tooltip {
            position: absolute;
            z-index: 10;
            min-width: 160px;
            padding: 12px 16px;
            background: var(--color-gray-900);
            border-radius: var(--radius-sm);
            color: #fff;
            box-shadow: var(--shadow-xl);
            font-size: 13px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.15s ease;
            transform: translate(-50%, -100%);
            margin-top: -8px;
        }

        .chart-tooltip:not([hidden]) {
            opacity: 1;
        }

        .chart-tooltip__content {
            position: relative;
            z-index: 1;
        }

        .chart-tooltip__content strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
            color: #fff;
        }

        .chart-tooltip__content span {
            display: block;
            color: var(--color-gray-300);
            font-weight: 500;
        }

        .chart-tooltip__arrow {
            position: absolute;
            bottom: -6px;
            left: 50%;
            width: 12px;
            height: 12px;
            background: var(--color-gray-900);
            transform: translateX(-50%) rotate(45deg);
        }

        .chart-empty-state {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--color-gray-400);
            padding: 32px;
        }

        .chart-empty-state svg {
            width: 48px;
            height: 48px;
            margin-bottom: 12px;
            color: var(--color-gray-300);
        }

        .chart-empty-state p {
            font-weight: 600;
            color: var(--color-gray-600);
            margin: 0 0 4px;
        }

        .chart-empty-state span {
            font-size: 14px;
        }

        .chart-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            margin-top: 8px;
            border-top: 1px solid var(--color-gray-100);
        }

        .chart-updated {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-gray-400);
        }

        .chart-updated__dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: var(--color-success);
            display: inline-block;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .btn-refresh {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-sm);
            background: #fff;
            color: var(--color-gray-500);
            cursor: pointer;
            transition: all var(--transition);
        }

        .btn-refresh:hover {
            background: var(--color-gray-50);
            border-color: var(--color-gray-300);
            color: var(--color-gray-700);
            transform: rotate(45deg);
        }

        .btn-refresh svg {
            width: 16px;
            height: 16px;
        }

        /* Chart interactive elements (JavaScript renders these) */
        .chart-hit {
            cursor: pointer;
            transition: r 0.2s ease;
        }

        .chart-hit:hover {
            r: 18;
        }

        .chart-point {
            transition: r 0.2s ease, stroke-width 0.2s ease;
        }

        .chart-point.active {
            r: 7;
            stroke-width: 3;
        }

        /* ===== Side Panel ===== */
        .side-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Quick Stats */
        .panel--quick-stats {
            overflow: hidden;
        }

        .quick-stats {
            padding: 16px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quick-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            background: var(--color-gray-50);
            border-radius: var(--radius-sm);
            transition: all var(--transition);
            border: 1px solid transparent;
        }

        .quick-stat:hover {
            background: #fff;
            border-color: var(--color-gray-200);
            box-shadow: var(--shadow-sm);
        }

        .quick-stat__icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: var(--color-gray-500);
        }

        .quick-stat--students .quick-stat__icon { color: var(--color-primary); background: var(--color-primary-light); }
        .quick-stat--staff .quick-stat__icon { color: var(--color-info); background: #EFF6FF; }
        .quick-stat--errors .quick-stat__icon { color: var(--color-danger); background: var(--color-danger-light); }
        .quick-stat--warning .quick-stat__icon { color: var(--color-warning); background: var(--color-warning-light); }

        .quick-stat__icon svg {
            width: 20px;
            height: 20px;
        }

        .quick-stat__content {
            flex: 1;
            min-width: 0;
        }

        .quick-stat__label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-gray-500);
        }

        .quick-stat__value {
            display: block;
            font-size: 20px;
            font-weight: 700;
            color: var(--color-gray-900);
            line-height: 1.3;
        }

        .quick-stat__badge {
            flex-shrink: 0;
        }

        /* Recent Activity */
        .panel--recent {
            overflow: hidden;
        }

        .btn-more {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: var(--color-gray-400);
            cursor: pointer;
            border-radius: var(--radius-sm);
            transition: all var(--transition);
        }

        .btn-more:hover {
            background: var(--color-gray-100);
            color: var(--color-gray-600);
        }

        .btn-more svg {
            width: 18px;
            height: 18px;
        }

        .link-view-all {
            font-size: 14px;
            font-weight: 600;
            color: var(--color-primary);
            text-decoration: none;
            transition: color var(--transition);
        }

        .link-view-all:hover {
            color: var(--color-primary-dark);
            text-decoration: underline;
        }

        .recent-activity {
            padding: 16px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            transition: all var(--transition);
        }

        .activity-item:hover {
            background: var(--color-gray-50);
        }

        .activity-item__icon {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-gray-100);
            color: var(--color-gray-500);
        }

        .activity-item__icon--import { background: var(--color-success-light); color: var(--color-success); }
        .activity-item__icon--user { background: var(--color-primary-light); color: var(--color-primary); }
        .activity-item__icon--alert { background: var(--color-danger-light); color: var(--color-danger); }

        .activity-item__icon svg {
            width: 16px;
            height: 16px;
        }

        .activity-item__content {
            flex: 1;
            min-width: 0;
        }

        .activity-item__title {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--color-gray-800);
        }

        .activity-item__time {
            display: block;
            font-size: 12px;
            color: var(--color-gray-400);
            font-weight: 500;
        }

        .activity-item__status {
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 999px;
        }

        .status--success { background: var(--color-success-light); color: var(--color-success); }
        .status--info { background: var(--color-primary-light); color: var(--color-primary); }
        .status--danger { background: var(--color-danger-light); color: var(--color-danger); }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .panel__header {
                flex-direction: column;
                align-items: stretch;
            }

            .panel__stats {
                text-align: left;
            }

            .stat-total {
                text-align: left;
            }

            .chart-legend {
                gap: 12px;
                font-size: 12px;
            }

            .quick-stat {
                flex-wrap: wrap;
            }

            .metric-card {
                padding: 20px;
            }

            .metric-card__value {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .chart-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .recent-activity {
                padding: 12px 16px 16px;
            }

            .activity-item {
                padding: 8px 0;
            }
        }

        /* ===== Accessibility ===== */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus styles */
        .btn-refresh:focus-visible,
        .btn-more:focus-visible,
        .link-view-all:focus-visible {
            outline: 2px solid var(--color-primary);
            outline-offset: 2px;
        }

        .chart-hit:focus-visible {
            outline: 2px solid var(--color-primary);
            outline-offset: 2px;
            r: 18;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chart = document.getElementById('activity-chart');
            if (!chart) return;

            const svg = chart.querySelector('.chart-svg');
            const tooltip = document.getElementById('chart-tooltip');
            const tooltipContent = tooltip?.querySelector('.chart-tooltip__content');
            const emptyState = chart.querySelector('.chart-empty-state');
            const updated = document.getElementById('chart-updated');
            const totalUsers = document.getElementById('total-users');
            const refreshBtn = document.getElementById('refresh-chart');
            const chartUrl = chart.dataset.url;

            let currentData = null;

            // Initial data from PHP
            window.coopbestInitialChart = @json($chartData);

            function pointsFor(values, maxValue) {
                const width = 700;
                const height = 190;
                const left = 38;
                const top = 34;
                const step = values.length > 1 ? width / (values.length - 1) : width;

                return values.map(function(value, index) {
                    const x = left + (index * step);
                    const y = top + height - ((Number(value) || 0) / maxValue * height);
                    return [x, y];
                });
            }

            function pathFrom(points) {
                return points.map(function(point, index) {
                    return (index === 0 ? 'M' : 'L') + point[0].toFixed(2) + ' ' + point[1].toFixed(2);
                }).join(' ');
            }

            function formatValue(key, value) {
                const num = Number(value) || 0;
                if (key === 'sales') {
                    return 'RM ' + num.toLocaleString('ms-MY', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
                return num.toLocaleString('ms-MY') + ' rekod';
            }

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            function updateTooltip(target) {
                if (!tooltip || !tooltipContent) return;

                const svgRect = svg.getBoundingClientRect();
                const chartRect = chart.getBoundingClientRect();
                const cx = parseFloat(target.dataset.cx);
                const cy = parseFloat(target.dataset.cy);
                const left = (cx / 760 * svgRect.width) + svgRect.left - chartRect.left;
                const top = (cy / 280 * svgRect.height) + svgRect.top - chartRect.top;

                tooltipContent.innerHTML =
                    '<strong>' + escapeHtml(target.dataset.date) + '</strong>' +
                    '<span>' + escapeHtml(target.dataset.series) + ': ' + escapeHtml(target.dataset.value) + '</span>';

                tooltip.style.left = left + 'px';
                tooltip.style.top = Math.max(20, top - 8) + 'px';
                tooltip.hidden = false;

                // Update active state
                svg.querySelectorAll('.chart-point.active').forEach(function(el) {
                    el.classList.remove('active');
                });
                const point = target.nextElementSibling;
                if (point) point.classList.add('active');
            }

            function hideTooltip() {
                if (tooltip) tooltip.hidden = true;
                svg.querySelectorAll('.chart-point.active').forEach(function(el) {
                    el.classList.remove('active');
                });
            }

            function render(data) {
                currentData = data;
                const labels = data.labels || [];
                const series = [
                    { key: 'sales', label: 'Jualan', color: '#2563EB', width: 4 },
                    { key: 'orders', label: 'Tempahan', color: '#60A5FA', width: 3.5 },
                    { key: 'imports', label: 'Import', color: '#10B981', width: 3.5 }
                ];

                const allValues = series.flatMap(function(item) {
                    return (data[item.key] || []).map(Number);
                });
                const maxValue = Math.max(1, ...allValues);
                const hasData = allValues.some(function(v) { return v > 0; });

                // Show/hide empty state
                emptyState.hidden = hasData;

                let markup = '';

                // Grid lines
                markup += '<g fill="none">';
                for (let i = 0; i <= 4; i++) {
                    const y = 34 + (i * 47.5);
                    markup += '<path d="M38 ' + y + 'H738" stroke="#eef2f7" stroke-width="1"/>';
                }
                markup += '</g>';

                // Series
                series.forEach(function(item) {
                    const values = data[item.key] || [];
                    if (!values.length) return;

                    const points = pointsFor(values, maxValue);
                    markup += '<path d="' + pathFrom(points) + '" fill="none" stroke="' + item.color + '" stroke-width="' + item.width + '" stroke-linecap="round" stroke-linejoin="round"/>';

                    points.forEach(function(point, index) {
                        const value = Number(values[index]) || 0;
                        const cx = point[0].toFixed(2);
                        const cy = point[1].toFixed(2);
                        const date = labels[index] || '-';
                        const formatted = formatValue(item.key, value);

                        markup += '<circle class="chart-hit" tabindex="0" cx="' + cx + '" cy="' + cy + '" r="14" fill="transparent" ' +
                            'data-cx="' + cx + '" data-cy="' + cy + '" ' +
                            'data-date="' + escapeHtml(date) + '" ' +
                            'data-series="' + escapeHtml(item.label) + '" ' +
                            'data-value="' + escapeHtml(formatted) + '"></circle>';
                        markup += '<circle class="chart-point" cx="' + cx + '" cy="' + cy + '" r="4" fill="' + item.color + '" stroke="#fff" stroke-width="2.5"></circle>';
                    });
                });

                // Labels
                labels.forEach(function(label, index) {
                    const x = 38 + (index * (700 / Math.max(1, labels.length - 1)));
                    markup += '<text x="' + x.toFixed(2) + '" y="248" text-anchor="middle" fill="#64748B" font-size="12" font-weight="600">' + escapeHtml(label) + '</text>';
                });

                svg.innerHTML = markup;

                // Event listeners
                svg.querySelectorAll('.chart-hit').forEach(function(el) {
                    el.addEventListener('mouseenter', function() { updateTooltip(this); });
                    el.addEventListener('focus', function() { updateTooltip(this); });
                    el.addEventListener('click', function(e) {
                        e.stopPropagation();
                        updateTooltip(this);
                    });
                    el.addEventListener('mouseleave', hideTooltip);
                    el.addEventListener('blur', hideTooltip);
                });

                // Click outside to hide tooltip
                document.addEventListener('click', function(e) {
                    if (!chart.contains(e.target)) hideTooltip();
                });
            }

            async function refreshChart() {
                if (!chartUrl) return;

                try {
                    const response = await fetch(chartUrl, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) throw new Error('Network response was not ok');

                    const payload = await response.json();

                    if (payload.chart) {
                        render(payload.chart);
                    }

                    if (payload.stats && totalUsers) {
                        const total = Number(payload.stats.students || 0) + Number(payload.stats.staff || 0);
                        totalUsers.textContent = total.toLocaleString();
                    }

                    if (updated) {
                        const time = payload.generated_at || new Date().toLocaleString('ms-MY', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        updated.innerHTML = '<span class="chart-updated__dot"></span> Dikemaskini: ' + time;
                    }
                } catch (error) {
                    if (updated) {
                        updated.textContent = 'Gagal memuatkan data';
                    }
                }
            }

            // Initial render
            render(window.coopbestInitialChart || {});

            // Auto-refresh every 30 seconds
            let refreshInterval = setInterval(refreshChart, 30000);

            // Manual refresh
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    refreshChart();
                    // Rotate animation
                    this.querySelector('svg').style.transition = 'transform 0.5s ease';
                    this.querySelector('svg').style.transform = 'rotate(360deg)';
                    setTimeout(function() {
                        refreshBtn.querySelector('svg').style.transform = '';
                    }, 500);
                });
            }

            // Cleanup interval on page hide
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    clearInterval(refreshInterval);
                } else {
                    refreshInterval = setInterval(refreshChart, 30000);
                    refreshChart();
                }
            });
        });
    </script>
@endpush
