
<div class="flex flex-row items-center min-h-screen bg-white xs:flex-col sm:pt-0">
    <div class="hidden sm:block">
        {{ $logo }}
    </div>

    <div class="px-6 py-4 mx-auto overflow-hidden sm:max-w-lg sm:rounded-lg" style="z-index:0;">
        {{ $slot }}
    </div>
</div>