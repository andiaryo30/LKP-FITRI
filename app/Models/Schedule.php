<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';
    protected $fillable = [
        'name',
        'schedule_code',
        'day_of_week',
        'start_time',
        'end_time',
        'room',
        'description'
    ];

    public function scheduleStudents()
    {
        return $this->hasMany(ScheduleStudent::class);
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function students(){
        return $this->belongsToMany(Student::class, 'schedule_students', 'schedule_id', 'student_id')
                ->withPivot(['final_score', 'status', 'certificate_file']);
    }
}
