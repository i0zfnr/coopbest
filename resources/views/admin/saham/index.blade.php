@extends('layouts.app')

@section('title', 'Saham')
@section('page-title', 'Saham')
@section('page-subtitle', 'Urus syer, yuran dan dividen ahli.')

@section('content')
<style>
    :root {
        --bg: #f8fafc;
        --card: #ffffff;
        --border: #e2e8f0;
        --border-strong: #cbd5e1;
        --text: #0f172a;
        --muted: #64748b;
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --success: #16a34a;
        --success-hover: #15803d;
        --danger: #dc2626;
        --danger-hover: #b91c1c;
        --danger-bg: #fef2f2;
        --danger-border: #fca5a5;
        --radius: 14px;
        --shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
    }

    * {
        box-sizing: border-box;
    }

    .share-wrap {
        max-width: 1360px;
        margin: 0 auto;
        padding: 24px 16px 48px;
    }

    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .page-title h1 {
        margin: 0;
        font-size: 28px;
        line-height: 1.2;
        color: var(--text);
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .page-title p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 14px;
    }

    .box {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .box-head {
        padding: 16px 20px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .box-head h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
    }

    .box-head span {
        font-size: 13px;
        color: var(--muted);
    }

    .box-body {
        padding: 20px;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        border: 1px solid;
        background: var(--danger-bg);
        border-color: var(--danger-border);
        color: #991b1b;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 14px;
        align-items: end;
    }

    .field {
        grid-column: span 12;
    }

    .field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .field input,
    .field select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .field .help {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: var(--muted);
    }

    .field.is-invalid input,
    .field.is-invalid select {
        border-color: #fca5a5;
        background: #fffafa;
    }

    .invalid-feedback {
        margin-top: 6px;
        font-size: 12px;
        color: #dc2626;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        grid-column: span 12;
    }

    .button,
    .link-button {
        border: 0;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: transform .15s ease, background .2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .button {
        background: var(--primary);
        color: #fff;
    }

    .button:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
    }

    .link-button {
        background: #fff;
        color: var(--text);
        border: 1px solid var(--border);
    }

    .link-button:hover {
        background: #f8fafc;
    }

    .link-button.danger {
        color: var(--danger);
        border-color: #fecaca;
    }

    .link-button.danger:hover {
        background: var(--danger-bg);
        border-color: var(--danger-border);
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 14px;
    }

    table thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        text-align: left;
        padding: 13px 14px;
        font-weight: 700;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border);
        background: #f8fafc;
        white-space: nowrap;
    }

    table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #edf2f7;
        vertical-align: middle;
        background: #fff;
    }

    table tbody tr:hover td {
        background: #f8fafc;
    }

    .inline-input {
        width: 100%;
        padding: 9px 10px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
        background: transparent;
        color: #1f2937;
        transition: all .15s ease;
    }

    .inline-input:hover {
        background: #fff;
        border-color: #e2e8f0;
    }

    .inline-input:focus {
        outline: none;
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .actions-cell {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .actions-cell .button,
    .actions-cell .link-button {
        padding: 8px 12px;
        font-size: 13px;
    }

    .empty {
        text-align: center;
        padding: 44px 20px;
        color: #94a3b8;
    }

    .empty p {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #64748b;
    }

    .empty small {
        display: block;
        margin-top: 4px;
        font-size: 13px;
    }

    .pagination {
        padding: 16px 20px;
        border-top: 1px solid var(--border);
        background: #fff;
        display: flex;
        justify-content: center;
    }

    .pagination nav {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        color: #475569;
        text-decoration: none;
        font-size: 14px;
        background: #fff;
        transition: all .15s ease;
    }

    .pagination a:hover {
        background: #f8fafc;
        border-color: var(--border-strong);
    }

    .pagination .active span {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    @media (min-width: 768px) {
        .field.col-4 { grid-column: span 4; }
        .field.col-3 { grid-column: span 3; }
        .field.col-2 { grid-column: span 2; }
        .actions { grid-column: span 1; }
        .button { width: auto; min-width: 150px; }
    }

    @media (max-width: 767px) {
        .share-wrap {
            padding: 16px 12px 36px;
        }

        .page-title h1 {
            font-size: 24px;
        }

        .actions-cell {
            justify-content: flex-start;
        }
    }
</style>

<div class="share-wrap">
    <div class="page-head">
        <div class="page-title">
            <h1>Saham</h1>
            <p>Urus syer, yuran dan dividen ahli.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="box">
        <div class="box-head">
            <h2>Tambah Rekod Saham</h2>
            <span>Masukkan maklumat ahli dan nilai saham</span>
        </div>

        <div class="box-body">
            <form method="POST" action="{{ route('admin.saham.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field col-4 {{ $errors->has('id_ahli') ? 'is-invalid' : '' }}">
                        <label for="id_ahli">Ahli</label>
                        <select id="id_ahli" name="id_ahli" required>
                            <option value="">Pilih ahli</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id_ahli }}" {{ old('id_ahli') == $student->id_ahli ? 'selected' : '' }}>
                                    {{ $student->nama }} ({{ $student->no_matrik }})
                                </option>
                            @endforeach
                        </select>
                        <small class="help">Pilih ahli yang berkaitan dengan rekod ini.</small>
                        @error('id_ahli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field col-2 {{ $errors->has('syer') ? 'is-invalid' : '' }}">
                        <label for="syer">Syer</label>
                        <input id="syer" name="syer" type="number" min="0" step="0.01" value="{{ old('syer') }}" required>
                        <small class="help">Nilai syer semasa.</small>
                        @error('syer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field col-2 {{ $errors->has('yuran') ? 'is-invalid' : '' }}">
                        <label for="yuran">Yuran</label>
                        <input id="yuran" name="yuran" type="number" min="0" step="0.01" value="{{ old('yuran') }}" required>
                        <small class="help">Jumlah yuran ahli.</small>
                        @error('yuran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field col-3 {{ $errors->has('dividen_terkumpul') ? 'is-invalid' : '' }}">
                        <label for="dividen_terkumpul">Dividen</label>
                        <input id="dividen_terkumpul" name="dividen_terkumpul" type="number" min="0" step="0.01" value="{{ old('dividen_terkumpul', 0) }}" required>
                        <small class="help">Dividen terkumpul setakat ini.</small>
                        @error('dividen_terkumpul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="actions">
                        <button class="button" type="submit">Tambah Saham</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="box">
        <div class="box-head">
            <h2>Senarai Saham</h2>
            <span>{{ $records->total() }} rekod</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ahli</th>
                        <th>No Matrik</th>
                        <th>Syer</th>
                        <th>Yuran</th>
                        <th>Dividen</th>
                        <th style="width:190px; text-align:right;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record->ahli->nama ?? '-' }}</td>
                            <td>{{ $record->ahli->no_matrik ?? '-' }}</td>
                            <td>
                                <form id="saham-update-{{ $record->id_saham }}" method="POST" action="{{ route('admin.saham.update', $record) }}">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <input class="inline-input" form="saham-update-{{ $record->id_saham }}" name="syer" type="number" min="0" step="0.01" value="{{ $record->syer }}" required>
                            </td>
                            <td>
                                <input class="inline-input" form="saham-update-{{ $record->id_saham }}" name="yuran" type="number" min="0" step="0.01" value="{{ $record->yuran }}" required>
                            </td>
                            <td>
                                <input class="inline-input" form="saham-update-{{ $record->id_saham }}" name="dividen_terkumpul" type="number" min="0" step="0.01" value="{{ $record->dividen_terkumpul }}" required>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <button class="button" form="saham-update-{{ $record->id_saham }}" type="submit">Simpan</button>
                                    <form method="POST" action="{{ route('admin.saham.destroy', $record) }}" onsubmit="return confirm('Padam rekod saham ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-button danger" type="submit">Padam</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <p>Tiada rekod saham.</p>
                                    <small>Rekod akan dipaparkan di sini selepas ditambah.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="pagination">
                {{ $records->links() }}
            </div>
        @endif
    </section>
</div>
@endsection