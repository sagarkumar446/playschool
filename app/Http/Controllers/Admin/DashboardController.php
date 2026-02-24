<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Fee;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $pendingAdmissions = Admission::where('status', 'pending')->count();
        $feesDue = Fee::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalStudents', 'pendingAdmissions', 'feesDue'));
    }
}
