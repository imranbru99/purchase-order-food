<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodSupply extends Model
{
    protected $table = 'b0107_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
