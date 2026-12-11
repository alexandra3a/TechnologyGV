<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo }}</title>
    <style type="text/css">
        @font-face {
            font-family: SourceSansPro;
            src: url('css/SourceSansPro-Regular.ttf');
        }
        @page {size: A4;margin: 0cm 0cm;}

        a {
            color: #0087C3;
            text-decoration: none;
        }

        body {
            position: relative;
            margin: 3cm 1cm 1cm 1cm;
            color: #404040;
            background: #FFFFFF;
            font-size: 14px;
            font-family: Arial,Impact, Charcoal, sans-serif;
            line-height: 1.3;
        }
        p {
            margin: 0 0 0px 0;
            padding:0px;
        }

        hr{
            display: block;
            margin-top: 1em;
            margin-bottom: 1em;
            margin-left: auto;
            margin-right: auto;
            border-style: dashed;
            border-width: 0.5px;
            border-color: #AAAAAA;
        }

        td{
            /* padding-left: 10px; */
            padding: 0.4em;
        }

        ul{
            padding-left: 16px !important;
            margin-left: 0px !important;
            margin-bottom: 1rem;
        }

        ol{
            padding-left: 20px !important;
            margin-left: 0px !important;
            margin-bottom: 1rem;
        }

        li{
            margin-bottom: 8px;
        }

        h2{
            margin-top: 0px;
            margin-bottom: 2px;
        }

        figure{
            margin: 0 0 5px 0;
        }

        figure > table{
            width: inherit;
        }

        table {
            /* width: 100%; */
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 0px;
        }

        .cotizacion {
            border-style:solid;
            border-width: 1px;
        }
        
        .tabletr tr td{
            border: 1px solid #ddd; /* cceeff*/
        }

        .page-break {
            page-break-after: always;
        }

        .new{
            margin-top: 25px;
        }

        .newcopy{
            margin-top: 5px;
        }

        .separador{
            border-top: 1px dashed #404040;
        }

        .header {
            padding: 0px;
            margin-bottom: 0px;
        }

        .border{
            border:1px solid #000000;
        }

        #client {
            float: left;
        }

        .pb-10{
            padding-bottom: 10px;
        }

        .mb-10{
            margin-bottom: 10px;
        }

        .box-gray{
            border: 1px solid gray;
        }

        .centrar {
            text-align: center;
        }

        .derecha {
            text-align: right;
        }
        
        .izquierda {
            text-align: left;
        }

        /** 
        *  logotipo.
        **/
        #logo {
            position:   fixed;
            top:        0px;
            left:       0px;
            width:      100%; /*  10cm; */
            height:     5%;/*2.5cm;*/
            z-index:    -1000;
        }

        #footer {
            position: fixed;
            left: 0cm;
            bottom: -0.5cm;
            color: #777777;
            font-size: 10px;
            /* width: 100%; */
            height: 0.5cm;
            /* border-top: 1px solid #AAAAAA; */
            padding: 8px 0;
            /* text-align: center; */
        }
        #footer .page:after {
            content: counter(content: counter(page, upper-number););
        }

        .tablecot table { border:none; border-collapse: collapse; } 
        .tablecot table td { border-left: 1px solid #000; border-right: 1px solid #000; } 
        .tablecot table td:first-child { border-left: none; } table td:last-child { border-right: none; }
        .tablefooter td { border-bottom: 1px solid #000 !important; border-top: 1px solid #000 !important; }

    </style>

  </head>
  <body>
        <div id="logo">
            <img src="{{ public_path('image/header.png') }}" style="width: 100%;" />
        </div>

        <div id="footer" style=" z-index: -1;">
            <img src="{{ public_path('image/linea_footer.png') }}" />
        </div>

        <main> 
            <p align="right" style="margin-bottom: 5px;">{{ $fecha }}</p>
            <figure class="table" style="width:100%; font-size:15px;">
                <table style="border-style:solid;border-width:1px;">
                    <tbody >
                        <tr class="">
                            <td class="">
                                <p style="text-align:center;"><strong>{{ $titulo }}</strong></p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <figure class="table" style="width:100%; margin:0px;padding:0px; font-size:12px;">
                <table style="margin:0px;padding:0px;">
                    <tbody>
                        <tr class="">
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">SEÑORES</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ ($oportunidad->Clientes->razon_social ?? "Sin cliente") }}</p></td>
                        </tr>
                        <tr>
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">RUC</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ ($oportunidad->Clientes->ruc_dni ?? "") }}</p></td>
                        </tr>
                        <tr>
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">CONTACTO</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ ($oportunidad->Contactos->nombres ?? "") }} {{ ($oportunidad->Contactos->apellidos ?? "") }} - {{ ($oportunidad->Contactos->celular ?? "") }}</p></td>
                        </tr>
                        <tr>
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">DESCRIPCION</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ $oportunidad->descripcion }}</p></td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <br>
            <figure class="table tablecot" style="width:100%; font-size:12px">
                <table width="100%"  >
                    <thead style="border-style:solid;border-width:1px;">
                        <tr>
                            <td style="width: 5%">
                                <p style="text-align:center;"><strong>Item</strong></p>
                            </td>
                            <td style="width: 5%">
                                <p style="text-align:center;"><strong>Cant.</strong></p>
                            </td>
                            <td style="width: 55%">
                                <p style="text-align:center;"><strong>Descripcion</strong></p>
                            </td>
                            <td style="width: 10%">
                                <p style="text-align:center;"><strong>Stock</strong></p>
                            </td>
                            <td style="width: 10%">
                                <p style="text-align:center;"><strong>Precio U.</strong></p>
                            </td>
                            <td style="width: 10%">
                                <p style="text-align:center;"><strong>Sub Total</strong></p>
                            </td>
                        </tr>
                    </thead>
                    <tbody  style="border-style:solid;border-width:1px;">
                        @php
                            $numeroitem=1;
                            $sumaigv=0;
                            $sumasubtotal=0;
                            $sumatotal=0;
                        @endphp
                        @foreach($productos as $p)
                            <tr>
                                <td style="width: 5%">
                                    <p style="text-align:center;">{{ $numeroitem }}</p>
                                </td>
                                <td style="width: 5%">
                                    <p style="text-align:center;">{{ $p->cantidad }}</p>
                                </td>
                                <td style="width: 55%">
                                    <span style="text-align:left;">{{ strtoupper($p->descripcion_producto) }}</span>
                                    {{--@isset($p->Productos->descripcion)
                                        <br>
                                        <span style="font-size: 10px;">Caracteristicas: {{ $p->Productos->descripcion }}</span>
                                    @endisset --}}
                                    @isset($p->Productos->numero_parte)
                                        <br>
                                        <span style="font-size: 10px;">Número de parte: {{ $p->Productos->numero_parte }}</span>
                                    @endisset
                                    @isset($p->comentario)
                                        <br>
                                        <span style="font-size: 10px;"><strong> {{ $p->comentario }} </strong></span>
                                    @endisset
                                </td>
                                <td style="width: 10%">
                                    <p style="text-align:center;">{{ $p->stock }}</p>
                                </td>
                                <td style="width: 10%">
                                    <p style="text-align:right;">{{ number_format($p->precio,2) }}</p>
                                </td>
                                <td style="width: 10%">
                                    <p style="text-align:right;">{{ number_format($p->importe_subtotal,2) }}</p>
                                </td>
                            </tr>
                            @php
                                $numeroitem++;
                                $sumaigv = ($sumaigv + $p->importe_igv);
                                $sumasubtotal = ($sumasubtotal + $p->importe_subtotal);
                                $sumatotal = ($sumatotal + $p->importe_total);
                            @endphp
                        @endforeach
                        @php
                            $sumasubtotal = $oportunidad->monto_subtotal;
                            $sumaigv = $oportunidad->monto_igv;
                            // $sumatotal = $oportunidad->monto_total;
                            $sumatotal = $sumasubtotal + $sumaigv;
                        @endphp
                        
                    </tbody>
                    {{-- <tfoot class="tablefooter" style="border-style:solid;border-width:1px;">
                        <tr style="border:#000 1px !important;">
                            <td colspan="5" style="border:#000 1px !important;">
                                <p style="text-align:right;"><strong>Sub Total {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Igv 18% {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Total {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                            </td>
                            <td>
                                <p style="text-align:center;"><strong>{{ number_format($sumasubtotal,2, '.', ',') }}</strong></p>
                                <p style="text-align:center;"><strong>{{ number_format($sumaigv,2, '.', ',') }}</strong></p>
                                <p style="text-align:center;"><strong>{{ number_format($sumatotal,2, '.', ',') }}</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center;"><strong>Condiciones de Venta</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <span style="font-size: 12px;">Precios no incluyen IGV.</span><br>
                                <span style="font-size: 12px;">Forma de pago: {{ ($oportunidad->FormasPago->forma_pago ?? "No especificada") }}</span><br>
                                <span style="font-size: 12px;">Validez de la cotización: {{ ($cotizacion->TiemposValidez->descripcion ?? "No especificada") }}</span><br>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center;"><strong>Cuentas Bancarias</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <img src="image/logo-banco-bcp.png" alt="BANCO BCP" width="85px" height="40px">
                            </td>
                            <td colspan="4">
                                <span style="font-size:12px">USD 194-9746079-1-50 - CCI 00219400974607915098</span><br>
                                <span style="font-size: 12px">SOLES 194-9850492-0-17 - CCI 00219400985049201798</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" rowspan="2">
                                <img src="image/logo-banco-nacion-peru.png" alt="BANCO NACION PERU" width="60px" height="20px">
                            </td>
                            <td colspan="4">
                                <span style="font-size: 12px">DETRACCIÓN 00-013-125791 - CCI 0180130001312579137</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <img src="image/logo-banco-nacion-peru.png" alt="BBVA" width="60px" height="20px">
                            </td>
                            <td colspan="4">
                                <span style="font-size: 12px">USD $  001102610100035103 - CCI  01126100020048983751</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <span style="font-size: 12px">SOLES S/. 001102610200489810   - CCI  01126100020048981058</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center"><strong>Ejecutiva de Ventas</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <span style="font-size: 12px">Contacto: {{ Auth::user()->name }}</span><br>
                                <span style="font-size: 12px">Correo: {{ Auth::user()->email }}</span><br>
                                <span style="font-size: 12px">Celular: {{ Auth::user()->celular }}</span>
                            </td>
                        </tr>
                    </tfoot> --}}
                </table>
            </figure>
            <!--<br>-->
            <figure class="table tablecot" style="margin:0px;width:100%; font-size:12px">
                <table width="100%"  >
                    <tbody class="tablefooter" style="border-style:solid;border-width:1px;">
                        <tr style="border:#000 1px !important;">
                            <td colspan="5" style="border:#000 1px !important; width:90%;">
                                <p style="text-align:right;"><strong>Sub Total {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Igv 18% {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Total {{ ($oportunidad->Monedas->simbolo ?? "") }}</strong></p>
                            </td>
                            <td style="width: 10%;">
                                <p style="text-align:right;"><strong>{{ number_format($sumasubtotal,2) }}</strong></p>
                                <p style="text-align:right;"><strong>{{ number_format($sumaigv,2) }}</strong></p>
                                <p style="text-align:right;"><strong>{{ number_format($sumatotal,2) }}</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center;"><strong>Condiciones de Venta</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <span style="font-size: 12px;">Precios no incluyen IGV.</span><br>
                                <span style="font-size: 12px;">Forma de pago: {{ ($oportunidad->FormasPago->forma_pago ?? "No especificada") }}</span><br>
                                <span style="font-size: 12px;">Validez de la cotización: {{ ($cotizacion->TiemposValidez->descripcion ?? "No especificada") }}</span><br>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center;"><strong>Cuentas Bancarias</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="1" width="25px;">
                                <img src="image/logo-banco-bcp.png" alt="BANCO BCP" width="85px" height="40px">
                            </td>
                            <td colspan="5">
                                <span style="font-size:12px">USD 194-9746079-1-50 - CCI 00219400974607915098</span><br>
                                <span style="font-size: 12px">SOLES 194-9850492-0-17 - CCI 00219400985049201798</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="1">
                                <center><img src="image/logo-banco-nacion-peru.png" alt="BANCO NACION PERU" width="60px" height="20px"></center>
                            </td>
                            <td colspan="5">
                                <span style="font-size: 12px">DETRACCIÓN 00-013-125791 - CCI 0180130001312579137</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="1" rowspan="2">
                                <center><img src="image/logo-bbva.png" alt="BBVA" width="60px" height="20px"></center>
                            </td>
                            <td colspan="5">
                                <span style="font-size: 12px">USD 001102610200489837 - CCI  01126100020048983751</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                <span style="font-size: 12px">SOLES 001102610200489810   - CCI  01126100020048981058</span>   
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center"><strong>Ejecutiva de Ventas</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <span style="font-size: 12px">Contacto: {{ ($ejecutiva->name ?? "No asignada") }}</span><br>
                                <span style="font-size: 12px">Correo: {{ ($ejecutiva->email ?? "") }}</span><br>
                                <span style="font-size: 12px">Celular: {{ ($ejecutiva->celular ?? "") }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </figure>
        </main>

        <script type="text/php">
            /*if (isset($pdf)) {
                $text = "{{ $piepagina }}             Página {PAGE_NUM} de {PAGE_COUNT}";
                $size = 9;
                $font = $fontMetrics->getFont("Verdana");
                $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
                $x = ($pdf->get_width() - $width)-475 / 2;
                $y = $pdf->get_height() - 45;
                $pdf->page_text($x, $y, $text, $font, $size, array(0.565, 0.565, 0.565));
            }*/
        </script>
  </body>
</html>