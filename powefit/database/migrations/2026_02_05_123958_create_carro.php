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
        Schema::create('suplementacao', function (Blueprint $table) {
            $table->id();
            $table->text("WheyProtein");
            $table->text("preco");
            $table->text("cor");
            $table->text("dono");
            $table->integer('ano_fabricacao');
            $table->integer("tipo_treino");
            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carro');
    }
};
