<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PaymentSetting extends Model
{
    protected $fillable = [
        'qris_image_path',
        'qris_merchant_name',
        'qris_nmid',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'ewallet_name',
        'ewallet_number',
        'ewallet_account_name',
        'other_method_info',
        'verification_email',
        'payment_instructions',
        'plan_prices',
    ];

    protected $casts = [
        'plan_prices' => 'array',
    ];

    public static function defaultPrices(): array
    {
        return [
            'Paket Rintisan' => [
                'Harian' => 15000,
                'Bulanan' => 199000,
                'Tahunan' => 1910400, // 199.000 x 12 hemat 20%
            ],
            'Paket Sekolah Pro' => [
                'Harian' => 29000,
                'Bulanan' => 399000,
                'Tahunan' => 3830400, // 399.000 x 12 hemat 20%
            ],
            'Paket Sekolah Unggulan' => [
                'Harian' => 49000,
                'Bulanan' => 699000,
                'Tahunan' => 6710400, // 699.000 x 12 hemat 20%
            ],
        ];
    }

    public static function current(): self
    {
        $setting = static::first();

        if (!$setting) {
            $setting = static::create([
                'qris_merchant_name' => 'SIP Surat Indonesia',
                'verification_email' => 'superadmin@sipsurat.sch.id',
                'payment_instructions' => 'Silakan lakukan pembayaran sesuai nominal invoice, unggah bukti pembayaran (screenshot QRIS / struk transfer), lalu klik tautan verifikasi yang dikirimkan ke email Anda.',
                'plan_prices' => static::defaultPrices(),
            ]);
        }

        return $setting;
    }

    public function getQrisUrlAttribute(): ?string
    {
        return $this->qris_image_path ? Storage::url($this->qris_image_path) : null;
    }

    public function resolvedPrices(): array
    {
        $defaults = static::defaultPrices();
        $stored = is_array($this->plan_prices) ? $this->plan_prices : [];

        foreach ($defaults as $plan => $cycles) {
            foreach ($cycles as $cycle => $defaultAmount) {
                $defaults[$plan][$cycle] = isset($stored[$plan][$cycle])
                    ? (int) $stored[$plan][$cycle]
                    : $defaultAmount;
            }
        }

        return $defaults;
    }

    public function priceFor(string $planName, string $cycle): int
    {
        $prices = $this->resolvedPrices();

        return (int) ($prices[$planName][$cycle] ?? 0);
    }
}