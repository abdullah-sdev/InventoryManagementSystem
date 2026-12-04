<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inventory Management System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @if (session('success'))
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4">
                        <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4">
                        <div class="p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
                    </div>
                @endif
                @if (session('info'))
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4">
                        <div class="p-4 bg-blue-100 text-blue-800 rounded">{{ session('info') }}</div>
                    </div>
                @endif
                @if ($errors->any() && ! request()->routeIs('admin.purchaseorders.create', 'admin.purchaseorders.edit', 'admin.salesorders.create', 'admin.salesorders.edit'))
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4">
                        <div class="p-4 bg-red-100 text-red-800 rounded">
                            <ul class="list-disc ml-6">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
