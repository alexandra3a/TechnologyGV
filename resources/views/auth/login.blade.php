<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-image />
        </x-slot>

        <div class="space-y-8">
            <div class="space-y-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase" style="color: #0C5FAB; letter-spacing: 0.22em;">Acceso seguro</p>
                        <h2 id="welcome" class="mt-3 text-3xl font-extrabold leading-tight" style="color: #0f172a;">
                            {{ __('Welcome') }}
                        </h2>
                        <p class="mt-3 text-sm leading-6" style="color: #64748b;">
                            Ingresa a la plataforma para continuar con tu flujo comercial.
                        </p>
                    </div>

                    <div class="px-1 py-2">
                        <div class="flex items-center justify-center">
                            <x-switch-base>
                                <x-slot name="prelabel">ES</x-slot>
                                <input id="selectLanguage" type="checkbox" wire:click="toggleEstado" {{ \Session::get('locale') == 'en' ? 'checked' : '' }}>
                                <x-slot name="poslabel">EN</x-slot>
                            </x-switch-base>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 px-2 py-2">
                    <x-authentication-card-logo />
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold uppercase" style="letter-spacing: 0.16em; color: #94a3b8;">Acceso</p>
                        <p class="mt-1 text-sm" style="color: #64748b;">Gestion comercial GYV</p>
                    </div>
                </div>
            </div>

            <x-jet-validation-errors class="mb-0 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" />

            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" onkeydown="return event.key != 'Enter';" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold" style="color: #334155;">Usuario</label>
                    <x-input id="email" class="auth-input block w-full mt-2 px-4" type="email" name="email" :value="old('email')" required autofocus placeholder="{{ __('User') }}" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold" style="color: #334155;">Contrasena</label>
                    <x-input id="password" class="auth-input block w-full mt-2 px-4" type="password" name="password" required autocomplete="current-password" placeholder="{{ __('Password') }}" />
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span id="keepsession" class="ml-3 text-sm" style="color: #475569;">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium transition auth-link" href="{{ route('password.request') }}">
                            <span id="forgotpassword">{{ __('Forgot your password?') }}</span>
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <x-button class="auth-button w-full justify-center" id="siginsession">
                        {{ __('Log in') }}
                    </x-button>
                </div>
            </form>
        </div>

        <img src="{{ asset('image/logo_transp.png') }}" alt="logo_transp" class="absolute" style="right: 5px;height: 323px;bottom: 5px;z-index: -1;height:60%">

        <script src="{{ asset('/app/js/jquery-3.3.1.min.js') }}"></script>
        <script>
            $(document).on('change','#selectLanguage', function(){
                var chk = $(this).is(':checked');
                if (chk) {
                    var lang = 'en';
                } else {
                    var lang = 'es';
                }
                var url = 'setlocale/' + lang;

                var pos = (lang == 'es') ? 0 : 1;
                var cambio = [['Idioma','EspaÃ±ol','InglÃ©s','Iniciar sesiÃ³n','RecuÃ©rdame','Iniciar SesiÃ³n','OlvidÃ© mi contraseÃ±a','Usuario','ContraseÃ±a','Bienvenido', 'Mantener sesiÃ³n activa','Comisionista','Cliente final'],
                              ['Language','Spanish','English','Log in','Remember Me','Sign In','Forgot my password','User','Password','Welcome','Remember me','Broker','End customer']];
                $.ajax({
                    url: url,
                    data: {
                        '_token': $('input[name=_token]').val(),
                    },
                    type: 'get',
                    success: function(data){
                        $('#langText').html(cambio[pos][0]);
                        $("#selectLanguage option[value=es]").html(cambio[pos][1]);
                        $("#selectLanguage option[value=en]").html(cambio[pos][2]);
                        $('#siginsession').html(cambio[pos][3]);
                        $('#remember').parent().find('label').html(cambio[pos][4]);
                        $('#buttonsign').html(cambio[pos][5]);
                        $('#forgotpassword').html(cambio[pos][6]);
                        $('#email').attr('placeholder',cambio[pos][7]);
                        $('#password').attr('placeholder',cambio[pos][8]);
                        $('#welcome').html(cambio[pos][9]);
                        $('#keepsession').html(cambio[pos][10]);
                        $('#comisionista').html(cambio[pos][11]);
                        $('#clientefinal').html(cambio[pos][12]);
                    },
                    error: function(data){
                    }
                });
            });

            $('.tipousuario').click(function () {
                if ($('input[name=tipousuario]').is(':checked')) {
                    $('#siginsession').removeAttr('disabled');

                    $.ajax({
                        type: "put",
                        url: "session",
                        data: {'_token':$('input[name="_token"]').val(), 'variable':'tipousuario', 'valor':$('input[name=tipousuario]:checked').val()},
                        success: function (response) {
                        }
                    });
                }
            });
        </script>
    </x-authentication-card>
</x-guest-layout>
