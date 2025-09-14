<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UsersTableSeeder
        $this->call(UsersTableSeeder::class);
        $this->call(SchoolInstallationSeeder::class);
        $this->call(SchoolsTableSeeder::class);
        $this->call(RoleSeeder::class);
        
        $this->call(PermissionSeeder::class);
    }
}
