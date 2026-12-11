<?php

namespace App\Clases;

class Fechas
{
    function getFechaLetras($fecha){
		$fechas = explode("-", $fecha);
        $dia=$fechas[2];
        $mes='mes';
        $anio=$fechas[0];
        if ($fechas[1]=='01') {
            $mes='Enero';
        }else{
            if ($fechas[1]=='02') {
                $mes='Febrero';
            }else{
                if ($fechas[1]=='03') {
                    $mes='Marzo';
                }else{
                    if ($fechas[1]==4) {
                        $mes='Abril';
                    }else{
                        if ($fechas[1]==5) {
                            $mes='Mayo';
                        }else{
                            if ($fechas[1]==6) {
                                $mes='Junio';
                            }else{
                                if ($fechas[1]==7) {
                                    $mes='Julio';
                                }else{
                                    if ($fechas[1]==8) {
                                        $mes='Agosto';
                                    }else{
                                        if ($fechas[1]==9) {
                                            $mes='Septiembre';
                                        }else{
                                            if ($fechas[1]==10) {
                                                $mes='Octubre';
                                            }else{
                                                if ($fechas[1]==11) {
                                                    $mes='Noviembre';
                                                }else{
                                                    $mes='Diciembre';
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return 'Lima, '.$dia.' de '.$mes.' de '.$anio;
	}

    public function getMesLetras($mes){
        $mes_letras="";
        switch ($mes) {
            case '1':
                $mes_letras='Enero';
                break;
            case '2':
                $mes_letras='Febrero';
                break;
            case '3':
                $mes_letras='Marzo';
                break;
            case '4':
                $mes_letras='Abril';
                break;
            case '5':
                $mes_letras='Mayo';
                break;
            case '6':
                $mes_letras='Junio';
                break;
            case '7':
                $mes_letras='Julio';
                break;
            case '8':
                $mes_letras='Agosto';
                break;
            case '9':
                $mes_letras='Septiembre';
                break;
            case '10':
                $mes_letras='Octubre';
                break;
            case '11':
                $mes_letras='Noviembre';
                break;
            case '12':
                $mes_letras='Diciembre';
                break;
            default:
                # code...
                break;
        }
        return $mes_letras;
    }
}
