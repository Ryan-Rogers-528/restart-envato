<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin\DriverRule;

class DriverRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DriverRule::firstOrCreate(
            ['title' => 'Sample Driver Rule'],
            [
                'description' => 'This is a sample driver rule created for testing.',
                'active' => true,
                'created_by' => 1,
            ]
        );
    }
}
