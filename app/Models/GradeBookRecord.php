<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBookRecord extends Model
{
    protected $table = 'b0347_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'money_amount', 'handler_name', 'renewal_on'];

    protected $casts = ['fee_balance' => 'decimal:2', 'money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
