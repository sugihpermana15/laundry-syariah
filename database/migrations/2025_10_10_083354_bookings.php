<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('service_type', ['express', 'reguler']);
            $table->date('booking_date');
            $table->time('booking_time');
            $table->text('note')->nullable();
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->enum('delivery_method', ['pickup', 'delivery']);
            $table->float('weight')->nullable();
            $table->string('booking_code')->unique();
            $table->enum('status', [
                'menunggu ditimbang',
                'menunggu pembayaran',
                'terverifikasi',
                'selesai'
            ])->default('menunggu ditimbang');
            $table->float('price')->nullable();
            $table->enum('payment_method', ['qris', 'cod'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
