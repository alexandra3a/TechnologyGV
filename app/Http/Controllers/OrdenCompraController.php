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

class OrdenCompraController extends Controller
{
    public function index(Request $request){
        $orden_compra = \App\Support\ModuleListing::paginate(
            OrdenCompra::with('Estados')->where('state', 1), $request, ['proveedor', 'ruc', 'ejecutivo']
        );
        if ($request->ajax()) {
            return \App\Support\ModuleListing::response($orden_compra, 'ordencompra.table-listing', compact('orden_compra'));
        }
        return view('ordencompra.index',compact('orden_compra'));
    }

    public function show($id,Request $request){
        $message='Orden Compra N° '.$id;
        $error='Error al registrar oportunidad...';

        $ordencompra=OrdenCompra::find($request->id);
        $proveedores=Proveedores::where('tipos_empresas_id',1)->where('state',1)->get();
        $monedas=Monedas::where('state',1)->get();
        $formaspago=FormasPago::where('state',1)->get();
        $estados=Estados::where('state',1)->get();
        $ordenproductos=OrdenVentaProductos::where('orden_compra_id',$request->id)->where('state',1)->get();
        $state=1;
        
        return view('ordencompra.detail', compact('id','ordencompra','proveedores','monedas','estados','ordenproductos','formaspago'));
        //return response()->json(['message'=>$message, 'error'=>$error, 'oportunidad'=>$oportunidad,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La cotizacion fue registrada con éxito!!';
        $error='Error al registrar cotizacion...';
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
                $new_orden_venta->save();

                $destinationPath = 'ordenescompras/'.$new_orden_venta->id.'/';
                $extension = $archivo->getClientOriginalExtension();
                $tituloarchivo = "orden_compra_nro_".$request->numero_orden_compra;
                $profileArchivo = $tituloarchivo.'_'.uniqid().'.'. $archivo->getClientOriginalExtension(); //$titulovoucher.'.'.$extension; //$request->persona_id.'_'.uniqid().'_'.$archivo->getClientOriginalName() //. "." . $archivo->getClientOriginalExtension();
                $archivo->move($destinationPath, $profileArchivo);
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
    
    public function update(Request $request){
        $message='El registro del producto fue actualiza con éxito!!';
        $error='Error al actualizar producto...';

        $ordenproducto= OrdenVentaProductos::find($request->orden_compra_producto_id);
        $cantidad = $request->cantidad;
        $costo = $request->costo;
        $importe_sub = round(($cantidad*$costo),2);
        $igv=18;
        $importe_igv = round(($importe_sub*$igv/100),2);
        $importe_total = round(($importe_sub+$importe_igv),2);
        $ordenproducto->costo_compra = $costo;
        $ordenproducto->importe_subtotal = $importe_sub;
        $ordenproducto->importe_igv = $importe_igv;
        $ordenproducto->importe_total = $importe_total;
        $ordenproducto->updated_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $ordenproducto->save();

        $ordenproductos=OrdenVentaProductos::where('orden_compra_id',$request->orden_compra_id)->where('state',1)->get();
        
        //$this->recalcularMonto($request->cotizaciones_id,$cotizacionesproductos);
        $this->recalcularMonto($request->orden_compra_id);

        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'ordenproductos'=>$ordenproductos, 'state'=>$state]);
	}

    public function recalcularMonto($orden_compra_id){//,$cotizacionesproductos
        $montototal = 0.00;
        $montosubtotal = 0.00;
        $montoigv = 0.00;

        $ordenproductos=OrdenVentaProductos::where('orden_compra_id',$orden_compra_id)->where('state',1)->get();
        foreach($ordenproductos as $cp){
            $montototal = round($montototal + $cp->importe_total,2);
            $montosubtotal = round(($montosubtotal + $cp->importe_subtotal),2);
            $montoigv = round(($montoigv + $cp->importe_igv),2);
        }

        $ordencompra= OrdenCompra::find($orden_compra_id);
        $ordencompra->monto_total = round($montototal,2);
        $ordencompra->monto_subtotal = round($montosubtotal,2);
        $ordencompra->monto_igv = round($montoigv,2);
        $ordencompra->save();
    }

    public function preview($orden_compra_id){
        $ordencompra = OrdenCompra::find($orden_compra_id);
        $fechaordencompra = Carbon::parse($ordencompra->created_at)->format('Y-m-d');
        $fechas = new Fechas;
        $fecha = $fechas->getFechaLetras($fechaordencompra);
        $numero = str_pad($orden_compra_id,6,"0",STR_PAD_LEFT);
        $productos = OrdenVentaProductos::where('orden_compra_id',$orden_compra_id)->where('state',1)->get();
        $titulo ="ORDEN COMPRA N° ".$numero;
        $contenido = "";
        $pdf = PDF::loadView('ordencompra.preview',compact('ordencompra','fecha','numero','productos','titulo','contenido'));
        $pdf->getDomPDF()->set_option("enable_php", true);

        return $pdf->stream('ORDEN COMPRA N° '.$orden_compra_id.' - '.$ordencompra->proveedor.'  '.Carbon::now()->format('d-m-Y').'.pdf');
    }
}
