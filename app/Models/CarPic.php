<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CarGarage;

class CarPic extends Model
{
    use HasFactory;

    protected $table = 'car_pics';
    protected $fillable = ['carid', 'car_selection', 'carpath', 'carpicture', 'created_by'];

    public static function boot()
    {
        parent::boot();

        CarPic::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function carGarage()
    {
        return $this->belongsTo(CarGarage::class, 'carid');
    }
}
