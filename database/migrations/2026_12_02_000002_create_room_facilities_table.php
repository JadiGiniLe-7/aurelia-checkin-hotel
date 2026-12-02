<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_facilities', function (Blueprint $table) {
            $table->id('id_room_facility');
            $table->foreignId('id_room')
                ->constrained('rooms', 'id_room')
                ->cascadeOnDelete();
            $table->foreignId('id_facility')
                ->constrained('facilities', 'id_facility')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_room', 'id_facility']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_facilities');
    }
};
