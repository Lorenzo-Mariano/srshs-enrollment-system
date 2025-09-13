<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get strand counts
        $strandCounts = Student::select('strands.Strand_Name', DB::raw('count(*) as total'))
            ->join('strands', 'students.StrandID', '=', 'strands.StrandID')
            ->groupBy('strands.Strand_Name')
            ->pluck('total', 'Strand_Name')
            ->toArray();

        // Initialize counts with 0 if no students
        $stemCount = $strandCounts['STEM'] ?? 0;
        $abmCount = $strandCounts['ABM'] ?? 0;
        $humssCount = $strandCounts['HUMSS'] ?? 0;
        $pendingCount = StudentRegistration::where('current_status', 'Pending')->count();
        $approvedCount = StudentRegistration::where('current_status', 'Approved')->count();
        $rejectedCount = StudentRegistration::where('current_status', 'Rejected')->count();

        // Totals
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalSection = Section::count();   // ✅ singular fixed
        $totalSubjects = Subject::count();
        $totalRequest = StudentRegistration::count();
        $totalStrands = Strand::count();
        $totalBoys = Student::where('Gender', 'Male')->count();
        $totalGirls = Student::where('Gender', 'Female')->count();

        // Pass to view
        return view('dashboard', compact(
            'stemCount',
            'abmCount',
            'humssCount',
            'totalStudents',
            'totalTeachers',
            'totalSection',
            'totalSubjects',
            'totalRequest',
            'totalStrands',
            'totalBoys',
            'totalGirls',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }
}
