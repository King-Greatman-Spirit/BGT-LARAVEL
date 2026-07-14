<x-guest-layout :banner-image="asset('images/banner/six.jpg')">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Welcome Back, ADMIN</h2>
        <p class="text-sm text-white/50 mt-1">Sign in to your BGT ADMIN account</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-white" />
            <x-text-input id="email"
                class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                       focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="text-white" />
            <div class="relative mt-2">
                <x-text-input id="password"
                    class="block w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                           focus:border-brand-orange focus:ring-brand-orange transition duration-200 pr-12"
                    type="password" name="password" required autocomplete="current-password" />
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-3 flex items-center text-white/40 hover:text-brand-orange transition">
                    <span id="passwordIcon"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-white/20 bg-[#111827] text-brand-orange shadow-sm focus:ring-brand-orange focus:ring-offset-0"
                    name="remember">
                <span class="ms-2 text-sm text-white/60">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-2">
            @if (Route::has('password.request'))
                <a class="text-sm text-white/50 hover:text-brand-orange underline transition-colors" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center py-3 mt-6 rounded-xl uppercase tracking-wide">
            {{ __('Log in') }}
        </x-primary-button>
    </form>
</x-guest-layout>

<script>
const eyeIcon = `
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
</svg>`;

const eyeSlashIcon = `
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
</svg>`;

const icon = document.getElementById('passwordIcon');
icon.innerHTML = eyeIcon;

document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('password');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = eyeSlashIcon;
    } else {
        input.type = 'password';
        icon.innerHTML = eyeIcon;
    }
});
</script>