<?php

namespace Database\Seeders;

use Database\Factories\StudentRegistrationFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $factory = new StudentRegistrationFactory;

        $total = 91; // total you want (81 approved + 5 rejected + 5 pending)
        $batchSize = 25; // keep this small for cheap hosts

        $this->command->info("  Seeding {$total} student registrations in batches of {$batchSize}...");

        $insertCount = 0;

        while ($insertCount < $total) {
            $remaining = $total - $insertCount;
            $currentBatchSize = min($batchSize, $remaining);

            $batch = [];

            for ($i = 0; $i < $currentBatchSize; $i++) {
                $record = $factory->definition();

                $rand = rand(1, 100);
                if ($rand <= 85) {
                    $record['current_status'] = 'Approved';
                } elseif ($rand <= 90) {
                    $record['current_status'] = 'Rejected';
                } else {
                    $record['current_status'] = 'Pending';
                }

                $batch[] = $record;
            }

            DB::table('student_registration')->insert($batch);
            $insertCount += count($batch);

            unset($batch);
            gc_collect_cycles();

            $this->command->info("  Inserted {$insertCount}/{$total}");
        }

        $this->command->info('  Student registration seeding completed.');
    }
}
