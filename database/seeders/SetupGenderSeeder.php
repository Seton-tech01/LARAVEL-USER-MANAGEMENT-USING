<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setup\SetupGender;

class SetupGenderSeeder extends Seeder
{
    //Run the database seeds.
    public function run(): void
    {
        $genders = ['MALE', 'FEMALE'];
        foreach ($genders as $gender) {
            SetupGender::firstOrCreate(['gender_name' => $gender]);
        }
    }
}
