<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Admission;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Student;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home');
    }

    public function about()
    {
        return view('public.about');
    }

    public function admissionForm()
    {
        return view('public.admission');
    }

    public function admissionSubmit(Request $request)
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date'],
            'gender' => ['required', 'string', 'max:50'],
            'parent_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'class' => ['required', 'string', 'max:100'],
        ]);

        Admission::create($validated + ['status' => 'pending']);

        return back()->with('success', 'Admission submitted successfully! Our team will contact you soon.');
    }

    public function activities()
    {
        $activities = Activity::where('is_active', true)->latest()->get();

        return view('public.activities', compact('activities'));
    }

    public function events()
    {
        $events = Event::orderBy('event_date', 'desc')->get();

        return view('public.events', compact('events'));
    }

    public function results(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        $students = collect();

        if ($query !== '') {
            $students = Student::with(['result', 'fee'])
                ->where(function ($builder) use ($query) {
                    $builder->where('student_id', 'like', "%{$query}%")
                        ->orWhere('name', 'like', "%{$query}%");
                })
                ->get();
        }

        return view('public.results', compact('students', 'query'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thanks! Your message has been received. Our team will contact you soon.');
    }
}
