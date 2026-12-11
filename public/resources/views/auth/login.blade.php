<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-image />
        </x-slot>

        <div class="items-center">
            <x-authentication-card-logo />

            <x-jet-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="flex justify-between mt-4">
                <span id="welcome" class="text-lg font-bold">{{ __('Welcome') }}</span>
                <div style="margin-right: 2rem">
                    <div class="flex items-center justify-center my-2 md:-mx-4">
                        <x-switch-base >
                            <x-slot name="prelabel">ES</x-slot>
                                <input id="selectLanguage" type="checkbox" wire:click="toggleEstado" {{ \Session::get('locale')=='en' ? 'checked' :  '' }}>
                            <x-slot name="poslabel">EN</x-slot>
                        </x-switch-base>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" onkeydown="return event.key != 'Enter';">
                @csrf

                <div class="mt-4">
                    {{-- <x-jet-label for="email" value="{{ __('Email') }}" /> --}}
                    <x-input id="email" class="block w-full mt-1" style="background-color: unset" type="email" name="email" :value="old('email')" required autofocus placeholder="{{ __('User') }}" />
                </div>

                <div class="mt-4">
                    {{-- <x-jet-label for="password" value="{{ __('Password') }}" /> --}}
                    <x-input id="password" class="block w-full mt-1" style="background-color: unset" type="password" name="password" required autocomplete="current-password" placeholder="{{ __('Password') }}" />
                </div>

                <div class="flex justify-between mt-4">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span id="keepsession" class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                    {{-- <div class="flex">
                        <label for="borker" class="flex items-center">
                            <span id="comisionista" class="mr-2 text-xs text-gray-600 tipousuario">{{ __('Broker') }}</span>
                            <x-radio-button class="tipousuario" id="borker" name="tipousuario" value="comisionista" />
                        </label>
                        <label for="endcustomer" class="flex items-center ml-2">
                            <span id="clientefinal" class="mr-2 text-xs text-gray-600">{{ __('End customer') }}</span>
                            <x-radio-button class="tipousuario" id="endcustomer" name="tipousuario" value="cliente final" />
                        </label>
                    </div> --}}
                </div>

                <div class="flex items-center justify-start mt-4">
                    <x-button class="" id="siginsession">
                        {{ __('Log in') }}
                    </x-button>

                    @if (Route::has('password.request'))
                        <a class="ml-4 text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('password.request') }}">
                            <span id="forgotpassword">{{ __('Forgot your password?') }}</span>
                        </a>
                    @endif

                </div>
            </form>

        </div>
        <img src="{{ asset('image/logo_transp.png') }}" alt="logo_transp" class="absolute" style="right: 5px;height: 323px;bottom: 5px;z-index: -1;height:60%">
        <script src="{{ asset('app/js/jquery-3.3.1.min.js') }}"></script>
        <script>
            $(document).on('change','#selectLanguage', function(){
                var chk = $(this).is(':checked');
                if (chk) {
                    var lang = 'en';
                }else{
                    var lang = 'es';
                }
                var url = 'setlocale/'+lang;
            
                // console.log('Lang',lang);

			    var pos = (lang=='es')?0:1;
			    var cambio = [['Idioma','Español','Inglés','Iniciar sesión','Recuérdame','Iniciar Sesión','Olvidé mi contraseña','Usuario','Contraseña','Bienvenido', 'Mantener sesión activa','Comisionista','Cliente final'],
						  ['Language','Spanish','English','Log in','Remember Me','Sign In','Forgot my password','User','Password','Welcome','Remember me','Broker','End customer']];
			    // console.log(url);
			    $.ajax({
				    url: url,
				    data: {
					    '_token': $('input[name=_token]').val(),
				    },
				    type: 'get',
				    success: function(data){
					    // console.log(pos,cambio);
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
					    // console.log(data);
				    }
			    });
		    });

            $('.tipousuario').click(function () { 
                if ($('input[name=tipousuario]').is(':checked')) {
                    // console.log('Tipo usuario seleccionado '+$('input[name=tipousuario]:checked').val());
                    $('#siginsession').removeAttr('disabled');
                    // sessionStorage.setItem("tipousuario", $('input[name=tipousuario]:checked').val());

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
