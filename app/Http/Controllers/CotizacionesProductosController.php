<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Clases\Fechas;

use App\Models\CotizacionesProductos;
use App\Models\Oportunidades;
use App\Models\Cotizaciones;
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

class CotizacionesProductosController extends Controller
{
    public function index(){
        
    }

    public function show(Request $request){
        $message='La oportunidad fue registrada con éxito!!';
        $error='Error al registrar oportunidad...';

        $cotizacionesproductos = Cotizaciones::findOrFail($request->cotizaciones_id)->ProductosActivos;
        $productos=Productos::where('state',1)->get();

        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'productos'=>$productos, 'cotizacionesproductos'=>$cotizacionesproductos, 'state'=>$state]);
    }

	public function store(Request $request){
        $message='El producto fue agregado a la cotización con éxito!!';
        $error='Error al agregar producto a cotización...';
        
        if (empty($request->cotizaciones_id) || empty($request->productos_id)) {
            return response()->json([
                'message' => '',
                'error' => 'Debe seleccionar una cotizacion y un producto valido.',
                'state' => 0,
            ], 422);
        }

        $producto = Productos::find($request->productos_id);
        if (!$producto) {
            return response()->json([
                'message' => '',
                'error' => 'El producto seleccionado no existe o no esta disponible.',
                'state' => 0,
            ], 422);
        }

        $cotizacionproducto = new CotizacionesProductos;
        $cotizacionproducto->cotizaciones_id = $request->cotizaciones_id;
        $cotizacionproducto->productos_id = $request->productos_id;
        $cotizacionproducto->descripcion_producto = $producto->producto;
        $cotizacionproducto->state = 1;
        $cotizacionproducto->created_by = Auth::user()->id;
        //$cotizacionproducto->created_at = Carbon::now();
        $cotizacionproducto->save();
        
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacionproducto'=>$cotizacionproducto, 'state'=>$state]);
	}

    public function edit(Request $request){
        $message='La oportunidad fue registrada con éxito!!';
        $error='Error al registrar oportunidad...';

        $cotizacionproducto= CotizacionesProductos::find($request->cotizacionesproductos_id);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacionproducto'=>$cotizacionproducto, 'state'=>$state]);
    }

	public function update(Request $request){
        $message='El registro del producto fue actualiza con éxito!!';
        $error='Error al actualizar producto...';

        $data = $request->validate([
            'cotizacionesproducto_id' => ['required', 'integer'],
            'cotizaciones_id' => ['required', 'integer'],
            'descripcion_producto' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'stock' => ['nullable', 'string', 'max:255'],
            'cantidad' => ['nullable', 'numeric', 'min:0'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'margen' => ['nullable', 'numeric'],
            'proveedores_id' => ['sometimes', 'nullable', 'integer', \Illuminate\Validation\Rule::exists('empresas', 'id')->where('tipos_empresas_id', 1)->where('state', 1)],
        ]);

        $cotizacion = CotizacionesProductos::where('id', $data['cotizacionesproducto_id'])
            ->where('cotizaciones_id', $data['cotizaciones_id'])
            ->where('state', 1)
            ->firstOrFail();
        $cantidad = (float) ($data['cantidad'] ?? 0);
        $stock = $data['stock'] ?? null;
        $costo = (float) ($data['costo'] ?? 0);
        $margen = (float) ($data['margen'] ?? 0);
        $precio = round(($costo+($costo*$margen/100)),5);
        $importe_sub = round(($cantidad*$precio),2);
        $igv=18;
        $importe_igv = round(($importe_sub*$igv/100),2);
        $importe_total = round(($importe_sub+$importe_igv),2);
        $cotizacion->cantidad = $cantidad;
        $cotizacion->stock = $stock;
        if (array_key_exists('descripcion_producto', $data)) $cotizacion->descripcion_producto = $data['descripcion_producto'];
        $cotizacion->costo = $costo;
        if (array_key_exists('proveedores_id', $data)) $cotizacion->proveedores_id = $data['proveedores_id'];
        $cotizacion->margen_ganancia = $margen;
        $cotizacion->precio = $precio;
        $cotizacion->importe_subtotal = $importe_sub;
        $cotizacion->importe_igv = $importe_igv;
        $cotizacion->importe_total = $importe_total;
        $cotizacion->state = 1;
        $cotizacion->created_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();

        $this->recalcularMonto($data['cotizaciones_id']);

        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacionproducto'=>$cotizacion, 'state'=>$state]);
	}

    public function recalcularMonto($cotizaciones_id){//,$cotizacionesproductos
        $montototal = 0.00;
        $montosubtotal = 0.00;
        $montoigv = 0.00;

        $cotizacionesproductos=CotizacionesProductos::where('cotizaciones_id',$cotizaciones_id)->where('state',1)->get();
        foreach($cotizacionesproductos as $cp){
            $montototal = round($montototal + $cp->importe_total,2);
            $montosubtotal = round(($montosubtotal + $cp->importe_subtotal),2);
            $montoigv = round(($montoigv + $cp->importe_igv),2);
        }

        $cotizacion = Cotizaciones::find($cotizaciones_id);
        $oportunidad = $cotizacion ? Oportunidades::find($cotizacion->oportunidades_id) : null;
        if (!$oportunidad) {
            return;
        }
        $oportunidad->monto_total = round($montototal,2);
        $oportunidad->monto_subtotal = round($montosubtotal,2);
        $oportunidad->monto_igv = round($montoigv,2);
        $oportunidad->save();
    }

    public function coment(Request $request){
        $message='El registro del producto fue actualiza con éxito!!';
        $error='Error al actualizar producto...';

        $request->validate(['id' => 'required|integer', 'cotizaciones_id' => 'required|integer', 'comentario' => 'nullable|string|max:5000']);
        $cotizacion = CotizacionesProductos::where('cotizaciones_id', $request->cotizaciones_id)->where('state', 1)->findOrFail($request->id);
        $cotizacion->comentario = $request->comentario;
        $cotizacion->state = 1;
        $cotizacion->updated_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();

        $cotizacionesproductos = $cotizacion->Cotizaciones->ProductosActivos;
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacionproducto'=>$cotizacion, 'cotizacionesproductos'=>$cotizacionesproductos, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='La oportunidad fue eliminada!!';
        $error='Error al eliminar oportunidad...';

        $request->validate(['id' => 'required|integer', 'cotizaciones_id' => 'required|integer']);
        $cotizacionproducto = CotizacionesProductos::where('cotizaciones_id', $request->cotizaciones_id)->where('state', 1)->findOrFail($request->id);
        $cotizacionproducto->delete();

        $this->recalcularMonto($request->cotizaciones_id);
        $cotizacionesproductos = Cotizaciones::findOrFail($request->cotizaciones_id)->ProductosActivos;
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacionesproductos'=>$cotizacionesproductos, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $oportunidades=Oportunidades::where('oportunidad',$request->oportunidad)->get();
        $state=1;
        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
    }

    public function preview($oportunidad_id, $cotizacion_id, Request $request){
        $cotizacion = Cotizaciones::resolveForPreview($oportunidad_id, $cotizacion_id);
        $oportunidad = $cotizacion->Oportunidades;
        $cotizacion_id = $cotizacion->id;
        $fechacotizacion = Carbon::parse($cotizacion->created_at)->format('Y-m-d');
        $fechas = new Fechas;
        $fecha = $fechas->getFechaLetras($fechacotizacion);
        $numero = str_pad($cotizacion_id,6,"0",STR_PAD_LEFT);
        $productos = $cotizacion->ProductosActivos;
        $ejecutiva = User::find($oportunidad->ejecutiva_ventas_id);
        $titulo ="COTIZACION N° ".$numero;
        $horario ="Horario de atención: De Lunes a Viernes de 9am a 7pm y Sábado de 9am a 1pm.";
        $piepagina = $horario;
        $contenido = "<p>
                        Precios no Incluyen IGV <br>
                        Forma de Pago FACTURA 30 DIAS <br>
                        Validez de la Cotizacion: 05 dias o agotar Stock <br>
                        Ctas Bancos: BCP USD 194-9746079-1-50 / BCP SOLES 194-9850492-0-17
                    </p><br><p>De tener alguna consulta, comunicarse con: <br>".Auth::user()->name."<br>".Auth::user()->email."<br>".Auth::user()->celular."</p>";
        $pdf = PDF::loadView('cotizaciones.preview',compact('oportunidad','cotizacion','fecha','numero','productos','titulo','contenido','horario','piepagina','ejecutiva'));
        $pdf->getDomPDF()->set_option("enable_php", true);

        return $pdf->stream('COTIZACION N° '.$cotizacion_id.' - '.($oportunidad->Clientes->razon_social ?? 'Sin cliente').'  '.Carbon::now()->format('d-m-Y').'.pdf');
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
