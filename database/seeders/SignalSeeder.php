<?php

namespace Database\Seeders;

use App\Models\Signal;
use Illuminate\Database\Seeder;

class SignalSeeder extends Seeder
{
    public function run(): void
    {
        $signals = [
            [
                'title' => 'TSLA tactical accumulation window',
                'asset' => 'TSLA',
                'direction' => 'buy',
                'strength' => 'strong',
                'description' => 'Momentum and liquidity remain constructive around current levels.',
                'status' => 'active',
            ],
            [
                'title' => 'Margin compression watch into next print',
                'asset' => 'TSLA',
                'direction' => 'hold',
                'strength' => 'moderate',
                'description' => 'Maintain exposure while monitoring price-led pressure on automotive gross margin.',
                'status' => 'active',
            ],
        ];

        foreach ($signals as $signal) {
            Signal::updateOrCreate(['title' => $signal['title']], $signal);
        }
    }
}
