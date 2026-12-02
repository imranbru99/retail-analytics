<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAnalyticsRecord extends Model
{
    protected $table = 'b0019_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'taxable_item', 'quantity_count'];

    protected $casts = ['shelf_price' => 'decimal:2', 'taxable_item' => 'boolean'];
}
