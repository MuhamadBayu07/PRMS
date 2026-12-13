@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="login-wrapper">
    <div class="login-container">

        <!-- PANEL BRAND -->
        <div class="login-brand">

            <div class="brand-logo">
                <i class="bi bi-buildings"></i>
                <span>PRMS</span>
            </div>

            <div class="brand-content">
                <div class="eyebrow">
                    PRODUCTION MANAGEMENT SYSTEM
                </div>

                <h1>
                    Manage Production.<br>
                    Monitor Performance.
                </h1>

                <p>
                    Sistem manajemen laporan produksi untuk membantu
                    pencatatan, pemantauan, dan pengelolaan data
                    produksi secara terstruktur.
                </p>

                <div class="brand-features">
                    <div class="brand-feature">
                        <i class="bi bi-check-circle"></i>
                        <span>Pencatatan laporan produksi digital</span>
                    </div>

                    <div class="brand-feature">
                        <i class="bi bi-check-circle"></i>
                        <span>Riwayat laporan tersimpan terpusat</span>
                    </div>

                    <div class="brand-feature">
                        <i class="bi bi-check-circle"></i>
                        <span>Export laporan ke Excel</span>
                    </div>
                </div>
            </div>

            <div class="brand-footer">
                &copy; {{ date('Y') }} PRMS. Internal Production System.
            </div>

        </div>

        <!-- PANEL FORM LOGIN -->
        <div class="login-form-area">
            <div class="login-form">

                <div class="login-heading">
                    <h2>Selamat Datang</h2>
                    <p>Silakan masuk menggunakan akun PRMS Anda.</p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}"
                            required>

                        @error('email')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password Anda"
                            required>

                        @error('password')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- LOGIN BUTTON -->
                    <button type="submit" class="login-button">
                        Masuk ke Sistem
                    </button>
                </form>

                <div class="login-note">
                    Halaman akses khusus pengguna internal PRMS.
                </div>

            </div>
        </div>

    </div>
</div>
@endsection