<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $students = Student::with('fee')->latest()->get();

        return view('admin.fees.index', compact('students'));
    }

    public function edit(Student $student)
    {
        $fee = $student->fee;

        return view('admin.fees.edit', compact('student', 'fee'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $payload = $validated;
        if ($validated['status'] === 'paid') {
            $payload['paid_at'] = now();
        } else {
            $payload['paid_at'] = null;
        }

        Fee::updateOrCreate(
            ['student_id' => $student->id],
            $payload
        );

        return redirect()->route('admin.fees.index')->with('success', 'Fee details updated successfully.');
    }
}
