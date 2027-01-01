<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@sipsurat.sch.id'],
            [
                'school_id' => null,
                'name' => 'Super Admin SIP Surat',
                'role' => 'Super Admin',
                'position' => 'Pengelola Platform SaaS',
                'password' => Hash::make('superadmin123'),
            ]
        );
    }
}