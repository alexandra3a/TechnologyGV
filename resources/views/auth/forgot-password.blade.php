<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-image />
        </x-slot>

        <div class="space-y-8">
            <div class="space-y-5">
                <div>
                    <p class="text-xs font-semibold uppercase" style="color: #0C5FAB; letter-spacing: 0.22em;">Recuperacion</p>
                    <h2 class="mt-3 text-3xl font-extrabold leading-tight" style="color: #0f172a;">
                        Restablecer acceso
                    </h2>
                    <p class="mt-3 text-sm leading-6" style="color: #64748b;">
                        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                    </p>
                </div>

                <div class="flex items-center justify-between gap-4 px-2 py-2">
                    <x-authentication-card-logo />
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold uppercase" style="letter-spacing: 0.16em; color: #94a3b8;">Soporte</p>
                        <p class="mt-1 text-sm" style="color: #64748b;">Recupera tu cuenta de forma segura</p>
                    </div>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <x-jet-validation-errors class="mb-0 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold" style="color: #334155;">Correo</label>
                    <x-input id="email" class="auth-input block w-full mt-2 px-4" type="email" name="email" :value="old('email')" required autofocus placeholder="{{ __('Email') }}" />
                </div>

                <div class="pt-2">
                    <x-button class="auth-button w-full justify-center">
                        {{ __('Email Password Reset Link') }}
                    </x-button>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-sm font-medium auth-link">{{ __('Back to login') }}</a>
                </div>
            </form>
        </div>
    </x-authentication-card>
</x-guest-layout>
