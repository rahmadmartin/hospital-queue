<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Poli Umum' => ['Dr. Ahmad Santoso', 'Dr. Rina Wijaya', 'Dr. Budi Kusuma'],
            'Poli Gigi' => ['Dr. Siti Nurhaliza', 'Dr. Hendra Kusuma'],
            'Poli Anak' => ['Dr. Anita Wijaya', 'Dr. Rudi Hartono'],
            'Poli Mata' => ['Dr. Dina Purnama'],
            'Poli Jantung' => ['Dr. Bambang Irawan', 'Dr. Lita Sari'],
        ];

        foreach ($departments as $deptName => $doctors) {
            $department = Department::where('name', $deptName)->first();

            foreach ($doctors as $index => $doctorName) {
                Doctor::create([
                    'name' => $doctorName,
                    'department_id' => $department->id,
                    'specialization' => $deptName,
                    'license_number' => 'LIC-' . strtoupper(substr($doctorName, 4)) . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                    'bio' => 'Dokter berpengalaman di ' . $deptName,
                    'is_available' => true
                ]);
            }
        }
    }
}
