<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CarLocation;
use App\Models\UserApp;

class CarShop extends Model
{
    use HasFactory;

    protected $table = 'car_shops';
    protected $fillable = ['name', 'locationname', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CarShop::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function shopLocation()
    {
        return $this->belongsTo(CarLocation::class, 'locationname');
    }
}
