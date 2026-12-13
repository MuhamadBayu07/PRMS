<?php

namespace App\Services;

use App\Models\ProductionReport;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductionReportExcelExportService
{
    public function loadTemplate(): Spreadsheet
    {
        $templatePath = storage_path(
            'app/templates/Format_Laporan_Produksi_AS-100.xlsx'
        );

        if (!file_exists($templatePath)) {
            throw new \RuntimeException(
                'File template Excel tidak ditemukan.'
            );
        }

        $reader = IOFactory::createReader('Xlsx');
        $reader->setIncludeCharts(true);

        return $reader->load($templatePath);
    }

    public function buildWorkbook(Collection $reports): Spreadsheet
    {
        if ($reports->isEmpty()) {
            throw new \RuntimeException(
                'Tidak ada laporan yang tersedia untuk diekspor.'
            );
        }

        $spreadsheet = $this->loadTemplate();
        $baseSheet = clone $spreadsheet->getActiveSheet();

        $groups = $reports->groupBy(function ($report) {
            return implode('|', [
                $report->report_date->format('Y-m'),
                $report->production_month_id,
                $report->productionMonth->line_id,
                $report->productionMonth->production_group_id,
                strtolower(trim($report->shift)),
            ]);
        });

        $usedNames = [];
        $sheetIndex = 0;

        foreach ($groups as $groupReports) {
            $groupReports = $groupReports
                ->sortBy('report_date')
                ->values();

            $firstReport = $groupReports->first();

            if ($sheetIndex === 0) {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = clone $baseSheet;
                $spreadsheet->addSheet($sheet);
            }

            $sheetName = $this->createSheetName(
                $firstReport,
                $usedNames
            );

            $sheet->setTitle($sheetName);

            $this->fillGeneralInformation($sheet, [
                'line' => $firstReport->productionMonth->line->name,
                'group' => $firstReport->productionMonth->productionGroup->name,
                'month' => $firstReport->report_date->translatedFormat('F Y'),
                'previous_efficiency' => $firstReport->productionMonthVersion->previous_efficiency,
                'target_efficiency' => $firstReport->productionMonthVersion->target_efficiency,
                'cycle_time' => $firstReport->productionMonthVersion->cycle_time,
            ]);

            // Identitas mengikuti posisi sel pada template.
            $sheet->setCellValue('D56', $firstReport->ldr_name);
            $sheet->setCellValue('D57', $firstReport->spv_name);

            foreach ($groupReports as $report) {
                $this->fillDailyReport($sheet, $report);
            }

            $sheetIndex++;
        }

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function createSheetName(
        ProductionReport $report,
        array &$usedNames
    ): string {
        $name = implode('-', [
            $report->productionMonth->line->code,
            $report->productionMonth->productionGroup->name,
            $report->shift,
            $report->report_date->format('M y'),
        ]);

        $name = str_replace(
            ['\\', '/', '?', '*', '[', ']', ':'],
            '-',
            $name
        );

        $name = trim(mb_substr($name, 0, 31));

        $baseName = $name;
        $number = 2;

        while (isset($usedNames[$name])) {
            $suffix = '-' . $number;
            $name = mb_substr(
                $baseName,
                0,
                31 - mb_strlen($suffix)
            ) . $suffix;

            $number++;
        }

        $usedNames[$name] = true;

        return $name;
    }

    public function fillGeneralInformation(
        Worksheet $sheet,
        array $information
    ): void {
        $sheet->setCellValue('B1', $information['line']);
        $sheet->setCellValue('B2', $information['group']);
        $sheet->setCellValue('B3', $information['month']);

        $previousEfficiency = $information['previous_efficiency'];

        $sheet->setCellValue(
            'A7',
            $previousEfficiency !== null
                ? $this->formatEfficiency($previousEfficiency) . ' %'
                : ''
        );

        $sheet->setCellValue(
            'A11',
            $this->formatEfficiency($information['target_efficiency']) . ' %'
        );

        $sheet->setCellValue('B15', $information['cycle_time']);
    }

    public function fillDailyReport(
        Worksheet $sheet,
        ProductionReport $report
    ): void {
        $day = $report->report_date->day;
        $column = Coordinate::stringFromColumnIndex($day + 3);

        // Shift Actual.
        $sheet->setCellValue(
            $column . '17',
            trim($report->shift)
        );

        // Data produksi harian.
        $sheet->setCellValue($column . '18', (int) $report->operator_count);
        $sheet->setCellValue($column . '19', (int) $report->actual_production);
        $sheet->setCellValue($column . '20', (float) $report->normal_work_hours);
        $sheet->setCellValue($column . '21', (float) $report->overtime_hours);
        $sheet->setCellValue($column . '22', (float) $report->bridging_hours);

        $sheet->setCellValue(
            $column . '49',
            (float) $report->productionMonthVersion->target_efficiency
        );

        $categoryRows = [];

        for ($i = 1; $i <= 12; $i++) {
            $categoryRows['E' . $i] = 24 + $i;
        }

        for ($i = 1; $i <= 8; $i++) {
            $categoryRows['K' . $i] = 39 + $i;
        }

        foreach ($report->downtimes as $downtime) {
            $code = strtoupper(
                trim($downtime->downtimeCategoryVersion?->code ?? '')
            );

            if (!isset($categoryRows[$code])) {
                throw new \RuntimeException(
                    "Kode downtime {$code} tidak tersedia pada template Excel."
                );
            }

            $row = $categoryRows[$code];

            $sheet->setCellValue(
                $column . $row,
                (float) $downtime->duration_minutes
            );
        }

        // MH Index: jumlah operator x WP (jam) / produksi aktual.
        // Mengikuti rumus terbaru pada model ProductionReport.
        $sheet->setCellValue(
            $column . '53',
            '=IF(' . $column . '19>0,('
                . $column . '18*' . $column . '38)/'
                . $column . '19,0)'
        );

        $sheet->setCellValue($column . '55', $report->jp_name);
    }

    private function formatEfficiency($value): string
    {
        return rtrim(
            rtrim(number_format((float) $value, 4, '.', ''), '0'),
            '.'
        );
    }
}
