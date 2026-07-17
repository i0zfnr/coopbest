@extends('layouts.app')

@section('title', 'Manage Students')
@section('page-title', 'Manage Student / Ahli')
@section('page-subtitle', 'Kemaskini profil dan password ahli koperasi.')

@section('content')
    {{-- Status Message with Auto-Dismiss --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <span>{{ session('status') }}</span>
            <button class="alert-close" type="button" aria-label="Close notification">&times;</button>
        </div>
    @endif

    <section class="panel" style="overflow:hidden; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);">
        {{-- Panel Header --}}
        <div class="panel-pad" style="display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; padding: 20px 24px;">
            <div>
                <h2 style="margin:0; font-size: 18px; font-weight: 600; color: #0F172A; letter-spacing: -0.01em;">Student / Ahli</h2>
                <p style="margin:4px 0 0; font-size: 14px; color:#64748B;">Senarai ahli yang boleh login menggunakan No Matrik dan password NRIC.</p>
            </div>
            <div style="display: flex; gap: 12px; align-items: center;">
                <span class="badge success" style="background: #ECFDF5; color: #10B981; padding: 4px 12px; border-radius: 100px; font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 8px; height: 8px; background: #10B981; border-radius: 50%; display: inline-block;"></span>
                    {{ $students->count() }} rekod
                </span>
                {{-- Optional Add Button --}}
                <a href="{{ route('admin.users.create', ['type' => 'student']) }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #0b3b5c; color: white; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; transition: background 0.2s;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Ahli
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div style="overflow-x: auto; padding: 0 4px;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0; font-size: 14px; min-width: 600px;">
                <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                    <tr>
                        <th style="padding: 12px 16px; text-align: left; font-weight: 500; color: #475569; letter-spacing: 0.02em; text-transform: uppercase; font-size: 12px;">Nama</th>
                        <th style="padding: 12px 16px; text-align: left; font-weight: 500; color: #475569; letter-spacing: 0.02em; text-transform: uppercase; font-size: 12px;">No Matrik</th>
                        <th style="padding: 12px 16px; text-align: left; font-weight: 500; color: #475569; letter-spacing: 0.02em; text-transform: uppercase; font-size: 12px;">NRIC</th>
                        <th style="padding: 12px 16px; text-align: left; font-weight: 500; color: #475569; letter-spacing: 0.02em; text-transform: uppercase; font-size: 12px;">Semester</th>
                        <th style="padding: 12px 16px; text-align: right; font-weight: 500; color: #475569; letter-spacing: 0.02em; text-transform: uppercase; font-size: 12px; width: 120px;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr style="border-bottom: 1px solid #E2E8F0; transition: background 0.15s; background: white;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                            <td style="padding: 14px 16px; color: #0F172A; font-weight: 500;">{{ $student->nama }}</td>
                            <td style="padding: 14px 16px; color: #475569;">
                                <code style="background: #F1F5F9; padding: 2px 8px; border-radius: 4px; font-size: 13px; color: #334155;">{{ $student->no_matrik }}</code>
                            </td>
                            <td style="padding: 14px 16px; color: #475569; font-family: monospace; letter-spacing: 0.5px;">{{ $student->nric ? substr($student->nric, 0, 6).'****' : '-' }}</td>
                            <td style="padding: 14px 16px; color: #475569;">
                                <span style="background: #eff8ff; color: #175cd3; padding: 2px 10px; border-radius: 100px; font-size: 12px; font-weight: 500;">Semester {{ $student->semester }}</span>
                            </td>
                            <td style="padding: 14px 16px; text-align: right;">
                                <a class="link-button" href="{{ route('admin.users.edit', ['type' => 'student', 'id' => $student->id_ahli]) }}" 
                                   style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #0b3b5c; color: white; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 500; transition: all 0.15s; border: none; cursor: pointer;"
                                   onmouseover="this.style.background='#092c42'; this.style.boxShadow='0 1px 3px rgba(11,59,92,0.2)'" 
                                   onmouseout="this.style.background='#0b3b5c'; this.style.boxShadow='none'">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 48px 16px; text-align: center; color: #64748B; background: white;">
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    <span style="font-size: 15px;">Tiada rekod student.</span>
                                    <span style="font-size: 13px; color: #94A3B8;">Klik "Tambah Ahli" untuk mendaftar pelajar baru.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Optional Footer with Pagination (if needed) --}}
        @if(method_exists($students, 'links'))
            <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; background: #F8FAFC; border-radius: 0 0 16px 16px;">
                {{ $students->links() }}
            </div>
        @endif
    </section>

    {{-- Inline Styles for Alert Dismissible --}}
    <style>
        .alert-dismissible {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: #ECFDF5;
            border: 1px solid #abf0d5;
            border-radius: 12px;
            color: #10B981;
            margin-bottom: 24px;
            animation: slideDown 0.3s ease-out;
            position: relative;
        }
        .alert-dismissible .alert-icon {
            flex-shrink: 0;
        }
        .alert-dismissible .alert-close {
            background: transparent;
            border: none;
            font-size: 22px;
            line-height: 1;
            color: #10B981;
            cursor: pointer;
            margin-left: auto;
            padding: 0 4px;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .alert-dismissible .alert-close:hover {
            opacity: 1;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Panel refinements */
        .panel {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
        }
        .panel-pad {
            padding: 20px 24px;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .panel-pad {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px;
            }
            .panel-pad > div:last-child {
                width: 100%;
                justify-content: space-between;
            }
            table {
                font-size: 13px;
            }
            th, td {
                padding: 10px 12px !important;
            }
            .link-button {
                padding: 4px 12px !important;
                font-size: 12px !important;
            }
        }
    </style>

    {{-- Auto-dismiss alert after 5 seconds --}}
    @if (session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const alert = document.querySelector('.alert-dismissible');
                if (alert) {
                    setTimeout(() => {
                        alert.style.transition = 'opacity 0.5s, transform 0.5s';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';
                        setTimeout(() => alert.remove(), 500);
                    }, 5000);

                    const closeBtn = alert.querySelector('.alert-close');
                    if (closeBtn) {
                        closeBtn.addEventListener('click', () => {
                            alert.style.opacity = '0';
                            alert.style.transform = 'translateY(-10px)';
                            setTimeout(() => alert.remove(), 500);
                        });
                    }
                }
            });
        </script>
    @endif
@endsection
