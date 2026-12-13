<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Menampilkan daftar pengguna
    public function index()
    {
        $users = User::orderBy('id')->get();

        return view('settings.users.index', compact('users'));
    }

    // Menampilkan formulir tambah pengguna
    public function create()
    {
        return view('settings.users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    // Menampilkan formulir edit pengguna
    public function edit(User $user)
    {
        return view('settings.users.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Mencegah Admin terakhir kehilangan hak Administrator
        if (
            $user->isAdmin() &&
            $user->isActive() &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')
            ->where('is_active', true)
            ->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Admin terakhir yang aktif tidak dapat diubah perannya.',
                ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('settings.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan akun
    public function toggleStatus(User $user)
    {
        // Mencegah penonaktifan Admin terakhir
        if (
            $user->isAdmin() &&
            $user->isActive() &&
            User::where('role', 'admin')
            ->where('is_active', true)
            ->count() <= 1
        ) {
            return back()->withErrors([
                'status' => 'Admin terakhir yang aktif tidak dapat dinonaktifkan.',
            ]);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with(
            'success',
            $user->is_active
                ? 'Akun berhasil diaktifkan.'
                : 'Akun berhasil dinonaktifkan.'
        );
    }
}
