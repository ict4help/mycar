<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarServiceType extends Model
{
    use HasFactory;

    protected $table = 'car_services_types';
    protected $fillable = ['servicestypename', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarServiceType::observe(new \App\Observers\UserActionsObserver);
    }

}
