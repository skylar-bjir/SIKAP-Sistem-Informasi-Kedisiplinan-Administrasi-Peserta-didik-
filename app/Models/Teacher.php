<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['nip', 'name', 'phone'];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class, 'homeroom_teacher_id');
    }
}