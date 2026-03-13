<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DummyCustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID'); // Menggunakan locale Indonesia

        for ($i = 1; $i <= 50; $i++) {
            DB::table('customers')->insert([
                'first_name'        => $faker->firstName,
                'last_name'         => $faker->lastName,
                'email'             => $faker->unique()->safeEmail,
                'password'          => Hash::make('password123'),
                'gender'            => $faker->randomElement(['Male', 'Female']),
                'date_of_birth'     => $faker->date('Y-m-d', '2005-01-01'),
                'phone'             => $faker->phoneNumber,
                'status'            => 1,
                'is_verified'       => 1,
                'customer_group_id' => 1,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
