<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelParty extends Model
{
    protected $table = 'b0377_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'since_on', 'tax_amount'];

    protected $casts = ['active_student' => 'boolean', 'since_on' => 'date', 'tax_amount' => 'decimal:2'];
}
