<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailKpiTrackerCash extends Model
{
    protected $table = 'b0067_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
