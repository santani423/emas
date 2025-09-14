<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // contoh insert 1 user admin default
        DB::table('users')->insert([
            'first_name'        => 'Admin',
            'last_name'         => 'User',
            'mobile'            => '081234567890',
            'email'             => 'admin@example.com',
            'password'          => Hash::make('password123'),
            'gender'            => 'male',
            'image'             => null,
            'dob'               => '1990-01-01',
            'current_address'   => 'Jl. Contoh No. 123',
            'permanent_address' => 'Jl. Contoh No. 123',
            'occupation'        => 'Administrator',
            'status'            => 1,
            'reset_request'     => 0,
            'fcm_id'            => null,
            'school_id'         => null,
            'language'          => 'en',
            'remember_token'    => Str::random(10),
            'email_verified_at' => Carbon::now(),
            'created_at'        => Carbon::now(),
            'updated_at'        => Carbon::now(),
            'deleted_at'        => null,
        ]);

        // buat 10 sample data user lain
        $faker = Faker::create();

        for ($i = 1; $i <= 10; $i++) {
            DB::table('users')->insert([
                'first_name'        => $faker->firstName(),
                'last_name'         => $faker->lastName(),
                'mobile'            => $faker->phoneNumber(),
                'email'             => $faker->unique()->safeEmail(),
                'password'          => Hash::make('password'), // default password
                'gender'            => $faker->randomElement(['male', 'female']),
                'image'             => null,
                'dob'               => $faker->date(),
                'current_address'   => $faker->address(),
                'permanent_address' => $faker->address(),
                'occupation'        => $faker->jobTitle(),
                'status'            => 1,
                'reset_request'     => 0,
                'fcm_id'            => null,
                'school_id'         => null,
                'language'          => 'en',
                'remember_token'    => Str::random(10),
                'email_verified_at' => Carbon::now(),
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
                'deleted_at'        => null,
            ]);
        }
    }
}
