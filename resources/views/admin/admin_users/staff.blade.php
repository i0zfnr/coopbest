@extends('layouts.app')

@section('title', 'Manage Staff')
@section('page-title', 'Manage Staff')
@section('page-subtitle', 'Kemaskini profil dan password pekerja koperasi.')

@section('content')
    {{-- Alert Messages --}}
    @if (session('status'))
        <div class="alert success" role="alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span>{{ session('status') }}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert danger" role="alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>{{ $errors->first() }}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    {{-- Add Staff Form --}}
    <section class="panel" style="margin-bottom:24px">
        <div class="panel-pad">
            <div class="section-header">
                <div>
                    <h2 class="section-title">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/>
                            <line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                        Tambah Staff
                    </h2>
                    <p class="section-subtitle">Tambah pekerja baru. Jika password dikosongkan, sistem akan guna password default <strong>staff12345</strong>.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.staff.store') }}" class="form-grid">
                @csrf
                <div class="form-group">
                    <label for="no_pekerja">
                        <span class="label-text">No Pekerja</span>
                        <span class="required-badge">Required</span>
                    </label>
                    <input 
                        type="text" 
                        id="no_pekerja"
                        name="no_pekerja" 
                        value="{{ old('no_pekerja') }}" 
                        placeholder="e.g. STAFF-007" 
                        required
                        autofocus
                    >
                    <small class="helper-text">Format: STAFF-XXX atau nombor rujukan pekerjaan</small>
                </div>

                <div class="form-group">
                    <label for="nama">
                        <span class="label-text">Nama</span>
                        <span class="required-badge">Required</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama"
                        name="nama" 
                        value="{{ old('nama') }}" 
                        placeholder="Nama penuh staff" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="nric">
                        <span class="label-text">NRIC</span>
                        <span class="required-badge">Required</span>
                    </label>
                    <input 
                        type="text" 
                        id="nric"
                        name="nric" 
                        value="{{ old('nric') }}" 
                        placeholder="e.g. 820101010007" 
                        required
                        maxlength="12"
                        pattern="[0-9]{12}"
                        title="Sila masukkan 12 digit nombor IC"
                    >
                    <small class="helper-text">12 digit nombor kad pengenalan</small>
                </div>

                <div class="form-group">
                    <label for="jawatan">
                        <span class="label-text">Jawatan</span>
                    </label>
                    <input 
                        type="text" 
                        id="jawatan"
                        name="jawatan" 
                        value="{{ old('jawatan') }}" 
                        placeholder="e.g. Pembantu Kedai"
                    >
                </div>

                <div class="form-group">
                    <label for="no_tel">
                        <span class="label-text">No Telefon</span>
                    </label>
                    <input 
                        type="tel" 
                        id="no_tel"
                        name="no_tel" 
                        value="{{ old('no_tel') }}" 
                        placeholder="e.g. 012-3456789"
                    >
                </div>

                <div class="form-group">
                    <label for="email">
                        <span class="label-text">Email</span>
                    </label>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="staff@example.com"
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        <span class="label-text">Password</span>
                        <span class="optional-badge">Optional</span>
                    </label>
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        placeholder="Kosongkan untuk staff12345"
                        minlength="6"
                    >
                    <small class="helper-text">Minimum 6 aksara. Biarkan kosong untuk menggunakan default.</small>
                </div>

                <div class="form-group form-actions">
                    <button class="btn btn-primary" type="submit">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/>
                            <line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                        Tambah Staff
                    </button>
                    <button class="btn btn-secondary" type="reset">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="1 4 1 10 7 10"/>
                            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>
                        </svg>
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Staff List --}}
    <section class="panel" style="overflow:hidden">
        <div class="panel-pad">
            <div class="section-header">
                <div>
                    <h2 class="section-title">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        Senarai Staff
                    </h2>
                    <p class="section-subtitle">Senarai staff yang boleh login menggunakan NRIC dan password staff.</p>
                </div>
                <span class="badge success">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4"/>
                        <path d="M12 8h.01"/>
                    </svg>
                    {{ $staff->count() }} rekod
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="staff-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No Pekerja</th>
                        <th>NRIC</th>
                        <th>Jawatan</th>
                        <th class="actions-col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staff as $member)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar" style="background-color: {{ '#'.substr(md5($member->nama), 0, 6) }}">
                                        {{ strtoupper(substr($member->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="user-name">{{ $member->nama }}</div>
                                        <div class="user-email">{{ $member->email ?? 'Tiada email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><code class="badge-code">{{ $member->no_pekerja }}</code></td>
                            <td><span class="nric-text">{{ substr($member->nric, 0, 6) . '-' . substr($member->nric, 6, 2) . '-' . substr($member->nric, 8, 4) }}</span></td>
                            <td><span class="jawatan-badge">{{ $member->jawatan ?? '—' }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn btn-sm btn-edit" href="{{ route('admin.users.edit', ['type' => 'staff', 'id' => $member->id_pekerja]) }}" title="Edit staff">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', ['type' => 'staff', 'id' => $member->id_pekerja]) }}" onsubmit="return confirm('Padam staff ini? Tindakan ini tidak boleh dibatalkan.');" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit" title="Delete staff">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    <p style="color:#64748B;margin-top:8px;">Tiada rekod staff.</p>
                                    <p style="color:#94A3B8;font-size:14px;">Mulakan dengan menambah staff baru di atas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

{{-- Additional Styles --}}
<style>
    /* Modern Alert Styles */
    .alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        position: relative;
        border: 1px solid transparent;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert.success {
        background-color: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .alert.danger {
        background-color: #fef2f2;
        border-color: #fca5a5;
        color: #991b1b;
    }

    .alert-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: inherit;
        opacity: 0.5;
        margin-left: auto;
        padding: 0 4px;
        transition: opacity 0.2s;
    }

    .alert-close:hover {
        opacity: 1;
    }

    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .section-title svg {
        color: #4f46e5;
    }

    .section-subtitle {
        margin: 6px 0 0;
        color: #64748B;
        font-size: 14px;
    }

    /* Form Grid */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 14px;
        color: #334155;
    }

    .label-text {
        font-weight: 500;
    }

    .required-badge {
        font-size: 10px;
        font-weight: 600;
        color: #EF4444;
        background: #fee2e2;
        padding: 2px 8px;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .optional-badge {
        font-size: 10px;
        font-weight: 600;
        color: #6b7280;
        background: #f3f4f6;
        padding: 2px 8px;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input {
        padding: 10px 14px;
        border: 1.5px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
        background: #fafafa;
        color: #1a1a2e;
    }

    .form-group input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        background: #ffffff;
    }

    .form-group input::placeholder {
        color: #9ca3af;
    }

    .helper-text {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }

    .form-actions {
        grid-column: 1 / -1;
        display: flex;
        gap: 12px;
        margin-top: 8px;
        flex-wrap: wrap;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        justify-content: center;
    }

    .btn-primary {
        background: #4f46e5;
        color: white;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }

    .btn-primary:hover {
        background: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-sm {
        padding: 6px 14px;
        font-size: 13px;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563EB;
    }

    .btn-edit:hover {
        background: #dbeafe;
    }

    .btn-danger {
        background: #fef2f2;
        color: #EF4444;
    }

    .btn-danger:hover {
        background: #fee2e2;
    }

    /* Badge */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .badge.success {
        background: #ecfdf5;
        color: #065f46;
    }

    .badge-code {
        background: #F1F5F9;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #334155;
    }

    .jawatan-badge {
        background: #f3f4f6;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 13px;
        color: #374151;
        display: inline-block;
    }

    .nric-text {
        font-family: 'Courier New', monospace;
        font-size: 14px;
        color: #1a1a2e;
        letter-spacing: 0.5px;
    }

    /* Table Styles */
    .table-responsive {
        overflow-x: auto;
        padding: 0 24px 24px;
    }

    .staff-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .staff-table thead th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
    }

    .staff-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
        font-size: 14px;
    }

    .staff-table tbody tr:hover {
        background: #F8FAFC;
    }

    .actions-col {
        width: 180px;
        min-width: 160px;
    }

    /* User Cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        color: white;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .user-name {
        font-weight: 500;
        color: #1a1a2e;
    }

    .user-email {
        font-size: 13px;
        color: #6b7280;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .action-buttons .btn {
        white-space: nowrap;
    }

    /* Empty State */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
        }

        .section-header {
            flex-direction: column;
        }

        .staff-table thead th,
        .staff-table tbody td {
            padding: 8px 12px;
            font-size: 13px;
        }

        .actions-col {
            width: auto;
            min-width: 120px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }

        .table-responsive {
            padding: 0 12px 12px;
        }

        .user-cell {
            flex-direction: column;
            align-items: flex-start;
        }

        .avatar {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .staff-table thead {
            display: none;
        }

        .staff-table tbody td {
            display: block;
            padding: 8px 12px;
            border-bottom: none;
        }

        .staff-table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .staff-table tbody tr {
            display: block;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 12px;
            padding: 8px 0;
        }

        .staff-table tbody td:last-child {
            border-bottom: none;
        }

        .actions-col {
            width: 100%;
        }

        .action-buttons {
            flex-direction: row;
        }

        .action-buttons .btn {
            width: auto;
            flex: 1;
        }
    }
</style>