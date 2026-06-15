<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AI Resume Builder') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

  </head>
  <body x-data="{dark: localStorage.getItem('theme') === 'dark'}" :class="{ 'dark': dark }" class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex">

      @auth
        <x-sidebar />
      @endauth

      <div class="flex-1 min-h-screen flex flex-col">
        <x-navbar />

        <main class="flex-1 overflow-y-auto">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('success'))
              <div class="mb-4 text-sm text-white bg-green-600 px-4 py-2 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
              <div class="mb-4 text-sm text-white bg-red-600 px-4 py-2 rounded">{{ session('error') }}</div>
            @endif

            @yield('content')
          </div>
        </main>
      </div>
    </div>

    <x-ai-workspace />

    @stack('scripts')
  </body>
</html>
