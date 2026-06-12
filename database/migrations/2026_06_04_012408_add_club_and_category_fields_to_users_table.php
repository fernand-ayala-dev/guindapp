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
        Schema::table('users', function (Blueprint $table) {
           $table->foreignId('club_id')
                 ->nullable()
                 ->after('id')
                 ->constrained('clubs')
                 ->cascadeOnDelete();

           $table->foreignId('category_id')
                 ->after('club_id')
                 ->nullable()
                 ->constrained('categories')
                 ->nullOnDelete();

           $table->string('surname' , 20)->nullable();
           $table->date('birth_date')->nullable();
           $table->string('dni' , 20)->nullable();
           $table->string('phone', 25)->nullable();
           $table->string('address')->nullable();
           $table->boolean('active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['club_id']);
            $table->dropForeign(['category_id']);

            $table->dropColumn([
                'club_id',
                'category_id',
                'surname',
                'birth_date',
                'dni',
                'phone',
                'address',
                'active'
            ]);
        });
    }
};
