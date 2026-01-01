<?php

namespace Database\Seeders;

use App\Models\RfidInformation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RfidInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RfidInformation::create([
            'rfid_tag' => 123456789,
            'tag_info' => 'User A RFID Tag',
            'amount' => 10.50,
        ]);

        RfidInformation::create([
            'rfid_tag' => 987654321,
            'tag_info' => 'User B RFID Tag',
            'amount' => 25.00,
        ]);

        RfidInformation::create([
            'rfid_tag' => 555666777,
            'tag_info' => 'Guest RFID Tag',
            'amount' => 0.00,
        ]);
    }
}
