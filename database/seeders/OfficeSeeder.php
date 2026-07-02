<?php

namespace database\seeders;

use App\Models\Office;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $offices = ['MICTO', 'MDRRMO', 'Treasury', 'Mayor\'s Office', 'Assessor\'s Office', 'MSWDO'];
        
        foreach ($offices as $office) {
            Office::firstOrCreate(['name' => $office]);
        }
    }
}