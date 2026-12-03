<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBookSupply extends Model
{
    protected $table = 'b0347_supply';

    protected $fillable = ['currency_code', 'pack_qty', 'last_cost', 'lead_days', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
