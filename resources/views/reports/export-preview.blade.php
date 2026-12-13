@extends('layouts.app')

@section('title', 'Pemeriksaan Data Export')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pemeriksaan Data Export</h4>
        <p class="text-muted mb-0">
            Periksa laporan yang ditemukan sebelum dibuat menjadi file Excel.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">Jenis Periode</small>
                    <strong>
                        @switch($exportType)
                        @case('daily')
                        Harian
                        @break
                        @case('weekly')
                        Mingguan
                        @break
                        @case('monthly')
                        Bulanan
                        @break
                        @case('yearly')
                        Tahunan
                        @break
                        @endswitch
                    </strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Mulai</small>
                    <strong>{{ $startDate->translatedFormat('d F Y') }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Selesai</small>
                    <strong>{{ $endDate->translatedFormat('d F Y') }}</strong>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <small class="text-muted d-block">Jumlah Laporan Ditemukan</small>
                    <h4 class="fw-bold mb-0">{{ $reports->count() }} laporan</h4>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('reports.export') }}"
                        class="btn btn-outline-secondary">
                        Kembali ke Filter
                    </a>

                    @if ($reports->isNotEmpty())
                    <a href="{{ route('reports.export.download', request()->query()) }}"
                        class="btn btn-primary">
                        Unduh Excel
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if ($reports->isEmpty())
    <div class="alert alert-warning">
        <strong>Data tidak ditemukan.</strong>
        <p class="mb-0 mt-1">
            Tidak ada laporan yang tersimpan pada periode dan filter yang dipilih.
        </p>
    </div>
    @else
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Tanggal</th>
                            <th>Line</th>
                            <th>Grup</th>
                            <th>Shift</th>
                            <th>Operator</th>
                            <th>Produksi Aktual</th>
                            <th>Cycle Time</th>
                            <th>Downtime</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($reports as $report)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>

                            <td>
                                {{ $report->report_date->translatedFormat('d/m/Y') }}
                            </td>

                            <td>
                                {{ $report->productionMonth->line->code ?? '-' }}
                            </td>

                            <td>
                                {{ $report->productionMonth->productionGroup->name ?? '-' }}
                            </td>

                            <td>{{ $report->shift }}</td>

                            <td>{{ $report->operator_count }}</td>

                            <td>
                                {{ number_format($report->actual_production, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format(
                                            (float) $report->productionMonthVersion->cycle_time,
                                            2,
                                            ',',
                                            '.'
                                        ) }}
                            </td>

                            <td>
                                {{ number_format(
                                            (float) $report->downtimes->sum('duration_minutes'),
                                            2,
                                            ',',
                                            '.'
                                        ) }} menit
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endif

</div>
@endsection