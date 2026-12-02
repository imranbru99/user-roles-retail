<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailParty extends Model
{
    protected $table = 'b0064_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'account_note', 'condition_note'];

    protected $casts = ['last_visit_on' => 'date'];
}
