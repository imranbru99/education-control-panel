<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelDiary extends Model
{
    protected $table = 'b0377_diary';

    protected $fillable = ['owner_name', 'severity', 'witness_name', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['public_flag' => 'boolean'];
}
