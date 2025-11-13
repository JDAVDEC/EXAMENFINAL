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
Schema::create('companies', function (Blueprint $table) {
    $table->id('idcompany');
    $table->string('company_name', 45);
    $table->string('legal_representative_name', 45);
    $table->string('ruc', 45);
    $table->foreignId('users_iduser')->constrained('users', 'iduser')->onDelete('cascade');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
