<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBookDiary extends Model
{
    protected $table = 'b0347_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
