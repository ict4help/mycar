<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';
    protected $fillable = ['app_name', 'app_email', 'app_link', 'registrationstatus', 'descstatus', 'docstatus', 'timezone', 'license', 'licenseserverpath', 'cronjobartisancommand', 'appversion', 'created_by', 'updated_by'];
}
