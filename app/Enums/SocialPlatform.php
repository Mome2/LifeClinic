<?php

namespace App\Enums;

enum SocialPlatform: string
{
    case FACEBOOK = 'facebook';
    case INSTAGRAM = 'instagram';
    case WHATSAPP = 'whatsapp';
    case MESSENGER = 'messenger';
    case TIKTOK = 'tiktok';
    case YOUTUBE = 'youtube';
    case SNAPCHAT = 'snapchat';
    case TELEGRAM = 'telegram';
    case X = 'x';
    case LINKEDIN = 'linkedin';
    public function label(): string
    {
        return match ($this) {
            self::FACEBOOK => 'Facebook',
            self::INSTAGRAM => 'Instagram',
            self::WHATSAPP => 'WhatsApp',
            self::MESSENGER => 'Messenger',
            self::TIKTOK => 'TikTok',
            self::YOUTUBE => 'YouTube',
            self::SNAPCHAT => 'Snapchat',
            self::TELEGRAM => 'Telegram',
            self::X => 'X',
            self::LINKEDIN => 'LinkedIn',
        };
    }
    public function icon(): string
    {
        return match ($this) {
            self::FACEBOOK => 'fa-facebook-f',
            self::INSTAGRAM => 'fa-instagram',
            self::WHATSAPP => 'fa-whatsapp',
            self::MESSENGER => 'fa-facebook-messenger',
            self::TIKTOK => 'fa-tiktok',
            self::YOUTUBE => 'fa-youtube',
            self::SNAPCHAT => 'fa-snapchat',
            self::TELEGRAM => 'fa-telegram',
            self::X => 'fa-x-twitter',
            self::LINKEDIN => 'fa-linkedin-in',
        };
    }
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $platform) {
            $options[$platform->value] = $platform->label();
        }

        return $options;
    }
}
