<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SchoolYearController extends Controller
{
    public function index()
    {
        $years = SchoolYear::all();

        return view('school_year.index', ['years' => $years]);
    }

    public function create()
    {
        return view('school_year.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start' => 'required|integer',
            'end' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($request) {
                    Log::info('Validating years.');

                    $start = (int) $request->input('start');
                    $end = (int) $value;

                    if ($end !== $start + 1) {
                        $fail('The end year must be exactly one year after the start year.');
                    }
                },
            ],
            'is_current' => 'required|boolean',
        ]);

        if ($validated['is_current']) {
            SchoolYear::where('is_current', true)->update(['is_current' => false]);
        }

        SchoolYear::create($validated);

        return redirect()->route('school_year.index')->with('success', 'Academic Year has been added successfully.');
    }

    public function edit($id)
    {
        $year = SchoolYear::where('id', $id)->first();

        return view('school_year.edit', ['year' => $year]);
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'start' => 'required|integer',
            'end' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($request) {
                    Log::info('Validating years.');

                    $start = (int) $request->input('start');
                    $end = (int) $value;

                    if ($end !== $start + 1) {
                        $fail('The end year must be exactly one year after the start year.');
                    }
                },
            ],
            'is_current' => 'required|boolean',
        ]);

        if ($validated['is_current']) {
            SchoolYear::where('is_current', true)->update(['is_current' => false]);
        }

        $year = SchoolYear::findOrFail($id);
        $year->update($validated);

        return redirect()->route('school_year.index')
            ->with('success', 'Academic Year updated successfully.');
    }

    public function destroy($id)
    {
        $success = SchoolYear::destroy($id);
        Log::info('Deleting school year.');
        Log::info($success);

        return redirect()->back()->with('status', $success);
    }
}
