<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\OfficeSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@csm.gov.ph'], 
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123') 
            ]
        );

        $this->call(OfficeSeeder::class);
    }
}