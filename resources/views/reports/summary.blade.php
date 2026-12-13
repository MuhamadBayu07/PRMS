@extends('layouts.app')

@section('content')
<div class="container-fluid">

    @php
    $monthNames = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
    ];

    $periodLabel = ($monthNames[(int) $month] ?? $month) . ' ' . $year;
    $reports = collect($reports ?? []);
    @endphp

    {{-- Indikator Tahapan --}}
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-success rounded-pill px-3 py-2">
                1. Pilih Produksi
            </span>

            <span class="badge bg-primary rounded-pill px-3 py-2">
                2. Detail Periode
            </span>
        </div>

        <h4 class="fw-bold mb-1">
            Detail Periode Produksi
        </h4>

        <p class="text-muted mb-0">
            Kelola laporan produksi harian dalam periode {{ $periodLabel }}.
        </p>
    </div>

    {{-- Informasi Produksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-semibold mb-4">
                Informasi Produksi
            </h5>

            <div class="row g-4">

                <div class="col-md-4">
                    <small class="text-muted">Line Produksi</small>
                    <div class="fw-semibold mt-1">
                        {{ $line->code }} - {{ $line->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Grup Produksi</small>
                    <div class="fw-semibold mt-1">
                        {{ $group->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Periode Laporan</small>
                    <div class="fw-semibold mt-1">
                        {{ $periodLabel }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any() && !$productionMonth)
    <div class="alert alert-danger mb-4">
        <strong>Terjadi kesalahan:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if ($productionMonth)

    {{-- Parameter Bulanan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">
                    Parameter Bulanan
                </h5>

                <span class="badge bg-success">
                    Periode Terdaftar
                </span>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted">
                        Previous Efficiency
                    </small>

                    <div class="fw-semibold mt-1">
                        {{ $currentVersion?->previous_efficiency !== null
                            ? $currentVersion->previous_efficiency . '%'
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">
                        Target Efficiency
                    </small>

                    <div class="fw-semibold mt-1">
                        {{ $currentVersion?->target_efficiency !== null
                            ? $currentVersion->target_efficiency . '%'
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">
                        Cycle Time
                    </small>

                    <div class="fw-semibold mt-1">
                        {{ $currentVersion?->cycle_time ?? '-' }}
                        detik/pcs
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Buat Laporan Harian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="fw-semibold mb-2">
                        Buat Laporan Harian
                    </h5>

                    <p class="text-muted mb-0">
                        Untuk mengisi laporan produksi, silakan buka formulir laporan harian.
                        Tanggal dan Shift dapat diisi langsung pada formulir.
                    </p>
                </div>

                <a href="{{ route('reports.daily.create', $productionMonth->id) }}"
                    class="btn btn-primary">
                    Buka Form Laporan
                </a>

            </div>

        </div>
    </div>

    {{-- Riwayat Laporan Harian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                <div>
                    <h5 class="fw-semibold mb-1">
                        Riwayat Laporan Harian
                    </h5>

                    <p class="text-muted mb-0">
                        Daftar laporan yang sudah diisi dan disimpan.
                    </p>
                </div>

                <div class="text-muted">
                    Total laporan:
                    <strong>{{ $reports->count() }}</strong>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Jumlah Operator</th>
                            <th>Jumlah Produksi</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reports as $dailyReport)

                        <tr>
                            <td class="fw-semibold">
                                {{ $dailyReport->report_date->format('d') }}
                                {{ $monthNames[(int) $dailyReport->report_date->format('m')] }}
                                {{ $dailyReport->report_date->format('Y') }}
                            </td>

                            <td>
                                {{ $dailyReport->shift ?? '-' }}
                            </td>

                            <td>
                                {{ $dailyReport->operator_count ?? '-' }}
                            </td>

                            <td>
                                {{ number_format($dailyReport->actual_production, 0, ',', '.') }}
                                pcs
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    Tersimpan
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('reports.history.edit', $dailyReport->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Buka / Edit
                                </a>
                            </td>
                        </tr>

                        {{-- Hasil Perhitungan --}}
                        <tr class="table-light">
                            <td colspan="6">
                                <div class="p-2">
                                    <div class="fw-semibold mb-3">
                                        Hasil Perhitungan Produksi
                                    </div>

                                    <div class="row g-3">

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">WKT</small>
                                            <div class="fw-semibold">
                                                {{ number_format($dailyReport->wkt_hours, 2, ',', '.') }} jam
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">WTP</small>
                                            <div class="fw-semibold">
                                                {{ number_format($dailyReport->wtp_hours, 2, ',', '.') }} jam
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">WP</small>
                                            <div class="fw-semibold">
                                                {{ number_format($dailyReport->wp_hours, 2, ',', '.') }} jam
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">WPHTT</small>
                                            <div class="fw-semibold">
                                                {{ number_format($dailyReport->wphtt_hours, 2, ',', '.') }} jam
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">Efisiensi Total</small>
                                            <div class="fw-semibold">
                                                {{ $dailyReport->total_efficiency !== null
                                                    ? number_format($dailyReport->total_efficiency * 100, 5, ',', '.') . '%'
                                                    : '-' }}
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">Efisiensi Performa</small>
                                            <div class="fw-semibold">
                                                {{ $dailyReport->performance_efficiency !== null
                                                    ? number_format($dailyReport->performance_efficiency * 100, 5, ',', '.') . '%'
                                                    : '-' }}
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">Kapasitas Rata-rata Aktual</small>
                                            <div class="fw-semibold">
                                                {{ $dailyReport->average_actual_capacity !== null
                                                    ? number_format($dailyReport->average_actual_capacity, 0, ',', '.') . ' pcs/jam'
                                                    : '-' }}
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <small class="text-muted">MH Index</small>
                                            <div class="fw-semibold">
                                                {{ $dailyReport->mh_index !== null
                                                    ? number_format($dailyReport->mh_index, 2, ',', '.')
                                                    : '-' }}
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada laporan harian yang diisi
                                untuk periode {{ $periodLabel }}.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    @else

    {{-- Form Parameter Bulanan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-semibold mb-2">
                Parameter Bulanan
            </h5>

            <p class="text-muted mb-4">
                Masukkan parameter awal sesuai data resmi perusahaan.
            </p>

            <form action="{{ route('reports.months.store') }}"
                method="POST">

                @csrf

                <input type="hidden"
                    name="line_id"
                    value="{{ $line->id }}">

                <input type="hidden"
                    name="production_group_id"
                    value="{{ $group->id }}">

                <input type="hidden"
                    name="period"
                    value="{{ $period }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="previous_efficiency" class="form-label">
                            Previous Efficiency (%)
                        </label>

                        <input type="number"
                            name="previous_efficiency"
                            id="previous_efficiency"
                            class="form-control"
                            min="0"
                            max="100"
                            step="0.0001"
                            value="{{ old('previous_efficiency') }}">

                        <small class="text-muted">
                            Boleh dikosongkan jika belum tersedia.
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label for="target_efficiency" class="form-label">
                            Target Efficiency (%)
                        </label>

                        <input type="number"
                            name="target_efficiency"
                            id="target_efficiency"
                            class="form-control"
                            min="0"
                            max="100"
                            step="0.0001"
                            value="{{ old('target_efficiency') }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label for="cycle_time" class="form-label">
                            Cycle Time (detik/pcs)
                        </label>

                        <input type="number"
                            name="cycle_time"
                            id="cycle_time"
                            class="form-control"
                            min="0.01"
                            step="0.01"
                            value="{{ old('cycle_time') }}"
                            required>
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('reports.index', [
                        'line_id' => $line->id,
                        'production_group_id' => $group->id,
                        'period' => $period
                    ]) }}"
                        class="btn btn-outline-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Buat Periode
                    </button>

                </div>

            </form>

        </div>
    </div>

    @endif

    {{-- Kembali ke Daftar Periode --}}
    <div class="mt-4">
        <a href="{{ route('reports.index', [
            'line_id' => $line->id,
            'production_group_id' => $group->id,
            'mode' => 'all'
        ]) }}"
            class="btn btn-outline-secondary">
            Kembali ke Daftar Periode
        </a>
    </div>

</div>
@endsection