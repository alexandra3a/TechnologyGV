<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 text-sm font-semibold tracking-widest text-gray-800 transition bg-white border-2 rounded-md focus:outline-none focus:ring disabled:opacity-25']) }}>
    {{ $slot }}
</button>