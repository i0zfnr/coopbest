@extends('layouts.app')

@section('title', 'Student Profile')
@section('page-title', 'Profil Student')
@section('page-subtitle', 'Maklumat akaun ahli koperasi.')

@section('content')
    <section class="student-hero">
        <div>
            <h2>{{ $user->nama }}</h2>
            <p>{{ $user->no_matrik }} · {{ $user->semester ?? 'Semester belum ditetapkan' }}</p>
        </div>
        <div class="student-actions">
            <a class="link-button" href="{{ route('student.tempahan.index') }}">Tempahan</a>
            <a class="link-button secondary" href="{{ route('auth.dashboard') }}">Dashboard</a>
        </div>
    </section>

    <section class="panel panel-pad">
        <h2 style="margin:0 0 16px">Butiran Akaun</h2>
        <div class="info-list">
            <div class="info-row"><span>No Matrik</span><strong>{{ $user->no_matrik }}</strong></div>
            <div class="info-row"><span>NRIC</span><strong>{{ $user->nric }}</strong></div>
            <div class="info-row"><span>Email</span><strong>{{ $user->email ?? '-' }}</strong></div>
            <div class="info-row"><span>No Telefon</span><strong>{{ $user->no_tel ?? '-' }}</strong></div>
            <div class="info-row"><span>Semester</span><strong>{{ $user->semester ?? '-' }}</strong></div>
            <div class="info-row"><span>Program</span><strong>{{ $user->program ?? '-' }}</strong></div>
            <div class="info-row"><span>Baki E-Wallet</span><strong>RM {{ number_format((float) $user->baki_ewallet, 2) }}</strong></div>
        </div>
    </section>
@endsection
