<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAction extends Model
{
    use HasFactory;

    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'app_record_id', 'ip', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}