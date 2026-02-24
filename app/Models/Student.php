<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'admission_id',
        'name',
        'dob',
        'gender',
        'parent_name',
        'phone',
        'email',
        'address',
        'class',
        'joined_at',
    ];

    protected $casts = [
        'dob' => 'date',
        'joined_at' => 'date',
    ];

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function fee()
    {
        return $this->hasOne(Fee::class);
    }

    public function result()
    {
        return $this->hasOne(Result::class);
    }

    public static function generateStudentId(): string
    {
        return 'PS' . now()->format('ymd') . strtoupper(Str::random(4));
    }
}
