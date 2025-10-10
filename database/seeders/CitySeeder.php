<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders\data\city.json');

        if (! File::exists($path)) {
            $this->command->error("❌ Cities JSON file not found: {$path}");

            return;
        }

        $data = json_decode(File::get($path), true);

        if ($data === null) {
            $this->command->error('❌ Invalid JSON format in cities.json');

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('cities')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                DB::table('cities')->updateOrInsert(
                    ['city_code' => $row['city_code']],
                    [
                        'city_name' => $row['city_name'] ?? null,
                        'province_code' => $row['province_code'] ?? null,
                        'psgc_code' => $row['psgc_code'] ?? null,
                        'region_desc' => $row['region_desc'] ?? null,
                    ]
                );
            }

            DB::commit();
            $this->command->info('  Cities seeded successfully: '.count($data).' records.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('  ❌ Failed to seed cities: '.$e->getMessage());
        }
    }
}
