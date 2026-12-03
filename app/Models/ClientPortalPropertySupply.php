<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertySupply extends Model
{
    protected $table = 'b0424_supply';

    protected $fillable = ['currency_code', 'lead_days', 'preferred', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
