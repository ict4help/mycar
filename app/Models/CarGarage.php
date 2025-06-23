<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use App\Models\CarDoc;
use App\Models\UserApp;

class CarGarage extends Model
{
    use HasFactory;

    protected $table = 'car_garages';
    protected $fillable = ['carname', 'carvin', 'caryear', 'carpurchasedate', 'cargarageodometer', 'carodometertype', 'carpurchaseprice', 'currency', 'carfueltype', 'carfuelunit', 'cartankcapacity', 'carnote', 'make_default', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarGarage::observe(new \App\Observers\UserActionsObserver);
    }

    public function CarFuelType()
    {
        return $this->belongsTo(CarFuelType::class, 'carfueltype');
    }

    public function CarFuelUnit()
    {
        return $this->belongsTo(CarFuelUnit::class, 'carfuelunit');
    }

    public function carDoc()
    {
        return $this->hasMany(CarDoc::class, 'carid');
    }
}
