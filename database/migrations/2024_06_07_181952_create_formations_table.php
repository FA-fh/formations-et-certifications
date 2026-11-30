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
        Schema::create('formations', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('title')->unique();
            $table->text('description');
            $table->string('picture')->nullable();
            $table->boolean('statusF')->default(0);
            $table->integer('formateur_id');
            $table->foreign('formateur_id')->references('id')->on('formateurs');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
