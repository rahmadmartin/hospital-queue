<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'department_id',
        'specialization',
        'license_number',
        'bio',
        'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }
}
