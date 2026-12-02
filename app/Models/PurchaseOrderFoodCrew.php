<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFoodCrew extends Model
{
    protected $table = 'b0107_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'skill_name', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
