<aside class="sidebar" aria-label="Sidebar">
  <div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold">AR</div>
      <div>
        <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
        <div class="text-xs text-muted">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Candidate' }}</div>
      </div>
    </div>
    <button id="collapseSidebar" class="p-2 rounded-md hover:bg-gray-50" aria-label="Collapse sidebar">
      <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6"/></svg>
    </button>
  </div>

  <nav class="space-y-1" role="navigation" aria-label="Main navigation">
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" aria-current="page">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></svg>
      <span>Dashboard</span>
    </a>

    <a href="{{ route('resumes.index') }}" class="nav-item {{ request()->routeIs('resumes.*') ? 'active' : '' }}">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6M9 16h6M9 8h6M4 6h16v12H4z"/></svg>
      <span>Resumes</span>
    </a>

    <a href="{{ route('resumes.create') }}" class="nav-item {{ request()->routeIs('resumes.create') ? 'active' : '' }}">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
      <span>Create Resume</span>
    </a>

    <a href="javascript:void(0)" id="openAIWorkspace" class="nav-item">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2"/></svg>
      <span>AI Builder</span>
    </a>

    <a href="#" class="nav-item">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 3 2-7L2 9h7z"/></svg>
      <span>Templates</span>
    </a>

    <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM6 20c0-3.31 2.69-6 6-6s6 2.69 6 6"/></svg>
      <span>Profile</span>
    </a>

    <a href="#" class="nav-item">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3"/></svg>
      <span>Settings</span>
    </a>
  </nav>

  <div class="mt-6 pt-4 border-t border-gray-100">
    <div class="flex items-center gap-3">
      <img src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" alt="avatar" class="w-12 h-12 rounded-full object-cover">
      <div>
        <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
        <div class="text-xs text-muted">{{ auth()->user()->email }}</div>
      </div>
    </div>
  </div>
</aside>
