<?php

namespace App\Http\Controllers;

use App\Models\Line;
use App\Models\User;
use App\Models\ProductionReport;

class DashboardController extends Controller
{
    public function index()
    {
        // Data line produksi
        $totalLines = Line::count();

        $activeLines = Line::where('is_active', true)->count();

        $lines = Line::orderBy('code')->get();

        // Data pengguna sistem
        $totalUsers = User::count();

        // Jumlah laporan produksi yang tersimpan hari ini
        $todayReports = ProductionReport::whereDate(
            'report_date',
            now()->toDateString()
        )->count();

        return view('dashboard.index', compact(
            'totalLines',
            'activeLines',
            'lines',
            'totalUsers',
            'todayReports'
        ));
    }
}
