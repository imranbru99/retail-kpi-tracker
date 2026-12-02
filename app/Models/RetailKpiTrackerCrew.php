<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerCrew extends Model
{
    protected $table = 'b0067_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'active_crew', 'skill_name', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean'];
}
