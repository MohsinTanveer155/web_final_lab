<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AI Resume Builder') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="antialiased bg-gradient-to-b from-white to-slate-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <!-- Left illustration -->
        <div class="hidden md:flex flex-col items-start justify-center gap-6">
          <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white text-2xl font-bold">AR</div>
          <h2 class="text-3xl font-extrabold">Welcome to AI Resume Builder</h2>
          <p class="text-lg text-gray-600">Create modern, ATS-friendly resumes in minutes with AI powered suggestions and templates.</p>
          <div class="flex gap-3 mt-4">
            <div class="p-3 bg-white rounded-lg shadow"> <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v3h6v-3c0-1.657-1.343-3-3-3z"/></svg></div>
            <div class="p-3 bg-white rounded-lg shadow"> <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg></div>
            <div class="p-3 bg-white rounded-lg shadow"> <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
          </div>
        </div>

        <!-- Right card (form) -->
        <div class="bg-white rounded-xl shadow-md p-8">
          {{ $slot }}
        </div>
      </div>
    </div>
  </body>
</html>