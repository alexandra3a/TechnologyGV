<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php($reactiveModules = request()->routeIs('dashboard','marcas','unidadesmedidas','productos','clientes','proveedores','personas','oportunidades','showoportunidad','cotizaciones','showCotizacion','ordenventa','showOrdenVenta','ordencompra','ordencompra.create','showOrdenCompra','productoscomprarproveedores'))
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="app-url" content="{{ $appUrl }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Beau+Rivage&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Icons -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="https://kit.fontawesome.com/c4f4f6a5ee.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="{{ asset('/app/uicons-regular-rounded/css/uicons-regular-rounded.css') }}">
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('app/css/jquery-confirm.css') }}">
        <link rel="stylesheet" href="{{ asset('app/css/toastr.css') }}">
        <link rel="stylesheet" href="{{ asset('app/plugins/ckeditor/sample/styles.css') }}">
        <!--<link rel="stylesheet" href="/app/plugins/select2/select2.css">-->
        <link rel="stylesheet" href="{{ asset('app/plugins/select2-tailwind/select2-tailwind.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app/plugins/fancybox/jquery.fancybox.min.css') }}">
        <link rel="stylesheet" href="{{ asset('app/plugins/cropme/cropme.min.css') }}">

        @livewireStyles
        <link rel="stylesheet" href="{{ asset('app/css/reactive.css') }}?v={{ filemtime(public_path('app/css/reactive.css')) }}">

        <!-- Scripts -->
        <script src="{{ asset('app/js/jquery-3.3.1.min.js') }}"></script>
        <script>
            window.APP_URL = @json($appUrl);
        </script>
        {{-- <script src="{{ asset('js/app.js') }}" defer></script> --}}

        <!-- CkEditor 5 -->
        <link rel="icon" type="image/png" href="https://c.cksource.com/a/1/logos/ckeditor5.png">
        <script src="{{ asset('app/plugins/ckeditor/build/ckeditor.js') }}" ></script>

        <!-- easy-number-separator.js -->
        <script src="{{ asset('app/plugins/easy-number-separator/easy-number-separator.js') }}" ></script>

        <!-- SheetJS xlsx.full.min.js -->
        <script src="{{ asset('app/plugins/SheetJS/xlsx.full.min.js') }}" ></script>
        {{-- <script src="{{ asset('app/plugins/SheetJS/xlsx.extendscript.js') }}" ></script> --}}

        <!-- FileSaver.min.js -->
        <script src="{{ asset('app/plugins/FileSaverJS/FileSaver.min.js') }}" ></script>

        <!-- jquery.maskMoney.min.js -->
        <script src="{{ asset('app/plugins/jquerymaskmoney/jquery.maskMoney.min.js') }}" ></script>
        
        <!-- jquery propios -->
        @unless($reactiveModules)
        <script src="{{ asset('/app/js/functionErgo.js') }}"></script>
        <script src="{{ asset('/app/js/UnidadesMedidas.js') }}"></script>
        <script src="{{ asset('/app/js/Marcas.js') }}"></script>
        <script src="{{ asset('/app/js/Productos.js') }}?v={{ filemtime(public_path('app/js/Productos.js')) }}"></script>
        <script src="{{ asset('/app/js/Clientes.js') }}?v={{ filemtime(public_path('app/js/Clientes.js')) }}" ></script>
        <script src="{{ asset('/app/js/Personas.js') }}" ></script>
        <script src="{{ asset('/app/js/Proveedores.js') }}?v={{ filemtime(public_path('app/js/Proveedores.js')) }}" ></script>
        <script src="{{ asset('/app/js/Oportunidades.js') }}?v={{ filemtime(public_path('app/js/Oportunidades.js')) }}" ></script>
        <script src="{{ asset('/app/js/Cotizaciones.js') }}?v={{ filemtime(public_path('app/js/Cotizaciones.js')) }}" ></script>
        <script src="{{ asset('/app/js/OrdenCompra.js') }}?v={{ filemtime(public_path('app/js/OrdenCompra.js')) }}" ></script>
        @endunless
        
        
        <!-- Tippy js -->
        <script src="https://unpkg.com/@popperjs/core@2"></script>
        <script src="https://unpkg.com/tippy.js@6"></script>
        <script src="https://unpkg.com/@themesberg/flowbite@1.3.0/dist/datepicker.bundle.js"></script>
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/highcharts-3d.js"></script>
        <script src="https://code.highcharts.com/modules/exporting.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('/app/css/styleBootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('/app/css/styleErgo.css') }}">
        @if($reactiveModules || request()->routeIs('ordencompra*', 'showOrdenCompra', 'ordenventa', 'showOrdenVenta', 'productoscomprarproveedores'))
            <link rel="stylesheet" href="{{ asset('/app/css/orders.css') }}?v={{ filemtime(public_path('app/css/orders.css')) }}">
        @endif

    </head>
    <body class="font-sans antialiased">

        <div class="fixed flex items-center justify-center w-full h-full bg-gray-600 opacity-30 z-100 spinner-load" style="display: none">
            <!-- Loader 7 -->
            <svg class="w-40 h-40" version="1.1" id="L7" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
            viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
            <path fill="#fff" d="M31.6,3.5C5.9,13.6-6.6,42.7,3.5,68.4c10.1,25.7,39.2,38.3,64.9,28.1l-3.1-7.9c-21.3,8.4-45.4-2-53.8-23.3
            c-8.4-21.3,2-45.4,23.3-53.8L31.6,3.5z">
                <animateTransform 
                attributeName="transform" 
                attributeType="XML" 
                type="rotate"
                dur="2s" 
                from="0 50 50"
                to="360 50 50" 
                repeatCount="indefinite" />
            </path>
            <path fill="#fff" d="M42.3,39.6c5.7-4.3,13.9-3.1,18.1,2.7c4.3,5.7,3.1,13.9-2.7,18.1l4.1,5.5c8.8-6.5,10.6-19,4.1-27.7
            c-6.5-8.8-19-10.6-27.7-4.1L42.3,39.6z">
                <animateTransform 
                attributeName="transform" 
                attributeType="XML" 
                type="rotate"
                dur="1s" 
                from="0 50 50"
                to="-360 50 50" 
                repeatCount="indefinite" />
            </path>
            <path fill="#fff" d="M82,35.7C74.1,18,53.4,10.1,35.7,18S10.1,46.6,18,64.3l7.6-3.4c-6-13.5,0-29.3,13.5-35.3s29.3,0,35.3,13.5
            L82,35.7z">
                <animateTransform 
                attributeName="transform" 
                attributeType="XML" 
                type="rotate"
                dur="2s" 
                from="0 50 50"
                to="360 50 50" 
                repeatCount="indefinite" />
            </path>
            </svg>
            <!-- Loader 7 -->
        </div>

        <x-jet-banner />

        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-menu')

            {{-- <div x-show="spload" id="spinner-load" class="absolute w-full h-full bg-gray-400 z-60 bg-opacity-40" > <!-- style="background-color:#0000001a;" -->
                <div class="relative">
                    <div class="loader">Loading...</div>
                </div>
            </div> --}}

            <div id="btn_gototop" class="fixed z-50 text-white bg-gray-500 rounded-md opacity-50 cursor-pointer bottom-10 right-10 hover:shadow-outer hover:opacity-100" style="display: none">
                <svg class="w-12 h-12 gotop" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
            </div>

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="overflow-y-auto">
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts

        @unless($reactiveModules)<script src="{{ asset('/app/js/ModuleListings.js') }}?v={{ filemtime(public_path('app/js/ModuleListings.js')) }}"></script>@endunless
        <script src="{{ asset('/js/app.js') }}"></script>
        <script src="{{ asset('/js/all.js') }}"></script>
        @unless($reactiveModules)
        <script defer>
            function app() {
                return{
                    spload: false,
                    sploadToggle: function() {
                        this.spload = !this.spload;
                    }
                }
            }

            function irArriba(){
                el = document.getElementById('sidebarid');
                if (el.scrollTop > 0) {
                    requestAnimationFrame(irArriba);
                    coord = el.scrollTop - (el.scrollTop /20);
                    el.scrollTop = coord;
                }
                // console.log(el.scrollTop);
            }

            $('#btn_gototop').on('click','.gotop', function () {
                irArriba();
            });

            $('#sidebarid').on('scroll', function () {
                el = document.getElementById('sidebarid');
                if (el.scrollTop == 0) {
                    $('#btn_gototop').hide();
                }else{
                    $('#btn_gototop').show();
                }
            });

            // $(document).ready(function() {
                // Form validador ********** I
                $.validator.setDefaults({
                    submitHandler: function(form) {
                        //*******
                        $('#frmDatosCaso input:not(.undisabledform)').each(function(){ $(this).prop('disabled','');$(this).removeAttr("style"); });
                        $('#frmDatosCaso select:not(.undisabledform)').each(function(){ $(this).prop('disabled','');$(this).removeAttr("style"); });
                        $('#frmDatosCaso :checkbox:not(.undisabledform)').each(function(){  $(this).prop('disabled','');$(this).removeAttr("style"); });
                        //*****
                        var formId = '#'+form.id;
                        var form = document.getElementById(form.id);
                        var data = new FormData(form);
                        $(formId+" :submit").attr("disabled","disabled");
                        $.ajax({
                            url: $(formId).attr('action'),
                            type: $(formId).attr('method'),
                            data: data,
                            // dataType: 'html',
                            enctype: 'multipart/form-data',
                            processData: false,
                            contentType: false,
                            beforeSend: function(){
                                $(".cssload-spin-box").css("display", "block");
                                $(".spinner-load").css("display", "block");
                                $("#spinner-load").show();
                            },
                            success: function(result){
                                $(".cssload-spin-box").css("display", "none");
                                $(".spinner-load").css("display", "none");
                                $("#spinner-load").hide();
                                // console.log(result);
                                // var errj = JSON.parse(result);
                                //errj = result;
                                // console.log(errj);
                                if (result.error !='') {
                                    $(formId+" :submit").removeAttr('disabled');
                                    for (e in result[0]) {
                                        toastr.error(result[0][e]);
                                    }
                                }else{
                                    // var $jsonObject = jQuery.parseJSON(result);
                                    //$jsonObject = result;
                                    if (result.message !=null && result.message !='') {
                                        toastr.success(result.message);
                                    }
                                    if (result.warning !=null && result.warning !='') {
                                        toastr.warning(result.warning);
                                    }
                                    if (result.body !=null && result.seccion !=null) {
                                        $('#'+result.seccion).html(result.body);
                                    }
                                    if (result.fun !='') {
                                        eval(result.fun);
                                    }
                                }
                            },
                            error: function(err){
                                // console.log(err.responseText);
                                $(".cssload-spin-box").css("display", "none");
                                $(".spinner-load").css("display", "none");
                                $("#spinner-load").hide();
                                $(formId+" :submit").removeAttr('disabled');
                                var errj = JSON.parse(err.responseText);
                                for (e in errj.errors) {
                                    // console.log(errj.errors[e]);
                                    toastr.error(errj.errors[e]);
                                }
                            }
                        });
                    }
                });
                // Form Validador ************** F
            // });

        </script>
        @endunless
    </body>
</html>
