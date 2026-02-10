<?php

namespace App\Models;

use Illuminate\Database\Eloquent\suplimentos;

class SuplementoModel extends Model
{
    protected $table = 'suplementacao';
 protected $fillable = [
      'WheyProtein',
      'preco',
      'carga',
      'marca',
      'cor',
      'ano_fabricacao',
      'modelo',
     'tipo_treino',
        
    ];
}
