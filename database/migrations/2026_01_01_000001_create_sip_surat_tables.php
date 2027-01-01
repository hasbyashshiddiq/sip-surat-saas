<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('level', 10)->default('SMK'); // SMA / SMK
            $table->string('npsn', 30)->nullable();
            $table->string('instansi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kop_image_path')->nullable();
            $table->string('plan_name')->default('Paket Sekolah Pro');
            $table->string('cycle')->default('Bulanan'); // Harian / Bulanan / Tahunan
            $table->string('tte_pin', 10)->default('123456');
            $table->unsignedInteger('base_signed_archive')->default(142);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id')->constrained('schools')->cascadeOnDelete();
            $table->string('role')->default('Staf Tata Usaha')->after('email');
            $table->string('position')->nullable()->after('role');
        });

        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor');
            $table->string('jenis');
            $table->string('perihal');
            $table->string('tujuan');
            $table->string('status')->default('Draf'); // Draf | Menunggu TTE | Disahkan
            $table->text('isi');
            $table->text('catatan')->nullable();
            $table->string('tte_hash')->nullable();
            $table->string('signed_by')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('asal');
            $table->string('perihal');
            $table->string('tanggal_terima');
            $table->string('disposisi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
        Schema::dropIfExists('letters');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_id');
            $table->dropColumn(['role', 'position']);
        });
        Schema::dropIfExists('schools');
    }
};