<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RfidInformation extends Model
{
    use HasFactory;

    // Ensure Eloquent uses the correct table name
    protected $table = 'rfid_information';

    protected $primaryKey = 'rfid_tag';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'rfid_tag',
        'tag_info',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function getRouteKeyName()
    {
        return 'rfid_tag';
    }
}
