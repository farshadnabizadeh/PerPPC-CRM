<?php

namespace Database\Seeders;

use App\Models\MetaPerDay;
use Illuminate\Database\Seeder;

class MetaPerDaySeeder extends Seeder
{
    public function run()
    {
        $accounts = ['Dentfix', 'Serkan Aygin', 'Mehmet Akif', 'Zeliha Gul'];
        $days = ['2024-01-01', '2024-01-02', '2024-01-03', '2024-01-04', '2024-01-05',
                 '2024-02-01', '2024-02-02', '2024-02-03', '2024-02-04', '2024-02-05'];

        foreach ($days as $date) {
            foreach ($accounts as $account) {
                $spend         = rand(60000, 180000) / 100;
                $leadsZoho     = rand(3, 15);
                $leadsFacebook = $leadsZoho + rand(-2, 5);
                $diff          = $leadsFacebook - $leadsZoho;
                $costPerLead   = $leadsZoho > 0 ? round($spend / $leadsZoho, 2) : 0;

                MetaPerDay::create([
                    'date'               => $date,
                    'hesap'              => $account,
                    'maliyet'            => $spend,
                    'lead_sayisi_zoho'   => $leadsZoho,
                    'lead_sayisi'        => $leadsFacebook,
                    'Zoho_Meta_Farki'    => $diff,
                    'lead_maliyeti'      => $costPerLead,
                ]);
            }
        }
    }
}
