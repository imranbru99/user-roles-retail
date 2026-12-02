<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailRecord extends Model
{
    protected $table = 'b0064_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'location_name', 'handler_name'];

    protected $casts = [];
}
