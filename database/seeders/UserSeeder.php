<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('prms.admin_password');
        $operatorPassword = config('prms.operator_password');

        if (!$adminPassword || !$operatorPassword) {
            throw new RuntimeException(
                'Password awal belum diatur pada file .env.'
            );
        }

        DB::transaction(function () use (
            $adminPassword,
            $operatorPassword
        ) {
            $admin = User::whereIn('email', [
                'admin@prms.local',
                'admin@prms.test',
            ])->first();

            $operator = User::whereIn('email', [
                'operator@prms.local',
                'operator@prms.test',
            ])->first();

            if ($admin && $admin->role !== 'admin') {
                throw new RuntimeException(
                    'Email Admin sudah digunakan oleh akun dengan role berbeda.'
                );
            }

            if ($operator && $operator->role !== 'operator') {
                throw new RuntimeException(
                    'Email Operator sudah digunakan oleh akun dengan role berbeda.'
                );
            }

            $admin ??= new User();
            $operator ??= new User();

            $admin->fill([
                'name' => 'Administrator PRMS',
                'email' => 'admin@prms.local',
                'password' => $adminPassword,
                'role' => 'admin',
                'is_active' => true,
            ])->save();

            $operator->fill([
                'name' => 'Operator Produksi',
                'email' => 'operator@prms.local',
                'password' => $operatorPassword,
                'role' => 'operator',
                'is_active' => true,
            ])->save();
        });
    }
}
