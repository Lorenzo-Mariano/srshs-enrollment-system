<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** ---------------------------
         *  School Year Selection
         * -------------------------- */
        $startYear = $request->input('start_year', now()->year);

        // School year: June 1 → May 31 next year
        $syStart = Carbon::createFromDate($startYear, 6, 1)->startOfDay();
        $syEnd = Carbon::createFromDate($startYear + 1, 5, 31)->endOfDay();

        /** ---------------------------
         *  Strand Counts (filtered by school year)
         * -------------------------- */
        $strandCounts = Student::select('strands.Strand_Name', DB::raw('count(*) as total'))
            ->join('strands', 'students.StrandID', '=', 'strands.StrandID')
            ->whereBetween('students.created_at', [$syStart, $syEnd])
            ->groupBy('strands.Strand_Name')
            ->pluck('total', 'Strand_Name')
            ->toArray();

        // Grouped totals
        $totalAcademics = Student::whereBetween('created_at', [$syStart, $syEnd])
            ->whereHas('strand', function ($query) {
                $query->where('Strand_Name', 'Academic clusters');
            })->count();

        $totalTechpro = Student::whereBetween('created_at', [$syStart, $syEnd])
            ->whereHas('strand', function ($query) {
                $query->where('Strand_Name', 'Techpro clusters');
            })->count();

        /** ---------------------------
         *  Enrollment Request Status
         * -------------------------- */
        $pendingCount = StudentRegistration::where('current_status', 'Pending')
            ->whereBetween('application_date', [$syStart, $syEnd])
            ->count();
        $approvedCount = StudentRegistration::where('current_status', 'Approved')
            ->whereBetween('application_date', [$syStart, $syEnd])
            ->count();
        $rejectedCount = StudentRegistration::where('current_status', 'Rejected')
            ->whereBetween('application_date', [$syStart, $syEnd])
            ->count();

        /** ---------------------------
         *  Totals (filtered by school year)
         * -------------------------- */
        $totalStudents = Student::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalTeachers = Teacher::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalSection = Section::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalSubjects = Subject::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalRooms = Room::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalStrands = Strand::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalUsers = User::whereBetween('created_at', [$syStart, $syEnd])->count();
        $totalRequest = StudentRegistration::whereBetween('application_date', [$syStart, $syEnd])->count();
        $totalBoys = Student::where('Gender', 'Male')
            ->whereBetween('created_at', [$syStart, $syEnd])
            ->count();
        $totalGirls = Student::where('Gender', 'Female')
            ->whereBetween('created_at', [$syStart, $syEnd])
            ->count();

        /** ---------------------------
         *  Enrollment Trend (Yearly/Monthly)
         * -------------------------- */
        $trendData = Student::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )->whereBetween('created_at', [$syStart, $syEnd])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $enrollmentTrend = [];
        foreach ($trendData as $row) {
            $enrollmentTrend[$row->year][$row->month] = $row->total;
        }

        /** ---------------------------
         *  Age Distribution
         * -------------------------- */
        $ageDistribution = Student::selectRaw('TIMESTAMPDIFF(YEAR, DOB, CURDATE()) as age, Gender, COUNT(*) as count')
            ->whereBetween('created_at', [$syStart, $syEnd])
            ->groupBy('age', 'Gender')
            ->orderBy('age')
            ->get()
            ->groupBy('age')
            ->map(function ($group) {
                $male = $group->where('Gender', 'Male')->first()->count ?? 0;
                $female = $group->where('Gender', 'Female')->first()->count ?? 0;

                return [
                    'male' => $male,
                    'female' => $female,
                    'total' => $male + $female,
                ];
            })
            ->toArray();

        /** ---------------------------
         *  Active Users Data (Last 30 Days)
         * -------------------------- */
        $activeUsersData = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');

            $allUsers = User::whereDate('last_active_at', $date)->count() +
                      Student::whereDate('last_active_at', $date)->count();

            $adminUsers = User::where('role', 'Admin')
                ->whereDate('last_active_at', $date)->count();

            $studentUsers = Student::whereDate('last_active_at', $date)->count() +
                          User::where('role', 'Students')
                              ->whereDate('last_active_at', $date)->count();

            $activeUsersData[] = [
                'date' => $date,
                'all' => $allUsers,
                'Admin' => $adminUsers,
                'Students' => $studentUsers,
            ];
        }

        /** ---------------------------
         *  Return View
         * -------------------------- */
        return view('dashboard', compact(
            'totalAcademics',
            'totalTechpro',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalStudents',
            'totalTeachers',
            'totalSection',
            'totalSubjects',
            'totalRequest',
            'totalStrands',
            'totalBoys',
            'totalGirls',
            'startYear',
            'syStart',
            'syEnd',
            'totalRooms',
            'totalStrands',
            'totalUsers',
            'enrollmentTrend',
            'ageDistribution',
            'activeUsersData',
        ));
    }
}
