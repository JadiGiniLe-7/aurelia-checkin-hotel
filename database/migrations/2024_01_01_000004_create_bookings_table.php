<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('id_booking');
            $table->string('booking_code')->unique();
            $table->unsignedBigInteger('id_guest');
            $table->unsignedBigInteger('id_room');
            $table->unsignedBigInteger('id_user'); // receptionist who created
            $table->datetime('check_in');
            $table->datetime('check_out');
            $table->integer('number_of_guests')->default(1);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', ['pending', 'checked_in', 'checked_out', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->foreign('id_guest')->references('id_guest')->on('guests')->onDelete('restrict');
            $table->foreign('id_room')->references('id_room')->on('rooms')->onDelete('restrict');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
