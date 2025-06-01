<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarFuelUnit extends Model
{
    use HasFactory;

    protected $table = 'car_fuel_units';
    protected $fillable = ['fuelunitname', 'created_by', 'updated_by'];
}
