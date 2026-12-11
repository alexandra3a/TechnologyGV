<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Proveedores;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class ProveedoresController extends Controller
{
    public function index(Request $request){
        $proveedores = \App\Support\ModuleListing::paginate(Proveedores::where('state', 1)->where('tipos_empresas_id', 1), $request, ['razon_social','ruc_dni']);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($proveedores, 'proveedores.table-listing', compact('proveedores'));
        }
        
        return view('proveedores.index')->with('proveedores', $proveedores);
    }

    public function show(Request $request){
        $message='El proveedor fue registrado con éxito!!';
        $error='Error al registrar proveedor...';
        
        $proveedor= Proveedores::find($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'proveedor'=>$proveedor,'state'=>$state]);
    }

	public function store(Request $request){
        $message='El proveedor fue registrada con éxito!!';
        $error='Error al registrar proveedor...';
        
        $proveedor = new Proveedores;
        $proveedor->razon_social = $request->razon_social;
        $proveedor->ruc_dni = $request->ruc_dni;
        $proveedor->direccion = $request->direccion;
        $proveedor->correo = $request->correo;
        $proveedor->celular = $request->celular;
        $proveedor->telefono = $request->telefono;
        $proveedor->tipos_empresas_id = $request->tipos_empresas_id;
        $proveedor->state = 1;
        $proveedor->created_by = Auth::user()->id;
        $proveedor->save();
        
        $proveedores = Proveedores::where('state',1)->where('tipos_empresas_id',$request->tipos_empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'proveedores'=>$proveedores,'state'=>$state]);
	}

	public function update(Request $request){
        $message='El proveedor fue actualiza con éxito!!';
        $error='Error al actualizar proveedor...';

        $proveedor = Proveedores::find($request->id);
        $proveedor->razon_social = $request->razon_social;
        $proveedor->ruc_dni = $request->ruc_dni;
        $proveedor->direccion = $request->direccion;
        $proveedor->correo = $request->correo;
        $proveedor->celular = $request->celular;
        $proveedor->telefono = $request->telefono;
        $proveedor->tipos_empresas_id = $request->tipos_empresas_id;
        $proveedor->state = 1;
        $proveedor->updated_by = Auth::user()->id;
        $proveedor->save();

        $proveedores = Proveedores::where('state',1)->where('tipos_empresas_id',$request->tipos_empresas_id)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'proveedores'=>$proveedores, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='El proveedor fue eliminada!!';
        $error='Error al eliminar proveedor...';

        $proveedor = Proveedores::find($request->id);
        $proveedor->delete();
        
        $proveedores = Proveedores::where('state',1)->where('tipos_empresas_id',1)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'proveedores'=>$proveedores, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $proveedores=Proveedores::where('razon_social','%'.$request->termino.'%')->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'proveedores'=>$proveedores, 'state'=>$state]);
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
