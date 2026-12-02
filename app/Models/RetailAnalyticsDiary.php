<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsDiary extends Model
{
    protected $table = 'b0019_diary';

    protected $fillable = ['entry_title', 'happened_on', 'severity', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
