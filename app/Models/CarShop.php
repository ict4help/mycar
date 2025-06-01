<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UserApp;

class CarShop extends Model
{
    use HasFactory;

    protected $table = 'car_shops';
    protected $fillable = ['shop_name', 'locationname', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarShop::observe(new \App\Observers\UserActionsObserver);
    }
}
