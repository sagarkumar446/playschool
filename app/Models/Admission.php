<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'dob',
        'gender',
        'parent_name',
        'phone',
        'email',
        'address',
        'class',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function student()
    {
        return $this->hasOne(Student::class);
    }
}
