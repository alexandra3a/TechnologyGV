@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'focus:ring focus:ring-indigo-200 focus:border-indigo-300 border-gray-300 focus:ring-opacity-50 rounded-md shadow-sm']) !!}>
