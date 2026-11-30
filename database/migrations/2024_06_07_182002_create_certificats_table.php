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
        Schema::create('certificats', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('nom');
            $table->string('prenom');
            $table->integer('note');
            $table->integer('formation_id');
            $table->foreign('formation_id')->references('id')->on('formations');
            $table->integer('participant_id');
            $table->foreign('participant_id')->references('id')->on('participants');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificats');
    }
};
