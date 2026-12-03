<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBookParty extends Model
{
    protected $table = 'b0347_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'contact_name', 'opened_on'];

    protected $casts = ['enrolled_on' => 'date', 'opened_on' => 'date'];
}
