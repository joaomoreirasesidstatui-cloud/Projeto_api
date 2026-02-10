<?php

namespace App\Http\Controllers;

use App\Models\CarroModel;
use App\Http\Models\SuplementoModel;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function envia_teste(Request $request)
    {

        $data = [
            'São paulo' => '2x1',
            'Numero' => $request->numero,
        ];

        return response()->json($data, 200);

    }

    public function soma(Request $request)
    {
        $data = [
            'São paulo' => '2x1',
            'soma' => $request->numero + $request->numero_dois,
        ];

        return response()->json($data, 200);
    }

    public function salva_carro(request $request)
    {

        $request->validate([

            'Whey Protein'=> 'required',
            'preco' => 'required',
            'placa' => 'required',
            'carga' => 'required',
            'marca' => 'required',
            'ano_fabricacao' => 'required',
             'modelo' => 'required',
            'tipo_treino' => 'required',
        ]);

        try {

            $Suplimetação = new CarroModel;
            $Suplimetação->WheyProtein = $request->modelo;
            $Suplimetação->ano = $request->ano;
            $Suplimetação->placa = $request->placa;
            $Suplimetação->dono = $request->dono;
            $Suplimetação->potencia = $request->potencia;
           


            $carro->valor = $request->valor;
            $carro->tipo_gasolina = $request->tipo_gasolina;
            $carro->save();

            $data = [
                'msg' => 'n',
                'carro' => $carro,

            ];

            return response()->json($data, 200);

        } catch (\Throwable $th) {
            throw $th;
        }

    }

    public function exibe_carro($id)
    {
        $carro = CarroModel::find($id);

        $data = [
            'msg' => 'n',
            'carro' => $carro,

        ];

        return response()->json($data, 200);

    }

    public function todos_carros(request $request)
    {

          $carro = CarroModel::find($id);

        $data = [
            'msg' => 'n',
            'carro' => $carro,

        ];

        return response()->json($data, 200);

    }

    public function salva_suplemento(request $request)
    {
        $request->validate([

            'Whey Protein'=> 'required',
            'preco' => 'required',
            'carga' => 'required',
            'marca' => 'required',
            'ano_fabricacao' => 'required',
            'modelo' => 'required',
            'tipo_treino' => 'required',
        ]);

         try {

            $Suplimetação = new suplemento;
            $Suplimetação->WheyProtein = $request->WheyProtein;
            $Suplimetação->ano_fabricacao= $request->ano_fabricacao;
            $Suplimetação->marca = $request->marca;
            $Suplimetação->modelo = $request->mdelo;
            $Suplimetação->tipo_treino = $request->tipo_treino;
            $Suplimetação->save();
           
            
        $data = [
            'msg' => 'n',
            'carro' => $Suplimetação,

        ];

        return response()->json($data, 200);
    }

    }
}