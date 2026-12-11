<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-image />
        </x-slot>

        <div class="space-y-8">
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold uppercase" style="color: #0C5FAB; letter-spacing: 0.22em;">Registro</p>
                    <h2 class="mt-3 text-3xl font-extrabold leading-tight" style="color: #0f172a;">
                        Crear cuenta
                    </h2>
                    <p class="mt-3 text-sm leading-6" style="color: #64748b;">
                        Completa tus datos para acceder al sistema con la misma experiencia visual del login.
                    </p>
                </div>

                <div class="flex items-center justify-between gap-4 px-2 py-2">
                    <x-authentication-card-logo />
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold uppercase" style="letter-spacing: 0.16em; color: #94a3b8;">Nuevo acceso</p>
                        <p class="mt-1 text-sm" style="color: #64748b;">Incorpora un nuevo usuario a la plataforma</p>
                    </div>
                </div>
            </div>

            <x-jet-validation-errors class="mb-0 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" />

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold" style="color: #334155;">Nombre</label>
                    <x-input id="name" class="auth-input block w-full mt-2 px-4" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold" style="color: #334155;">Correo</label>
                    <x-input id="email" class="auth-input block w-full mt-2 px-4" type="email" name="email" :value="old('email')" required />
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold" style="color: #334155;">Contrasena</label>
                    <x-input id="password" class="auth-input block w-full mt-2 px-4" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold" style="color: #334155;">Confirmar contrasena</label>
                    <x-input id="password_confirmation" class="auth-input block w-full mt-2 px-4" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="px-2 py-2 text-sm" style="color: #475569;">
                        <x-jet-label for="terms">
                            <div class="flex items-center">
                                <x-jet-checkbox name="terms" id="terms"/>
                                <div class="ml-2">
                                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="auth-link font-medium">'.__('Terms of Service').'</a>',
                                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="auth-link font-medium">'.__('Privacy Policy').'</a>',
                                    ]) !!}
                                </div>
                            </div>
                        </x-jet-label>
                    </div>
                @endif

                <div class="space-y-3 pt-2">
                    <x-button class="auth-button w-full justify-center">
                        {{ __('Register') }}
                    </x-button>

                    <div class="text-center">
                        <a class="text-sm font-medium auth-link" href="{{ route('login') }}">
                            {{ __('Already registered?') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </x-authentication-card>
</x-guest-layout>
