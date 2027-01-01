<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    protected $fillable = [
        'invoice_number',
        'school_id',
        'user_id',
        'payer_name',
        'payer_email',
        'plan_name',
        'cycle',
        'amount',
        'payment_method',
        'payment_reference',
        'proof_path',
        'status',
        'verification_token',
        'email_verified_at',
        'verified_by',
        'verified_at',
        'admin_note',
    ];

    protected $casts = [
        'amount' => 'integer',
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path ? Storage::url($this->proof_path) : null;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function isEmailVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }
}