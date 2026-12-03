<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlCrew extends Model
{
    protected $table = 'b0950_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hired_on', 'hours_week', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
