<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'name' => 'Super Admin',
                'guard_name' => 'web',
                'school_id' => null,
                'custom_role' => 0,
                'editable' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
