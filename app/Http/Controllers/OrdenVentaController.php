<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Mail\EnviarCotizacionMail;
use App\Mail\enviarcotizacion;

use App\Clases\Fechas;

use App\Models\CotizacionesProductos;
use App\Models\OrdenVentaProductos;
use App\Models\Oportunidades;
use App\Models\Cotizaciones;
use App\Models\Proveedores;
use App\Models\OrdenCompra;
use App\Models\FormasPago;
use App\Models\OrdenVenta;
use App\Models\Secuencia;
use App\Models\Productos;
use App\Models\Personas;
use App\Models\Clientes;
use App\Models\Monedas;
use App\Models\Estados;
use App\Models\User;

use Carbon\Carbon;
use Session;
//use User;
use Auth;
use Mail;
use PDF;

class OrdenVentaController extends Controller
{
    public function index(Request $request){
        $query = OrdenVenta::with(['Cotizaciones.Oportunidades.Clientes', 'Estados'])->where('state', 1);
        $term = trim((string) $request->input('search', $request->input('termino', '')));
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($filter) use ($term, $operator) {
                $filter->where('numero_orden_compra', $operator, '%'.$term.'%')
                    ->orWhereHas('Cotizaciones.Oportunidades.Clientes', function ($client) use ($term, $operator) {
                        $client->where('razon_social', $operator, '%'.$term.'%');
                    })
                    ->orWhereHas('Cotizaciones.Oportunidades', function ($opportunity) use ($term, $operator) {
                        $opportunity->where('descripcion', $operator, '%'.$term.'%');
                    });
                if (ctype_digit($term)) {
                    $filter->orWhere('id', (int) $term)->orWhere('cotizaciones_id', (int) $term);
                }
            });
        }
        $orden_venta = \App\Support\OrderListings::paginate($query, $request);
        if ($request->ajax() || $request->isMethod('post')) {
            return \App\Support\ModuleListing::response($orden_venta, 'ordenventa.table-orden-venta', compact('orden_venta'));
        }
        $monedas = Monedas::where('state', 1)->get();
        $proveedores = Proveedores::where('state', 1)->where('tipos_empresas_id', 1)->get();
        $estados = Estados::where('state', 1)->get();
        return view('ordenventa.index',compact('orden_venta','proveedores','monedas','estados'));
    }

    public function show($id,Request $request){
        $message='Orden Venta N° '.$id;
        $error='Error al registrar orden venta...';

        $orden_venta = OrdenVenta::with('Cotizaciones.Oportunidades')->where('state', 1)->findOrFail($id);
        $oportunidad = $orden_venta->Cotizaciones?->Oportunidades;
        abort_unless($oportunidad, 404, 'La orden no tiene una cotización vinculada.');
        $cotizacion = collect([$orden_venta->Cotizaciones]);
        $clientes=Clientes::where('tipos_empresas_id',2)->where('state',1)->get();
        $contactos=Personas::where('empresas_id',$oportunidad->clientes_id)->where('state',1)->get();
        $monedas=Monedas::where('state',1)->get();
        $formaspago=FormasPago::where('state',1)->get();
        $estados=Estados::where('state',1)->get();
        $productos=Productos::where('state',1)->get();
        $ejecutivas=User::where('tipos_usuarios_id',2)->where('state',1)->get();
        $cotizacionproductos=CotizacionesProductos::where('cotizaciones_id',$orden_venta->cotizaciones_id)->where('state',1)->get();

        $state=1;
        
        return view('ordenventa.detail', compact('id','orden_venta','oportunidad','cotizacion','clientes','contactos','monedas','estados','productos','cotizacionproductos','formaspago','ejecutivas'));
        //return response()->json(['message'=>$message, 'error'=>$error, 'oportunidad'=>$oportunidad,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La orden de venta fue creada con éxito!!';
        $error='Error al crear Orden venta...';
        $cotizacion_id = $request->cotizaciones_id;
        $orden_venta = null;
        if ($archivo = $request->file('archivo_orden_compra')) {
            
            $new_orden_venta = OrdenVenta::where('cotizaciones_id',$cotizacion_id)->first();
            if(empty($new_orden_venta)==true){
                $new_orden_venta = new OrdenVenta;
            }
                $new_orden_venta->cotizaciones_id=$cotizacion_id;
                $new_orden_venta->numero_orden_compra = $request->numero_orden_compra;
                $new_orden_venta->direccion_entrega = $request->direccion_entrega;
                $new_orden_venta->estados_id=1;
                $new_orden_venta->save();

                $destinationPath = 'ordenescompras/'.$new_orden_venta->id.'/';
                $extension = $archivo->getClientOriginalExtension();
                $tituloarchivo = "orden_compra_nro_".$request->numero_orden_compra;
                $profileArchivo = $tituloarchivo.'_'.uniqid().'.'. $archivo->getClientOriginalExtension(); //$titulovoucher.'.'.$extension; //$request->persona_id.'_'.uniqid().'_'.$archivo->getClientOriginalName() //. "." . $archivo->getClientOriginalExtension();
                $archivo->move('public/'.$destinationPath, $profileArchivo);
                $ruta = $destinationPath.''.$profileArchivo;

                $orden_venta = OrdenVenta::find($new_orden_venta->id);
                $orden_venta->archivo_orden_compra = "$ruta";
                $orden_venta->state = 1;
                $orden_venta->created_by = Auth::user()->id;
                $orden_venta->save();

                $cotizacion_productos = CotizacionesProductos::where('cotizaciones_id',$cotizacion_id)->get();
                foreach($cotizacion_productos as $cp){
                    $orden_productos = OrdenVentaProductos::where('orden_venta_id',$orden_venta->id)->where('productos_id',$cp->productos_id)->first();
                    if(empty($orden_productos)==true){
                        $orden_productos = new OrdenVentaProductos;
                    }
                    $orden_productos->orden_venta_id = $orden_venta->id;
                    $orden_productos->productos_id = $cp->productos_id;
                    $orden_productos->costo_cotizacion = $cp->costo;
                    $orden_productos->cantidad = $cp->cantidad;
                    $orden_productos->state = 1;
                    $orden_productos->created_by = Auth::user()->id;
                    $orden_productos->save();
                }

                $cotizacion = Cotizaciones::find($cotizacion_id);
                $cotizacion->estados_id = 5;
                $cotizacion->save();

            

            $state=1;
        }
        return response()->json(['message'=>$message, 'error'=>$error, 'orden_venta'=>$orden_venta, 'state'=>$state]);
	}

    public function search(Request $request){
        return $this->index($request);
    }

	public function update(Request $request){
        $message='La orden de venta fue creada con éxito!!';
        $error='Error al crear Orden venta...';
        $data = $request->validate([
            'orden_venta_id' => ['required', 'integer'],
            'estados_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('estados', 'id')->where('state', 1)],
        ]);
        $orden_venta_id = $data['orden_venta_id'];
        
        $orden_venta = OrdenVenta::where('state', 1)->findOrFail($orden_venta_id);
        $orden_venta->estados_id=$request->estados_id;
        $orden_venta->save();

        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'orden_venta'=>$orden_venta, 'state'=>$state]);
	}

	public function form(Request $request){
        $cotizacion_id = $request->cotizacion_id;
        $orden_venta = OrdenVenta::where('cotizaciones_id',$cotizacion_id)->first();
		$view = view('ordenventa.form',compact('cotizacion_id'))->render();
        if(empty($orden_venta)==false){
		    $view = view('ordenventa.ordenventacompra',compact('orden_venta'))->render();
        }
		return response()->json(['message'=>'Formulario de orden de venta', 'error'=>'', 'view'=>$view, 'ordenventa'=>$orden_venta,'state'=>1]);
    }

    public function list(Request $request){
        $cotizacion_id = $request->cotizacion_id;
        $orden_venta = OrdenVenta::whereNull('orden_compra_id')->get();
		$view = view('ordenventa.form',compact('cotizacion_id'))->render();
        if(empty($orden_venta)==false){
		    $view = view('ordenventa.ordenventacompra',compact('orden_venta'))->render();
        }
		return response()->json(['message'=>'Formulario de orden de venta', 'error'=>'', 'view'=>$view, 'ordenventa'=>$orden_venta,'state'=>1]);
    }
    
    public function listProductosComprar(){
        return redirect()->route('ordencompra.create');
    }

    public function preview($id, Request $request){

        $orden_venta = OrdenVenta::with('Cotizaciones.Oportunidades')->where('state', 1)->findOrFail($id);
        $cotizacion = $orden_venta->Cotizaciones;
        $oportunidad = $cotizacion?->Oportunidades;
        abort_unless($oportunidad, 404, 'La orden no tiene una cotización vinculada.');
        $fechacotizacion = Carbon::parse($cotizacion->created_at)->format('Y-m-d');
        $fechas = new Fechas;
        $fecha = $fechas->getFechaLetras($fechacotizacion);
        $numero = str_pad($orden_venta->id,6,"0",STR_PAD_LEFT);
        $productos = CotizacionesProductos::where('cotizaciones_id', $cotizacion->id)->where('state', 1)->with('Productos')->get();
        $ejecutiva = User::find($oportunidad->ejecutiva_ventas_id);
        $titulo ="ORDEN VENTA N° ".$numero;
        $horario ="Horario de atención: De Lunes a Viernes de 9am a 7pm y Sábado de 9am a 1pm.";
        $piepagina = $horario;
        $contenido = "<p>
                        Precios no Incluyen IGV <br>
                        Forma de Pago FACTURA 30 DIAS <br>
                        Validez de la Cotizacion: 05 dias o agotar Stock <br>
                        Ctas Bancos: BCP USD 194-9746079-1-50 / BCP SOLES 194-9850492-0-17
                    </p><br><p>De tener alguna consulta, comunicarse con: <br>".Auth::user()->name."<br>".Auth::user()->email."<br>".Auth::user()->celular."</p>";
        $pdf = PDF::loadView('ordenventa.preview',compact('orden_venta','oportunidad','cotizacion','fecha','numero','productos','titulo','contenido','horario','piepagina','ejecutiva'));
        $pdf->getDomPDF()->set_option("enable_php", true);

        return $pdf->stream('ORDEN VENTA N° '.$id.' - '.$oportunidad->Clientes->razon_social.'  '.Carbon::now()->format('d-m-Y').'.pdf');
    }
    
}
