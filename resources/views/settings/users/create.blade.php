@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('page-heading', 'Tambah Pengguna')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">USER MANAGEMENT</span>
            <h4>Tambah Pengguna</h4>
            <p>Daftarkan akun baru untuk pengguna PRMS.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-person-plus"></i>
            Akun Baru
        </div>
    </div>

    <div class="dashboard-panel">

        <div class="dashboard-panel-header">
            <div>
                <h5>Informasi Akun</h5>
                <p>Lengkapi informasi pengguna yang akan didaftarkan.</p>
            </div>
        </div>

        <div class="p-4">

            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('settings.users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Pengguna</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama pengguna"
                        required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Peran Pengguna</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">Pilih peran</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>
                            Operator
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Masukkan ulang password"
                        required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Pengguna
                    </button>

                    <a href="{{ route('settings.users.index') }}"
                        class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection