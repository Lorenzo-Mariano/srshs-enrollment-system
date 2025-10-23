<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** ---------------------------
         *  School Year Selection
         * -------------------------- */
        $schoolYears = SchoolYear::orderBy('start')->get();
        $currentSchoolYear = SchoolYear::where('is_current', true)->first();

        // Default to current school year if none selected
        $selectedSchoolYearId = $request->input('school_year_id', $currentSchoolYear?->id);
        $selectedSchoolYear = $schoolYears->firstWhere('id', $selectedSchoolYearId);

        /** ---------------------------
         *  Strand Counts (not tied to school year_id)
         * -------------------------- */
        $strandCounts = StudentRegistration::select('strands.Strand_Name', DB::raw('COUNT(*) as total'))
            ->join('strands', 'student_registration.Strand', '=', 'strands.StrandID')
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy('strands.Strand_Name')
            ->pluck('total', 'Strand_Name')
            ->toArray();

        /** ---------------------------
         *  Cluster Totals (Academic vs TechPro)
         * -------------------------- */
        $totalAcademics = StudentRegistration::where('school_year_id', $selectedSchoolYearId)
            ->whereHas('chosen_strand', function ($query) {
                $query->where('cluster', 'Academic');
            })
            ->count();

        $totalTechpro = StudentRegistration::where('school_year_id', $selectedSchoolYearId)
            ->whereHas('chosen_strand', function ($query) {
                $query->where('cluster', 'TechPro');
            })
            ->count();

        /** ---------------------------
         *  Enrollment Request Status (filtered by school_year_id)
         * -------------------------- */
        $pendingCount = StudentRegistration::where('school_year_id', $selectedSchoolYearId)
            ->where('current_status', 'Pending')
            ->count();

        $approvedCount = StudentRegistration::where('school_year_id', $selectedSchoolYearId)
            ->where('current_status', 'Approved')
            ->count();

        $rejectedCount = StudentRegistration::where('school_year_id', $selectedSchoolYearId)
            ->where('current_status', 'Rejected')
            ->count();

        /** ---------------------------
         *  Totals (filtered by school year)
         * -------------------------- */
        $totalStudents = StudentRegistration::where('current_status', 'Approved')->where('school_year_id', $selectedSchoolYearId)->count();
        $totalTeachers = Teacher::count(); // no school_year_id column
        $totalSection = Section::where('school_year_id', $selectedSchoolYearId)->count();
        $totalSubjects = Subject::count(); // no school_year_id column
        $totalRooms = Room::count(); // no school_year_id column
        $totalStrands = Strand::count();
        $totalUsers = User::count();
        $totalRequest = StudentRegistration::where('school_year_id', $selectedSchoolYearId)->count();
        $totalBoys = StudentRegistration::where('school_year_id', $selectedSchoolYearId)->where('Gender', 'Male')->count();
        $totalGirls = StudentRegistration::where('school_year_id', $selectedSchoolYearId)->where('Gender', 'Female')->count();

        /** ---------------------------
         *  Enrollment Trend (filtered by school_year_id)
         * -------------------------- */
        $trendData = StudentRegistration::select(
            DB::raw('YEAR(application_date) as year'),
            DB::raw('MONTH(application_date) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->where('school_year_id', $selectedSchoolYearId)
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $enrollmentTrend = [];
        foreach ($trendData as $row) {
            $enrollmentTrend[$row->year][$row->month] = $row->total;
        }

        /** ---------------------------
         *  Age Distribution (students not tied to school year)
         * -------------------------- */
        $strands = Strand::all(['StrandID', 'Strand_Name', 'cluster'])->toArray();

        $ageDistributionData = StudentRegistration::selectRaw('
            TIMESTAMPDIFF(YEAR, DOB, CURDATE()) as age,
            student_registration.Gender,
            student_registration.GradeLevel,
            strands.StrandID,
            strands.Strand_Name,
            strands.cluster,
            COUNT(*) as count
        ')
            ->join('strands', 'student_registration.Strand', '=', 'strands.StrandID')
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy(
                'age',
                'student_registration.Gender',
                'student_registration.GradeLevel',
                'strands.StrandID',
                'strands.Strand_Name',
                'strands.cluster'
            )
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
         *  (Only if viewing the current school year)
         * -------------------------- */
        $activeUsersData = [];

        if ($selectedSchoolYear && $selectedSchoolYear->is_current) {
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');

                $allUsers = User::whereDate('last_active_at', $date)->count() +
                    Student::whereDate('last_active_at', $date)->count();

                $adminUsers = User::where('role', 'Admin')
                    ->whereDate('last_active_at', $date)
                    ->count();

                $allStudents = Student::whereDate('last_active_at', $date)->count() +
                    User::where('role', 'Students')
                        ->whereDate('last_active_at', $date)
                        ->count();

                $grade11Students = Student::where('GradeLevel', 'Grade 11')
                    ->whereDate('last_active_at', $date)
                    ->count();

                $grade12Students = Student::where('GradeLevel', 'Grade 12')
                    ->whereDate('last_active_at', $date)
                    ->count();

                $activeUsersData[] = [
                    'date' => $date,
                    'all' => $allUsers,
                    'Admin' => $adminUsers,
                    'Students' => $allStudents,
                    'Grade11' => $grade11Students,
                    'Grade12' => $grade12Students,
                ];
            }
        }

        /** ---------------------------
         *  Strand Distribution Data
         * -------------------------- */
        $strandDistributionData = StudentRegistration::selectRaw('
    strands.StrandID,
    strands.Strand_Name,
    strands.cluster,
    student_registration.Gender,
    student_registration.GradeLevel,
    COUNT(*) as count
')
            ->join('strands', 'student_registration.Strand', '=', 'strands.StrandID')
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy(
                'strands.StrandID',
                'strands.Strand_Name',
                'strands.cluster',
                'student_registration.Gender',
                'student_registration.GradeLevel'
            )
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

        usort($initialStrandDistribution, function ($a, $b) {
            return $b['count'] - $a['count'];
        });

        /** ---------------------------
         *  4Ps Distribution Data (filtered by school year)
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
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy('student_registration.Strand', 'strands.Strand_Name', 'strands.cluster', 'student_registration.GradeLevel')
            ->get();

        /** ---------------------------
         *  Student Addresses Distribution (filtered by school year)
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
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy('province_code', 'city_code', 'provinces.province_name', 'cities.city_name')
            ->orderByDesc('count')
            ->take(15)
            ->get();

        $topProvinces = StudentRegistration::select(
            'student_registration.province_code',
            'provinces.province_name',
            DB::raw('COUNT(*) as count')
        )
            ->join('provinces', 'student_registration.province_code', '=', 'provinces.province_code')
            ->where('student_registration.school_year_id', $selectedSchoolYearId)
            ->groupBy('student_registration.province_code', 'provinces.province_name')
            ->orderByDesc('count')
            ->take(10)
            ->get();

        /** ---------------------------
         *  Return View
         * -------------------------- */
        return view('dashboard', compact(
            'schoolYears',
            'selectedSchoolYearId',
            'selectedSchoolYear',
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
            'totalRooms',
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
