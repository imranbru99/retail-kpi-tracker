<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerDiary extends Model
{
    protected $table = 'b0067_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'closed_flag', 'witness_name', 'minutes_spent'];

    protected $casts = ['closed_flag' => 'boolean'];
}
