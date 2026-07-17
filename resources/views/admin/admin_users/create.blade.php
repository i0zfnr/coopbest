@extends('layouts.app')

@section('title', 'Tambah User')
@section('page-title', 'Tambah '.($type === 'student' ? 'Student / Ahli' : 'Staff'))
@section('page-subtitle', $type === 'student' ? 'Daftar ahli baru untuk login menggunakan No Matrik.' : 'Daftar staff baru untuk login menggunakan NRIC.')

@php
    $isStudent = $type === 'student';
    $backRoute = $isStudent ? route('admin.users.students') : route('admin.users.staff');
    $storeRoute = $isStudent ? route('admin.users.students.store') : route('admin.users.staff.store');
@endphp

@section('content')
    @if ($errors->any())
        <div class="alert danger">{{ $errors->first() }}</div>
    @endif

    <section class="panel panel-pad">
        <form method="POST" action="{{ $storeRoute }}">
            @csrf

            <div class="form-grid">
                @if ($isStudent)
                    <div>
                        <label for="no_matrik">No Matrik</label>
                        <input id="no_matrik" name="no_matrik" value="{{ old('no_matrik') }}" required>
                    </div>
                @else
                    <div>
                        <label for="no_pekerja">No Pekerja</label>
                        <input id="no_pekerja" name="no_pekerja" value="{{ old('no_pekerja') }}" required>
                    </div>
                @endif

                <div>
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" value="{{ old('nama') }}" required>
                </div>

                <div>
                    <label for="nric">NRIC</label>
                    <input id="nric" name="nric" value="{{ old('nric') }}" required>
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}">
                </div>

                <div>
                    <label for="no_tel">No Telefon</label>
                    <input id="no_tel" name="no_tel" value="{{ old('no_tel') }}">
                </div>

                @if ($isStudent)
                    <div>
                        <label for="semester">Semester</label>
                        <input id="semester" name="semester" value="{{ old('semester') }}" placeholder="Sem 1">
                    </div>

                    <div>
                        <label for="program">Program</label>
                        <input id="program" name="program" value="{{ old('program') }}">
                    </div>
                @else
                    <div>
                        <label for="jawatan">Jawatan</label>
                        <input id="jawatan" name="jawatan" value="{{ old('jawatan') }}">
                    </div>
                @endif

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="{{ $isStudent ? 'Kosongkan untuk guna NRIC' : 'Kosongkan untuk staff12345' }}">
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                <button class="button" type="submit">Tambah {{ $isStudent ? 'Student' : 'Staff' }}</button>
                <a class="link-button secondary" href="{{ $backRoute }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
