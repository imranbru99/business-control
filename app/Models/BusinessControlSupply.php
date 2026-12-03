<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlSupply extends Model
{
    protected $table = 'b0950_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
