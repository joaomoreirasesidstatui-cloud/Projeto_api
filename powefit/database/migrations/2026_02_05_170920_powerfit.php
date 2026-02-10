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
 {
        Schema::create('suplementos', function (Blueprint $table) {
            $table->id();
         $table->text("modelo");      
         $table->text("placa");             
         $table->text("carga");             
         $table->text("fabricante");        
         $table->integer("quantidade");     
         $table->decimal("valor", 8, 2);
         $table->integer("tipo_suplemento"); 
         $table->timestamps();
        }); 
    }
    }

    public function down(): void
    {
        Schema::dropIfExists('suplementos');
    }
};
