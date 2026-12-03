<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlParty extends Model
{
    protected $table = 'b0950_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'opened_on', 'window_end', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
