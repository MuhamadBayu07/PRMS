@extends('layouts.app')

@section('title', 'Riwayat Laporan')
@section('page-heading', 'Riwayat Laporan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Riwayat Laporan</h4>
            <p class="text-muted mb-0">
                Daftar laporan produksi harian yang sudah tersimpan.
            </p>
        </div>
    </div>

    {{-- Filter Riwayat --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.history') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label for="period" class="form-label">Bulan Periode</label>
                        <input
                            type="month"
                            name="period"
                            id="period"
                            class="form-control"
                            value="{{ request('period') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="line_id" class="form-label">Line Produksi</label>
                        <select name="line_id" id="line_id" class="form-select">
                            <option value="">Semua Line</option>
                            @foreach ($lines as $line)
                            <option
                                value="{{ $line->id }}"
                                {{ request('line_id') == $line->id ? 'selected' : '' }}>
                                {{ $line->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="production_group_id" class="form-label">Grup</label>
                        <select
                            name="production_group_id"
                            id="production_group_id"
                            class="form-select">
                            <option value="">Semua Grup</option>
                            @foreach ($groups as $group)
                            <option
                                value="{{ $group->id }}"
                                {{ request('production_group_id') == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan
                        </button>

                        <a href="{{ route('reports.history') }}" class="btn btn-light border">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Riwayat --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Daftar Laporan Tersimpan</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Periode</th>
                            <th>Line</th>
                            <th>Grup</th>
                            <th>Shift</th>
                            <th>Jumlah Operator</th>
                            <th>Produksi Aktual</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reports as $report)
                        <tr>
                            <td class="ps-3">
                                {{ $report->report_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ str_pad($report->productionMonth->month, 2, '0', STR_PAD_LEFT) }}/{{ $report->productionMonth->year }}
                            </td>

                            <td>
                                {{ $report->productionMonth->line->name ?? '-' }}
                            </td>

                            <td>
                                {{ $report->productionMonth->productionGroup->name ?? '-' }}
                            </td>

                            <td>
                                {{ $report->shift ?: '-' }}
                            </td>

                            <td>
                                {{ $report->operator_count }}
                            </td>

                            <td>
                                {{ number_format($report->actual_production, 0, ',', '.') }} Pcs
                            </td>

                            <td class="text-center">
                                <a
                                    href="{{ route('reports.history.show', $report->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Buka Laporan
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada laporan produksi yang tersimpan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($reports->hasPages())
        <div class="card-footer bg-white">
            {{ $reports->links() }}
        </div>
        @endif
    </div>

</div>
@endsection