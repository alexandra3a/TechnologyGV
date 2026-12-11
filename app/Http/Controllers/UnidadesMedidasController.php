<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UnidadesMedidas;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class UnidadesMedidasController extends Controller
{
    public function index(Request $request){
        $unidadesmedidas = \App\Support\ModuleListing::paginate(UnidadesMedidas::where('state', 1), $request, ['unidad_medida','abreviatura']);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($unidadesmedidas, 'unidadesmedidas.table-listing', compact('unidadesmedidas'));
        }
        
        return view('unidadesmedidas.index')->with('unidadesmedidas', $unidadesmedidas);
    }

    public function show(Request $request){
        $message='La unidadmedida fue registrada con éxito!!';
        $error='Error al registrar unidadmedida...';
        
        $unidadmedida= UnidadesMedidas::find($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'unidadmedida'=>$unidadmedida,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La unidadmedida fue registrada con éxito!!';
        $error='Error al registrar unidadmedida...';
        
        $unidadmedida= new UnidadesMedidas;
        $unidadmedida->unidad_medida = $request->unidad_medida;
        $unidadmedida->abreviatura = $request->abreviatura;
        $unidadmedida->state = 1;
        $unidadmedida->created_by = Auth::user()->id;
        $unidadmedida->save();
        
        $unidadesmedidas=UnidadesMedidas::where('state',1)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'unidadesmedidas'=>$unidadesmedidas,'state'=>$state]);
	}

	public function update(Request $request){
        $message='La unidadmedida fue actualiza con éxito!!';
        $error='Error al actualizar unidadmedida...';

        $unidadmedida = UnidadesMedidas::find($request->id);
        $unidadmedida->unidad_medida = $request->unidad_medida;
        $unidadmedida->abreviatura = $request->abreviatura;
        $unidadmedida->state = 1;
        $unidadmedida->updated_by = Auth::user()->id;
        $unidadmedida->save();

        $unidadesmedidas=UnidadesMedidas::where('state',1)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'unidadesmedidas'=>$unidadesmedidas, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='La unidadmedida fue eliminada!!';
        $error='Error al eliminar unidadmedida...';

        $unidadmedida = UnidadesMedidas::find($request->id);
        $unidadmedida->delete();
        
        $unidadesmedidas = UnidadesMedidas::where('state',1)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'unidadesmedidas'=>$unidadesmedidas, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $unidadesmedidas=unidadesMedidas::where('unidadmedida',$request->unidadmedida)->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'unidadesmedidas'=>$unidadesmedidas, 'state'=>$state]);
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
