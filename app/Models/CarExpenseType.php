<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarExpenseType extends Model
{
    use HasFactory;

    protected $table = 'car_expenses_types';
    protected $fillable = ['name', 'fueltypecode', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarExpenseType::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

}
