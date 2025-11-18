<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('deleted_bookings', function (Blueprint $table) {
      $table->id();
      $table->string('booking_code')->nullable();
      $table->string('name')->nullable();
      $table->string('address')->nullable();
      $table->string('service_type')->nullable();
      $table->dateTime('booking_datetime')->nullable();
      $table->string('note')->nullable();
      $table->string('delivery_method')->nullable();
      $table->float('weight')->nullable();
      $table->string('phone')->nullable();
      $table->float('actual_weight')->nullable();
      $table->float('price')->nullable();
      $table->string('payment_method')->nullable();
      $table->string('status')->nullable();
      $table->unsignedBigInteger('user_id')->nullable();
      $table->dateTime('deleted_at')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('deleted_bookings');
  }
};
