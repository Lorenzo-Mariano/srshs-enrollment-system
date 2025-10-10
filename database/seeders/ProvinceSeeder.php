<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders\data\province.json');

        if (! File::exists($path)) {
            $this->command->error("❌ Provinces JSON file not found at: {$path}");

            return;
        }

        $json = File::get($path);
        $data = json_decode($json, true);

        if ($data === null) {
            $this->command->error('❌ Failed to decode provinces.json — invalid JSON format.');

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('provinces')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                // Use updateOrInsert for idempotent seeding
                DB::table('provinces')->updateOrInsert(
                    ['province_code' => $row['province_code']],
                    [
                        'province_name' => $row['province_name'] ?? null,
                        'psgc_code' => $row['psgc_code'] ?? null,
                        'region_code' => $row['region_code'] ?? null,
                    ]
                );
            }
            DB::commit();
            $this->command->info('  Seeded '.count($data).' provinces successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('❌ Failed to seed provinces: '.$e->getMessage());
        }
    }
}
