<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CsmResponse;
use App\Models\Office;
use Faker\Factory as Faker;

class CsmResponseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        
       
        $officeIds = Office::all()->pluck('id')->toArray();

        if (empty($officeIds)) {
            $this->command->error('Please create at least one Department/Office in the admin panel first!');
            return;
        }

        $services = ['Business Permit', 'Barangay Clearance', 'Building Permit', 'Health Certificate', 'Tax Declaration'];

        $this->command->info('Generating 100 dummy CSM responses...');

        for ($i = 1; $i <= 100; $i++) {
            
       
            $cc1 = $faker->numberBetween(1, 4);
            $cc2 = $cc1 == 4 ? null : $faker->numberBetween(1, 5);
            $cc3 = $cc1 == 4 ? null : $faker->numberBetween(1, 4);

           
            $sqd = [];
            for ($s = 0; $s <= 8; $s++) {
                $sqd["sqd{$s}"] = $faker->numberBetween(1, 6); 
            }

          
            $paddedSequence = str_pad($i + 5000, 5, '0', STR_PAD_LEFT);
            $controlNo = now()->format('Y-m') . '-' . $paddedSequence;

       
            $payload = array_merge([
                'control_no'       => $controlNo,
                'transaction_date' => $faker->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
                'office_id'        => $faker->randomElement($officeIds),
                'client_type'      => $faker->randomElement(['Mamamayan', 'Negosyo', 'Gobyerno']),
                'age'              => $faker->numberBetween(18, 75),
                'gender'           => $faker->randomElement(['Lalaki', 'Babae']),
                'transaction_type' => $faker->randomElement($services),
                'cc1'              => $cc1,
                'cc2'              => $cc2,
                'cc3'              => $cc3,
            
                'suggestions'      => $faker->optional(0.3)->sentence(10), 
            ], $sqd);

            CsmResponse::create($payload);
        }

        $this->command->info('100 Responses successfully seeded!');
    }
}