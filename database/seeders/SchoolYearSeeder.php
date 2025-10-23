<?php

namespace Database\Seeders;

use App\Models\SchoolYear;
use Illuminate\Database\Seeder;

class SchoolYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $month = (int) $now->format('n');
        $year = (int) $now->format('Y');

        $currentStart = ($month >= 7) ? $year : $year - 1;
        $from = $currentStart - 1;
        $to = $currentStart + 3;

        for ($s = $from; $s <= $to; $s++) {
            $e = $s + 1;
            SchoolYear::updateOrCreate(
                ['start' => $s, 'end' => $e],
                ['is_current' => ($s === $currentStart)]
            );
        }
    }
}
