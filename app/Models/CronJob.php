<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CronJob extends Model
{
    //
    protected $table = 'cronjobs';
    protected $fillable = [
        'car_id',
        'service_id',
        'period',
        'interval',
        'remindbefore_days',
        'lastrun_at',
        'created_by',
        'updated_by',
    ];

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function car()
    {
        return $this->belongsTo(CarGarage::class, 'car_id');
    }

    public function service()
    {
        return $this->belongsTo(CarService::class, 'service_id');
    }

    public function userCreated()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
