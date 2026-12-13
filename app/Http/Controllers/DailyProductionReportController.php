<?php

namespace App\Http\Controllers;

use App\Models\ProductionMonth;
use App\Models\ProductionReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DailyProductionReportController extends Controller
{
    /**
     * Menampilkan form laporan harian.
     *
     * Jika dibuka dari tombol laporan baru, tampilkan form kosong.
     * Jika dibuka dari riwayat, tampilkan laporan berdasarkan tanggal dan Shift.
     */
    public function create(Request $request, ProductionMonth $productionMonth): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'shift' => ['nullable', 'string', 'max:50'],
        ]);

        $date = $validated['date'] ?? $this->defaultReportDate($productionMonth);

        $date = $this->validateReportDate($date, $productionMonth);

        $shift = isset($validated['shift'])
            ? trim($validated['shift'])
            : null;

        $currentVersion = $productionMonth->versions()
            ->where('is_current', true)
            ->firstOrFail();

        $categoryVersions = $productionMonth
            ->downtimeCategoryVersions()
            ->orderBy('code')
            ->get();

        $report = null;

        // Cari laporan hanya jika tanggal dan Shift sama-sama tersedia.
        if ($shift !== null && $shift !== '') {
            $report = $productionMonth->reports()
                ->whereDate('report_date', $date->toDateString())
                ->where('shift', $shift)
                ->with('downtimes')
                ->first();
        }

        return view('reports.daily-form', [
            'productionMonth' => $productionMonth,
            'currentVersion' => $currentVersion,
            'categoryVersions' => $categoryVersions,
            'report' => $report,
            'date' => $date,
            'historyMode' => false,
        ]);
    }

    /**
     * Menampilkan form edit yang dibuka dari halaman Riwayat.
     */
    public function historyEdit(ProductionReport $report): View
    {
        $report->load([
            'productionMonth',
            'productionMonthVersion',
            'downtimes',
        ]);

        $productionMonth = $report->productionMonth;

        if (!$productionMonth || !$report->productionMonthVersion) {
            abort(404);
        }

        $categoryVersions = $productionMonth
            ->downtimeCategoryVersions()
            ->orderBy('code')
            ->get();

        return view('reports.daily-form', [
            'productionMonth' => $productionMonth,
            'currentVersion' => $report->productionMonthVersion,
            'categoryVersions' => $categoryVersions,
            'report' => $report,
            'date' => Carbon::parse($report->report_date),
            'historyMode' => true,
        ]);
    }

    /**
     * Menyimpan laporan harian baru atau perubahan dari form laporan.
     */
    public function store(Request $request, ProductionMonth $productionMonth)
    {
        $validated = $this->validateReportInput($request);

        $date = $this->validateReportDate(
            $validated['date'],
            $productionMonth
        );

        $this->saveReport($productionMonth, $validated, $date);

        return redirect()->route('reports.summary', [
            'line_id' => $productionMonth->line_id,
            'production_group_id' => $productionMonth->production_group_id,
            'period' => sprintf(
                '%04d-%02d',
                $productionMonth->year,
                $productionMonth->month
            ),
        ])->with('success', 'Laporan harian berhasil disimpan.');
    }

    /**
     * Memperbarui laporan yang dipilih dari halaman Riwayat.
     */
    public function historyUpdate(Request $request, ProductionReport $report)
    {
        $validated = $this->validateReportInput($request);

        $productionMonth = $report->productionMonth;

        if (!$productionMonth) {
            abort(404);
        }

        $date = $this->validateReportDate(
            $validated['date'],
            $productionMonth
        );

        $this->saveReport(
            $productionMonth,
            $validated,
            $date,
            $report
        );

        return redirect()
            ->route('reports.history.show', $report->id)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Validasi data laporan.
     */
    private function validateReportInput(Request $request): array
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'shift' => ['required', 'string', 'max:50'],
            'operator_count' => ['required', 'integer', 'min:0'],
            'actual_production' => ['required', 'integer', 'min:0'],
            'normal_work_hours' => ['required', 'numeric', 'min:0'],
            'overtime_hours' => ['required', 'numeric', 'min:0'],
            'bridging_hours' => ['required', 'numeric', 'min:0'],
            'jp_name' => ['nullable', 'string', 'max:100'],
            'ldr_name' => ['nullable', 'string', 'max:100'],
            'spv_name' => ['nullable', 'string', 'max:100'],
            'downtimes' => ['nullable', 'array'],
            'downtimes.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['shift'] = trim($validated['shift']);

        if ($validated['shift'] === '') {
            throw ValidationException::withMessages([
                'shift' => 'Kode Shift wajib diisi.',
            ]);
        }

        return $validated;
    }

    /**
     * Menyimpan laporan baru atau memperbarui laporan yang sudah ada.
     *
     * Laporan dibedakan berdasarkan tanggal dan Shift.
     * Versi parameter historis tetap dipertahankan saat laporan diedit.
     */
    private function saveReport(
        ProductionMonth $productionMonth,
        array $validated,
        Carbon $date,
        ?ProductionReport $existingReport = null
    ): void {
        $categoryVersions = $productionMonth
            ->downtimeCategoryVersions()
            ->orderBy('code')
            ->get();

        if ($categoryVersions->isEmpty()) {
            throw ValidationException::withMessages([
                'date' => 'Periode ini belum memiliki kategori downtime.',
            ]);
        }

        $allowedIds = $categoryVersions
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();

        $submittedIds = array_map(
            'intval',
            array_keys($validated['downtimes'] ?? [])
        );

        if (array_diff($submittedIds, $allowedIds)) {
            throw ValidationException::withMessages([
                'downtimes' => 'Terdapat kategori downtime yang tidak sesuai dengan periode.',
            ]);
        }

        DB::transaction(function () use (
            $productionMonth,
            $validated,
            $date,
            $categoryVersions,
            $existingReport
        ) {
            if ($existingReport) {
                $report = $productionMonth->reports()
                    ->whereKey($existingReport->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            } else {
                $currentVersion = $productionMonth->versions()
                    ->where('is_current', true)
                    ->firstOrFail();

                $report = $productionMonth->reports()->firstOrNew([
                    'report_date' => $date->toDateString(),
                    'shift' => $validated['shift'],
                ]);

                if (!$report->exists) {
                    $report->production_month_version_id = $currentVersion->id;
                }
            }

            // Cegah duplikasi tanggal dan Shift.
            $duplicateReport = $productionMonth->reports()
                ->whereDate('report_date', $date->toDateString())
                ->where('shift', $validated['shift'])
                ->when(
                    $report->exists,
                    fn($query) => $query->where('id', '!=', $report->id)
                )
                ->exists();

            if ($duplicateReport) {
                throw ValidationException::withMessages([
                    'shift' => 'Laporan untuk tanggal dan Shift tersebut sudah tersedia. Silakan buka laporan yang sudah ada.',
                ]);
            }

            $report->report_date = $date->toDateString();
            $report->shift = $validated['shift'];

            $report->operator_count = $validated['operator_count'];
            $report->actual_production = $validated['actual_production'];
            $report->normal_work_hours = $validated['normal_work_hours'];
            $report->overtime_hours = $validated['overtime_hours'];
            $report->bridging_hours = $validated['bridging_hours'];

            $report->jp_name = $validated['jp_name'] ?? null;
            $report->ldr_name = $validated['ldr_name'] ?? null;
            $report->spv_name = $validated['spv_name'] ?? null;

            $report->save();

            foreach ($categoryVersions as $categoryVersion) {
                $report->downtimes()->updateOrCreate(
                    [
                        'downtime_category_version_id' => $categoryVersion->id,
                    ],
                    [
                        'duration_minutes' =>
                        $validated['downtimes'][$categoryVersion->id] ?? 0,
                    ]
                );
            }
        });
    }

    /**
     * Menentukan tanggal awal saat membuat laporan baru.
     */
    private function defaultReportDate(
        ProductionMonth $productionMonth
    ): string {
        if (
            now()->month === (int) $productionMonth->month &&
            now()->year === (int) $productionMonth->year
        ) {
            return now()->format('Y-m-d');
        }

        return sprintf(
            '%04d-%02d-01',
            $productionMonth->year,
            $productionMonth->month
        );
    }

    /**
     * Memastikan tanggal berada dalam periode bulanan yang dipilih.
     */
    private function validateReportDate(
        string $date,
        ProductionMonth $productionMonth
    ): Carbon {
        $reportDate = Carbon::createFromFormat('!Y-m-d', $date);

        if (
            (int) $reportDate->format('m') !== (int) $productionMonth->month ||
            (int) $reportDate->format('Y') !== (int) $productionMonth->year
        ) {
            throw ValidationException::withMessages([
                'date' => 'Tanggal laporan harus berada dalam periode bulanan yang dipilih.',
            ]);
        }

        return $reportDate;
    }
}
