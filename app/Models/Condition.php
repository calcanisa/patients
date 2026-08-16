<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Condition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'body_system_id',
        'name',
        'description',
        'onset_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'onset_date' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function bodySystem(): BelongsTo
    {
        return $this->belongsTo(BodySystem::class);
    }
}
