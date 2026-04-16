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
        Schema::table('flowers', function (Blueprint $table) {
            // Tilføj en fremmednøgle 'category_id' til 'flowers' tabellen, som refererer til 'id' i 'categories' tabellen.
            // 'nullable()' gør det muligt for 'category_id' at være null, hvilket betyder, at en blomst ikke nødvendigvis skal have en kategori.
            // 'constrained()' angiver, at 'category_id' er en fremmednøgle, der refererer til 'id' i 'categories' tabellen.
            // 'nullOnDelete()' betyder, at hvis en kategori slettes, vil 'category_id' i 'flowers' tabellen blive sat til null i stedet for at slette blomsten.
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flowers', function (Blueprint $table) {
            //
        });
    }
};
