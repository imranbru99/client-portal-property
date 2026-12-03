<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertyDiary extends Model
{
    protected $table = 'b0424_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'public_flag', 'next_step', 'closed_flag', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'closed_flag' => 'boolean'];
}
