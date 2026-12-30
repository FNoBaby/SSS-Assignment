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
        Schema::create('components', function (Blueprint $table) {
            $table->id();
            // A category cannot be deleted while components use it
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            // Stored as whole cents to avoid rounding errors
            $table->unsignedInteger('price_cents');
            // Only CPUs and motherboards have a socket
            $table->string('socket', 24)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('components');
    }
};
