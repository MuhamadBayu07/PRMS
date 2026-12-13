@extends('layouts.app')

@section('title', 'Detail Laporan')
@section('page-heading', 'Detail Laporan')

@section('content')
<div class="container-fluid">

    @php
    $monthNames = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $productionMonth = $report->productionMonth;
    $version = $report->productionMonthVersion;

    $dateLabel = $report->report_date->format('d')
    . ' ' . $monthNames[(int) $report->report_date->format('m')]
    . ' ' . $report->report_date->format('Y');

    $periodLabel = $monthNames[(int) $productionMonth->month]
    . ' ' . $productionMonth->year;

    $formatNumber = fn ($value, $decimals = 2) => rtrim(
    rtrim(number_format((float) $value, $decimals, ',', '.'), '0'),
    ','
    );

    $wtpCategories = $report->downtimes
    ->filter(fn ($item) => str_starts_with(
    strtoupper($item->downtimeCategoryVersion?->code ?? ''),
    'E'
    ))
    ->sortBy(fn ($item) => (int) preg_replace(
    '/\D+/',
    '',
    $item->downtimeCategoryVersion?->code ?? ''
    ));

    $plannedCategories = $report->downtimes
    ->filter(fn ($item) => str_starts_with(
    strtoupper($item->downtimeCategoryVersion?->code ?? ''),
    'K'
    ))
    ->sortBy(fn ($item) => (int) preg_replace(
    '/\D+/',
    '',
    $item->downtimeCategoryVersion?->code ?? ''
    ));
    @endphp

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Detail Laporan Produksi</h4>
        <p class="text-muted mb-0">
            Informasi lengkap laporan produksi yang telah tersimpan.
        </p>
    </div>

    {{-- Informasi laporan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">Informasi Laporan</h5>

            <div class="row g-4">
                <div class="col-md-4">
                    <small class="text-muted">Line Produksi</small>
                    <div class="fw-semibold mt-1">
                        {{ $productionMonth->line->code }}
                        - {{ $productionMonth->line->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Grup Produksi</small>
                    <div class="fw-semibold mt-1">
                        {{ $productionMonth->productionGroup->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Periode</small>
                    <div class="fw-semibold mt-1">
                        {{ $periodLabel }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Tanggal Laporan</small>
                    <div class="fw-semibold mt-1">
                        {{ $dateLabel }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Shift</small>
                    <div class="fw-semibold mt-1">
                        {{ $report->shift ?: '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Target Efficiency</small>
                    <div class="fw-semibold mt-1">
                        {{ $formatNumber($version?->target_efficiency ?? 0) }}%
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Cycle Time</small>
                    <div class="fw-semibold mt-1">
                        {{ $formatNumber($version?->cycle_time ?? 0) }}
                        detik/pcs
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Data produksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Data Produksi</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Komponen</th>
                            <th class="text-end">Nilai</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Jumlah Operator</td>
                            <td class="text-end">
                                {{ number_format($report->operator_count, 0, ',', '.') }}
                            </td>
                            <td>Man</td>
                        </tr>
                        <tr>
                            <td>Jumlah Produksi Aktual</td>
                            <td class="text-end">
                                {{ number_format($report->actual_production, 0, ',', '.') }}
                            </td>
                            <td>Pcs</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Waktu kerja --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Waktu Kerja</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Komponen</th>
                            <th class="text-end">Durasi</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Waktu Kerja Normal</td>
                            <td class="text-end">
                                {{ $formatNumber($report->normal_work_hours) }}
                            </td>
                            <td>Jam</td>
                        </tr>
                        <tr>
                            <td>Waktu Kerja Over Time</td>
                            <td class="text-end">
                                {{ $formatNumber($report->overtime_hours) }}
                            </td>
                            <td>Jam</td>
                        </tr>
                        <tr>
                            <td>Waktu Kerja Bridging</td>
                            <td class="text-end">
                                {{ $formatNumber($report->bridging_hours) }}
                            </td>
                            <td>Jam</td>
                        </tr>
                        <tr class="table-light fw-semibold">
                            <td>Total Waktu Kerja (WKT)</td>
                            <td class="text-end">
                                {{ $formatNumber($report->wkt_hours) }}
                            </td>
                            <td>Jam</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- WTP --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">
                WTP (Waktu Produksi Hilang Tidak Terencana)
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th class="text-end">Durasi (Menit)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wtpCategories as $item)
                        <tr>
                            <td>{{ $item->downtimeCategoryVersion->code }}</td>
                            <td>{{ $item->downtimeCategoryVersion->name }}</td>
                            <td class="text-end">
                                {{ $formatNumber($item->duration_minutes) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Tidak ada data kategori WTP.
                            </td>
                        </tr>
                        @endforelse

                        <tr class="table-light fw-semibold">
                            <td colspan="2">Total WTP</td>
                            <td class="text-end">
                                {{ $formatNumber($report->wtp_hours) }} Jam
                            </td>
                        </tr>
                        <tr class="fw-semibold">
                            <td colspan="2">Waktu Produksi (WP)</td>
                            <td class="text-end">
                                {{ $formatNumber($report->wp_hours) }} Jam
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Planned Downtime --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Planned Downtime</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th class="text-end">Durasi (Menit)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plannedCategories as $item)
                        <tr>
                            <td>{{ $item->downtimeCategoryVersion->code }}</td>
                            <td>{{ $item->downtimeCategoryVersion->name }}</td>
                            <td class="text-end">
                                {{ $formatNumber($item->duration_minutes) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Tidak ada data planned downtime.
                            </td>
                        </tr>
                        @endforelse

                        <tr class="table-light fw-semibold">
                            <td colspan="2">Total Planned Downtime</td>
                            <td class="text-end">
                                {{ $formatNumber($report->wphtt_hours) }} Jam
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Hasil perhitungan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Hasil Perhitungan Produksi</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Indikator</th>
                            <th class="text-end">Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Efisiensi Total</td>
                            <td class="text-end">
                                {{ $report->total_efficiency !== null
                                    ? $formatNumber($report->total_efficiency * 100) . '%'
                                    : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Efisiensi Performa</td>
                            <td class="text-end">
                                {{ $report->performance_efficiency !== null
                                    ? $formatNumber($report->performance_efficiency * 100) . '%'
                                    : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Kapasitas Rata-rata Aktual</td>
                            <td class="text-end">
                                {{ $report->average_actual_capacity !== null
                                    ? $formatNumber($report->average_actual_capacity, 0) . ' Pcs/Jam'
                                    : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>MH Index</td>
                            <td class="text-end">
                                {{ $report->mh_index !== null
                                    ? number_format($report->mh_index, 8, ',', '.')
                                    : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Identitas petugas --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Identitas Petugas</h5>

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">JP</small>
                    <div class="fw-semibold mt-1">
                        {{ $report->jp_name ?: '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">LDR</small>
                    <div class="fw-semibold mt-1">
                        {{ $report->ldr_name ?: '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">SPV</small>
                    <div class="fw-semibold mt-1">
                        {{ $report->spv_name ?: '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi --}}
    <div class="d-flex justify-content-between gap-2 mb-4">
        <a href="{{ route('reports.history') }}"
            class="btn btn-outline-secondary">
            Kembali ke Riwayat Laporan
        </a>

        <a href="{{ route('reports.history.edit', $report->id) }}"
            class="btn btn-primary">
            Edit Laporan
        </a>
    </div>

</div>
@endsection