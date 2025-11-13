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
Schema::create('carts', function (Blueprint $table) {
    $table->id('idcart');
    $table->integer('quantity');
    $table->foreignId('users_iduser')->constrained('users', 'iduser');
    $table->foreignId('products_idproduct')->nullable()->constrained('products', 'idproduct');
    $table->foreignId('services_idservice')->nullable()->constrained('services', 'idservice');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
