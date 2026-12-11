<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Marcas;
use App\Models\Productos;
use Session;
use User;
use Auth;
use Mail;
use PDF;
//use Carbon;

class ProductosController extends Controller
{
        public function index(Request $request){
        $productos = \App\Support\ModuleListing::paginate(Productos::where('state', 1), $request, ['producto','numero_parte','descripcion']);
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($productos, 'productos.table-listing', compact('productos'));
        }
        $marcas = Marcas::where('state', 1)->get();
        return view('productos.index')->with('productos', $productos)->with('marcas', $marcas);
    }

        public function show(Request $request){
                $message='La producto fue registrada con éxito!!';
                $error='Error al registrar producto...';
                
                $producto= Productos::find($request->id);
                $state=1;
                
                return response()->json(['message'=>$message, 'error'=>$error, 'producto'=>$producto,'state'=>$state]);
        }

        public function store(Request $request){
                $message='La producto fue registrada con éxito!!';
                $error='Error al registrar producto...';
                
                $producto= new Productos;
                $producto->producto = $request->producto;
                $producto->descripcion = $request->descripcion;
                $producto->numero_parte = $request->numero_parte;
                $producto->unidades_medidas_id = $request->unidades_medidas_id;
                $producto->marcas_id = $request->marcas_id;
                $producto->state = 1;
                $producto->created_by = Auth::user()->id;
                $producto->save();
                
                $productos=Productos::where('state',1)->get();
                $state=1;
                
                return response()->json(['message'=>$message, 'error'=>$error, 'productos'=>$productos,'state'=>$state]);
        }

        public function update(Request $request){
                $message='La producto fue actualiza con éxito!!';
                $error='Error al actualizar producto...';

                $producto = Productos::find($request->id);
                $producto->producto = $request->producto;
                $producto->numero_parte = $request->numero_parte;
                $producto->descripcion = $request->descripcion;
                $producto->state = 1;
                $producto->updated_by = Auth::user()->id;
                $producto->save();

                $productos=Productos::where('state',1)->get();
                $state=1;
                
                return response()->json(['message'=>$message, 'error'=>$error, 'productos'=>$productos, 'state'=>$state]);
        }

        public function delete(Request $request){
                $message='La producto fue eliminada!!';
                $error='Error al eliminar producto...';

                $producto = Productos::find($request->id);
                $producto->delete();
                
                $productos = Productos::where('state',1)->get();
                $state=1;

                return response()->json(['message'=>$message, 'error'=>$error, 'productos'=>$productos, 'state'=>$state]);
        }
        
        public function search(Request $request){
                $message='';
                $error='';
                $buscar='%'.$request->producto.'%';
                $operator = Productos::query()->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                $productos = Productos::where('state', 1)->where(function ($query) use ($buscar, $operator) {
                    $query->where('producto', $operator, $buscar)->orWhere('numero_parte', $operator, $buscar);
                })->orderByDesc('id')->get();//->orWhere('descripcion','like',$buscar)
                $state=1;
                return response()->json(['message'=>$message, 'error'=>$error, 'productos'=>$productos,'state'=>$state]);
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