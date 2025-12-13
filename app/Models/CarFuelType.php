<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarFuelType extends Model
{
    use HasFactory;

    protected $table = 'car_fuel_types';
    protected $fillable = ['name', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarFuelType::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }
}
