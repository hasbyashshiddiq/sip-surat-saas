<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('school_id')->nullable()->change();
        });

        if (!Schema::hasColumn('schools', 'is_active')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('schools', 'is_active')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        if (DB::table('users')->whereNull('school_id')->doesntExist()) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable(false)->change();
            });
        }
    }
};