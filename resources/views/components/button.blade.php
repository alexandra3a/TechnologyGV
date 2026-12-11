<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 text-sm font-semibold tracking-widest text-gray-800 transition bg-white border-2 rounded-md border-turquesa-600 hover:bg-turquesa-500 active:bg-turquesa-500 focus:outline-none focus:border-turquesa-900 focus:ring focus:ring-turquesa-300 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
