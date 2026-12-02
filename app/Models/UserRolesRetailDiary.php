<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailDiary extends Model
{
    protected $table = 'b0064_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'follow_up_on', 'entry_body', 'witness_name'];

    protected $casts = ['follow_up_on' => 'date'];
}
