<div class="w-full bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-button" class="md:hidden p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800" @click="$dispatch('toggle-sidebar')">
                    <svg class="w-6 h-6 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="relative">
                    <input type="search" placeholder="Search resumes, templates..." class="w-64 md:w-96 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" />
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800" title="Notifications">
                    <svg class="w-6 h-6 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </button>
                <button class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800" title="Toggle theme" @click="$dispatch('toggle-theme')">
                    <svg class="w-6 h-6 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-11h-1M4.34 12h-1M18.364 5.636l-.707.707M7.05 16.95l-.707.707M18.364 18.364l-.707-.707M7.05 7.05l-.707-.707M12 7a5 5 0 100 10 5 5 0 000-10z"/></svg>
                </button>
                <div class="relative">
                    <button class="flex items-center gap-2 p-1 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800">
                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" class="w-8 h-8 rounded-full" alt="avatar">
                        <span class="hidden sm:block text-sm text-gray-800 dark:text-gray-100">{{ auth()->user()->name }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
