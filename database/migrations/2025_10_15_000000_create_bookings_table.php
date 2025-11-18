<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up()
  {
    Schema::create('bookings', function (Blueprint $table) {
      $table->id();
      $table->string('booking_code')->unique();
      $table->string('service_type'); // express/reguler
      $table->dateTime('booking_datetime');
      $table->string('note')->nullable();
      $table->string('delivery_method'); // pickup/delivery
      $table->float('weight');
      $table->string('phone');
      $table->string('name');
      $table->string('status')->default('Menunggu Ditimbang');
      $table->unsignedBigInteger('user_id');
      $table->timestamps();

      $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
  }

  public function down()
  {
    Schema::dropIfExists('bookings');
  }
};
