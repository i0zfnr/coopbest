@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit '.($type === 'student' ? 'Student' : 'Staff'))
@section('page-subtitle', 'Admin boleh kemaskini profil dan password.')

@php
    $backRoute = $type === 'student' ? route('admin.users.students') : route('admin.users.staff');
@endphp

@section('content')
    <section class="panel panel-pad">
        <form method="POST" action="{{ route('admin.users.update', ['type' => $type, 'id' => $profile->getKey()]) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div>
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" value="{{ old('nama', $profile->nama) }}" required>
                    @error('nama')<div style="color:#b91c1c;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="nric">NRIC</label>
                    <input id="nric" name="nric" value="{{ old('nric', $profile->nric) }}">
                    @error('nric')<div style="color:#b91c1c;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="no_tel">No Telefon</label>
                    <input id="no_tel" name="no_tel" value="{{ old('no_tel', $profile->no_tel) }}">
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" value="{{ old('email', $profile->email) }}">
                    @error('email')<div style="color:#b91c1c;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                @if ($type === 'student')
                    <div>
                        <label for="semester">Semester</label>
                        <input id="semester" name="semester" value="{{ old('semester', $profile->semester) }}">
                    </div>

                    <div>
                        <label for="program">Program</label>
                        <input id="program" name="program" value="{{ old('program', $profile->program) }}">
                    </div>
                @else
                    <div>
                        <label for="jawatan">Jawatan</label>
                        <input id="jawatan" name="jawatan" value="{{ old('jawatan', $profile->jawatan) }}">
                    </div>
                @endif

                <div>
                    <label for="password">Password Baru</label>
                    <input id="password" name="password" type="password" placeholder="Biarkan kosong jika tidak mahu ubah">
                    @error('password')<div style="color:#b91c1c;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px">
                <button class="button" type="submit">Simpan</button>
                <a class="link-button secondary" href="{{ $backRoute }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
