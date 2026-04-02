<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Departments
        $departments = [
            ['name' => 'Operasi', 'code' => 'OPS'],
            ['name' => 'Human Resources', 'code' => 'HR'],
            ['name' => 'Dispatch', 'code' => 'DSP'],
            ['name' => 'Maintenance', 'code' => 'MNT'],
            ['name' => 'Keamanan', 'code' => 'KMN'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        $opsDept = Department::where('code', 'OPS')->first();
        $hrDept = Department::where('code', 'HR')->first();
        $dspDept = Department::where('code', 'DSP')->first();

        // Create Admin Users
        User::create([
            'name' => 'Pengawas Utama',
            'nip' => 'ADM001',
            'email' => 'pengawas@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $opsDept->id,
            'position' => 'Pengawas Utama',
        ]);

        User::create([
            'name' => 'Admin HR',
            'nip' => 'ADM002',
            'email' => 'hr@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $hrDept->id,
            'position' => 'HR Staff',
        ]);

        User::create([
            'name' => 'Dispatcher',
            'nip' => 'ADM003',
            'email' => 'dispatcher@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $dspDept->id,
            'position' => 'Dispatcher',
        ]);

        User::create([
            'name' => 'Pengawas Lapangan',
            'nip' => 'ADM004',
            'email' => 'pengawas.lapangan@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $opsDept->id,
            'position' => 'Pengawas Lapangan',
        ]);

        // Create Sample Karyawan
        User::create([
            'name' => 'Budi Santoso',
            'nip' => 'KRY001',
            'email' => 'budi@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'department_id' => $opsDept->id,
            'position' => 'AMT 1',
        ]);

        User::create([
            'name' => 'Andi Prasetyo',
            'nip' => 'KRY002',
            'email' => 'andi@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'department_id' => $opsDept->id,
            'position' => 'AMT 2',
        ]);

        User::create([
            'name' => 'Siti Rahayu',
            'nip' => 'KRY003',
            'email' => 'siti@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'department_id' => $opsDept->id,
            'position' => 'AMT 1',
        ]);

        User::create([
            'name' => 'Deni Wijaya',
            'nip' => 'KRY004',
            'email' => 'deni@pertamina.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'department_id' => $dspDept->id,
            'position' => 'AMT 2',
        ]);
    }
}
