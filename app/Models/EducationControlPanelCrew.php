<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelCrew extends Model
{
    protected $table = 'b0377_crew';

    protected $fillable = ['station_name', 'review_on', 'crew_note', 'language_name', 'hourly_rate', 'hired_on'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
