@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

<div class="dashboard-page">

    {{-- WELCOME --}}
    <div class="dashboard-welcome mb-4">
        <div>
            <span class="dashboard-eyebrow">PRODUCTION MANAGEMENT SYSTEM</span>
            <h4>Selamat Datang, {{ Auth::user()->name }}</h4>
            <p>Berikut ringkasan aktivitas sistem produksi PRMS.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-green">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div class="stat-label">Line Produksi Aktif</div>
                <div class="stat-value">{{ $activeLines }}</div>
                <div class="stat-description">Line yang sedang aktif</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-blue">
                    <i class="bi bi-buildings"></i>
                </div>
                <div class="stat-label">Total Line Terdaftar</div>
                <div class="stat-value">{{ $totalLines }}</div>
                <div class="stat-description">Seluruh line dalam sistem</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-orange">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="stat-label">Laporan Hari Ini</div>
                <div class="stat-value">{{ $todayReports }}</div>
                <div class="stat-description">Laporan tersimpan hari ini</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="dashboard-stat-card">
                <div class="stat-icon stat-icon-purple">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-description">Akun terdaftar dalam sistem</div>
            </div>
        </div>

    </div>

    {{-- PRODUCTION LINE --}}
    <div class="dashboard-panel">

        <div class="dashboard-panel-header">
            <div>
                <h5>Status Line Produksi</h5>
                <p>Informasi seluruh line yang terdaftar dalam sistem.</p>
            </div>

            <span class="line-total">
                {{ $totalLines }} Line
            </span>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table mb-0">
                <thead>
                    <tr>
                        <th>Kode Line</th>
                        <th>Nama Line</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lines as $line)
                    <tr>
                        <td class="line-code">
                            {{ $line->code }}
                        </td>

                        <td>
                            {{ $line->name }}
                        </td>

                        <td>
                            @if ($line->is_active)
                            <span class="line-status status-active">
                                <span></span> Aktif
                            </span>
                            @else
                            <span class="line-status status-inactive">
                                <span></span> Tidak Aktif
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">
                            Belum ada line produksi terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- SYSTEM INFORMATION --}}
    <div class="dashboard-information mt-4">
        <div class="information-icon">
            <i class="bi bi-info-lg"></i>
        </div>

        <div>
            <h6>Informasi Sistem</h6>
            <p>
                Dashboard menampilkan ringkasan data line produksi,
                pengguna, dan laporan produksi yang tersimpan
                dalam sistem PRMS.
            </p>
        </div>
    </div>

</div>

@endsection