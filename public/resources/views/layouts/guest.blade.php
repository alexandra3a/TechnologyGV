<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ mix('/css/app.css') }}">
        <link rel="stylesheet" href="/app/css/jquery-confirm.css">
         <!-- Icons -->
         <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
         <script src="https://kit.fontawesome.com/c4f4f6a5ee.js" crossorigin="anonymous"></script>
         <link rel="stylesheet" href="/app/uicons-regular-rounded/css/uicons-regular-rounded.css">
        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <link rel="stylesheet" href="/app/css/jquery-confirm.css">
        <!-- Styles -->
        <link rel="stylesheet" href="/app/css/styleBootstrap.css">
        <link rel="stylesheet" href="/app/css/styleErgo.css">

        @livewireStyles

        <!-- Scripts -->
        <script src="{{ asset('app/js/jquery-3.3.1.min.js') }}"></script>
        <script src="{{ mix('/js/app.js') }}" defer></script>
        <script src="{{ mix('/js/all.js') }}"></script>
        <style>
            /******* switch **********/
            .slider {
                background-color: #ccc;
                -webkit-transition: .4s;
                transition: .4s;
            }
            
            .slider:before {
                position: absolute;
                content: "";
                height: 1.5rem;
                width: 1.5rem;
                left: -5px;
                bottom: -4px;
                background-color: white;
                border: solid 1px darkgray;
                -webkit-transition: .4s;
                transition: .4s;
            }
            
            .switch input { 
                opacity: 0;
                width: 0;
                height: 0;
            }
            input:checked + .slider {
                background-color: #31BDBA;
            }
            
            input:focus + .slider {
                box-shadow: 0 0 1px #31BDBA;
            }
            input:checked + .slider:before {
                -webkit-transform: translateX(26px);
                -ms-transform: translateX(26px);
                transform: translateX(26px);
            }
            .slider.round:before {
                border-radius: 50%;
            }
            /******* end switch **********/

            /* Effect 1: YouTube loading */
            .la-anim-1 {
                position: fixed;
                top: 0;
                left: 0;
                z-index: -1;
                width: 100%;
                height: 3px;
                -webkit-transform: translate3d(-100%, 0, 0);
                transform: translate3d(-100%, 0, 0);
                pointer-events: none; 
            }

            .la-anim-1::after {
                position: absolute;
                top: 0;
                right: 0;
                width: 100px;
                height: 100%;
                content: '';
                opacity: 0;
                background: #212121;
                -webkit-transition: opacity 0.2s, box-shadow 2s 4s;
                -moz-transition: opacity 0.2s, box-shadow 2s 4s;
                transition: opacity 0.2s, box-shadow 2s 4s;
                -webkit-transform: rotate(2deg) translateY(-2px);
                -moz-transform: rotate(2deg) translateY(-2px);
                -ms-transform: rotate(2deg) translateY(-2px);
                -o-transform: rotate(2deg) translateY(-2px);
                transform: rotate(2deg) translateY(-2px); 
            }

            .la-anim-1.la-animate {
                z-index: 10001;
                background: #212121;
                opacity: 1;
                -webkit-transition: -webkit-transform 5s ease-in, opacity 1s 5s;
                -moz-transition: -moz-transform 5s ease-in, opacity 1s 5s;
                transition: transform 1s ease-in, opacity 1s 1s;
                -webkit-transform: translate3d(0%, 0, 0);
                -moz-transform: translate3d(0%, 0, 0);
                -ms-transform: translate3d(0%, 0, 0);
                -o-transform: translate3d(0%, 0, 0);
                transform: translate3d(0%, 0, 0); 
            }

            .la-anim-1.la-animate::after {
                opacity: 1; 
            }
        </style>
    </head>
    <body>
        <div class="flex justify-center items-center h-full w-full fixed opacity-30 bg-gray-600 z-100 spinner-load" style="display: none">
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
        <div class="font-sans antialiased text-gray-900">
            {{ $slot }}
        </div>
    </body>
</html>
