<?php

namespace Database\Seeders;

use App\Models\GooglePerDay;
use Illuminate\Database\Seeder;

class GooglePerDaySeeder extends Seeder
{
    public function run()
    {
        $accounts = ['Dentfix', 'Serkan Aygin', 'Mehmet Akif', 'Ali Ofluoglu'];
        $days = ['2024-01-01', '2024-01-02', '2024-01-03', '2024-01-04', '2024-01-05',
                 '2024-02-01', '2024-02-02', '2024-02-03', '2024-02-04', '2024-02-05'];

        $id = 1;
        foreach ($days as $date) {
            foreach ($accounts as $account) {
                $spend = rand(80000, 250000) / 100;
                $leads = rand(3, 18);
                $costPerLead = $leads > 0 ? round($spend / $leads, 2) : 0;

                GooglePerDay::create([
                    'date'           => $date,
                    'hesap'          => $account,
                    'maliyet'        => $spend,
                    'lead_sayisi'    => $leads,
                    'lead_maliyeti'  => $costPerLead,
                ]);
            }
        }
    }
}
