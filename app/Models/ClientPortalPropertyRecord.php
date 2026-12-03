<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertyRecord extends Model
{
    protected $table = 'b0424_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'property_state', 'money_amount', 'window_end'];

    protected $casts = ['available_on' => 'date', 'money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
