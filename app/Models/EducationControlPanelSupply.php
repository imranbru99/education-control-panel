<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelSupply extends Model
{
    protected $table = 'b0377_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'supply_note', 'tax_number', 'pack_qty', 'next_delivery'];

    protected $casts = ['quality_ok' => 'boolean', 'next_delivery' => 'date'];
}
