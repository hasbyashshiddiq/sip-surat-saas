<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Letter extends Model
{
    protected $fillable = [
        'school_id',
        'user_id',
        'nomor',
        'jenis',
        'template_type',
        'perihal',
        'tujuan',
        'status',
        'isi',
        'catatan',
        'tte_hash',
        'signed_by',
        'signed_at',
    ];

    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(LetterStudent::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(LetterAudit::class)->latest();
    }
}