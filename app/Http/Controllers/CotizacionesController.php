<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Mail\EnviarCotizacionMail;
use App\Mail\enviarcotizacion;

use App\Clases\Fechas;

use App\Models\CotizacionesProductos;
use App\Models\Oportunidades;
use App\Models\Cotizaciones;
use App\Models\FormasPago;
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

class CotizacionesController extends Controller
{
    public function index(){
        
        $oportunidades = Oportunidades::searchOportunidades('');
        // $paginacion = $oportunidades->links()->render();
        $monedas=Monedas::where('state',1)->get();
        $formaspago=FormasPago::where('state',1)->get();
        $clientes=Clientes::where('tipos_empresas_id',2)->where('state',1)->get();
        $contactos=Personas::where('state',1)->get();
        $cotizaciones=Cotizaciones::where('estados_id',1)->where('state',1)->get();
        $productos=Productos::where('state',1)->get();
        $ejecutivas=User::where('tipos_usuarios_id',2)->where('state',1)->get();
        $estados=Estados::where('state',1)->get();
        return view('cotizaciones.index',compact('oportunidades','cotizaciones','clientes','contactos','formaspago','monedas','estados','ejecutivas'));
    }

    public function show($id,Request $request){
        $message='Cotización N° '.$id;
        $error='Error al registrar oportunidad...';

        $oportunidad= Oportunidades::find($request->id);
        $cotizacion=Cotizaciones::where('oportunidades_id',$request->id)->where('state',1)->get();
        $clientes=Clientes::where('tipos_empresas_id',2)->where('state',1)->get();
        $contactos=Personas::where('empresas_id',$oportunidad->clientes_id)->where('state',1)->get();
        $monedas=Monedas::where('state',1)->get();
        $formaspago=FormasPago::where('state',1)->get();
        $estados=Estados::where('state',1)->get();
        $productos=Productos::where('state',1)->get();
        $ejecutivas=User::where('tipos_usuarios_id',2)->where('state',1)->get();
        $cotizacionproductos=CotizacionesProductos::where('cotizaciones_id',$request->id)->where('state',1)->get();

        $state=1;
        
        return view('cotizaciones.detail', compact('id','oportunidad','cotizacion','clientes','contactos','monedas','estados','productos','cotizacionproductos','formaspago','ejecutivas'));
        //return response()->json(['message'=>$message, 'error'=>$error, 'oportunidad'=>$oportunidad,'state'=>$state]);
    }

	public function store(Request $request){
        $message='La cotizacion fue registrada con éxito!!';
        $error='Error al registrar cotizacion...';
        
        $secuencia = Secuencia::find(1);
        $ultimo_id=$secuencia->secuencia;
        $oportunidad = new Oportunidades;  
        $oportunidad->descripcion = $request->descripcion;
        $clientes_id = $request->clientes_id;
        if (strpos($clientes_id, "-")==true) {
            $cliente = explode("-", $clientes_id);
            $clientes_id =$cliente[0];
        }
        $oportunidad->clientes_id = $clientes_id;
        $contactos_id = $request->contactos_id;
        if (strpos($contactos_id, "-")==true) {
            $contacto = explode("-", $contactos_id);
            $contactos_id =$contacto[0];
        }
        $oportunidad->contactos_id = $contactos_id;
        $oportunidad->formas_pago_id = $request->formas_pago_id;
        $oportunidad->monedas_id = $request->monedas_id;
        $oportunidad->estados_id = 1;
        $oportunidad->numero = "OP-".str_pad($ultimo_id,6,"0");
        $oportunidad->secuencia = $ultimo_id;
        $oportunidad->ejecutiva_ventas_id = $request->ejecutiva_ventas_id;
        $oportunidad->state = 1;
        $oportunidad->created_by = Auth::user()->id;
        //$oportunidad->created_at = Carbon::now();
        $oportunidad->save();
        $cotizacion= new Cotizaciones;
        $cotizacion->oportunidades_id = $oportunidad->id;
        $cotizacion->descripcion = $oportunidad->descripcion;
        $cotizacion->tiempos_validez_id = 1;
        $cotizacion->estados_id = 1;
        $cotizacion->numero = "CT-".str_pad($ultimo_id,6,"0");
        $cotizacion->secuencia = $ultimo_id;
        $cotizacion->state = 1;
        $cotizacion->created_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();
        $secuencia->secuencia = $ultimo_id + 1;
        $secuencia->save();

        $cotizaciones=Cotizaciones::where('state',1)->get();
        $oportunidades = Oportunidades::getOportunidades();
        $oportunidades = collect($oportunidades);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacion'=>$cotizacion, 'oportunidad'=>$oportunidad, 'cotizaciones'=>$cotizaciones, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}

    public function copy(Request $request){
        $message='La cotizacion fue copiada con éxito!!';
        $error='Error al copiar cotizacion...';
        
        $secuencia = Secuencia::find(1);
        $ultimo_id=$secuencia->secuencia;
        $op=Oportunidades::find($request->oportunidades_id);
        $oportunidad = new Oportunidades;  
        $oportunidad->descripcion = $op->descripcion;
        $clientes_id = $op->clientes_id;
        if (strpos($clientes_id, "-")==true) {
            $cliente = explode("-", $clientes_id);
            $clientes_id =$cliente[0];
        }
        $oportunidad->clientes_id = $clientes_id;
        $contactos_id = $op->contactos_id;
        if (strpos($contactos_id, "-")==true) {
            $contacto = explode("-", $contactos_id);
            $contactos_id =$contacto[0];
        }
        $oportunidad->contactos_id = $contactos_id;
        $oportunidad->formas_pago_id = $op->formas_pago_id;
        $oportunidad->monedas_id = $op->monedas_id;
        $oportunidad->estados_id = 1;
        $oportunidad->numero = "OP-".str_pad($ultimo_id,6,"0");
        $oportunidad->secuencia = $ultimo_id;
        $oportunidad->state = 1;
        $oportunidad->ejecutiva_ventas_id = $op->ejecutiva_ventas_id;
        $oportunidad->created_by = Auth::user()->id;
        //$oportunidad->created_at = Carbon::now();
        $oportunidad->save();
        $cot=Cotizaciones::find($request->cotizaciones_id);
        $cotizacion= new Cotizaciones;
        $cotizacion->oportunidades_id = $oportunidad->id;
        $cotizacion->descripcion = $oportunidad->descripcion;
        $cotizacion->tiempos_validez_id = 1;
        $cotizacion->estados_id = 1;
        $cotizacion->numero = "CT-".str_pad($ultimo_id,6,"0");
        $cotizacion->secuencia = $ultimo_id;
        $cotizacion->state = 1;
        $cotizacion->created_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();
        $secuencia->secuencia = $ultimo_id + 1;
        $secuencia->save();

        //Agregar productos a la cotización
        $productos = CotizacionesProductos::where('cotizaciones_id',$request->cotizaciones_id)->get();
        if($productos){
            foreach ($productos as $prod) {
                $cotizacionproducto = new CotizacionesProductos;
                $cotizacionproducto->cotizaciones_id = $cotizacion->id;
                $cotizacionproducto->productos_id = $prod->productos_id;
                $cotizacionproducto->descripcion_producto = $prod->descripcion_producto;
                $cotizacionproducto->state = 1;
                $cotizacionproducto->created_by = Auth::user()->id;
                //$cotizacionproducto->created_at = Carbon::now();
                $cotizacionproducto->save();
            }
        }

        $cotizaciones=Cotizaciones::where('state',1)->get();
        $oportunidades = Oportunidades::getOportunidades();
        // $oportunidades = collect($oportunidades);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacion'=>$cotizacion, 'oportunidad'=>$oportunidad, 'cotizaciones'=>$cotizaciones, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}

    public function add(Request $request){
        $message='La cotizacion fue registrada con éxito!!';
        $error='Error al registrar cotizacion...';
        
        $oportunidad = Oportunidades::find($request->oportunidades_id); 

        $cotizacion= new Cotizaciones;
        $cotizacion->oportunidades_id = $request->oportunidades_id;
        $cotizacion->descripcion = $oportunidad->descripcion;
        $cotizacion->tiempos_validez_id = 1;
        $cotizacion->estados_id = 1;
        $cotizacion->state = 1;
        $cotizacion->created_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();

        $cotizaciones=Cotizaciones::where('oportunidades_id',$request->oportunidades_id)->where('state',1)->get();
        
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'cotizacion'=>$cotizacion, 'cotizaciones'=>$cotizaciones, 'state'=>$state]);
	}

	public function update(Request $request){
        $message='La oportunidad fue actualiza con éxito!!';
        $error='Error al actualizar oportunidad...';

        $oportunidad = Oportunidades::find($request->oportunidades_id); 
        $oportunidad->descripcion = $request->descripcion;
        $clientes_id = $request->clientes_id;
        if (strpos($clientes_id, "-")==true) {
            $cliente = explode("-", $clientes_id);
            $clientes_id =$cliente[0];
        }
        $oportunidad->clientes_id = $clientes_id;
        $contactos_id = $request->contactos_id;
        if (strpos($contactos_id, "-")==true) {
            $contacto = explode("-", $contactos_id);
            $contactos_id =$contacto[0];
        }
        $oportunidad->contactos_id = $contactos_id;
        //$oportunidad->clientes_id = $request->clientes_id;
        //$oportunidad->contactos_id = $request->contactos_id;
        $oportunidad->estados_id = $request->estados_id;
        $oportunidad->monedas_id = $request->monedas_id;
        $oportunidad->formas_pago_id = $request->formas_pago_id;
        $oportunidad->ejecutiva_ventas_id = $request->ejecutiva_ventas_id;
        $oportunidad->save();
        $cotizacion= Cotizaciones::find($request->cotizaciones_id);
        $cotizacion->oportunidades_id = $request->oportunidades_id;
        $cotizacion->descripcion = $oportunidad->descripcion;
        $cotizacion->tiempos_validez_id = 1;
        $cotizacion->estados_id = 1;
        $cotizacion->state = 1;
        $cotizacion->created_by = Auth::user()->id;
        //$cotizacion->created_at = Carbon::now();
        $cotizacion->save();

        $cotizaciones=Cotizaciones::where('oportunidades_id',$request->oportunidades_id)->where('state',1)->get();
        $oportunidades = Oportunidades::getOportunidades();
        // $oportunidades = collect($oportunidades);
        $state=1;
        
        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}

	public function delete(Request $request){
        $message='La oportunidad fue eliminada!!';
        $error='Error al eliminar oportunidad...';

        $cotizacionproducto = CotizacionesProductos::where('cotizaciones_id',$request->id)->get();
        $cotizacionproducto->delete();

        $cotizacion = Cotizaciones::find($request->id);
        $cotizacion->delete();

        $oportunidad = Oportunidades::find($request->id);
        $oportunidad->delete();
        
        $oportunidades = Cotizaciones::where('state',1)->get();
        $state=1;

        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state]);
	}
    
    public function search(Request $request){
        $message='';
        $error='';
        $termino = $request->termino;
        $oportunidades = Oportunidades::searchOportunidades($termino);
        $state=1;
        $tabla = view('cotizaciones.table-cotizaciones', compact('oportunidades'))->render();
        $paginacion = $oportunidades->appends(['termino' => $termino])->links()->render();

        return response()->json(['message'=>$message, 'error'=>$error, 'oportunidades'=>$oportunidades, 'state'=>$state, 'tabla'=>$tabla, 'paginacion'=>$paginacion]);
    }
    
    public function list(){
        $message='';
        $error='';
        $resultado='';
        $listado='';
        $state='';
        return response()->json(['message'=>$message, 'error'=>$error, 'listado'=>$listado,'resultado'=>$resultado,'state'=>$state]);
    }

    public function preview($oportunidad_id, $cotizacion_id){
        $oportunidad = Oportunidades::find($oportunidad_id);
        $cotizacion = Cotizaciones::find($cotizacion_id);
        $fechacotizacion = Carbon::parse($cotizacion->created_at)->format('Y-m-d');
        $fechas = new Fechas;
        $fecha = $fechas->getFechaLetras($fechacotizacion);
        $numero = str_pad($cotizacion_id,6,"0",STR_PAD_LEFT);
        $productos = CotizacionesProductos::where('cotizaciones_id',$cotizacion_id)->get();
        $titulo ="COTIZACION N° ".$numero;
        $horario ="Horario de atención: De Lunes a Viernes de 9am a 7pm y Sábado de 9am a 1pm.";
        $piepagina = $horario;
        $contenido = "<p>
                        Precios no Incluyen IGV <br>
                        Forma de Pago FACTURA 30 DIAS <br>
                        Validez de la Cotizacion: 05 dias o agotar Stock <br>
                        Ctas Bancos: BCP USD 194-9746079-1-50 / BCP SOLES 194-9850492-0-17
                    </p><br><p>De tener alguna consulta, comunicarse con: <br>".Auth::user()->name."<br>".Auth::user()->email."<br>".Auth::user()->celular."</p>";
        $pdf = PDF::loadView('cotizaciones.preview',compact('oportunidad','cotizacion','fecha','numero','productos','titulo','contenido','horario','piepagina'));
        return $pdf;
    }

    public function send(Request $request){
        $oportunidad = Oportunidades::find($request->oportunidad_id);
        $persona_id = $oportunidad->contactos_id;
        $cotizacion = Cotizaciones::find($request->cotizaciones_id);
        $numerocotizacion = $cotizacion->numero;
        $asunto='TECHNOLOGY PERU S.A.C - COTIZACIÓN N° '.$numerocotizacion;
        $persona = Personas::find($persona_id);
        $titulo= 'Estimado(a) '.$persona->nombres;
        $mensaje='<p align="justify">Agradeciendo la confianza en nuestra empresa, adjuntamos la cotización N° '.$numerocotizacion.',en la cual detallamos lo solicitado.</p><br><br><p align="justify"><b>EJECUTIVA DE VENTAS</b><br>'.Auth::user()->name.'<br>'.Auth::user()->celular.'<br>'.Auth::user()->email.'</br>';
        $correo=$persona->correo;
        $to[] = $correo;
        $cc[] = Auth::user()->email;
        $bcc[] = 'alexandra.aguilar.3a@gmail.com.pe';
        $bcc[] = 'cotizaciones@gyvperu.com.pe';
        $archivo = $this->preview($request->oportunidad_id,$request->cotizaciones_id);
        //Mail::to($paraTo)->bcc($bcc)->send(new EnviarCotizacionMail($mensaje,$asunto,$titulo,$archivo));
        Mail::to($to)->cc($cc)->bcc($bcc)->send(new enviarcotizacion($mensaje,$asunto,$titulo,$archivo));
        $message = '<p>Correo fue enviado con éxito!!</p>';
        $error = '<p>Error al enviar correo.</p>';
        $state = 1;
        return response()->json(['message'=>$message, 'error'=>$error, 'state'=>$state]);
    }
}
