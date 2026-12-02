<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsSupply extends Model
{
    protected $table = 'b0019_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
