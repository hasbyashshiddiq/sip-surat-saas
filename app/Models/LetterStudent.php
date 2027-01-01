<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterStudent extends Model
{
    protected $fillable = ['letter_id', 'nama', 'nisn', 'kelas'];

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }
}