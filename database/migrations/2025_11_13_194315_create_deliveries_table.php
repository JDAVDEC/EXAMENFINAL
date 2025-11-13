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
Schema::create('deliveries', function (Blueprint $table) {
    $table->id('iddelivery');
    $table->string('driver_name', 45);
    $table->string('vehicle_plate', 45);
    $table->foreignId('orders_idorder')->constrained('orders', 'idorder');
    $table->foreignId('users_iduser')->constrained('users', 'iduser');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
