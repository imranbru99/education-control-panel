<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelRecord extends Model
{
    protected $table = 'b0377_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'class_note', 'channel_name', 'money_amount'];

    protected $casts = ['session_on' => 'date', 'money_amount' => 'decimal:2'];
}
