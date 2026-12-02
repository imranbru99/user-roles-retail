<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesRetailSupply extends Model
{
    protected $table = 'b0064_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'preferred', 'contact_name', 'min_order', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
