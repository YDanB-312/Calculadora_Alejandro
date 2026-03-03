<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ResultadoSuma;
use App\Models\ResultadoResta;
use App\Models\ResultadoMultiplicacion;
use App\Models\ResultadoDivision;
use App\Models\ResultadoCuadratica;

class OperacionesController extends Controller
{
    public function formulario_operaciones(){
        return view('calculadora');
    }
    public function sumar(Request $request){

        $suma = new ResultadoSuma;

        $suma->numero1 = $request->numero1;
        $suma->numero2 = $request->numero2;
        $suma->resultado = $request->numero1 + $request->numero2;

        $suma->save();

        return $suma;
    }

    public function restar(Request $request){

        $resta = new ResultadoResta;

        $resta->numero1 = $request->numero1;
        $resta->numero2 = $request->numero2;
        $resta->resultado = $request->numero1 - $request->numero2;

        $resta->save();

        return $resta;
    }

    public function multiplicar(Request $request){

        $multiplicacion = new ResultadoMultiplicacion;

        $multiplicacion->numero1 = $request->numero1;
        $multiplicacion->numero2 = $request->numero2;
        $multiplicacion->resultado = $request->numero1 * $request->numero2;

        $multiplicacion->save();

        return $multiplicacion;
    }

    public function dividir(Request $request){

        $division = new ResultadoDivision;

        $division->numero1 = $request->numero1;
        $division->numero2 = $request->numero2;

        if($request->numero2 == 0){
            $division->resultado = "No se puede dividir entre 0";
        } else {
            $division->resultado = $request->numero1 / $request->numero2;
        }

        $division->save();

        return $division;
    }

    public function cuadratica(Request $request){

        $cuadratica = new ResultadoCuadratica;

        $a = $request->a;
        $b = $request->b;
        $c = $request->c;

        $discriminante = ($b * $b) - (4 * $a * $c);

        if ($discriminante < 0) {
            $resultado = "No tiene solución real";
        } else {
            $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
            $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
            $resultado = "X1: $x1 , X2: $x2";
        }

        $cuadratica->a = $a;
        $cuadratica->b = $b;
        $cuadratica->c = $c;
        $cuadratica->resultado = $resultado;

        $cuadratica->save();

        return $cuadratica;
    }
}