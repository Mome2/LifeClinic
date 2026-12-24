<?php

namespace App\Http\Controllers\Public\POST;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessagePOST;
use App\Models\PublicContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class ContactMessageController extends Controller
{
    public function __invoke(StoreContactMessagePOST $request): RedirectResponse
    {
        $key = 'contact:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withInput()->withErrors([
                'message' => app()->isLocale('ar')
                    ? 'يمكنك إرسال رسالة واحدة كل 8 ساعات.'
                    : 'You can send one message every 8 hours.',
            ])->withFragment('contact-form');
        }

        PublicContactMessage::create($request->validated());
        RateLimiter::hit($key, 8 * 60 * 60); // seconds
        return back()->with('contact_sent', __('contact.sent_message'))->withFragment('contact-form');
    }
}
