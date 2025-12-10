<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $fillable = [
        'user_id',
        'referral_code',
        'phone_number',
        'address',
        'date_of_birth',
        'gender',
        'payment_proof',
        'payment_status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(){
        return $this->belongsToMany(Schedule::class, 'schedule_students', 'student_id', 'schedule_id')
                ->withPivot(['final_score', 'status', 'certificate_file']);
    }
}
