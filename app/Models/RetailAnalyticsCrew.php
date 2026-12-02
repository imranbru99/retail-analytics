<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsCrew extends Model
{
    protected $table = 'b0019_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'hours_week', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
