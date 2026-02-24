<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with('student')->latest()->get();

        return view('admin.results.index', compact('results'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();

        return view('admin.results.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'term' => ['required', 'string', 'max:100'],
            'score' => ['required', 'string', 'max:50'],
            'grade' => ['nullable', 'string', 'max:10'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        Result::create($validated);

        return redirect()->route('admin.results.index')->with('success', 'Result added successfully.');
    }

    public function edit(Result $result)
    {
        $students = Student::orderBy('name')->get();

        return view('admin.results.edit', compact('result', 'students'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'term' => ['required', 'string', 'max:100'],
            'score' => ['required', 'string', 'max:50'],
            'grade' => ['nullable', 'string', 'max:10'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $result->update($validated);

        return redirect()->route('admin.results.index')->with('success', 'Result updated successfully.');
    }

    public function destroy(Result $result)
    {
        $result->delete();

        return back()->with('success', 'Result deleted successfully.');
    }
}
