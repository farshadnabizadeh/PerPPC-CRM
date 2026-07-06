<?php

namespace Database\Seeders;

use App\Models\MetaPerMonth;
use Illuminate\Database\Seeder;

class MetaPerMonthSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['date' => '2024-01-01', 'title' => 'Dentfix',     'Harcama' => 38900.50,  'lead_sayisi_zoho' => 280, 'lead_sayisi_facebook' => 310, 'lead_maliyeti' => 138.93],
            ['date' => '2024-02-01', 'title' => 'Dentfix',     'Harcama' => 42100.75,  'lead_sayisi_zoho' => 305, 'lead_sayisi_facebook' => 340, 'lead_maliyeti' => 138.03],
            ['date' => '2024-03-01', 'title' => 'Dentfix',     'Harcama' => 40200.00,  'lead_sayisi_zoho' => 290, 'lead_sayisi_facebook' => 325, 'lead_maliyeti' => 138.62],
            ['date' => '2024-01-01', 'title' => 'Serkan Aygin', 'Harcama' => 27500.25,  'lead_sayisi_zoho' => 165, 'lead_sayisi_facebook' => 190, 'lead_maliyeti' => 166.67],
            ['date' => '2024-02-01', 'title' => 'Serkan Aygin', 'Harcama' => 30200.00,  'lead_sayisi_zoho' => 185, 'lead_sayisi_facebook' => 210, 'lead_maliyeti' => 163.24],
            ['date' => '2024-03-01', 'title' => 'Serkan Aygin', 'Harcama' => 28800.50,  'lead_sayisi_zoho' => 172, 'lead_sayisi_facebook' => 198, 'lead_maliyeti' => 167.44],
            ['date' => '2024-01-01', 'title' => 'Mehmet Akif',  'Harcama' => 19800.00,  'lead_sayisi_zoho' => 120, 'lead_sayisi_facebook' => 140, 'lead_maliyeti' => 165.00],
            ['date' => '2024-02-01', 'title' => 'Mehmet Akif',  'Harcama' => 22100.75,  'lead_sayisi_zoho' => 138, 'lead_sayisi_facebook' => 160, 'lead_maliyeti' => 160.15],
            ['date' => '2024-03-01', 'title' => 'Mehmet Akif',  'Harcama' => 20900.50,  'lead_sayisi_zoho' => 128, 'lead_sayisi_facebook' => 150, 'lead_maliyeti' => 163.28],
            ['date' => '2024-01-01', 'title' => 'Zeliha Gul',   'Harcama' => 15200.00,  'lead_sayisi_zoho' => 95,  'lead_sayisi_facebook' => 110, 'lead_maliyeti' => 160.00],
            ['date' => '2024-02-01', 'title' => 'Zeliha Gul',   'Harcama' => 17500.25,  'lead_sayisi_zoho' => 108, 'lead_sayisi_facebook' => 125, 'lead_maliyeti' => 162.04],
            ['date' => '2024-03-01', 'title' => 'Zeliha Gul',   'Harcama' => 16300.50,  'lead_sayisi_zoho' => 100, 'lead_sayisi_facebook' => 118, 'lead_maliyeti' => 163.00],
        ];

        foreach ($data as $row) {
            MetaPerMonth::create($row);
        }
    }
}
