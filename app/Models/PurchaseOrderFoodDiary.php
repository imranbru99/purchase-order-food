<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodDiary extends Model
{
    protected $table = 'b0107_diary';

    protected $fillable = ['entry_title', 'location_name', 'entry_body', 'attachment_ref', 'cost_impact', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
