<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
        'first_name' => [
            'required',
            'string',
            'max:255',
            'regex:/^[A-Za-z]+(?:[\s\'-][A-Za-z]+)*$/',
        ],

        'last_name' => [
            'required',
            'string',
            'max:255',
            'regex:/^[A-Za-z]+(?:[\s\'-][A-Za-z]+)*$/',
        ],

        'email' => [
            'required',
            'string',
            'lowercase',
            'email',
            'max:255',
            'unique:' . User::class,
        ],

        'username' => [
            'required',
            'string',
            'min:4',
            'max:20',
            'alpha_dash',
            'unique:' . User::class,
        ],

        'phone_number' => [
            'nullable',
            'regex:/^(?:\+234|0)[789][01]\d{8}$/',
        ],

        'password' => [
            'required',
            'confirmed',
            Rules\Password::min(8)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols(),
        ],
    ],
    [
        'first_name.regex' => 'First name may only contain letters, spaces, apostrophes and hyphens.',

        'last_name.regex' => 'Last name may only contain letters, spaces, apostrophes and hyphens.',

        'username.alpha_dash' => 'Username may only contain letters, numbers, dashes and underscores.',

        'username.min' => 'Username must be at least 4 characters.',

        'phone_number.regex' => 'Please enter a valid Nigerian phone number.',

        'password.mixed_case' => 'Password must contain both uppercase and lowercase letters.',

        'password.letters' => 'Password must contain at least one letter.',

        'password.numbers' => 'Password must contain at least one number.',

        'password.symbols' => 'Password must contain at least one special character.',
    ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'username' => $request->username,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
