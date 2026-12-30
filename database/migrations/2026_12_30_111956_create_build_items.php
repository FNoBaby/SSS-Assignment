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
        Schema::create('build_items', function (Blueprint $table) {
            $table->id();
            // Deleting a build also deletes its items
            $table->foreignId('build_id')->constrained()->cascadeOnDelete();
            // A component cannot be deleted while a build uses it
            $table->foreignId('component_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            // The same component can only be added once per build
            $table->unique(['build_id', 'component_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('build_items');
    }
};
