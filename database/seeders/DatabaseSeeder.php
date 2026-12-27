<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make(Str::random(40)),
            ],
        );

        foreach ([
            [
                'code' => 'yayasan',
                'domain' => 'darulmaarif.biz.id',
                'name' => 'Yayasan Darul Maarif',
                'short_name' => 'Yayasan',
                'scope' => 'foundation',
                'theme_color' => '#166534',
                'sort_order' => 10,
            ],
            [
                'code' => 'paud',
                'domain' => 'paud.darulmaarif.biz.id',
                'name' => 'PAUD & TK Darul Maarif',
                'short_name' => 'PAUD',
                'scope' => 'unit',
                'theme_color' => '#2563eb',
                'smart_unit_code' => 'paud-tk',
                'sort_order' => 20,
            ],
            [
                'code' => 'mdtu',
                'domain' => 'mdtu.darulmaarif.biz.id',
                'name' => 'MDTU Darul Maarif',
                'short_name' => 'MDTU',
                'scope' => 'unit',
                'theme_color' => '#7c3aed',
                'smart_unit_code' => 'tpq-mdtu',
                'sort_order' => 30,
            ],
            [
                'code' => 'mts',
                'domain' => 'mts.darulmaarif.biz.id',
                'name' => 'MTs Darul Maarif',
                'short_name' => 'MTs',
                'scope' => 'unit',
                'theme_color' => '#b45309',
                'smart_unit_code' => 'mts',
                'sort_order' => 40,
            ],
        ] as $unit) {
            Unit::query()->updateOrCreate(
                ['code' => $unit['code']],
                [
                    ...$unit,
                    'is_active' => true,
                ],
            );
        }
    }
}
