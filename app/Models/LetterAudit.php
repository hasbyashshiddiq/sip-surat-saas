<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterAudit extends Model
{
    protected $fillable = ['letter_id', 'actor_name', 'actor_role', 'action', 'note', 'ip_address'];

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }
}