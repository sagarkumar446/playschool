<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Admission;
use App\Models\Event;
use App\Models\Fee;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Activity::insert([
            [
                'title' => 'Story Time Magic',
                'description' => 'Interactive storytelling that builds language and imagination.',
                'icon' => 'bi-book',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Art & Craft',
                'description' => 'Color, glue, and creativity to develop fine motor skills.',
                'icon' => 'bi-brush',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Music & Movement',
                'description' => 'Rhythm and dance sessions for joyful energy.',
                'icon' => 'bi-music-note-beamed',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Event::insert([
            [
                'title' => 'Color Day Celebration',
                'event_date' => now()->addDays(10)->toDateString(),
                'description' => 'Children dress in bright colors for a fun parade.',
                'location' => 'Main Campus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Parents Meet',
                'event_date' => now()->addDays(20)->toDateString(),
                'description' => 'Discuss progress and share learning plans.',
                'location' => 'Activity Hall',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Annual Day',
                'event_date' => now()->addDays(40)->toDateString(),
                'description' => 'Stage performances and awards for little stars.',
                'location' => 'Auditorium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $admission = Admission::create([
            'student_name' => 'Aarav Sharma',
            'dob' => now()->subYears(4)->toDateString(),
            'gender' => 'Male',
            'parent_name' => 'Riya Sharma',
            'phone' => '9876543210',
            'email' => 'riya.sharma@example.com',
            'address' => '12 Sunshine Street',
            'class' => 'Nursery',
            'status' => 'approved',
        ]);

        Admission::create([
            'student_name' => 'Meera Patel',
            'dob' => now()->subYears(3)->toDateString(),
            'gender' => 'Female',
            'parent_name' => 'Kunal Patel',
            'phone' => '9123456780',
            'email' => 'kunal.patel@example.com',
            'address' => '45 Blossom Avenue',
            'class' => 'Playgroup',
            'status' => 'pending',
        ]);

        Admission::create([
            'student_name' => 'Ishaan Verma',
            'dob' => now()->subYears(5)->toDateString(),
            'gender' => 'Male',
            'parent_name' => 'Neha Verma',
            'phone' => '9988776655',
            'email' => 'neha.verma@example.com',
            'address' => '88 Rainbow Road',
            'class' => 'Junior KG',
            'status' => 'pending',
        ]);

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

        Fee::create([
            'student_id' => $student->id,
            'amount' => 1500,
            'status' => 'pending',
            'due_date' => now()->addDays(15)->toDateString(),
        ]);

        Result::create([
            'student_id' => $student->id,
            'term' => 'Term 1',
            'score' => '85%',
            'grade' => 'A',
            'remarks' => 'Great progress in storytelling and art.',
        ]);
    }
}
