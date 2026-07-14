<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Create Account</h2>
        <p class="text-sm text-white/50 mt-1">Create your account to continue.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- First Name & Last Name -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="first_name" :value="__('First Name')" class="text-white" />
                <x-text-input id="first_name"
                    class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                           focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                    type="text" name="first_name" :value="old('first_name')" required autofocus autocomplete="given-name" placeholder="John"
                    pattern="^[A-Za-z]+(?:[\s'-][A-Za-z]+)*$" title="Only letters, spaces, apostrophes, and hyphens are allowed."/>
                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="last_name" :value="__('Last Name')" class="text-white" />
                <x-text-input id="last_name"
                    class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                           focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                    type="text" name="last_name" :value="old('last_name')" required autocomplete="family-name" placeholder="Doe"
                    pattern="^[A-Za-z]+(?:[\s'-][A-Za-z]+)*$" title="Only letters, spaces, apostrophes, and hyphens are allowed."/>
                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
        </div>

        <!-- Email Address -->
        <div class="mt-5">
            <x-input-label for="email" :value="__('Email')" class="text-white" />
            <x-text-input id="email"
                class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                       focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="mt-5">
            <x-input-label for="username" :value="__('Username')" class="text-white" />
            <x-text-input id="username"
                class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                       focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                type="text" name="username" :value="old('username')" required autocomplete="username" pattern="^[a-zA-Z0-9_]{4,20}$"
                title="Username must be 4-20 characters and can contain letters, numbers and underscores only." placeholder="e.g. john_doe"/>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Phone Number -->
        <div class="mt-5">
            <x-input-label for="phone_number" :value="__('Phone Number')" class="text-white" />
            <x-text-input id="phone_number"
                class="block mt-2 w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                       focus:border-brand-orange focus:ring-brand-orange transition duration-200"
                type="tel" name="phone_number" :value="old('phone_number')" autocomplete="tel" placeholder="+234 XXX XXX XXXX" pattern="^(?:\+234|0)[789][01]\d{8}$"
                title="Enter a valid Nigerian phone number."/>
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="text-white" />
            <div class="relative mt-2">
                <x-text-input id="password"
                    class="block w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                           focus:border-brand-orange focus:ring-brand-orange transition duration-200 pr-12"
                    type="password" name="password" required autocomplete="new-password" placeholder="Create a strong password"/>
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-3 flex items-center text-white/40 hover:text-brand-orange transition">
                    <span id="passwordIcon"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <div id="strengthContainer" class="mt-3 hidden">
                <div class="flex justify-between text-sm">
                    <span class="text-white/40">Password Strength</span>
                    <span id="passwordStrengthText" class="font-medium text-white/40">—</span>
                </div>
                <div class="mt-2 h-2 w-full rounded-full bg-white/10 overflow-hidden">
                    <div id="passwordStrengthBar" class="h-full w-0 rounded-full transition-all duration-300"></div>
                </div>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white" />
            <div class="relative mt-2">
                <x-text-input id="password_confirmation"
                    class="block w-full rounded-xl bg-[#111827] border-white/10 text-white placeholder-white/30
                           focus:border-brand-orange focus:ring-brand-orange transition duration-200 pr-12"
                    type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password"/>
                <button type="button" id="togglePasswordConfirmation" class="absolute inset-y-0 right-3 flex items-center text-white/40 hover:text-brand-orange transition">
                    <span id="passwordConfirmationIcon"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3 mt-6 rounded-xl uppercase tracking-wide">
            Register
        </x-primary-button>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm text-white/50 hover:text-brand-orange transition-colors">
                Already have an account? Sign in
            </a>
        </div>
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

function setupPasswordToggle(buttonId, inputId, iconId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    icon.innerHTML = eyeIcon;

    button.addEventListener('click', function () {
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = eyeSlashIcon;
        } else {
            input.type = 'password';
            icon.innerHTML = eyeIcon;
        }
    });
}

setupPasswordToggle('togglePassword', 'password', 'passwordIcon');
setupPasswordToggle('togglePasswordConfirmation', 'password_confirmation', 'passwordConfirmationIcon');

const password = document.getElementById("password");
const strengthContainer = document.getElementById("strengthContainer");
const strengthBar = document.getElementById("passwordStrengthBar");
const strengthText = document.getElementById("passwordStrengthText");

password.addEventListener("input", function () {
    // Hide strength meter when password is empty
    if (password.value.length === 0) {
        strengthContainer.classList.add("hidden");
        return;
    }

    strengthContainer.classList.remove("hidden");
    const value = password.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/\d/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    switch(score){
        case 0:
        case 1:
            strengthBar.style.width="20%";
            strengthBar.className="h-full rounded-full bg-red-500 transition-all duration-300";
            strengthText.textContent="Weak";
            strengthText.className="font-medium text-red-500";
            break;
        case 2:
        case 3:
            strengthBar.style.width="60%";
            strengthBar.className="h-full rounded-full bg-yellow-500 transition-all duration-300";
            strengthText.textContent="Medium";
            strengthText.className="font-medium text-yellow-500";
            break;
        case 4:
        case 5:
            strengthBar.style.width="100%";
            strengthBar.className="h-full rounded-full bg-green-500 transition-all duration-300";
            strengthText.textContent="Strong";
            strengthText.className="font-medium text-green-500";
            break;
    }
});
</script>