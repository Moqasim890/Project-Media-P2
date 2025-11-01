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
        Schema::create('allergeen', function (Blueprint $table) {
            $table->id('Id'); // Primary key matching your stored procedure
            $table->string('Naam'); // Name column
            $table->text('Omschrijving'); // Description column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allergeen');
    }
};
