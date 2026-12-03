<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBookCash extends Model
{
    protected $table = 'b0347_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'approved_flag', 'issued_on', 'paid_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
