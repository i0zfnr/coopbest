@extends('layouts.app')

@section('title', 'Staff Dashboard')
@section('page-title', 'Staff Dashboard')
@section('page-subtitle', 'Operasi tempahan, stok dan jualan koperasi.')

@section('page-actions')
    <a class="link-button" href="{{ route('staff.tempahan.index') }}">Tempahan</a>
    <a class="link-button secondary" href="{{ route('staff.stok.index') }}">Stok</a>
    <a class="link-button secondary" href="{{ route('staff.jualan.index') }}">Jualan</a>
@endsection

@section('content')
    <div class="card-grid">
        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                </span>
                <span>No Pekerja</span>
            </div>
            <div class="metric-row">
                <strong style="font-size:26px">{{ $user->no_pekerja }}</strong>
                <span class="badge success">Staff</span>
            </div>
        </section>

        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg>
                </span>
                <span>Jawatan</span>
            </div>
            <div class="metric-row">
                <strong style="font-size:22px">{{ $user->jawatan ?? '-' }}</strong>
            </div>
        </section>

        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                </span>
                <span>Status</span>
            </div>
            <div class="metric-row">
                <strong>{{ $user->status_aktif ? 'Aktif' : 'Tidak Aktif' }}</strong>
                <span class="badge {{ $user->status_aktif ? 'success' : 'danger' }}">{{ $user->status_aktif ? 'Online' : 'Off' }}</span>
            </div>
        </section>
    </div>

    <div class="dashboard-grid">
        <section class="panel chart-card">
            <div class="chart-head">
                <div>
                    <h2>Operasi Harian</h2>
                    <p>Visual ringkas aktiviti tempahan, stok dan jualan.</p>
                </div>
                <span class="badge success">Live</span>
            </div>
            <div class="fake-chart"></div>
        </section>

        <aside class="panel panel-pad">
            <h2 style="margin:0 0 16px">Profil Staff</h2>
            <table>
                <tr><th>Nama</th><td>{{ $user->nama }}</td></tr>
                <tr><th>NRIC</th><td>{{ $user->nric }}</td></tr>
                <tr><th>Email</th><td>{{ $user->email ?? '-' }}</td></tr>
                <tr><th>No Telefon</th><td>{{ $user->no_tel ?? '-' }}</td></tr>
            </table>
        </aside>
    </div>
@endsection
