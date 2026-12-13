
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('page-heading', 'Edit Pengguna')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">USER MANAGEMENT</span>
            <h4>Edit Pengguna</h4>
            <p>Perbarui informasi akun pengguna PRMS.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-person-gear"></i>
            Edit Akun
        </div>
    </div>

    <div class="dashboard-panel">

        <div class="dashboard-panel-header">
            <div>
                <h5>Informasi Akun</h5>
                <p>Ubah data pengguna sesuai kebutuhan.</p>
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

            <form action="{{ route('settings.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Pengguna</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Peran Pengguna</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="operator"
                            {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>
                            Operator
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password Baru
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengganti password">
                    <small class="text-secondary">
                        Minimal 8 karakter. Password lama tetap digunakan jika dikosongkan.
                    </small>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Masukkan ulang password baru">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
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
