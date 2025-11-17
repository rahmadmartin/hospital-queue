<?php

namespace Database\Seeders;

use App\Models\BpjsPeserta;
use Illuminate\Database\Seeder;

class BpjsPesertaSeeder extends Seeder
{
    public function run(): void
    {
        BpjsPeserta::create([
            'nik' => '3173020812900001',
            'no_kartu' => '0000123456789',
            'nama' => 'Budi Santoso',
            'tgl_lahir' => '1990-12-08',
            'status_kepesertaan' => 'aktif',
            'kelas' => '3',
            'faskes_rujukan' => 'RSUD Kota Bekasi'
        ]);

        BpjsPeserta::create([
            'nik' => '3173021501850002',
            'no_kartu' => '0000987654321',
            'nama' => 'Siti Nurhaliza',
            'tgl_lahir' => '1985-01-15',
            'status_kepesertaan' => 'aktif',
            'kelas' => '2',
            'faskes_rujukan' => 'RSUD Kota Bekasi'
        ]);

        BpjsPeserta::create([
            'nik' => '3173022202880003',
            'no_kartu' => '0000111222333',
            'nama' => 'Ahmad Ridho',
            'tgl_lahir' => '1988-02-22',
            'status_kepesertaan' => 'tidak_aktif',
            'kelas' => '1',
            'faskes_rujukan' => 'Puskesmas Mitra'
        ]);

        BpjsPeserta::create([
            'nik' => '3173023103900004',
            'no_kartu' => '0000444555666',
            'nama' => 'Rina Wijaya',
            'tgl_lahir' => '1990-03-31',
            'status_kepesertaan' => 'aktif',
            'kelas' => '3',
            'faskes_rujukan' => 'RSUD Kota Bekasi'
        ]);

        BpjsPeserta::create([
            'nik' => '3173024404920005',
            'no_kartu' => '0000777888999',
            'nama' => 'Hendra Kusuma',
            'tgl_lahir' => '1992-04-24',
            'status_kepesertaan' => 'aktif',
            'kelas' => '2',
            'faskes_rujukan' => 'Puskesmas Mitra'
        ]);
    }
}
