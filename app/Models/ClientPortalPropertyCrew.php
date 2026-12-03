<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalPropertyCrew extends Model
{
    protected $table = 'b0424_crew';

    protected $fillable = ['emergency_name', 'hired_on', 'hours_week', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
