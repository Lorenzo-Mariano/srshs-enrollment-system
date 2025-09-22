<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
            ->join('student_registration', 'students.RegistrationID', '=', 'student_registration.RegistrationID')
            ->whereBetween('student_registration.application_date', [$syStart, $syEnd])
            ->groupBy('strands.Strand_Name')
            ->pluck('total', 'Strand_Name');

        $stemCount = $strandCounts['STEM'] ?? 0;
        $abmCount = $strandCounts['ABM'] ?? 0;
        $humssCount = $strandCounts['HUMSS'] ?? 0;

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
        $totalStudents = Student::join('student_registration', 'students.RegistrationID', '=', 'student_registration.RegistrationID')
            ->whereBetween('student_registration.application_date', [$syStart, $syEnd])
            ->count();
        $totalTeachers = Teacher::count();
        $totalSection = Section::count();
        $totalSubjects = Subject::count();
        $totalRequest = StudentRegistration::whereBetween('application_date', [$syStart, $syEnd])
            ->count();
        $totalStrands = Strand::count();

        $totalBoys = Student::where('students.Gender', 'Male')
            ->join('student_registration', 'students.RegistrationID', '=', 'student_registration.RegistrationID')
            ->whereBetween('student_registration.application_date', [$syStart, $syEnd])
            ->count();
        $totalGirls = $totalStudents - $totalBoys;

        /** ---------------------------
         *  Enrollment Trend (Yearly/Monthly)
         * -------------------------- */
        $trendData = Student::join('student_registration', 'students.RegistrationID', '=', 'student_registration.RegistrationID')
            ->select(
                DB::raw('YEAR(student_registration.application_date) as year'),
                DB::raw('MONTH(student_registration.application_date) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('student_registration.application_date', [$syStart, $syEnd])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $enrollmentTrend = [];
        foreach ($trendData as $row) {
            $enrollmentTrend[$row->year][$row->month] = $row->total;
        }

        /** ---------------------------
         *  Return View
         * -------------------------- */
        return view('dashboard', compact(
            'stemCount',
            'abmCount',
            'humssCount',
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
            'enrollmentTrend'
        ));
    }
}
