<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $loRequest)
    {
        $laData = $loRequest->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($laData, $loRequest->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => __('This account is disabled.')]);
        }

        $loRequest->session()->regenerate();

        // Staff who must reset a seeded password are routed to the admin panel.
        $loTarget = Auth::user()->IsStaff() ? route('admin.dashboard') : route('home');

        return redirect()->intended($loTarget);
    }

    public function destroy(Request $loRequest)
    {
        Auth::logout();
        $loRequest->session()->invalidate();
        $loRequest->session()->regenerateToken();

        return redirect()->route('home');
    }
}
