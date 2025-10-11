<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {

        $sqlPath = database_path('seeders\data\schools_clean.sql');

        if (! File::exists($sqlPath)) {
            $this->command->error("  ❌ SQL file not found: {$sqlPath}");

            return;
        }

        $this->command->info('  🚀 Importing schools from SQL dump...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('schools')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $sql = File::get($sqlPath);

        DB::unprepared($sql);

        $this->command->info('  Schools table seeded successfully from SQL dump.');
    }
}
