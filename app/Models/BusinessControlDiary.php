<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlDiary extends Model
{
    protected $table = 'b0950_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
