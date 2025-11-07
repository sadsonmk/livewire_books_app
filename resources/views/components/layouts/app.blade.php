<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <div class="container mx-auto p-5">
        <nav class="text-center space-x-5">
            <a 
                wire:navigate
                href="/books"
                class="{{ request()->is('books') ? 'text-blue-500 font-bold' : 'text-gray-500' }}"
            >
                Home
            </a>
            <a 
                wire:navigate
                href="/create"
                class="{{ request()->is('create') ? 'text-blue-500 font-bold' : 'text-gray-500' }}"
            >
                Create
            </a>
        </nav>
        {{ $slot }}
    </div>
    </body>
</html>
