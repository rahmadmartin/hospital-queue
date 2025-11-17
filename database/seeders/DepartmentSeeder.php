<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::create([
            'name' => 'Poli Umum',
            'description' => 'Pemeriksaan kesehatan umum',
            'is_active' => true
        ]);

        Department::create([
            'name' => 'Poli Gigi',
            'description' => 'Layanan kesehatan gigi',
            'is_active' => true
        ]);

        Department::create([
            'name' => 'Poli Anak',
            'description' => 'Layanan kesehatan anak-anak',
            'is_active' => true
        ]);

        Department::create([
            'name' => 'Poli Mata',
            'description' => 'Layanan kesehatan mata',
            'is_active' => true
        ]);

        Department::create([
            'name' => 'Poli Jantung',
            'description' => 'Layanan kesehatan jantung',
            'is_active' => true
        ]);
    }
}
