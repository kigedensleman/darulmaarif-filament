<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'code' => 'yayasan',
                'domain' => 'darulmaarif.biz.id',
                'name' => "Yayasan Pendidikan Islam Darul Ma'arif Sleman",
                'short_name' => 'Yayasan',
                'scope' => 'foundation',
                'theme_color' => '#0f766e',
                'address' => 'Blok Ardisela RT. 03 RW. 02, Desa Sleman Lor, Kec. Sliyeg, Kab. Indramayu',
                'smart_unit_code' => 'yayasan',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'paud',
                'domain' => 'paud.darulmaarif.biz.id',
                'name' => "PAUD & TK Darul Ma'arif Sleman",
                'short_name' => 'PAUD & TK',
                'scope' => 'unit',
                'theme_color' => '#0284c7',
                'smart_unit_code' => 'paud-tk',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'mdtu',
                'domain' => 'mdtu.darulmaarif.biz.id',
                'name' => "TPQ & MDTU Darul Ma'arif Sleman",
                'short_name' => 'TPQ & MDTU',
                'scope' => 'unit',
                'theme_color' => '#15803d',
                'smart_unit_code' => 'tpq-mdtu',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'mts',
                'domain' => 'mts.darulmaarif.biz.id',
                'name' => "MTs Darul Ma'arif Sleman",
                'short_name' => 'MTs',
                'scope' => 'unit',
                'theme_color' => '#1d4ed8',
                'smart_unit_code' => 'mts',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(['code' => $unit['code']], $unit);
        }
    }
}