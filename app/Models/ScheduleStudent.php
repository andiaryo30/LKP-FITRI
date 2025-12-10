<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleStudent extends Model
{
    protected $table = 'schedule_students';
    protected $fillable = [
        'schedule_id',
        'student_id',
        'joined_at',
        'final_score',
        'status',
        'certificate_file'
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
