<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Marcas;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class MarcasController extends Controller
{
    public function index(Request $request){
        $marcas = \App\Support\ModuleListing::paginate(Marcas::where('state', 1), $request, ['marca','descripcion']);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($marcas, 'marcas.table-listing', compact('marcas'));
        }
        
        return view('marcas.index')->with('marcas', $marcas);
    }

    public function show(Request $request){
        $message='La marca fue registrada con éxito!!';
        $error='Error al registrar marca...';
        
        $marca= Marcas::find($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'marca'=>$marca,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La marca fue registrada con éxito!!';
        $error='Error al registrar marca...';
        
        $marca= new Marcas;
        $marca->marca = $request->marca;
        $marca->descripcion = $request->descripcion;
        $marca->state = 1;
        $marca->created_by = Auth::user()->id;
        $marca->save();
        
        $marcas=Marcas::where('state',1)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'marcas'=>$marcas,'state'=>$state]);
	}

	public function update(Request $request){
        $message='La marca fue actualiza con éxito!!';
        $error='Error al actualizar marca...';

        $marca = Marcas::find($request->id);
        $marca->marca = $request->marca;
        $marca->descripcion = $request->descripcion;
        $marca->state = 1;
        $marca->updated_by = Auth::user()->id;
        $marca->save();

        $marcas=Marcas::where('state',1)->get();
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'marcas'=>$marcas, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='La marca fue eliminada!!';
        $error='Error al eliminar marca...';

        $marca = Marcas::find($request->id);
        $marca->delete();
        
        $marcas = Marcas::where('state',1)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'marcas'=>$marcas, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $marcas=Marcas::where('marca',$request->marca)->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'marcas'=>$marcas, 'state'=>$state]);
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
