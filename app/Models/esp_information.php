<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class esp_information extends Model
{

protected $table = 'esp_information';

protected $fillable = [
    'id',
    'esp_name',
    'esp_ip_address',
    'last_activity',
];
}