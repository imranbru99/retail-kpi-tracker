<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerRecord extends Model
{
    protected $table = 'b0067_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'window_start', 'source_name'];

    protected $casts = ['window_start' => 'datetime'];
}
