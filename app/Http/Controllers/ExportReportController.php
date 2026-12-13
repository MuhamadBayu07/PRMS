<?php

namespace App\Http\Controllers;

use App\Models\Line;
use App\Models\ProductionGroup;
use App\Models\ProductionReport;
use App\Services\ProductionReportExcelExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

class ExportReportController extends Controller
{
    /**
     * Menampilkan halaman Export Excel.
     */
    public function index(): View
    {
        $lines = Line::where('is_active', true)
            ->orderBy('code')
            ->get();

        $groups = ProductionGroup::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('reports.export', [
            'lines' => $lines,
            'groups' => $groups,
        ]);
    }

    /**
     * Memvalidasi filter dan menentukan rentang periode.
     */
    private function resolvePeriod(Request $request): array
    {
        $validated = $request->validate([
            'export_type' => [
                'required',
                Rule::in(['daily', 'weekly', 'monthly', 'yearly']),
            ],
            'line_id' => [
                'nullable',
                'integer',
                'exists:lines,id',
            ],
            'production_group_id' => [
                'nullable',
                'integer',
                'exists:production_groups,id',
            ],
            'report_date' => [
                'required_if:export_type,daily',
                'nullable',
                'date_format:Y-m-d',
            ],
            'week_start' => [
                'required_if:export_type,weekly',
                'nullable',
                'date_format:Y-m-d',
            ],
            'month' => [
                'required_if:export_type,monthly',
                'nullable',
                'date_format:Y-m',
            ],
            'year' => [
                'required_if:export_type,yearly',
                'nullable',
                'integer',
                'digits:4',
                'between:2000,2100',
            ],
        ]);

        $startDate = null;
        $endDate = null;

        switch ($validated['export_type']) {
            case 'daily':
                $startDate = Carbon::createFromFormat(
                    'Y-m-d',
                    $validated['report_date']
                )->startOfDay();

                $endDate = $startDate->copy()->endOfDay();
                break;

            case 'weekly':
                $startDate = Carbon::createFromFormat(
                    'Y-m-d',
                    $validated['week_start']
                )->startOfWeek(Carbon::MONDAY)->startOfDay();

                $endDate = $startDate->copy()
                    ->endOfWeek(Carbon::SUNDAY)
                    ->endOfDay();
                break;

            case 'monthly':
                $startDate = Carbon::createFromFormat(
                    'Y-m',
                    $validated['month']
                )->startOfMonth()->startOfDay();

                $endDate = $startDate->copy()
                    ->endOfMonth()
                    ->endOfDay();
                break;

            case 'yearly':
                $startDate = Carbon::createFromDate(
                    (int) $validated['year'],
                    1,
                    1
                )->startOfDay();

                $endDate = $startDate->copy()
                    ->endOfYear()
                    ->endOfDay();
                break;
        }

        if (!$startDate || !$endDate) {
            abort(422, 'Periode ekspor tidak valid.');
        }

        return [
            'validated' => $validated,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }

    /**
     * Mengambil laporan sesuai filter periode.
     */
    private function getReports(
        array $filters
    ): \Illuminate\Database\Eloquent\Collection {
        $validated = $filters['validated'];

        $reportsQuery = ProductionReport::query()
            ->with([
                'productionMonth.line',
                'productionMonth.productionGroup',
                'productionMonthVersion',
                'downtimes.downtimeCategoryVersion',
            ])
            ->whereBetween('report_date', [
                $filters['startDate']->toDateString(),
                $filters['endDate']->toDateString(),
            ]);

        if (!empty($validated['line_id'])) {
            $reportsQuery->whereHas(
                'productionMonth',
                function ($query) use ($validated) {
                    $query->where('line_id', $validated['line_id']);
                }
            );
        }

        if (!empty($validated['production_group_id'])) {
            $reportsQuery->whereHas(
                'productionMonth',
                function ($query) use ($validated) {
                    $query->where(
                        'production_group_id',
                        $validated['production_group_id']
                    );
                }
            );
        }

        return $reportsQuery
            ->orderBy('report_date')
            ->orderBy('production_month_id')
            ->orderBy('shift')
            ->get();
    }

    /**
     * Menampilkan pemeriksaan data sebelum export.
     */
    public function preview(Request $request): View
    {
        $filters = $this->resolvePeriod($request);
        $reports = $this->getReports($filters);

        return view('reports.export-preview', [
            'reports' => $reports,
            'startDate' => $filters['startDate'],
            'endDate' => $filters['endDate'],
            'exportType' => $filters['validated']['export_type'],
        ]);
    }

    /**
     * Membuat dan mengunduh file Excel.
     */
    public function download(
        Request $request,
        ProductionReportExcelExportService $exportService
    ) {
        $filters = $this->resolvePeriod($request);
        $reports = $this->getReports($filters);

        if ($reports->isEmpty()) {
            abort(404, 'Tidak ada laporan yang tersedia untuk diekspor.');
        }

        $spreadsheet = $exportService->buildWorkbook($reports);

        $exportType = $filters['validated']['export_type'];
        $start = $filters['startDate']->format('Y-m-d');
        $end = $filters['endDate']->format('Y-m-d');

        $fileName = "laporan-produksi-{$exportType}-{$start}-{$end}.xlsx";

        // Buat file sementara untuk menyimpan workbook.
        $temporaryFile = tempnam(
            sys_get_temp_dir(),
            'prms_export_'
        );

        if ($temporaryFile === false) {
            $spreadsheet->disconnectWorksheets();

            throw new \RuntimeException(
                'Gagal membuat file sementara untuk export Excel.'
            );
        }

        try {
            $writer = new Xlsx($spreadsheet);
            $writer->setIncludeCharts(true);

            // Simpan workbook terlebih dahulu ke file server.
            $writer->save($temporaryFile);

            $spreadsheet->disconnectWorksheets();
        } catch (Throwable $exception) {
            if (file_exists($temporaryFile)) {
                unlink($temporaryFile);
            }

            $spreadsheet->disconnectWorksheets();

            throw $exception;
        }

        // Kirim file yang sudah selesai dibuat ke browser.
        // Bersihkan output buffer sebelum mengirim file Excel.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()
            ->download(
                $temporaryFile,
                $fileName,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'no-store, no-cache, must-revalidate',
                    'Pragma' => 'public',
                ]
            )
            ->deleteFileAfterSend(true);
    }
}
