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
Schema::create('orders', function (Blueprint $table) {
    $table->id('idorder');
    $table->date('date');
    $table->string('address', 45);
    $table->foreignId('products_idproduct')->nullable()->constrained('products', 'idproduct');
    $table->foreignId('services_idservice')->nullable()->constrained('services', 'idservice');
    $table->foreignId('companies_idcompany')->constrained('companies', 'idcompany');
    $table->foreignId('users_iduser')->constrained('users', 'iduser');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
