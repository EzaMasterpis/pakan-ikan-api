<?php

namespace Database\Seeders;

use App\Models\Device;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        Device::firstOrCreate(['device_code' => 'ESP32-001'], ['device_name' => 'Pemberi Pakan Lele']);
    }
}
