<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerParty extends Model
{
    protected $table = 'b0067_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'opened_on', 'balance_due'];

    protected $casts = ['last_visit_on' => 'date', 'opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
