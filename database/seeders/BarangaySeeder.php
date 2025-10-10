<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BarangaySeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders\data\barangay.json');

        if (! File::exists($path)) {
            $this->command->error("❌ Barangays JSON file not found: {$path}");

            return;
        }

        $data = json_decode(File::get($path), true);

        if ($data === null) {
            $this->command->error('❌ Invalid JSON format in barangays.json');

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('barangays')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $chunkSize = 1000;
        $chunks = array_chunk($data, $chunkSize);

        DB::beginTransaction();
        try {
            foreach ($chunks as $index => $chunk) {
                // Insert a batch of rows
                DB::table('barangays')->insert($chunk);

                // Optional: give some console feedback
                $this->command->getOutput()->writeln(
                    '   → Inserted chunk '.($index + 1).' of '.count($chunks)
                );
            }

            DB::commit();
            $this->command->info('  Barangays seeded successfully: '.count($data).' records.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('  ❌ Failed to seed barangays: '.$e->getMessage());
        }
    }
}
