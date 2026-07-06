<?php

namespace Database\Seeders;

use App\Models\googlePerMonth;
use Illuminate\Database\Seeder;

class GooglePerMonthSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2024-01-01', 'title' => 'Dentfix',    'harcama_turk_lirasi' => 45200.50,  'lead_sayisi' => 320, 'lead_maliyeti' => 141.25],
            ['date' => '2024-02-01', 'title' => 'Dentfix',    'harcama_turk_lirasi' => 52300.75,  'lead_sayisi' => 385, 'lead_maliyeti' => 135.85],
            ['date' => '2024-03-01', 'title' => 'Dentfix',    'harcama_turk_lirasi' => 48100.00,  'lead_sayisi' => 342, 'lead_maliyeti' => 140.64],
            ['date' => '2024-01-01', 'title' => 'Serkan Aygin','harcama_turk_lirasi' => 38500.25,  'lead_sayisi' => 210, 'lead_maliyeti' => 183.33],
            ['date' => '2024-02-01', 'title' => 'Serkan Aygin','harcama_turk_lirasi' => 41200.00,  'lead_sayisi' => 245, 'lead_maliyeti' => 168.16],
            ['date' => '2024-03-01', 'title' => 'Serkan Aygin','harcama_turk_lirasi' => 39800.50,  'lead_sayisi' => 228, 'lead_maliyeti' => 174.56],
            ['date' => '2024-01-01', 'title' => 'Mehmet Akif', 'harcama_turk_lirasi' => 29700.00,  'lead_sayisi' => 175, 'lead_maliyeti' => 169.71],
            ['date' => '2024-02-01', 'title' => 'Mehmet Akif', 'harcama_turk_lirasi' => 32100.75,  'lead_sayisi' => 198, 'lead_maliyeti' => 162.12],
            ['date' => '2024-03-01', 'title' => 'Mehmet Akif', 'harcama_turk_lirasi' => 30500.50,  'lead_sayisi' => 186, 'lead_maliyeti' => 164.00],
            ['date' => '2024-01-01', 'title' => 'Ali Ofluoglu','harcama_turk_lirasi' => 22400.00,  'lead_sayisi' => 130, 'lead_maliyeti' => 172.31],
            ['date' => '2024-02-01', 'title' => 'Ali Ofluoglu','harcama_turk_lirasi' => 25600.25,  'lead_sayisi' => 155, 'lead_maliyeti' => 165.16],
            ['date' => '2024-03-01', 'title' => 'Ali Ofluoglu','harcama_turk_lirasi' => 24100.50,  'lead_sayisi' => 142, 'lead_maliyeti' => 169.72],
        ];

        foreach ($data as $row) {
            googlePerMonth::create($row);
        }
    }
}
