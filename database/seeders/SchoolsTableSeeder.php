<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Faker\Factory as Faker;

class SchoolsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 5; $i++) {
            DB::table('schools')->insert([
                'name'          => "Sekolah " . $faker->company(),
                'address'       => $faker->address(),
                'support_phone' => $faker->phoneNumber(),
                'support_email' => $faker->unique()->companyEmail(),
                'tagline'       => $faker->catchPhrase(),
                'logo'          => "logos/school_$i.png", // contoh path logo
                'admin_id'      => null, // bisa diisi ID user admin jika sudah ada
                'status'        => 1,
                'domain'        => "school$i.example.com",
                // 'database_name' => "school_db_$i",
                'database_name' => "school",
                // 'code'          => strtoupper(Str::random(5)),
                'code'          => "123",
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
                'deleted_at'    => null,
            ]);
        }
    }
}
