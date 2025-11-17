<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BpjsLog extends Model
{
    protected $fillable = [
        'patient_id',
        'nik',
        'request_type',
        'response_status',
        'response_data'
    ];

    protected $casts = [
        'response_data' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
