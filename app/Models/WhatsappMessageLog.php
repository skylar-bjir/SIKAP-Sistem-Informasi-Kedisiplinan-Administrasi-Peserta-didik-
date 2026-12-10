<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappMessageLog extends Model
{
    protected $fillable = [
        'student_id', 'sent_by', 'violation_id', 'warning_letter_id',
        'recipient_phone', 'message_type', 'message_body',
        'status', 'api_response', 'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function violation()
    {
        return $this->belongsTo(Violation::class);
    }

    public function warningLetter()
    {
        return $this->belongsTo(WarningLetter::class);
    }
}