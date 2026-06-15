<div x-data="{open: true}" class="h-full flex flex-col bg-white dark:bg-gray-900 border-r border-gray-100 dark:border-gray-800 w-64 transition-transform duration-200" :class="{'-translate-x-64': !open}" x-cloak>
    <div class="p-4 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-600 to-pink-500 flex items-center justify-center text-white font-bold">AI</div>
            <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">Resune AI</div>
        </a>
        <button @click="open = !open" class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700 dark:text-gray-200" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 5h14v2H3V5zm0 4h14v2H3V9zm0 4h14v2H3v-2z" clip-rule="evenodd"/></svg>
        </button>
    </div>
    <nav class="flex-1 px-2 space-y-1 pb-4">
        <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <!-- Dashboard Icon -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3z"/></svg>
            Dashboard
        </a>
        <a href="{{ Route::has('resumes.index') ? route('resumes.index') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4h14V3M5 21v-8h14v8"/></svg>
            Resumes
        </a>
        <a href="{{ Route::has('resumes.create') ? route('resumes.create') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Resume
        </a>
        <a href="{{ Route::has('templates.index') ? route('templates.index') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
            Templates
        </a>
        <a href="{{ Route::has('ai.workspace') ? route('ai.workspace') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6M9 16h6M9 8h6"/></svg>
            AI Builder
        </a>
        <a href="{{ Route::has('analytics') ? route('analytics') : '#' }}" class="group flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18"/></svg>
            Analytics
        </a>
    </nav>
    <div class="p-4 border-t border-gray-100 dark:border-gray-800">
        <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}" class="flex items-center gap-3 px-2 py-2 rounded-md hover:bg-gray-50 dark:hover:bg-gray-800">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" class="w-9 h-9 rounded-full" alt="avatar">
            <div class="text-sm">
                <div class="font-medium text-gray-800 dark:text-gray-100">{{ auth()->user()->name }}</div>
                <div class="text-xs opacity-80 text-gray-600 dark:text-gray-400">View profile</div>
            </div>
        </a>
    </div>
</div>
