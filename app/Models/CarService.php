<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UserApp;
use App\Models\CarGarage;
use App\Models\CarShop;
use App\Models\CarOdometerType;
use App\Models\CarServiceType;
use App\Models\CarCurrencyType;

class CarService extends Model
{
    use HasFactory;

    protected $table = 'car_services';
    protected $fillable = ['carid', 'shopname', 'servicedate', 'expiredate', 'carodometer', 'carodometertype', 'servicetype', 'currency', 'servicecost', 'servicenote', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarService::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function carGarage()
    {
        return $this->belongsTo(CarGarage::class, 'carid');
    }

    public function carShop()
    {
        return $this->belongsTo(CarShop::class, 'shopname');
    }

    public function carOdometerType()
    {
        return $this->belongsTo(CarOdometerType::class, 'carodometertype');
    }

    public function carServiceType()
    {
        return $this->belongsTo(CarServiceType::class, 'servicetype');
    }

    public function carCurrency()
    {
        return $this->belongsTo(CarCurrencyType::class, 'currency');
    }

    public function carServiceUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function carServiceUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
