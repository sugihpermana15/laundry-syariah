<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
  use HasFactory;

  protected $table = 'transaction_histories';
  protected $fillable = [
    'booking_id',
    'user_id',
    'amount',
    'status',
    'payment_method',
    'transaction_date',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function booking()
  {
    return $this->belongsTo(Booking::class);
  }
}
