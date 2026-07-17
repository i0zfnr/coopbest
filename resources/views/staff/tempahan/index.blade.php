@extends('layouts.app')

@section('title', 'Tempahan')
@section('page-title', 'Tempahan')
@section('page-subtitle', 'Semak tempahan student dan kemaskini status.')

@section('content')
    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert--success" role="alert">
            <svg class="alert__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <div>
                <strong>Berjaya!</strong>
                <span>{{ session('success') }}</span>
            </div>
            <button class="alert__close" type="button" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert--danger" role="alert">
            <svg class="alert__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <strong>Ralat!</strong>
                <span>{{ session('error') }}</span>
            </div>
            <button class="alert__close" type="button" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    {{-- Stats Overview --}}
    <div class="stats-grid">
        <div class="stat-card stat-card--total">
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
            </div>
            <div class="stat-card__content">
                <span class="stat-card__label">Jumlah Tempahan</span>
                <strong class="stat-card__value">{{ $orders->total() }}</strong>
            </div>
        </div>

        <div class="stat-card stat-card--pending">
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="stat-card__content">
                <span class="stat-card__label">Menunggu</span>
                <strong class="stat-card__value">{{ $orders->where('status', 'pending')->count() }}</strong>
            </div>
        </div>

        <div class="stat-card stat-card--processing">
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                </svg>
            </div>
            <div class="stat-card__content">
                <span class="stat-card__label">Diproses</span>
                <strong class="stat-card__value">{{ $orders->where('status', 'processing')->count() }}</strong>
            </div>
        </div>

        <div class="stat-card stat-card--completed">
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="stat-card__content">
                <span class="stat-card__label">Selesai</span>
                <strong class="stat-card__value">{{ $orders->where('status', 'completed')->count() }}</strong>
            </div>
        </div>
    </div>

    {{-- Orders Table --}}
    <section class="panel panel--orders">
        <div class="panel__header">
            <div class="panel__title-group">
                <h2 class="panel__title">Senarai Tempahan</h2>
                <p class="panel__subtitle">Urus dan kemaskini status tempahan pelajar.</p>
            </div>
            <div class="panel__actions">
                <button class="btn btn--ghost btn--sm" id="exportOrders" aria-label="Eksport data">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Eksport
                </button>
                <button class="btn btn--primary btn--sm" id="refreshOrders" aria-label="Muat semula">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 4v6h-6"/>
                        <path d="M1 20v-6h6"/>
                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/>
                        <path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/>
                    </svg>
                    Muat Semula
                </button>
            </div>
        </div>

        <div class="panel__body panel__body--no-padding">
            {{-- Table Controls --}}
            <div class="table-controls">
                <div class="search-wrapper">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" class="search-input" placeholder="Cari tempahan..." id="tableSearch" aria-label="Cari tempahan">
                </div>
                <div class="filter-group">
                    <select class="filter-select" id="statusFilter" aria-label="Tapis mengikut status">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn--ghost btn--sm" id="resetFilters">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9m0 0v6m0-6h-6"/>
                        </svg>
                        Set Semula
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table--orders">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-student">Pelajar</th>
                            <th class="col-matrik">No Matrik</th>
                            <th class="col-item">Item</th>
                            <th class="col-quantity">Kuantiti</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="orderTableBody">
                        @forelse ($orders as $order)
                            <tr class="order-row" 
                                data-id="{{ $order->tempahan_id }}"
                                data-status="{{ $order->status }}"
                                data-student="{{ strtolower($order->nama ?? '') }}"
                                data-matrik="{{ $order->no_matrik }}"
                                data-item="{{ strtolower($order->item ?? '') }}">
                                <td class="col-id">
                                    <span class="order-id">#{{ $order->tempahan_id }}</span>
                                </td>
                                <td class="col-student">
                                    <div class="student-info">
                                        <div class="student-avatar" style="background:{{ '#' . substr(md5($order->nama ?? $order->no_matrik), 0, 6) }}">
                                            {{ strtoupper(substr($order->nama ?? 'U', 0, 2)) }}
                                        </div>
                                        <span>{{ $order->nama ?? 'Pelajar' }}</span>
                                    </div>
                                </td>
                                <td class="col-matrik">{{ $order->no_matrik }}</td>
                                <td class="col-item">
                                    <span class="item-name">{{ $order->item ?? '-' }}</span>
                                </td>
                                <td class="col-quantity">
                                    <span class="quantity-badge">{{ $order->quantity }}</span>
                                </td>
                                <td class="col-status">
                                    <span class="status-badge status-{{ $order->status }}">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="col-actions">
                                    <div class="action-group">
                                        <form id="tempahan-update-{{ $order->tempahan_id }}" 
                                              method="POST" 
                                              action="{{ route('staff.tempahan.update', $order->tempahan_id) }}" 
                                              class="update-form">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="status-select" aria-label="Kemaskini status">
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn-update" title="Kemaskini status">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"/>
                                                    <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <form method="POST" 
                                              action="{{ route('staff.tempahan.destroy', $order->tempahan_id) }}" 
                                              class="delete-form"
                                              onsubmit="return confirm('Padam tempahan #{{ $order->tempahan_id }} ini? Tindakan ini tidak boleh dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Padam tempahan">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                                        </svg>
                                        <p>Tiada tempahan dijumpai.</p>
                                        <span>Tempahan akan muncul di sini selepas pelajar membuat pesanan.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer --}}
            <div class="table-footer">
                <div class="table-footer__info">
                    Menunjukkan <strong>{{ $orders->firstItem() ?? 0 }}</strong> - <strong>{{ $orders->lastItem() ?? 0 }}</strong>
                    daripada <strong>{{ $orders->total() }}</strong> tempahan
                </div>
                <div class="table-footer__pagination">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </section>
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
            --color-info-light: #EFF6FF;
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
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== Alerts ===== */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            border: 1px solid transparent;
            position: relative;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert--success {
            background: var(--color-success-light);
            border-color: #b8e6d8;
            color: #0b6e54;
        }

        .alert--danger {
            background: var(--color-danger-light);
            border-color: #fccdca;
            color: #a62b21;
        }

        .alert__icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
        }

        .alert strong {
            display: block;
            font-size: 14px;
        }

        .alert span {
            font-size: 14px;
        }

        .alert__close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: inherit;
            opacity: 0.6;
            transition: opacity var(--transition);
            padding: 0 4px;
            line-height: 1;
        }

        .alert__close:hover {
            opacity: 1;
        }

        /* ===== Stats Grid ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: 20px 24px;
            border: 1px solid var(--color-gray-200);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all var(--transition);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .stat-card__icon {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card--total .stat-card__icon {
            background: var(--color-primary-light);
            color: var(--color-primary);
        }

        .stat-card--pending .stat-card__icon {
            background: var(--color-warning-light);
            color: var(--color-warning);
        }

        .stat-card--processing .stat-card__icon {
            background: var(--color-info-light);
            color: var(--color-info);
        }

        .stat-card--completed .stat-card__icon {
            background: var(--color-success-light);
            color: var(--color-success);
        }

        .stat-card__icon svg {
            width: 20px;
            height: 20px;
        }

        .stat-card__content {
            flex: 1;
        }

        .stat-card__label {
            display: block;
            font-size: 13px;
            color: var(--color-gray-500);
            font-weight: 500;
        }

        .stat-card__value {
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: var(--color-gray-900);
            line-height: 1.2;
        }

        /* ===== Panels ===== */
        .panel {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-gray-200);
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
            overflow: hidden;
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
            flex-wrap: wrap;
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

        .panel__actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
            align-items: center;
            flex-wrap: wrap;
        }

        .panel__body--no-padding {
            padding: 0;
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 13px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
            white-space: nowrap;
            background: transparent;
        }

        .btn--primary {
            background: var(--color-primary);
            color: #fff;
        }

        .btn--primary:hover {
            background: var(--color-primary-dark);
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .btn--ghost {
            color: var(--color-gray-600);
            border-color: var(--color-gray-200);
        }

        .btn--ghost:hover {
            background: var(--color-gray-50);
            border-color: var(--color-gray-300);
        }

        .btn--sm {
            padding: 6px 14px;
            font-size: 13px;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        /* ===== Table Controls ===== */
        .table-controls {
            padding: 16px 20px;
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--color-gray-100);
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--color-gray-400);
        }

        .search-input {
            width: 100%;
            padding: 8px 12px 8px 38px;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-sm);
            font-size: 14px;
            background: #fff;
            transition: all var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px var(--color-primary-light);
        }

        .filter-group {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 8px 36px 8px 12px;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-sm);
            font-size: 14px;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667085' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 12px center;
            background-size: 12px;
            appearance: none;
            cursor: pointer;
            transition: all var(--transition);
            min-width: 140px;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px var(--color-primary-light);
        }

        /* ===== Table ===== */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table thead {
            background: var(--color-gray-50);
            border-bottom: 1px solid var(--color-gray-200);
        }

        .table thead th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--color-gray-600);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-gray-100);
            color: var(--color-gray-700);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: var(--color-gray-50);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Column widths */
        .col-id { min-width: 80px; }
        .col-student { min-width: 160px; }
        .col-matrik { min-width: 130px; }
        .col-item { min-width: 150px; }
        .col-quantity { min-width: 80px; }
        .col-status { min-width: 120px; }
        .col-actions { min-width: 200px; }

        /* Order ID */
        .order-id {
            font-weight: 600;
            color: var(--color-gray-500);
            font-size: 13px;
        }

        /* Student info */
        .student-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 11px;
            color: #fff;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        /* Item name */
        .item-name {
            font-weight: 500;
            color: var(--color-gray-700);
        }

        /* Quantity */
        .quantity-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            padding: 2px 10px;
            background: var(--color-gray-100);
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
            color: var(--color-gray-600);
        }

        /* ===== Status Badges ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .status-pending {
            background: var(--color-warning-light);
            color: var(--color-warning);
        }

        .status-pending .status-dot {
            background: var(--color-warning);
            animation: pulse-dot 1.5s ease-in-out infinite;
        }

        .status-processing {
            background: var(--color-info-light);
            color: var(--color-info);
        }

        .status-processing .status-dot {
            background: var(--color-info);
            animation: pulse-dot 1.5s ease-in-out infinite;
        }

        .status-completed {
            background: var(--color-success-light);
            color: var(--color-success);
        }

        .status-completed .status-dot {
            background: var(--color-success);
        }

        .status-cancelled {
            background: var(--color-danger-light);
            color: var(--color-danger);
        }

        .status-cancelled .status-dot {
            background: var(--color-danger);
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        /* ===== Action Group ===== */
        .action-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .update-form {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-select {
            padding: 5px 30px 5px 10px;
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 500;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%23667085' d='M5 7L1 3h8z'/%3E%3C/svg%3E") no-repeat right 8px center;
            background-size: 10px;
            appearance: none;
            cursor: pointer;
            transition: all var(--transition);
            min-width: 100px;
        }

        .status-select:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px var(--color-primary-light);
        }

        .btn-update,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all var(--transition);
            background: transparent;
            color: var(--color-gray-400);
            flex-shrink: 0;
        }

        .btn-update:hover {
            background: var(--color-primary-light);
            color: var(--color-primary);
        }

        .btn-delete:hover {
            background: var(--color-danger-light);
            color: var(--color-danger);
        }

        .btn-update svg,
        .btn-delete svg {
            width: 16px;
            height: 16px;
        }

        /* ===== Table Footer ===== */
        .table-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--color-gray-100);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .table-footer__info {
            font-size: 14px;
            color: var(--color-gray-500);
        }

        .table-footer__info strong {
            color: var(--color-gray-700);
        }

        .table-footer__pagination {
            display: flex;
            gap: 4px;
        }

        .table-footer__pagination .pagination {
            margin: 0;
        }

        /* ===== Empty State ===== */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            text-align: center;
            color: var(--color-gray-400);
        }

        .empty-state svg {
            width: 48px;
            height: 48px;
            color: var(--color-gray-300);
            margin-bottom: 12px;
        }

        .empty-state p {
            font-weight: 600;
            color: var(--color-gray-600);
            margin: 0 0 4px;
            font-size: 16px;
        }

        .empty-state span {
            font-size: 14px;
        }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card__value {
                font-size: 20px;
            }

            .panel__header {
                flex-direction: column;
                align-items: stretch;
            }

            .panel__actions {
                flex-wrap: wrap;
            }

            .table-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .search-wrapper {
                min-width: 0;
            }

            .filter-group {
                flex-wrap: wrap;
            }

            .filter-select {
                flex: 1;
                min-width: 120px;
            }

            .table-footer {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .table-footer__pagination {
                justify-content: center;
            }

            .action-group {
                flex-direction: column;
                align-items: stretch;
            }

            .update-form {
                flex-wrap: wrap;
            }

            .status-select {
                flex: 1;
                min-width: 120px;
            }

            .col-actions {
                min-width: 180px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .stat-card {
                padding: 12px 16px;
                gap: 10px;
            }

            .stat-card__icon {
                width: 36px;
                height: 36px;
            }

            .stat-card__icon svg {
                width: 16px;
                height: 16px;
            }

            .stat-card__value {
                font-size: 18px;
            }

            .table thead th,
            .table tbody td {
                padding: 8px 10px;
                font-size: 13px;
            }

            .student-avatar {
                width: 28px;
                height: 28px;
                font-size: 10px;
            }

            .status-badge {
                font-size: 11px;
                padding: 3px 10px;
            }

            .status-select {
                font-size: 11px;
                min-width: 90px;
                padding: 4px 28px 4px 8px;
            }

            .btn-update,
            .btn-delete {
                width: 28px;
                height: 28px;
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

        .btn:focus-visible,
        .search-input:focus-visible,
        .filter-select:focus-visible,
        .status-select:focus-visible,
        .btn-update:focus-visible,
        .btn-delete:focus-visible,
        .alert__close:focus-visible {
            outline: 2px solid var(--color-primary);
            outline-offset: 2px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ===== Close Alerts =====
            document.querySelectorAll('.alert__close').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alert = this.closest('.alert');
                    alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                });
            });

            // Auto-close alerts after 5 seconds
            document.querySelectorAll('.alert').forEach(function(alert) {
                setTimeout(function() {
                    if (document.body.contains(alert)) {
                        alert.style.transition = 'opacity 0.5s ease, transform 0.3s ease';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';
                        setTimeout(function() {
                            if (document.body.contains(alert)) {
                                alert.remove();
                            }
                        }, 500);
                    }
                }, 5000);
            });

            // ===== Table Search Filter =====
            const searchInput = document.getElementById('tableSearch');
            const statusFilter = document.getElementById('statusFilter');
            const resetFilters = document.getElementById('resetFilters');
            const rows = document.querySelectorAll('.order-row');

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const statusValue = statusFilter.value;

                rows.forEach(function(row) {
                    const student = row.dataset.student || '';
                    const matrik = row.dataset.matrik || '';
                    const item = row.dataset.item || '';
                    const status = row.dataset.status || '';

                    const matchesSearch = student.includes(searchTerm) || 
                                         matrik.includes(searchTerm) || 
                                         item.includes(searchTerm);
                    const matchesStatus = !statusValue || status === statusValue;

                    row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);
            statusFilter.addEventListener('change', filterTable);

            resetFilters.addEventListener('click', function() {
                searchInput.value = '';
                statusFilter.value = '';
                filterTable();
            });

            // ===== Refresh Button =====
            const refreshBtn = document.getElementById('refreshOrders');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    const svg = this.querySelector('svg');
                    svg.style.transition = 'transform 0.6s ease';
                    svg.style.transform = 'rotate(360deg)';
                    setTimeout(function() {
                        svg.style.transform = '';
                    }, 600);
                    window.location.reload();
                });
            }

            // ===== Export Button =====
            const exportBtn = document.getElementById('exportOrders');
            if (exportBtn) {
                exportBtn.addEventListener('click', function() {
                    // Simple export - can be enhanced with actual export functionality
                    alert('Fungsi eksport akan dilaksanakan di sini.');
                });
            }

            // ===== Status Update Confirmation =====
            document.querySelectorAll('.update-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    const select = this.querySelector('.status-select');
                    const currentStatus = select.options[select.selectedIndex].text;
                    // Allow the form to submit - confirmation can be added if needed
                });
            });

            // ===== Auto-refresh status badges every 30 seconds =====
            // This simulates real-time updates - in production, you'd use WebSocket or Server-Sent Events
            let refreshInterval = setInterval(function() {
                // Optional: Check for new orders or status changes
                // For now, just update the "pending" and "processing" dots animation
                document.querySelectorAll('.status-pending .status-dot, .status-processing .status-dot')
                    .forEach(function(dot) {
                        // Reset animation to keep it running smoothly
                        dot.style.animation = 'none';
                        setTimeout(function() {
                            dot.style.animation = 'pulse-dot 1.5s ease-in-out infinite';
                        }, 10);
                    });
            }, 30000);

            // Cleanup on page hide
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    clearInterval(refreshInterval);
                }
            });

            // ===== Status Color Helper =====
            // This ensures status badges display correctly even if new statuses are added
            const statusMap = {
                'pending': 'status-pending',
                'processing': 'status-processing',
                'completed': 'status-completed',
                'cancelled': 'status-cancelled'
            };

            document.querySelectorAll('.status-badge').forEach(function(badge) {
                const text = badge.textContent.trim().toLowerCase();
                if (statusMap[text]) {
                    badge.className = 'status-badge ' + statusMap[text];
                }
            });
        });
    </script>
@endpush