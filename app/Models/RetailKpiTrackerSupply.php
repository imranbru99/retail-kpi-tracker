<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerSupply extends Model
{
    protected $table = 'b0067_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'contact_name', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
