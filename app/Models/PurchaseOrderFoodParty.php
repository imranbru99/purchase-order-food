<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodParty extends Model
{
    protected $table = 'b0107_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'since_on', 'priority_band'];

    protected $casts = ['since_on' => 'date'];
}
