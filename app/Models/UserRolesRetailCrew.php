<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailCrew extends Model
{
    protected $table = 'b0064_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
