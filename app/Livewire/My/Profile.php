<?php

namespace App\Livewire\My;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('app.layout')]
class Profile extends Component
{
    use WithFileUploads;

    public $photo = null;

    public string $whatsapp_phone = '';

    public string $bio_ar = '';

    public string $bio_en = '';

    public string $locale = 'ar';

    public function mount(): void
    {
        $preferences = auth()->user()->preferences;

        $this->whatsapp_phone = (string) $preferences?->whatsapp_phone;
        $this->bio_ar = (string) $preferences?->bio_ar;
        $this->bio_en = (string) $preferences?->bio_en;
        $this->locale = (string) ($preferences?->locale ?: app()->getLocale());
    }

    /** TODO (next step): validate, store the photo, update user_preferences. */
    public function save(): void
    {
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.my.profile', [
            'name' => $user->localized_name,
            'position' => $user->localized_postion,
            'photoUrl' => $user->preferences?->profile_photo_url,
            'passwordUrl' => route('password.change', ['locale' => app()->getLocale()]),
            'languages' => ['ar' => 'العربية', 'en' => 'English'],
        ])->title(__('pages.my_profile'));
    }
}
