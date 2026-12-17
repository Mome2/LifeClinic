<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordPOSTRequest;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function UpdatePassword(ChangePasswordPOSTRequest $request)
    {
        // Update password
        $request->user()->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('dashboard')->with('success', __('auth.password_changed_successfully'));
    }
}
