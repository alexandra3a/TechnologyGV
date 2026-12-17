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

	public function store(Request $request)
    {
        $data = $request->validate([
            'cotizaciones_id' => ['required', 'integer', 'exists:cotizaciones,id'],
            'numero_orden_compra' => ['required', 'string', 'max:100'],
            'direccion_entrega' => ['required', 'string', 'max:500'],
            'archivo_orden_compra' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
        $savedFile = null;
        try {
            $order = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $request, &$savedFile) {
                $quotation = Cotizaciones::where('state', 1)->lockForUpdate()->findOrFail($data['cotizaciones_id']);
                if (OrdenVenta::where('cotizaciones_id', $quotation->id)->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cotizaciones_id' => 'Esta cotización ya tiene una orden de venta. Abra la orden existente.',
                    ]);
                }
                $lines = $quotation->ProductosActivos()->lockForUpdate()->get();
                if ($lines->isEmpty() || $lines->contains(fn ($line) => !$line->productos_id || $line->cantidad <= 0)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cotizaciones_id' => 'La cotización debe tener productos activos con cantidades mayores a cero.',
                    ]);
                }
                $approved = Estados::where('state', 1)->whereRaw("LOWER(TRIM(estado)) = 'aprobado'")->firstOrFail();
                $order = new OrdenVenta;
                $order->cotizaciones_id = $quotation->id;
                $order->numero_orden_compra = trim($data['numero_orden_compra']);
                $order->direccion_entrega = $data['direccion_entrega'];
                $order->estados_id = $approved->id;
                $order->state = 1;
                $order->created_by = $request->user()->id;
                $order->save();
                $directory = 'ordenescompras/'.$order->id;
                $file = $request->file('archivo_orden_compra');
                $filename = \Illuminate\Support\Str::uuid().'.'.$file->extension();
                $savedFile = public_path($directory.'/'.$filename);
                \Illuminate\Support\Facades\File::ensureDirectoryExists(public_path($directory));
                if (\Illuminate\Support\Facades\File::put($savedFile, $file->get()) === false) {
                    throw new \RuntimeException('Customer purchase order attachment could not be written.');
                }
                $order->archivo_orden_compra = $directory.'/'.$filename;
                $order->numero = str_pad($order->id, 6, '0', STR_PAD_LEFT);
                $order->save();
                foreach ($lines as $line) {
                    $source = new OrdenVentaProductos;
                    $source->orden_venta_id = $order->id;
                    $source->cotizacion_producto_id = $line->id;
                    $source->productos_id = $line->productos_id;
                    $source->costo_cotizacion = $line->costo;
                    $source->cantidad = $line->cantidad;
                    $source->state = 1;
                    $source->created_by = $request->user()->id;
                    $source->save();
                }
                $quotation->estados_id = $approved->id;
                $quotation->save();
                $quotation->Oportunidades()->update(['estados_id' => $approved->id]);
                return $order;
            });
        } catch (\Throwable $exception) {
            if ($savedFile) {
                try { \Illuminate\Support\Facades\File::delete($savedFile); }
                catch (\Throwable $cleanupError) { report($cleanupError); }
            }
            if ($exception instanceof \Illuminate\Validation\ValidationException ||
                $exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                throw $exception;
            }
            $reference = (string) \Illuminate\Support\Str::uuid();
            \Illuminate\Support\Facades\Log::error('No se pudo registrar la orden de venta.', [
                'reference' => $reference, 'cotizacion_id' => $data['cotizaciones_id'],
                'user_id' => $request->user()->id, 'exception' => $exception,
            ]);
            $state = $exception instanceof \Illuminate\Database\QueryException ? (string) $exception->getCode() : '';
            $message = match ($state) {
                '42703', '42P01', '42S22', '42S02' => 'La base de datos requiere una actualización del módulo de ventas. Solicita al administrador aplicar las migraciones pendientes.',
                '42501' => 'El usuario de base de datos no tiene permisos para registrar la orden. Solicita al administrador revisar los permisos del módulo de ventas.',
                '22001' => 'Un dato supera el tamaño permitido por la base de datos. Solicita al administrador revisar las columnas de la orden de venta.',
                default => $exception instanceof \Illuminate\Database\QueryException
                    ? 'La base de datos rechazó el registro de la orden. Solicita al administrador revisar el registro de errores.'
                    : 'No se pudo completar el registro o guardar el archivo de la OC. Solicita al administrador revisar el registro de errores y los permisos de almacenamiento.',
            };
            throw \Illuminate\Validation\ValidationException::withMessages([
                'orden_venta' => $message.' Referencia: '.$reference,
            ]);
        }
        return response()->json(['state' => 1, 'error' => '', 'orden_venta' => $order,
            'estado_aprobado_id' => $order->estados_id,
            'message' => 'Orden de venta registrada. Los productos ya están pendientes de compra.']);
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
        return view('ordencompra.pending');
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
