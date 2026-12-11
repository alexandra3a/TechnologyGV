@props(['disabled' => false])
<div {!! $attributes->merge(['class' => 'flex items-center justify-center my-2 md:-mx-4']) !!}>
    @isset ($prelabel)
        <label for="rol" class="block text-sm font-medium text-gray-700">{{ $prelabel }}</label>
    @endisset
    <label class="relative inline-block h-4 mx-4 w-11 switch">
        {{  $slot  }}
        <span class="absolute inset-0 rounded-full cursor-pointer slider round"></span>
    </label>

    @isset ($poslabel)
        <label for="rol" class="block mr-2 text-sm font-medium text-gray-700">{{ $poslabel }}</label>
    @endisset
</div>
