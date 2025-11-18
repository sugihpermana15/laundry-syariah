<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up()
  {
    Schema::table('bookings', function (Blueprint $table) {
      $table->string('address')->nullable()->after('weight');
      $table->string('payment_method')->nullable()->after('address'); // qris/cod
      $table->float('actual_weight')->nullable()->after('weight');
      $table->decimal('price', 12, 2)->nullable()->after('actual_weight');
      $table->string('payment_status')->default('pending')->after('price'); // pending, paid
    });
  }

  public function down()
  {
    Schema::table('bookings', function (Blueprint $table) {
      $table->dropColumn(['address', 'payment_method', 'actual_weight', 'price', 'payment_status']);
    });
  }
};
