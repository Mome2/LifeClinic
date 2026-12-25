<?php

namespace App\Livewire\My;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\UserPreference;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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

    public function save(): void
    {
        $validated = $this->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'whatsapp_phone' => ['nullable', 'string', 'max:20'],
            'bio_ar' => ['nullable', 'string', 'max:5000'],
            'bio_en' => ['nullable', 'string', 'max:5000'],
            'locale' => ['required', Rule::in(array_keys(config('localization.languages', [])))],
        ]);

        $user = auth()->user();
        $preferences = UserPreference::withTrashed()->firstOrNew(['user_id' => $user->id]);
        if ($preferences->trashed()) {
            $preferences->restore();
        }

        $oldPhoto = $preferences->profile_photo_path;
        $path = $this->photo?->store('profiles', 'public');
        if ($this->photo !== null && ! is_string($path)) {
            throw new \RuntimeException('The profile photo could not be stored.');
        }

        $preferences->fill([
            'whatsapp_phone' => $validated['whatsapp_phone'] ?? null,
            'bio_ar' => $validated['bio_ar'] ?? null,
            'bio_en' => $validated['bio_en'] ?? null,
            'locale' => $validated['locale'],
            'profile_photo_path' => $path ?? $oldPhoto,
        ])->save();

        if ($path !== null && $oldPhoto !== null) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $this->reset('photo');
        session()->flash('status', __('my.profile.saved'));
        $this->redirect(route('app.my.profile', ['locale' => $validated['locale']]), navigate: true);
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
