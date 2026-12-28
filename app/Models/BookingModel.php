<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table      = 'bookings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'service_id',
        'schedule_id',
        'plat_nomor',
        'merek_motor',
        'status',
        'catatan'
    ];
}