<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessControlCash extends Model
{
    protected $table = 'b0950_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'tax_amount', 'receipt_sent', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
