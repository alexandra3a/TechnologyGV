@props(['disabled' => false])
{{-- <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-l-lg shadow-sm']) !!}> --}}

<div class="flex rounded-md shadow-sm">
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-l-lg  flex-1 ml-0 border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 shadow-sm']) !!}>
    <span class="inline-flex items-center px-3 text-sm text-center text-gray-500 border border-gray-300 border-r-1 bg-gray-50">
        <div class="w-8">
            USD
        </div>
    </span>
</div>