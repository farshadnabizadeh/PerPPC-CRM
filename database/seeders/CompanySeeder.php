<?php

namespace Database\Seeders;

use App\Models\CompanyModel;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $companies = [
            'Ceyhun Aydogan',
            'Dentfix',
            'Serhan Derin',
            'Ilker Yazici',
            'Gokhan Mersinlioglu',
            'Ali Ofluoglu',
            'Mehmet Akif',
            'Zeliha Gul',
            'Serkan Aygin',
        ];

        foreach ($companies as $name) {
            CompanyModel::create(['company' => $name]);
        }
    }
}
