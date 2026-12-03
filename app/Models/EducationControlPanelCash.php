<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationControlPanelCash extends Model
{
    protected $table = 'b0377_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'due_on', 'tax_amount', 'paid_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
