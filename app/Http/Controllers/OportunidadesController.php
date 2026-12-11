<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Oportunidades;
use App\Models\FormasPago;
use App\Models\Cotizaciones;
use App\Models\Productos;
use App\Models\Personas;
use App\Models\Clientes;
use App\Models\Monedas;
use App\Models\User;


use Carbon\Carbon;
use Session;
//use User;
use Auth;
use Mail;
use PDF;

class OportunidadesController extends Controller
{
    /*public function index(){
        $oportunidades = Oportunidades::getOportunidades();
        $oportunidades = collect($oportunidades);
        
        $oportunidades = Oportunidades::where('state',1)->limit(100)->get();
        $monedas=Monedas::where('state',1)->get();
        $clientes=Clientes::where('tipos_empresas_id',2)->where('state',1)->get();
        $contactos=Personas::where('state',1)->get();
        //dd(collect($oportunidades));
        return view('oportunidades.index',compact('oportunidades','clientes','contactos','monedas'));
    }*/
    
    public function index(Request $request)
    {
        $search = $request->input('search');
        $oportunidades = Oportunidades::searchOportunidades($search);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($oportunidades, 'oportunidades.table-listing', compact('oportunidades'));
        }
        $monedas = Monedas::where('state', 1)->get();
        $clientes = Clientes::where('tipos_empresas_id', 2)->where('state', 1)->get();
        $contactos = Personas::where('state', 1)->get();
    
        return view('oportunidades.index', compact('oportunidades', 'clientes', 'contactos', 'monedas'));
    }


    public function show(Request $request){
        $message='La oportunidad fue registrada con éxito!!';
        $error='Error al registrar oportunidad...';

        $oportunidad= Oportunidades::find($request->id);
        $monedas=Monedas::where('state',1)->get();
        $contactos=Personas::where('empresas_id',$oportunidad->clientes_id)->where('state',1)->get();
        $clientes=Clientes::where('tipos_empresas_id',2)->where('state',1)->get();
        $cotizaciones=Cotizaciones::where('oportunidades_id',$request->id)->where('state',1)->get();
        $productos=Productos::where('state',1)->get();
        $formaspago=FormasPago::where('state',1)->get();
        $ejecutivas=User::where('tipos_usuarios_id',2)->where('state',1)->get();

        $state=1;
        
        return view('oportunidades.detail', compact('oportunidad','monedas','contactos','clientes','cotizaciones','productos','formaspago','ejecutivas'));
        //return response()->json(['message'=>$message, 'error'=>$error, 'oportunidad'=>$oportunidad,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La oportunidad fue registrada con éxito!!';
        $error='Error al registrar oportunidad...';
        $moneda =explode("-", $request->monedas_id);
        //$monedas = Monedas::where('moneda',$moneda[0])->select('id')->get();
        $empresa = explode("-", $request->clientes_id);
        //$clientes = Clientes::where('ruc_dni',$empresa[0])->select('id')->get();
        $contacto = explode("-", $request->contactos_id);
        //$contactos = $contacto[0];
        $oportunidad= new Oportunidades;
        $oportunidad->clientes_id = $empresa[0];
        $oportunidad->contactos_id = $contacto[0];
        $oportunidad->descripcion = $request->descripcion;
        $oportunidad->monedas_id = $moneda[0];
        $oportunidad->formas_pago_id = 1;
        $oportunidad->estados_id = 1;
        $oportunidad->state = 1;
        $oportunidad->created_by = Auth::user()->id;
        $oportunidad->save();
        
        $oportunidades = Oportunidades::getOportunidades();
        $oportunidades = collect($oportunidades);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades,'state'=>$state]);
	}

	public function update(Request $request){
        $message='La oportunidad fue actualiza con éxito!!';
        $error='Error al actualizar oportunidad...';

        $moneda =explode("-", $request->monedas_id);
        $empresa = explode("-", $request->clientes_id);
        $contacto = explode("-", $request->contactos_id);
        $oportunidad= new Oportunidades;
        $oportunidad->clientes_id = $empresa[0];
        $oportunidad->contactos_id = $contacto[0];
        $oportunidad->descripcion = $request->descripcion;
        $oportunidad->monedas_id = $moneda[0];
        $oportunidad->formas_pago_id = 1;
        $oportunidad->estados_id = 1;
        $oportunidad->state = 1;
        $oportunidad->created_by = Auth::user()->id;
        $oportunidad->save();
        
        $oportunidades = Oportunidades::getOportunidades();
        $oportunidades = collect($oportunidades);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='La oportunidad fue eliminada!!';
        $error='Error al eliminar oportunidad...';

        $oportunidad = Oportunidades::find($request->id);
        $oportunidad->delete();
        
        $oportunidades = Oportunidades::getOportunidades();
        $oportunidades = collect($oportunidades);
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $oportunidades=Oportunidades::searchOportunidades($request->oportunidad);
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
    }
    
    public function list(){
        $message='';
        $error='';
        $resultado='';
        $listado='';
        $state='';
        return response()->json(['message'=>$message, 'error'=>$error, 'listado'=>$listado,'resultado'=>$resultado,'state'=>$state]);
    }
}
