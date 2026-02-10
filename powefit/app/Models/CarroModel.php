<?php

namespace App\Models;

use Illuminate\Database\Eloquent\suplimentos;

class CarroModel extends Model
{
 protected $table = 'suplimentos';
 protected $fillable = [
      'Whey Protein',
      'preco',
      'carga',
      'marca',
      'cor',
      'ano_fabricacao',
      'modelo',
     'tipo_treino',
        
    ];
}
