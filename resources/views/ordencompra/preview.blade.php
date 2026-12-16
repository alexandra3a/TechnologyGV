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
            {{--<table wdith="100%" >
                <tbody>
                    <tr>
                        <td>
                            <img src="image/logo_completo_pdf.png" style="width: 5cm;" />
                        </td>
                        <td ><div style="width: 5cm"></div></td>
                        <td class="derecha" style="font-size: 10px;padding-left:1.5cm;">
                            Av. José del Carmen Verástegui 190 <br>
                            San Juan de Miraflores Lima <br>
                            Telefono fijo: 01732-947 <br>
                            RUC: 20608981234<br>
                            www.gyvperu.com<br>
                        </td>
                    </tr>
                </tbody>
            </table>--}}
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
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ $ordencompra->proveedor }}</p></td>
                        </tr>
                        <tr>
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">RUC</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ $ordencompra->ruc }}</p></td>
                        </tr>
                        <tr>
                            <td width="105" style="margin:0px;padding:0px;">
                                <p style="text-align: left">CONTACTO</p>
                            </td>
                            <td width="10" style="text-align: center;margin:0px;padding:0px;"> : </td>
                            <td style="margin:0px;padding:0px;"><p style="text-align: left">{{ $ordencompra->ejecutivo }}</p></td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <p>MONEDA: {{ $ordencompra->Monedas->moneda ?? 'Sin moneda' }} ({{ $ordencompra->Monedas->simbolo ?? '' }})</p>
            @if($ordencompra->numero_cuenta)<p>BANCO: {{ $ordencompra->banco }} · CUENTA: {{ $ordencompra->numero_cuenta }}</p>@endif
            @if($ordencompra->cci)<p>CCI: {{ $ordencompra->cci }}</p>@endif
            @if($ordencompra->comentario)<p>OBSERVACIONES: {{ $ordencompra->comentario }}</p>@endif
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
                                <p style="text-align:center;"><strong>Precio U.</strong></p>
                            </td>
                            <td style="width: 10%">
                                <p style="text-align:center;"><strong>Sub Total</strong></p>
                            </td>
                        </tr>
                    </thead>
                    <tbody style="border-style:solid;border-width:1px;">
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
                                    <span style="text-align:left;">{{ strtoupper($p->Productos->producto ?? "Producto no disponible") }}</span>
                                    @php $venta = $p->Origen?->OrdenVenta ?? $p->OrdenVenta; @endphp
                                    @if($venta)<br><span style="font-size:10px;">OV: {{ $venta->numero ?: $venta->id }} · OC cliente: {{ $venta->numero_orden_compra }}</span>@endif
                                    {{--@isset($p->Productos->descripcion)
                                        <br>
                                        <span style="font-size: 10px;">Caracteristicas: {{ $p->Productos->descripcion }}</span>
                                    @endisset --}}
                                    @isset($p->Productos->numero_parte)
                                        <br>
                                        <span style="font-size: 10px;">Número de parte: {{ $p->Productos->numero_parte }}</span>
                                    @endisset
                                </td>
                                <td style="width: 10%">
                                    <p style="text-align:right;">{{ number_format($p->costo_compra,2) }}</p>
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
                            $sumasubtotal = $ordencompra->monto_subtotal;
                            $sumaigv = $ordencompra->monto_igv;
                            $sumatotal = $ordencompra->monto_total;
                        @endphp
                        
                    </tbody>
                </table>
            </figure>
            <!--<br>-->
            <figure class="table tablecot" style="margin:0px;width:100%; font-size:12px">
                <table width="100%"  >
                    <tbody class="tablefooter" style="border-style:solid;border-width:1px;">
                        <tr style="border:#000 1px !important;">
                            <td colspan="5" style="border:#000 1px !important; width:90%;">
                                <p style="text-align:right;"><strong>Sub Total {{ ($ordencompra->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Igv 18% {{ ($ordencompra->Monedas->simbolo ?? "") }}</strong></p>
                                <p style="text-align:right;"><strong>Total {{ ($ordencompra->Monedas->simbolo ?? "") }}</strong></p>
                            </td>
                            <td style="width: 10%;">
                                <p style="text-align:right;"><strong>{{ number_format($sumasubtotal,2) }}</strong></p>
                                <p style="text-align:right;"><strong>{{ number_format($sumaigv,2) }}</strong></p>
                                <p style="text-align:right;"><strong>{{ number_format($sumatotal,2) }}</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align: center"><strong>NOTAS</strong></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6">
                                <p style="text-align:right;">{{ $ordencompra->comentario }}</strong></p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </figure>
        </main>

  </body>
</html>
