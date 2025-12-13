<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarOdometerType extends Model
{
    use HasFactory;

    protected $table = 'car_odometer_types';
    protected $fillable = ['name', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarOdometerType::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

}
