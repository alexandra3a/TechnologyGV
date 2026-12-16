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
        
        return view('proveedores.index')->with('proveedores', $proveedores)->with('monedas', \App\Models\Monedas::where('state', 1)->get(['id', 'moneda']));
    }

    public function show(Request $request){
        $message='El proveedor fue registrado con éxito!!';
        $error='Error al registrar proveedor...';
        
        $proveedor= Proveedores::with('Cuentas.Moneda')->where('tipos_empresas_id', 1)->where('state', 1)->findOrFail($request->id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'proveedor'=>$proveedor,'state'=>$state]);
    }

	public function store(\App\Http\Requests\SupplierRequest $request)
    {
        $supplier = app(\App\Services\Suppliers::class)->save($request->validated(), $request->user()->id);
        return response()->json(['state' => 1, 'error' => '', 'proveedor' => $supplier, 'message' => 'Proveedor y cuentas bancarias registrados.']);
    }

    public function update(\App\Http\Requests\SupplierRequest $request)
    {
        $request->validate(['id' => ['required', 'integer', 'min:1']]);
        $supplier = app(\App\Services\Suppliers::class)->save($request->validated(), $request->user()->id, (int) $request->input('id'));
        return response()->json(['state' => 1, 'error' => '', 'proveedor' => $supplier, 'message' => 'Proveedor y cuentas bancarias actualizados.']);
    }

    public function purchaseData($id, Request $request)
    {
        $data = $request->validate(['moneda_id' => ['nullable', 'integer', 'min:1']]);
        $supplier = Proveedores::where('tipos_empresas_id', 1)->where('state', 1)->findOrFail($id);
        $accounts = isset($data['moneda_id'])
            ? $supplier->Cuentas()->where('moneda_id', $data['moneda_id'])->get(['id', 'moneda_id', 'banco', 'numero_cuenta', 'cci'])
            : collect();
        return response()->json(['state' => 1, 'cuentas' => $accounts,
            'contactos' => $supplier->Contactos()->get(['id', 'nombres', 'apellidos'])->map(fn ($person) => [
                'id' => $person->id, 'nombre' => trim($person->nombres.' '.$person->apellidos),
            ])]);
    }

    public function delete(Request $request){
        $message='El proveedor fue eliminada!!';
        $error='Error al eliminar proveedor...';

        $proveedor = Proveedores::with('Cuentas.Moneda')->where('tipos_empresas_id', 1)->where('state', 1)->findOrFail($request->id);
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
