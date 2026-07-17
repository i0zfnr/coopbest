@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')
@section('page-subtitle', 'Profil ahli koperasi dan maklumat saham.')

@section('page-actions')
@endsection

@section('content')
    <section class="student-hero">
        <div>
            <h2>Selamat datang, {{ $user->nama }}</h2>
            <p>{{ $user->program ?? 'Ahli Koperasi' }} · {{ $user->semester ?? 'Semester belum ditetapkan' }}</p>
        </div>
        <div class="student-actions">
            <a class="link-button" href="{{ route('student.tempahan.index') }}">Buat Tempahan</a>
            <a class="link-button secondary" href="{{ route('student.profile') }}">Lihat Profil</a>
        </div>
    </section>

    <div class="card-grid">
        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5z"/></svg>
                </span>
                <span>No Matrik</span>
            </div>
            <div class="metric-row">
                <strong style="font-size:26px">{{ $user->no_matrik }}</strong>
                <span class="badge success">Ahli</span>
            </div>
        </section>

        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
                <span>SYER</span>
            </div>
            <div class="metric-row">
                <strong>RM {{ number_format((float) optional($user->saham)->syer, 2) }}</strong>
            </div>
        </section>

        <section class="panel metric">
            <div>
                <span class="metric-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                </span>
                <span>YURAN</span>
            </div>
            <div class="metric-row">
                <strong>RM {{ number_format((float) optional($user->saham)->yuran, 2) }}</strong>
            </div>
        </section>
    </div>

    <div class="dashboard-grid">
        <section class="panel chart-card">
            <div class="chart-head">
                <div>
                    <h2>Ringkasan Saham</h2>
                    <p>Perkembangan simpanan dan yuran ahli.</p>
                </div>
                <span class="badge success">Sem {{ $user->semester ?? '-' }}</span>
            </div>
            <div class="fake-chart"></div>
        </section>

        <aside class="panel panel-pad">
            <h2 style="margin:0 0 16px">Maklumat Ahli</h2>
            <div class="info-list">
                <div class="info-row"><span>Nama</span><strong>{{ $user->nama }}</strong></div>
                <div class="info-row"><span>NRIC</span><strong>{{ $user->nric }}</strong></div>
                <div class="info-row"><span>Semester</span><strong>{{ $user->semester ?? '-' }}</strong></div>
                <div class="info-row"><span>Program</span><strong>{{ $user->program ?? '-' }}</strong></div>
            </div>
        </aside>
    </div>
@endsection
