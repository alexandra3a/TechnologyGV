<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Personas;
use App\Models\Clientes;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class PersonasController extends Controller
{
    public function index(){
        $personas = Personas::where('state',1)->where('tipos_empresas_id',2)->get();
        return view('personas.index')->with('personas',$personas);
    }

    public function show(Request $request){
        $message='La persona fue registrada con éxito!!';
        $error='Error al registrar persona...';
        
        $persona= Personas::find($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'persona'=>$persona,'state'=>$state]);
    }

	public function store(Request $request){
        $message='El persona fue registrada con éxito!!';
        $error='Error al registrar persona...';
        
        $persona = new Personas;
        $persona->nombres = $request->nombres;
        $persona->apellidos = $request->apellidos;
        $persona->cargo = $request->cargo;
        $persona->correo = $request->correo;
        $persona->celular = $request->celular;
        $persona->telefono = $request->telefono;
        $persona->empresas_id = $request->empresas_id;
        $persona->state = 1;
        $persona->created_by = Auth::user()->id;
        $persona->save();
        
        $personas = Personas::where('state',1)->where('empresas_id',$request->empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'personas'=>$personas,'state'=>$state]);
	}

	public function update(Request $request){
        $message='El persona fue actualiza con éxito!!';
        $error='Error al actualizar persona...';

        $persona = Personas::find($request->id);
        $persona->nombres = $request->nombres;
        $persona->apellidos = $request->apellidos;
        $persona->cargo = $request->cargo;
        $persona->correo = $request->correo;
        $persona->celular = $request->celular;
        $persona->telefono = $request->telefono;
        $persona->empresas_id = $request->empresas_id;
        $persona->state = 1;
        $persona->updated_by = Auth::user()->id;
        $persona->save();

        $personas = Personas::where('state',1)->where('empresas_id',$request->empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'personas'=>$personas, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='El persona fue eliminada!!';
        $error='Error al eliminar persona...';

        $persona = Personas::find($request->id);
        $persona->delete();
        
        $personas = Personas::where('state',1)->where('empresas_id',$request->empresas_id)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'personas'=>$personas, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $Personas=Personas::where('razon_social','%'.$request->termino.'%')->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'Personas'=>$Personas, 'state'=>$state]);
    }
    
    public function list(Request $request){
        $message='';
        $error='';
        if (strpos($request->empresas_id, "-")) {
            $empresa_id = $request->empresas_id;
            $ruc_dni = explode("-",$empresa_id);
            //dd($ruc_dni[0]);            
            //$empresa = Clientes::where('ruc_dni',$ruc_dni[0])->select('id')->firstOrFail();
            //dd('estamos aqui ', ($empresa->id));
            $personas = Personas::where('state',1)->where('empresas_id',$ruc_dni[0])->get();
            //dd('estamos aqui ', ($personas));
        }else if($request->empresas_id==0){
            $personas = Personas::where('state',1)->get();
        }else if($request->empresas_id>0){
            $personas = Personas::where('state',1)->where('empresas_id',$request->empresas_id)->get();
        }
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'personas'=>$personas,'state'=>$state]);
    }
}