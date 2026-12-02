<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsCash extends Model
{
    protected $table = 'b0019_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'paid_amount', 'reference_code', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
