<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->bigIncrements('id_room');
            $table->string('room_number')->unique();
            $table->unsignedBigInteger('id_room_type');
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->timestamps();

            $table->foreign('id_room_type')->references('id_room_type')->on('room_types')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
