<?php

namespace App\Http\Controllers;

use App\Models\Line;
use App\Models\ProductionGroup;
use App\Models\ProductionMonth;
use App\Models\ProductionReport;
use App\Models\DowntimeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class ProductionReportController extends Controller
{
    public function index(Request $request): View
    {
        $lines = Line::where('is_active', true)
            ->orderBy('code')
            ->get();

        $groups = ProductionGroup::where('is_active', true)
            ->orderBy('code')
            ->get();

        $selectedLine = null;
        $selectedGroup = null;
        $productionMonths = collect();
        $mode = null;
        $selectedPeriod = null;

        if ($request->hasAny(['line_id', 'production_group_id'])) {

            $mode = $request->input(
                'mode',
                $request->filled('period') ? 'selected' : 'all'
            );

            $validated = $request->validate([
                'line_id' => [
                    'required',
                    'integer',
                    'exists:lines,id',
                ],
                'production_group_id' => [
                    'required',
                    'integer',
                    'exists:production_groups,id',
                ],
                'mode' => [
                    'required',
                    'in:selected,all',
                ],
                'period' => $mode === 'selected'
                    ? ['required', 'date_format:Y-m']
                    : ['nullable', 'date_format:Y-m'],
            ]);

            $selectedLine = Line::where('is_active', true)
                ->findOrFail($validated['line_id']);

            $selectedGroup = ProductionGroup::where('is_active', true)
                ->findOrFail($validated['production_group_id']);

            $query = ProductionMonth::where(
                'line_id',
                $selectedLine->id
            )
                ->where(
                    'production_group_id',
                    $selectedGroup->id
                );

            if ($mode === 'selected') {

                $date = Carbon::createFromFormat(
                    '!Y-m',
                    $validated['period']
                );

                $month = (int) $date->format('m');
                $year = (int) $date->format('Y');

                $query->where('month', $month)
                    ->where('year', $year);

                $selectedPeriod = $validated['period'];
            }

            $productionMonths = $query
                ->orderByDesc('year')
                ->orderByDesc('month')
                ->get();
        }

        return view('reports.index', compact(
            'lines',
            'groups',
            'selectedLine',
            'selectedGroup',
            'productionMonths',
            'mode',
            'selectedPeriod'
        ));
    }

    /**
     * Menampilkan riwayat seluruh laporan produksi harian.
     */
    public function history(Request $request): View
    {
        $validated = $request->validate([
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
            'period' => [
                'nullable',
                'date_format:Y-m',
            ],
        ]);

        // Ambil seluruh line dan grup agar laporan lama
        // tetap bisa ditemukan meskipun sudah tidak aktif.
        $lines = Line::orderBy('code')->get();

        $groups = ProductionGroup::orderBy('code')->get();

        // Ambil laporan yang benar-benar sudah tersimpan.
        $query = ProductionReport::with([
            'productionMonth.line',
            'productionMonth.productionGroup',
        ]);

        // Filter line produksi.
        if (!empty($validated['line_id'])) {
            $query->whereHas('productionMonth', function ($monthQuery) use ($validated) {
                $monthQuery->where(
                    'line_id',
                    $validated['line_id']
                );
            });
        }

        // Filter grup produksi.
        if (!empty($validated['production_group_id'])) {
            $query->whereHas('productionMonth', function ($monthQuery) use ($validated) {
                $monthQuery->where(
                    'production_group_id',
                    $validated['production_group_id']
                );
            });
        }

        // Filter bulan dan tahun.
        if (!empty($validated['period'])) {
            $date = Carbon::createFromFormat(
                '!Y-m',
                $validated['period']
            );

            $query->whereHas('productionMonth', function ($monthQuery) use ($date) {
                $monthQuery
                    ->where('month', (int) $date->format('m'))
                    ->where('year', (int) $date->format('Y'));
            });
        }

        $reports = $query
            ->orderByDesc('report_date')
            ->paginate(20)
            ->withQueryString();

        return view('reports.history', compact(
            'lines',
            'groups',
            'reports'
        ));
    }

    /**
     * Menampilkan detail satu laporan dari halaman riwayat.
     */
    public function historyShow(ProductionReport $report): View
    {
        $report->load([
            'productionMonth.line',
            'productionMonth.productionGroup',
            'productionMonthVersion',
            'downtimes.downtimeCategoryVersion',
        ]);

        return view('reports.history-detail', compact('report'));
    }

    public function summary(Request $request): View
    {
        $validated = $request->validate([
            'line_id' => ['required', 'integer', 'exists:lines,id'],
            'production_group_id' => ['required', 'integer', 'exists:production_groups,id'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $line = Line::where('is_active', true)
            ->findOrFail($validated['line_id']);

        $group = ProductionGroup::where('is_active', true)
            ->findOrFail($validated['production_group_id']);

        $date = Carbon::createFromFormat('!Y-m', $validated['period']);

        $month = (int) $date->format('m');
        $year = (int) $date->format('Y');

        $productionMonth = ProductionMonth::with([
            'reports' => function ($query) {
                $query->with([
                    'downtimes.downtimeCategoryVersion',
                    'productionMonthVersion',
                ])->orderBy('report_date');
            },
            'versions' => function ($query) {
                $query->where('is_current', true);
            },
        ])
            ->where('line_id', $line->id)
            ->where('production_group_id', $group->id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        $currentVersion = $productionMonth?->versions->first();

        return view('reports.summary', [
            'line' => $line,
            'group' => $group,
            'month' => $month,
            'year' => $year,
            'productionMonth' => $productionMonth,
            'currentVersion' => $currentVersion,
            'reports' => $productionMonth
                ? $productionMonth->reports
                : collect(),
            'period' => $validated['period'],
        ]);
    }

    public function storeMonth(Request $request)
    {
        $validated = $request->validate([
            'line_id' => ['required', 'integer', 'exists:lines,id'],
            'production_group_id' => ['required', 'integer', 'exists:production_groups,id'],
            'period' => ['required', 'date_format:Y-m'],
            'previous_efficiency' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'target_efficiency' => ['required', 'numeric', 'min:0', 'max:100'],
            'cycle_time' => ['required', 'numeric', 'gt:0'],
        ]);

        $line = Line::where('is_active', true)
            ->findOrFail($validated['line_id']);

        $group = ProductionGroup::where('is_active', true)
            ->findOrFail($validated['production_group_id']);

        $date = Carbon::createFromFormat('!Y-m', $validated['period']);

        $month = (int) $date->format('m');
        $year = (int) $date->format('Y');

        DB::transaction(function () use (
            $line,
            $group,
            $month,
            $year,
            $validated
        ) {
            $productionMonth = ProductionMonth::firstOrCreate([
                'line_id' => $line->id,
                'production_group_id' => $group->id,
                'month' => $month,
                'year' => $year,
            ]);

            if (!$productionMonth->wasRecentlyCreated) {
                throw ValidationException::withMessages([
                    'period' => 'Periode produksi ini sudah terdaftar.',
                ]);
            }

            $productionMonth->versions()->create([
                'version_number' => 1,
                'previous_efficiency' => $validated['previous_efficiency'] ?? null,
                'target_efficiency' => $validated['target_efficiency'],
                'cycle_time' => $validated['cycle_time'],
                'effective_at' => now(),
                'change_reason' => null,
                'is_current' => true,
                'created_by' => Auth::id(),
            ]);

            // Ambil seluruh kategori downtime yang aktif.
            $categories = DowntimeCategory::where('is_active', true)
                ->with('versions')
                ->get();

            if ($categories->isEmpty()) {
                throw ValidationException::withMessages([
                    'period' => 'Belum ada kategori downtime yang aktif.',
                ]);
            }

            $categoryMappings = [];
            $now = now();

            foreach ($categories as $category) {
                // Gunakan versi dengan nomor tertinggi.
                $latestVersion = $category->versions
                    ->sortByDesc('version_number')
                    ->first();

                if (!$latestVersion) {
                    throw ValidationException::withMessages([
                        'period' => "Kategori {$category->id} belum memiliki versi.",
                    ]);
                }

                $categoryMappings[] = [
                    'production_month_id' => $productionMonth->id,
                    'downtime_category_id' => $category->id,
                    'downtime_category_version_id' => $latestVersion->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Simpan seluruh hubungan kategori ke periode baru.
            DB::table('production_month_downtime_versions')
                ->insert($categoryMappings);
        });

        return redirect()->route('reports.summary', [
            'line_id' => $line->id,
            'production_group_id' => $group->id,
            'period' => $validated['period'],
        ])->with('success', 'Periode produksi berhasil dibuat.');
    }
}
