<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsParty extends Model
{
    protected $table = 'b0019_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'money_amount', 'condition_note'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
