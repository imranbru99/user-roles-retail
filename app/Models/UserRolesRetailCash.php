<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailCash extends Model
{
    protected $table = 'b0064_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'money_state', 'reference_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
