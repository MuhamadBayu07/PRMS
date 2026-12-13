<?php

namespace App\Http\Controllers;

use App\Models\OperatorPermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    // Halaman utama pengaturan
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();

        $permissions = OperatorPermission::orderBy('id')->get();

        return view('settings.index', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'permissions'
        ));
    }

    // Menyimpan pengaturan hak akses Operator
    public function updatePermissions(Request $request)
    {
        $validated = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['required', 'boolean'],
        ]);

        $allowedFeatures = ['dashboard', 'reports', 'history'];

        $submittedFeatures = array_keys($validated['permissions']);

        if (array_diff($submittedFeatures, $allowedFeatures)) {
            abort(422, 'Terdapat fitur hak akses yang tidak valid.');
        }

        DB::transaction(function () use ($validated) {
            foreach ($validated['permissions'] as $feature => $isEnabled) {
                OperatorPermission::updateOrCreate(
                    ['feature' => $feature],
                    ['is_enabled' => $isEnabled]
                );
            }
        });

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan hak akses Operator berhasil disimpan.');
    }
}
