<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginPOST;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginPOST $request)
    {
        if (Auth::attempt(
            [
                ...$request->only('username', 'password'),
                'is_active' => true,
            ],
            $request->boolean('remember')
        )) {

            $request->session()->regenerate();

            return redirect()->intended(route('app', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ]));
        }

        return back()->withErrors([
            'username' => __('auth.failed'),
            'password' => __('auth.failed'),
        ]);
    }
}
