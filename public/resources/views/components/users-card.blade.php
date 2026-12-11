<div {{ $attributes->merge(['class' => 'w-full sm:w-min border-l-4  m-0 rounded-lg mx-2 mb-4 hover:shadow-outer cursor-pointer'.( ($sexo=='1')? ' border-blue-600' : (($sexo=='2')? ' border-pink-500' : ' border-gray-400')) ]) }}>
    <div class="h-full overflow-hidden bg-white border rounded-lg shadow hover:bg-gray-50 sm:w-52">
        <div class="grid grid-cols-3 gap-4 px-2 py-3 sm:px-3">
            <div>
                @php
                    $avatar = isset($foto) && $foto
                        ? $foto
                        : asset('image/photo_default.png');
                @endphp
                <img class="w-12 h-12 mx-auto rounded-full" src="{{ $avatar }}" alt="{{ $email ?? 'user' }}">
            </div>
            <h3 class="col-span-2 text-lg font-medium leading-6 text-gray-700">
                @isset($alias)
                    {{ $alias }}
                @endisset
                <p class="max-w-2xl mt-1 text-xs text-gray-500">
                    {{ $slot }}
                </p>
            </h3>
        </div>
    </div>
</div>
