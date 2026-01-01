<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EspInformation extends Model
{
    use HasFactory;

    protected $table = 'esp_information';

    public $incrementing = false;

    public $keyType = 'string';

    protected $fillable = [
        'id',
        'esp_name',
        'esp_ip_address',
        'last_activity',
    ];
}