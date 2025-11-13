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
Schema::create('products', function (Blueprint $table) {
    $table->id('idproduct');
    $table->string('name', 45);
    $table->string('description', 255)->nullable();
    $table->float('price');
    $table->integer('quantity');
    $table->foreignId('categories_idcategory')->constrained('categories', 'idcategory');
    $table->foreignId('companies_idcompany')->constrained('companies', 'idcompany');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
