<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BpjsPeserta extends Model
{
    protected $table = 'bpjs_pesertas';
    protected $fillable = [
        'nik',
        'no_kartu',
        'nama',
        'tgl_lahir',
        'status_kepesertaan',
        'kelas',
        'faskes_rujukan'
    ];

    public static function verifyByNik($nik)
    {
        return self::where('nik', $nik)->first();
    }
}
