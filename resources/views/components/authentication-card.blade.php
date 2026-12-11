<div class="relative flex items-center justify-center min-h-screen px-4 py-8 sm:px-6 lg:px-10">
    <div class="auth-panel w-full max-w-6xl">
        <div class="auth-layout">
            <div class="auth-visual auth-left">
                {{ $logo }}
            </div>

            <div class="auth-form-panel auth-right">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
