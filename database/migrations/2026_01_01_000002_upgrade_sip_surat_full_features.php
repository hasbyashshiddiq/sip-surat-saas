<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('signature_path')->nullable()->after('kop_image_path');
            $table->string('stamp_path')->nullable()->after('signature_path');
            $table->timestamp('expires_at')->nullable()->after('cycle');
        });

        Schema::table('letters', function (Blueprint $table) {
            $table->string('template_type')->default('Manual / Umum')->after('jenis');
        });

        Schema::table('incoming_letters', function (Blueprint $table) {
            $table->string('scan_pdf_path')->nullable()->after('disposisi');
            $table->string('disposition_status')->default('Belum Ditindaklanjuti')->after('scan_pdf_path');
        });

        Schema::create('letter_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete();
            $table->string('nama');
            $table->string('nisn', 30)->nullable();
            $table->string('kelas', 80)->nullable();
            $table->timestamps();
        });

        Schema::create('letter_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete();
            $table->string('actor_name');
            $table->string('actor_role');
            $table->string('action');
            $table->text('note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_audits');
        Schema::dropIfExists('letter_students');
        Schema::table('incoming_letters', function (Blueprint $table) {
            $table->dropColumn(['scan_pdf_path', 'disposition_status']);
        });
        Schema::table('letters', function (Blueprint $table) {
            $table->dropColumn('template_type');
        });
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['signature_path', 'stamp_path', 'expires_at']);
        });
    }
};