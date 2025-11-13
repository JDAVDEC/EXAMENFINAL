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
Schema::create('categories', function (Blueprint $table) {
    $table->id('idcategory');
    $table->string('name', 45);
    $table->string('description', 100)->nullable();
    $table->foreignId('companies_idcompany')->constrained('companies', 'idcompany')->onDelete('cascade');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
