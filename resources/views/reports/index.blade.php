@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Indikator Tahapan --}}
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-primary rounded-pill px-3 py-2">
                1. Pilih Produksi
            </span>

            <i class="bi bi-chevron-right text-muted"></i>

            <span class="badge bg-secondary rounded-pill px-3 py-2">
                2. Ringkasan Periode
            </span>
        </div>

        <h4 class="fw-bold mb-1">Pilih Produksi</h4>

        <p class="text-muted mb-0">
            Pilih line dan grup produksi untuk melihat atau membuat periode laporan.
        </p>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Pilihan Produksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-semibold mb-2">Pilihan Produksi</h5>

            <p class="text-muted mb-4">
                Tentukan line, grup, dan bulan laporan yang ingin dikelola.
            </p>

            <form action="{{ route('reports.index') }}" method="GET">

                <div class="row g-3">

                    {{-- Line --}}
                    <div class="col-md-4">
                        <label for="line_id" class="form-label">
                            Line Produksi
                        </label>

                        <select name="line_id" id="line_id"
                            class="form-select" required>

                            <option value="">Pilih Line</option>

                            @foreach ($lines as $line)
                            <option value="{{ $line->id }}"
                                {{ request('line_id') == $line->id ? 'selected' : '' }}>
                                {{ $line->code }} - {{ $line->name }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Group --}}
                    <div class="col-md-4">
                        <label for="production_group_id" class="form-label">
                            Grup Produksi
                        </label>

                        <select name="production_group_id"
                            id="production_group_id"
                            class="form-select" required>

                            <option value="">Pilih Grup</option>

                            @foreach ($groups as $group)
                            <option value="{{ $group->id }}"
                                {{ request('production_group_id') == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Bulan --}}
                    <div class="col-md-4">
                        <label for="period" class="form-label">
                            Bulan dan Tahun
                        </label>

                        <input type="month"
                            name="period"
                            id="period"
                            class="form-control"
                            value="{{ request('period') }}">
                    </div>

                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end flex-wrap gap-2 mt-4">

                    <button type="submit"
                        name="mode"
                        value="selected"
                        class="btn btn-outline-primary">

                        <i class="bi bi-search me-1"></i>
                        Tampilkan Periode

                    </button>

                    <button type="submit"
                        name="mode"
                        value="all"
                        class="btn btn-outline-secondary">

                        <i class="bi bi-calendar3 me-1"></i>
                        Lihat Semua Periode

                    </button>

                    <button type="submit"
                        formaction="{{ route('reports.summary') }}"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle me-1"></i>
                        Buat Periode Baru

                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- Riwayat Periode --}}
    @if ($selectedLine && $selectedGroup)

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h5 class="fw-semibold mb-1">
                        @if ($mode === 'selected')
                        Hasil Pencarian Periode
                        @else
                        Riwayat Semua Periode
                        @endif
                    </h5>

                    <p class="text-muted mb-0">
                        {{ $selectedLine->code }} - {{ $selectedLine->name }}
                        <span class="mx-1">|</span>
                        {{ $selectedGroup->name }}
                    </p>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    {{ $productionMonths->count() }} Periode
                </span>

            </div>

            @if ($productionMonths->isNotEmpty())

            <div class="list-group list-group-flush">

                @foreach ($productionMonths as $productionMonth)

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

                $periodLabel = ($monthNames[$productionMonth->month] ?? 'Bulan tidak diketahui')
                . ' ' . $productionMonth->year;

                $periodValue = sprintf(
                '%04d-%02d',
                $productionMonth->year,
                $productionMonth->month
                );
                @endphp

                <div class="list-group-item px-0 py-3">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded bg-light p-3">
                                <i class="bi bi-calendar-month fs-4 text-primary"></i>
                            </div>

                            <div>
                                <h6 class="fw-semibold mb-1">
                                    {{ $periodLabel }}
                                </h6>

                                <small class="text-muted">
                                    Periode laporan produksi
                                </small>
                            </div>

                        </div>

                        <a href="{{ route('reports.summary', [
                                        'line_id' => $selectedLine->id,
                                        'production_group_id' => $selectedGroup->id,
                                        'period' => $periodValue,
                                    ]) }}"
                            class="btn btn-outline-primary btn-sm">

                            Buka Periode

                        </a>

                    </div>

                </div>

                @endforeach

            </div>

            @else

            <div class="text-center py-5">

                <i class="bi bi-calendar-x fs-1 text-muted"></i>

                @if ($mode === 'selected')
                <h6 class="fw-semibold mt-3">
                    Periode Tidak Ditemukan
                </h6>

                <p class="text-muted mb-0">
                    Periode yang kamu pilih belum terdaftar untuk line dan grup produksi ini.
                    Kamu bisa membuatnya melalui tombol Buat Periode Baru.
                </p>
                @else
                <h6 class="fw-semibold mt-3">
                    Belum Ada Periode Produksi
                </h6>

                <p class="text-muted mb-0">
                    Belum ada periode laporan untuk line dan grup produksi ini.
                </p>
                @endif

            </div>

            @endif

        </div>

    </div>

    @endif

</div>
@endsection