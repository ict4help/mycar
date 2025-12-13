<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;

class CarCurrencyType extends Model
{
    use HasFactory;

    protected $table = 'car_currency_types';
    protected $fillable = ['symbol', 'name', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarCurrencyType::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

}
