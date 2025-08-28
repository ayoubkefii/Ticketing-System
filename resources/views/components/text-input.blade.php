@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 rounded-xl shadow-sm']) !!}>
