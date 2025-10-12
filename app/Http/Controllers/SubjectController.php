<?php

namespace App\Http\Controllers;

use App\Models\Strand;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $query = Subject::with('strand');

        if (request()->has('search')) {
            $search = request()->get('search');
            $query->where('name', 'LIKE', "%{$search}%");
        }

        $subjects = $query->paginate(5);

        // Remember the current page in the session for returning after edit
        session(['subjects_page' => request('page', 1)]);

        return view('subjects.subjects_list', compact('subjects'));
    }

    public function create()
    {
        $strands = Strand::all();

        return view('subjects.create', compact('strands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'Semester' => 'required|string',
            'Grade_Level' => 'required|string',
            'subject_type' => 'required|string|in:Core,Elective',
            'description' => 'nullable|string|max:255',
            'StrandID' => 'nullable|exists:strands,StrandID',
        ]);

        if ($request->subject_type === 'Core') {
            $data['StrandID'] = null;
        }

        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $strands = Strand::all();

        return view('subjects.edit', compact('subject', 'strands'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'Semester' => 'required|string',
            'Grade_Level' => 'required|string',
            'subject_type' => 'required|string|in:Core,Elective',
            'description' => 'nullable|string|max:255',
            'StrandID' => 'nullable|exists:strands,StrandID',
        ]);

        if ($request->subject_type === 'Core') {
            $data['StrandID'] = null;
        }

        $subject = Subject::findOrFail($id);
        $subject->update($data);

        return redirect()->route('subjects.index', ['page' => session('subjects_page', 1)])
            ->with('success', 'Subject updated successfully!');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully');
    }
}
