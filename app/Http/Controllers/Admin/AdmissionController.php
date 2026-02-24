<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Student;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::latest()->get();

        return view('admin.admissions.index', compact('admissions'));
    }

    public function approve(Admission $admission)
    {
        if ($admission->status !== 'approved') {
            $student = $admission->student;

            if (!$student) {
                $student = Student::create([
                    'student_id' => Student::generateStudentId(),
                    'admission_id' => $admission->id,
                    'name' => $admission->student_name,
                    'dob' => $admission->dob,
                    'gender' => $admission->gender,
                    'parent_name' => $admission->parent_name,
                    'phone' => $admission->phone,
                    'email' => $admission->email,
                    'address' => $admission->address,
                    'class' => $admission->class,
                    'joined_at' => now()->toDateString(),
                ]);
            }

            $admission->update(['status' => 'approved']);
        }

        return back()->with('success', 'Admission approved and student profile created.');
    }

    public function reject(Admission $admission)
    {
        $admission->update(['status' => 'rejected']);

        return back()->with('success', 'Admission rejected.');
    }
}
