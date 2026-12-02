<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodRecord extends Model
{
    protected $table = 'b0107_record';

    protected $fillable = ['po_number', 'vendor_name', 'needed_by', 'po_state', 'ticket_no', 'table_code'];

    protected $casts = ['needed_by' => 'date'];
}
