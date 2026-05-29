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

            $table->id();

            // Categoria pertenece a un club
            $table->foreignId('club_id')
                ->constrained('clubs')
                ->cascadeOnDelete();

            // Categoria pertenece a una division
            $table->foreignId('division_id')
                ->constrained('divisiones')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->integer('year_since');

            $table->integer('year_until');

            $table->integer('order')->default(0);

            $table->boolean('active')->default(true);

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
