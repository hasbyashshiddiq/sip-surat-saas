<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('qris_image_path')->nullable();
            $table->string('qris_merchant_name')->nullable();
            $table->string('qris_nmid')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('ewallet_name')->nullable();
            $table->string('ewallet_number')->nullable();
            $table->string('ewallet_account_name')->nullable();
            $table->text('other_method_info')->nullable();
            $table->string('verification_email')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->json('plan_prices')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('payer_name');
            $table->string('payer_email');
            $table->string('plan_name');
            $table->string('cycle');
            $table->unsignedBigInteger('amount');
            $table->string('payment_method');
            $table->string('payment_reference')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('status')->default('Menunggu Verifikasi');
            $table->string('verification_token', 80)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_settings');
    }
};