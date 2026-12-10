<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsisReport extends Model
{
    protected $fillable = [
        'reported_by', 'student_id', 'violation_category_id', 'incident_date',
        'description', 'status', 'verified_by', 'verified_at', 'verification_note',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'verified_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function category()
    {
        return $this->belongsTo(ViolationCategory::class, 'violation_category_id');
    }

    public function violation()
    {
        return $this->hasOne(Violation::class);
    }
}