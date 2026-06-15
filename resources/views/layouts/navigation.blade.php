<header class="topbar">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-4">
        <button id="sidebarToggle" class="p-2 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2" aria-label="Toggle sidebar">
          <svg class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold">AR</div>
          <div class="hidden sm:block">
            <div class="text-sm font-semibold">AI Resume Builder</div>
            <div class="text-xs text-muted">SaaS-ready resume studio</div>
          </div>
        </a>
      </div>

      <div class="flex-1 px-4">
        <form action="#" class="search">
          <div class="relative">
            <input aria-label="Search" name="q" class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="Search resumes, skills, templates..." />
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/></svg>
            </div>
          </div>
        </form>
      </div>

      <div class="flex items-center gap-3">
        <button class="p-2 rounded-md hover:bg-gray-100 focus:outline-none" title="Notifications" aria-label="Notifications">
          <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6.002 6.002 0 0 0-4-5.659V4a2 2 0 1 0-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h11z"/></svg>
        </button>

        <button id="themeToggle" class="p-2 rounded-md hover:bg-gray-100 focus:outline-none" title="Toggle theme" aria-pressed="false">
          <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-11.34l-.7.7M4.34 18.66l-.7.7M21 12h-1M4 12H3m15.36 5.36l-.7-.7M6.34 5.64l-.7-.7"/></svg>
        </button>

        @auth
          <div class="relative">
            <button id="userMenuBtn" class="flex items-center gap-2 rounded-md p-1 hover:bg-gray-100" aria-haspopup="true" aria-expanded="false">
              <img src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" alt="avatar" class="w-8 h-8 rounded-full object-cover">
              <span class="hidden md:inline-block text-sm">{{ auth()->user()->name }}</span>
            </button>

            <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-md border border-gray-100 py-2" role="menu" aria-label="User menu">
              <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">Profile</a>
              <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">Settings</a>
              <div class="border-t my-2"></div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50" role="menuitem">Logout</button>
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Log in</a>
          <a href="{{ route('register') }}" class="ml-2 inline-flex items-center px-3 py-1.5 rounded-md btn-primary text-sm">Sign up</a>
        @endauth
      </div>
    </div>
  </div>

<script>
// user menu toggle
document.addEventListener('click', function(e){
  const btn = document.getElementById('userMenuBtn');
  const menu = document.getElementById('userMenu');
  if(!btn) return;
  if(btn.contains(e.target)){
    menu.classList.toggle('hidden');
  } else if(menu && !menu.contains(e.target)){
    menu.classList.add('hidden');
  }
});

// theme toggle
document.getElementById('themeToggle')?.addEventListener('click', ()=>{
  const pressed = document.documentElement.classList.toggle('dark');
  document.getElementById('themeToggle').setAttribute('aria-pressed', String(pressed));
});

// sidebar toggle for small screens
document.getElementById('sidebarToggle')?.addEventListener('click', ()=>{
  document.querySelector('aside')?.classList.toggle('open');
});
</script>
