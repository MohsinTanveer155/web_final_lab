<x-guest-layout>
  <div class="mb-6 text-center">
    <h2 class="text-2xl font-bold">Welcome back</h2>
    <p class="text-sm text-muted">Log in to manage your AI resumes and templates.</p>
  </div>

  <!-- Session Status -->
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

    <div class="input-floating">
      <input id="email" name="email" type="email" placeholder=" " value="{{ old('email') }}" required autofocus class="" />
      <label for="email">Email</label>
      <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="input-floating">
      <input id="password" name="password" type="password" placeholder=" " required class="" />
      <label for="password">Password</label>
      <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="flex items-center justify-between">
      <label class="inline-flex items-center text-sm text-muted">
        <input id="remember_me" type="checkbox" class="mr-2 rounded border-gray-300" name="remember">
        Remember me
      </label>
      @if (Route::has('password.request'))
        <a class="text-sm text-blue-600 hover:underline" href="{{ route('password.request') }}">Forgot?</a>
      @endif
    </div>

    <button type="submit" class="btn-primary w-full">Sign in</button>

    <div class="pt-2 text-center text-sm text-muted">or continue with</div>
    <div class="grid grid-cols-2 gap-3">
      <button type="button" class="btn-ghost"><svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.073c0-5.523-4.477-10-10-10S2 6.55 2 12.073C2 16.988 5.656 20.95 10.438 21.8v-6.32H8.078v-2.407h2.36V9.845c0-2.327 1.383-3.606 3.498-3.606.996 0 2.039.18 2.039.18v2.24h-1.151c-1.135 0-1.488.705-1.488 1.428v1.715h2.53l-.404 2.407h-2.126V21.8C18.344 20.95 22 16.988 22 12.073z"/></svg>Facebook</button>
      <button type="button" class="btn-ghost"><svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M21.35 11.1c-.1-.7-.63-1.26-1.33-1.5-.57-.23-1.3-.46-2.09-.46-.9 0-1.72.23-2.26.46-.64.27-1.2.69-1.6 1.07l-.2.19-.2-.2C12.1 9.98 10.94 9.1 9.3 9.1c-1.77 0-3.07 1.15-3.6 2.07-.56 1-.6 2.23-.6 3.1 0 .86.04 2.1.6 3.1.53.93 1.83 2.07 3.6 2.07 1.64 0 2.8-.88 3.08-1.18l.2-.19.2.19c.4.38.96.8 1.6 1.07.54.23 1.36.46 2.26.46.8 0 1.52-.23 2.09-.46.7-.24 1.22-.8 1.33-1.5.12-.8.18-1.6.18-2.4s-.06-1.6-.18-2.4z"/></svg>Google</button>
    </div>

    <div class="pt-4 text-center text-sm">Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 font-medium">Sign up</a></div>
  </form>
</x-guest-layout>