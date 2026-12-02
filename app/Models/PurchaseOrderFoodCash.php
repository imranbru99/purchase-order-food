<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodCash extends Model
{
    protected $table = 'b0107_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'reference_code', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
