<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UserApp;
use App\Models\CarGarage;
use App\Models\CarShop;
use App\Models\CarOdometerType;
use App\Models\CarExpenseType;
use App\Models\CarCurrencyType;

class CarExpense extends Model
{
    use HasFactory;

    protected $table = 'car_expenses';
    protected $fillable = ['carid', 'shopname', 'shopdate', 'carodometer', 'carodometertype', 'expensestype', 'currency', 'expensescost', 'expensesnote', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarExpense::observe(new \App\Observers\UserActionsObserver);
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

    public function carExpenseType()
    {
        return $this->belongsTo(CarExpenseType::class, 'expensestype');
    }

    public function carCurrency()
    {
        return $this->belongsTo(CarCurrencyType::class, 'currency');
    }

    public function carExpenseUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function carExpenseUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
