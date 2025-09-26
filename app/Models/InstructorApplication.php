<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'bio',
        'experience',
        'specialties',
        'resume_path',
        'status',
        'admin_notes',
        'interview_date',
        'interview_location',
        'interview_notes'
    ];

    protected $casts = [
        'interview_date' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
