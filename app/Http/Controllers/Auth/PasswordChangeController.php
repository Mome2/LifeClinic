<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordPOST;
use Illuminate\Support\Facades\Hash;

class PasswordChangeController extends Controller
{
    public function __invoke(ChangePasswordPOST $request)
    {
        // Update password
        $request->user()->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('localized.dashboard', [$request->route('locale') ?? app()->getLocale()])->with('success', __('auth.password_changed_successfully'));
    }
}
