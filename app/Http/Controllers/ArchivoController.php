<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Archivos;
use App\Models\Personas;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class ArchivoController extends Controller
{
    public function index(){
		
    }

	public function store(Request $request){
		//$this->validate($request,['archivo' => 'required|mimes:xml,png,gif,jpeg,jpg,xlsx,xls,docx,doc,pdf,xls,tiff,tif,XML']);
        //$input = $request->all();
		$ruta = null;
		$extension = null;
        if ($archivo = $request->file('archivo')) {
            $destinationPath = 'archivos/'.$request->personas_id.'/';
            $profileArchivo = $request->personas_id.'_'.uniqid().'_'.$archivo->getClientOriginalName();//. "." . $archivo->getClientOriginalExtension();
            $extension = $archivo->getClientOriginalExtension();
			//dd($extension);
			//if(in_array($extension,['png','gif','jpeg','jpg'])){
			//	$archivo->resize(172,129);
			//}
			$archivo->move($destinationPath, $profileArchivo);
            $ruta = $destinationPath.''.$profileArchivo;
			//$tipo_mime = $archivo->get_resource_type();
			$newarchivo = new Archivos;
			$newarchivo->archivo = "$ruta";
			$newarchivo->personas_id =  $request->personas_id;
			$newarchivo->titulo = $request->titulo;
			$newarchivo->tipoarchivo_id = $request->tipoarchivo_id;
			$newarchivo->ext = $extension;
			$newarchivo->state = 1;
			$newarchivo->created_by = Auth::user()->id;
			$newarchivo->save();

			//$archivos = Archivos::where('personas_id',$request->personas_id)->where('state',1)->get();
			return response()->json(['message'=>'Archivo registrado', 'error'=>'', 'archivo'=>$newarchivo,'state'=>1]);
        }

		return response()->json(['message'=>'Error al cargar archivo', 'error'=>'', 'archivo'=>null,'state'=>0]);
	}

	public function update(Request $request){
		$archivo = Archivos::find($request->archivo_id);
		$archivo->titulo = $request->titulo;
		if($request->tipoarchivo_id!=0){
			$archivo->tipoarchivo_id = $request->tipoarchivo_id;
		}
		$archivo->updated_by = Auth::user()->id;
        $archivo->save();
		return response()->json(['message'=>'El titulo del archivo fue actualizado!!', 'error'=>'', 'archivo'=>$archivo, 'state'=>1]);
	}

	public function delete(Request $request){
		$archivo = Archivos::find($request->archivo_id);
		$message="";
		$error="";
		$state=null;
		if (unlink($archivo->archivo)) {
			$archivo->delete();
			$message="El archivo seleccionado ".$archivo->titulo.", fue eliminado.";
			$state=1;
		} else {
			$error="El archivo no pudo ser eliminado.";
			$state=0;
		}
		return response()->json(['message'=>$message, 'error'=>$error, 'archivo'=>$archivo, 'state'=>$state]);
	}

	public function archivosPersona(){
		$message="listado de archivos de persona ".$request->personas_id;
		$error="";
		$archivos = Archivos::where('personas_id',$request->personas_id)->where('state',1)->get();
        return response()->json(['message'=>$message, 'error'=>$error, 'archivos'=>$archivos]);
	}
}
