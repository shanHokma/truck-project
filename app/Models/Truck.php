<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $fillable = ['user_id', 'truck_name', 'number_plate', 'purchase_date'];
}
