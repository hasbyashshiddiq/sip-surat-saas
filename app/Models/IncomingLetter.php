<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomingLetter extends Model
{
    protected $fillable = [
        'school_id',
        'asal',
        'perihal',
        'tanggal_terima',
        'disposisi',
        'scan_pdf_path',
        'disposition_status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function getScanUrlAttribute(): ?string
    {
        return $this->scan_pdf_path ? asset('storage/' . $this->scan_pdf_path) : null;
    }
}