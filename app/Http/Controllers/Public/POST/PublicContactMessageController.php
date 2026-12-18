<?php

namespace App\Http\Controllers\Public\POST;

use App\Http\Controllers\Controller;
use App\Models\PublicContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class PublicContactMessageController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $key = 'contact:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withInput()->withErrors([
                'message' => app()->isLocale('ar')
                    ? 'يمكنك إرسال رسالة واحدة كل 8 ساعات.'
                    : 'You can send one message every 8 hours.',
            ])->withFragment('contact-form');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        PublicContactMessage::create($data);
        RateLimiter::hit($key, 8 * 60 * 60); // seconds

        return back()->with('contact_sent', true)->withFragment('contact-form');
    }
}
