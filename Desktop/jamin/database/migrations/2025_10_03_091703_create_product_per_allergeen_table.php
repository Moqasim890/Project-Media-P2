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
        Schema::create('product_per_allergeen', function (Blueprint $table) {
            $table->id('Id');
            $table->unsignedBigInteger('ProductId');
            $table->unsignedBigInteger('AllergeenId');
            
            // System fields
            $table->boolean('IsActief')->default(1);
            $table->string('Opmerking', 250)->nullable();
            $table->timestamp('DatumAangemaakt')->useCurrent();
            $table->timestamp('DatumGewijzigd')->useCurrent()->useCurrentOnUpdate();
            
            // Foreign key constraints
            $table->foreign('ProductId')->references('Id')->on('product')->onDelete('cascade');
            $table->foreign('AllergeenId')->references('Id')->on('allergeen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_per_allergeen');
    }
};
