<?php

namespace App\Http\Controllers;

use App\Http\Requests\LogoutPOSTRequest;
use Illuminate\Support\Facades\Auth;


class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LogoutPOSTRequest $request)
    {
        $locale = app()->getLocale();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/{$locale}");
    }
}
