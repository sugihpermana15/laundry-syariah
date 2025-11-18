<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'service_type',
        'booking_datetime',
        'note',
        'delivery_method',
        'weight',
        'actual_weight',
        'address',
        'phone',
        'name',
        'status',
        'user_id',
        'payment_method',
        'price',
        'payment_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Status steps for employee process
    public static function statusSteps()
    {
        return [
            'Menunggu Pembayaran',
            'Menunggu Antrian',
            'Proses Laundry',
            'Selesai Laundry',
        ];
    }

    // Get next status based on current
    public function getNextStatus()
    {
        $steps = self::statusSteps();
        $idx = array_search($this->status, $steps);
        if ($idx !== false && $idx < count($steps) - 1) {
            return $steps[$idx + 1];
        }
        return null;
    }

    // Get action label for next step
    public function getNextActionLabel()
    {
        $map = [
            'Menunggu Pembayaran' => 'Done Pembayaran',
            'Menunggu Antrian' => 'Lanjut Proses Laundry',
            'Proses Laundry' => 'Selesai Laundry',
        ];
        return $map[$this->status] ?? 'Selesai';
    }
}
