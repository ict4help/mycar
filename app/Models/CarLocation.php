<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarLocation extends Model
{
    use HasFactory;

    protected $table = 'car_locations';
    protected $fillable = ['location_name', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarLocation::observe(new \App\Observers\UserActionsObserver);
    }
}
