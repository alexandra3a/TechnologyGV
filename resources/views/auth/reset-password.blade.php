<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-image />
        </x-slot>

        <div class="space-y-8">
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold uppercase" style="color: #0C5FAB; letter-spacing: 0.22em;">Nueva contrasena</p>
                    <h2 class="mt-3 text-3xl font-extrabold leading-tight" style="color: #0f172a;">
                        Actualiza tu acceso
                    </h2>
                    <p class="mt-3 text-sm leading-6" style="color: #64748b;">
                        Define una nueva contrasena para volver a ingresar a la plataforma con normalidad.
                    </p>
                </div>

                <div class="flex items-center justify-between gap-4 px-2 py-2">
                    <x-authentication-card-logo />
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold uppercase" style="letter-spacing: 0.16em; color: #94a3b8;">Seguridad</p>
                        <p class="mt-1 text-sm" style="color: #64748b;">Protege tu cuenta con una clave robusta</p>
                    </div>
                </div>
            </div>

            <x-jet-validation-errors class="mb-0 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" />

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-sm font-semibold" style="color: #334155;">Correo</label>
                    <x-input id="email" class="auth-input block w-full mt-2 px-4" type="email" name="email" :value="old('email', $request->email)" required autofocus />
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold" style="color: #334155;">Contrasena</label>
                    <x-input id="password" class="auth-input block w-full mt-2 px-4" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold" style="color: #334155;">Confirmar contrasena</label>
                    <x-input id="password_confirmation" class="auth-input block w-full mt-2 px-4" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <div class="pt-2">
                    <x-button class="auth-button w-full justify-center">
                        {{ __('Reset Password') }}
                    </x-button>
                </div>
            </form>
        </div>
    </x-authentication-card>
</x-guest-layout>
