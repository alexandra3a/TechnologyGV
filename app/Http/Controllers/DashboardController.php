<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Exports\TableExport;

//use App\Models\TipoDocumento;
use Carbon\Carbon;
use Session;
use Excel;
use Auth;
use PDF;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
    public function vistaPrevia(Request $request){
        $pdf = PDF::loadView('vistaPrevia',[
            'content' => $request->content,
        ]);
		//
		return $pdf->stream('VistaPrevia.pdf');
    }

    public function dataTablaExcel(Request $request)
    {
        $datos = $request->reporte;
        $tipousuario = $request->tipousuario;
        session(['vdatos' => $datos]);
        session(['vtipousuario' => $tipousuario]);
    }

    public function tablaExcel(Request $request)
    {
        $datos = session('vdatos');
        $tipousuario = session('vtipousuario');
        $header = [
            'N°',
            'Mes/Año',
            'Capital (USD)',
            'Interés (USD)',
            'Acumulado (USD)',
            '% Cap. Inicial',
            '% Acumulado',
        ];
        if ($tipousuario=='comisionista') {
            array_push($header,'Comisión (USD)');
        }
        $reporte = new TableExport();
        $reporte->setHeader($header);
        $reporte->setTipoUsuario($tipousuario);
        $reporte->setReporte($datos);
        return Excel::download($reporte, 'SimuladorDeInversion.xlsx');
    }
}
