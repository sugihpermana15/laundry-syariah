<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('transaction_histories', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('booking_id')->nullable();
      $table->unsignedBigInteger('user_id')->nullable();
      $table->decimal('amount', 15, 2);
      $table->string('status');
      $table->string('payment_method')->nullable();
      $table->date('transaction_date');
      $table->timestamps();

      $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
      $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('transaction_histories');
  }
};
