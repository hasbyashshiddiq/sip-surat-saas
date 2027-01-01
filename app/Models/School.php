<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'name',
        'level',
        'npsn',
        'instansi',
        'alamat',
        'kop_image_path',
        'signature_path',
        'stamp_path',
        'plan_name',
        'cycle',
        'expires_at',
        'tte_pin',
        'base_signed_archive',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class)->latest();
    }

    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class)->latest();
    }

    public function incomingLetters(): HasMany
    {
        return $this->hasMany(IncomingLetter::class)->latest();
    }

    public function getKopUrlAttribute(): ?string
    {
        return $this->kop_image_path ? asset('storage/' . $this->kop_image_path) : null;
    }

    public function getSignatureUrlAttribute(): ?string
    {
        return $this->signature_path ? asset('storage/' . $this->signature_path) : null;
    }

    public function getStampUrlAttribute(): ?string
    {
        return $this->stamp_path ? asset('storage/' . $this->stamp_path) : null;
    }

    public function shortCode(): string
    {
        $clean = preg_replace('/[^A-Z0-9\s]/', '', strtoupper($this->name));
        $parts = array_slice(preg_split('/\s+/', trim($clean)), 0, 2);
        return implode('-', $parts) ?: 'SKL';
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function quotaLimit(): ?int
    {
        if ($this->plan_name !== 'Paket Rintisan') {
            return null; // Unlimited untuk Paket Pro & Unggulan
        }

        return match ($this->cycle) {
            'Harian' => 25,
            'Tahunan' => 3600,
            default => 300,
        };
    }

    public function usedQuotaInPeriod(): int
    {
        $query = $this->letters();
        if ($this->cycle === 'Harian') {
            $query->whereDate('created_at', today());
        } elseif ($this->cycle === 'Tahunan') {
            $query->whereYear('created_at', now()->year);
        } else {
            $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        }
        return $query->count();
    }
}