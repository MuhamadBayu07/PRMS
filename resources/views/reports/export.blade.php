
@extends('layouts.app')

@section('title', 'Export Excel')
@section('page-heading', 'Export Excel')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Export Excel</h4>
        <p class="text-muted mb-0">
            Unduh laporan produksi berdasarkan periode yang dipilih.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('reports.export.preview') }}" method="GET" id="exportForm">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="export_type" class="form-label fw-semibold">
                            Jenis Periode
                        </label>

                        <select name="export_type" id="export_type" class="form-select">
                            <option value="weekly">Mingguan</option>
                            <option value="monthly" selected>Bulanan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="line_id" class="form-label fw-semibold">
                            Line Produksi
                        </label>

                        <select name="line_id" id="line_id" class="form-select">
                            <option value="">Semua Line</option>
                            @foreach ($lines as $line)
                                <option value="{{ $line->id }}">
                                    {{ $line->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="production_group_id" class="form-label fw-semibold">
                            Grup Produksi
                        </label>

                        <select name="production_group_id" id="production_group_id" class="form-select">
                            <option value="">Semua Grup</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6" id="weeklyField" style="display: none;">
                        <label for="week_start" class="form-label fw-semibold">
                            Tanggal dalam Minggu
                        </label>
                        <input type="date" name="week_start" id="week_start" class="form-control">
                        <small class="text-muted">
                            Periode dihitung dari Senin sampai Minggu.
                        </small>
                    </div>

                    <div class="col-md-6" id="monthlyField">
                        <label for="month" class="form-label fw-semibold">
                            Bulan
                        </label>
                        <input type="month" name="month" id="month" class="form-control"
                            value="{{ now()->format('Y-m') }}">
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Periksa Data
                    </button>
                </div>

            </form>

        </div>
    </div>

    <div class="alert alert-info mt-4 mb-0">
        <div class="d-flex gap-2">
            <i class="bi bi-info-circle"></i>
            <div>
                <strong>Informasi Export</strong>
                <p class="mb-0 mt-1">
                    File Excel hanya akan memuat laporan yang sudah tersimpan.
                    Data laporan lama tetap menggunakan parameter dan kategori
                    sesuai versi yang berlaku saat laporan dibuat.
                </p>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const exportType = document.getElementById('export_type');

        const fields = {
            weekly: document.getElementById('weeklyField'),
            monthly: document.getElementById('monthlyField'),
        };

        function updatePeriodFields() {
            Object.values(fields).forEach(field => {
                field.style.display = 'none';
            });

            fields[exportType.value].style.display = 'block';
        }

        exportType.addEventListener('change', updatePeriodFields);

        updatePeriodFields();
    });
</script>
@endsection
