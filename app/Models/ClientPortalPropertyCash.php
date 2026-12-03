<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertyCash extends Model
{
    protected $table = 'b0424_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'net_amount' => 'decimal:2'];
}
