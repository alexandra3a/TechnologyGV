@props(['disabled' => false])
<div class="flex rounded-md shadow-sm">
    <div class="ergo-ml-162-221 md:ergo-ml-162-221 lg:ergo-ml-162-221 xl:ergo-ml-162-221" style="background: #d1d5db; position: absolute; height: 42px; width: 1.5px;"></div>    
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-l-lg shadow-sm']) !!}>
</div>