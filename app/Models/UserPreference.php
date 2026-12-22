<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class UserPreference extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'user_id',
        'locale',
        'profile_photo_path',
        'bio_ar',
        'bio_en',
        'whatsapp_phone',
        'doctors_sort_order',
    ];

    protected function casts(): array
    {
        return [
            'doctors_sort_order' => 'integer',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? Storage::disk('public')->url($this->profile_photo_path)
            : null;
    }

    public function getLocalizedBioAttribute(): ?string
    {
        return $this->getAttribute('bio_' . app()->getLocale());
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $phone = preg_replace('/\D+/', '', $this->whatsapp_phone ?? '');

        return $phone !== '' ? "https://wa.me/{$phone}" : null;
    }
}
