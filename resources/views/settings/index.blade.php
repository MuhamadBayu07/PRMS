@extends('layouts.app')

@section('title', 'Pengaturan')

@section('page-heading', 'Pengaturan')

@section('content')

<div class="dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">SYSTEM ADMINISTRATION</span>
            <h4>Pengaturan PRMS</h4>
            <p>Kelola akun pengguna dan hak akses sistem.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-gear"></i>
            Administrator
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- RINGKASAN PENGGUNA --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-blue">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-description">Seluruh akun terdaftar</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-green">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="stat-label">Akun Aktif</div>
                <div class="stat-value">{{ $activeUsers }}</div>
                <div class="stat-description">Akun yang dapat digunakan</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-orange">
                    <i class="bi bi-person-x"></i>
                </div>
                <div class="stat-label">Akun Nonaktif</div>
                <div class="stat-value">{{ $inactiveUsers }}</div>
                <div class="stat-description">Akun yang dinonaktifkan</div>
            </div>
        </div>

    </div>

    {{-- MANAJEMEN PENGGUNA --}}
    <div class="dashboard-panel mb-4">

        <div class="dashboard-panel-header">
            <div>
                <h5>Manajemen Pengguna</h5>
                <p>Kelola akun Admin dan Operator yang terdaftar dalam PRMS.</p>
            </div>

            <a href="{{ route('settings.users.index') }}"
                class="btn btn-primary">
                <i class="bi bi-people me-1"></i>
                Kelola Pengguna
            </a>
        </div>

        <div class="p-3">
            <p class="mb-2">
                Melalui bagian ini Administrator dapat:
            </p>

            <ul class="mb-0">
                <li>Menambahkan akun pengguna baru.</li>
                <li>Mengubah nama, email, dan peran pengguna.</li>
                <li>Mengubah password akun.</li>
                <li>Mengaktifkan atau menonaktifkan akun.</li>
            </ul>
        </div>

    </div>

    {{-- HAK AKSES OPERATOR --}}
    <div class="dashboard-panel">

        <div class="dashboard-panel-header">
            <div>
                <h5>Hak Akses Operator</h5>
                <p>Atur fitur yang diperbolehkan untuk diakses oleh Operator.</p>
            </div>

            <i class="bi bi-shield-lock fs-4 text-secondary"></i>
        </div>

        <form action="{{ route('settings.permissions.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table dashboard-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Fitur</th>
                            <th>Keterangan</th>
                            <th>Hak Akses</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($permissions as $permission)

                        <tr>
                            <td>
                                <strong>
                                    @switch($permission->feature)
                                    @case('dashboard')
                                    Dashboard
                                    @break

                                    @case('reports')
                                    Laporan Produksi
                                    @break

                                    @case('history')
                                    Riwayat Laporan
                                    @break

                                    @default
                                    {{ $permission->feature }}
                                    @endswitch
                                </strong>
                            </td>

                            <td>
                                @switch($permission->feature)
                                @case('dashboard')
                                Melihat halaman utama sistem.
                                @break

                                @case('reports')
                                Mengakses dan mengisi laporan produksi.
                                @break

                                @case('history')
                                Melihat dan mengelola riwayat laporan.
                                @break

                                @default
                                Pengaturan akses fitur.
                                @endswitch
                            </td>

                            <td>
                                <div class="form-check form-switch">

                                    <input
                                        type="hidden"
                                        name="permissions[{{ $permission->feature }}]"
                                        value="0">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch"
                                        id="permission_{{ $permission->feature }}"
                                        name="permissions[{{ $permission->feature }}]"
                                        value="1"
                                        {{ old('permissions.' . $permission->feature, $permission->is_enabled) ? 'checked' : '' }}>

                                    <label
                                        class="form-check-label"
                                        for="permission_{{ $permission->feature }}">

                                        {{ old('permissions.' . $permission->feature, $permission->is_enabled) ? 'Diizinkan' : 'Tidak Diizinkan' }}

                                    </label>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">
                                Belum ada pengaturan hak akses.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Hak Akses
                </button>
            </div>

        </form>

    </div>

    {{-- INFORMASI --}}
    <div class="dashboard-information mt-4">
        <div class="information-icon">
            <i class="bi bi-info-lg"></i>
        </div>

        <div>
            <h6>Informasi Pengaturan</h6>
            <p>
                Hanya Administrator yang dapat mengelola akun pengguna
                dan mengatur hak akses Operator. Perubahan hak akses
                akan diterapkan setelah disimpan. Hak akses Administrator
                tidak terpengaruh oleh pengaturan ini.
            </p>
        </div>
    </div>

</div>

@endsection