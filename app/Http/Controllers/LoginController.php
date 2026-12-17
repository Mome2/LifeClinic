<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginPOSTRequest;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginPOSTRequest $request)
    {
        // Attempt login
        if (Auth::attempt(
            $request->only('username', 'password'),
            $request->boolean('remember')
        )) {
            // Regenerate session (security)
            $request->session()->regenerate();
            // Redirect to dashboard
            return redirect()->intended(route('localized.dashboard', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ]));
        }

        // Login failed
        return back()->withErrors([
            'username' => __('auth.failed'),
            'password' => __('auth.failed'),
        ]);
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}
