@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 py-1 border rounded bg-blue-100 text-md font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 py-1 text-sm font-medium leading-5 text-gray-500 border border-transparent hover:rounded hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:text-gray-700 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
