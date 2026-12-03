<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertyParty extends Model
{
    protected $table = 'b0424_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'location_name', 'tax_amount', 'approved_flag'];

    protected $casts = ['since_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
