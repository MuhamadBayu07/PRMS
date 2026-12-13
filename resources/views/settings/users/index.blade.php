@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('page-heading', 'Manajemen Pengguna')

@section('content')

<div class="dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">USER MANAGEMENT</span>
            <h4>Manajemen Pengguna</h4>
            <p>Kelola akun Administrator dan Operator PRMS.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-people"></i>
            {{ $users->count() }} Pengguna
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

    {{-- DAFTAR PENGGUNA --}}
    <div class="dashboard-panel">

        <div class="dashboard-panel-header">
            <div>
                <h5>Daftar Akun</h5>
                <p>Seluruh akun yang terdaftar dalam sistem PRMS.</p>
            </div>

            <a href="{{ route('settings.users.create') }}"
                class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Pengguna
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            @if ($user->isAdmin())
                            <span class="badge bg-primary">Admin</span>
                            @else
                            <span class="badge bg-secondary">Operator</span>
                            @endif
                        </td>

                        <td>
                            @if ($user->isActive())
                            <span class="line-status status-active">
                                <span></span> Aktif
                            </span>
                            @else
                            <span class="line-status status-inactive">
                                <span></span> Nonaktif
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route('settings.users.edit', $user) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </a>

                                <form
                                    action="{{ route('settings.users.status', $user) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="btn btn-sm {{ $user->isActive() ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                        <i class="bi {{ $user->isActive() ? 'bi-person-x' : 'bi-person-check' }}"></i>

                                        {{ $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}

                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            Belum ada pengguna terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- KEMBALI --}}
    <div class="mt-4">
        <a href="{{ route('settings.index') }}"
            class="btn btn-outline-secondary">
            Kembali ke Pengaturan
        </a>
    </div>

</div>

@endsection