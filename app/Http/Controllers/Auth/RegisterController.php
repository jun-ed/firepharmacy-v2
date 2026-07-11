<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $loRequest)
    {
        $laData = $loRequest->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $loUser = User::create([
            'name'      => $laData['name'],
            'email'     => $laData['email'],
            'phone'     => $laData['phone'] ?? null,
            'password'  => Hash::make($laData['password']),
            'is_active' => true,
        ]);

        $loUser->assignRole(RoleName::Customer->value);

        Auth::login($loUser);
        $loRequest->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'Welcome to FirePharmacy!');
    }
}
