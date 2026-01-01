<?php

namespace Database\Seeders;

use App\Models\EspInformation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EspInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EspInformation::create([
            'id' => Str::random(8),
            'esp_name' => 'ESP Device 1',
            'esp_ip_address' => '192.168.1.100',
            'last_activity' => now(),
        ]);

        EspInformation::create([
            'id' => Str::random(8),
            'esp_name' => 'ESP Device 2',
            'esp_ip_address' => '192.168.1.101',
            'last_activity' => now(),
        ]);
    }
}
