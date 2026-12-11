<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Clientes;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class ClientesController extends Controller
{
    public function index(Request $request){
        $clientes = \App\Support\ModuleListing::paginate(Clientes::where('state', 1)->where('tipos_empresas_id', 2), $request, ['razon_social','ruc_dni']);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($clientes, 'clientes.table-clientes', compact('clientes'));
        }
        
        return view('clientes.index')->with('clientes', $clientes);
    }

    public function show(Request $request){
        $message='El cliente fue registrada con éxito!!';
        $error='Error al registrar cliente...';
        
        $cliente= Clientes::find($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cliente'=>$cliente,'state'=>$state]);
    }

	public function store(Request $request){
        $message='El cliente fue registrada con éxito!!';
        $error='Error al registrar cliente...';
        
        $cliente = new Clientes;
        $cliente->razon_social = $request->razon_social;
        $cliente->ruc_dni = $request->ruc_dni;
        $cliente->direccion = $request->direccion;
        $cliente->correo = $request->correo;
        $cliente->celular = $request->celular;
        $cliente->telefono = $request->telefono;
        $cliente->tipos_empresas_id = $request->tipos_empresas_id;
        $cliente->state = 1;
        $cliente->created_by = Auth::user()->id;
        $cliente->save();
        
        $clientes = Clientes::where('state',1)->where('tipos_empresas_id',$request->tipos_empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'clientes'=>$clientes,'state'=>$state]);
	}

	public function update(Request $request){
        $message='El cliente fue actualiza con éxito!!';
        $error='Error al actualizar cliente...';

        $cliente = Clientes::find($request->id);
        $cliente->razon_social = $request->razon_social;
        $cliente->ruc_dni = $request->ruc_dni;
        $cliente->direccion = $request->direccion;
        $cliente->correo = $request->correo;
        $cliente->celular = $request->celular;
        $cliente->telefono = $request->telefono;
        $cliente->tipos_empresas_id = $request->tipos_empresas_id;
        $cliente->state = 1;
        $cliente->updated_by = Auth::user()->id;
        $cliente->save();

        $clientes = Clientes::where('state',1)->where('tipos_empresas_id',$request->tipos_empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'clientes'=>$clientes, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='El cliente fue eliminada!!';
        $error='Error al eliminar cliente...';

        $cliente = Clientes::find($request->id);
        $cliente->delete();
        
        $clientes = Clientes::where('state',1)->where('tipos_empresas_id',2)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'clientes'=>$clientes, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $termino = trim((string) $request->termino);
        $clientes = Clientes::searchClientes($termino);
        $state=1;
        if ($clientes->currentPage() > $clientes->lastPage()) {
            return response()->json(['state' => 1, 'page' => $clientes->lastPage()]);
        }
        $tabla = view('clientes.table-clientes', compact('clientes'))->render();
        $paginacion = $clientes->appends(['termino' => $termino])->links()->render();
        return response()->json(['message'=>$message, 'error'=>$error, 'clientes'=>$clientes, 'state'=>$state, 'tabla'=>$tabla, 'paginacion'=>$paginacion]);
    }
    
    public function list(){
        $message='';
        $error='';
        $clientes = Clientes::where('state',1)->where('tipos_empresas_id',2)->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'clientes'=>$clientes,'state'=>$state]);
    }
}
