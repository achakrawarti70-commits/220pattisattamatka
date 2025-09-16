<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Market;

class MarketSeeder extends Seeder
{
    public function run(): void
    {
        Market::create(['name' => 'MORNING SYNDICATE', 'result_time' => '10:00:00', 'sort_order' => 1]);
        Market::create(['name' => 'KALYAN', 'result_time' => '16:15:00', 'sort_order' => 2]);
        Market::create(['name' => 'MILAN NIGHT', 'result_time' => '21:00:00', 'sort_order' => 3]);
        Market::create(['name' => 'RAJDHANI DAY', 'result_time' => '14:30:00', 'sort_order' => 4]);
    }
}