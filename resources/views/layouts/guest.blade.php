<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="app-url" content="{{ $appUrl }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('/app/css/jquery-confirm.css') }}">
        <link rel="stylesheet" href="{{ asset('/app/css/toastr.css') }}">
        <link rel="stylesheet" href="{{ asset('/app/css/styleBootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('/app/css/styleErgo.css') }}">

        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="https://kit.fontawesome.com/c4f4f6a5ee.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="{{ asset('/app/uicons-regular-rounded/css/uicons-regular-rounded.css') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @livewireStyles

        <script src="{{ asset('app/js/jquery-3.3.1.min.js') }}"></script>
        <script>
            window.APP_URL = @json($appUrl);
        </script>
        <script src="{{ asset('/app/js/toastr.js') }}"></script>
        <script src="{{ asset('/js/app.js') }}" defer></script>
        <script src="{{ asset('/js/all.js') }}"></script>

        <style>
            .slider {
                background-color: #cbd5e1;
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
                border: solid 1px #cbd5e1;
                transition: .4s;
            }

            .switch input {
                opacity: 0;
                width: 0;
                height: 0;
            }

            input:checked + .slider {
                background-color: #0C5FAB;
            }

            input:focus + .slider {
                box-shadow: 0 0 1px #0C5FAB;
            }

            input:checked + .slider:before {
                transform: translateX(26px);
            }

            .slider.round:before {
                border-radius: 50%;
            }

            .auth-shell {
                min-height: 100vh;
                font-family: 'Manrope', sans-serif;
                background:
                    radial-gradient(circle at top left, rgba(12, 95, 171, 0.22), transparent 30%),
                    radial-gradient(circle at bottom right, rgba(12, 95, 171, 0.16), transparent 28%),
                    linear-gradient(180deg, #f7fbff 0%, #eef4fa 100%);
            }

            .auth-shell::before {
                content: "";
                position: fixed;
                inset: 0;
                pointer-events: none;
                background-image:
                    linear-gradient(rgba(12, 95, 171, 0.03) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(12, 95, 171, 0.03) 1px, transparent 1px);
                background-size: 24px 24px;
                mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7), transparent 92%);
            }

            .auth-panel {
                position: relative;
                overflow: hidden;
                border-radius: 32px;
                background: #ffffff;
                box-shadow: 0 28px 70px rgba(15, 23, 42, 0.08);
            }

            .auth-layout {
                display: grid;
                grid-template-columns: 1fr;
                min-height: 720px;
            }

            .auth-left {
                display: none;
                align-items: flex-end;
                padding: 2.5rem;
            }

            .auth-right {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
            }

            .auth-visual {
                position: relative;
                min-height: 320px;
                background: linear-gradient(155deg, #0C5FAB 0%, #0a4f8f 55%, #092f55 100%);
            }

            .auth-visual::before {
                content: "";
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 20% 20%, rgba(255,255,255,0.2), transparent 28%),
                    radial-gradient(circle at 80% 30%, rgba(255,255,255,0.12), transparent 22%),
                    radial-gradient(circle at 60% 80%, rgba(255,255,255,0.1), transparent 26%);
            }

            .auth-visual-card {
                position: relative;
                z-index: 1;
                max-width: 24rem;
                padding: 1.5rem;
                border: 1px solid rgba(255,255,255,0.2);
                border-radius: 24px;
                background: rgba(255,255,255,0.12);
                color: #fff;
                backdrop-filter: blur(10px);
            }

            .auth-form-panel {
                background: #ffffff;
            }

            .auth-input {
                width: 100%;
                min-height: 52px;
                border: 1px solid #cbd5e1 !important;
                border-radius: 16px !important;
                background: #fff !important;
                color: #10233b !important;
                box-shadow: 0 8px 18px rgba(15, 23, 42, 0.05);
            }

            .auth-input:focus {
                border-color: rgba(12, 95, 171, 0.65) !important;
                box-shadow: 0 0 0 4px rgba(12, 95, 171, 0.12) !important;
            }

            .auth-button {
                min-height: 50px;
                padding: 0.9rem 1.2rem;
                border: 0 !important;
                border-radius: 16px !important;
                color: #fff !important;
                background: linear-gradient(135deg, #0C5FAB, #094b88) !important;
                box-shadow: 0 18px 34px rgba(12, 95, 171, 0.24);
            }

            .auth-button:hover {
                background: linear-gradient(135deg, #0b67b9, #0C5FAB) !important;
            }

            .auth-link {
                color: #0C5FAB;
            }

            .auth-link:hover {
                color: #094b88;
            }

            @media (min-width: 1024px) {
                .auth-layout {
                    grid-template-columns: 1fr 1fr;
                }

                .auth-left {
                    display: flex;
                }

                .auth-right {
                    padding: 2.5rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="flex justify-center items-center h-full w-full fixed opacity-30 bg-gray-600 z-100 spinner-load" style="display: none">
            <svg class="w-40 h-40" version="1.1" id="L7" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                <path fill="#fff" d="M31.6,3.5C5.9,13.6-6.6,42.7,3.5,68.4c10.1,25.7,39.2,38.3,64.9,28.1l-3.1-7.9c-21.3,8.4-45.4-2-53.8-23.3c-8.4-21.3,2-45.4,23.3-53.8L31.6,3.5z">
                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" dur="2s" from="0 50 50" to="360 50 50" repeatCount="indefinite" />
                </path>
                <path fill="#fff" d="M42.3,39.6c5.7-4.3,13.9-3.1,18.1,2.7c4.3,5.7,3.1,13.9-2.7,18.1l4.1,5.5c8.8-6.5,10.6-19,4.1-27.7c-6.5-8.8-19-10.6-27.7-4.1L42.3,39.6z">
                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" dur="1s" from="0 50 50" to="-360 50 50" repeatCount="indefinite" />
                </path>
                <path fill="#fff" d="M82,35.7C74.1,18,53.4,10.1,35.7,18S10.1,46.6,18,64.3l7.6-3.4c-6-13.5,0-29.3,13.5-35.3s29.3,0,35.3,13.5L82,35.7z">
                    <animateTransform attributeName="transform" attributeType="XML" type="rotate" dur="2s" from="0 50 50" to="360 50 50" repeatCount="indefinite" />
                </path>
            </svg>
        </div>
        <div class="auth-shell text-gray-900">
            {{ $slot }}
        </div>

        @if (session('toast_error'))
            <script>
                $(function () {
                    toastr.error(@json(session('toast_error')));
                });
            </script>
        @endif
    </body>
</html>
