@extends('layouts.app')

@section('title', 'Form Laporan Produksi')

@section('content')
<div class="container-fluid">

    @php
    $historyMode = $historyMode ?? false;

    $monthNames = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $periodLabel = ($monthNames[(int) $productionMonth->month] ?? $productionMonth->month)
    . ' ' . $productionMonth->year;

    $parsedDate = \Carbon\Carbon::parse($date);

    $dateLabel = $parsedDate->format('d')
    . ' ' . $monthNames[(int) $parsedDate->format('m')]
    . ' ' . $parsedDate->format('Y');

    $periodStart = sprintf(
    '%04d-%02d-01',
    $productionMonth->year,
    $productionMonth->month
    );

    $periodEnd = \Carbon\Carbon::createFromDate(
    $productionMonth->year,
    $productionMonth->month,
    1
    )->endOfMonth()->format('Y-m-d');

    $isEditing = $report !== null;

    $formatNumber = fn ($value) => rtrim(
    rtrim(number_format((float) $value, 2, '.', ''), '0'),
    '.'
    );

    $wtpCategories = $categoryVersions
    ->filter(fn ($category) => str_starts_with(strtoupper($category->code), 'E'))
    ->sortBy(fn ($category) => (int) preg_replace('/\D+/', '', $category->code));

    $plannedCategories = $categoryVersions
    ->filter(fn ($category) => str_starts_with(strtolower($category->code), 'k'))
    ->sortBy(fn ($category) => (int) preg_replace('/\D+/', '', $category->code));
    @endphp

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            {{ $historyMode ? 'Edit Laporan' : ($isEditing ? 'Edit Laporan Produksi' : 'Buat Laporan Produksi') }}
        </h4>

        <p class="text-muted mb-0">
            @if ($historyMode)
            Ubah data laporan produksi tanggal {{ $dateLabel }}.
            @else
            Isi laporan produksi harian untuk periode {{ $periodLabel }}.
            @endif
        </p>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any())
    <div class="alert alert-danger mb-4">
        <strong>Periksa kembali data berikut:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form
        action="{{ $historyMode
            ? route('reports.history.update', $report->id)
            : route('reports.daily.store', $productionMonth->id) }}"
        method="POST">

        @csrf

        @if ($historyMode)
        @method('PUT')
        @endif

        {{-- Informasi Laporan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-4">
                    Informasi Laporan
                </h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <small class="text-muted">Line Produksi</small>
                        <div class="fw-semibold mt-1">
                            {{ $productionMonth->line->code }} -
                            {{ $productionMonth->line->name }}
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
                        <label for="date" class="form-label">
                            Tanggal Laporan
                        </label>

                        <input
                            type="date"
                            name="date"
                            id="date"
                            class="form-control"
                            min="{{ $periodStart }}"
                            max="{{ $periodEnd }}"
                            value="{{ old('date', $parsedDate->format('Y-m-d')) }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label for="shift" class="form-label">
                            Shift
                        </label>

                        <input
                            type="text"
                            name="shift"
                            id="shift"
                            class="form-control"
                            maxlength="50"
                            value="{{ old('shift', $report?->shift) }}"
                            placeholder="Contoh: S1, S2, SN, Shift Malam"
                            required>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Target Efficiency</small>
                        <div class="fw-semibold mt-1">
                            {{ $currentVersion?->target_efficiency !== null
                                ? $currentVersion->target_efficiency . '%'
                                : '-' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Cycle Time</small>
                        <div class="fw-semibold mt-1">
                            {{ $currentVersion?->cycle_time !== null
                                ? $currentVersion->cycle_time . ' detik/pcs'
                                : '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Data Produksi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-3">Data Produksi</h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="operator_count" class="form-label">
                            Jumlah Operator (man)
                        </label>

                        <input
                            type="number"
                            name="operator_count"
                            id="operator_count"
                            class="form-control"
                            min="0"
                            value="{{ old('operator_count', $report?->operator_count) }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label for="actual_production" class="form-label">
                            Jumlah Produksi Aktual (pcs)
                        </label>

                        <input
                            type="number"
                            name="actual_production"
                            id="actual_production"
                            class="form-control"
                            min="0"
                            value="{{ old('actual_production', $report?->actual_production) }}"
                            required>
                    </div>

                </div>
            </div>
        </div>

        {{-- Waktu Kerja --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-3">Waktu Kerja (Jam)</h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="normal_work_hours" class="form-label">
                            Waktu Kerja Normal
                        </label>

                        <input
                            type="number"
                            name="normal_work_hours"
                            id="normal_work_hours"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ $formatNumber(old('normal_work_hours', $report?->normal_work_hours ?? 0)) }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label for="overtime_hours" class="form-label">
                            Waktu Kerja Over Time
                        </label>

                        <input
                            type="number"
                            name="overtime_hours"
                            id="overtime_hours"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ $formatNumber(old('overtime_hours', $report?->overtime_hours ?? 0)) }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label for="bridging_hours" class="form-label">
                            Waktu Kerja Bridging
                        </label>

                        <input
                            type="number"
                            name="bridging_hours"
                            id="bridging_hours"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ $formatNumber(old('bridging_hours', $report?->bridging_hours ?? 0)) }}"
                            required>
                    </div>

                </div>
            </div>
        </div>

        {{-- WTP --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-2">WTP (Menit)</h5>

                <p class="text-muted mb-4">
                    Masukkan durasi setiap kategori dalam satuan menit.
                    Isi 0 jika tidak terjadi.
                </p>

                <div class="row g-3">

                    @foreach ($wtpCategories as $category)
                    @php
                    $savedDowntime = $report?->downtimes
                    ->firstWhere('downtime_category_version_id', $category->id);
                    @endphp

                    <div class="col-md-6">

                        <label for="downtime_{{ $category->id }}" class="form-label">
                            {{ $category->code }} - {{ $category->name }}
                        </label>

                        <input
                            type="number"
                            name="downtimes[{{ $category->id }}]"
                            id="downtime_{{ $category->id }}"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ $formatNumber(old('downtimes.' . $category->id, $savedDowntime?->duration_minutes ?? 0)) }}"
                            required>

                    </div>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- Planned Downtime --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-2">Planned Downtime (Menit)</h5>

                <p class="text-muted mb-4">
                    Masukkan durasi setiap kategori dalam satuan menit.
                    Isi 0 jika tidak terjadi.
                </p>

                <div class="row g-3">

                    @foreach ($plannedCategories as $category)
                    @php
                    $savedDowntime = $report?->downtimes
                    ->firstWhere('downtime_category_version_id', $category->id);
                    @endphp

                    <div class="col-md-6">

                        <label for="downtime_{{ $category->id }}" class="form-label">
                            {{ $category->code }} - {{ $category->name }}
                        </label>

                        <input
                            type="number"
                            name="downtimes[{{ $category->id }}]"
                            id="downtime_{{ $category->id }}"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ $formatNumber(old('downtimes.' . $category->id, $savedDowntime?->duration_minutes ?? 0)) }}"
                            required>

                    </div>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- Identitas Petugas --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-semibold mb-3">Identitas Petugas</h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="jp_name" class="form-label">JP</label>

                        <input
                            type="text"
                            name="jp_name"
                            id="jp_name"
                            class="form-control"
                            value="{{ old('jp_name', $report?->jp_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="ldr_name" class="form-label">LDR</label>

                        <input
                            type="text"
                            name="ldr_name"
                            id="ldr_name"
                            class="form-control"
                            value="{{ old('ldr_name', $report?->ldr_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="spv_name" class="form-label">SPV</label>

                        <input
                            type="text"
                            name="spv_name"
                            id="spv_name"
                            class="form-control"
                            value="{{ old('spv_name', $report?->spv_name) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">

            @if ($historyMode)

            <a href="{{ route('reports.history.show', $report->id) }}"
                class="btn btn-outline-secondary">
                Kembali ke Detail Laporan
            </a>

            @else

            <a href="{{ route('reports.summary', [
                    'line_id' => $productionMonth->line_id,
                    'production_group_id' => $productionMonth->production_group_id,
                    'period' => sprintf('%04d-%02d', $productionMonth->year, $productionMonth->month),
                ]) }}"
                class="btn btn-outline-secondary">
                Kembali ke Periode
            </a>

            @endif

            <button type="submit" class="btn btn-primary">
                {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Laporan' }}
            </button>

        </div>

    </form>

</div>
@endsection