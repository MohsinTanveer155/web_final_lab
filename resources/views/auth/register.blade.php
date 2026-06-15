<x-guest-layout>
  <div class="mb-6 text-center">
    <h2 class="text-2xl font-bold">Create an account</h2>
    <p class="text-sm text-muted">Start building AI-powered resumes in minutes.</p>
  </div>

  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div class="input-floating">
      <input id="name" name="name" type="text" placeholder=" " value="{{ old('name') }}" required autofocus />
      <label for="name">Full name</label>
      <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="input-floating">
      <input id="email" name="email" type="email" placeholder=" " value="{{ old('email') }}" required />
      <label for="email">Email address</label>
      <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="grid grid-cols-2 gap-3">
      <div class="input-floating">
        <input id="password" name="password" type="password" placeholder=" " required />
        <label for="password">Password</label>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>
      <div class="input-floating">
        <input id="password_confirmation" name="password_confirmation" type="password" placeholder=" " required />
        <label for="password_confirmation">Confirm password</label>
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
      </div>
    </div>

    <button type="submit" class="btn-primary w-full">Create account</button>

    <div class="pt-4 text-center text-sm">Already have an account? <a href="{{ route('login') }}" class="text-blue-600 font-medium">Sign in</a></div>
  </form>
</x-guest-layout>