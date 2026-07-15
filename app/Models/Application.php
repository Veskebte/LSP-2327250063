<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'scholarship_id',
        'nim',
        'institution_name',
        'phone_number',
        'study_program',
        'faculty',
        'semester',
        'gpa',
        'ktm_file',
        'transcript_file',
        'active_student_letter',
        'status',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
