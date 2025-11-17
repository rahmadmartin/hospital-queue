<?php

namespace App\Services;

use App\Models\BpjsPeserta;
use App\Models\BpjsLog;

class BpjsVerificationService
{
    public function verifyPeserta($nik)
    {
        // Query ke table bpjs_peserta
        $peserta = BpjsPeserta::verifyByNik($nik);

        // Log request
        BpjsLog::create([
            'nik' => $nik,
            'request_type' => 'peserta_verification',
            'response_status' => $peserta ? 'success' : 'not_found',
            'response_data' => $peserta ? $peserta->toArray() : null
        ]);

        if (!$peserta) {
            return [
                'status' => 'not_found',
                'message' => 'NIK tidak terdaftar di BPJS',
                'data' => null
            ];
        }

        return [
            'status' => 'success',
            'message' => 'Data peserta ditemukan',
            'data' => [
                'nama' => $peserta->nama,
                'nik' => $peserta->nik,
                'no_kartu' => $peserta->no_kartu,
                'status_kepesertaan' => $peserta->status_kepesertaan,
                'kelas' => $peserta->kelas,
                'faskes_rujukan' => $peserta->faskes_rujukan,
                'tgl_lahir' => $peserta->tgl_lahir  // Ubah dari format() menjadi langsung
            ]
        ];
    }
}
