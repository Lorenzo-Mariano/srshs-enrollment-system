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
                $query->where('cluster', 'Academic');
            })->count();

        $totalTechpro = Student::whereBetween('created_at', [$syStart, $syEnd])
            ->whereHas('strand', function ($query) {
                $query->where('cluster', 'TechPro');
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
        $totalRequest = StudentRegistration::whereBetween('created_at', [$syStart, $syEnd])->count();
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
        $strands = Strand::all(['StrandID', 'Strand_Name', 'cluster'])->toArray();

        $ageDistributionData = Student::selectRaw('TIMESTAMPDIFF(YEAR, DOB, CURDATE()) as age, Gender, GradeLevel, strands.StrandID, strands.Strand_Name, strands.cluster, COUNT(*) as count')
            ->join('strands', 'students.StrandID', '=', 'strands.StrandID')
            ->whereBetween('students.created_at', [$syStart, $syEnd])
            ->groupBy('age', 'Gender', 'GradeLevel', 'strands.StrandID', 'strands.Strand_Name', 'strands.cluster')
            ->orderBy('age')
            ->get();

        $ageDistribution = $ageDistributionData
            ->groupBy('age')
            ->map(function ($group) {
                $male = $group->where('Gender', 'Male')->sum('count');
                $female = $group->where('Gender', 'Female')->sum('count');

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

            $allStudents = Student::whereDate('last_active_at', $date)->count() +
                         User::where('role', 'Students')
                             ->whereDate('last_active_at', $date)->count();

            $grade11Students = Student::where('GradeLevel', 'Grade 11')
                ->whereDate('last_active_at', $date)->count();

            $grade12Students = Student::where('GradeLevel', 'Grade 12')
                ->whereDate('last_active_at', $date)->count();

            $activeUsersData[] = [
                'date' => $date,
                'all' => $allUsers,
                'Admin' => $adminUsers,
                'Students' => $allStudents,
                'Grade11' => $grade11Students,
                'Grade12' => $grade12Students,
            ];
        }

        /** ---------------------------
         *  Strand Distribution Data
         * -------------------------- */
        $strandDistributionData = Student::selectRaw('
        strands.StrandID,
        strands.Strand_Name,
        strands.cluster,
        students.Gender,
        students.GradeLevel,
        COUNT(*) as count
    ')
            ->join('strands', 'students.StrandID', '=', 'strands.StrandID')
            ->whereBetween('students.created_at', [$syStart, $syEnd])
            ->groupBy('strands.StrandID', 'strands.Strand_Name', 'strands.cluster', 'students.Gender', 'students.GradeLevel')
            ->get();

        // Create initial strand distribution data (all students)
        $initialStrandDistribution = [];
        foreach ($strands as $strand) {
            $initialStrandDistribution[$strand['StrandID']] = [
                'id' => $strand['StrandID'],
                'name' => $strand['Strand_Name'],
                'cluster' => $strand['cluster'],
                'count' => 0,
            ];
        }

        foreach ($strandDistributionData as $data) {
            if (isset($initialStrandDistribution[$data->StrandID])) {
                $initialStrandDistribution[$data->StrandID]['count'] += $data->count;
            }
        }

        // Sort by count (highest first)
        usort($initialStrandDistribution, function ($a, $b) {
            return $b['count'] - $a['count'];
        });

        /** ---------------------------
         *  4Ps Distribution Data
         * -------------------------- */
        $is4psData = StudentRegistration::selectRaw('
            student_registration.Strand as StrandID,
            strands.Strand_Name,
            strands.cluster,
            student_registration.GradeLevel,
            SUM(CASE WHEN student_registration.is_4ps = 1 THEN 1 ELSE 0 END) as is4ps_count,
            COUNT(*) as total_count
        ')
            ->join('strands', 'student_registration.Strand', '=', 'strands.StrandID')
            ->whereBetween('student_registration.application_date', [$syStart, $syEnd])
            ->groupBy('student_registration.Strand', 'strands.Strand_Name', 'strands.cluster', 'student_registration.GradeLevel')
            ->get();

        /** ---------------------------
         *  Student Addresses Distribution
         * -------------------------- */
        $addressDistribution = StudentRegistration::select(
            'student_registration.province_code',
            'student_registration.city_code',
            'provinces.province_name',
            'cities.city_name',
            DB::raw('COUNT(*) as count')
        )
            ->join('provinces', 'student_registration.province_code', '=', 'provinces.province_code')
            ->join('cities', 'student_registration.city_code', '=', 'cities.city_code')
            ->whereBetween('application_date', [$syStart, $syEnd])
            ->groupBy('province_code', 'city_code', 'provinces.province_name', 'cities.city_name')
            ->orderByDesc('count')
            ->take(15) // Top 15 locations
            ->get();

        $topProvinces = StudentRegistration::select(
            'student_registration.province_code',
            'provinces.province_name',
            DB::raw('COUNT(*) as count')
        )
            ->join('provinces', 'student_registration.province_code', '=', 'provinces.province_code')
            ->whereBetween('application_date', [$syStart, $syEnd])
            ->groupBy('student_registration.province_code', 'provinces.province_name')
            ->orderByDesc('count')
            ->take(10) // Top 10 provinces
            ->get();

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
            'ageDistributionData',
            'activeUsersData',
            'strands',
            'initialStrandDistribution',
            'strandDistributionData',
            'is4psData',
            'addressDistribution',
            'topProvinces'
        ));
    }
}
