<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlRecord extends Model
{
    protected $table = 'b0950_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'finished', 'balance_due', 'renewal_on'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'finished' => 'boolean', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
