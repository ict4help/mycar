<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use App\Models\CarOdometerType;
use App\Models\CarCurrencyType;
use App\Models\CarDoc;
use App\Models\UserApp;

class CarGarage extends Model
{
    use HasFactory;

    protected $table = 'car_garages';
    protected $fillable = ['name', 'carvin', 'caryear', 'carpurchasedate', 'cargarageodometer', 'carodometertype', 'carpurchaseprice', 'currency', 'carfueltype', 'carfuelunit', 'cartankcapacity', 'carnote', 'make_default', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarGarage::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function scopeDefault($query)
    {
        return $query->where('make_default', 'YES');
    }

    public function carFuelType()
    {
        return $this->belongsTo(CarFuelType::class, 'carfueltype');
    }

    public function carOdometerType()
    {
        return $this->belongsTo(CarOdometerType::class, 'carodometertype');
    }

    public function carCurrencyType()
    {
        return $this->belongsTo(CarCurrencyType::class, 'currency');
    }

    public function carFuelUnit()
    {
        return $this->belongsTo(CarFuelUnit::class, 'carfuelunit');
    }

    public function carDoc()
    {
        return $this->hasMany(CarDoc::class, 'carid');
    }

    public function carGarageUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function carGarageUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
