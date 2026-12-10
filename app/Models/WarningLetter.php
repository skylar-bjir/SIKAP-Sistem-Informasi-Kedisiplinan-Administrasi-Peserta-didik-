<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarningLetter extends Model
{
    protected $fillable = [
        'student_id', 'issued_by', 'letter_number', 'letter_type',
        'issued_date', 'points_at_issue', 'notes',
    ];

    protected $casts = [
        'issued_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}